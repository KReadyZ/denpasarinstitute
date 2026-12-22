<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class FaqController extends Controller
{
    protected function readSavedCategories(): array
    {
        $raw = SiteSetting::get('faq_categories');
        if (! $raw) {
            return [];
        }
        $decoded = json_decode($raw, true);
        if (! is_array($decoded)) {
            return [];
        }

        return array_values(array_unique(array_filter(array_map('trim', $decoded))));
    }

    protected function saveCategories(array $categories): void
    {
        $clean = array_values(array_unique(array_filter(array_map('trim', $categories))));
        SiteSetting::set('faq_categories', json_encode($clean, JSON_UNESCAPED_UNICODE), 'faq', 'Daftar Kategori FAQ');
    }

    protected function allCategoryNames(): Collection
    {
        $fromDb = Faq::query()->select('category')->distinct()->pluck('category')->toArray();
        $saved = $this->readSavedCategories();

        return collect(array_merge($saved, $fromDb))
            ->map(fn ($c) => trim((string) $c))
            ->filter()
            ->unique()
            ->values();
    }

    public function index(Request $request): View
    {
        $selectedCategory = trim((string) $request->get('category', ''));
        $search = trim((string) $request->get('q', ''));

        $query = Faq::ordered();
        if ($selectedCategory !== '') {
            $query->where('category', $selectedCategory);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('question', 'like', "%{$search}%")
                  ->orWhere('answer', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $faqs = $query->get();
        $categories = $this->allCategoryNames();

        $faqCountsByCategory = Faq::query()
            ->selectRaw('category, COUNT(*) as total, SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_count')
            ->groupBy('category')
            ->get()
            ->keyBy('category');

        $categoryGroups = $categories->map(function ($name) use ($faqCountsByCategory) {
            $row = $faqCountsByCategory->get($name);
            $total = (int) ($row->total ?? 0);
            $active = (int) ($row->active_count ?? 0);

            return (object) [
                'category' => $name,
                'total'    => $total,
                'active'   => $active,
                'is_shown' => $total > 0 ? $active > 0 : true,
            ];
        });

        $counts = [
            'total'    => Faq::count(),
            'active'   => Faq::where('is_active', true)->count(),
            'inactive' => Faq::where('is_active', false)->count(),
            'groups'   => $categories->count(),
        ];

        return view('backoffice.faq.index', compact('faqs', 'categories', 'categoryGroups', 'selectedCategory', 'search', 'counts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => 'required|string|max:150',
            'question' => 'required|string|max:255',
            'answer'   => 'required|string',
            'order'    => 'nullable|integer',
        ]);

        $category = trim($validated['category']);

        // Ensure category is saved in list too
        $saved = $this->allCategoryNames()->toArray();
        if (! in_array($category, $saved, true)) {
            $saved[] = $category;
            $this->saveCategories($saved);
        }

        Faq::create([
            'category'      => $category,
            'category_icon' => Faq::iconForCategory($category),
            'question'      => trim($validated['question']),
            'answer'        => $validated['answer'],
            'order'         => (int) ($validated['order'] ?? (Faq::max('order') + 1)),
            'is_active'     => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'FAQ berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $faq = Faq::findOrFail($id);

        $validated = $request->validate([
            'category' => 'required|string|max:150',
            'question' => 'required|string|max:255',
            'answer'   => 'required|string',
            'order'    => 'nullable|integer',
        ]);

        $category = trim($validated['category']);

        $faq->update([
            'category'      => $category,
            'category_icon' => Faq::iconForCategory($category),
            'question'      => trim($validated['question']),
            'answer'        => $validated['answer'],
            'order'         => (int) ($validated['order'] ?? $faq->order),
            'is_active'     => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'FAQ berhasil diperbarui.');
    }

    public function toggleActive(int $id): RedirectResponse
    {
        $faq = Faq::findOrFail($id);
        $faq->is_active = ! $faq->is_active;
        $faq->save();

        return back()->with('success', 'Status FAQ berhasil diubah menjadi ' . ($faq->is_active ? 'Show' : 'Hide') . '.');
    }

    public function toggleCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => 'required|string|max:150',
        ]);

        $category = trim($validated['category']);
        $hasActive = Faq::where('category', $category)->where('is_active', true)->exists();
        $nextState = ! $hasActive;

        $affected = Faq::where('category', $category)->update(['is_active' => $nextState]);

        return back()->with('success', "Kategori \"{$category}\" berhasil diubah menjadi " . ($nextState ? 'Show' : 'Hide') . " ({$affected} FAQ diperbarui).");
    }

    public function destroy(int $id): RedirectResponse
    {
        Faq::findOrFail($id)->delete();

        return back()->with('success', 'FAQ berhasil dihapus.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
        ]);

        $name = trim($validated['name']);
        $all = $this->allCategoryNames()->toArray();

        if (in_array($name, $all, true)) {
            return back()->with('error', "Kategori \"{$name}\" sudah ada.");
        }

        $all[] = $name;
        $this->saveCategories($all);

        return redirect()
            ->route('backoffice.faq.index')
            ->with('success', "Kategori FAQ \"{$name}\" berhasil ditambahkan.");
    }

    public function updateCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'old_category' => 'required|string|max:150',
            'new_category' => 'required|string|max:150',
        ]);

        $oldCategory = trim($validated['old_category']);
        $newCategory = trim($validated['new_category']);

        $all = $this->allCategoryNames()->map(fn ($c) => $c === $oldCategory ? $newCategory : $c)->toArray();
        $this->saveCategories($all);

        $affected = Faq::where('category', $oldCategory)->update([
            'category'      => $newCategory,
            'category_icon' => Faq::iconForCategory($newCategory),
        ]);

        return redirect()
            ->route('backoffice.faq.index')
            ->with('success', "Kategori FAQ \"{$oldCategory}\" berhasil diubah menjadi \"{$newCategory}\" ({$affected} pertanyaan diperbarui).");
    }

    public function destroyCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => 'required|string|max:150',
        ]);

        $category = trim($validated['category']);
        $count = Faq::where('category', $category)->count();

        if ($count > 0) {
            return back()->with('error', "Kategori \"{$category}\" masih memiliki {$count} pertanyaan FAQ. Pindahkan atau hapus pertanyaannya terlebih dahulu.");
        }

        $remaining = array_values(array_filter(
            $this->allCategoryNames()->toArray(),
            fn ($c) => $c !== $category
        ));
        $this->saveCategories($remaining);

        return redirect()
            ->route('backoffice.faq.index')
            ->with('success', "Kategori FAQ \"{$category}\" berhasil dihapus.");
    }
}
