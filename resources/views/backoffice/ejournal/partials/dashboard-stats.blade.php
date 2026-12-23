{{-- =========================================================================
     [MODULE: EJOURNAL] — Dashboard Stats & Recent Applications Widget
     File terpisah khusus ringkasan E-Journal di Dashboard Backoffice
     (di-include dari resources/views/backoffice/dashboard.blade.php).
========================================================================= --}}
@if($showEjournalStats ?? false)
<div class="card" style="margin-top:20px;">
  <div class="card-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
    <h3><i class="fas fa-book-open"></i> Ringkasan Portal E-Journal</h3>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
      <a href="{{ route('backoffice.ejournal.journals.index') }}" class="btn btn-sm btn-primary"><i class="fas fa-book-open"></i> Kelola Jurnal</a>
      <a href="{{ route('backoffice.ejournal.proceedings.index') }}" class="btn btn-sm btn-secondary"><i class="fas fa-book"></i> Prosiding</a>
      <a href="{{ route('backoffice.ejournal.settings.index') }}" class="btn btn-sm btn-secondary"><i class="fas fa-cog"></i> Pengaturan</a>
      <a href="{{ route('ejournal.home') }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-info"><i class="fas fa-external-link-alt"></i> Lihat Portal</a>
    </div>
  </div>
  <div class="card-body">
    @if(!($ejournalStats['available'] ?? false))
      <div class="alert alert-error" style="margin:0;">Database E-Journal belum terhubung atau belum dapat diakses.</div>
    @else
      <div class="stat-grid" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));margin-bottom:0;">
        <a href="{{ route('backoffice.ejournal.journals.index') }}" class="stat-mini" style="text-decoration:none;border-left-color:#155493;">
          <div class="num" style="color:#155493;">{{ ($ejournalStats['published_journals'] ?? 0) + ($ejournalStats['published_proceedings'] ?? 0) }}</div>
          <div class="lbl" style="font-weight:600;color:#333;">Jurnal &amp; Prosiding Terbit</div>
          <small style="color:#64748b;font-size:0.72rem;">{{ $ejournalStats['reputable_journals'] ?? 0 }} bereputasi &middot; {{ $ejournalStats['published_proceedings'] ?? 0 }} prosiding</small>
        </a>
        <a href="{{ route('backoffice.ejournal.applications.index') }}" class="stat-mini" style="text-decoration:none;border-left-color:#d60917;">
          <div class="num" style="color:#d60917;">{{ $ejournalStats['total_applications'] ?? 0 }}</div>
          <div class="lbl" style="font-weight:600;color:#333;">Pendaftar Pengelola</div>
          <small style="color:#64748b;font-size:0.72rem;">Masuk dari Form Pengelola</small>
        </a>
        <a href="{{ route('backoffice.ejournal.team.index') }}" class="stat-mini" style="text-decoration:none;border-left-color:#2878c7;">
          <div class="num" style="color:#2878c7;">{{ $ejournalStats['total_members'] ?? 0 }}</div>
          <div class="lbl" style="font-weight:600;color:#333;">Editor &amp; Reviewer</div>
          <small style="color:#64748b;font-size:0.72rem;">{{ $ejournalStats['total_categories'] ?? 0 }} kategori bidang ilmu</small>
        </a>
        <a href="{{ route('backoffice.ejournal.journals.index', ['status' => 'draft']) }}" class="stat-mini" style="text-decoration:none;border-left-color:#f59e0b;">
          <div class="num" style="color:#b45309;">{{ $ejournalStats['draft_journals'] ?? 0 }}</div>
          <div class="lbl" style="font-weight:600;color:#333;">Draft Jurnal / Review</div>
          <small style="color:#64748b;font-size:0.72rem;">Menunggu peninjauan &amp; publikasi</small>
        </a>
      </div>
    @endif
  </div>
</div>

@if(($role ?? '') === 'jurnal')
<div class="card" style="margin-top:20px;">
  <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
    <h3><i class="fas fa-user-plus"></i> Pendaftar Pengelola Terbaru</h3>
    <a href="{{ route('backoffice.ejournal.applications.index') }}" class="btn btn-sm btn-secondary" style="font-size:0.75rem;">Lihat Semua</a>
  </div>
  <div class="card-body">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Nama</th>
            <th>Afiliasi</th>
            <th>Peran</th>
            <th>Bersedia</th>
            <th>Tanggal Daftar</th>
          </tr>
        </thead>
        <tbody>
          @forelse($recentEjournalApplications ?? [] as $ejApp)
          <tr>
            <td><strong>{{ $ejApp->full_name }}</strong></td>
            <td>{{ $ejApp->affiliation ?: '-' }}</td>
            <td>{{ implode(', ', $ejApp->roles ?? []) ?: '-' }}</td>
            <td>
              <span class="badge {{ $ejApp->willing_to_be_listed ? 'badge-active' : 'badge-inactive' }}">
                {{ $ejApp->willing_to_be_listed ? 'Ya' : 'Tidak' }}
              </span>
            </td>
            <td>{{ $ejApp->created_at?->format('d M Y H:i') }}</td>
          </tr>
          @empty
          <tr><td colspan="5" class="text-center text-muted py-3">Belum ada pendaftar pengelola jurnal.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endif
@endif
