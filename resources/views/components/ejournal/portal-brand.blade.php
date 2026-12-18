@props(['settings'])
<a href="{{ request()->routeIs('ejournal.home') ? '#beranda' : route('ejournal.home') }}" class="brand">
    <span class="brand-crest"><img src="{{ ($settings->logo && \Illuminate\Support\Facades\Storage::disk('public')->exists($settings->logo)) ? \Illuminate\Support\Facades\Storage::disk('public')->url($settings->logo) : asset('images/denpasar-institute-logo.png') }}" alt="Logo {{ $settings->site_name }}" width="45" height="48"></span>
    <span><strong>{{ $settings->site_name }}</strong><small>{{ $settings->tagline }}</small></span>
</a>
