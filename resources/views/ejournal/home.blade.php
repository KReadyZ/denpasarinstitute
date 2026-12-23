@extends('ejournal.layouts.app')

@section('content')
@php($heroBackgrounds = $settings->heroBackgroundUrls())
<section class="hero" data-background-images='@json($heroBackgrounds, JSON_UNESCAPED_SLASHES)'>
    <div class="hero-background hero-background-current is-active" aria-hidden="true"
        style="background-image: url('{{ $heroBackgrounds[0] }}')"></div>
    <div class="hero-background hero-background-next" aria-hidden="true"></div>
    <div class="hero-content site-container">
        <div class="hero-copy">
            <h1>{{ $settings->hero_title }}</h1>
            <p>{{ $settings->hero_subtitle }}</p>
            <div class="flex flex-wrap gap-3"><a class="button button-white" href="#jurnal"><svg class="icon">
                        <use href="#i-book" />
                    </svg> Jelajahi Jurnal</a><button type="button" class="button button-accent"
                    id="open-submission-modal"><svg class="icon">
                        <use href="#i-send" />
                    </svg> Kirim Naskah</button></div><small>{{ $settings->hero_note }}</small>
        </div>
    </div>
</section>

<section id="jurnal" class="catalog site-container" aria-label="Katalog jurnal">
    <div class="section-heading">
        <h2>Jelajahi Jurnal</h2>
        <p>Temukan publikasi ilmiah sesuai bidang minat Anda.</p>
    </div>
    <div class="search-panel"><label class="search-field"><svg class="icon">
                <use href="#i-search" />
            </svg><input id="journal-search" type="search"
                placeholder="Cari jurnal berdasarkan judul, singkatan, atau ISSN..."
                aria-label="Cari jurnal"></label>
        <div class="category-row"><strong>Kategori:</strong>
            <div class="category-buttons">
                <button class="chip selected" data-category="Semua Bidang">Semua Bidang</button>
                @foreach ($categories as $category)
                    <button class="chip" data-category="{{ $category->name }}">{{ $category->name }}</button>
                @endforeach
            </div>
        </div>
        <div class="category-row"><strong>Pengindex:</strong>
            <div class="category-buttons">
                <button class="chip selected" data-catalog-indexer="all">Semua Pengindex</button>
                @foreach ($indexingFilters ?? \App\Models\Ejournal\EjournalJournal::INDEXING_OPTIONS as $indexerKey => $indexerLabel)
                    <button class="chip" data-catalog-indexer="{{ $indexerKey }}">{{ $indexerLabel }}</button>
                @endforeach
            </div>
        </div>
        <div class="filter-actions" style="flex-wrap:wrap;align-items:center;gap:9px;"><button id="reset-filters" class="chip filter-button"><svg class="icon">
                    <use href="#i-filter" />
                </svg> Reset Filter</button><button type="button" class="chip" data-nav-role="Editor" data-quick-role="Editor">Editor
                ({{ $members->where('role', 'Editor')->count() }})</button><button type="button" class="chip" data-nav-role="Reviewer" data-quick-role="Reviewer">Reviewer
                ({{ $members->where('role', 'Reviewer')->count() }})</button><button type="button"
                class="button button-red manager-button" data-open-manager-form>Daftar</button></div>
    </div>
    <p class="results-text" id="result-count">{{ $journals->count() }} jurnal tersedia.</p>
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3" id="journal-grid"
        data-auto-shuffle="{{ $settings->journal_auto_shuffle ? 'true' : 'false' }}"
        data-shuffle-interval="{{ $settings->journalShuffleIntervalSeconds() * 1000 }}">
        @foreach ($journals as $journal)
            <x-ejournal.journal-card :journal="$journal" />
        @endforeach
    </div>
    <div id="empty-state" class="empty-state" hidden>
        <p id="empty-state-text">Tidak ada jurnal yang sesuai. Coba kata kunci atau kategori lain.</p><button
            type="button" class="button button-outline" id="empty-reset-catalog">Tampilkan semua jurnal</button>
    </div>
    <nav class="pagination" aria-label="Halaman katalog"><button id="previous-page">‹ Sebelum</button><span
            id="page-buttons"
            class="flex gap-2">@for ($number = 1; $number <= max(1, (int) ceil($journals->count() / 9)); $number++)<button
                data-page="{{ $number }}" @class(['current' => $number === 1])
            aria-label="Halaman {{ $number }}">{{ $number }}</button>@endfor</span><button
            id="next-page">Lanjut ›</button></nav>
</section>

