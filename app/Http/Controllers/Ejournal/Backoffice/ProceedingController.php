<?php

namespace App\Http\Controllers\Ejournal\Backoffice;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Ejournal\Backoffice\Concerns\HandlesEjournalUploads;
use App\Models\Ejournal\EjournalCategory;
use App\Models\Ejournal\EjournalProceeding;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProceedingController extends Controller
{
    use HandlesEjournalUploads;

    public function index(Request $request): View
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

    public function store(Request $request): RedirectResponse
    {
        EjournalProceeding::create($this->buildPayload($request));

        return back()->with('success', 'Prosiding berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $proceeding = EjournalProceeding::findOrFail($id);
        $proceeding->update($this->buildPayload($request, $proceeding));

        return back()->with('success', 'Prosiding berhasil diperbarui.');
    }

    public function togglePublish(int $id): RedirectResponse
    {
        $proceeding = EjournalProceeding::findOrFail($id);
        $proceeding->is_published = ! $proceeding->is_published;
        $proceeding->save();

        return back()->with('success', 'Status prosiding berhasil diubah.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $proceeding = EjournalProceeding::findOrFail($id);
        $this->deletePublicFile($proceeding->cover);
        $proceeding->delete();

        return back()->with('success', 'Prosiding berhasil dihapus.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $this->validateBulkIds($request);
        $proceedings = EjournalProceeding::whereIn('id', $ids)->get();
        foreach ($proceedings as $proceeding) {
            $this->deletePublicFile($proceeding->cover);
            $proceeding->delete();
        }

        return back()->with('success', $proceedings->count() . ' prosiding terpilih berhasil dihapus.');
    }

    private function buildPayload(Request $request, ?EjournalProceeding $proceeding = null): array
    {
        if ($request->has('code')) {
            $request->merge(['code' => trim((string) $request->input('code'))]);
        }

        $uniqueCodeRule = 'required|string|max:255|unique:ejournal_proceedings,code'
            . ($proceeding ? ',' . $proceeding->id : '');

        $validated = $request->validate([
            'code' => $uniqueCodeRule,
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:ejournal_categories,id',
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

        return [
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
            'indexing_links' => $this->parseIndexingLinks($request, EjournalProceeding::class),
            'cover' => $this->replacePublicUpload($request, 'cover', 'proceedings', $proceeding?->cover, 'remove_cover'),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }
}
