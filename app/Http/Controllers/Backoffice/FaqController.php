<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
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
        $categories = Faq::query()->select('category')->distinct()->orderBy('category')->pluck('category');
        $presetCategories = array_keys(Faq::CATEGORY_ICONS);

        $counts = [
            'total'    => Faq::count(),
            'active'   => Faq::where('is_active', true)->count(),
            'inactive' => Faq::where('is_active', false)->count(),
            'groups'   => $categories->count(),
        ];

        return view('backoffice.faq.index', compact('faqs', 'categories', 'presetCategories', 'selectedCategory', 'search', 'counts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category'      => 'required|string|max:150',
            'category_icon' => 'nullable|string|max:100',
            'question'      => 'required|string|max:255',
            'answer'        => 'required|string',
            'order'         => 'nullable|integer',
        ]);

        $category = trim($validated['category']);
        $icon = trim((string) ($validated['category_icon'] ?? ''));
        if ($icon === '') {
            $icon = Faq::iconForCategory($category);
        }

        Faq::create([
            'category'      => $category,
            'category_icon' => $icon,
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
            'category'      => 'required|string|max:150',
            'category_icon' => 'nullable|string|max:100',
            'question'      => 'required|string|max:255',
            'answer'        => 'required|string',
            'order'         => 'nullable|integer',
        ]);

        $category = trim($validated['category']);
        $icon = trim((string) ($validated['category_icon'] ?? ''));
        if ($icon === '') {
            $icon = Faq::iconForCategory($category);
        }

        $faq->update([
            'category'      => $category,
            'category_icon' => $icon,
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

        return back()->with('success', 'Status tampil FAQ berhasil diubah.');
    }

    public function destroy(int $id): RedirectResponse
    {
        Faq::findOrFail($id)->delete();

        return back()->with('success', 'FAQ berhasil dihapus.');
    }
}
