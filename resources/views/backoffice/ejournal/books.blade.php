@extends('backoffice.layouts.app')

@section('title', 'E-Journal: Manajemen Buku')
@section('page-title', 'E-Journal — Manajemen Buku (Book)')

@section('content')
@include('backoffice.ejournal._alerts')

<div class="stat-grid" style="margin-bottom:24px;">
  <div class="stat-mini" style="border-left:4px solid #c41230;display:flex;align-items:center;justify-content:space-between;gap:14px;">
    <div>
      <div class="num">{{ $stats['total'] }}</div>
      <div class="lbl">Total Buku</div>
    </div>
    <div style="width:44px;height:44px;border-radius:10px;background:#fef2f2;color:#c41230;display:flex;align-items:center;justify-content:center;font-size:1.15rem;flex-shrink:0;">
      <i class="fas fa-book-bookmark"></i>
    </div>
  </div>
  <div class="stat-mini" style="border-left:4px solid #16a34a;display:flex;align-items:center;justify-content:space-between;gap:14px;">
    <div>
      <div class="num" style="color:#16a34a;">{{ $stats['published'] }}</div>
      <div class="lbl">Show (Tampil)</div>
    </div>
    <div style="width:44px;height:44px;border-radius:10px;background:#dcfce7;color:#16a34a;display:flex;align-items:center;justify-content:center;font-size:1.15rem;flex-shrink:0;">
      <i class="fas fa-eye"></i>
    </div>
  </div>
  <div class="stat-mini" style="border-left:4px solid #d97706;display:flex;align-items:center;justify-content:space-between;gap:14px;">
    <div>
      <div class="num" style="color:#d97706;">{{ $stats['draft'] }}</div>
      <div class="lbl">Hide (Disembunyikan)</div>
    </div>
    <div style="width:44px;height:44px;border-radius:10px;background:#fef3c7;color:#d97706;display:flex;align-items:center;justify-content:center;font-size:1.15rem;flex-shrink:0;">
      <i class="fas fa-eye-slash"></i>
    </div>
  </div>
  <div class="stat-mini" style="border-left:4px solid #2563eb;display:flex;align-items:center;justify-content:space-between;gap:14px;">
    <div>
      <div class="num" style="color:#2563eb;">{{ $stats['categories'] }}</div>
      <div class="lbl">Kategori Buku</div>
    </div>
    <div style="width:44px;height:44px;border-radius:10px;background:#dbeafe;color:#2563eb;display:flex;align-items:center;justify-content:center;font-size:1.15rem;flex-shrink:0;">
      <i class="fas fa-tags"></i>
    </div>
  </div>
</div>

