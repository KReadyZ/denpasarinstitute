@extends('ejournal.layouts.app')

@section('content')
<section id="prosiding" class="reputable-page">
    <div class="site-container">
        <div class="section-heading">
            <h2>Prosiding</h2>
            <p>Telusuri kumpulan prosiding seminar, konferensi, dan simposium ilmiah.</p>
        </div>
        <div class="search-panel">
            <label class="search-field">
                <svg class="icon"><use href="#i-search" /></svg>
                <input id="proceeding-search" type="search" placeholder="Cari prosiding berdasarkan judul, singkatan, atau ISBN/ISSN..." aria-label="Cari prosiding">
            </label>
            <div class="category-row"><strong>Kategori:</strong>
                <div class="category-buttons" role="group" aria-label="Filter kategori prosiding">
                    <button type="button" class="chip selected" data-proceeding-category="Semua Bidang">Semua Bidang</button>
                    @foreach ($categories as $category)
                        <button type="button" class="chip" data-proceeding-category="{{ $category->name }}">{{ $category->name }}</button>
                    @endforeach
                </div>
            </div>
            <div class="category-row"><strong>Pengindex:</strong>
                <div class="category-buttons" role="group" aria-label="Filter pengindex prosiding">
                    <button type="button" class="chip selected" data-proceeding-indexer="all">Semua Pengindex</button>
                    @foreach ($indexingFilters ?? \App\Models\Ejournal\EjournalProceeding::defaultIndexingOptions() as $indexerKey => $indexerLabel)
                        <button type="button" class="chip" data-proceeding-indexer="{{ $indexerKey }}" data-indexer-label="{{ $indexerLabel }}">{{ $indexerLabel }}</button>
                    @endforeach
                </div>
            </div>
            <div class="filter-actions">
                <button type="button" id="reset-proceeding-filters" class="chip filter-button"><svg class="icon"><use href="#i-filter" /></svg> Reset Filter</button>
            </div>
        </div>
        <p class="results-text" id="proceeding-result-count">{{ ($proceedings ?? collect())->count() }} prosiding tersedia.</p>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3" id="proceeding-grid">
            @foreach (($proceedings ?? collect()) as $proceeding)
                <x-ejournal.proceeding-card :proceeding="$proceeding" />
            @endforeach
        </div>
        <div id="proceeding-empty" @class(['reputable-empty' => ($proceedings ?? collect())->isEmpty()]) @if (($proceedings ?? collect())->isNotEmpty()) hidden @endif>
            <p id="proceeding-empty-text">Belum ada prosiding yang sesuai filter.</p>
            <div class="empty-actions">
                <button type="button" class="button button-outline" id="empty-reset-proceeding">Tampilkan semua prosiding</button>
            </div>
        </div>
    </div>
</section>
@endsection
