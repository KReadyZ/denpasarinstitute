<?php

namespace App\Models\Ejournal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class EjournalSiteSetting extends Model
{
    protected $connection = 'ejournal';

    protected $table = 'site_settings';

    protected $fillable = [
        'site_name',
        'tagline',
        'hero_title',
        'hero_subtitle',
        'hero_note',
        'logo',
        'banner',
        'hero_slides',
        'email',
        'location',
        'footer_description',
        'footer_note',
        'submission_url',
        'member_url',
        'manager_url',
        'journal_shuffle_on_load',
        'journal_auto_shuffle',
        'journal_shuffle_interval_seconds',
    ];

    protected $attributes = [
        'journal_shuffle_on_load' => false,
        'journal_auto_shuffle' => false,
        'journal_shuffle_interval_seconds' => 5,
    ];

    protected function casts(): array
    {
        return [
            'hero_slides' => 'array',
            'journal_shuffle_on_load' => 'boolean',
            'journal_auto_shuffle' => 'boolean',
            'journal_shuffle_interval_seconds' => 'integer',
        ];
    }

    public static function current(): self
    {
        return static::firstOrCreate(
            ['id' => 1],
            [
                'site_name' => 'Denpasar Institute',
                'tagline' => 'Research & Innovation',
                'hero_title' => 'E-Journal Denpasar Institute',
                'hero_subtitle' => 'Portal Resmi Jurnal Ilmiah & Publikasi Akademik Denpasar Institute',
                'hero_note' => 'Dikelola oleh akademisi, peneliti dan mahasiswa seluruh Indonesia.',
                'email' => 'partners@denpasarinstitute.com',
                'location' => 'Denpasar, Bali Indonesia',
                'footer_description' => 'Portal Jurnal Ilmiah resmi dikelola oleh Lembaga Riset & Pengembangan SDM Denpasar Institute',
                'footer_note' => 'Dikelola secara profesional untuk memajukan publikasi penelitian dan diseminasi ilmu pengetahuan.',
            ]
        );
    }

    public function journalShuffleIntervalSeconds(): int
    {
        return max(2, min(120, (int) ($this->journal_shuffle_interval_seconds ?? 5)));
    }

    public function heroBackgroundUrls(): array
    {
        $slides = collect($this->hero_slides ?? [])
            ->filter(fn (mixed $path): bool => is_string($path) && $path !== '' && Storage::disk('public')->exists($path))
            ->map(fn (string $path): string => Storage::disk('public')->url($path))
            ->values()
            ->all();

        if ($slides !== []) {
            return $slides;
        }

        return [
            ($this->banner && Storage::disk('public')->exists($this->banner))
                ? Storage::disk('public')->url($this->banner)
                : asset('images/academic-banner.jpg'),
            asset('images/journal-dummy.jpg'),
        ];
    }
}
