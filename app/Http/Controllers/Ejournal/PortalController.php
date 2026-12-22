<?php

namespace App\Http\Controllers\Ejournal;

use App\Http\Controllers\Controller;
use App\Models\Ejournal\EjournalCategory;
use App\Models\Ejournal\EjournalJournal;
use App\Models\Ejournal\EjournalManagerApplication;
use App\Models\Ejournal\EjournalPartner;
use App\Models\Ejournal\EjournalPortalLink;
use App\Models\Ejournal\EjournalProceeding;
use App\Models\Ejournal\EjournalSiteSetting;
use App\Models\Ejournal\EjournalTeamMember;
use App\Support\EjournalMedia;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PortalController extends Controller
{
    public function home(): View
    {
        $settings = EjournalSiteSetting::current();
        $journals = EjournalJournal::with('category')
            ->where('is_published', true)
            ->where('is_reputable', false)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('ejournal.portal', [
            'settings' => $settings,
            'categories' => EjournalCategory::orderBy('sort_order')->orderBy('id')->get(),
            'journals' => $settings->journal_shuffle_on_load ? $journals->shuffle() : $journals,
            'indexingFilters' => EjournalJournal::indexingFilterOptions($journals),
            'reputableJournals' => EjournalJournal::with('category')->where('is_published', true)->where('is_reputable', true)->orderBy('sort_order')->orderBy('id')->get(),
            'formJournals' => EjournalJournal::with('category')->where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'members' => EjournalTeamMember::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'partners' => EjournalPartner::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'links' => EjournalPortalLink::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get()->groupBy('placement'),
        ]);
    }

    public function proceedings(): View
    {
        $proceedings = EjournalProceeding::with('category')
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('ejournal.portal', [
            'settings' => EjournalSiteSetting::current(),
            'categories' => EjournalCategory::orderBy('sort_order')->orderBy('id')->get(),
            'journals' => collect(),
            'proceedings' => $proceedings,
            'indexingFilters' => EjournalProceeding::indexingFilterOptions($proceedings),
            'reputableJournals' => collect(),
            'formJournals' => collect(),
            'members' => collect(),
            'partners' => EjournalPartner::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'links' => EjournalPortalLink::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get()->groupBy('placement'),
            'showHomePage' => false,
            'proceedingPage' => true,
        ]);
    }

    public function reputableJournals(): View
    {
        $reputableJournals = EjournalJournal::with('category')
            ->where('is_published', true)
            ->where('is_reputable', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('ejournal.portal', [
            'settings' => EjournalSiteSetting::current(),
            'categories' => EjournalCategory::orderBy('sort_order')->orderBy('id')->get(),
            'journals' => collect(),
            'indexingFilters' => EjournalJournal::indexingFilterOptions($reputableJournals),
            'reputableJournals' => $reputableJournals,
            'formJournals' => collect(),
            'members' => collect(),
            'partners' => EjournalPartner::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'links' => EjournalPortalLink::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get()->groupBy('placement'),
            'showHomePage' => false,
            'reputablePage' => true,
        ]);
    }

    protected function loadBooksCatalog(): \Illuminate\Support\Collection
    {
        $catalogPath = database_path('data/ejournal_books.json');
        if (! is_file($catalogPath)) {
            return collect();
        }

        $decoded = json_decode((string) file_get_contents($catalogPath), true);
        if (! is_array($decoded)) {
            return collect();
        }

        return collect($decoded['books'] ?? [])
            ->filter(fn ($book) => ($book['is_published'] ?? true) !== false)
            ->values();
    }

    public function books(): View
    {
        $books = $this->loadBooksCatalog();
        $bookCategories = $books
            ->pluck('category')
            ->filter(fn ($cat) => is_string($cat) && trim($cat) !== '')
            ->unique()
            ->values();

        return view('ejournal.portal', [
            'settings' => EjournalSiteSetting::current(),
            'categories' => EjournalCategory::orderBy('sort_order')->orderBy('id')->get(),
            'journals' => collect(),
            'reputableJournals' => collect(),
            'formJournals' => collect(),
            'members' => collect(),
            'books' => $books,
            'bookCategories' => $bookCategories,
            'partners' => EjournalPartner::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'links' => EjournalPortalLink::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get()->groupBy('placement'),
            'showHomePage' => false,
            'bookPage' => true,
        ]);
    }

    public function bookDetail(string $slug): View
    {
        $books = $this->loadBooksCatalog();
        $book = $books->firstWhere('slug', $slug);

        abort_if(! $book, 404);

        $sameCategory = $books->filter(fn ($item) => ($item['slug'] ?? '') !== $slug
            && ($item['category'] ?? '') === ($book['category'] ?? ''));
        $others = $books->filter(fn ($item) => ($item['slug'] ?? '') !== $slug
            && ($item['category'] ?? '') !== ($book['category'] ?? ''));
        $relatedBooks = $sameCategory->concat($others)->take(4)->values();

        return view('ejournal.portal', [
            'settings' => EjournalSiteSetting::current(),
            'categories' => EjournalCategory::orderBy('sort_order')->orderBy('id')->get(),
            'journals' => collect(),
            'reputableJournals' => collect(),
            'formJournals' => collect(),
            'members' => collect(),
            'books' => collect(),
            'book' => $book,
            'relatedBooks' => $relatedBooks,
            'partners' => EjournalPartner::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'links' => EjournalPortalLink::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get()->groupBy('placement'),
            'showHomePage' => false,
            'bookDetailPage' => true,
        ]);
    }

    public function storeBookSubmission(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('bookSubmission', [
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:120'],
            'proceeding_title' => ['nullable', 'string', 'max:255'],
            'seminar_title' => ['nullable', 'string', 'max:255'],
            'seminar_abbr' => ['nullable', 'string', 'max:120'],
            'editor' => ['nullable', 'string', 'max:500'],
            'authors' => ['required', 'string', 'max:1000'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'organizer' => ['nullable', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:120'],
            'issn' => ['nullable', 'string', 'max:120'],
            'size' => ['nullable', 'string', 'max:120'],
            'pages' => ['nullable', 'string', 'max:60'],
            'published_at' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:20000'],
            'price' => ['required', 'string', 'max:100'],
            'discount_price' => ['nullable', 'string', 'max:100'],
            'seller_name' => ['required', 'string', 'max:255'],
            'seller_wa' => ['required', 'string', 'max:60'],
            'seller_address' => ['nullable', 'string', 'max:1000'],
            'seller_ktp' => ['nullable', 'string', 'max:60'],
            'seller_bank_name' => ['nullable', 'string', 'max:120'],
            'seller_bank_account' => ['nullable', 'string', 'max:120'],
            'cover_front' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'cover_back' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'table_of_contents_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp', 'max:10240'],
            'table_of_contents' => ['nullable', 'string', 'max:20000'],
        ]);

        $title = trim($validated['title']);
        $category = trim((string) ($validated['category'] ?? '')) ?: 'Buku Ilmiah';

        // Parse Price ("Gratis" or numeric IDR)
        $priceInput = trim($validated['price']);
        $isFree = mb_strtolower($priceInput) === 'gratis' || $priceInput === '0';
        $priceNumeric = 0;
        if (! $isFree) {
            $clean = preg_replace('/,\s*(00|-)$/', '', $priceInput);
            $digits = preg_replace('/\D+/', '', (string) $clean);
            $priceNumeric = $digits !== '' ? (int) $digits : 0;
        }
        $priceFormatted = $isFree
            ? 'Gratis'
            : ($priceNumeric > 0 ? 'Rp ' . number_format($priceNumeric, 0, ',', '.') : $priceInput);

        // Parse Discount Price
        $discountInput = trim((string) ($validated['discount_price'] ?? ''));
        $discountNumeric = 0;
        $discountFormatted = '';
        if ($discountInput !== '') {
            $cleanD = preg_replace('/,\s*(00|-)$/', '', $discountInput);
            $digitsD = preg_replace('/\D+/', '', (string) $cleanD);
            $discountNumeric = $digitsD !== '' ? (int) $digitsD : 0;
            $discountFormatted = $discountNumeric > 0
                ? 'Rp ' . number_format($discountNumeric, 0, ',', '.')
                : $discountInput;
        }

        // Handle Uploads
        $uploadDir = public_path('image/ejournal-books');
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $slugBase = \Illuminate\Support\Str::slug(mb_substr($title, 0, 60)) ?: 'buku-' . time();
        $coverFrontUrl = '';
        if ($request->hasFile('cover_front')) {
            $f = $request->file('cover_front');
            $fname = $slugBase . '-front-' . time() . '.' . strtolower($f->getClientOriginalExtension() ?: 'jpg');
            $f->move($uploadDir, $fname);
            $coverFrontUrl = asset('image/ejournal-books/' . $fname);
        }

        $coverBackUrl = '';
        if ($request->hasFile('cover_back')) {
            $f = $request->file('cover_back');
            $fname = $slugBase . '-back-' . time() . '.' . strtolower($f->getClientOriginalExtension() ?: 'jpg');
            $f->move($uploadDir, $fname);
            $coverBackUrl = asset('image/ejournal-books/' . $fname);
        }

        $tocFileUrl = '';
        if ($request->hasFile('table_of_contents_file')) {
            $tocDir = public_path('files/ejournal-books');
            if (! is_dir($tocDir)) {
                mkdir($tocDir, 0755, true);
            }
            $f = $request->file('table_of_contents_file');
            $fname = $slugBase . '-daftar-isi-' . time() . '.' . strtolower($f->getClientOriginalExtension() ?: 'pdf');
            $f->move($tocDir, $fname);
            $tocFileUrl = asset('files/ejournal-books/' . $fname);
        }

        $specs = [];
        $addSpec = function (string $label, ?string $value) use (&$specs) {
            $v = trim((string) $value);
            if ($v !== '') {
                $specs[$label] = $v;
            }
        };

        $addSpec('Judul Prosiding', $validated['proceeding_title'] ?? null);
        $addSpec('Judul Seminar / Konferensi', $validated['seminar_title'] ?? null);
        $addSpec('Singkatan Seminar / Konferensi', $validated['seminar_abbr'] ?? null);
        $addSpec('Penulis', $validated['authors']);
        $addSpec('Editor', $validated['editor'] ?? null);
        $addSpec('Penerbit', trim((string) ($validated['publisher'] ?? '')) ?: 'Denpasar Institute');
        $addSpec('Lembaga Penyelenggara', $validated['organizer'] ?? null);
        $addSpec('Kategori', $category);
        $addSpec('ISBN', $validated['isbn'] ?? null);
        $addSpec('ISSN', $validated['issn'] ?? null);
        $addSpec('Ukuran', $validated['size'] ?? null);
        $addSpec('Jumlah Halaman', $validated['pages'] ?? null);
        $addSpec('Bulan & Tahun Terbit', $validated['published_at'] ?? null);

        $descRaw = trim($validated['description']);
        $synopsis = preg_match('/<[a-z][\s\S]*>/i', $descRaw)
            ? [$descRaw]
            : array_values(array_filter(array_map('trim', preg_split('/\R{1,}/u', $descRaw) ?: [])));

        $catalogPath = database_path('data/ejournal_books.json');
        $existingBooks = [];
        if (is_file($catalogPath)) {
            $decoded = json_decode((string) file_get_contents($catalogPath), true);
            if (is_array($decoded)) {
                $existingBooks = array_values($decoded['books'] ?? []);
            }
        }

        $existingSlugs = array_column($existingBooks, 'slug');
        $slug = $slugBase;
        $counter = 2;
        while (in_array($slug, $existingSlugs, true)) {
            $slug = $slugBase . '-' . $counter++;
        }

        $newBook = [
            'title' => $title,
            'slug' => $slug,
            'category' => $category,
            'price' => $priceNumeric,
            'price_formatted' => $priceFormatted,
            'price_raw' => $priceFormatted,
            'discount_price' => $discountNumeric,
            'discount_price_formatted' => $discountFormatted,
            'cover_url' => $coverFrontUrl,
            'cover_back_url' => $coverBackUrl,
            'table_of_contents' => trim((string) ($validated['table_of_contents'] ?? '')),
            'table_of_contents_file' => $tocFileUrl,
            'authors' => trim($validated['authors']),
            'isbn' => trim((string) ($validated['isbn'] ?? '')),
            'specs' => $specs,
            'synopsis' => $synopsis,
            'seller' => [
                'name' => trim($validated['seller_name']),
                'whatsapp' => trim($validated['seller_wa']),
                'address' => trim((string) ($validated['seller_address'] ?? '')),
                'ktp' => trim((string) ($validated['seller_ktp'] ?? '')),
                'bank_name' => trim((string) ($validated['seller_bank_name'] ?? '')),
                'bank_account' => trim((string) ($validated['seller_bank_account'] ?? '')),
            ],
            'is_published' => false,
            'submitted_at' => now()->toIso8601String(),
        ];

        array_unshift($existingBooks, $newBook);

        if (! is_dir(dirname($catalogPath))) {
            mkdir(dirname($catalogPath), 0755, true);
        }
        file_put_contents($catalogPath, json_encode([
            'synced_at' => now()->toIso8601String(),
            'total' => count($existingBooks),
            'books' => $existingBooks,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        return redirect()
            ->route('ejournal.books.index')
            ->with('book_success', 'Pengajuan katalog buku "' . $title . '" berhasil dikirim dan sedang menunggu peninjauan admin sebelum ditayangkan.');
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
            'journals.*' => ['integer', Rule::exists('ejournal.journals', 'id')->where('is_published', true)],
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
            'code' => ['required', 'string', 'max:255', 'unique:ejournal.journals,code'],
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
            ? EjournalMedia::store($request->file('cover'), 'journals')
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
}
