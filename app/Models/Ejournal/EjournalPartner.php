<?php

namespace App\Models\Ejournal;

use Illuminate\Database\Eloquent\Model;

class EjournalPartner extends Model
{
    protected $connection = 'ejournal';

    protected $table = 'partners';

    public const CATEGORY_OPTIONS = [
        'MITRA INDUSTRI' => 'MITRA INDUSTRI',
        'MITRA AKADEMIK' => 'MITRA AKADEMIK',
        'MITRA INTERNASIONAL' => 'MITRA INTERNASIONAL',
    ];

    protected $fillable = [
        'name',
        'category',
        'row_number',
        'logo',
        'url',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'row_number' => 'integer',
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }
}
