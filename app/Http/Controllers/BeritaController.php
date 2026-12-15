<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Event;
use App\Models\KategoriBerita;
use App\Models\KategoriEvent;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $activeTab = $request->get('tab', 'all');
        if (!in_array($activeTab, ['all', 'news', 'event'], true)) {
            $activeTab = 'all';
        }

        $kategoriList = KategoriBerita::orderBy('nama')->get();
        $kategoriEventList = KategoriEvent::orderBy('nama')->get();

        $allBeritas = Berita::where('is_active', true)
            ->where('status', 'approved')
            ->orderBy('published_at', 'desc')
            ->get()
            ->map(function ($item) {
                $item->item_type = 'news';
                $item->detail_url = route('berita.show', $item->id);
                $item->sort_timestamp = ($item->published_at ?? $item->created_at)?->timestamp ?? 0;
                return $item;
            });

        $allEvents = Event::where('is_active', true)
            ->where('status', 'approved')
            ->orderBy('published_at', 'desc')
            ->get()
            ->map(function ($item) {
                $item->item_type = 'event';
                $item->detail_url = route('event.show', $item->id);
                $item->sort_timestamp = ($item->published_at ?? $item->created_at)?->timestamp ?? 0;
                return $item;
            });

        $counts = [
            'all'   => $allBeritas->count() + $allEvents->count(),
            'news'  => $allBeritas->count(),
            'event' => $allEvents->count(),
        ];

        if ($activeTab === 'news') {
            $merged = $allBeritas->values();
        } elseif ($activeTab === 'event') {
            $merged = $allEvents->values();
        } else {
            $merged = $allBeritas->concat($allEvents)
                ->sortByDesc('sort_timestamp')
                ->values();
        }

        $perPage = 9;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $pagedItems = $merged->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $beritas = new LengthAwarePaginator(
            $pagedItems,
            $merged->count(),
            $perPage,
            $currentPage,
            [
                'path'  => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('berita.index', compact('beritas', 'kategoriList', 'kategoriEventList', 'activeTab', 'counts'));
    }

    // TAMBAHKAN METHOD INI
    public function create()
    {
        $kategoriList = KategoriBerita::orderBy('nama')->get();
        return view('berita.create', compact('kategoriList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori'      => 'required|string',
            'kontributor'   => 'required|string|max:255',
            'title'         => 'required|string|max:255',
            'content'       => 'required|string',
            'published_at'  => 'nullable|date',
            'image'         => 'nullable|image|max:2048',
            'image_caption' => 'nullable|string|max:255',
        ]);

        $data = $request->only([
            'kategori', 'kontributor', 'no_anggota',
            'published_at', 'title', 'content', 'image_caption',
        ]);

        $data['status']    = 'pending';
        $data['is_active'] = false;
        $data['views']     = 0;
        $data['created_by'] = Auth::id();

        if ($request->hasFile('image')) {
            $path = $request->file('image')
                ->store('berita/image', 'public');
            $data['image'] = $path;

            try {
                $targetFile = public_path('storage/' . $path);
                if (!file_exists(dirname($targetFile))) {
                    @mkdir(dirname($targetFile), 0755, true);
                }
                @copy(storage_path('app/public/' . $path), $targetFile);
            } catch (\Throwable $e) {}
        }

        Berita::create($data);

        return redirect()->route('berita.index')
            ->with('success', 'Berita berhasil diajukan! Admin akan meninjau dan menyetujui berita Anda dalam waktu singkat.');
    }

    public function show($id)
    {
        $berita = Berita::findOrFail($id);

        if (!$berita->is_active || $berita->status !== 'approved') {
            abort(403, 'Berita tidak tersedia');
        }

        $berita->increment('views');

        $beritaLain = Berita::where('is_active', true)
            ->where('status', 'approved')
            ->where('id', '!=', $id)
            ->inRandomOrder()
            ->limit(5)
            ->get();

        return view('berita.show', compact('berita', 'beritaLain'));
    }

    public function latestBerita()
    {
        $beritas = Berita::where('is_active', true)
            ->where('status', 'approved')
            ->orderBy('published_at', 'desc')
            ->limit(6)
            ->get();

        return response()->json($beritas);
    }

    public function featuredBerita()
    {
        $berita = Berita::where('is_active', true)
            ->where('status', 'approved')
            ->where('views', '>', 0)
            ->orderBy('views', 'desc')
            ->first();

        return response()->json($berita);
    }
}