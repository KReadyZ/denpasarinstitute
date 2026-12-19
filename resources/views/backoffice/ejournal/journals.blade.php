@extends('backoffice.layouts.app')

@section('title', 'E-Journal: Jurnal & Reputable')
@section('page-title', 'E-Journal — Jurnal & Reputable')

@section('content')
@include('backoffice.ejournal._alerts')

<div class="stat-grid">
  <div class="stat-mini">
    <div class="num">{{ $counts['all'] }}</div>
    <div class="lbl">Total Jurnal</div>
  </div>
  <div class="stat-mini">
    <div class="num">{{ $counts['regular'] }}</div>
    <div class="lbl">Jurnal Reguler</div>
  </div>
  <div class="stat-mini">
    <div class="num">{{ $counts['reputable'] }}</div>
    <div class="lbl">Reputable Journal</div>
  </div>
  <div class="stat-mini">
    <div class="num">{{ $counts['draft'] }}</div>
    <div class="lbl">Draft / Menunggu Review</div>
  </div>
</div>

<div class="card">
  <div class="card-header" style="flex-wrap:wrap;gap:12px;">
    <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
      <a href="{{ route('backoffice.ejournal.journals.index', ['type' => 'all', 'status' => $status, 'q' => $search]) }}" class="btn btn-sm {{ $type === 'all' ? 'btn-primary' : 'btn-secondary' }}">Semua ({{ $counts['all'] }})</a>
      <a href="{{ route('backoffice.ejournal.journals.index', ['type' => 'regular', 'status' => $status, 'q' => $search]) }}" class="btn btn-sm {{ $type === 'regular' ? 'btn-primary' : 'btn-secondary' }}">Reguler ({{ $counts['regular'] }})</a>
      <a href="{{ route('backoffice.ejournal.journals.index', ['type' => 'reputable', 'status' => $status, 'q' => $search]) }}" class="btn btn-sm {{ $type === 'reputable' ? 'btn-primary' : 'btn-secondary' }}">Reputable ({{ $counts['reputable'] }})</a>
    </div>
    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
      <form method="GET" action="{{ route('backoffice.ejournal.journals.index') }}" style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
        <input type="hidden" name="type" value="{{ $type }}">
        <select name="status" class="form-select form-select-sm" style="width:140px;" onchange="this.form.submit()">
          <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status</option>
          <option value="published" {{ $status === 'published' ? 'selected' : '' }}>Terbit ({{ $counts['published'] }})</option>
          <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft ({{ $counts['draft'] }})</option>
        </select>
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode / judul / ISSN..." class="form-control form-control-sm" style="width:210px;">
        <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-search"></i></button>
      </form>
      <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addJournalModal">
        <i class="fas fa-plus"></i> Tambah Jurnal
      </button>
    </div>
  </div>

  <div data-bulk-bar="journals" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 20px;background:#fef2f2;border-bottom:1px solid #fecaca;">
    <span style="font-size:0.82rem;color:#991b1b;font-weight:600;"><span data-bulk-count>0</span> jurnal dipilih</span>
    <form method="POST" action="{{ route('backoffice.ejournal.journals.bulk-destroy') }}" onsubmit="return confirmDelete(event, this, 'Hapus semua jurnal yang dipilih beserta cover-nya?')">
      @csrf @method('DELETE')
      <div data-bulk-ids></div>
      <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus Terpilih</button>
    </form>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th width="38"><input type="checkbox" class="ej-bulk-all" data-bulk-scope="journals" aria-label="Pilih semua"></th>
          <th width="55">Urut</th>
          <th width="105">Kode</th>
          <th>Judul &amp; Detail</th>
          <th>Kategori</th>
          <th>Tipe</th>
          <th>Status</th>
          <th width="140">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($journals as $j)
        <tr>
          <td><input type="checkbox" class="ej-bulk-check" data-bulk-scope="journals" value="{{ $j->id }}" aria-label="Pilih {{ $j->code }}"></td>
          <td class="text-center">{{ $j->sort_order }}</td>
          <td><strong>{{ $j->code }}</strong><br><small class="text-muted">{{ $j->issn ?: '-' }}</small></td>
          <td>
            <div style="font-weight:600;color:#111;">{{ $j->title }}</div>
            <small class="text-muted">{{ $j->publisher ?: 'Denpasar Institute' }} @if($j->official_email) &bull; {{ $j->official_email }} @endif</small>
            @php($idxEntries = $j->indexingEntries())
            @if(count($idxEntries) > 0)
              <div style="margin-top:4px;display:flex;gap:4px;flex-wrap:wrap;">
                @foreach($idxEntries as $entry)
                  <span style="font-size:0.65rem;padding:1px 6px;border-radius:4px;background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;">{{ $entry['label'] }}</span>
                @endforeach
              </div>
            @endif
          </td>
          <td>{{ $j->category?->name ?: '-' }}</td>
          <td>
            @if($j->is_reputable)
              <span class="badge badge-premium">Reputable</span>
            @else
              <span class="badge badge-regular">Reguler</span>
            @endif
          </td>
          <td>
            <form method="POST" action="{{ route('backoffice.ejournal.journals.toggle', $j->id) }}">
              @csrf @method('PATCH')
              <button type="submit" class="badge {{ $j->is_published ? 'badge-active' : 'badge-inactive' }}" style="border:none;cursor:pointer;">
                {{ $j->is_published ? 'Terbit' : 'Draft' }}
              </button>
            </form>
          </td>
          <td>
            <div class="action-group">
              <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editJournalModal{{ $j->id }}" title="Edit">
                <i class="fas fa-edit"></i>
              </button>
              @if($j->journal_url)
                <a href="{{ $j->journal_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-info btn-sm" title="Buka Jurnal"><i class="fas fa-external-link-alt"></i></a>
              @endif
              <form method="POST" action="{{ route('backoffice.ejournal.journals.destroy', $j->id) }}" onsubmit="return confirmDelete(event, this, 'Hapus jurnal {{ addslashes($j->code) }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data jurnal.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- Modals Edit Jurnal --}}
