<?php

namespace App\Models\Ejournal;

use App\Models\Ejournal\Concerns\HasIndexingLinks;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EjournalJournal extends Model
{
    use HasIndexingLinks;

    protected $connection = 'ejournal';

    protected $table = 'journals';

    public const INDEXING_OPTIONS = [
        'garuda' => 'Garuda',
        'sinta' => 'SINTA',
        'scopus' => 'Scopus',
        'wos' => 'Web of Science',
        'copernicus' => 'Copernicus',
        'others' => 'Others',
    ];

    protected $fillable = [
        'category_id',
        'code',
        'title',
        'description',
        'issn',
        'publisher',
        'official_email',
        'indexing_links',
        'journal_url',
        'cover',
        'ojs_url',
        'submission_url',
        'is_reputable',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'indexing_links' => 'array',
            'is_reputable' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(EjournalCategory::class, 'category_id');
    }
}
