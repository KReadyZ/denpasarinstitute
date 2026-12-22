@extends('backoffice.layouts.app')

@section('title', 'Manajemen FAQ')
@section('page-title', 'Manajemen FAQ (Pertanyaan Umum)')

@section('content')
<div class="stat-grid">
  <div class="stat-mini">
    <div class="num">{{ $counts['total'] }}</div>
    <div class="lbl">Total Pertanyaan FAQ</div>
  </div>
  <div class="stat-mini">
    <div class="num">{{ $counts['active'] }}</div>
    <div class="lbl">FAQ Show (Tampil)</div>
  </div>
  <div class="stat-mini">
    <div class="num">{{ $counts['inactive'] }}</div>
    <div class="lbl">FAQ Hide (Disembunyikan)</div>
  </div>
  <div class="stat-mini">
    <div class="num">{{ $counts['groups'] }}</div>
    <div class="lbl">Kategori FAQ</div>
  </div>
</div>

{{-- Kelola Kategori FAQ --}}
<div class="card" style="margin-bottom:22px;">
  <div class="card-header" style="flex-wrap:wrap;gap:10px;">
    <h3 style="margin:0;">Kelola Kategori FAQ ({{ $categoryGroups->count() }})</h3>
    <small class="text-muted">Tambah, ubah nama, atau hapus kategori FAQ.</small>
  </div>
  <div class="card-body" style="border-bottom:1px solid #eef2f7;">
    <form method="POST" action="{{ route('backoffice.faq.category.store') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
      @csrf
      <input type="text" name="name" class="form-control form-control-sm" style="max-width:360px;" placeholder="Nama kategori FAQ baru (misal: Sertifikasi &amp; Pelatihan)..." required>
      <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Kategori</button>
    </form>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Nama Kategori</th>
          <th width="130" class="text-center">Jumlah FAQ</th>
          <th width="130" class="text-center">Show / Hide</th>
          <th width="190" class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($categoryGroups as $grp)
        <tr>
          <td>
            <form id="renameCatForm{{ $loop->index }}" method="POST" action="{{ route('backoffice.faq.category.update') }}">
              @csrf @method('PUT')
              <input type="hidden" name="old_category" value="{{ $grp->category }}">
              <input type="text" name="new_category" value="{{ $grp->category }}" class="form-control form-control-sm" required>
            </form>
          </td>
          <td class="text-center">
            <span class="badge badge-regular">{{ $grp->total }} FAQ</span>
          </td>
          <td class="text-center">
            @if($grp->total > 0)
              <form method="POST" action="{{ route('backoffice.faq.category.toggle') }}">
                @csrf @method('PATCH')
                <input type="hidden" name="category" value="{{ $grp->category }}">
                <button type="submit" class="badge {{ $grp->is_shown ? 'badge-active' : 'badge-inactive' }}" style="border:none;cursor:pointer;display:inline-flex;align-items:center;gap:5px;" title="Klik untuk ubah Show / Hide semua FAQ di kategori ini">
                  <i class="fas {{ $grp->is_shown ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                  {{ $grp->is_shown ? 'Show' : 'Hide' }}
                </button>
              </form>
            @else
              <span class="text-muted small">-</span>
            @endif
          </td>
          <td class="text-center">
            <div style="display:inline-flex;gap:6px;align-items:center;">
              <button type="submit" form="renameCatForm{{ $loop->index }}" class="btn btn-warning btn-sm"><i class="fas fa-save"></i> Simpan</button>
              @if($grp->total === 0)
                <form method="POST" action="{{ route('backoffice.faq.category.destroy') }}" style="display:inline;" onsubmit="return confirmDelete(event, this, 'Hapus kategori {{ addslashes($grp->category) }}?')">
                  @csrf @method('DELETE')
                  <input type="hidden" name="category" value="{{ $grp->category }}">
                  <button type="submit" class="btn btn-danger btn-sm" title="Hapus Kategori"><i class="fas fa-trash"></i></button>
                </form>
              @endif
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="4" class="text-center text-muted py-3">Belum ada kategori FAQ.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- Daftar Pertanyaan FAQ --}}
<div class="card">
  <div class="card-header" style="flex-wrap:wrap;gap:12px;">
    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
      <h3 style="margin-right:8px;">Daftar FAQ</h3>
      <a href="{{ route('faq') }}" target="_blank" class="btn btn-info btn-sm">
        <i class="fas fa-external-link-alt"></i> Lihat Halaman FAQ
      </a>
    </div>
    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
      <form method="GET" action="{{ route('backoffice.faq.index') }}" style="display:flex;gap:6px;flex-wrap:wrap;">
        <select name="category" class="form-select form-select-sm" style="width:210px;" onchange="this.form.submit()">
          <option value="">Semua Kategori</option>
          @foreach($categories as $cat)
            <option value="{{ $cat }}" {{ $selectedCategory === $cat ? 'selected' : '' }}>{{ $cat }}</option>
          @endforeach
        </select>
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari pertanyaan / jawaban..." class="form-control form-control-sm" style="width:210px;">
        <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-search"></i></button>
      </form>
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFaqModal">
        <i class="fas fa-plus"></i> Tambah FAQ
      </button>
    </div>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th width="65" class="text-center">Urutan</th>
          <th width="220">Kategori</th>
          <th>Pertanyaan &amp; Ringkasan Jawaban</th>
          <th width="110" class="text-center">Show / Hide</th>
          <th width="140" class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($faqs as $faq)
        <tr>
          <td class="text-center"><strong>{{ $faq->order }}</strong></td>
          <td>
            <span class="badge badge-regular">{{ $faq->category }}</span>
          </td>
          <td>
            <div style="font-weight:700;color:#111;margin-bottom:4px;">{{ $faq->question }}</div>
            <small class="text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($faq->answer), 140) }}</small>
          </td>
          <td class="text-center">
            <form method="POST" action="{{ route('backoffice.faq.toggle-active', $faq->id) }}">
              @csrf @method('PATCH')
              <button type="submit" class="badge {{ $faq->is_active ? 'badge-active' : 'badge-inactive' }}" style="border:none;cursor:pointer;display:inline-flex;align-items:center;gap:5px;" title="Klik untuk ubah Show / Hide">
                <i class="fas {{ $faq->is_active ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                {{ $faq->is_active ? 'Show' : 'Hide' }}
              </button>
            </form>
          </td>
          <td class="text-center">
            <div class="action-group" style="justify-content:center;">
              <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editFaqModal{{ $faq->id }}" title="Edit FAQ">
                <i class="fas fa-edit"></i>
              </button>
              <form method="POST" action="{{ route('backoffice.faq.destroy', $faq->id) }}" onsubmit="return confirmDelete(event, this, 'Hapus pertanyaan FAQ ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" title="Hapus FAQ">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
            </div>
          </td>
        </tr>

        {{-- Modal Edit FAQ --}}
        <div class="modal fade" id="editFaqModal{{ $faq->id }}" tabindex="-1">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <form method="POST" action="{{ route('backoffice.faq.update', $faq->id) }}">
                @csrf @method('PUT')
                <div class="modal-header">
                  <h5 class="modal-title">Edit FAQ</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <div class="form-row">
                    <div class="form-group">
                      <label>Kategori *</label>
                      <select name="category" class="form-select" required>
                        @foreach($categories as $catOpt)
                          <option value="{{ $catOpt }}" {{ $faq->category === $catOpt ? 'selected' : '' }}>{{ $catOpt }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="form-group">
                      <label>Urutan Tampil</label>
                      <input type="number" name="order" value="{{ $faq->order }}">
                    </div>
                  </div>
                  <div class="form-group">
                    <label>Pertanyaan *</label>
                    <input type="text" name="question" value="{{ $faq->question }}" required>
                  </div>
                  <div class="form-group">
                    <label>Jawaban *</label>
                    <textarea name="answer" class="summernote" rows="5" required>{{ $faq->answer }}</textarea>
                  </div>
                  <div class="form-group">
                    <label>Show / Hide</label>
                    <select name="is_active" class="form-select">
                      <option value="1" {{ $faq->is_active ? 'selected' : '' }}>Show (Tampilkan)</option>
                      <option value="0" {{ ! $faq->is_active ? 'selected' : '' }}>Hide (Sembunyikan)</option>
                    </select>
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
        @empty
        <tr>
          <td colspan="5" class="text-center text-muted py-4">Belum ada data FAQ. Klik <strong>Tambah FAQ</strong> untuk menambahkan.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- Modal Tambah FAQ --}}
