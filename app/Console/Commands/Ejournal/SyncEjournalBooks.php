<?php

namespace App\Console\Commands\Ejournal;

use Illuminate\Console\Command;

class SyncEjournalBooks extends Command
{
    protected $signature = 'ejournal:sync-books';

    protected $description = 'Tarik ulang seluruh katalog buku dan harga dari Penerbit Yaguwipa ke database/data/ejournal_books.json';

    public function handle(): int
    {
        $this->info('Menarik katalog buku dari https://penerbityaguwipa.com/catalog ...');

        $books = [];
        $seen = [];
        $maxPage = 1;

        $ctx = stream_context_create([
            'http' => [
                'timeout' => 20,
                'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36\r\n",
            ],
        ]);

        for ($page = 1; $page <= $maxPage; $page++) {
            $url = "https://penerbityaguwipa.com/catalog?page={$page}";
            $html = @file_get_contents($url, false, $ctx);
            if (! $html) {
                $this->warn("Gagal mengambil halaman {$page}.");
                break;
            }

            $dom = new \DOMDocument();
            @$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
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

                $h2 = $xp->query('.//h2[contains(@class, "h2catalog")]', $a)->item(0);
                $priceNode = $xp->query('.//span[contains(@class, "pricecatalog")]', $a)->item(0);
                $imgNode = $xp->query('.//img', $a)->item(0);

                $title = $h2 ? trim(preg_replace('/\s+/', ' ', $h2->textContent)) : '';
                $priceRaw = $priceNode ? trim(preg_replace('/\s+/', ' ', $priceNode->textContent)) : '';
                $cover = $imgNode ? trim($imgNode->getAttribute('src')) : '';

                $priceNumeric = 0;
                if ($priceRaw !== '') {
                    $clean = preg_replace('/,\s*(00|-)$/', '', $priceRaw);
                    $digits = preg_replace('/\D+/', '', $clean);
                    if ($digits !== '') {
                        $priceNumeric = (int) $digits;
                    }
                }

                $priceFormatted = $priceNumeric > 0
                    ? 'Rp ' . number_format($priceNumeric, 0, ',', '.')
                    : ($priceRaw ?: 'Hubungi Penerbit');

                $books[] = [
                    'title' => $title,
                    'slug' => basename((string) (parse_url($href, PHP_URL_PATH) ?? '')),
                    'price' => $priceNumeric,
                    'price_formatted' => $priceFormatted,
                    'price_raw' => $priceRaw,
                    'cover_url' => $cover,
                    'detail_url' => $href,
                ];
                $pageCount++;
            }

            $this->line("Halaman {$page}/{$maxPage}: {$pageCount} buku");
        }

        if ($books === []) {
            $this->error('Tidak ada buku yang berhasil ditarik.');
            return self::FAILURE;
        }

        $outPath = database_path('data/ejournal_books.json');
        if (! is_dir(dirname($outPath))) {
            mkdir(dirname($outPath), 0755, true);
        }

        file_put_contents($outPath, json_encode([
            'source' => 'https://penerbityaguwipa.com/catalog',
            'synced_at' => now()->toIso8601String(),
            'total' => count($books),
            'books' => $books,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        $this->info('Berhasil menyimpan ' . count($books) . ' buku ke database/data/ejournal_books.json');
        return self::SUCCESS;
    }
}
