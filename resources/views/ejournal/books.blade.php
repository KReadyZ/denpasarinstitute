@extends('ejournal.layouts.app')

@push('head-styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.9.1/summernote-lite.min.css">
@endpush

@section('content')
@include('ejournal.partials.book-styles')

<section id="buku" class="reputable-page" aria-label="Katalog buku">
    <div class="site-container">
        <div class="book-page-heading">
            <div class="section-heading">
                <h2 id="book-page-title">Katalog Buku</h2>
                <p id="book-page-subtitle">Koleksi buku referensi, buku ajar, dan monograf ilmiah terbitan {{ $settings->site_name }}.</p>
            </div>
            <button type="button" class="button button-red manager-button" id="open-book-form">Ajukan Katalog</button>
        </div>
        @if (session('book_success'))
            <div class="manager-alert manager-alert-success" role="status">{{ session('book_success') }}</div>
        @endif
        <div class="search-panel">
            <label class="search-field">
                <svg class="icon"><use href="#i-search" /></svg>
                <input id="book-search" type="search" placeholder="Cari buku berdasarkan judul, penulis, atau ISBN..." aria-label="Cari buku">
            </label>
            @if (($bookCategories ?? collect())->isNotEmpty())
                <div class="category-row"><strong id="book-category-filter-label">Kategori:</strong>
                    <div class="category-buttons" role="group" aria-label="Filter kategori buku">
                        <button type="button" class="chip selected" data-book-category="all">Semua Kategori</button>
                        @foreach ($bookCategories as $bookCat)
                            <button type="button" class="chip" data-book-category="{{ $bookCat }}">{{ $bookCat }}</button>
                        @endforeach
                    </div>
                </div>
            @endif
            <div class="category-row"><strong id="book-price-filter-label">Rentang Harga:</strong>
                <div class="category-buttons" role="group" aria-label="Filter rentang harga buku">
                    <button type="button" class="chip selected" data-book-price="all">Semua Harga</button>
                    <button type="button" class="chip" data-book-price="under-80">&lt; Rp 80.000</button>
                    <button type="button" class="chip" data-book-price="80-100">Rp 80.000 – Rp 100.000</button>
                    <button type="button" class="chip" data-book-price="over-100">&gt; Rp 100.000</button>
                </div>
            </div>
            <div class="category-row"><strong id="book-sort-label">Urutkan:</strong>
                <div class="category-buttons" role="group" aria-label="Urutkan katalog buku">
                    <button type="button" class="chip selected" data-book-sort="default">Terbaru</button>
                    <button type="button" class="chip" data-book-sort="price-asc">Harga Terendah</button>
                    <button type="button" class="chip" data-book-sort="price-desc">Harga Tertinggi</button>
                    <button type="button" class="chip" data-book-sort="title-asc">Judul A–Z</button>
                </div>
            </div>
            <div class="filter-actions">
                <button type="button" id="reset-book-filters" class="chip filter-button"><svg class="icon"><use href="#i-filter" /></svg> Reset Filter</button>
            </div>
        </div>
        <p class="results-text" id="book-result-count">{{ ($books ?? collect())->count() }} buku tersedia.</p>
        <div class="book-grid" id="book-grid">
            @foreach (($books ?? collect()) as $idx => $book)
                @php($bookUrl = route('ejournal.books.show', $book['slug'] ?? ''))
                <article class="book-card"
                    data-book-index="{{ $idx }}"
                    data-book-category="{{ $book['category'] ?? 'Buku Ilmiah' }}"
                    data-book-title="{{ mb_strtolower(($book['title'] ?? '') . ' ' . ($book['authors'] ?? '') . ' ' . ($book['isbn'] ?? '')) }}"
                    data-book-price="{{ (int) ($book['price'] ?? 0) }}">
                    <a href="{{ $bookUrl }}" class="book-cover-wrap">
                        <img src="{{ $book['cover_url'] ?? asset('images/journal-dummy.jpg') }}"
                            alt="Sampul {{ $book['title'] ?? 'Buku' }}"
                            class="book-cover-img"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='{{ asset('images/journal-dummy.jpg') }}';">
                    </a>
                    <div class="book-body">
                        @if (!empty($book['category']))
                            <span class="book-cat-pill">{{ $book['category'] }}</span>
                        @endif
                        <h3 class="book-title">
                            <a href="{{ $bookUrl }}">{{ $book['title'] ?? '' }}</a>
                        </h3>
                        <div class="book-footer">
                            <div class="book-price-row">
                                <span class="book-price-label" data-book-i18n="price">Harga</span>
                                <span class="book-price">{{ $book['price_formatted'] ?? ($book['price_raw'] ?? 'Hubungi Kami') }}</span>
                            </div>
                            <a href="{{ $bookUrl }}" class="book-cta" data-book-i18n="cta">Selengkapnya</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div id="book-empty" class="empty-state" @if (($books ?? collect())->isNotEmpty()) hidden @endif>
            <p id="book-empty-text">Tidak ada buku yang sesuai dengan pencarian atau filter Anda.</p>
            <button type="button" class="button button-outline" id="empty-reset-books">Tampilkan semua buku</button>
        </div>
        <nav class="pagination" id="book-pagination" aria-label="Halaman katalog buku">
            <button type="button" id="book-prev-page">‹ Sebelum</button>
            <span id="book-page-buttons" class="flex flex-wrap gap-2"></span>
            <button type="button" id="book-next-page">Lanjut ›</button>
        </nav>
    </div>
</section>
@endsection

@push('dialogs')
    @include('ejournal.partials.book-dialog')
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.9.1/summernote-lite.min.js"></script>
<style>
    .note-editor.note-frame {
        border-radius: 10px !important;
        border-color: var(--line, #dce9f5) !important;
        background: var(--surface, #fff) !important;
    }
    .note-editor .note-toolbar {
        background: var(--surface-soft, #edf6ff) !important;
        border-bottom: 1px solid var(--line, #dce9f5) !important;
    }
    .note-editor .note-editable {
        background: var(--surface, #fff) !important;
        color: var(--ink, #152b45) !important;
        font-family: 'Poppins', sans-serif !important;
        font-size: .9rem !important;
    }
    [data-theme="dark"] .note-editor .note-btn {
        background: var(--surface, #152436) !important;
        color: var(--ink, #e7f1fc) !important;
        border-color: var(--line, #293d52) !important;
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const initPublicSummernote = () => {
            if (!window.jQuery || !window.jQuery.fn.summernote) return;
            window.jQuery('.summernote-public').each(function () {
                const $el = window.jQuery(this);
                if ($el.next('.note-editor').length) return;
                $el.summernote({
                    height: 170,
                    placeholder: $el.attr('placeholder') || 'Tulis di sini...',
                    toolbar: [
                        ['style', ['bold', 'italic', 'underline', 'clear']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link']],
                        ['view', ['codeview']]
                    ]
                });
            });
        };

        const bookDialog = document.querySelector('#book-dialog');
        const openBookBtn = document.querySelector('#open-book-form');
        if (bookDialog) {
            openBookBtn?.addEventListener('click', () => {
                bookDialog.showModal();
                initPublicSummernote();
            });
            document.querySelector('#close-book-form')?.addEventListener('click', () => bookDialog.close());
            document.querySelector('#cancel-book-form')?.addEventListener('click', () => bookDialog.close());
            bookDialog.addEventListener('click', (e) => { if (e.target === bookDialog) bookDialog.close(); });
            if (bookDialog.dataset.openOnLoad === 'true') {
                bookDialog.showModal();
                initPublicSummernote();
            }
        }

        const grid = document.querySelector('#book-grid');
        if (!grid) return;

        const allCards = [...grid.querySelectorAll('.book-card')];
        const searchInput = document.querySelector('#book-search');
        const resultCount = document.querySelector('#book-result-count');
        const emptyState = document.querySelector('#book-empty');
        const paginationNav = document.querySelector('#book-pagination');
        const pageButtonsWrap = document.querySelector('#book-page-buttons');
        const prevBtn = document.querySelector('#book-prev-page');
        const nextBtn = document.querySelector('#book-next-page');

        let selectedCategory = 'all';
        let priceRange = 'all';
        let sortMode = 'default';
        let currentPage = 1;
        const perPage = 16;

        const scrollToCatalog = () => {
            const section = document.querySelector('#buku');
            if (!section) return;
            const top = section.getBoundingClientRect().top + window.scrollY - 24;
            window.scrollTo({ top, behavior: 'smooth' });
        };

        const matchesPrice = (price) => {
            if (priceRange === 'all') return true;
            if (priceRange === 'under-80') return price > 0 && price < 80000;
            if (priceRange === '80-100') return price >= 80000 && price <= 100000;
            if (priceRange === 'over-100') return price > 100000;
            return true;
        };

        const getFiltered = () => {
            const q = (searchInput?.value || '').trim().toLocaleLowerCase('id');
            const matched = allCards.filter((card) => {
                const title = card.dataset.bookTitle || '';
                const cat = card.dataset.bookCategory || '';
                const price = Number(card.dataset.bookPrice || 0);
                const matchCat = selectedCategory === 'all' || cat === selectedCategory;
                return matchCat && (!q || title.includes(q)) && matchesPrice(price);
            });

            matched.sort((a, b) => {
                if (sortMode === 'price-asc') {
                    return (Number(a.dataset.bookPrice) || 999999999) - (Number(b.dataset.bookPrice) || 999999999);
                }
                if (sortMode === 'price-desc') {
                    return Number(b.dataset.bookPrice || 0) - Number(a.dataset.bookPrice || 0);
                }
                if (sortMode === 'title-asc') {
                    return (a.dataset.bookTitle || '').localeCompare(b.dataset.bookTitle || '', 'id');
                }
                return Number(a.dataset.bookIndex || 0) - Number(b.dataset.bookIndex || 0);
            });

            return matched;
        };

        const renderPagination = (totalPages) => {
            if (!paginationNav || !pageButtonsWrap) return;
            paginationNav.hidden = totalPages <= 1;
            pageButtonsWrap.replaceChildren();
            for (let p = 1; p <= totalPages; p++) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = String(p);
                if (p === currentPage) {
                    btn.classList.add('current');
                    btn.setAttribute('aria-current', 'page');
                }
                btn.addEventListener('click', () => {
                    currentPage = p;
                    render();
                    scrollToCatalog();
                });
                pageButtonsWrap.appendChild(btn);
            }
            if (prevBtn) prevBtn.disabled = currentPage <= 1;
            if (nextBtn) nextBtn.disabled = currentPage >= totalPages;
        };

        const applyBookLang = () => {
            const isEn = document.documentElement.lang === 'en';
            const setText = (sel, idText, enText) => {
                const el = document.querySelector(sel);
                if (el) el.textContent = isEn ? enText : idText;
            };
            setText('#book-page-title', 'Katalog Buku', 'Book Catalog');
            setText('#book-page-subtitle', 'Koleksi buku referensi, buku ajar, dan monograf ilmiah terbitan {{ $settings->site_name }}.', 'Collection of academic reference books, textbooks, and scholarly monographs published by {{ $settings->site_name }}.');
            setText('#book-category-filter-label', 'Kategori:', 'Category:');
            setText('[data-book-category="all"]', 'Semua Kategori', 'All Categories');
            setText('#book-price-filter-label', 'Rentang Harga:', 'Price Range:');
            setText('#book-sort-label', 'Urutkan:', 'Sort By:');
            setText('[data-book-price="all"]', 'Semua Harga', 'All Prices');
            setText('[data-book-sort="default"]', 'Terbaru', 'Latest');
            setText('[data-book-sort="price-asc"]', 'Harga Terendah', 'Lowest Price');
            setText('[data-book-sort="price-desc"]', 'Harga Tertinggi', 'Highest Price');
            setText('[data-book-sort="title-asc"]', 'Judul A–Z', 'Title A–Z');
            setText('#book-empty-text', 'Tidak ada buku yang sesuai dengan pencarian atau filter Anda.', 'No books match your search or filter.');
            setText('#empty-reset-books', 'Tampilkan semua buku', 'Show all books');
            setText('#book-prev-page', '‹ Sebelum', '‹ Previous');
            setText('#book-next-page', 'Lanjut ›', 'Next ›');
            const searchJump = document.querySelector('.search-jump');
            if (searchJump) {
                const label = searchJump.querySelector(':scope > .translation-label');
                if (label) label.textContent = isEn ? 'Find Books' : 'Cari Buku';
            }
            if (searchInput) {
                searchInput.placeholder = isEn ? 'Search books by title, author, or ISBN...' : 'Cari buku berdasarkan judul, penulis, atau ISBN...';
            }
            document.querySelectorAll('[data-book-i18n="price"]').forEach((el) => {
                el.textContent = isEn ? 'Price' : 'Harga';
            });
            document.querySelectorAll('[data-book-i18n="cta"]').forEach((el) => {
                el.textContent = isEn ? 'Read More' : 'Selengkapnya';
            });
        };

        const render = () => {
            const filtered = getFiltered();
            const total = filtered.length;
            const totalPages = Math.max(1, Math.ceil(total / perPage));
            currentPage = Math.min(currentPage, totalPages);

            allCards.forEach((card) => { card.hidden = true; });
            const start = (currentPage - 1) * perPage;
            const pageItems = filtered.slice(start, start + perPage);
            const frag = document.createDocumentFragment();
            pageItems.forEach((card) => {
                card.hidden = false;
                frag.appendChild(card);
            });
            grid.appendChild(frag);

            const isEn = document.documentElement.lang === 'en';
            const from = total ? start + 1 : 0;
            const to = Math.min(start + perPage, total);
            if (resultCount) {
                resultCount.textContent = isEn
                    ? `Showing ${from}–${to} of ${total} books.`
                    : `Menampilkan ${from}–${to} dari ${total} buku.`;
            }
            if (emptyState) emptyState.hidden = total > 0;
            renderPagination(totalPages);
        };

        searchInput?.addEventListener('input', () => {
            currentPage = 1;
            render();
        });

        document.querySelectorAll('[data-book-category]').forEach((btn) => {
            btn.addEventListener('click', () => {
                selectedCategory = btn.dataset.bookCategory;
                currentPage = 1;
                document.querySelectorAll('[data-book-category]').forEach((b) => b.classList.toggle('selected', b === btn));
                render();
            });
        });

        document.querySelectorAll('[data-book-price]').forEach((btn) => {
            btn.addEventListener('click', () => {
                priceRange = btn.dataset.bookPrice;
                currentPage = 1;
                document.querySelectorAll('[data-book-price]').forEach((b) => b.classList.toggle('selected', b === btn));
                render();
            });
        });

        document.querySelectorAll('[data-book-sort]').forEach((btn) => {
            btn.addEventListener('click', () => {
                sortMode = btn.dataset.bookSort;
                currentPage = 1;
                document.querySelectorAll('[data-book-sort]').forEach((b) => b.classList.toggle('selected', b === btn));
                render();
            });
        });

        const resetAll = () => {
            if (searchInput) searchInput.value = '';
            selectedCategory = 'all';
            priceRange = 'all';
            sortMode = 'default';
            currentPage = 1;
            document.querySelectorAll('[data-book-category]').forEach((b) => b.classList.toggle('selected', b.dataset.bookCategory === 'all'));
            document.querySelectorAll('[data-book-price]').forEach((b) => b.classList.toggle('selected', b.dataset.bookPrice === 'all'));
            document.querySelectorAll('[data-book-sort]').forEach((b) => b.classList.toggle('selected', b.dataset.bookSort === 'default'));
            render();
        };

        document.querySelector('#reset-book-filters')?.addEventListener('click', resetAll);
        document.querySelector('#empty-reset-books')?.addEventListener('click', resetAll);
        prevBtn?.addEventListener('click', () => { if (currentPage > 1) { currentPage--; render(); scrollToCatalog(); } });
        nextBtn?.addEventListener('click', () => { currentPage++; render(); scrollToCatalog(); });

        applyBookLang();
        render();
        new MutationObserver(() => {
            applyBookLang();
            render();
        }).observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['lang'],
        });
    });
</script>
@endpush
