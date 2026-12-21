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
    <div class="lbl">FAQ Aktif (Tampil)</div>
  </div>
  <div class="stat-mini">
    <div class="num">{{ $counts['inactive'] }}</div>
    <div class="lbl">FAQ Nonaktif</div>
  </div>
  <div class="stat-mini">
    <div class="num">{{ $counts['groups'] }}</div>
    <div class="lbl">Kategori FAQ</div>
  </div>
</div>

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
          <th width="110" class="text-center">Status</th>
          <th width="140" class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($faqs as $faq)
        <tr>
          <td class="text-center"><strong>{{ $faq->order }}</strong></td>
          <td>
            <span class="badge badge-regular" style="display:inline-flex;align-items:center;gap:5px;">
              <i class="{{ $faq->category_icon ?: 'fas fa-circle-question' }}"></i>
              {{ $faq->category }}
            </span>
          </td>
          <td>
            <div style="font-weight:700;color:#111;margin-bottom:4px;">{{ $faq->question }}</div>
            <small class="text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($faq->answer), 140) }}</small>
          </td>
          <td class="text-center">
            <form method="POST" action="{{ route('backoffice.faq.toggle-active', $faq->id) }}">
              @csrf @method('PATCH')
              <button type="submit" class="badge {{ $faq->is_active ? 'badge-active' : 'badge-inactive' }}" style="border:none;cursor:pointer;">
                {{ $faq->is_active ? 'Aktif' : 'Nonaktif' }}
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
                      <input type="text" name="category" list="faqCategoryList" value="{{ $faq->category }}" required>
                      <small class="text-muted">Pilih kategori yang ada atau ketik kategori baru.</small>
                    </div>
                    <div class="form-group">
                      <label>Urutan Tampil</label>
                      <input type="number" name="order" value="{{ $faq->order }}">
                    </div>
                  </div>
                  <div class="form-group">
                    <label>Ikon Kategori (Font Awesome, opsional)</label>
                    <input type="text" name="category_icon" value="{{ $faq->category_icon }}" placeholder="fas fa-circle-question">
                  </div>
                  <div class="form-group">
                    <label>Pertanyaan *</label>
                    <input type="text" name="question" value="{{ $faq->question }}" required>
                  </div>
                  <div class="form-group">
                    <label>Jawaban *</label>
                    <textarea name="answer" rows="5" required>{{ $faq->answer }}</textarea>
                    <small class="text-muted">Mendukung teks biasa maupun HTML link (contoh: <code>&lt;a href="/admission" class="faq-link"&gt;Admission&lt;/a&gt;</code>).</small>
                  </div>
                  <div class="form-group">
                    <label style="display:flex;align-items:center;gap:6px;margin:0;">
                      <input type="checkbox" name="is_active" value="1" {{ $faq->is_active ? 'checked' : '' }}>
                      Tampilkan di halaman publik FAQ
                    </label>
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

<datalist id="faqCategoryList">
  @foreach(array_unique(array_merge($presetCategories, $categories->toArray())) as $catOpt)
    <option value="{{ $catOpt }}">
  @endforeach
</datalist>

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
              <input type="text" name="category" list="faqCategoryList" value="Tentang Denpasar Institute" required>
              <small class="text-muted">Pilih kategori yang ada atau ketik kategori baru.</small>
            </div>
            <div class="form-group">
              <label>Urutan Tampil</label>
              <input type="number" name="order" value="{{ ($faqs->max('order') ?? 0) + 1 }}">
            </div>
          </div>
          <div class="form-group">
            <label>Ikon Kategori (Font Awesome, opsional)</label>
            <input type="text" name="category_icon" placeholder="Otomatis sesuai kategori jika dikosongkan">
          </div>
          <div class="form-group">
            <label>Pertanyaan *</label>
            <input type="text" name="question" placeholder="Contoh: Bagaimana cara mendaftar program pelatihan?" required>
          </div>
          <div class="form-group">
            <label>Jawaban *</label>
            <textarea name="answer" rows="5" placeholder="Tulis jawaban lengkap di sini..." required></textarea>
            <small class="text-muted">Mendukung teks biasa maupun HTML link (contoh: <code>&lt;a href="/admission" class="faq-link"&gt;Admission&lt;/a&gt;</code>).</small>
          </div>
          <div class="form-group">
            <label style="display:flex;align-items:center;gap:6px;margin:0;">
              <input type="checkbox" name="is_active" value="1" checked>
              Tampilkan di halaman publik FAQ
            </label>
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
