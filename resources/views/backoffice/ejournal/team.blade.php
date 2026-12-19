@extends('backoffice.layouts.app')

@section('title', 'E-Journal: Tim Pengelola')
@section('page-title', 'E-Journal — Tim Pengelola (Editor & Reviewer)')

@section('content')
@include('backoffice.ejournal._alerts')

<div class="card">
  <div class="card-header" style="flex-wrap:wrap;gap:12px;">
    <h3>Daftar Editor &amp; Reviewer ({{ $members->count() }})</h3>
    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
      <form method="GET" action="{{ route('backoffice.ejournal.team.index') }}" style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
        <select name="role" class="form-select form-select-sm" style="width:150px;" onchange="this.form.submit()">
          <option value="all" {{ $role === 'all' ? 'selected' : '' }}>Semua Peran</option>
          @foreach(['Editor', 'Reviewer', 'Editorial Board', 'Journal Manager', 'Editor-in-Chief'] as $rOpt)
            <option value="{{ $rOpt }}" {{ $role === $rOpt ? 'selected' : '' }}>{{ $rOpt }}</option>
          @endforeach
        </select>
        <select name="status" class="form-select form-select-sm" style="width:130px;" onchange="this.form.submit()">
          <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status</option>
          <option value="published" {{ $status === 'published' ? 'selected' : '' }}>Aktif</option>
          <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Nonaktif</option>
        </select>
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama / institusi..." class="form-control form-control-sm" style="width:200px;">
        <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-search"></i></button>
      </form>
      <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addTeamModal">
        <i class="fas fa-plus"></i> Tambah Pengelola
      </button>
    </div>
  </div>

  <div data-bulk-bar="team" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 20px;background:#fef2f2;border-bottom:1px solid #fecaca;">
    <span style="font-size:0.82rem;color:#991b1b;font-weight:600;"><span data-bulk-count>0</span> anggota dipilih</span>
    <form method="POST" action="{{ route('backoffice.ejournal.team.bulk-destroy') }}" onsubmit="return confirmDelete(event, this, 'Hapus semua anggota tim yang dipilih beserta fotonya?')">
      @csrf @method('DELETE')
      <div data-bulk-ids></div>
      <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus Terpilih</button>
    </form>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th width="38"><input type="checkbox" class="ej-bulk-all" data-bulk-scope="team" aria-label="Pilih semua"></th>
          <th width="55">Urut</th>
          <th width="54">Foto</th>
          <th>Nama &amp; Institusi</th>
          <th>Peran</th>
          <th>Jurnal</th>
          <th>Status</th>
          <th width="120">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($members as $m)
        <tr>
          <td><input type="checkbox" class="ej-bulk-check" data-bulk-scope="team" value="{{ $m->id }}" aria-label="Pilih {{ $m->name }}"></td>
          <td>{{ $m->sort_order }}</td>
          <td>
            @if($m->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($m->photo))
              <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($m->photo) }}" alt="{{ $m->name }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;border:1px solid #cbd5e1;">
            @else
              <div style="width:36px;height:36px;border-radius:50%;background:#e2e8f0;color:#334155;font-size:0.72rem;font-weight:700;display:flex;align-items:center;justify-content:center;">{{ $m->initials }}</div>
            @endif
          </td>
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
              <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editTeamModal{{ $m->id }}" title="Edit"><i class="fas fa-edit"></i></button>
              <form method="POST" action="{{ route('backoffice.ejournal.team.destroy', $m->id) }}" onsubmit="return confirmDelete(event, this, 'Hapus {{ addslashes($m->name) }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data tim pengelola.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- Modals Edit Pengelola --}}
@foreach($members as $m)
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
            <div class="form-group"><label>Urutan</label><input type="number" name="sort_order" value="{{ $m->sort_order }}" min="0"></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Link SINTA</label><input type="url" name="sinta_url" value="{{ $m->sinta_url }}" placeholder="https://..."></div>
            <div class="form-group"><label>Link Scopus</label><input type="url" name="scopus_url" value="{{ $m->scopus_url }}" placeholder="https://..."></div>
          </div>
          <div class="form-row-3">
            <div class="form-group"><label>ORCID ID (URL)</label><input type="url" name="orcid_url" value="{{ $m->orcid_url }}" placeholder="https://orcid.org/..."></div>
            <div class="form-group"><label>Link Google Scholar</label><input type="url" name="google_scholar_url" value="{{ $m->google_scholar_url }}" placeholder="https://scholar.google.com/..."></div>
            <div class="form-group"><label>Link Lainnya</label><input type="url" name="others_url" value="{{ $m->others_url }}" placeholder="https://..."></div>
          </div>
          <div class="form-row">
            <div class="form-group" style="margin-bottom:0;">
              <label>Foto (JPG/PNG/WEBP, maks. 4 MB)</label>
              @if($m->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($m->photo))
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;padding:8px;border:1px solid #e2e8f0;border-radius:6px;background:#f8fafc;">
                  <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($m->photo) }}" alt="{{ $m->name }}" style="width:48px;height:48px;border-radius:50%;object-fit:cover;border:1px solid #cbd5e1;">
                  <label style="display:flex;align-items:center;gap:6px;margin:0;font-weight:500;color:#dc2626;"><input type="checkbox" name="remove_photo" value="1"> Hapus foto saat ini</label>
                </div>
              @endif
              <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
            </div>
            <div class="form-group" style="display:flex;align-items:center;padding-top:24px;margin-bottom:0;">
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
@endforeach

{{-- Modal Tambah Pengelola --}}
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
            <div class="form-group"><label>Urutan</label><input type="number" name="sort_order" value="0" min="0"></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Link SINTA</label><input type="url" name="sinta_url" placeholder="https://..."></div>
            <div class="form-group"><label>Link Scopus</label><input type="url" name="scopus_url" placeholder="https://..."></div>
          </div>
          <div class="form-row-3">
            <div class="form-group"><label>ORCID ID (URL)</label><input type="url" name="orcid_url" placeholder="https://orcid.org/..."></div>
            <div class="form-group"><label>Link Google Scholar</label><input type="url" name="google_scholar_url" placeholder="https://scholar.google.com/..."></div>
            <div class="form-group"><label>Link Lainnya</label><input type="url" name="others_url" placeholder="https://..."></div>
          </div>
          <div class="form-row">
            <div class="form-group" style="margin-bottom:0;"><label>Foto (JPG/PNG/WEBP, maks. 4 MB)</label><input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></div>
            <div class="form-group" style="display:flex;align-items:center;padding-top:24px;margin-bottom:0;">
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

@push('scripts')
@include('backoffice.ejournal._scripts')
@endpush
