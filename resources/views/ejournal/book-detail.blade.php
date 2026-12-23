@extends('ejournal.layouts.app')

@section('content')
@include('ejournal.partials.book-styles')

@if (!empty($book))
<section id="buku-detail" class="reputable-page" aria-label="Detail buku">
    <div class="site-container">
        <nav class="book-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('ejournal.home') }}">Beranda</a>
            <span>›</span>
            <a href="{{ route('ejournal.books.index') }}">Katalog Buku</a>
            <span>›</span>
            <span>{{ $book['title'] ?? '' }}</span>
        </nav>

        <div class="book-detail-card">
            <div class="book-detail-cover-box">
                <img src="{{ $book['cover_url'] ?? asset('images/journal-dummy.jpg') }}"
                    alt="Sampul {{ $book['title'] ?? 'Buku' }}"
                    onerror="this.onerror=null;this.src='{{ asset('images/journal-dummy.jpg') }}';">
            </div>
            <div>
                @if (!empty($book['category']))
                    <span class="book-cat-pill">{{ $book['category'] }}</span>
                @endif
                <h1 class="book-detail-title">{{ $book['title'] ?? '' }}</h1>
                <div class="book-detail-price-box">
                    <span class="book-price-label">Harga</span>
                    @if (!empty($book['discount_price_formatted']))
                        <span style="text-decoration:line-through;color:var(--muted);font-size:1rem;font-weight:600;">{{ $book['price_formatted'] ?? '' }}</span>
                        <span class="book-price">{{ $book['discount_price_formatted'] }}</span>
                    @else
                        <span class="book-price">{{ $book['price_formatted'] ?? ($book['price_raw'] ?? 'Hubungi Kami') }}</span>
                    @endif
                </div>

                @if (!empty($book['specs']))
                    <table class="book-specs-table">
                        <tbody>
                            @foreach ($book['specs'] as $specKey => $specVal)
                                <tr>
                                    <th>{{ $specKey }}</th>
                                    <td>{{ $specVal }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

                <div class="book-detail-actions">
                    @php($waPrice = !empty($book['discount_price_formatted']) ? $book['discount_price_formatted'] : ($book['price_formatted'] ?? 'Hubungi Kami'))
                    @php($waMessage = rawurlencode("Halo {$settings->site_name}, saya ingin memesan buku:\n\nJudul: " . ($book['title'] ?? '') . "\nHarga: {$waPrice}\n\nMohon informasi ketersediaan dan cara pemesanannya. Terima kasih."))
                    <a href="https://wa.me/6282321327880?text={{ $waMessage }}" target="_blank" rel="noopener noreferrer" class="button" style="background:#16a34a;color:#fff;border-color:#16a34a;">Pesan via WA 1 (+62 823-2132-7880)</a>
                    <a href="https://wa.me/6285113119963?text={{ $waMessage }}" target="_blank" rel="noopener noreferrer" class="button" style="background:#059669;color:#fff;border-color:#059669;">Pesan via WA 2 (+62 851-1311-9963)</a>
                    <a href="{{ route('ejournal.books.index') }}" class="button button-outline">← Kembali ke Katalog Buku</a>
                </div>
            </div>
        </div>

        @if (!empty($book['synopsis']))
            <div class="book-synopsis-card">
                <h3>Deskripsi</h3>
                @foreach ($book['synopsis'] as $paragraph)
                    @if (preg_match('/<[a-z][\s\S]*>/i', (string) $paragraph))
                        <div class="book-rich-content">{!! $paragraph !!}</div>
                    @else
                        <p>{{ $paragraph }}</p>
                    @endif
                @endforeach
            </div>
        @endif

        @if (!empty($book['table_of_contents']) || !empty($book['table_of_contents_file']) || !empty($book['cover_back_url']))
            <div class="book-synopsis-card">
                @if (!empty($book['table_of_contents']) || !empty($book['table_of_contents_file']))
                    <h3>Daftar Isi</h3>
                    @if (!empty($book['table_of_contents']))
                        @if (preg_match('/<[a-z][\s\S]*>/i', (string) $book['table_of_contents']))
                            <div class="book-rich-content">{!! $book['table_of_contents'] !!}</div>
                        @else
                            <p style="white-space:pre-line;">{{ $book['table_of_contents'] }}</p>
                        @endif
                    @endif
                    @if (!empty($book['table_of_contents_file']))
                        <p><a href="{{ $book['table_of_contents_file'] }}" target="_blank" rel="noopener noreferrer" class="button button-outline">Unduh / Lihat Daftar Isi ↗</a></p>
                    @endif
                @endif
                @if (!empty($book['cover_back_url']))
                    <h3 style="margin-top:18px;">Cover Belakang</h3>
                    <img src="{{ $book['cover_back_url'] }}" alt="Cover Belakang {{ $book['title'] ?? '' }}" style="max-width:280px;width:100%;border-radius:12px;border:1px solid var(--line);" loading="lazy">
                @endif
            </div>
        @endif

        @if (($relatedBooks ?? collect())->isNotEmpty())
            <div class="book-related-wrap">
                <h3>Buku Lainnya</h3>
                <div class="book-grid">
                    @foreach ($relatedBooks as $relBook)
                        @php($relUrl = route('ejournal.books.show', $relBook['slug'] ?? ''))
                        <article class="book-card">
                            <a href="{{ $relUrl }}" class="book-cover-wrap">
                                <img src="{{ $relBook['cover_url'] ?? asset('images/journal-dummy.jpg') }}"
                                    alt="Sampul {{ $relBook['title'] ?? 'Buku' }}"
                                    class="book-cover-img"
                                    loading="lazy"
                                    onerror="this.onerror=null;this.src='{{ asset('images/journal-dummy.jpg') }}';">
                            </a>
                            <div class="book-body">
                                @if (!empty($relBook['category']))
                                    <span class="book-cat-pill">{{ $relBook['category'] }}</span>
                                @endif
                                <h3 class="book-title">
                                    <a href="{{ $relUrl }}">{{ $relBook['title'] ?? '' }}</a>
                                </h3>
                                <div class="book-footer">
                                    <div class="book-price-row">
                                        <span class="book-price-label">Harga</span>
                                        <span class="book-price">{{ $relBook['price_formatted'] ?? ($relBook['price_raw'] ?? 'Hubungi Kami') }}</span>
                                    </div>
                                    <a href="{{ $relUrl }}" class="book-cta">Selengkapnya</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endif
@endsection