<section class="team-section" id="pengelola">
    <div class="site-container">
        <div class="team-heading">
            <div>
                <h2>Dewan Editor &amp; Reviewer</h2>
                <p>Jajaran editor dan reviewer profesional yang menjaga standar kualitas publikasi ilmiah di
                    lingkungan {{ $settings->site_name }}.</p>
            </div>
            <div class="team-filters"><button class="chip selected" data-role="all">Semua
                    ({{ $members->count() }})</button><button class="chip" data-role="Editor">Editor
                    ({{ $members->where('role', 'Editor')->count() }})</button><button class="chip"
                    data-role="Reviewer">Reviewer
                    ({{ $members->where('role', 'Reviewer')->count() }})</button><button type="button"
                    class="button button-red manager-button" id="open-manager-form">Daftar</button></div>
        </div>
        @if (session('manager_success'))
            <div class="manager-alert manager-alert-success" role="status">{{ session('manager_success') }}</div>
        @endif
        <div class="team-slider" id="team-slider">
            <button type="button" class="team-slider-arrow team-slider-prev" id="team-prev"
                aria-label="Slide sebelumnya" hidden>‹</button>
            <div class="team-slider-track" id="team-track">
                <div class="team-slide" id="team-grid">
                    @foreach ($members as $member)
                        <article class="person-card {{ $member->role === 'Editor' ? 'is-editor' : '' }}"
                            data-person-role="{{ $member->role }}">
                            <div class="avatar">@if ($member->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($member->photo))<img class="avatar-photo"
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($member->photo) }}"
                                alt="{{ $member->name }}"
                            loading="lazy">@else<span>{{ $member->initials }}</span>
                                    <div class="avatar-shoulders"></div>@endif
                            </div><span class="role-badge">{{ $member->role }}</span>
                            <h3>{{ $member->name }}</h3>@if ($member->journals)
                                <p class="person-journals"><svg class="icon">
                                        <use href="#i-book" />
                            </svg> {{ $member->journals }}</p>@endif
                            @if ($member->sinta_url || $member->scopus_url || $member->orcid_url || $member->google_scholar_url || $member->others_url)
                                <div class="person-links" aria-label="Profil akademik">@if ($member->sinta_url)<a
                                    href="{{ $member->sinta_url }}" target="_blank"
                                rel="noopener noreferrer">SINTA</a>@endif @if ($member->scopus_url)<a
                                            href="{{ $member->scopus_url }}" target="_blank"
                                        rel="noopener noreferrer">Scopus</a>@endif @if ($member->orcid_url)<a
                                            href="{{ $member->orcid_url }}" target="_blank"
                                        rel="noopener noreferrer">ORCID</a>@endif @if ($member->google_scholar_url)<a
                                            href="{{ $member->google_scholar_url }}" target="_blank"
                                        rel="noopener noreferrer">Google Scholar</a>@endif @if ($member->others_url)<a
                                            href="{{ $member->others_url }}" target="_blank"
                            rel="noopener noreferrer">Others</a>@endif</div>@endif
                        </article>
                    @endforeach
                </div>
            </div>
            <button type="button" class="team-slider-arrow team-slider-next" id="team-next"
                aria-label="Slide berikutnya" hidden>›</button>
            <div class="team-slider-dots" id="team-dots" aria-label="Navigasi slide editor dan reviewer" hidden>
            </div>
        </div>
    </div>
</section>
@endsection

@push('dialogs')
    @include('ejournal.partials.submission-dialog')
    @include('ejournal.partials.manager-dialog')
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const managerDialog = document.querySelector('#manager-dialog');
        document.querySelectorAll('[data-open-manager-form]').forEach((btn) => {
            btn.addEventListener('click', () => managerDialog?.showModal());
        });
        const syncQuickButtons = () => {
            const isEn = document.documentElement.lang === 'en';
            const editorCount = document.querySelectorAll('[data-person-role="Editor"]').length;
            const reviewerCount = document.querySelectorAll('[data-person-role="Reviewer"]').length;
            document.querySelectorAll('[data-quick-role="Editor"]').forEach((btn) => {
                btn.textContent = `${isEn ? 'Editors' : 'Editor'} (${editorCount})`;
            });
            document.querySelectorAll('[data-quick-role="Reviewer"]').forEach((btn) => {
                btn.textContent = `${isEn ? 'Reviewers' : 'Reviewer'} (${reviewerCount})`;
            });
            document.querySelectorAll('[data-open-manager-form]').forEach((btn) => {
                btn.textContent = isEn ? 'Register' : 'Daftar';
            });
        };
        syncQuickButtons();
        new MutationObserver(syncQuickButtons).observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['lang'],
        });
    });
</script>
@endpush
