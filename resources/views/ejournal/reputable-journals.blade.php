@extends('ejournal.layouts.app')

@section('content')
<section id="reputable-journal" class="reputable-page">
    <div class="site-container">
        <div class="reputable-heading">
            <div class="section-heading">
                <h2>Reputable Journal</h2>
                <p>Jelajahi jurnal bereputasi nasional dan internasional.</p>
            </div>
            <button type="button" class="button button-red manager-button" id="open-reputable-form">Ajukan Jurnal</button>
        </div>
        @if (session('reputable_success'))
            <div class="manager-alert manager-alert-success" role="status">{{ session('reputable_success') }}</div>
        @endif
        <div class="search-panel reputable-search-panel">
            <label class="search-field">
                <svg class="icon"><use href="#i-search" /></svg>
                <input id="reputable-search" type="search" placeholder="Cari jurnal berdasarkan judul, singkatan, atau ISSN..." aria-label="Cari reputable journal">
            </label>
            <div class="category-row"><strong>Pengindex:</strong>
                <div class="reputable-filters category-buttons" role="group" aria-label="Filter pengindex reputable journal">
                    <button type="button" class="chip selected" data-reputable-filter="all">Semua Pengindex</button>
                    @foreach ($indexingFilters ?? \App\Models\Ejournal\EjournalJournal::INDEXING_OPTIONS as $indexerKey => $indexerLabel)
                        <button type="button" class="chip" data-reputable-filter="{{ $indexerKey }}" data-indexer-label="{{ $indexerLabel }}">{{ $indexerLabel }}</button>
                    @endforeach
                </div>
            </div>
            <div class="filter-actions">
                <button id="reset-reputable-filters" class="chip filter-button"><svg class="icon"><use href="#i-filter" /></svg> Reset Filter</button>
            </div>
        </div>
        <p class="results-text" id="reputable-result-count">{{ $reputableJournals->count() }} jurnal tersedia.</p>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3" id="reputable-grid">
            @foreach ($reputableJournals as $journal)
                <x-ejournal.journal-card :journal="$journal" :is-reputable-page="true" />
            @endforeach
        </div>
        <div id="reputable-empty" @class(['reputable-empty' => $reputableJournals->isEmpty()]) @if ($reputableJournals->isNotEmpty()) hidden @endif>
            <p id="reputable-empty-text">Belum ada jurnal bereputasi yang sesuai filter.</p>
            <div class="empty-actions">
                <button type="button" class="button button-outline" id="empty-reset-reputable">Tampilkan semua jurnal</button>
                <button type="button" class="button button-red" id="empty-open-reputable">Ajukan Jurnal</button>
            </div>
        </div>
    </div>
</section>
@endsection

@push('dialogs')
    @include('ejournal.partials.reputable-dialog')
@endpush
