<?php

namespace App\Http\Controllers\Ejournal\Backoffice;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Ejournal\Backoffice\Concerns\HandlesEjournalUploads;
use App\Models\Ejournal\EjournalCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    use HandlesEjournalUploads;

    public function index(): View
    {
        $categories = EjournalCategory::withCount(['journals', 'proceedings'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('backoffice.ejournal.categories', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:ejournal_categories,name',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        EjournalCategory::create([
            'name' => $validated['name'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return back()->with('success', 'Kategori E-Journal berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $category = EjournalCategory::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:ejournal_categories,name,' . $category->id,
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $category->update([
            'name' => $validated['name'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return back()->with('success', 'Kategori E-Journal berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        EjournalCategory::findOrFail($id)->delete();

        return back()->with('success', 'Kategori E-Journal berhasil dihapus.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $this->validateBulkIds($request);
        $deleted = EjournalCategory::whereIn('id', $ids)->delete();

        return back()->with('success', $deleted . ' kategori terpilih berhasil dihapus.');
    }
}
