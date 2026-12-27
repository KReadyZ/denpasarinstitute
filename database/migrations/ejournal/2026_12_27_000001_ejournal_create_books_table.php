<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('ejournal_books')) {
            Schema::create('ejournal_books', function (Blueprint $table) {
                $table->id();
                $table->string('title', 500);
                $table->string('slug', 255)->unique();
                $table->string('category', 120)->default('Buku Ilmiah')->index();
                $table->unsignedBigInteger('price')->default(0);
                $table->string('price_formatted', 100)->default('Hubungi Kami');
                $table->string('price_raw', 100)->nullable();
                $table->unsignedBigInteger('discount_price')->default(0);
                $table->string('discount_price_formatted', 100)->nullable();
                $table->string('cover_url', 2048)->nullable();
                $table->string('cover_path', 500)->nullable();
                $table->string('cover_back_url', 2048)->nullable();
                $table->string('cover_back_path', 500)->nullable();
                $table->longText('table_of_contents')->nullable();
                $table->string('table_of_contents_file_url', 2048)->nullable();
                $table->string('table_of_contents_file_path', 500)->nullable();
                $table->text('authors')->nullable();
                $table->string('isbn', 120)->nullable()->index();
                $table->string('detail_url', 2048)->nullable();
                $table->json('specs')->nullable();
                $table->json('synopsis')->nullable();
                $table->string('seller_name', 255)->nullable();
                $table->string('seller_whatsapp', 60)->nullable();
                $table->text('seller_address')->nullable();
                $table->text('seller_ktp')->nullable();
                $table->string('seller_bank_name', 120)->nullable();
                $table->text('seller_bank_account')->nullable();
                $table->boolean('is_published')->default(true)->index();
                $table->unsignedInteger('sort_order')->default(0)->index();
                $table->timestamp('submitted_at')->nullable();
                $table->timestamps();
            });
        }

        if (app()->runningUnitTests() || DB::table('ejournal_books')->exists()) {
            return;
        }

        $catalogPath = database_path('data/ejournal_books.json');
        if (! is_file($catalogPath)) {
            return;
        }

        $decoded = json_decode((string) file_get_contents($catalogPath), true);
        $rawBooks = is_array($decoded) ? ($decoded['books'] ?? []) : [];
        if (! is_array($rawBooks) || $rawBooks === []) {
            return;
        }

        $now = now();
        $usedSlugs = [];
        $rows = [];

        // Insert in reverse order so index 0 (newest in JSON) gets the highest id.
        foreach (array_reverse(array_values($rawBooks)) as $book) {
            if (! is_array($book)) {
                continue;
            }

            $title = trim((string) ($book['title'] ?? ''));
            if ($title === '') {
                continue;
            }

            $baseSlug = trim((string) ($book['slug'] ?? '')) ?: Str::slug(mb_substr($title, 0, 120));
            if ($baseSlug === '') {
                $baseSlug = 'buku-' . (count($rows) + 1);
            }

            $slug = mb_substr($baseSlug, 0, 240);
            $counter = 2;
            while (isset($usedSlugs[$slug])) {
                $slug = mb_substr($baseSlug, 0, 240) . '-' . $counter++;
            }
            $usedSlugs[$slug] = true;

            $specs = isset($book['specs']) && is_array($book['specs']) ? $book['specs'] : [];
            $synopsis = isset($book['synopsis']) && is_array($book['synopsis']) ? array_values($book['synopsis']) : [];
            $seller = isset($book['seller']) && is_array($book['seller']) ? $book['seller'] : [];

            $rows[] = [
                'title' => $title,
                'slug' => $slug,
                'category' => trim((string) ($book['category'] ?? '')) ?: 'Buku Ilmiah',
                'price' => max(0, (int) ($book['price'] ?? 0)),
                'price_formatted' => trim((string) ($book['price_formatted'] ?? '')) ?: 'Hubungi Kami',
                'price_raw' => isset($book['price_raw']) ? (string) $book['price_raw'] : null,
                'discount_price' => max(0, (int) ($book['discount_price'] ?? 0)),
                'discount_price_formatted' => filled($book['discount_price_formatted'] ?? null) ? (string) $book['discount_price_formatted'] : null,
                'cover_url' => filled($book['cover_url'] ?? null) ? (string) $book['cover_url'] : null,
                'cover_path' => null,
                'cover_back_url' => filled($book['cover_back_url'] ?? null) ? (string) $book['cover_back_url'] : null,
                'cover_back_path' => null,
                'table_of_contents' => filled($book['table_of_contents'] ?? null) ? (string) $book['table_of_contents'] : null,
                'table_of_contents_file_url' => filled($book['table_of_contents_file'] ?? null) ? (string) $book['table_of_contents_file'] : null,
                'table_of_contents_file_path' => null,
                'authors' => filled($book['authors'] ?? null) ? (string) $book['authors'] : null,
                'isbn' => filled($book['isbn'] ?? null) ? (string) $book['isbn'] : null,
                'detail_url' => filled($book['detail_url'] ?? null) ? (string) $book['detail_url'] : null,
                'specs' => json_encode($specs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'synopsis' => json_encode($synopsis, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'seller_name' => filled($seller['name'] ?? null) ? (string) $seller['name'] : null,
                'seller_whatsapp' => filled($seller['whatsapp'] ?? null) ? (string) $seller['whatsapp'] : null,
                'seller_address' => filled($seller['address'] ?? null) ? (string) $seller['address'] : null,
                'seller_ktp' => null,
                'seller_bank_name' => filled($seller['bank_name'] ?? null) ? (string) $seller['bank_name'] : null,
                'seller_bank_account' => null,
                'is_published' => ($book['is_published'] ?? true) !== false,
                'sort_order' => 0,
                'submitted_at' => $book['submitted_at'] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 50) as $chunk) {
            DB::table('ejournal_books')->insert($chunk);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ejournal_books');
    }
};
