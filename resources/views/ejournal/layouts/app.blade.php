<!DOCTYPE html>
<html lang="id" class="theme-light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $settings->hero_subtitle }}">
    <title>@yield('title', $settings->hero_title)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('ejournal-assets/app.css') }}?v={{ filemtime(public_path('ejournal-assets/app.css')) }}">
    <link rel="stylesheet" href="{{ asset('ejournal-assets/theme.css') }}">
    @stack('head-styles')
    <script type="module" src="{{ asset('ejournal-assets/app.js') }}?v={{ filemtime(public_path('ejournal-assets/app.js')) }}"></script>
</head>

@php($isSubPage = ($reputablePage ?? false) || ($proceedingPage ?? false) || ($bookPage ?? false) || ($bookDetailPage ?? false))
<body @if (! $isSubPage) id="beranda" @endif>
    <svg class="icon-library" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <defs>
            <symbol id="i-search" viewBox="0 0 24 24">
                <circle cx="10.5" cy="10.5" r="6.5" />
                <path d="m16 16 5 5" />
            </symbol>
            <symbol id="i-book" viewBox="0 0 24 24">
                <path d="M12 5v15M3 4c4-1 6 0 9 2 3-2 5-3 9-2v15c-4-1-6 0-9 2-3-2-5-3-9-2Z" />
            </symbol>
            <symbol id="i-user" viewBox="0 0 24 24">
                <circle cx="12" cy="8" r="4" />
                <path d="M4 21v-3a8 8 0 0 1 16 0v3" />
            </symbol>
            <symbol id="i-pin" viewBox="0 0 24 24">
                <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z" />
                <circle cx="12" cy="10" r="2.5" />
            </symbol>
            <symbol id="i-mail" viewBox="0 0 24 24">
                <rect x="3" y="5" width="18" height="14" rx="2" />
                <path d="m3 6 9 7 9-7" />
            </symbol>
            <symbol id="i-filter" viewBox="0 0 24 24">
                <path d="M3 6h18M3 12h18M3 18h18" />
                <circle cx="8" cy="6" r="2" />
                <circle cx="16" cy="12" r="2" />
                <circle cx="9" cy="18" r="2" />
            </symbol>
            <symbol id="i-send" viewBox="0 0 24 24">
                <path d="m22 2-7 20-4-9-9-4ZM11 13 22 2" />
            </symbol>
        </defs>
    </svg>
    <div class="topbar">
        <div class="site-container flex items-center justify-between gap-4">
            <div class="flex items-center gap-4"><span><svg class="icon">
                        <use href="#i-pin" />
                    </svg> {{ $settings->location }}</span><span class="top-email"><svg class="icon">
                        <use href="#i-mail" />
                    </svg> {{ $settings->email }}</span></div>
            <div class="flex items-center gap-5"><a href="{{ $settings->member_url ?: route('backoffice.login') }}"><svg class="icon">
                        <use href="#i-user" />
                    </svg> Portal Anggota</a><span><a href="{{ route('home') }}" style="font-weight:600;">&larr; Website DI</a></span>
                <div class="social-links">@foreach ($links->get('social', collect()) as $link)<a href="{{ $link->url }}"
                target="_blank" rel="noopener noreferrer">{{ $link->label }}</a> @endforeach</div>
            </div>
        </div>
    </div>
    <header class="main-header">
        <div class="site-container header-content">
            <x-ejournal.portal-brand :settings="$settings" />
            <button class="mobile-toggle" aria-label="Buka navigasi" aria-expanded="false">☰</button>
            <nav class="main-nav" aria-label="Navigasi utama">
                @foreach ($links->get('header', collect()) as $link)
                    @if ($link->isManagementLink())
                        <a href="{{ $isSubPage ? route('ejournal.home').'?role=Editor#pengelola' : '#pengelola' }}" data-nav-role="Editor">Editor</a><a href="{{ $isSubPage ? route('ejournal.home').'?role=Reviewer#pengelola' : '#pengelola' }}" data-nav-role="Reviewer">Reviewer</a>
                    @else
                        @php($resolvedNavUrl = $link->resolveNavigationUrl($isSubPage))
                        @php($isExternalNav = str_starts_with($resolvedNavUrl, 'http') && ! str_starts_with($resolvedNavUrl, url('/')))
                        <a href="{{ $resolvedNavUrl }}" @class(['active' => (($reputablePage ?? false) && $link->isReputableLink()) || (($proceedingPage ?? false) && $link->isProceedingLink()) || ((($bookPage ?? false) || ($bookDetailPage ?? false)) && $link->isBookLink())])@if ($isExternalNav) target="_blank" rel="noopener noreferrer"@endif>{{ $link->label }}</a>
                    @endif
                @endforeach
            </nav>
            <div class="header-actions">
                <div class="language-menu"><button class="language-trigger" type="button" aria-expanded="false"
                        aria-haspopup="listbox" aria-label="Pilih bahasa"><span class="language-flag"
                            aria-hidden="true"></span><span class="language-current">Indonesia</span><svg
                            class="language-chevron" viewBox="0 0 20 20" aria-hidden="true">
                            <path d="m5 7.5 5 5 5-5" />
                        </svg></button>
                    <div class="language-options" role="listbox" aria-label="Pilih bahasa"><button
                            class="language-option selected" type="button" role="option" aria-selected="true"
                            data-language="id"><span class="flag-id"
                                aria-hidden="true"></span><span>Indonesia</span><span
                                class="language-check">✓</span></button><button class="language-option" type="button"
                            role="option" aria-selected="false" data-language="en"><span class="flag-gb"
                                aria-hidden="true"></span><span>English</span><span
                                class="language-check">✓</span></button></div>
                </div><button class="theme-toggle" type="button" aria-label="Aktifkan mode gelap"
                    title="Ganti tema"><span class="theme-icon">☾</span></button><a
                    class="button button-blue search-jump"
                    href="{{ ($reputablePage ?? false) ? '#reputable-search' : (($proceedingPage ?? false) ? '#proceeding-search' : (($bookPage ?? false) ? '#book-search' : (($bookDetailPage ?? false) ? route('ejournal.books.index') . '#book-search' : '#jurnal'))) }}">{{ ($proceedingPage ?? false) ? 'Cari Prosiding' : ((($bookPage ?? false) || ($bookDetailPage ?? false)) ? 'Cari Buku' : 'Cari Jurnal') }} <svg
                        class="icon">
                        <use href="#i-search" />
                    </svg></a>
            </div>
        </div>
    </header>
    <main>
        @yield('content')
        <x-ejournal.partnership-section :partners="$partners ?? null" />
    </main>
    <footer id="kontak">
        <div class="site-container footer-grid">
            <div><x-ejournal.portal-brand :settings="$settings" />
                <p>{{ $settings->footer_description }}</p><a href="#kontak"><svg class="icon red-icon">
                        <use href="#i-pin" />
                    </svg> {{ $settings->location }}</a><a href="mailto:{{ $settings->email }}"><svg
                        class="icon red-icon">
                        <use href="#i-mail" />
                    </svg> {{ $settings->email }}</a>
            </div>
            <div>
                <h3>Tautan Penting</h3>
                <div class="footer-links">@foreach ($links->get('footer_important', collect()) as $link)<a
                href="{{ $link->resolveNavigationUrl($isSubPage) }}">{{ $link->label }}</a>@endforeach
                </div>
            </div>
            <div>
                <h3>Navigasi Portal</h3>@foreach ($links->get('footer_navigation', collect()) as $link)<a
                href="{{ $link->resolveNavigationUrl($isSubPage) }}">{{ $link->label }}</a>@endforeach
            </div>
            <div>
                <p>{{ $settings->footer_note }}</p>
            </div>
        </div>
        <div class="copyright">© {{ date('Y') }} {{ $settings->site_name }}. Semua Hak Cipta Dilindungi.</div>
    </footer>
    <dialog id="detail-dialog"><button class="dialog-close" aria-label="Tutup detail">×</button>
        <h2 id="detail-title"></h2>
        <p id="detail-category"></p>
        <p id="detail-description"></p>
    </dialog>
    @stack('dialogs')
    <div id="toast" role="status" hidden></div>
    @stack('scripts')
</body>

</html>