@foreach($journals as $j)
<div class="modal fade" id="editJournalModal{{ $j->id }}" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" action="{{ route('backoffice.ejournal.journals.update', $j->id) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title">Edit Jurnal: {{ $j->code }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="form-row">
            <div class="form-group">
              <label>Singkatan / Kode *</label>
              <input type="text" name="code" value="{{ $j->code }}" required>
            </div>
            <div class="form-group">
              <label>Kategori</label>
              <select name="category_id">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $cat)
                  <option value="{{ $cat->id }}" {{ $j->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="form-group">
            <label>Judul Jurnal *</label>
            <input type="text" name="title" value="{{ $j->title }}" required>
          </div>
          <div class="form-group">
            <label>Deskripsi *</label>
            <textarea name="description" rows="3" maxlength="10000" required>{{ $j->description }}</textarea>
          </div>
          <div class="form-row-3">
            <div class="form-group">
              <label>E-ISSN</label>
              <input type="text" name="issn" value="{{ $j->issn }}">
            </div>
            <div class="form-group">
              <label>Urutan</label>
              <input type="number" name="sort_order" value="{{ $j->sort_order }}" min="0">
            </div>
            <div class="form-group" style="display:flex;flex-direction:column;justify-content:center;gap:6px;padding-top:18px;">
              <label style="display:flex;align-items:center;gap:6px;margin:0;"><input type="checkbox" name="is_reputable" value="1" data-reputable-toggle="edit-rep-{{ $j->id }}" {{ $j->is_reputable ? 'checked' : '' }}> Reputable Journal</label>
              <label style="display:flex;align-items:center;gap:6px;margin:0;"><input type="checkbox" name="is_published" value="1" {{ $j->is_published ? 'checked' : '' }}> Tampilkan di portal</label>
            </div>
          </div>

          <div id="edit-rep-{{ $j->id }}" style="border:1px solid {{ $j->is_reputable ? '#f59e0b' : '#e2e8f0' }};background:{{ $j->is_reputable ? '#fffbeb' : '#f8fafc' }};border-radius:8px;padding:12px;margin-bottom:16px;">
            <div style="font-size:0.78rem;font-weight:700;color:#334155;margin-bottom:8px;">
              Informasi Reputable Journal <span style="font-weight:500;color:#64748b;">(Opsional untuk jurnal reguler)</span>
            </div>
            <div class="form-row">
              <div class="form-group" style="margin-bottom:0;">
                <label>Penerbit</label>
                <input type="text" name="publisher" value="{{ $j->publisher }}">
              </div>
              <div class="form-group" style="margin-bottom:0;">
                <label>Email Resmi</label>
                <input type="email" name="official_email" value="{{ $j->official_email }}">
              </div>
            </div>
          </div>

          @include('backoffice.ejournal._indexing-repeater', [
            'items' => \App\Models\Ejournal\EjournalJournal::indexingLinksToRepeaterItems($j->indexing_links),
            'idPrefix' => 'journal-edit-' . $j->id,
          ])

          <div class="form-row-3">
            <div class="form-group">
              <label>Link Jurnal</label>
              <input type="url" name="journal_url" value="{{ $j->journal_url }}" placeholder="https://...">
            </div>
            <div class="form-group">
              <label>Link Current / OJS</label>
              <input type="url" name="ojs_url" value="{{ $j->ojs_url }}" placeholder="https://...">
            </div>
            <div class="form-group">
              <label>Link Kirim Naskah</label>
              <input type="url" name="submission_url" value="{{ $j->submission_url }}" placeholder="https://...">
            </div>
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label>Cover Jurnal (JPG/PNG/WEBP, maks. 4 MB)</label>
            @if($j->cover && \Illuminate\Support\Facades\Storage::disk('public')->exists($j->cover))
              <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;padding:8px;border:1px solid #e2e8f0;border-radius:6px;background:#f8fafc;">
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($j->cover) }}" alt="Cover {{ $j->code }}" style="width:64px;height:80px;object-fit:cover;border-radius:4px;border:1px solid #cbd5e1;">
                <label style="display:flex;align-items:center;gap:6px;margin:0;font-weight:500;color:#dc2626;"><input type="checkbox" name="remove_cover" value="1"> Hapus cover saat ini</label>
              </div>
            @endif
            <input type="file" name="cover" accept="image/jpeg,image/png,image/webp">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endforeach

{{-- Modal Tambah Jurnal --}}
<div class="modal fade" id="addJournalModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" action="{{ route('backoffice.ejournal.journals.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Tambah Jurnal Baru</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="form-row">
            <div class="form-group">
              <label>Singkatan / Kode *</label>
              <input type="text" name="code" placeholder="Misal: IJOLIDA" required>
            </div>
            <div class="form-group">
              <label>Kategori</label>
              <select name="category_id">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $cat)
                  <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="form-group">
            <label>Judul Jurnal *</label>
            <input type="text" name="title" required>
          </div>
          <div class="form-group">
            <label>Deskripsi *</label>
            <textarea name="description" rows="3" maxlength="10000" required></textarea>
          </div>
          <div class="form-row-3">
            <div class="form-group"><label>E-ISSN</label><input type="text" name="issn"></div>
            <div class="form-group"><label>Urutan</label><input type="number" name="sort_order" value="0" min="0"></div>
            <div class="form-group" style="display:flex;flex-direction:column;justify-content:center;gap:6px;padding-top:18px;">
              <label style="display:flex;align-items:center;gap:6px;margin:0;"><input type="checkbox" name="is_reputable" value="1" data-reputable-toggle="add-rep-box"> Reputable Journal</label>
              <label style="display:flex;align-items:center;gap:6px;margin:0;"><input type="checkbox" name="is_published" value="1" checked> Tampilkan di portal</label>
            </div>
          </div>

          <div id="add-rep-box" style="border:1px solid #e2e8f0;background:#f8fafc;border-radius:8px;padding:12px;margin-bottom:16px;">
            <div style="font-size:0.78rem;font-weight:700;color:#334155;margin-bottom:8px;">
              Informasi Reputable Journal <span style="font-weight:500;color:#64748b;">(Opsional untuk jurnal reguler)</span>
            </div>
            <div class="form-row">
              <div class="form-group" style="margin-bottom:0;"><label>Penerbit</label><input type="text" name="publisher" value="Denpasar Institute"></div>
              <div class="form-group" style="margin-bottom:0;"><label>Email Resmi</label><input type="email" name="official_email"></div>
            </div>
          </div>

          @include('backoffice.ejournal._indexing-repeater', [
            'items' => [],
            'idPrefix' => 'journal-add',
          ])

          <div class="form-row-3">
            <div class="form-group"><label>Link Jurnal</label><input type="url" name="journal_url" placeholder="https://..."></div>
            <div class="form-group"><label>Link Current / OJS</label><input type="url" name="ojs_url" placeholder="https://..."></div>
            <div class="form-group"><label>Link Kirim Naskah</label><input type="url" name="submission_url" placeholder="https://..."></div>
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label>Cover Jurnal (JPG/PNG/WEBP, maks. 4 MB)</label>
            <input type="file" name="cover" accept="image/jpeg,image/png,image/webp">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
@include('backoffice.ejournal._scripts')
<script>
document.addEventListener('change', function(e) {
  if (e.target.matches('[data-reputable-toggle]')) {
    var box = document.getElementById(e.target.getAttribute('data-reputable-toggle'));
    if (!box) return;
    box.style.borderColor = e.target.checked ? '#f59e0b' : '#e2e8f0';
    box.style.background = e.target.checked ? '#fffbeb' : '#f8fafc';
  }
});
</script>
@endpush
