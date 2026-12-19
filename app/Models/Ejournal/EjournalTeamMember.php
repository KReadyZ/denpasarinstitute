<?php

namespace App\Models\Ejournal;

use Illuminate\Database\Eloquent\Model;

class EjournalTeamMember extends Model
{
    protected $connection = 'ejournal';

    protected $table = 'team_members';

    protected $fillable = [
        'name',
        'initials',
        'institution',
        'journals',
        'role',
        'photo',
        'sinta_url',
        'scopus_url',
        'orcid_url',
        'google_scholar_url',
        'others_url',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }
}
