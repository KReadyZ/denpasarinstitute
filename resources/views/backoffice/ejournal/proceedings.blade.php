@extends('backoffice.layouts.app')

@section('title', 'E-Journal: Prosiding')
@section('page-title', 'E-Journal — Prosiding')

@section('content')
<div class="card">
  <div class="card-header">
    <h3>Daftar Prosiding ({{ $proceedings->count() }})</h3>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProceedingModal">
      <i class="fas fa-plus"></i> Tambah Prosiding
    </button>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th width="60">Urut</th>
          <th width="100">Kode</th>
          <th>Judul &amp; Konferensi</th>
          <th>Kategori</th>
          <th>Status</th>
          <th width="150">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($proceedings as $p)
        <tr>
          <td>{{ $p->sort_order }}</td>
          <td><strong>{{ $p->code }}</strong><br><small class="text-muted">{{ $p->isbn_issn ?: '-' }}</small></td>
          <td>
            <div style="font-weight:600;">{{ $p->title }}</div>
            <small class="text-muted">{{ $p->organizer ?: '-' }} @if($p->event_date) &bull; {{ $p->event_date }} @endif @if($p->location) &bull; {{ $p->location }} @endif</small>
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
              <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editProcModal{{ $p->id }}"><i class="fas fa-edit"></i></button>
              <form method="POST" action="{{ route('backoffice.ejournal.proceedings.destroy', $p->id) }}" onsubmit="return confirmDelete(event, this, 'Hapus prosiding {{ addslashes($p->code) }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>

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
                  <div class="form-group"><label>Deskripsi *</label><textarea name="description" rows="3" required>{{ $p->description }}</textarea></div>
                  <div class="form-row-3">
                    <div class="form-group"><label>e-ISBN / ISSN</label><input type="text" name="isbn_issn" value="{{ $p->isbn_issn }}"></div>
                    <div class="form-group"><label>Penyelenggara</label><input type="text" name="organizer" value="{{ $p->organizer }}"></div>
                    <div class="form-group"><label>Penerbit</label><input type="text" name="publisher" value="{{ $p->publisher }}"></div>
                  </div>
                  <div class="form-row-3">
                    <div class="form-group"><label>Tanggal Acara</label><input type="text" name="event_date" value="{{ $p->event_date }}"></div>
                    <div class="form-group"><label>Lokasi</label><input type="text" name="location" value="{{ $p->location }}"></div>
                    <div class="form-group"><label>Urutan</label><input type="number" name="sort_order" value="{{ $p->sort_order }}"></div>
                  </div>
                  <div class="form-row">
                    <div class="form-group"><label>Link Info Konferensi</label><input type="url" name="detail_url" value="{{ $p->detail_url }}"></div>
                    <div class="form-group"><label>Link Prosiding</label><input type="url" name="proceeding_url" value="{{ $p->proceeding_url }}"></div>
                  </div>
                  <div class="form-row">
                    <div class="form-group"><label>Cover Baru (Opsional)</label><input type="file" name="cover" accept="image/*"></div>
                    <div class="form-group" style="display:flex;align-items:center;padding-top:24px;">
                      <label style="display:flex;align-items:center;gap:6px;margin:0;"><input type="checkbox" name="is_published" value="1" {{ $p->is_published ? 'checked' : '' }}> Terbitkan (Aktif)</label>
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
        @empty
        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data prosiding.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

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
          <div class="form-group"><label>Deskripsi *</label><textarea name="description" rows="3" required></textarea></div>
          <div class="form-row-3">
            <div class="form-group"><label>e-ISBN / ISSN</label><input type="text" name="isbn_issn"></div>
            <div class="form-group"><label>Penyelenggara</label><input type="text" name="organizer"></div>
            <div class="form-group"><label>Penerbit</label><input type="text" name="publisher" value="Denpasar Institute"></div>
          </div>
          <div class="form-row-3">
            <div class="form-group"><label>Tanggal Acara</label><input type="text" name="event_date"></div>
            <div class="form-group"><label>Lokasi</label><input type="text" name="location"></div>
            <div class="form-group"><label>Urutan</label><input type="number" name="sort_order" value="0"></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Link Info Konferensi</label><input type="url" name="detail_url"></div>
            <div class="form-group"><label>Link Prosiding</label><input type="url" name="proceeding_url"></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Cover</label><input type="file" name="cover" accept="image/*"></div>
            <div class="form-group" style="display:flex;align-items:center;padding-top:24px;">
              <label style="display:flex;align-items:center;gap:6px;margin:0;"><input type="checkbox" name="is_published" value="1" checked> Terbitkan (Aktif)</label>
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
