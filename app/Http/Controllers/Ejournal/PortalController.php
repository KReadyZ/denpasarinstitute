<?php

namespace App\Http\Controllers\Ejournal;

use App\Http\Controllers\Controller;
use App\Models\Ejournal\EjournalBook;
use App\Models\Ejournal\EjournalCategory;
use App\Models\Ejournal\EjournalJournal;
use App\Models\Ejournal\EjournalManagerApplication;
use App\Models\Ejournal\EjournalPartner;
use App\Models\Ejournal\EjournalPortalLink;
use App\Models\Ejournal\EjournalProceeding;
use App\Models\Ejournal\EjournalSiteSetting;
use App\Models\Ejournal\EjournalTeamMember;
use App\Services\Ejournal\BookCatalogService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PortalController extends Controller
{
    public function home(): View
    {
        $shared = $this->sharedViewData();
        $settings = $shared['settings'];

        $journals = EjournalJournal::with('category')
            ->where('is_published', true)
            ->where('is_reputable', false)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('ejournal.home', array_merge($shared, [
            'journals' => $settings->journal_shuffle_on_load ? $journals->shuffle() : $journals,
            'indexingFilters' => EjournalJournal::indexingFilterOptions($journals),
            'reputableJournals' => EjournalJournal::with('category')->where('is_published', true)->where('is_reputable', true)->orderBy('sort_order')->orderBy('id')->get(),
            'formJournals' => EjournalJournal::with('category')->where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'members' => EjournalTeamMember::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
        ]));
    }

    public function proceedings(): View
    {
        $proceedings = EjournalProceeding::with('category')
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('ejournal.proceedings', array_merge($this->sharedViewData(), [
            'proceedings' => $proceedings,
            'indexingFilters' => EjournalProceeding::indexingFilterOptions($proceedings),
            'proceedingPage' => true,
        ]));
    }

    public function reputableJournals(): View
    {
        $reputableJournals = EjournalJournal::with('category')
            ->where('is_published', true)
            ->where('is_reputable', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('ejournal.reputable-journals', array_merge($this->sharedViewData(), [
            'indexingFilters' => EjournalJournal::indexingFilterOptions($reputableJournals),
            'reputableJournals' => $reputableJournals,
            'reputablePage' => true,
        ]));
    }

    public function books(): View
    {
        $books = EjournalBook::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        $bookCategories = $books
            ->pluck('category')
            ->filter(fn ($cat) => is_string($cat) && trim($cat) !== '')
            ->unique()
            ->values();

        return view('ejournal.books', array_merge($this->sharedViewData(), [
            'books' => $books,
            'bookCategories' => $bookCategories,
            'bookPage' => true,
        ]));
    }

    public function bookDetail(string $slug): View
    {
        $book = EjournalBook::query()
            ->where('is_published', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedBooks = EjournalBook::query()
            ->where('is_published', true)
            ->where('slug', '!=', $slug)
            ->orderByRaw('CASE WHEN category = ? THEN 0 ELSE 1 END', [$book->category])
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        return view('ejournal.book-detail', array_merge($this->sharedViewData(), [
            'book' => $book,
            'relatedBooks' => $relatedBooks,
            'bookDetailPage' => true,
        ]));
    }

    public function storeBookSubmission(Request $request, BookCatalogService $catalog): RedirectResponse
    {
        $book = $catalog->submitFromPortal($request);

        return redirect()
            ->route('ejournal.books.index')
            ->with('book_success', 'Pengajuan katalog buku "' . $book->title . '" berhasil dikirim dan sedang menunggu peninjauan admin sebelum ditayangkan.');
    }

    public function storeManagerApplication(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('managerApplication', [
            'full_name' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:50'],
            'affiliation' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'field_of_study' => ['nullable', 'string', 'max:255'],
            'has_editorial_experience' => ['nullable', 'boolean'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', Rule::in(EjournalManagerApplication::ROLE_OPTIONS)],
            'journals' => ['nullable', 'array'],
            'journals.*' => ['integer', Rule::exists('ejournal_journals', 'id')->where('is_published', true)],
            'short_profile' => ['nullable', 'string', 'max:5000'],
            'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:9216'],
            'orcid_id' => ['nullable', 'string', 'max:100'],
            'sinta_id' => ['nullable', 'string', 'max:100'],
            'scopus_id' => ['nullable', 'string', 'max:100'],
            'google_scholar_id' => ['nullable', 'string', 'max:100'],
            'willing_to_be_listed' => ['required', 'boolean'],
            'statement_letter' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
            'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ]);

        $selectedJournalIds = $validated['journals'] ?? [];
        $selectedJournals = $selectedJournalIds !== []
            ? EjournalJournal::whereIn('id', $selectedJournalIds)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn (EjournalJournal $journal): string => EjournalManagerApplication::formatJournalOption($journal))
                ->values()
                ->all()
            : [];

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('ejournal/manager-applications/photos', 'local')
            : null;
        $statementLetterPath = $request->hasFile('statement_letter')
            ? $request->file('statement_letter')->store('ejournal/manager-applications/statement-letters', 'local')
            : null;
        $cvPath = $request->hasFile('cv')
            ? $request->file('cv')->store('ejournal/manager-applications/cvs', 'local')
            : null;

        EjournalManagerApplication::create([
            'full_name' => $validated['full_name'],
            'whatsapp' => $validated['whatsapp'],
            'affiliation' => $validated['affiliation'] ?? null,
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
            'field_of_study' => $validated['field_of_study'] ?? null,
            'has_editorial_experience' => array_key_exists('has_editorial_experience', $validated) && $validated['has_editorial_experience'] !== null
                ? (bool) $validated['has_editorial_experience']
                : null,
            'roles' => array_values($validated['roles'] ?? []),
            'journals' => $selectedJournals,
            'short_profile' => $validated['short_profile'] ?? null,
            'photo_path' => $photoPath,
            'orcid_id' => $validated['orcid_id'] ?? null,
            'sinta_id' => $validated['sinta_id'] ?? null,
            'scopus_id' => $validated['scopus_id'] ?? null,
            'google_scholar_id' => $validated['google_scholar_id'] ?? null,
            'willing_to_be_listed' => (bool) $validated['willing_to_be_listed'],
            'statement_letter_path' => $statementLetterPath,
            'cv_path' => $cvPath,
        ]);

        return redirect(route('ejournal.home') . '#pengelola')
            ->with('manager_success', 'Pendaftaran pengelola jurnal berhasil dikirim. Tim kami akan meninjau data Anda.');
    }

    public function storeReputableJournal(Request $request): RedirectResponse
    {
        if ($request->has('code')) {
            $request->merge(['code' => trim((string) $request->input('code'))]);
        }

        $validated = $request->validateWithBag('reputableJournal', [
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', 'unique:ejournal_journals,code'],
            'issn' => ['nullable', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'official_email' => ['nullable', 'email', 'max:255'],
            'indexing_links' => ['nullable', 'array'],
            'indexing_links.garuda' => ['nullable', 'url:http,https', 'max:2048'],
            'indexing_links.sinta' => ['nullable', 'url:http,https', 'max:2048'],
            'indexing_links.scopus' => ['nullable', 'url:http,https', 'max:2048'],
            'indexing_links.wos' => ['nullable', 'url:http,https', 'max:2048'],
            'indexing_links.copernicus' => ['nullable', 'url:http,https', 'max:2048'],
            'indexing_links.others' => ['nullable', 'url:http,https', 'max:2048'],
            'journal_url' => ['nullable', 'url:http,https', 'max:2048'],
            'ojs_url' => ['nullable', 'url:http,https', 'max:2048'],
            'cover' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'description' => ['required', 'string', 'max:10000'],
        ]);

        $indexingLinks = array_filter(
            $validated['indexing_links'] ?? [],
            fn (?string $url): bool => filled($url),
        );

        $coverPath = $request->hasFile('cover')
            ? $request->file('cover')->store('journals', 'public')
            : null;

        EjournalJournal::create([
            'category_id' => null,
            'code' => $validated['code'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'issn' => $validated['issn'] ?? null,
            'publisher' => $validated['publisher'] ?? null,
            'official_email' => $validated['official_email'] ?? null,
            'indexing_links' => $indexingLinks !== [] ? $indexingLinks : null,
            'journal_url' => $validated['journal_url'] ?? null,
            'cover' => $coverPath,
            'ojs_url' => $validated['ojs_url'] ?? null,
            'is_reputable' => true,
            'sort_order' => 0,
            'is_published' => false,
        ]);

        return redirect()->route('ejournal.reputable-journals.index')
            ->with('reputable_success', 'Pengajuan Reputable Journal berhasil dikirim dan menunggu peninjauan admin.');
    }

    /**
     * @return array<string, mixed>
     */
    private function sharedViewData(): array
    {
        return [
            'settings' => EjournalSiteSetting::current(),
            'categories' => EjournalCategory::orderBy('sort_order')->orderBy('id')->get(),
            'partners' => EjournalPartner::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'links' => EjournalPortalLink::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get()->groupBy('placement'),
        ];
    }
}