<div class="card mb-4">
  <div class="card-header" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
    <h3 style="margin:0;">Daftar Katalog Buku ({{ $books->total() }})</h3>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <a href="{{ route('ejournal.books.index') }}" target="_blank" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-external-link-alt"></i> Lihat Halaman Book
      </a>
      <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addBookModal">
        <i class="fas fa-plus"></i> Tambah Buku
      </button>
    </div>
  </div>

  <div class="card-body" style="border-bottom:1px solid #eef2f7;">
    <form method="GET" action="{{ route('backoffice.ejournal.books.index') }}" class="row g-2 align-items-end">
      <div class="col-md-5">
        <label class="form-label small fw-bold mb-1">Cari Buku</label>
        <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Judul, penulis, ISBN, atau kategori...">
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-bold mb-1">Kategori</label>
        <select name="category" class="form-select form-select-sm">
          <option value="all">Semua Kategori</option>
          @foreach($categories as $cat)
            <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-bold mb-1">Status</label>
        <select name="status" class="form-select form-select-sm">
          <option value="all" @selected($status === 'all')>Semua</option>
          <option value="published" @selected($status === 'published')>Tayang</option>
          <option value="draft" @selected($status === 'draft')>Draft</option>
        </select>
      </div>
      <div class="col-md-2 d-flex gap-1">
        <button type="submit" class="btn btn-primary btn-sm w-100"><i class="fas fa-search"></i> Filter</button>
        @if($search !== '' || $category !== 'all' || $status !== 'all')
          <a href="{{ route('backoffice.ejournal.books.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset"><i class="fas fa-times"></i></a>
        @endif
      </div>
    </form>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th width="64">Sampul</th>
          <th>Judul &amp; Penulis</th>
          <th width="145">Kategori</th>
          <th width="130">Harga</th>
          <th width="110">Show / Hide</th>
          <th width="210">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @php $booksPayloadMap = []; @endphp
        @forelse($books as $book)
          @php
            $isPub = ($book['is_published'] ?? true) !== false;
            $specs = $book['specs'] ?? [];
            $seller = $book['seller'] ?? [];
            $slugKey = (string) ($book['slug'] ?? '');
            $booksPayloadMap[$slugKey] = [
              'slug' => $slugKey,
              'title' => $book['title'] ?? '',
              'category' => $book['category'] ?? 'Buku Ilmiah',
              'proceeding_title' => $specs['Judul Prosiding'] ?? '',
              'seminar_title' => $specs['Judul Seminar / Konferensi'] ?? '',
              'seminar_abbr' => $specs['Singkatan Seminar / Konferensi'] ?? '',
              'price' => ($book['price_formatted'] ?? '') === 'Gratis' ? 'Gratis' : (string) ($book['price'] ?? ''),
              'discount_price' => !empty($book['discount_price']) ? (string) $book['discount_price'] : '',
              'authors' => $book['authors'] ?? ($specs['Penulis'] ?? ''),
              'editor' => $specs['Editor'] ?? '',
              'isbn' => $book['isbn'] ?? ($specs['ISBN'] ?? ''),
              'issn' => $specs['ISSN'] ?? '',
              'publisher' => $specs['Penerbit'] ?? 'Denpasar Institute',
              'organizer' => $specs['Lembaga Penyelenggara'] ?? '',
              'size' => $specs['Ukuran'] ?? '',
              'pages' => $specs['Jumlah Halaman'] ?? '',
              'published_at' => $specs['Bulan & Tahun Terbit'] ?? '',
              'availability' => $specs['Ketersediaan'] ?? '',
              'cover_url' => $book['cover_url'] ?? '',
              'cover_back_url' => $book['cover_back_url'] ?? '',
              'table_of_contents' => $book['table_of_contents'] ?? '',
              'synopsis' => implode("\n\n", $book['synopsis'] ?? []),
              'seller_name' => $seller['name'] ?? '',
              'seller_wa' => $seller['whatsapp'] ?? '',
              'seller_address' => $seller['address'] ?? '',
              'seller_ktp' => $seller['ktp'] ?? '',
              'seller_bank_name' => $seller['bank_name'] ?? '',
              'seller_bank_account' => $seller['bank_account'] ?? '',
              'is_published' => $isPub,
              'update_url' => route('backoffice.ejournal.books.update', $slugKey),
            ];
          @endphp
          <tr>
            <td>
              <img src="{{ $book['cover_url'] ?: asset('images/journal-dummy.jpg') }}"
                alt="Sampul"
                style="width:44px;height:60px;object-fit:cover;border-radius:6px;border:1px solid #e2e8f0;background:#f8fafc;"
                loading="lazy"
                onerror="this.onerror=null;this.src='{{ asset('images/journal-dummy.jpg') }}';">
            </td>
            <td>
              <div style="font-weight:700;color:#0f172a;line-height:1.35;">{{ $book['title'] ?? '-' }}</div>
              @if(!empty($book['authors']))
                <div style="font-size:0.78rem;color:#64748b;margin-top:2px;">{{ \Illuminate\Support\Str::limit($book['authors'], 95) }}</div>
              @endif
              @if(!empty($book['isbn']))
                <div style="font-size:0.74rem;color:#94a3b8;">ISBN: {{ $book['isbn'] }}</div>
              @endif
            </td>
            <td><span class="badge badge-regular">{{ $book['category'] ?? 'Buku Ilmiah' }}</span></td>
            <td><strong style="color:#c41230;">{{ $book['price_formatted'] ?? 'Hubungi Kami' }}</strong></td>
            <td>
              <form method="POST" action="{{ route('backoffice.ejournal.books.toggle', $book['slug'] ?? '') }}" style="display:inline;">
                @csrf @method('PATCH')
                <button type="submit" class="badge" style="border:none;cursor:pointer;display:inline-flex;align-items:center;gap:5px;{{ $isPub ? 'background:#dcfce7;color:#166534;' : 'background:#fef3c7;color:#92400e;' }}" title="Klik untuk ubah Show / Hide">
                  <i class="fas {{ $isPub ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                  {{ $isPub ? 'Show' : 'Hide' }}
                </button>
              </form>
            </td>
            <td>
              <div style="display:flex;gap:5px;flex-wrap:wrap;">
                <a href="{{ route('ejournal.books.show', $book['slug'] ?? '') }}" target="_blank" class="btn btn-outline-primary btn-sm" title="Lihat Detail di Portal">
                  <i class="fas fa-eye"></i>
                </a>
                <button type="button" class="btn btn-warning btn-sm btn-edit-book" data-slug="{{ $slugKey }}" title="Edit Buku">
                  <i class="fas fa-edit"></i>
                </button>
                <form method="POST" action="{{ route('backoffice.ejournal.books.toggle', $book['slug'] ?? '') }}" style="display:inline;">
                  @csrf @method('PATCH')
                  <button type="submit" class="btn btn-sm {{ $isPub ? 'btn-secondary' : 'btn-success' }}" title="{{ $isPub ? 'Sembunyikan (Draft)' : 'Tayangkan' }}">
                    <i class="fas {{ $isPub ? 'fa-eye-slash' : 'fa-check' }}"></i>
                  </button>
                </form>
                <form method="POST" action="{{ route('backoffice.ejournal.books.destroy', $book['slug'] ?? '') }}" style="display:inline;" onsubmit="return confirmDelete(event, this, 'Hapus buku {{ addslashes($book['title'] ?? '') }}?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center text-muted py-4">Tidak ada buku yang sesuai filter.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if($books->hasPages())
    <div class="card-body d-flex justify-content-center">
      {{ $books->links('pagination::bootstrap-5') }}
    </div>
  @endif
