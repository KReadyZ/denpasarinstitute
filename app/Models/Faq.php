<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    public const CATEGORY_ICONS = [
        'Tentang Denpasar Institute'           => 'fas fa-building-columns',
        'Program & Pendaftaran (Admission)'    => 'fas fa-graduation-cap',
        'Konsultan, GRCS Club & Kemitraan'     => 'fas fa-handshake',
        'E-Journal & Publikasi'                => 'fas fa-book-open',
        'Lainnya'                              => 'fas fa-circle-question',
    ];

    protected $fillable = [
        'category',
        'category_icon',
        'question',
        'answer',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order'     => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc')->orderBy('id', 'asc');
    }

    public static function iconForCategory(string $category): string
    {
        return self::CATEGORY_ICONS[$category] ?? 'fas fa-circle-question';
    }
}