<div class="modal fade" id="addFaqModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" action="{{ route('backoffice.faq.store') }}">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Tambah Pertanyaan FAQ Baru</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="form-row">
            <div class="form-group">
              <label>Kategori *</label>
              <select name="category" class="form-select" required>
                @forelse($categories as $catOpt)
                  <option value="{{ $catOpt }}">{{ $catOpt }}</option>
                @empty
                  <option value="Tentang Denpasar Institute">Tentang Denpasar Institute</option>
                @endforelse
              </select>
            </div>
            <div class="form-group">
              <label>Urutan Tampil</label>
              <input type="number" name="order" value="{{ ($faqs->max('order') ?? 0) + 1 }}">
            </div>
          </div>
          <div class="form-group">
            <label>Pertanyaan *</label>
            <input type="text" name="question" placeholder="Contoh: Bagaimana cara mendaftar program pelatihan?" required>
          </div>
          <div class="form-group">
            <label>Jawaban *</label>
            <textarea name="answer" class="summernote" rows="5" placeholder="Tulis jawaban lengkap di sini..." required></textarea>
          </div>
          <div class="form-group">
            <label>Show / Hide</label>
            <select name="is_active" class="form-select">
              <option value="1" selected>Show (Tampilkan)</option>
              <option value="0">Hide (Sembunyikan)</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan FAQ</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
