<?php

namespace App\Models\Ejournal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class EjournalManagerApplication extends Model
{
    protected $connection = 'ejournal';

    protected $table = 'journal_manager_applications';

    public const array ROLE_OPTIONS = [
        'Editorial Board',
        'Editor',
        'Journal Manager',
        'Reviewer',
        'Section Editor',
        'Editor-in-Chief',
    ];

    public const string PROFILE_EXAMPLE_URL = 'https://www.konsultan.denpasarinstitute.com';

    public const string STATEMENT_TEMPLATE_URL = 'https://docs.google.com/document/d/1SMMbp39mQ8rf4j1NELgw3yoQpWS8frmo/edit?usp=sharing&ouid=116710474912686535066&rtpof=true&sd=true';

    protected $fillable = [
        'full_name',
        'whatsapp',
        'affiliation',
        'email',
        'address',
        'field_of_study',
        'has_editorial_experience',
        'roles',
        'journals',
        'short_profile',
        'photo_path',
        'orcid_id',
        'sinta_id',
        'scopus_id',
        'google_scholar_id',
        'willing_to_be_listed',
        'statement_letter_path',
        'cv_path',
    ];

    public static function formatJournalOption(EjournalJournal $journal): string
    {
        $suffix = " ({$journal->code})";

        return str_ends_with($journal->title, $suffix)
            ? $journal->title
            : $journal->title . $suffix;
    }

    public function fileDisk(string $column): ?string
    {
        $path = $this->{$column} ?? null;

        if (! is_string($path) || $path === '') {
            return null;
        }

        if (Storage::disk('local')->exists($path)) {
            return 'local';
        }

        if (Storage::disk('public')->exists($path)) {
            return 'public';
        }

        return null;
    }

    public function hasStoredFile(string $column): bool
    {
        return $this->fileDisk($column) !== null;
    }

    protected function casts(): array
    {
        return [
            'has_editorial_experience' => 'boolean',
            'roles' => 'array',
            'journals' => 'array',
            'willing_to_be_listed' => 'boolean',
        ];
    }
}
