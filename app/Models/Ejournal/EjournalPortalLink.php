<?php

namespace App\Models\Ejournal;

use Illuminate\Database\Eloquent\Model;

class EjournalPortalLink extends Model
{
    protected $connection = 'ejournal';

    protected $table = 'portal_links';

    protected $fillable = ['label', 'url', 'placement', 'sort_order', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function isReputableLink(): bool
    {
        $normalizedLabel = mb_strtolower(trim($this->label));

        return in_array($normalizedLabel, ['reputable journal', 'reputable jurnal'], true)
            || $this->url === '#reputable-journal';
    }

    public function isProceedingLink(): bool
    {
        $normalizedLabel = mb_strtolower(trim($this->label));

        return in_array($normalizedLabel, ['prosiding', 'prosiding jurnal', 'proceedings', 'croshiding', 'crashiding'], true)
            || in_array($this->url, ['#prosiding', '#croshiding', '/prosiding', '/ejournal/prosiding'], true);
    }

    public function isBookLink(): bool
    {
        $normalizedLabel = mb_strtolower(trim($this->label));
        $normalizedUrl = rtrim(mb_strtolower(trim($this->url)), '/');

        return in_array($normalizedLabel, ['book', 'books', 'buku', 'katalog buku'], true)
            || in_array($normalizedUrl, ['/book', '/ejournal/book', 'https://penerbityaguwipa.com/catalog', 'http://penerbityaguwipa.com/catalog'], true);
    }

    public function isManagementLink(): bool
    {
        $normalizedLabel = mb_strtolower(trim($this->label));

        return in_array($normalizedLabel, ['jurnal manajemen', 'manajemen'], true)
            || $this->url === '#pengelola';
    }

    public function resolveNavigationUrl(bool $isSubPage = false): string
    {
        if ($this->isReputableLink()) {
            return route('ejournal.reputable-journals.index');
        }

        if ($this->isProceedingLink()) {
            return route('ejournal.proceedings.index');
        }

        if ($this->isBookLink()) {
            return route('ejournal.books.index');
        }

        if ($isSubPage && str_starts_with($this->url, '#')) {
            return match ($this->url) {
                '#beranda' => route('ejournal.home'),
                '#kontak' => '#kontak',
                default => route('ejournal.home') . $this->url,
            };
        }

        return $this->url;
    }
}
