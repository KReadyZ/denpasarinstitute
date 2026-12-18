@extends('backoffice.layouts.app')

@section('title', 'E-Journal: Tim Pengelola')
@section('page-title', 'E-Journal — Tim Pengelola (Editor & Reviewer)')

@section('content')
<div class="card">
  <div class="card-header">
    <h3>Daftar Editor &amp; Reviewer ({{ $members->count() }})</h3>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTeamModal">
      <i class="fas fa-plus"></i> Tambah Pengelola
    </button>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th width="55">Urut</th>
          <th>Nama &amp; Institusi</th>
          <th>Peran</th>
          <th>Jurnal</th>
          <th>Status</th>
          <th width="140">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($members as $m)
        <tr>
          <td>{{ $m->sort_order }}</td>
          <td>
            <div style="font-weight:600;">{{ $m->name }} <span class="badge bg-light text-dark border">{{ $m->initials }}</span></div>
            <small class="text-muted">{{ $m->institution }}</small>
          </td>
          <td><span class="badge {{ $m->role === 'Editor' ? 'badge-premium' : 'badge-regular' }}">{{ $m->role }}</span></td>
          <td>{{ $m->journals ?: '-' }}</td>
          <td>
            <form method="POST" action="{{ route('backoffice.ejournal.team.toggle', $m->id) }}">
              @csrf @method('PATCH')
              <button type="submit" class="badge {{ $m->is_published ? 'badge-active' : 'badge-inactive' }}" style="border:none;cursor:pointer;">
                {{ $m->is_published ? 'Aktif' : 'Nonaktif' }}
              </button>
            </form>
          </td>
          <td>
            <div class="action-group">
              <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editTeamModal{{ $m->id }}"><i class="fas fa-edit"></i></button>
              <form method="POST" action="{{ route('backoffice.ejournal.team.destroy', $m->id) }}" onsubmit="return confirmDelete(event, this, 'Hapus {{ addslashes($m->name) }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>

        <div class="modal fade" id="editTeamModal{{ $m->id }}" tabindex="-1">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <form method="POST" action="{{ route('backoffice.ejournal.team.update', $m->id) }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-header">
                  <h5 class="modal-title">Edit Pengelola: {{ $m->name }}</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <div class="form-row">
                    <div class="form-group"><label>Nama Lengkap *</label><input type="text" name="name" value="{{ $m->name }}" required></div>
                    <div class="form-group"><label>Inisial (Maks 4 huruf) *</label><input type="text" name="initials" value="{{ $m->initials }}" maxlength="4" required></div>
                  </div>
                  <div class="form-row">
                    <div class="form-group"><label>Institusi / Afiliasi *</label><input type="text" name="institution" value="{{ $m->institution }}" required></div>
                    <div class="form-group">
                      <label>Peran *</label>
                      <select name="role" required>
                        @foreach(['Editor', 'Reviewer', 'Editorial Board', 'Journal Manager', 'Editor-in-Chief'] as $rOpt)
                          <option value="{{ $rOpt }}" {{ $m->role === $rOpt ? 'selected' : '' }}>{{ $rOpt }}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-group"><label>Jurnal yang Dikelola</label><input type="text" name="journals" value="{{ $m->journals }}" placeholder="Misal: JSPP, IJOLIDA"></div>
                    <div class="form-group"><label>Urutan</label><input type="number" name="sort_order" value="{{ $m->sort_order }}"></div>
                  </div>
                  <div class="form-row">
                    <div class="form-group"><label>Link SINTA</label><input type="url" name="sinta_url" value="{{ $m->sinta_url }}"></div>
                    <div class="form-group"><label>Link Scopus</label><input type="url" name="scopus_url" value="{{ $m->scopus_url }}"></div>
                  </div>
                  <div class="form-row-3">
                    <div class="form-group"><label>Link ORCID</label><input type="url" name="orcid_url" value="{{ $m->orcid_url }}"></div>
                    <div class="form-group"><label>Link Google Scholar</label><input type="url" name="google_scholar_url" value="{{ $m->google_scholar_url }}"></div>
                    <div class="form-group"><label>Link Lainnya</label><input type="url" name="others_url" value="{{ $m->others_url }}"></div>
                  </div>
                  <div class="form-row">
                    <div class="form-group"><label>Foto Baru (Opsional)</label><input type="file" name="photo" accept="image/*"></div>
                    <div class="form-group" style="display:flex;align-items:center;padding-top:24px;">
                      <label style="display:flex;align-items:center;gap:6px;margin:0;"><input type="checkbox" name="is_published" value="1" {{ $m->is_published ? 'checked' : '' }}> Tampilkan di Portal</label>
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
        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data tim pengelola.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="addTeamModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" action="{{ route('backoffice.ejournal.team.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Tambah Anggota Tim Pengelola</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="form-row">
            <div class="form-group"><label>Nama Lengkap *</label><input type="text" name="name" required></div>
            <div class="form-group"><label>Inisial (Opsional)</label><input type="text" name="initials" maxlength="4" placeholder="Otomatis jika kosong"></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Institusi / Afiliasi *</label><input type="text" name="institution" required></div>
            <div class="form-group">
              <label>Peran *</label>
              <select name="role" required>
                <option value="Editor">Editor</option>
                <option value="Reviewer" selected>Reviewer</option>
                <option value="Editorial Board">Editorial Board</option>
                <option value="Journal Manager">Journal Manager</option>
                <option value="Editor-in-Chief">Editor-in-Chief</option>
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Jurnal yang Dikelola</label><input type="text" name="journals" placeholder="Misal: JSPP, IJOLIDA"></div>
            <div class="form-group"><label>Urutan</label><input type="number" name="sort_order" value="0"></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Link SINTA</label><input type="url" name="sinta_url"></div>
            <div class="form-group"><label>Link Scopus</label><input type="url" name="scopus_url"></div>
          </div>
          <div class="form-row-3">
            <div class="form-group"><label>Link ORCID</label><input type="url" name="orcid_url"></div>
            <div class="form-group"><label>Link Google Scholar</label><input type="url" name="google_scholar_url"></div>
            <div class="form-group"><label>Link Lainnya</label><input type="url" name="others_url"></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Foto</label><input type="file" name="photo" accept="image/*"></div>
            <div class="form-group" style="display:flex;align-items:center;padding-top:24px;">
              <label style="display:flex;align-items:center;gap:6px;margin:0;"><input type="checkbox" name="is_published" value="1" checked> Tampilkan di Portal</label>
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
