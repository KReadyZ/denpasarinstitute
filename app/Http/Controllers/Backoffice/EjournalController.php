<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Ejournal\EjournalCategory;
use App\Models\Ejournal\EjournalJournal;
use App\Models\Ejournal\EjournalManagerApplication;
use App\Models\Ejournal\EjournalPartner;
use App\Models\Ejournal\EjournalPortalLink;
use App\Models\Ejournal\EjournalProceeding;
use App\Models\Ejournal\EjournalSiteSetting;
use App\Models\Ejournal\EjournalTeamMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EjournalController extends Controller
{
    private const PORTAL_LINK_URL_REGEX = '~^(https?://[^\s]+|/[a-zA-Z0-9_/-]*|#[a-zA-Z][a-zA-Z0-9_-]*)$~';

    private const MAX_HERO_SLIDES = 10;

    /* ==================== HELPER ==================== */
    /**
     * Parse dynamic repeater items (indexing_items) or legacy associative map (indexing_links).
     *
     * @param  class-string<EjournalJournal|EjournalProceeding>  $modelClass
     * @return array<string, string>|null
     *
     * @throws ValidationException
     */
    private function parseIndexingLinks(Request $request, string $modelClass): ?array
    {
        if ($request->has('indexing_items') || $request->boolean('indexing_items_present')) {
            $rawItems = $request->input('indexing_items', []);
            if ($rawItems === null || $rawItems === '') {
                return null;
            }
            if (! is_array($rawItems)) {
                throw ValidationException::withMessages([
                    'indexing_items' => 'Format tautan pengindex tidak valid.',
                ]);
            }

            $normalizedItems = [];
            $seen = [];

            foreach ($rawItems as $index => $item) {
                if (! is_array($item)) {
                    continue;
                }

                $label = trim((string) ($item['label'] ?? ''));
                $url = trim((string) ($item['url'] ?? ''));

                if ($label === '' && $url === '') {
                    continue;
                }

                if ($label === '') {
                    throw ValidationException::withMessages([
                        "indexing_items.{$index}.label" => 'Nama pengindex wajib diisi jika URL diisi.',
                    ]);
                }

                if (mb_strlen($label) > 100) {
                    throw ValidationException::withMessages([
                        "indexing_items.{$index}.label" => 'Nama pengindex "'.$label.'" maksimal 100 karakter.',
                    ]);
                }

                if (! $this->isValidHttpUrl($url)) {
                    throw ValidationException::withMessages([
                        "indexing_items.{$index}.url" => 'URL pengindex "'.$label.'" harus berupa alamat http:// atau https:// yang valid.',
                    ]);
                }

                $key = mb_strtolower($modelClass::normalizeIndexingKey($label));
                if (isset($seen[$key])) {
                    throw ValidationException::withMessages([
                        'indexing_items' => 'Nama pengindex "'.$label.'" tidak boleh duplikat.',
                    ]);
                }

                $seen[$key] = true;
                $normalizedItems[] = ['label' => $label, 'url' => $url];
            }

            return $modelClass::repeaterItemsToIndexingLinks($normalizedItems);
        }

        $legacy = $request->input('indexing_links', []);
        if (! is_array($legacy)) {
            return null;
        }

        $links = [];
        foreach ($legacy as $key => $value) {
            $url = trim((string) $value);
            if ($url === '') {
                continue;
            }
            if (! $this->isValidHttpUrl($url)) {
                throw ValidationException::withMessages([
                    "indexing_links.{$key}" => 'URL pengindex "'.$key.'" harus berupa alamat http:// atau https:// yang valid.',
                ]);
            }
            $links[$modelClass::normalizeIndexingKey((string) $key)] = $url;
        }

        return $links !== [] ? $links : null;
    }

    private function isValidHttpUrl(string $url): bool
    {
        if ($url === '' || mb_strlen($url) > 2048) {
            return false;
        }

        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true);
    }

    private function deletePublicFile(?string $path): void
    {
        if (! is_string($path) || $path === '' || str_contains($path, '..')) {
            return;
        }
        $normalized = ltrim(str_replace('\\', '/', $path), '/');
        if (Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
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

    /**
     * @return list<int>
     */
    private function validateBulkIds(Request $request): array
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ], [
            'ids.required' => 'Pilih minimal satu data terlebih dahulu.',
            'ids.min' => 'Pilih minimal satu data terlebih dahulu.',
        ]);

        return array_values(array_unique(array_map('intval', $validated['ids'])));
    }

    /* ==================== JURNAL & REPUTABLE ==================== */
    public function journalsIndex(Request $request): View
    {
        $type = (string) $request->get('type', 'all');
        $status = (string) $request->get('status', 'all');
        $search = trim((string) $request->get('q', ''));

        $query = EjournalJournal::with('category')->orderBy('is_reputable')->orderBy('sort_order')->orderBy('id');
        if ($type === 'regular') {
            $query->where('is_reputable', false);
        } elseif ($type === 'reputable') {
            $query->where('is_reputable', true);
        }

        if ($status === 'published') {
            $query->where('is_published', true);
        } elseif ($status === 'draft') {
            $query->where('is_published', false);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('issn', 'like', "%{$search}%");
            });
        }

        $journals = $query->get();
        $categories = EjournalCategory::orderBy('sort_order')->orderBy('name')->get();
        $counts = [
            'all' => EjournalJournal::count(),
            'regular' => EjournalJournal::where('is_reputable', false)->count(),
            'reputable' => EjournalJournal::where('is_reputable', true)->count(),
            'published' => EjournalJournal::where('is_published', true)->count(),
            'draft' => EjournalJournal::where('is_published', false)->count(),
        ];

        return view('backoffice.ejournal.journals', compact('journals', 'categories', 'type', 'status', 'search', 'counts'));
    }

    public function journalsStore(Request $request): RedirectResponse
    {
        if ($request->has('code')) {
            $request->merge(['code' => trim((string) $request->input('code'))]);
        }

        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:ejournal.journals,code',
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:ejournal.categories,id',
            'description' => 'required|string|max:10000',
            'issn' => 'nullable|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'official_email' => 'nullable|email|max:255',
            'journal_url' => 'nullable|url:http,https|max:2048',
            'ojs_url' => 'nullable|url:http,https|max:2048',
            'submission_url' => 'nullable|url:http,https|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'cover' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $indexingLinks = $this->parseIndexingLinks($request, EjournalJournal::class);
        $coverPath = $request->hasFile('cover') ? $request->file('cover')->store('journals', 'public') : null;

        EjournalJournal::create([
            'category_id' => $validated['category_id'] ?? null,
            'code' => $validated['code'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'issn' => $validated['issn'] ?? null,
            'publisher' => $validated['publisher'] ?? null,
            'official_email' => $validated['official_email'] ?? null,
            'journal_url' => $validated['journal_url'] ?? null,
            'ojs_url' => $validated['ojs_url'] ?? null,
            'submission_url' => $validated['submission_url'] ?? null,
            'indexing_links' => $indexingLinks,
            'cover' => $coverPath,
            'is_reputable' => $request->boolean('is_reputable'),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return back()->with('success', 'Jurnal E-Journal berhasil ditambahkan.');
    }

    public function journalsUpdate(Request $request, int $id): RedirectResponse
    {
        $journal = EjournalJournal::findOrFail($id);

        if ($request->has('code')) {
            $request->merge(['code' => trim((string) $request->input('code'))]);
        }

        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:ejournal.journals,code,' . $journal->id,
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:ejournal.categories,id',
            'description' => 'required|string|max:10000',
            'issn' => 'nullable|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'official_email' => 'nullable|email|max:255',
            'journal_url' => 'nullable|url:http,https|max:2048',
            'ojs_url' => 'nullable|url:http,https|max:2048',
            'submission_url' => 'nullable|url:http,https|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'cover' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $indexingLinks = $this->parseIndexingLinks($request, EjournalJournal::class);
        $coverPath = $journal->cover;

        if ($request->hasFile('cover')) {
            $this->deletePublicFile($coverPath);
            $coverPath = $request->file('cover')->store('journals', 'public');
        } elseif ($request->boolean('remove_cover')) {
            $this->deletePublicFile($coverPath);
            $coverPath = null;
        }

        $journal->update([
            'category_id' => $validated['category_id'] ?? null,
            'code' => $validated['code'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'issn' => $validated['issn'] ?? null,
            'publisher' => $validated['publisher'] ?? null,
            'official_email' => $validated['official_email'] ?? null,
            'journal_url' => $validated['journal_url'] ?? null,
            'ojs_url' => $validated['ojs_url'] ?? null,
            'submission_url' => $validated['submission_url'] ?? null,
            'indexing_links' => $indexingLinks,
            'cover' => $coverPath,
            'is_reputable' => $request->boolean('is_reputable'),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return back()->with('success', 'Jurnal "' . $journal->code . '" berhasil diperbarui.');
    }

    public function journalsTogglePublish(int $id): RedirectResponse
    {
        $journal = EjournalJournal::findOrFail($id);
        $journal->is_published = ! $journal->is_published;
        $journal->save();

        return back()->with('success', 'Status publikasi jurnal "' . $journal->code . '" berhasil diubah.');
    }

    public function journalsDestroy(int $id): RedirectResponse
    {
        $journal = EjournalJournal::findOrFail($id);
        $this->deletePublicFile($journal->cover);
        $journal->delete();

        return back()->with('success', 'Jurnal berhasil dihapus.');
    }

    public function journalsBulkDestroy(Request $request): RedirectResponse
    {
        $ids = $this->validateBulkIds($request);
        $journals = EjournalJournal::whereIn('id', $ids)->get();
        foreach ($journals as $journal) {
            $this->deletePublicFile($journal->cover);
            $journal->delete();
        }

        return back()->with('success', $journals->count() . ' jurnal terpilih berhasil dihapus.');
    }

    /* ==================== KATEGORI JURNAL ==================== */
    public function categoriesIndex(): View
    {
        $categories = EjournalCategory::withCount(['journals', 'proceedings'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('backoffice.ejournal.categories', compact('categories'));
    }

    public function categoriesStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:ejournal.categories,name',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        EjournalCategory::create([
            'name' => $validated['name'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return back()->with('success', 'Kategori E-Journal berhasil ditambahkan.');
    }

    public function categoriesUpdate(Request $request, int $id): RedirectResponse
    {
        $category = EjournalCategory::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:ejournal.categories,name,' . $category->id,
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $category->update([
            'name' => $validated['name'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return back()->with('success', 'Kategori E-Journal berhasil diperbarui.');
    }

    public function categoriesDestroy(int $id): RedirectResponse
    {
        EjournalCategory::findOrFail($id)->delete();

        return back()->with('success', 'Kategori E-Journal berhasil dihapus.');
    }

    public function categoriesBulkDestroy(Request $request): RedirectResponse
    {
        $ids = $this->validateBulkIds($request);
        $deleted = EjournalCategory::whereIn('id', $ids)->delete();

        return back()->with('success', $deleted . ' kategori terpilih berhasil dihapus.');
    }

    /* ==================== PROSIDING ==================== */
    public function proceedingsIndex(Request $request): View
    {
        $status = (string) $request->get('status', 'all');
        $search = trim((string) $request->get('q', ''));

        $query = EjournalProceeding::with('category')->orderBy('sort_order')->orderBy('id');

        if ($status === 'published') {
            $query->where('is_published', true);
        } elseif ($status === 'draft') {
            $query->where('is_published', false);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('isbn_issn', 'like', "%{$search}%")
                    ->orWhere('organizer', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('publisher', 'like', "%{$search}%");
            });
        }

        $proceedings = $query->get();
        $categories = EjournalCategory::orderBy('sort_order')->orderBy('name')->get();
        $counts = [
            'all' => EjournalProceeding::count(),
            'published' => EjournalProceeding::where('is_published', true)->count(),
            'draft' => EjournalProceeding::where('is_published', false)->count(),
        ];

        return view('backoffice.ejournal.proceedings', compact('proceedings', 'categories', 'status', 'search', 'counts'));
    }

    public function proceedingsStore(Request $request): RedirectResponse
    {
        if ($request->has('code')) {
            $request->merge(['code' => trim((string) $request->input('code'))]);
        }

        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:ejournal.proceedings,code',
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:ejournal.categories,id',
            'description' => 'required|string|max:10000',
            'isbn_issn' => 'nullable|string|max:255',
            'organizer' => 'nullable|string|max:255',
            'event_date' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'detail_url' => 'nullable|url:http,https|max:2048',
            'proceeding_url' => 'nullable|url:http,https|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'cover' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $indexingLinks = $this->parseIndexingLinks($request, EjournalProceeding::class);
        $coverPath = $request->hasFile('cover') ? $request->file('cover')->store('proceedings', 'public') : null;

        EjournalProceeding::create([
            'category_id' => $validated['category_id'] ?? null,
            'code' => $validated['code'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'isbn_issn' => $validated['isbn_issn'] ?? null,
            'organizer' => $validated['organizer'] ?? null,
            'event_date' => $validated['event_date'] ?? null,
            'location' => $validated['location'] ?? null,
            'publisher' => $validated['publisher'] ?? null,
            'detail_url' => $validated['detail_url'] ?? null,
            'proceeding_url' => $validated['proceeding_url'] ?? null,
            'indexing_links' => $indexingLinks,
            'cover' => $coverPath,
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return back()->with('success', 'Prosiding berhasil ditambahkan.');
    }

    public function proceedingsUpdate(Request $request, int $id): RedirectResponse
    {
        $proceeding = EjournalProceeding::findOrFail($id);

        if ($request->has('code')) {
            $request->merge(['code' => trim((string) $request->input('code'))]);
        }

        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:ejournal.proceedings,code,' . $proceeding->id,
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:ejournal.categories,id',
            'description' => 'required|string|max:10000',
            'isbn_issn' => 'nullable|string|max:255',
            'organizer' => 'nullable|string|max:255',
            'event_date' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'detail_url' => 'nullable|url:http,https|max:2048',
            'proceeding_url' => 'nullable|url:http,https|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'cover' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $indexingLinks = $this->parseIndexingLinks($request, EjournalProceeding::class);
        $coverPath = $proceeding->cover;

        if ($request->hasFile('cover')) {
            $this->deletePublicFile($coverPath);
            $coverPath = $request->file('cover')->store('proceedings', 'public');
        } elseif ($request->boolean('remove_cover')) {
            $this->deletePublicFile($coverPath);
            $coverPath = null;
        }

        $proceeding->update([
            'category_id' => $validated['category_id'] ?? null,
            'code' => $validated['code'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'isbn_issn' => $validated['isbn_issn'] ?? null,
            'organizer' => $validated['organizer'] ?? null,
            'event_date' => $validated['event_date'] ?? null,
            'location' => $validated['location'] ?? null,
            'publisher' => $validated['publisher'] ?? null,
            'detail_url' => $validated['detail_url'] ?? null,
            'proceeding_url' => $validated['proceeding_url'] ?? null,
            'indexing_links' => $indexingLinks,
            'cover' => $coverPath,
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return back()->with('success', 'Prosiding berhasil diperbarui.');
    }

    public function proceedingsTogglePublish(int $id): RedirectResponse
    {
        $proceeding = EjournalProceeding::findOrFail($id);
        $proceeding->is_published = ! $proceeding->is_published;
        $proceeding->save();

        return back()->with('success', 'Status prosiding berhasil diubah.');
    }

    public function proceedingsDestroy(int $id): RedirectResponse
    {
        $proceeding = EjournalProceeding::findOrFail($id);
        $this->deletePublicFile($proceeding->cover);
        $proceeding->delete();

        return back()->with('success', 'Prosiding berhasil dihapus.');
    }

    public function proceedingsBulkDestroy(Request $request): RedirectResponse
    {
        $ids = $this->validateBulkIds($request);
        $proceedings = EjournalProceeding::whereIn('id', $ids)->get();
        foreach ($proceedings as $proceeding) {
            $this->deletePublicFile($proceeding->cover);
            $proceeding->delete();
        }

        return back()->with('success', $proceedings->count() . ' prosiding terpilih berhasil dihapus.');
    }

    /* ==================== TIM PENGELOLA (EDITOR & REVIEWER) ==================== */
    public function teamIndex(Request $request): View
    {
        $role = (string) $request->get('role', 'all');
        $status = (string) $request->get('status', 'all');
        $search = trim((string) $request->get('q', ''));

        $query = EjournalTeamMember::orderBy('sort_order')->orderBy('id');

        if ($role !== 'all' && $role !== '') {
            $query->where('role', $role);
        }

        if ($status === 'published') {
            $query->where('is_published', true);
        } elseif ($status === 'draft') {
            $query->where('is_published', false);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('institution', 'like', "%{$search}%")
                    ->orWhere('journals', 'like', "%{$search}%");
            });
        }

        $members = $query->get();

        return view('backoffice.ejournal.team', compact('members', 'role', 'status', 'search'));
    }

    public function teamStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'initials' => 'nullable|string|max:4',
            'institution' => 'required|string|max:255',
            'journals' => 'nullable|string|max:255',
            'role' => 'required|string|max:100',
            'sinta_url' => 'nullable|url:http,https|max:2048',
            'scopus_url' => 'nullable|url:http,https|max:2048',
            'orcid_url' => 'nullable|url:http,https|max:2048',
            'google_scholar_url' => 'nullable|url:http,https|max:2048',
            'others_url' => 'nullable|url:http,https|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'photo' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $initials = trim((string) ($validated['initials'] ?? ''));
        if ($initials === '') {
            $words = preg_split('/\s+/', trim($validated['name']));
            $initials = strtoupper(substr($words[0] ?? 'A', 0, 1) . substr($words[count($words) - 1] ?? '', 0, 1));
        }
        $photoPath = $request->hasFile('photo') ? $request->file('photo')->store('team', 'public') : null;

        EjournalTeamMember::create([
            'name' => $validated['name'],
            'initials' => substr($initials, 0, 4),
            'institution' => $validated['institution'],
            'journals' => $validated['journals'] ?? null,
            'role' => $validated['role'],
            'photo' => $photoPath,
            'sinta_url' => $validated['sinta_url'] ?? null,
            'scopus_url' => $validated['scopus_url'] ?? null,
            'orcid_url' => $validated['orcid_url'] ?? null,
            'google_scholar_url' => $validated['google_scholar_url'] ?? null,
            'others_url' => $validated['others_url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ]);

        return back()->with('success', 'Anggota tim pengelola berhasil ditambahkan.');
    }

    public function teamUpdate(Request $request, int $id): RedirectResponse
    {
        $member = EjournalTeamMember::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'initials' => 'required|string|max:4',
            'institution' => 'required|string|max:255',
            'journals' => 'nullable|string|max:255',
            'role' => 'required|string|max:100',
            'sinta_url' => 'nullable|url:http,https|max:2048',
            'scopus_url' => 'nullable|url:http,https|max:2048',
            'orcid_url' => 'nullable|url:http,https|max:2048',
            'google_scholar_url' => 'nullable|url:http,https|max:2048',
            'others_url' => 'nullable|url:http,https|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'photo' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $photoPath = $member->photo;
        if ($request->hasFile('photo')) {
            $this->deletePublicFile($photoPath);
            $photoPath = $request->file('photo')->store('team', 'public');
        } elseif ($request->boolean('remove_photo')) {
            $this->deletePublicFile($photoPath);
            $photoPath = null;
        }

        $member->update([
            'name' => $validated['name'],
            'initials' => strtoupper(substr($validated['initials'], 0, 4)),
            'institution' => $validated['institution'],
            'journals' => $validated['journals'] ?? null,
            'role' => $validated['role'],
            'photo' => $photoPath,
            'sinta_url' => $validated['sinta_url'] ?? null,
            'scopus_url' => $validated['scopus_url'] ?? null,
            'orcid_url' => $validated['orcid_url'] ?? null,
            'google_scholar_url' => $validated['google_scholar_url'] ?? null,
            'others_url' => $validated['others_url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ]);

        return back()->with('success', 'Data pengelola berhasil diperbarui.');
    }

    public function teamTogglePublish(int $id): RedirectResponse
    {
        $member = EjournalTeamMember::findOrFail($id);
        $member->is_published = ! $member->is_published;
        $member->save();

        return back()->with('success', 'Status tampil anggota pengelola berhasil diubah.');
    }

    public function teamDestroy(int $id): RedirectResponse
    {
        $member = EjournalTeamMember::findOrFail($id);
        $this->deletePublicFile($member->photo);
        $member->delete();

        return back()->with('success', 'Anggota tim pengelola berhasil dihapus.');
    }

    public function teamBulkDestroy(Request $request): RedirectResponse
    {
        $ids = $this->validateBulkIds($request);
        $members = EjournalTeamMember::whereIn('id', $ids)->get();
        foreach ($members as $member) {
            $this->deletePublicFile($member->photo);
            $member->delete();
        }

        return back()->with('success', $members->count() . ' anggota tim pengelola terpilih berhasil dihapus.');
    }

    /* ==================== PENDAFTAR PENGELOLA ==================== */
    public function applicationsIndex(Request $request): View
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

    public function applicationsUpdate(Request $request, int $id): RedirectResponse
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

    public function applicationsDownload(int $id, string $type): StreamedResponse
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

    public function applicationsDestroy(int $id): RedirectResponse
    {
        $app = EjournalManagerApplication::findOrFail($id);
        foreach (['photo_path', 'statement_letter_path', 'cv_path'] as $col) {
            $this->deleteApplicationFile($app, $col);
        }
        $app->delete();

        return back()->with('success', 'Data pendaftar pengelola berhasil dihapus.');
    }

    public function applicationsBulkDestroy(Request $request): RedirectResponse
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

    /* ==================== PENGATURAN, LINK & MITRA E-JOURNAL ==================== */
    public function settingsIndex(): View
    {
        $settings = EjournalSiteSetting::current();
        $links = EjournalPortalLink::orderBy('placement')->orderBy('sort_order')->orderBy('id')->get();
        $partners = EjournalPartner::orderBy('row_number')->orderBy('sort_order')->orderBy('id')->get();

        return view('backoffice.ejournal.settings', compact('settings', 'links', 'partners'));
    }

    public function settingsUpdate(Request $request): RedirectResponse
    {
        $settings = EjournalSiteSetting::current();
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'tagline' => 'required|string|max:255',
            'hero_title' => 'required|string|max:255',
            'hero_subtitle' => 'required|string|max:255',
            'hero_note' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'location' => 'required|string|max:255',
            'footer_description' => 'required|string|max:5000',
            'footer_note' => 'required|string|max:5000',
            'submission_url' => 'nullable|url:http,https|max:2048',
            'member_url' => 'nullable|url:http,https|max:2048',
            'manager_url' => 'nullable|url:http,https|max:2048',
            'journal_shuffle_interval_seconds' => 'required|integer|min:2|max:120',
            'logo' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:4096',
            'banner' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:8192',
            'existing_hero_slides' => 'nullable|array',
            'existing_hero_slides.*' => 'string|max:500',
            'hero_slides' => 'nullable|array',
            'hero_slides.*' => 'file|image|mimes:jpg,jpeg,png,webp|max:8192',
        ]);

        $data = [
            'site_name' => $validated['site_name'],
            'tagline' => $validated['tagline'],
            'hero_title' => $validated['hero_title'],
            'hero_subtitle' => $validated['hero_subtitle'],
            'hero_note' => $validated['hero_note'],
            'email' => $validated['email'],
            'location' => $validated['location'],
            'footer_description' => $validated['footer_description'],
            'footer_note' => $validated['footer_note'],
            'journal_shuffle_on_load' => $request->boolean('journal_shuffle_on_load'),
            'journal_auto_shuffle' => $request->boolean('journal_auto_shuffle'),
            'journal_shuffle_interval_seconds' => (int) $validated['journal_shuffle_interval_seconds'],
        ];

        foreach (['submission_url', 'member_url', 'manager_url'] as $urlField) {
            if ($request->exists($urlField)) {
                $data[$urlField] = $validated[$urlField] ?? null;
            }
        }

        if ($request->hasFile('logo')) {
            $this->deletePublicFile($settings->logo);
            $data['logo'] = $request->file('logo')->store('branding', 'public');
        } elseif ($request->boolean('remove_logo')) {
            $this->deletePublicFile($settings->logo);
            $data['logo'] = null;
        }

        if ($request->hasFile('banner')) {
            $this->deletePublicFile($settings->banner);
            $data['banner'] = $request->file('banner')->store('branding', 'public');
        } elseif ($request->boolean('remove_banner')) {
            $this->deletePublicFile($settings->banner);
            $data['banner'] = null;
        }

        if ($request->boolean('hero_slides_present') || $request->hasFile('hero_slides')) {
            $currentSlides = array_values(array_filter(
                is_array($settings->hero_slides) ? $settings->hero_slides : [],
                static fn ($p): bool => is_string($p) && $p !== '',
            ));
            $currentLookup = array_flip($currentSlides);

            $keptSlides = [];
            foreach ($request->input('existing_hero_slides', []) as $path) {
                if (is_string($path) && isset($currentLookup[$path]) && ! in_array($path, $keptSlides, true)) {
                    $keptSlides[] = $path;
                }
            }

            $newFiles = $request->file('hero_slides', []);
            if (! is_array($newFiles)) {
                $newFiles = $newFiles ? [$newFiles] : [];
            }

            if (count($keptSlides) + count($newFiles) > self::MAX_HERO_SLIDES) {
                throw ValidationException::withMessages([
                    'hero_slides' => 'Jumlah gambar slider hero maksimal ' . self::MAX_HERO_SLIDES . ' gambar.',
                ]);
            }

            foreach ($currentSlides as $oldPath) {
                if (! in_array($oldPath, $keptSlides, true)) {
                    $this->deletePublicFile($oldPath);
                }
            }

            foreach ($newFiles as $file) {
                $keptSlides[] = $file->store('branding/hero-slides', 'public');
            }

            $data['hero_slides'] = $keptSlides;
        }

        $settings->update($data);

        return back()->with('success', 'Pengaturan portal E-Journal berhasil disimpan.');
    }

    public function linksStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'url' => ['required', 'string', 'max:2048', 'regex:' . self::PORTAL_LINK_URL_REGEX],
            'placement' => 'required|string|in:header,footer_important,footer_navigation,social',
            'sort_order' => 'nullable|integer|min:0',
        ], [
            'url.regex' => 'URL harus berupa https://..., path internal seperti /prosiding, atau anchor seperti #jurnal.',
        ]);

        EjournalPortalLink::create([
            'label' => $validated['label'],
            'url' => $validated['url'],
            'placement' => $validated['placement'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ]);

        return back()->with('success', 'Link navigasi E-Journal berhasil ditambahkan.');
    }

    public function linksUpdate(Request $request, int $id): RedirectResponse
    {
        $link = EjournalPortalLink::findOrFail($id);
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'url' => ['required', 'string', 'max:2048', 'regex:' . self::PORTAL_LINK_URL_REGEX],
            'placement' => 'required|string|in:header,footer_important,footer_navigation,social',
            'sort_order' => 'nullable|integer|min:0',
        ], [
            'url.regex' => 'URL harus berupa https://..., path internal seperti /prosiding, atau anchor seperti #jurnal.',
        ]);

        $link->update([
            'label' => $validated['label'],
            'url' => $validated['url'],
            'placement' => $validated['placement'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ]);

        return back()->with('success', 'Link navigasi "' . $link->label . '" berhasil diperbarui.');
    }

    public function linksTogglePublish(int $id): RedirectResponse
    {
        $link = EjournalPortalLink::findOrFail($id);
        $link->is_published = ! $link->is_published;
        $link->save();

        return back()->with('success', 'Status link navigasi "' . $link->label . '" berhasil diubah.');
    }

    public function linksDestroy(int $id): RedirectResponse
    {
        EjournalPortalLink::findOrFail($id)->delete();

        return back()->with('success', 'Link navigasi E-Journal berhasil dihapus.');
    }

    public function linksBulkDestroy(Request $request): RedirectResponse
    {
        $ids = $this->validateBulkIds($request);
        $deleted = EjournalPortalLink::whereIn('id', $ids)->delete();

        return back()->with('success', $deleted . ' link navigasi terpilih berhasil dihapus.');
    }

    public function partnersStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'row_number' => 'required|integer|in:1,2',
            'url' => 'nullable|url:http,https|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'mimetypes:image/jpeg,image/png,image/webp,image/svg+xml', 'max:4096'],
        ]);

        $logoPath = $request->hasFile('logo') ? $request->file('logo')->store('partners', 'public') : null;

        EjournalPartner::create([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'row_number' => (int) $validated['row_number'],
            'url' => $validated['url'] ?? null,
            'logo' => $logoPath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ]);

        return back()->with('success', 'Mitra E-Journal berhasil ditambahkan.');
    }

    public function partnersUpdate(Request $request, int $id): RedirectResponse
    {
        $partner = EjournalPartner::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'row_number' => 'required|integer|in:1,2',
            'url' => 'nullable|url:http,https|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'mimetypes:image/jpeg,image/png,image/webp,image/svg+xml', 'max:4096'],
        ]);

        $logoPath = $partner->logo;
        if ($request->hasFile('logo')) {
            $this->deletePublicFile($logoPath);
            $logoPath = $request->file('logo')->store('partners', 'public');
        } elseif ($request->boolean('remove_logo')) {
            $this->deletePublicFile($logoPath);
            $logoPath = null;
        }

        $partner->update([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'row_number' => (int) $validated['row_number'],
            'url' => $validated['url'] ?? null,
            'logo' => $logoPath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ]);

        return back()->with('success', 'Mitra "' . $partner->name . '" berhasil diperbarui.');
    }

    public function partnersTogglePublish(int $id): RedirectResponse
    {
        $partner = EjournalPartner::findOrFail($id);
        $partner->is_published = ! $partner->is_published;
        $partner->save();

        return back()->with('success', 'Status tampil mitra "' . $partner->name . '" berhasil diubah.');
    }

    public function partnersDestroy(int $id): RedirectResponse
    {
        $partner = EjournalPartner::findOrFail($id);
        $this->deletePublicFile($partner->logo);
        $partner->delete();

        return back()->with('success', 'Mitra E-Journal berhasil dihapus.');
    }

    public function partnersBulkDestroy(Request $request): RedirectResponse
    {
        $ids = $this->validateBulkIds($request);
        $partners = EjournalPartner::whereIn('id', $ids)->get();
        foreach ($partners as $partner) {
            $this->deletePublicFile($partner->logo);
            $partner->delete();
        }

        return back()->with('success', $partners->count() . ' mitra terpilih berhasil dihapus.');
    }

    /* ==================== KATALOG BUKU (BOOK) ==================== */
    protected function booksCatalogPath(): string
    {
        return database_path('data/ejournal_books.json');
    }

    protected function readBooksCatalog(): array
    {
        $path = $this->booksCatalogPath();
        if (! is_file($path)) {
            return [];
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        if (! is_array($decoded)) {
            return [];
        }

        return array_values($decoded['books'] ?? []);
    }

    protected function writeBooksCatalog(array $books): void
    {
        $path = $this->booksCatalogPath();
        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        file_put_contents($path, json_encode([
            'synced_at' => now()->toIso8601String(),
            'total' => count($books),
            'books' => array_values($books),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    protected function buildBookPayload(Request $request, ?array $existing = null): array
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:120',
            'proceeding_title' => 'nullable|string|max:255',
            'seminar_title' => 'nullable|string|max:255',
            'seminar_abbr' => 'nullable|string|max:120',
            'price' => 'nullable|string|max:100',
            'discount_price' => 'nullable|string|max:100',
            'authors' => 'nullable|string|max:1000',
            'editor' => 'nullable|string|max:500',
            'isbn' => 'nullable|string|max:120',
            'issn' => 'nullable|string|max:120',
            'publisher' => 'nullable|string|max:255',
            'organizer' => 'nullable|string|max:255',
            'size' => 'nullable|string|max:120',
            'pages' => 'nullable|string|max:60',
            'published_at' => 'nullable|string|max:120',
            'availability' => 'nullable|string|max:120',
            'cover_url' => 'nullable|string|max:2048',
            'cover_file' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:5120',
            'cover_back_url' => 'nullable|string|max:2048',
            'cover_back_file' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:5120',
            'table_of_contents' => 'nullable|string|max:20000',
            'table_of_contents_file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,webp|max:10240',
            'synopsis' => 'nullable|string|max:20000',
            'seller_name' => 'nullable|string|max:255',
            'seller_wa' => 'nullable|string|max:60',
            'seller_address' => 'nullable|string|max:1000',
            'seller_ktp' => 'nullable|string|max:60',
            'seller_bank_name' => 'nullable|string|max:120',
            'seller_bank_account' => 'nullable|string|max:120',
        ]);

        $title = trim($validated['title']);
        $category = trim((string) ($validated['category'] ?? '')) ?: 'Buku Ilmiah';

        $priceInput = trim((string) ($validated['price'] ?? ''));
        $isFree = mb_strtolower($priceInput) === 'gratis';
        $price = 0;
        if (! $isFree && $priceInput !== '') {
            $clean = preg_replace('/,\s*(00|-)$/', '', $priceInput);
            $digits = preg_replace('/\D+/', '', (string) $clean);
            $price = $digits !== '' ? (int) $digits : 0;
        }
        $priceFormatted = $isFree
            ? 'Gratis'
            : ($price > 0 ? 'Rp ' . number_format($price, 0, ',', '.') : 'Hubungi Kami');

        $discountInput = trim((string) ($validated['discount_price'] ?? ''));
        $discountPrice = 0;
        $discountFormatted = '';
        if ($discountInput !== '') {
            $cleanD = preg_replace('/,\s*(00|-)$/', '', $discountInput);
            $digitsD = preg_replace('/\D+/', '', (string) $cleanD);
            $discountPrice = $digitsD !== '' ? (int) $digitsD : 0;
            $discountFormatted = $discountPrice > 0
                ? 'Rp ' . number_format($discountPrice, 0, ',', '.')
                : $discountInput;
        }

        $dir = public_path('image/ejournal-books');
        $coverUrl = trim((string) ($validated['cover_url'] ?? ($existing['cover_url'] ?? '')));
        if ($request->hasFile('cover_file')) {
            $file = $request->file('cover_file');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = \Illuminate\Support\Str::slug(mb_substr($title, 0, 50)) . '-' . time() . '.' . $ext;
            $file->move($dir, $filename);
            $coverUrl = asset('image/ejournal-books/' . $filename);
        }

        $coverBackUrl = trim((string) ($validated['cover_back_url'] ?? ($existing['cover_back_url'] ?? '')));
        if ($request->hasFile('cover_back_file')) {
            $file = $request->file('cover_back_file');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = \Illuminate\Support\Str::slug(mb_substr($title, 0, 50)) . '-back-' . time() . '.' . $ext;
            $file->move($dir, $filename);
            $coverBackUrl = asset('image/ejournal-books/' . $filename);
        }

        $tocFileUrl = $existing['table_of_contents_file'] ?? '';
        if ($request->hasFile('table_of_contents_file')) {
            $tocDir = public_path('files/ejournal-books');
            if (! is_dir($tocDir)) {
                mkdir($tocDir, 0755, true);
            }
            $file = $request->file('table_of_contents_file');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
            $filename = \Illuminate\Support\Str::slug(mb_substr($title, 0, 50)) . '-daftar-isi-' . time() . '.' . $ext;
            $file->move($tocDir, $filename);
            $tocFileUrl = asset('files/ejournal-books/' . $filename);
        }

        $specs = $existing['specs'] ?? [];
        $setSpec = function (string $key, ?string $val) use (&$specs) {
            $clean = trim((string) $val);
            if ($clean !== '') {
                $specs[$key] = $clean;
            } else {
                unset($specs[$key]);
            }
        };

        $setSpec('Judul Prosiding', $validated['proceeding_title'] ?? null);
        $setSpec('Judul Seminar / Konferensi', $validated['seminar_title'] ?? null);
        $setSpec('Singkatan Seminar / Konferensi', $validated['seminar_abbr'] ?? null);
        $setSpec('Penulis', $validated['authors'] ?? null);
        $setSpec('Editor', $validated['editor'] ?? null);
        $setSpec('Penerbit', trim((string) ($validated['publisher'] ?? '')) ?: 'Denpasar Institute');
        $setSpec('Lembaga Penyelenggara', $validated['organizer'] ?? null);
        $setSpec('Kategori', $category);
        $setSpec('ISBN', $validated['isbn'] ?? null);
        $setSpec('ISSN', $validated['issn'] ?? null);
        $setSpec('Ukuran', $validated['size'] ?? null);
        $setSpec('Jumlah Halaman', $validated['pages'] ?? null);
        $setSpec('Bulan & Tahun Terbit', $validated['published_at'] ?? null);
        $setSpec('Ketersediaan', $validated['availability'] ?? null);

        $synopsisRaw = trim((string) ($validated['synopsis'] ?? ''));
        if ($synopsisRaw === '') {
            $synopsis = [];
        } elseif (preg_match('/<[a-z][\s\S]*>/i', $synopsisRaw)) {
            $synopsis = [$synopsisRaw];
        } else {
            $synopsis = array_values(array_filter(array_map('trim', preg_split('/\R{1,}/u', $synopsisRaw) ?: [])));
        }

        $existingSeller = $existing['seller'] ?? [];
        $seller = [
            'name' => trim((string) ($validated['seller_name'] ?? ($existingSeller['name'] ?? ''))),
            'whatsapp' => trim((string) ($validated['seller_wa'] ?? ($existingSeller['whatsapp'] ?? ''))),
            'address' => trim((string) ($validated['seller_address'] ?? ($existingSeller['address'] ?? ''))),
            'ktp' => trim((string) ($validated['seller_ktp'] ?? ($existingSeller['ktp'] ?? ''))),
            'bank_name' => trim((string) ($validated['seller_bank_name'] ?? ($existingSeller['bank_name'] ?? ''))),
            'bank_account' => trim((string) ($validated['seller_bank_account'] ?? ($existingSeller['bank_account'] ?? ''))),
        ];

        return [
            'title' => $title,
            'category' => $category,
            'price' => $price,
            'price_formatted' => $priceFormatted,
            'price_raw' => $priceFormatted,
            'discount_price' => $discountPrice,
            'discount_price_formatted' => $discountFormatted,
            'cover_url' => $coverUrl,
            'cover_back_url' => $coverBackUrl,
            'table_of_contents' => trim((string) ($validated['table_of_contents'] ?? ($existing['table_of_contents'] ?? ''))),
            'table_of_contents_file' => $tocFileUrl,
            'authors' => trim((string) ($validated['authors'] ?? '')),
            'isbn' => trim((string) ($validated['isbn'] ?? '')),
            'specs' => $specs,
            'synopsis' => $synopsis,
            'seller' => $seller,
            'is_published' => $request->boolean('is_published', true),
        ];
    }

    public function booksIndex(Request $request): View
    {
        $allBooks = collect($this->readBooksCatalog());
        $search = trim((string) $request->get('q', ''));
        $category = (string) $request->get('category', 'all');
        $status = (string) $request->get('status', 'all');

        $categories = $allBooks
            ->pluck('category')
            ->filter(fn ($c) => is_string($c) && trim($c) !== '')
            ->unique()
            ->sort()
            ->values();

        $filtered = $allBooks->filter(function ($book) use ($search, $category, $status) {
            if ($category !== 'all' && ($book['category'] ?? '') !== $category) {
                return false;
            }
            $isPub = ($book['is_published'] ?? true) !== false;
            if ($status === 'published' && ! $isPub) {
                return false;
            }
            if ($status === 'draft' && $isPub) {
                return false;
            }
            if ($search !== '') {
                $haystack = mb_strtolower(($book['title'] ?? '') . ' ' . ($book['authors'] ?? '') . ' ' . ($book['isbn'] ?? '') . ' ' . ($book['category'] ?? ''));
                if (! str_contains($haystack, mb_strtolower($search))) {
                    return false;
                }
            }
            return true;
        })->values();

        $perPage = 20;
        $page = max(1, (int) $request->get('page', 1));
        $books = new \Illuminate\Pagination\LengthAwarePaginator(
            $filtered->forPage($page, $perPage)->values(),
            $filtered->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $stats = [
            'total' => $allBooks->count(),
            'published' => $allBooks->filter(fn ($b) => ($b['is_published'] ?? true) !== false)->count(),
            'draft' => $allBooks->filter(fn ($b) => ($b['is_published'] ?? true) === false)->count(),
            'categories' => $categories->count(),
        ];

        return view('backoffice.ejournal.books', compact('books', 'categories', 'stats', 'search', 'category', 'status'));
    }

    public function booksStore(Request $request): RedirectResponse
    {
        $books = $this->readBooksCatalog();
        $payload = $this->buildBookPayload($request);

        $baseSlug = \Illuminate\Support\Str::slug($payload['title']) ?: 'buku-' . time();
        $slug = $baseSlug;
        $existingSlugs = array_column($books, 'slug');
        $counter = 2;
        while (in_array($slug, $existingSlugs, true)) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $payload['slug'] = $slug;
        array_unshift($books, $payload);
        $this->writeBooksCatalog($books);

        return back()->with('success', 'Buku "' . $payload['title'] . '" berhasil ditambahkan.');
    }

    public function booksUpdate(Request $request, string $slug): RedirectResponse
    {
        $books = $this->readBooksCatalog();
        $index = null;
        foreach ($books as $i => $b) {
            if (($b['slug'] ?? '') === $slug) {
                $index = $i;
                break;
            }
        }

        abort_if($index === null, 404);

        $existing = $books[$index];
        $payload = $this->buildBookPayload($request, $existing);
        $payload['slug'] = $existing['slug'];
        if (isset($existing['detail_url'])) {
            $payload['detail_url'] = $existing['detail_url'];
        }

        $books[$index] = $payload;
        $this->writeBooksCatalog($books);

        return back()->with('success', 'Buku "' . $payload['title'] . '" berhasil diperbarui.');
    }

    public function booksTogglePublish(string $slug): RedirectResponse
    {
        $books = $this->readBooksCatalog();
        $found = false;
        foreach ($books as &$b) {
            if (($b['slug'] ?? '') === $slug) {
                $b['is_published'] = ! (($b['is_published'] ?? true) !== false);
                $found = true;
                break;
            }
        }
        unset($b);

        abort_if(! $found, 404);
        $this->writeBooksCatalog($books);

        return back()->with('success', 'Status tayang buku berhasil diubah.');
    }

    public function booksDestroy(string $slug): RedirectResponse
    {
        $books = $this->readBooksCatalog();
        $before = count($books);
        $books = array_values(array_filter($books, fn ($b) => ($b['slug'] ?? '') !== $slug));

        abort_if(count($books) === $before, 404);
        $this->writeBooksCatalog($books);

        return back()->with('success', 'Buku berhasil dihapus dari katalog.');
    }
}
