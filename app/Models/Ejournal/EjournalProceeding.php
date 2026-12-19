<?php

namespace App\Models\Ejournal;

use App\Models\Ejournal\Concerns\HasIndexingLinks;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EjournalProceeding extends Model
{
    use HasIndexingLinks;

    protected $connection = 'ejournal';

    protected $table = 'proceedings';

    protected $fillable = [
        'category_id',
        'code',
        'title',
        'description',
        'isbn_issn',
        'organizer',
        'event_date',
        'location',
        'publisher',
        'indexing_links',
        'detail_url',
        'proceeding_url',
        'cover',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'indexing_links' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(EjournalCategory::class, 'category_id');
    }
}
