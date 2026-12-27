<?php

namespace App\Console\Commands\Ejournal;

use App\Models\Ejournal\EjournalBook;
use App\Services\Ejournal\BookCatalogService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SyncEjournalBooks extends Command
{
    protected $signature = 'ejournal:sync-books';

    protected $description = 'Sinkronkan katalog buku dan harga dari Penerbit Yaguwipa ke tabel ejournal_books tanpa menimpa data internal';

    public function handle(BookCatalogService $catalog): int
    {
        $this->info('Menarik katalog buku dari https://penerbityaguwipa.com/catalog ...');

        $scraped = [];
        $seen = [];
        $maxPage = 1;

        for ($page = 1; $page <= $maxPage; $page++) {
            $url = "https://penerbityaguwipa.com/catalog?page={$page}";
            $response = Http::timeout(20)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                ])
                ->get($url);

            if (! $response->successful()) {
                $this->warn("Gagal mengambil halaman {$page} (HTTP {$response->status()}).");
                break;
            }

            $html = $response->body();
            if ($html === '') {
                $this->warn("Respons kosong pada halaman {$page}.");
                break;
            }

            $previousLibxml = libxml_use_internal_errors(true);
            $dom = new \DOMDocument();
            $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
            libxml_clear_errors();
            libxml_use_internal_errors($previousLibxml);

            $xp = new \DOMXPath($dom);

            foreach ($xp->query('//a[contains(@href, "page=")]') as $a) {
                if (preg_match('/page=(\d+)/', $a->getAttribute('href'), $m)) {
                    $p = (int) $m[1];
                    if ($p > $maxPage) {
                        $maxPage = $p;
                    }
                }
            }

            $cards = $xp->query('//a[contains(@href, "/catalog/")][.//h2[contains(@class, "h2catalog")]]');
            $pageCount = 0;

            foreach ($cards as $a) {
                $href = trim($a->getAttribute('href'));
                if ($href === '' || isset($seen[$href])) {
                    continue;
                }
                $seen[$href] = true;

                $slug = mb_substr(basename((string) (parse_url($href, PHP_URL_PATH) ?? '')), 0, 255);
                if ($slug === '') {
                    continue;
                }

                $h2 = $xp->query('.//h2[contains(@class, "h2catalog")]', $a)->item(0);
                $priceNode = $xp->query('.//span[contains(@class, "pricecatalog")]', $a)->item(0);
                $imgNode = $xp->query('.//img', $a)->item(0);

                $title = $h2 ? trim((string) preg_replace('/\s+/', ' ', $h2->textContent)) : '';
                $priceRaw = $priceNode ? trim((string) preg_replace('/\s+/', ' ', $priceNode->textContent)) : '';
                $cover = $imgNode ? trim($imgNode->getAttribute('src')) : '';

                if ($title === '') {
                    continue;
                }

                [$priceNumeric, $priceFormatted] = $catalog->parsePrice($priceRaw);

                $scraped[] = [
                    'slug' => $slug,
                    'title' => $title,
                    'price' => $priceNumeric,
                    'price_formatted' => $priceFormatted,
                    'price_raw' => $priceRaw !== '' ? $priceRaw : null,
                    'cover_url' => $cover !== '' ? $cover : null,
                    'detail_url' => $href,
                ];
                $pageCount++;
            }

            $this->line("Halaman {$page}/{$maxPage}: {$pageCount} buku");
        }

        if ($scraped === []) {
            $this->error('Tidak ada buku yang berhasil ditarik.');
            return self::FAILURE;
        }

        $created = 0;
        $updated = 0;

        foreach (array_reverse($scraped) as $item) {
            $existing = EjournalBook::where('slug', $item['slug'])->first();

            if ($existing !== null) {
                $updates = [
                    'title' => $item['title'],
                    'price' => $item['price'],
                    'price_formatted' => $item['price_formatted'],
                    'price_raw' => $item['price_raw'],
                    'detail_url' => $item['detail_url'],
                ];

                // Keep locally uploaded cover intact if admin/submitter uploaded one.
                if (! $existing->cover_path && $item['cover_url'] !== null) {
                    $updates['cover_url'] = $item['cover_url'];
                }

                $existing->update($updates);
                $updated++;
            } else {
                EjournalBook::create([
                    'slug' => $item['slug'],
                    'title' => $item['title'],
                    'category' => 'Buku Ilmiah',
                    'price' => $item['price'],
                    'price_formatted' => $item['price_formatted'],
                    'price_raw' => $item['price_raw'],
                    'cover_url' => $item['cover_url'],
                    'detail_url' => $item['detail_url'],
                    'specs' => [],
                    'synopsis' => [],
                    'is_published' => true,
                    'sort_order' => 0,
                ]);
                $created++;
            }
        }

        $this->info("Sinkronisasi selesai: {$created} buku baru ditambahkan, {$updated} buku diperbarui (data internal & status tayang tetap terjaga).");

        return self::SUCCESS;
    }
}
