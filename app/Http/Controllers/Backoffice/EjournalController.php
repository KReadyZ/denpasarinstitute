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
use Illuminate\View\View;

class EjournalController extends Controller
{
    /* ==================== JURNAL & REPUTABLE ==================== */
    public function journalsIndex(Request $request): View
    {
        $type = $request->get('type', 'all');
        $search = trim((string) $request->get('q', ''));

        $query = EjournalJournal::with('category')->orderBy('is_reputable')->orderBy('sort_order')->orderBy('id');
        if ($type === 'regular') {
            $query->where('is_reputable', false);
        } elseif ($type === 'reputable') {
            $query->where('is_reputable', true);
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
            'draft' => EjournalJournal::where('is_published', false)->count(),
        ];

        return view('backoffice.ejournal.journals', compact('journals', 'categories', 'type', 'search', 'counts'));
    }

    public function journalsStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:100|unique:ejournal_journals,code',
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:ejournal_categories,id',
            'description' => 'required|string',
            'issn' => 'nullable|string|max:100',
            'publisher' => 'nullable|string|max:255',
            'official_email' => 'nullable|email|max:255',
            'journal_url' => 'nullable|string|max:2048',
            'ojs_url' => 'nullable|string|max:2048',
            'submission_url' => 'nullable|string|max:2048',
            'sort_order' => 'nullable|integer',
            'cover' => 'nullable|image|max:4096',
            'indexing_links' => 'nullable|array',
        ]);

        $indexingLinks = array_filter($request->input('indexing_links', []), fn ($v) => filled($v));
        $coverPath = $request->hasFile('cover') ? $request->file('cover')->store('ejournal/journals', 'public') : null;

        EjournalJournal::create([
            'category_id' => $validated['category_id'] ?? null,
            'code' => trim($validated['code']),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'issn' => $validated['issn'] ?? null,
            'publisher' => $validated['publisher'] ?? null,
            'official_email' => $validated['official_email'] ?? null,
            'journal_url' => $validated['journal_url'] ?? null,
            'ojs_url' => $validated['ojs_url'] ?? null,
            'submission_url' => $validated['submission_url'] ?? null,
            'indexing_links' => $indexingLinks !== [] ? $indexingLinks : null,
            'cover' => $coverPath,
            'is_reputable' => $request->boolean('is_reputable'),
            'is_published' => $request->boolean('is_published', true),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return back()->with('success', 'Jurnal E-Journal berhasil ditambahkan.');
    }

    public function journalsUpdate(Request $request, int $id): RedirectResponse
    {
        $journal = EjournalJournal::findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|max:100|unique:ejournal_journals,code,' . $journal->id,
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:ejournal_categories,id',
            'description' => 'required|string',
            'issn' => 'nullable|string|max:100',
            'publisher' => 'nullable|string|max:255',
            'official_email' => 'nullable|email|max:255',
            'journal_url' => 'nullable|string|max:2048',
            'ojs_url' => 'nullable|string|max:2048',
            'submission_url' => 'nullable|string|max:2048',
            'sort_order' => 'nullable|integer',
            'cover' => 'nullable|image|max:4096',
            'indexing_links' => 'nullable|array',
        ]);

        $indexingLinks = array_filter($request->input('indexing_links', []), fn ($v) => filled($v));
        $coverPath = $journal->cover;
        if ($request->hasFile('cover')) {
            if ($coverPath && Storage::disk('public')->exists($coverPath)) {
                Storage::disk('public')->delete($coverPath);
            }
            $coverPath = $request->file('cover')->store('ejournal/journals', 'public');
        }

        $journal->update([
            'category_id' => $validated['category_id'] ?? null,
            'code' => trim($validated['code']),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'issn' => $validated['issn'] ?? null,
            'publisher' => $validated['publisher'] ?? null,
            'official_email' => $validated['official_email'] ?? null,
            'journal_url' => $validated['journal_url'] ?? null,
            'ojs_url' => $validated['ojs_url'] ?? null,
            'submission_url' => $validated['submission_url'] ?? null,
            'indexing_links' => $indexingLinks !== [] ? $indexingLinks : null,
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
        if ($journal->cover && Storage::disk('public')->exists($journal->cover)) {
            Storage::disk('public')->delete($journal->cover);
        }
        $journal->delete();

        return back()->with('success', 'Jurnal berhasil dihapus.');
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
            'name' => 'required|string|max:255|unique:ejournal_categories,name',
            'sort_order' => 'nullable|integer',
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
            'name' => 'required|string|max:255|unique:ejournal_categories,name,' . $category->id,
            'sort_order' => 'nullable|integer',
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

    /* ==================== PROSIDING ==================== */
    public function proceedingsIndex(): View
    {
        $proceedings = EjournalProceeding::with('category')->orderBy('sort_order')->orderBy('id')->get();
        $categories = EjournalCategory::orderBy('sort_order')->orderBy('name')->get();

        return view('backoffice.ejournal.proceedings', compact('proceedings', 'categories'));
    }

    public function proceedingsStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:100|unique:ejournal_proceedings,code',
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:ejournal_categories,id',
            'description' => 'required|string',
            'isbn_issn' => 'nullable|string|max:100',
            'organizer' => 'nullable|string|max:255',
            'event_date' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'detail_url' => 'nullable|string|max:2048',
            'proceeding_url' => 'nullable|string|max:2048',
            'sort_order' => 'nullable|integer',
            'cover' => 'nullable|image|max:4096',
            'indexing_links' => 'nullable|array',
        ]);

        $indexingLinks = array_filter($request->input('indexing_links', []), fn ($v) => filled($v));
        $coverPath = $request->hasFile('cover') ? $request->file('cover')->store('ejournal/proceedings', 'public') : null;

        EjournalProceeding::create([
            'category_id' => $validated['category_id'] ?? null,
            'code' => trim($validated['code']),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'isbn_issn' => $validated['isbn_issn'] ?? null,
            'organizer' => $validated['organizer'] ?? null,
            'event_date' => $validated['event_date'] ?? null,
            'location' => $validated['location'] ?? null,
            'publisher' => $validated['publisher'] ?? null,
            'detail_url' => $validated['detail_url'] ?? null,
            'proceeding_url' => $validated['proceeding_url'] ?? null,
            'indexing_links' => $indexingLinks !== [] ? $indexingLinks : null,
            'cover' => $coverPath,
            'is_published' => $request->boolean('is_published', true),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return back()->with('success', 'Prosiding berhasil ditambahkan.');
    }

    public function proceedingsUpdate(Request $request, int $id): RedirectResponse
    {
        $proceeding = EjournalProceeding::findOrFail($id);
        $validated = $request->validate([
            'code' => 'required|string|max:100|unique:ejournal_proceedings,code,' . $proceeding->id,
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:ejournal_categories,id',
            'description' => 'required|string',
            'isbn_issn' => 'nullable|string|max:100',
            'organizer' => 'nullable|string|max:255',
            'event_date' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'detail_url' => 'nullable|string|max:2048',
            'proceeding_url' => 'nullable|string|max:2048',
            'sort_order' => 'nullable|integer',
            'cover' => 'nullable|image|max:4096',
            'indexing_links' => 'nullable|array',
        ]);

        $indexingLinks = array_filter($request->input('indexing_links', []), fn ($v) => filled($v));
        $coverPath = $proceeding->cover;
        if ($request->hasFile('cover')) {
            if ($coverPath && Storage::disk('public')->exists($coverPath)) {
                Storage::disk('public')->delete($coverPath);
            }
            $coverPath = $request->file('cover')->store('ejournal/proceedings', 'public');
        }

        $proceeding->update([
            'category_id' => $validated['category_id'] ?? null,
            'code' => trim($validated['code']),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'isbn_issn' => $validated['isbn_issn'] ?? null,
            'organizer' => $validated['organizer'] ?? null,
            'event_date' => $validated['event_date'] ?? null,
            'location' => $validated['location'] ?? null,
            'publisher' => $validated['publisher'] ?? null,
            'detail_url' => $validated['detail_url'] ?? null,
            'proceeding_url' => $validated['proceeding_url'] ?? null,
            'indexing_links' => $indexingLinks !== [] ? $indexingLinks : null,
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
        if ($proceeding->cover && Storage::disk('public')->exists($proceeding->cover)) {
            Storage::disk('public')->delete($proceeding->cover);
        }
        $proceeding->delete();

        return back()->with('success', 'Prosiding berhasil dihapus.');
    }

    /* ==================== TIM PENGELOLA (EDITOR & REVIEWER) ==================== */
    public function teamIndex(): View
    {
        $members = EjournalTeamMember::orderBy('sort_order')->orderBy('id')->get();

        return view('backoffice.ejournal.team', compact('members'));
    }

    public function teamStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'initials' => 'nullable|string|max:4',
            'institution' => 'required|string|max:255',
            'journals' => 'nullable|string|max:255',
            'role' => 'required|string|max:100',
            'sinta_url' => 'nullable|string|max:2048',
            'scopus_url' => 'nullable|string|max:2048',
            'orcid_url' => 'nullable|string|max:2048',
            'google_scholar_url' => 'nullable|string|max:2048',
            'others_url' => 'nullable|string|max:2048',
            'sort_order' => 'nullable|integer',
            'photo' => 'nullable|image|max:4096',
        ]);

        $initials = trim((string) ($validated['initials'] ?? ''));
        if ($initials === '') {
            $words = preg_split('/\s+/', trim($validated['name']));
            $initials = strtoupper(substr($words[0] ?? 'A', 0, 1) . substr($words[count($words) - 1] ?? '', 0, 1));
        }
        $photoPath = $request->hasFile('photo') ? $request->file('photo')->store('ejournal/team', 'public') : null;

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
            'is_published' => $request->boolean('is_published', true),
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
            'sinta_url' => 'nullable|string|max:2048',
            'scopus_url' => 'nullable|string|max:2048',
            'orcid_url' => 'nullable|string|max:2048',
            'google_scholar_url' => 'nullable|string|max:2048',
            'others_url' => 'nullable|string|max:2048',
            'sort_order' => 'nullable|integer',
            'photo' => 'nullable|image|max:4096',
        ]);

        $photoPath = $member->photo;
        if ($request->hasFile('photo')) {
            if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('ejournal/team', 'public');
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
        if ($member->photo && Storage::disk('public')->exists($member->photo)) {
            Storage::disk('public')->delete($member->photo);
        }
        $member->delete();

        return back()->with('success', 'Anggota tim pengelola berhasil dihapus.');
    }

    /* ==================== PENDAFTAR PENGELOLA ==================== */
    public function applicationsIndex(): View
    {
        $applications = EjournalManagerApplication::orderByDesc('created_at')->get();

        return view('backoffice.ejournal.applications', compact('applications'));
    }

    public function applicationsDestroy(int $id): RedirectResponse
    {
        $app = EjournalManagerApplication::findOrFail($id);
        foreach (['photo_path', 'statement_letter_path', 'cv_path'] as $col) {
            if ($app->$col && Storage::disk('public')->exists($app->$col)) {
                Storage::disk('public')->delete($app->$col);
            }
        }
        $app->delete();

        return back()->with('success', 'Data pendaftar pengelola berhasil dihapus.');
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
            'hero_subtitle' => 'required|string|max:500',
            'hero_note' => 'nullable|string|max:500',
            'email' => 'required|email|max:255',
            'location' => 'required|string|max:255',
            'footer_description' => 'nullable|string',
            'footer_note' => 'nullable|string',
            'submission_url' => 'nullable|string|max:2048',
            'member_url' => 'nullable|string|max:2048',
            'manager_url' => 'nullable|string|max:2048',
            'journal_shuffle_interval_seconds' => 'nullable|integer|min:2|max:120',
            'logo' => 'nullable|image|max:4096',
            'banner' => 'nullable|image|max:4096',
        ]);

        $data = $validated;
        $data['journal_shuffle_on_load'] = $request->boolean('journal_shuffle_on_load');
        $data['journal_auto_shuffle'] = $request->boolean('journal_auto_shuffle');
        $data['journal_shuffle_interval_seconds'] = (int) ($validated['journal_shuffle_interval_seconds'] ?? 5);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('ejournal/branding', 'public');
        } else {
            unset($data['logo']);
        }

        if ($request->hasFile('banner')) {
            $data['banner'] = $request->file('banner')->store('ejournal/branding', 'public');
        } else {
            unset($data['banner']);
        }

        $settings->update($data);

        return back()->with('success', 'Pengaturan portal E-Journal berhasil disimpan.');
    }

    public function linksStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'url' => 'required|string|max:2048',
            'placement' => 'required|string|in:header,footer_important,footer_navigation,social',
            'sort_order' => 'nullable|integer',
        ]);

        EjournalPortalLink::create([
            'label' => $validated['label'],
            'url' => $validated['url'],
            'placement' => $validated['placement'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_published' => $request->boolean('is_published', true),
        ]);

        return back()->with('success', 'Link navigasi E-Journal berhasil ditambahkan.');
    }

    public function linksDestroy(int $id): RedirectResponse
    {
        EjournalPortalLink::findOrFail($id)->delete();

        return back()->with('success', 'Link navigasi E-Journal berhasil dihapus.');
    }

    public function partnersStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'row_number' => 'required|integer|in:1,2',
            'url' => 'nullable|string|max:2048',
            'sort_order' => 'nullable|integer',
            'logo' => 'nullable|image|max:4096',
        ]);

        $logoPath = $request->hasFile('logo') ? $request->file('logo')->store('ejournal/partners', 'public') : null;

        EjournalPartner::create([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'row_number' => (int) $validated['row_number'],
            'url' => $validated['url'] ?? null,
            'logo' => $logoPath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_published' => true,
        ]);

        return back()->with('success', 'Mitra E-Journal berhasil ditambahkan.');
    }

    public function partnersDestroy(int $id): RedirectResponse
    {
        $partner = EjournalPartner::findOrFail($id);
        if ($partner->logo && Storage::disk('public')->exists($partner->logo)) {
            Storage::disk('public')->delete($partner->logo);
        }
        $partner->delete();

        return back()->with('success', 'Mitra E-Journal berhasil dihapus.');
    }
}
