{{-- =========================================================================
     [MODULE: EJOURNAL] — Sidebar Menu Backoffice
     File terpisah khusus menu sidebar E-Journal (digunakan oleh role
     superadmin dan jurnal via @include di backoffice/layouts/app.blade.php).
========================================================================= --}}
<div class="nav-section">E-Journal</div>
@php
  $ejDraftCount = 0;
  $ejAppCount = 0;
  try {
    if (\Illuminate\Support\Facades\Schema::connection('ejournal')->hasTable('journals')) {
      $ejDraftCount = \App\Models\Ejournal\EjournalJournal::where('is_published', false)->count();
    }
    if (\Illuminate\Support\Facades\Schema::connection('ejournal')->hasTable('journal_manager_applications')) {
      $ejAppCount = \App\Models\Ejournal\EjournalManagerApplication::count();
    }
  } catch (\Throwable $e) {}
@endphp
<a href="{{ route('backoffice.ejournal.journals.index') }}" class="{{ request()->routeIs('backoffice.ejournal.journals.*') ? 'active' : '' }}" style="display:flex;align-items:center;justify-content:space-between;">
  <span><i class="fas fa-book-open"></i> Jurnal &amp; Reputable</span>
  @if($ejDraftCount > 0)
    <span class="badge" style="background:#f59e0b;color:#111;font-size:0.68rem;padding:2px 7px;border-radius:10px;">{{ $ejDraftCount }} Draft</span>
  @endif
</a>
<a href="{{ route('backoffice.ejournal.categories.index') }}" class="{{ request()->routeIs('backoffice.ejournal.categories.*') ? 'active' : '' }}">
  <i class="fas fa-folder-open"></i> Kategori Jurnal
</a>
<a href="{{ route('backoffice.ejournal.proceedings.index') }}" class="{{ request()->routeIs('backoffice.ejournal.proceedings.*') ? 'active' : '' }}">
  <i class="fas fa-book"></i> Prosiding
</a>
<a href="{{ route('backoffice.ejournal.books.index') }}" class="{{ request()->routeIs('backoffice.ejournal.books.*') ? 'active' : '' }}">
  <i class="fas fa-book-bookmark"></i> Buku (Book)
</a>
<a href="{{ route('backoffice.ejournal.team.index') }}" class="{{ request()->routeIs('backoffice.ejournal.team.*') ? 'active' : '' }}">
  <i class="fas fa-users-rectangle"></i> Tim Pengelola
</a>
<a href="{{ route('backoffice.ejournal.applications.index') }}" class="{{ request()->routeIs('backoffice.ejournal.applications.*') ? 'active' : '' }}" style="display:flex;align-items:center;justify-content:space-between;">
  <span><i class="fas fa-user-plus"></i> Pendaftar Pengelola</span>
  @if($ejAppCount > 0)
    <span class="badge" style="background:#0ea5e9;color:#fff;font-size:0.68rem;padding:2px 7px;border-radius:10px;">{{ $ejAppCount }}</span>
  @endif
</a>
<a href="{{ route('backoffice.ejournal.settings.index') }}" class="{{ request()->routeIs('backoffice.ejournal.settings.*') ? 'active' : '' }}">
  <i class="fas fa-cog"></i> Pengaturan E-Journal
</a>
<a href="{{ route('ejournal.home') }}" target="_blank">
  <i class="fas fa-external-link-alt text-warning"></i> Lihat Portal E-Journal
</a>
