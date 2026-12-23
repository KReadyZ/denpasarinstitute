@extends('backoffice.layouts.app')

@section('title', 'E-Journal: Prosiding')
@section('page-title', 'E-Journal — Prosiding')

@section('content')
@include('backoffice.ejournal._alerts')

<div class="card">
  <div class="card-header" style="flex-wrap:wrap;gap:12px;">
    <h3>Daftar Prosiding ({{ $proceedings->count() }})</h3>
    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
      <form method="GET" action="{{ route('backoffice.ejournal.proceedings.index') }}" style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
        <select name="status" class="form-select form-select-sm" style="width:140px;" onchange="this.form.submit()">
          <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua ({{ $counts['all'] }})</option>
          <option value="published" {{ $status === 'published' ? 'selected' : '' }}>Terbit ({{ $counts['published'] }})</option>
          <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft ({{ $counts['draft'] }})</option>
        </select>
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode / judul / ISBN..." class="form-control form-control-sm" style="width:210px;">
        <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-search"></i></button>
      </form>
      <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addProceedingModal">
        <i class="fas fa-plus"></i> Tambah Prosiding
      </button>
    </div>
  </div>

  <div data-bulk-bar="proceedings" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 20px;background:#fef2f2;border-bottom:1px solid #fecaca;">
    <span style="font-size:0.82rem;color:#991b1b;font-weight:600;"><span data-bulk-count>0</span> prosiding dipilih</span>
    <form method="POST" action="{{ route('backoffice.ejournal.proceedings.bulk-destroy') }}" onsubmit="return confirmDelete(event, this, 'Hapus semua prosiding yang dipilih beserta cover-nya?')">
      @csrf @method('DELETE')
      <div data-bulk-ids></div>
      <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus Terpilih</button>
    </form>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th width="38"><input type="checkbox" class="ej-bulk-all" data-bulk-scope="proceedings" aria-label="Pilih semua"></th>
          <th width="60">Urut</th>
          <th width="105">Kode</th>
          <th>Judul &amp; Konferensi</th>
          <th>Kategori</th>
          <th>Status</th>
          <th width="140">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($proceedings as $p)
        <tr>
          <td><input type="checkbox" class="ej-bulk-check" data-bulk-scope="proceedings" value="{{ $p->id }}" aria-label="Pilih {{ $p->code }}"></td>
          <td>{{ $p->sort_order }}</td>
          <td><strong>{{ $p->code }}</strong><br><small class="text-muted">{{ $p->isbn_issn ?: '-' }}</small></td>
          <td>
            <div style="font-weight:600;">{{ $p->title }}</div>
            <small class="text-muted">{{ $p->organizer ?: '-' }} @if($p->event_date) &bull; {{ $p->event_date }} @endif @if($p->location) &bull; {{ $p->location }} @endif</small>
            @php($idxEntries = $p->indexingEntries())
            @if(count($idxEntries) > 0)
              <div style="margin-top:4px;display:flex;gap:4px;flex-wrap:wrap;">
                @foreach($idxEntries as $entry)
                  <span style="font-size:0.65rem;padding:1px 6px;border-radius:4px;background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;">{{ $entry['label'] }}</span>
                @endforeach
              </div>
            @endif
          </td>
          <td>{{ $p->category?->name ?: '-' }}</td>
          <td>
            <form method="POST" action="{{ route('backoffice.ejournal.proceedings.toggle', $p->id) }}">
              @csrf @method('PATCH')
              <button type="submit" class="badge {{ $p->is_published ? 'badge-active' : 'badge-inactive' }}" style="border:none;cursor:pointer;">
                {{ $p->is_published ? 'Terbit' : 'Draft' }}
              </button>
            </form>
          </td>
          <td>
            <div class="action-group">
              <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editProcModal{{ $p->id }}" title="Edit"><i class="fas fa-edit"></i></button>
              @if($p->proceeding_url)
                <a href="{{ $p->proceeding_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-info btn-sm" title="Buka Prosiding"><i class="fas fa-external-link-alt"></i></a>
              @endif
              <form method="POST" action="{{ route('backoffice.ejournal.proceedings.destroy', $p->id) }}" onsubmit="return confirmDelete(event, this, 'Hapus prosiding {{ addslashes($p->code) }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data prosiding.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- Modals Edit Prosiding --}}
