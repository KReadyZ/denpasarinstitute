<dialog id="submission-dialog" class="manager-dialog submission-dialog" aria-labelledby="submission-dialog-title">
    <button type="button" class="dialog-close" id="close-submission-modal"
        aria-label="Tutup daftar jurnal kirim naskah">×</button>
    <div class="manager-dialog-header">
        <h2 id="submission-dialog-title">Pilih Jurnal untuk Kirim Naskah</h2>
        <p class="manager-dialog-subtitle">Pilih salah satu jurnal yang tersedia di bawah ini untuk langsung menuju
            halaman jurnal tujuan.</p>
    </div>
    <div class="submission-search-wrap">
        <label class="search-field">
            <svg class="icon">
                <use href="#i-search" />
            </svg>
            <input id="submission-search" type="search"
                placeholder="Cari jurnal berdasarkan nama, singkatan, ISSN, atau bidang..."
                aria-label="Cari jurnal tujuan pengiriman naskah">
        </label>
    </div>
    <div class="submission-journal-list" id="submission-journal-list">
        @forelse ($formJournals as $submissionJournal)
        @php($submissionTargetUrl = $submissionJournal->submission_url ?: $submissionJournal->journal_url ?: $submissionJournal->ojs_url ?: $settings->submission_url)
        @if ($submissionTargetUrl)
            <a class="submission-journal-item" href="{{ $submissionTargetUrl }}" target="_blank"
                rel="noopener noreferrer"
                data-title="{{ $submissionJournal->title }} {{ $submissionJournal->code }} {{ $submissionJournal->issn }} {{ $submissionJournal->category?->name }}">
                <div class="submission-journal-main">
                    <div class="submission-journal-meta">
                        <span class="submission-journal-code">{{ $submissionJournal->code }}</span>
                        @if ($submissionJournal->issn)
                            <span class="submission-journal-issn">ISSN {{ $submissionJournal->issn }}</span>
                        @endif
                        @if ($submissionJournal->category)
                            <span class="submission-journal-category">{{ $submissionJournal->category->name }}</span>
                        @endif
                    </div>
                    <strong class="submission-journal-title">{{ $submissionJournal->title }}</strong>
                </div>
                <span class="submission-journal-cta">Buka Jurnal ↗</span>
            </a>
        @else
            <button type="button" class="submission-journal-item"
                data-notice="Alamat jurnal untuk {{ $submissionJournal->code }} belum tersedia."
                data-title="{{ $submissionJournal->title }} {{ $submissionJournal->code }} {{ $submissionJournal->issn }} {{ $submissionJournal->category?->name }}">
                <div class="submission-journal-main">
                    <div class="submission-journal-meta">
                        <span class="submission-journal-code">{{ $submissionJournal->code }}</span>
                        @if ($submissionJournal->issn)
                            <span class="submission-journal-issn">ISSN {{ $submissionJournal->issn }}</span>
                        @endif
                        @if ($submissionJournal->category)
                            <span class="submission-journal-category">{{ $submissionJournal->category->name }}</span>
                        @endif
                    </div>
                    <strong class="submission-journal-title">{{ $submissionJournal->title }}</strong>
                </div>
                <span class="submission-journal-cta">Buka Jurnal ↗</span>
            </button>
        @endif
        @empty
        <p class="submission-empty">Belum ada jurnal yang tersedia.</p>
        @endforelse
    </div>
    <p class="submission-empty" id="submission-empty" hidden>Tidak ada jurnal yang sesuai dengan pencarian Anda.</p>
    <div class="manager-form-actions">
        @if ($settings->submission_url)
            <a href="{{ $settings->submission_url }}" target="_blank" rel="noopener noreferrer"
                class="button button-outline" id="submission-portal-link">Portal OJS Utama ↗</a>
        @endif
        <button type="button" class="button button-blue" id="cancel-submission-modal">Tutup</button>
    </div>
</dialog>
