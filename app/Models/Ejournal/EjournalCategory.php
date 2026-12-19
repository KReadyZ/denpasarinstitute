<?php

namespace App\Models\Ejournal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EjournalCategory extends Model
{
    protected $connection = 'ejournal';

    protected $table = 'categories';

    protected $fillable = ['name', 'sort_order'];

    public function journals(): HasMany
    {
        return $this->hasMany(EjournalJournal::class, 'category_id');
    }

    public function proceedings(): HasMany
    {
        return $this->hasMany(EjournalProceeding::class, 'category_id');
    }
}