</div>

{{-- Modal Tambah Buku --}}
<div class="modal fade" id="addBookModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <form method="POST" action="{{ route('backoffice.ejournal.books.store') }}" enctype="multipart/form-data" style="display:flex;flex-direction:column;max-height:calc(100vh - 3.5rem);overflow:hidden;">
        @csrf
        <div class="modal-header" style="flex-shrink:0;">
          <h5 class="modal-title fw-bold">Tambah Buku Baru</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body" style="overflow-y:auto;flex:1 1 auto;">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label fw-bold small">Judul Buku *</label>
              <input type="text" name="title" class="form-control" required>
            </div>
            @php
              $bookCategoryOptions = collect(['Buku Referensi', 'Buku Monograf', 'Buku Ajar', 'Buku Teks', 'Karya Fiksi', 'Prosiding', 'Buku Ilmiah'])
                ->merge($categories)
                ->filter()
                ->unique()
                ->values();
            @endphp
            <div class="col-md-6">
              <label class="form-label fw-bold small">Kategori</label>
              <select name="category" class="form-select">
                @foreach($bookCategoryOptions as $catOpt)
                  <option value="{{ $catOpt }}">{{ $catOpt }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Harga (Tuliskan Gratis jika disumbangkan)</label>
              <input type="text" name="price" class="form-control" placeholder="Contoh: 115000 atau Gratis">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Harga Diskon (Kosongkan jika tidak ada)</label>
              <input type="text" name="discount_price" class="form-control" placeholder="Contoh: 95000">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">Judul Prosiding</label>
              <input type="text" name="proceeding_title" class="form-control" placeholder="Opsional">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">Judul Seminar / Konferensi</label>
              <input type="text" name="seminar_title" class="form-control" placeholder="Opsional">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">Singkatan Seminar</label>
              <input type="text" name="seminar_abbr" class="form-control" placeholder="Opsional">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Penulis</label>
              <input type="text" name="authors" class="form-control" placeholder="Nama penulis...">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Editor</label>
              <input type="text" name="editor" class="form-control" placeholder="Nama editor...">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">ISBN</label>
              <input type="text" name="isbn" class="form-control" placeholder="978-...">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">ISSN</label>
              <input type="text" name="issn" class="form-control" placeholder="2715-...">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">Penerbit</label>
              <input type="text" name="publisher" class="form-control" value="Denpasar Institute">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">Lembaga Penyelenggara</label>
              <input type="text" name="organizer" class="form-control" placeholder="Opsional">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">Ukuran</label>
              <input type="text" name="size" class="form-control" placeholder="15,5 cm x 23 cm">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">Jumlah Halaman</label>
              <input type="text" name="pages" class="form-control" placeholder="Contoh: xii + 210">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Bulan &amp; Tahun Terbit</label>
              <input type="text" name="published_at" class="form-control" placeholder="Misal: Desember 2026">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Ketersediaan</label>
              <input type="text" name="availability" class="form-control" placeholder="Misal: Tersedia / Pre-Order">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Cover Depan (Upload, 350x500px)</label>
              <input type="file" name="cover_file" class="form-control" accept="image/jpeg,image/png,image/webp">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Atau URL Cover Depan</label>
              <input type="text" name="cover_url" class="form-control" placeholder="https://...">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Cover Belakang (Upload, 350x500px)</label>
              <input type="file" name="cover_back_file" class="form-control" accept="image/jpeg,image/png,image/webp">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Atau URL Cover Belakang</label>
              <input type="text" name="cover_back_url" class="form-control" placeholder="https://...">
            </div>
            <div class="col-12">
              <label class="form-label fw-bold small">Deskripsi</label>
              <textarea name="synopsis" rows="4" class="form-control summernote" placeholder="Tuliskan deskripsi buku..."></textarea>
            </div>
            <div class="col-12">
              <label class="form-label fw-bold small">Daftar Isi (Upload File PDF/DOC/Gambar)</label>
              <input type="file" name="table_of_contents_file" class="form-control" accept=".pdf,.doc,.docx,image/jpeg,image/png,image/webp">
            </div>
            <div class="col-12">
              <label class="form-label fw-bold small">Daftar Isi (Teks)</label>
              <textarea name="table_of_contents" rows="3" class="form-control summernote" placeholder="Opsional..."></textarea>
            </div>
            <div class="col-12"><hr class="my-1"><div class="small fw-bold text-muted">Data Penjual / Penyedia (Internal Admin)</div></div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Penjual / Penyedia</label>
              <input type="text" name="seller_name" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">No WA</label>
              <input type="text" name="seller_wa" class="form-control">
            </div>
            <div class="col-12">
              <label class="form-label fw-bold small">Alamat</label>
              <input type="text" name="seller_address" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">No KTP</label>
              <input type="text" name="seller_ktp" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">Nama Bank</label>
              <input type="text" name="seller_bank_name" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">Nomer Rekening</label>
              <input type="text" name="seller_bank_account" class="form-control">
            </div>
            <div class="col-12">
              <label class="form-label fw-bold small">Show / Hide</label>
              <select name="is_published" class="form-select form-select-sm">
                <option value="1" selected>Show (Tampilkan di halaman Book)</option>
                <option value="0">Hide (Sembunyikan)</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Buku</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Modal Edit Buku --}}
