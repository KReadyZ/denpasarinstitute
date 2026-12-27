<?php

namespace App\Http\Controllers\Ejournal\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Ejournal\EjournalBook;
use App\Services\Ejournal\BookCatalogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    public function __construct(private readonly BookCatalogService $catalog)
    {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));
        $category = (string) $request->get('category', 'all');
        $status = (string) $request->get('status', 'all');

        $query = EjournalBook::query()->orderBy('sort_order')->orderByDesc('id');

        if ($category !== 'all' && $category !== '') {
            $query->where('category', $category);
        }

        if ($status === 'published') {
            $query->where('is_published', true);
        } elseif ($status === 'draft') {
            $query->where('is_published', false);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('authors', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $books = $query->paginate(20)->withQueryString();

        $categories = EjournalBook::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $stats = [
            'total' => EjournalBook::count(),
            'published' => EjournalBook::where('is_published', true)->count(),
            'draft' => EjournalBook::where('is_published', false)->count(),
            'categories' => $categories->count(),
        ];

        return view('backoffice.ejournal.books', compact('books', 'categories', 'stats', 'search', 'category', 'status'));
    }

    public function store(Request $request): RedirectResponse
    {
        $book = $this->catalog->saveFromBackoffice($request);

        return back()->with('success', 'Buku "' . $book->title . '" berhasil ditambahkan.');
    }

    public function update(Request $request, string $slug): RedirectResponse
    {
        $existing = EjournalBook::where('slug', $slug)->firstOrFail();
        $book = $this->catalog->saveFromBackoffice($request, $existing);

        return back()->with('success', 'Buku "' . $book->title . '" berhasil diperbarui.');
    }

    public function togglePublish(string $slug): RedirectResponse
    {
        $book = EjournalBook::where('slug', $slug)->firstOrFail();
        $book->is_published = ! $book->is_published;
        $book->save();

        return back()->with('success', 'Status tayang buku berhasil diubah.');
    }

    public function destroy(string $slug): RedirectResponse
    {
        $book = EjournalBook::where('slug', $slug)->firstOrFail();
        $this->catalog->delete($book);

        return back()->with('success', 'Buku berhasil dihapus dari katalog.');
    }
}
