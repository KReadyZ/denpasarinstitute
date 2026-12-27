<?php

namespace App\Models\Ejournal;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class EjournalBook extends Model
{
    protected $table = 'ejournal_books';

    public const array CATEGORY_DEFAULTS = [
        'Buku Referensi',
        'Buku Monograf',
        'Buku Ajar',
        'Buku Teks',
        'Karya Fiksi',
        'Prosiding',
        'Buku Ilmiah',
    ];

    protected $fillable = [
        'title',
        'slug',
        'category',
        'price',
        'price_formatted',
        'price_raw',
        'discount_price',
        'discount_price_formatted',
        'cover_url',
        'cover_path',
        'cover_back_url',
        'cover_back_path',
        'table_of_contents',
        'table_of_contents_file_url',
        'table_of_contents_file_path',
        'authors',
        'isbn',
        'detail_url',
        'specs',
        'synopsis',
        'seller_name',
        'seller_whatsapp',
        'seller_address',
        'seller_ktp',
        'seller_bank_name',
        'seller_bank_account',
        'is_published',
        'sort_order',
        'submitted_at',
    ];

    protected $hidden = [
        'seller_ktp',
        'seller_bank_account',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'discount_price' => 'integer',
            'specs' => 'array',
            'synopsis' => 'array',
            'seller_ktp' => 'encrypted',
            'seller_bank_account' => 'encrypted',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
            'submitted_at' => 'datetime',
        ];
    }

    protected function coverDisplayUrl(): Attribute
    {
        return Attribute::get(function (): string {
            if (is_string($this->cover_path) && $this->cover_path !== '') {
                return Storage::disk('public')->url($this->cover_path);
            }

            return (string) ($this->cover_url ?? '');
        });
    }

    protected function coverBackDisplayUrl(): Attribute
    {
        return Attribute::get(function (): string {
            if (is_string($this->cover_back_path) && $this->cover_back_path !== '') {
                return Storage::disk('public')->url($this->cover_back_path);
            }

            return (string) ($this->cover_back_url ?? '');
        });
    }

    protected function tocFileDisplayUrl(): Attribute
    {
        return Attribute::get(function (): string {
            if (is_string($this->table_of_contents_file_path) && $this->table_of_contents_file_path !== '') {
                return Storage::disk('public')->url($this->table_of_contents_file_path);
            }

            return (string) ($this->table_of_contents_file_url ?? '');
        });
    }

    public function effectivePriceLabel(): string
    {
        if (is_string($this->discount_price_formatted) && $this->discount_price_formatted !== '') {
            return $this->discount_price_formatted;
        }

        return $this->price_formatted ?: ($this->price_raw ?: 'Hubungi Kami');
    }

    public function displayPriceLabel(): string
    {
        return $this->price_formatted ?: ($this->price_raw ?: 'Hubungi Kami');
    }

    public function toBackofficePayload(string $updateUrl): array
    {
        $specs = is_array($this->specs) ? $this->specs : [];
        $synopsis = is_array($this->synopsis) ? $this->synopsis : [];

        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'category' => $this->category ?: 'Buku Ilmiah',
            'proceeding_title' => $specs['Judul Prosiding'] ?? '',
            'seminar_title' => $specs['Judul Seminar / Konferensi'] ?? '',
            'seminar_abbr' => $specs['Singkatan Seminar / Konferensi'] ?? '',
            'price' => $this->price_formatted === 'Gratis' ? 'Gratis' : ($this->price > 0 ? (string) $this->price : ''),
            'discount_price' => $this->discount_price > 0 ? (string) $this->discount_price : '',
            'authors' => $this->authors ?: ($specs['Penulis'] ?? ''),
            'editor' => $specs['Editor'] ?? '',
            'isbn' => $this->isbn ?: ($specs['ISBN'] ?? ''),
            'issn' => $specs['ISSN'] ?? '',
            'publisher' => $specs['Penerbit'] ?? 'Denpasar Institute',
            'organizer' => $specs['Lembaga Penyelenggara'] ?? '',
            'size' => $specs['Ukuran'] ?? '',
            'pages' => $specs['Jumlah Halaman'] ?? '',
            'published_at' => $specs['Bulan & Tahun Terbit'] ?? '',
            'availability' => $specs['Ketersediaan'] ?? '',
            'cover_url' => (string) ($this->cover_url ?? ''),
            'cover_display_url' => $this->cover_display_url,
            'has_cover_file' => is_string($this->cover_path) && $this->cover_path !== '',
            'cover_back_url' => (string) ($this->cover_back_url ?? ''),
            'cover_back_display_url' => $this->cover_back_display_url,
            'has_cover_back_file' => is_string($this->cover_back_path) && $this->cover_back_path !== '',
            'has_toc_file' => is_string($this->table_of_contents_file_path) && $this->table_of_contents_file_path !== '',
            'table_of_contents' => (string) ($this->table_of_contents ?? ''),
            'synopsis' => implode("\n\n", $synopsis),
            'seller_name' => (string) ($this->seller_name ?? ''),
            'seller_wa' => (string) ($this->seller_whatsapp ?? ''),
            'seller_address' => (string) ($this->seller_address ?? ''),
            'seller_ktp' => (string) ($this->seller_ktp ?? ''),
            'seller_bank_name' => (string) ($this->seller_bank_name ?? ''),
            'seller_bank_account' => (string) ($this->seller_bank_account ?? ''),
            'is_published' => (bool) $this->is_published,
            'update_url' => $updateUrl,
        ];
    }
}