<div class="modal fade" id="editBookModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <form method="POST" id="editBookForm" action="" enctype="multipart/form-data" style="display:flex;flex-direction:column;max-height:calc(100vh - 3.5rem);overflow:hidden;">
        @csrf @method('PUT')
        <div class="modal-header" style="flex-shrink:0;">
          <h5 class="modal-title fw-bold">Edit Buku</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body" style="overflow-y:auto;flex:1 1 auto;">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label fw-bold small">Judul Buku *</label>
              <input type="text" name="title" id="eb-title" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Kategori</label>
              <select name="category" id="eb-category" class="form-select">
                @foreach($bookCategoryOptions as $catOpt)
                  <option value="{{ $catOpt }}">{{ $catOpt }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Harga (Tuliskan Gratis jika disumbangkan)</label>
              <input type="text" name="price" id="eb-price" class="form-control" placeholder="Contoh: 115000 atau Gratis">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Harga Diskon (Kosongkan jika tidak ada)</label>
              <input type="text" name="discount_price" id="eb-discount-price" class="form-control" placeholder="Contoh: 95000">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">Judul Prosiding</label>
              <input type="text" name="proceeding_title" id="eb-proceeding-title" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">Judul Seminar / Konferensi</label>
              <input type="text" name="seminar_title" id="eb-seminar-title" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">Singkatan Seminar</label>
              <input type="text" name="seminar_abbr" id="eb-seminar-abbr" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Penulis</label>
              <input type="text" name="authors" id="eb-authors" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Editor</label>
              <input type="text" name="editor" id="eb-editor" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">ISBN</label>
              <input type="text" name="isbn" id="eb-isbn" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">ISSN</label>
              <input type="text" name="issn" id="eb-issn" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">Penerbit</label>
              <input type="text" name="publisher" id="eb-publisher" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">Lembaga Penyelenggara</label>
              <input type="text" name="organizer" id="eb-organizer" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">Ukuran</label>
              <input type="text" name="size" id="eb-size" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">Jumlah Halaman</label>
              <input type="text" name="pages" id="eb-pages" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Bulan &amp; Tahun Terbit</label>
              <input type="text" name="published_at" id="eb-published-at" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Ketersediaan</label>
              <input type="text" name="availability" id="eb-availability" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Cover Depan (Upload Baru, 350x500px)</label>
              <input type="file" name="cover_file" class="form-control" accept="image/jpeg,image/png,image/webp">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">URL Cover Depan</label>
              <input type="text" name="cover_url" id="eb-cover-url" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Cover Belakang (Upload Baru, 350x500px)</label>
              <input type="file" name="cover_back_file" class="form-control" accept="image/jpeg,image/png,image/webp">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">URL Cover Belakang</label>
              <input type="text" name="cover_back_url" id="eb-cover-back-url" class="form-control">
            </div>
            <div class="col-12">
              <label class="form-label fw-bold small">Deskripsi</label>
              <textarea name="synopsis" id="eb-synopsis" rows="4" class="form-control summernote"></textarea>
            </div>
            <div class="col-12">
              <label class="form-label fw-bold small">Daftar Isi (Upload File Baru)</label>
              <input type="file" name="table_of_contents_file" class="form-control" accept=".pdf,.doc,.docx,image/jpeg,image/png,image/webp">
            </div>
            <div class="col-12">
              <label class="form-label fw-bold small">Daftar Isi (Teks)</label>
              <textarea name="table_of_contents" id="eb-toc" rows="3" class="form-control summernote"></textarea>
            </div>
            <div class="col-12"><hr class="my-1"><div class="small fw-bold text-muted">Data Penjual / Penyedia (Internal Admin)</div></div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">Penjual / Penyedia</label>
              <input type="text" name="seller_name" id="eb-seller-name" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small">No WA</label>
              <input type="text" name="seller_wa" id="eb-seller-wa" class="form-control">
            </div>
            <div class="col-12">
              <label class="form-label fw-bold small">Alamat</label>
              <input type="text" name="seller_address" id="eb-seller-address" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">No KTP</label>
              <input type="text" name="seller_ktp" id="eb-seller-ktp" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">Nama Bank</label>
              <input type="text" name="seller_bank_name" id="eb-seller-bank" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small">Nomer Rekening</label>
              <input type="text" name="seller_bank_account" id="eb-seller-account" class="form-control">
            </div>
            <div class="col-12">
              <label class="form-label fw-bold small">Show / Hide</label>
              <select name="is_published" id="eb-published" class="form-select form-select-sm">
                <option value="1">Show (Tampilkan di halaman Book)</option>
                <option value="0">Hide (Sembunyikan)</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<datalist id="bookCategoryList">
  @foreach($categories as $cat)
    <option value="{{ $cat }}">
  @endforeach
</datalist>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const booksMap = @json($booksPayloadMap);
  const modalEl = document.getElementById('editBookModal');
  const form = document.getElementById('editBookForm');
  if (!modalEl || !form) return;

  let pendingRichContent = { synopsis: '', toc: '' };

  const syncEditRichEditors = () => {
    if (!window.jQuery || !window.jQuery.fn.summernote) return;
    const $syn = window.jQuery('#eb-synopsis');
    const $toc = window.jQuery('#eb-toc');
    if ($syn.next('.note-editor').length) {
      $syn.summernote('code', pendingRichContent.synopsis);
    }
    if ($toc.next('.note-editor').length) {
      $toc.summernote('code', pendingRichContent.toc);
    }
  };

  modalEl.addEventListener('shown.bs.modal', () => {
    setTimeout(syncEditRichEditors, 40);
  });

  document.querySelectorAll('.btn-edit-book').forEach((btn) => {
    btn.addEventListener('click', () => {
      const slug = btn.dataset.slug || '';
      const data = booksMap[slug];
      if (!data) return;

      form.action = data.update_url || '';
      document.getElementById('eb-title').value = data.title || '';
      const catSelect = document.getElementById('eb-category');
      const catVal = data.category || 'Buku Ilmiah';
      if (catSelect && ![...catSelect.options].some((opt) => opt.value === catVal)) {
        const opt = document.createElement('option');
        opt.value = catVal;
        opt.textContent = catVal;
        catSelect.appendChild(opt);
      }
      if (catSelect) catSelect.value = catVal;
      document.getElementById('eb-price').value = data.price || '';
      document.getElementById('eb-discount-price').value = data.discount_price || '';
      document.getElementById('eb-proceeding-title').value = data.proceeding_title || '';
      document.getElementById('eb-seminar-title').value = data.seminar_title || '';
      document.getElementById('eb-seminar-abbr').value = data.seminar_abbr || '';
      document.getElementById('eb-authors').value = data.authors || '';
      document.getElementById('eb-editor').value = data.editor || '';
      document.getElementById('eb-isbn').value = data.isbn || '';
      document.getElementById('eb-issn').value = data.issn || '';
      document.getElementById('eb-publisher').value = data.publisher || 'Denpasar Institute';
      document.getElementById('eb-organizer').value = data.organizer || '';
      document.getElementById('eb-size').value = data.size || '';
      document.getElementById('eb-pages').value = data.pages || '';
      document.getElementById('eb-published-at').value = data.published_at || '';
      document.getElementById('eb-availability').value = data.availability || '';
      document.getElementById('eb-cover-url').value = data.cover_url || '';
      document.getElementById('eb-cover-back-url').value = data.cover_back_url || '';

      pendingRichContent = {
        synopsis: data.synopsis || '',
        toc: data.table_of_contents || '',
      };
      document.getElementById('eb-synopsis').value = pendingRichContent.synopsis;
      document.getElementById('eb-toc').value = pendingRichContent.toc;
      syncEditRichEditors();

      document.getElementById('eb-seller-name').value = data.seller_name || '';
      document.getElementById('eb-seller-wa').value = data.seller_wa || '';
      document.getElementById('eb-seller-address').value = data.seller_address || '';
      document.getElementById('eb-seller-ktp').value = data.seller_ktp || '';
      document.getElementById('eb-seller-bank').value = data.seller_bank_name || '';
      document.getElementById('eb-seller-account').value = data.seller_bank_account || '';
      document.getElementById('eb-published').value = data.is_published ? '1' : '0';

      const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
      modal.show();
    });
  });
});
</script>
@endpush