@foreach($proceedings as $p)
<div class="modal fade" id="editProcModal{{ $p->id }}" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" action="{{ route('backoffice.ejournal.proceedings.update', $p->id) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title">Edit Prosiding: {{ $p->code }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="form-row">
            <div class="form-group"><label>Kode *</label><input type="text" name="code" value="{{ $p->code }}" required></div>
            <div class="form-group">
              <label>Kategori</label>
              <select name="category_id">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $cat)
                  <option value="{{ $cat->id }}" {{ $p->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="form-group"><label>Judul Prosiding *</label><input type="text" name="title" value="{{ $p->title }}" required></div>
          <div class="form-group"><label>Deskripsi *</label><textarea name="description" rows="3" maxlength="10000" required>{{ $p->description }}</textarea></div>
          <div class="form-row-3">
            <div class="form-group"><label>ISBN / E-ISSN</label><input type="text" name="isbn_issn" value="{{ $p->isbn_issn }}"></div>
            <div class="form-group"><label>Penyelenggara</label><input type="text" name="organizer" value="{{ $p->organizer }}"></div>
            <div class="form-group"><label>Penerbit</label><input type="text" name="publisher" value="{{ $p->publisher }}"></div>
          </div>
          <div class="form-row-3">
            <div class="form-group"><label>Tanggal / Tahun</label><input type="text" name="event_date" value="{{ $p->event_date }}" placeholder="Contoh: 15–16 Oktober 2026"></div>
            <div class="form-group"><label>Lokasi Acara</label><input type="text" name="location" value="{{ $p->location }}" placeholder="Contoh: Denpasar, Bali / Online"></div>
            <div class="form-group"><label>Urutan</label><input type="number" name="sort_order" value="{{ $p->sort_order }}" min="0"></div>
          </div>

          @include('backoffice.ejournal._indexing-repeater', [
            'items' => \App\Models\Ejournal\EjournalProceeding::indexingLinksToRepeaterItems($p->indexing_links),
            'idPrefix' => 'proc-edit-' . $p->id,
          ])

          <div class="form-row">
            <div class="form-group"><label>Link Info (Button Selengkapnya)</label><input type="url" name="detail_url" value="{{ $p->detail_url }}" placeholder="https://..."></div>
            <div class="form-group"><label>Link Prosiding Jurnal</label><input type="url" name="proceeding_url" value="{{ $p->proceeding_url }}" placeholder="https://..."></div>
          </div>
          <div class="form-row">
            <div class="form-group" style="margin-bottom:0;">
              <label>Cover Prosiding (JPG/PNG/WEBP, maks. 4 MB)</label>
              @if($p->cover && \Illuminate\Support\Facades\Storage::disk('public')->exists($p->cover))
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;padding:8px;border:1px solid #e2e8f0;border-radius:6px;background:#f8fafc;">
                  <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($p->cover) }}" alt="Cover {{ $p->code }}" style="width:56px;height:70px;object-fit:cover;border-radius:4px;border:1px solid #cbd5e1;">
                  <label style="display:flex;align-items:center;gap:6px;margin:0;font-weight:500;color:#dc2626;"><input type="checkbox" name="remove_cover" value="1"> Hapus cover saat ini</label>
                </div>
              @endif
              <input type="file" name="cover" accept="image/jpeg,image/png,image/webp">
            </div>
            <div class="form-group" style="display:flex;align-items:center;padding-top:24px;margin-bottom:0;">
              <label style="display:flex;align-items:center;gap:6px;margin:0;"><input type="checkbox" name="is_published" value="1" {{ $p->is_published ? 'checked' : '' }}> Tampilkan di portal</label>
            </div>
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
@endforeach

{{-- Modal Tambah Prosiding --}}
<div class="modal fade" id="addProceedingModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" action="{{ route('backoffice.ejournal.proceedings.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Tambah Prosiding Baru</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="form-row">
            <div class="form-group"><label>Kode *</label><input type="text" name="code" required></div>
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
          <div class="form-group"><label>Judul Prosiding *</label><input type="text" name="title" required></div>
          <div class="form-group"><label>Deskripsi *</label><textarea name="description" rows="3" maxlength="10000" required></textarea></div>
          <div class="form-row-3">
            <div class="form-group"><label>ISBN / E-ISSN</label><input type="text" name="isbn_issn"></div>
            <div class="form-group"><label>Penyelenggara</label><input type="text" name="organizer"></div>
            <div class="form-group"><label>Penerbit</label><input type="text" name="publisher" value="Denpasar Institute"></div>
          </div>
          <div class="form-row-3">
            <div class="form-group"><label>Tanggal / Tahun</label><input type="text" name="event_date" placeholder="Contoh: 15–16 Oktober 2026"></div>
            <div class="form-group"><label>Lokasi Acara</label><input type="text" name="location" placeholder="Contoh: Denpasar, Bali / Online"></div>
            <div class="form-group"><label>Urutan</label><input type="number" name="sort_order" value="0" min="0"></div>
          </div>

          @include('backoffice.ejournal._indexing-repeater', [
            'items' => [],
            'idPrefix' => 'proc-add',
          ])

          <div class="form-row">
            <div class="form-group"><label>Link Info (Button Selengkapnya)</label><input type="url" name="detail_url" placeholder="https://..."></div>
            <div class="form-group"><label>Link Prosiding Jurnal</label><input type="url" name="proceeding_url" placeholder="https://..."></div>
          </div>
          <div class="form-row">
            <div class="form-group" style="margin-bottom:0;"><label>Cover Prosiding (JPG/PNG/WEBP, maks. 4 MB)</label><input type="file" name="cover" accept="image/jpeg,image/png,image/webp"></div>
            <div class="form-group" style="display:flex;align-items:center;padding-top:24px;margin-bottom:0;">
              <label style="display:flex;align-items:center;gap:6px;margin:0;"><input type="checkbox" name="is_published" value="1" checked> Tampilkan di portal</label>
            </div>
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
@endpush
