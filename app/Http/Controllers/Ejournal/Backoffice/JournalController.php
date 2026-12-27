<?php

namespace App\Http\Controllers\Ejournal\Backoffice;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Ejournal\Backoffice\Concerns\HandlesEjournalUploads;
use App\Models\Ejournal\EjournalCategory;
use App\Models\Ejournal\EjournalJournal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JournalController extends Controller
{
    use HandlesEjournalUploads;

    public function index(Request $request): View
    {
        $type = (string) $request->get('type', 'all');
        $status = (string) $request->get('status', 'all');
        $search = trim((string) $request->get('q', ''));

        $query = EjournalJournal::with('category')
            ->orderBy('is_reputable')
            ->orderBy('sort_order')
            ->orderBy('id');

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

    public function store(Request $request): RedirectResponse
    {
        $payload = $this->buildPayload($request);
        EjournalJournal::create($payload);

        return back()->with('success', 'Jurnal E-Journal berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $journal = EjournalJournal::findOrFail($id);
        $payload = $this->buildPayload($request, $journal);
        $journal->update($payload);

        return back()->with('success', 'Jurnal "' . $journal->code . '" berhasil diperbarui.');
    }

    public function togglePublish(int $id): RedirectResponse
    {
        $journal = EjournalJournal::findOrFail($id);
        $journal->is_published = ! $journal->is_published;
        $journal->save();

        return back()->with('success', 'Status publikasi jurnal "' . $journal->code . '" berhasil diubah.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $journal = EjournalJournal::findOrFail($id);
        $this->deletePublicFile($journal->cover);
        $journal->delete();

        return back()->with('success', 'Jurnal berhasil dihapus.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $this->validateBulkIds($request);
        $journals = EjournalJournal::whereIn('id', $ids)->get();
        foreach ($journals as $journal) {
            $this->deletePublicFile($journal->cover);
            $journal->delete();
        }

        return back()->with('success', $journals->count() . ' jurnal terpilih berhasil dihapus.');
    }

    private function buildPayload(Request $request, ?EjournalJournal $journal = null): array
    {
        if ($request->has('code')) {
            $request->merge(['code' => trim((string) $request->input('code'))]);
        }

        $uniqueCodeRule = 'required|string|max:255|unique:ejournal_journals,code'
            . ($journal ? ',' . $journal->id : '');

        $validated = $request->validate([
            'code' => $uniqueCodeRule,
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:ejournal_categories,id',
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

        return [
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
            'indexing_links' => $this->parseIndexingLinks($request, EjournalJournal::class),
            'cover' => $this->replacePublicUpload($request, 'cover', 'journals', $journal?->cover, 'remove_cover'),
            'is_reputable' => $request->boolean('is_reputable'),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }
}
