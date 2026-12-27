<?php

namespace App\Http\Controllers\Ejournal\Backoffice;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Ejournal\Backoffice\Concerns\HandlesEjournalUploads;
use App\Models\Ejournal\EjournalJournal;
use App\Models\Ejournal\EjournalManagerApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManagerApplicationController extends Controller
{
    use HandlesEjournalUploads;

    public function index(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));
        $listed = (string) $request->get('listed', 'all');

        $query = EjournalManagerApplication::orderByDesc('created_at');

        if ($listed === 'yes') {
            $query->where('willing_to_be_listed', true);
        } elseif ($listed === 'no') {
            $query->where('willing_to_be_listed', false);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('whatsapp', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('affiliation', 'like', "%{$search}%")
                    ->orWhere('field_of_study', 'like', "%{$search}%");
            });
        }

        $applications = $query->get();
        $availableJournals = EjournalJournal::orderBy('sort_order')->orderBy('id')->get();
        $roleOptions = EjournalManagerApplication::ROLE_OPTIONS;

        return view('backoffice.ejournal.applications', compact('applications', 'availableJournals', 'roleOptions', 'search', 'listed'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $app = EjournalManagerApplication::findOrFail($id);

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:50'],
            'affiliation' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'field_of_study' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', Rule::in(EjournalManagerApplication::ROLE_OPTIONS)],
            'journals' => ['nullable', 'array'],
            'journals.*' => ['nullable', 'string', 'max:255'],
            'short_profile' => ['nullable', 'string', 'max:5000'],
            'orcid_id' => ['nullable', 'string', 'max:100'],
            'sinta_id' => ['nullable', 'string', 'max:100'],
            'scopus_id' => ['nullable', 'string', 'max:100'],
            'google_scholar_id' => ['nullable', 'string', 'max:100'],
            'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:9216'],
            'statement_letter' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
            'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ]);

        $journals = array_values(array_unique(array_filter(
            array_map(static fn ($j): string => trim((string) $j), $validated['journals'] ?? []),
            static fn (string $j): bool => $j !== '',
        )));

        $fileMap = [
            'photo' => ['col' => 'photo_path', 'dir' => 'ejournal/manager-applications/photos', 'remove' => 'remove_photo'],
            'statement_letter' => ['col' => 'statement_letter_path', 'dir' => 'ejournal/manager-applications/statement-letters', 'remove' => 'remove_statement_letter'],
            'cv' => ['col' => 'cv_path', 'dir' => 'ejournal/manager-applications/cvs', 'remove' => 'remove_cv'],
        ];

        $fileUpdates = [];
        foreach ($fileMap as $input => $cfg) {
            $col = $cfg['col'];
            if ($request->hasFile($input)) {
                $this->deleteApplicationFile($app, $col);
                $fileUpdates[$col] = $request->file($input)->store($cfg['dir'], 'local');
            } elseif ($request->boolean($cfg['remove'])) {
                $this->deleteApplicationFile($app, $col);
                $fileUpdates[$col] = null;
            }
        }

        $app->update(array_merge([
            'full_name' => $validated['full_name'],
            'whatsapp' => $validated['whatsapp'],
            'affiliation' => $validated['affiliation'] ?? null,
            'email' => $validated['email'] ?? null,
            'field_of_study' => $validated['field_of_study'] ?? null,
            'address' => $validated['address'] ?? null,
            'has_editorial_experience' => $request->boolean('has_editorial_experience'),
            'roles' => array_values($validated['roles'] ?? []),
            'journals' => $journals,
            'short_profile' => $validated['short_profile'] ?? null,
            'orcid_id' => $validated['orcid_id'] ?? null,
            'sinta_id' => $validated['sinta_id'] ?? null,
            'scopus_id' => $validated['scopus_id'] ?? null,
            'google_scholar_id' => $validated['google_scholar_id'] ?? null,
            'willing_to_be_listed' => $request->boolean('willing_to_be_listed'),
        ], $fileUpdates));

        return back()->with('success', 'Data pendaftar "' . $app->full_name . '" berhasil diperbarui.');
    }

    public function download(int $id, string $type): StreamedResponse
    {
        $column = match ($type) {
            'photo' => 'photo_path',
            'statement' => 'statement_letter_path',
            'cv' => 'cv_path',
            default => abort(404),
        };

        $app = EjournalManagerApplication::findOrFail($id);
        $disk = $app->fileDisk($column);

        if ($disk === null) {
            abort(404, 'Berkas tidak ditemukan.');
        }

        return Storage::disk($disk)->download($app->{$column});
    }

    public function destroy(int $id): RedirectResponse
    {
        $app = EjournalManagerApplication::findOrFail($id);
        foreach (['photo_path', 'statement_letter_path', 'cv_path'] as $col) {
            $this->deleteApplicationFile($app, $col);
        }
        $app->delete();

        return back()->with('success', 'Data pendaftar pengelola berhasil dihapus.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $this->validateBulkIds($request);
        $apps = EjournalManagerApplication::whereIn('id', $ids)->get();
        foreach ($apps as $app) {
            foreach (['photo_path', 'statement_letter_path', 'cv_path'] as $col) {
                $this->deleteApplicationFile($app, $col);
            }
            $app->delete();
        }

        return back()->with('success', $apps->count() . ' data pendaftar terpilih berhasil dihapus.');
    }

    private function deleteApplicationFile(EjournalManagerApplication $app, string $column): void
    {
        $path = $app->{$column} ?? null;
        if (! is_string($path) || $path === '') {
            return;
        }

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                Storage::disk($disk)->delete($path);
            }
        }
    }
}
