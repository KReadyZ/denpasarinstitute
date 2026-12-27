<?php

namespace App\Services\Ejournal;

use App\Models\Ejournal\EjournalBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookCatalogService
{
    public const string COVER_DIR = 'ejournal/books/covers';

    public const string TOC_DIR = 'ejournal/books/tocs';

    /**
     * Parse price input ("Gratis", "0", "Rp 115.000", "115000") into [numeric, formatted].
     *
     * @return array{0: int, 1: string}
     */
    public function parsePrice(string $input, string $emptyFallback = 'Hubungi Kami', bool $treatZeroAsFree = false): array
    {
        $trimmed = trim($input);
        if ($trimmed === '') {
            return [0, $emptyFallback];
        }

        $isFree = mb_strtolower($trimmed) === 'gratis' || ($treatZeroAsFree && $trimmed === '0');
        if ($isFree) {
            return [0, 'Gratis'];
        }

        $clean = preg_replace('/,\s*(00|-)$/', '', $trimmed);
        $digits = preg_replace('/\D+/', '', (string) $clean);
        $numeric = $digits !== '' ? (int) $digits : 0;

        $formatted = $numeric > 0
            ? 'Rp ' . number_format($numeric, 0, ',', '.')
            : $trimmed;

        return [$numeric, $formatted];
    }

    /**
     * Parse optional discount price input into [numeric, formatted].
     *
     * @return array{0: int, 1: ?string}
     */
    public function parseDiscountPrice(string $input): array
    {
        $trimmed = trim($input);
        if ($trimmed === '') {
            return [0, null];
        }

        $clean = preg_replace('/,\s*(00|-)$/', '', $trimmed);
        $digits = preg_replace('/\D+/', '', (string) $clean);
        $numeric = $digits !== '' ? (int) $digits : 0;

        $formatted = $numeric > 0
            ? 'Rp ' . number_format($numeric, 0, ',', '.')
            : $trimmed;

        return [$numeric, $formatted];
    }

    public function uniqueSlug(string $title, ?int $ignoreId = null, int $maxLength = 120): string
    {
        $base = Str::slug(mb_substr($title, 0, $maxLength)) ?: 'buku-' . time();
        $slug = $base;
        $counter = 2;

        while (
            EjournalBook::where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = mb_substr($base, 0, 240) . '-' . $counter++;
        }

        return $slug;
    }

    /**
     * @param  array<string, mixed>  $validated
     * @param  array<string, string>|null  $existingSpecs
     * @return array<string, string>
     */
    public function buildSpecs(array $validated, string $category, ?array $existingSpecs = null): array
    {
        $specs = is_array($existingSpecs) ? $existingSpecs : [];

        $setSpec = function (string $key, ?string $value) use (&$specs): void {
            $clean = trim((string) $value);
            if ($clean !== '') {
                $specs[$key] = $clean;
            } else {
                unset($specs[$key]);
            }
        };

        $setSpec('Judul Prosiding', $validated['proceeding_title'] ?? null);
        $setSpec('Judul Seminar / Konferensi', $validated['seminar_title'] ?? null);
        $setSpec('Singkatan Seminar / Konferensi', $validated['seminar_abbr'] ?? null);
        $setSpec('Penulis', $validated['authors'] ?? null);
        $setSpec('Editor', $validated['editor'] ?? null);
        $setSpec('Penerbit', trim((string) ($validated['publisher'] ?? '')) ?: 'Denpasar Institute');
        $setSpec('Lembaga Penyelenggara', $validated['organizer'] ?? null);
        $setSpec('Kategori', $category);
        $setSpec('ISBN', $validated['isbn'] ?? null);
        $setSpec('ISSN', $validated['issn'] ?? null);
        $setSpec('Ukuran', $validated['size'] ?? null);
        $setSpec('Jumlah Halaman', $validated['pages'] ?? null);
        $setSpec('Bulan & Tahun Terbit', $validated['published_at'] ?? null);

        if (array_key_exists('availability', $validated)) {
            $setSpec('Ketersediaan', $validated['availability'] ?? null);
        }

        return $specs;
    }

    /**
     * @return list<string>
     */
    public function parseSynopsis(?string $raw): array
    {
        $trimmed = trim((string) $raw);
        if ($trimmed === '') {
            return [];
        }

        if (preg_match('/<[a-z][\s\S]*>/i', $trimmed)) {
            return [$trimmed];
        }

        return array_values(array_filter(
            array_map('trim', preg_split('/\R{1,}/u', $trimmed) ?: []),
            static fn (string $line): bool => $line !== '',
        ));
    }

    public function deletePublicFile(?string $path): void
    {
        if (! is_string($path) || $path === '' || str_contains($path, '..')) {
            return;
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');
        if (Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
    }

    public function submitFromPortal(Request $request): EjournalBook
    {
        $validated = $request->validateWithBag('bookSubmission', [
            'title' => ['required', 'string', 'max:500'],
            'category' => ['nullable', 'string', 'max:120'],
            'proceeding_title' => ['nullable', 'string', 'max:255'],
            'seminar_title' => ['nullable', 'string', 'max:255'],
            'seminar_abbr' => ['nullable', 'string', 'max:120'],
            'editor' => ['nullable', 'string', 'max:500'],
            'authors' => ['required', 'string', 'max:1000'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'organizer' => ['nullable', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:120'],
            'issn' => ['nullable', 'string', 'max:120'],
            'size' => ['nullable', 'string', 'max:120'],
            'pages' => ['nullable', 'string', 'max:60'],
            'published_at' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:20000'],
            'price' => ['required', 'string', 'max:100'],
            'discount_price' => ['nullable', 'string', 'max:100'],
            'seller_name' => ['required', 'string', 'max:255'],
            'seller_wa' => ['required', 'string', 'max:60'],
            'seller_address' => ['nullable', 'string', 'max:1000'],
            'seller_ktp' => ['nullable', 'string', 'max:60'],
            'seller_bank_name' => ['nullable', 'string', 'max:120'],
            'seller_bank_account' => ['nullable', 'string', 'max:120'],
            'cover_front' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'cover_back' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'table_of_contents_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp', 'max:10240'],
            'table_of_contents' => ['nullable', 'string', 'max:20000'],
        ]);

        $title = trim($validated['title']);
        $category = trim((string) ($validated['category'] ?? '')) ?: 'Buku Ilmiah';
        [$price, $priceFormatted] = $this->parsePrice($validated['price'], 'Gratis', true);
        [$discountPrice, $discountFormatted] = $this->parseDiscountPrice((string) ($validated['discount_price'] ?? ''));

        $coverPath = $request->hasFile('cover_front')
            ? $request->file('cover_front')->store(self::COVER_DIR, 'public')
            : null;
        $coverBackPath = $request->hasFile('cover_back')
            ? $request->file('cover_back')->store(self::COVER_DIR, 'public')
            : null;
        $tocFilePath = $request->hasFile('table_of_contents_file')
            ? $request->file('table_of_contents_file')->store(self::TOC_DIR, 'public')
            : null;

        try {
            return DB::transaction(function () use (
                $validated,
                $title,
                $category,
                $price,
                $priceFormatted,
                $discountPrice,
                $discountFormatted,
                $coverPath,
                $coverBackPath,
                $tocFilePath,
            ): EjournalBook {
                return EjournalBook::create([
                    'title' => $title,
                    'slug' => $this->uniqueSlug($title, null, 60),
                    'category' => $category,
                    'price' => $price,
                    'price_formatted' => $priceFormatted,
                    'price_raw' => $priceFormatted,
                    'discount_price' => $discountPrice,
                    'discount_price_formatted' => $discountFormatted,
                    'cover_url' => null,
                    'cover_path' => $coverPath,
                    'cover_back_url' => null,
                    'cover_back_path' => $coverBackPath,
                    'table_of_contents' => $this->nullableTrim($validated['table_of_contents'] ?? null),
                    'table_of_contents_file_url' => null,
                    'table_of_contents_file_path' => $tocFilePath,
                    'authors' => trim($validated['authors']),
                    'isbn' => $this->nullableTrim($validated['isbn'] ?? null),
                    'specs' => $this->buildSpecs($validated, $category),
                    'synopsis' => $this->parseSynopsis($validated['description']),
                    'seller_name' => trim($validated['seller_name']),
                    'seller_whatsapp' => trim($validated['seller_wa']),
                    'seller_address' => $this->nullableTrim($validated['seller_address'] ?? null),
                    'seller_ktp' => $this->nullableTrim($validated['seller_ktp'] ?? null),
                    'seller_bank_name' => $this->nullableTrim($validated['seller_bank_name'] ?? null),
                    'seller_bank_account' => $this->nullableTrim($validated['seller_bank_account'] ?? null),
                    'is_published' => false,
                    'sort_order' => 0,
                    'submitted_at' => now(),
                ]);
            });
        } catch (\Throwable $e) {
            $this->deletePublicFile($coverPath);
            $this->deletePublicFile($coverBackPath);
            $this->deletePublicFile($tocFilePath);
            throw $e;
        }
    }

    public function saveFromBackoffice(Request $request, ?EjournalBook $existing = null): EjournalBook
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:500'],
            'category' => ['nullable', 'string', 'max:120'],
            'proceeding_title' => ['nullable', 'string', 'max:255'],
            'seminar_title' => ['nullable', 'string', 'max:255'],
            'seminar_abbr' => ['nullable', 'string', 'max:120'],
            'price' => ['nullable', 'string', 'max:100'],
            'discount_price' => ['nullable', 'string', 'max:100'],
            'authors' => ['nullable', 'string', 'max:1000'],
            'editor' => ['nullable', 'string', 'max:500'],
            'isbn' => ['nullable', 'string', 'max:120'],
            'issn' => ['nullable', 'string', 'max:120'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'organizer' => ['nullable', 'string', 'max:255'],
            'size' => ['nullable', 'string', 'max:120'],
            'pages' => ['nullable', 'string', 'max:60'],
            'published_at' => ['nullable', 'string', 'max:120'],
            'availability' => ['nullable', 'string', 'max:120'],
            'cover_url' => ['nullable', 'url:http,https', 'max:2048'],
            'cover_file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'cover_back_url' => ['nullable', 'url:http,https', 'max:2048'],
            'cover_back_file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'table_of_contents' => ['nullable', 'string', 'max:20000'],
            'table_of_contents_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp', 'max:10240'],
            'synopsis' => ['nullable', 'string', 'max:20000'],
            'seller_name' => ['nullable', 'string', 'max:255'],
            'seller_wa' => ['nullable', 'string', 'max:60'],
            'seller_address' => ['nullable', 'string', 'max:1000'],
            'seller_ktp' => ['nullable', 'string', 'max:60'],
            'seller_bank_name' => ['nullable', 'string', 'max:120'],
            'seller_bank_account' => ['nullable', 'string', 'max:120'],
        ]);

        $title = trim($validated['title']);
        $category = trim((string) ($validated['category'] ?? '')) ?: 'Buku Ilmiah';
        [$price, $priceFormatted] = $this->parsePrice((string) ($validated['price'] ?? ''));
        [$discountPrice, $discountFormatted] = $this->parseDiscountPrice((string) ($validated['discount_price'] ?? ''));

        $filesToDelete = [];
        $newUploadedFiles = [];

        [$coverUrl, $coverPath] = $this->resolveImageAsset(
            $request,
            'cover_file',
            'cover_url',
            'remove_cover',
            $validated['cover_url'] ?? null,
            $existing?->cover_url,
            $existing?->cover_path,
            $filesToDelete,
            $newUploadedFiles,
        );

        [$coverBackUrl, $coverBackPath] = $this->resolveImageAsset(
            $request,
            'cover_back_file',
            'cover_back_url',
            'remove_cover_back',
            $validated['cover_back_url'] ?? null,
            $existing?->cover_back_url,
            $existing?->cover_back_path,
            $filesToDelete,
            $newUploadedFiles,
        );

        $tocFileUrl = $existing?->table_of_contents_file_url;
        $tocFilePath = $existing?->table_of_contents_file_path;
        if ($request->hasFile('table_of_contents_file')) {
            if ($tocFilePath) {
                $filesToDelete[] = $tocFilePath;
            }
            $tocFilePath = $request->file('table_of_contents_file')->store(self::TOC_DIR, 'public');
            $newUploadedFiles[] = $tocFilePath;
            $tocFileUrl = null;
        } elseif ($request->boolean('remove_toc_file')) {
            if ($tocFilePath) {
                $filesToDelete[] = $tocFilePath;
            }
            $tocFilePath = null;
            $tocFileUrl = null;
        }

        $data = [
            'title' => $title,
            'category' => $category,
            'price' => $price,
            'price_formatted' => $priceFormatted,
            'price_raw' => $priceFormatted,
            'discount_price' => $discountPrice,
            'discount_price_formatted' => $discountFormatted,
            'cover_url' => $coverUrl,
            'cover_path' => $coverPath,
            'cover_back_url' => $coverBackUrl,
            'cover_back_path' => $coverBackPath,
            'table_of_contents' => $this->nullableTrim($validated['table_of_contents'] ?? ($existing?->table_of_contents)),
            'table_of_contents_file_url' => $tocFileUrl,
            'table_of_contents_file_path' => $tocFilePath,
            'authors' => $this->nullableTrim($validated['authors'] ?? null),
            'isbn' => $this->nullableTrim($validated['isbn'] ?? null),
            'specs' => $this->buildSpecs($validated, $category, $existing?->specs),
            'synopsis' => $this->parseSynopsis($validated['synopsis'] ?? null),
            'seller_name' => $this->nullableTrim($validated['seller_name'] ?? $existing?->seller_name),
            'seller_whatsapp' => $this->nullableTrim($validated['seller_wa'] ?? $existing?->seller_whatsapp),
            'seller_address' => $this->nullableTrim($validated['seller_address'] ?? $existing?->seller_address),
            'seller_ktp' => $this->nullableTrim($validated['seller_ktp'] ?? $existing?->seller_ktp),
            'seller_bank_name' => $this->nullableTrim($validated['seller_bank_name'] ?? $existing?->seller_bank_name),
            'seller_bank_account' => $this->nullableTrim($validated['seller_bank_account'] ?? $existing?->seller_bank_account),
            'is_published' => $request->boolean('is_published', true),
        ];

        try {
            $book = DB::transaction(function () use ($existing, $data, $title): EjournalBook {
                if ($existing !== null) {
                    $existing->update($data);

                    return $existing->fresh();
                }

                $data['slug'] = $this->uniqueSlug($title);
                $data['sort_order'] = 0;

                return EjournalBook::create($data);
            });
        } catch (\Throwable $e) {
            foreach ($newUploadedFiles as $path) {
                $this->deletePublicFile($path);
            }
            throw $e;
        }

        foreach ($filesToDelete as $oldPath) {
            $this->deletePublicFile($oldPath);
        }

        return $book;
    }

    public function delete(EjournalBook $book): void
    {
        $paths = array_filter([
            $book->cover_path,
            $book->cover_back_path,
            $book->table_of_contents_file_path,
        ]);

        DB::transaction(function () use ($book): void {
            $book->delete();
        });

        foreach ($paths as $path) {
            $this->deletePublicFile($path);
        }
    }

    public function importFromJson(?string $path = null): int
    {
        $catalogPath = $path ?: database_path('data/ejournal_books.json');
        if (! is_file($catalogPath)) {
            return 0;
        }

        $decoded = json_decode((string) file_get_contents($catalogPath), true);
        $rawBooks = is_array($decoded) ? ($decoded['books'] ?? []) : [];
        if (! is_array($rawBooks) || $rawBooks === []) {
            return 0;
        }

        $imported = 0;
        foreach (array_reverse(array_values($rawBooks)) as $book) {
            if (! is_array($book)) {
                continue;
            }

            $title = trim((string) ($book['title'] ?? ''));
            if ($title === '') {
                continue;
            }

            $slug = trim((string) ($book['slug'] ?? '')) ?: Str::slug(mb_substr($title, 0, 120));
            if ($slug === '' || EjournalBook::where('slug', $slug)->exists()) {
                continue;
            }

            $seller = is_array($book['seller'] ?? null) ? $book['seller'] : [];

            EjournalBook::create([
                'title' => $title,
                'slug' => mb_substr($slug, 0, 255),
                'category' => trim((string) ($book['category'] ?? '')) ?: 'Buku Ilmiah',
                'price' => max(0, (int) ($book['price'] ?? 0)),
                'price_formatted' => trim((string) ($book['price_formatted'] ?? '')) ?: 'Hubungi Kami',
                'price_raw' => $this->nullableTrim($book['price_raw'] ?? null),
                'discount_price' => max(0, (int) ($book['discount_price'] ?? 0)),
                'discount_price_formatted' => $this->nullableTrim($book['discount_price_formatted'] ?? null),
                'cover_url' => $this->nullableTrim($book['cover_url'] ?? null),
                'cover_back_url' => $this->nullableTrim($book['cover_back_url'] ?? null),
                'table_of_contents' => $this->nullableTrim($book['table_of_contents'] ?? null),
                'table_of_contents_file_url' => $this->nullableTrim($book['table_of_contents_file'] ?? null),
                'authors' => $this->nullableTrim($book['authors'] ?? null),
                'isbn' => $this->nullableTrim($book['isbn'] ?? null),
                'detail_url' => $this->nullableTrim($book['detail_url'] ?? null),
                'specs' => is_array($book['specs'] ?? null) ? $book['specs'] : [],
                'synopsis' => is_array($book['synopsis'] ?? null) ? array_values($book['synopsis']) : [],
                'seller_name' => $this->nullableTrim($seller['name'] ?? null),
                'seller_whatsapp' => $this->nullableTrim($seller['whatsapp'] ?? null),
                'seller_address' => $this->nullableTrim($seller['address'] ?? null),
                'seller_ktp' => $this->nullableTrim($seller['ktp'] ?? null),
                'seller_bank_name' => $this->nullableTrim($seller['bank_name'] ?? null),
                'seller_bank_account' => $this->nullableTrim($seller['bank_account'] ?? null),
                'is_published' => ($book['is_published'] ?? true) !== false,
                'sort_order' => 0,
                'submitted_at' => $book['submitted_at'] ?? null,
            ]);

            $imported++;
        }

        return $imported;
    }

    /**
     * @param  list<string>  $filesToDelete
     * @param  list<string>  $newUploadedFiles
     * @return array{0: ?string, 1: ?string}
     */
    private function resolveImageAsset(
        Request $request,
        string $fileField,
        string $urlField,
        string $removeField,
        ?string $submittedUrl,
        ?string $existingUrl,
        ?string $existingPath,
        array &$filesToDelete,
        array &$newUploadedFiles,
    ): array {
        if ($request->hasFile($fileField)) {
            if ($existingPath) {
                $filesToDelete[] = $existingPath;
            }
            $newPath = $request->file($fileField)->store(self::COVER_DIR, 'public');
            $newUploadedFiles[] = $newPath;

            return [null, $newPath];
        }

        if ($request->boolean($removeField)) {
            if ($existingPath) {
                $filesToDelete[] = $existingPath;
            }

            return [null, null];
        }

        $trimmedUrl = $this->nullableTrim($submittedUrl);
        if ($trimmedUrl !== null) {
            if ($existingPath) {
                $filesToDelete[] = $existingPath;
            }

            return [$trimmedUrl, null];
        }

        if ($existingPath) {
            return [null, $existingPath];
        }

        // If the URL field wasn't sent at all, keep the existing external URL.
        if (! $request->exists($urlField)) {
            return [$this->nullableTrim($existingUrl), null];
        }

        return [null, null];
    }

    private function nullableTrim(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed !== '' ? $trimmed : null;
    }
}
