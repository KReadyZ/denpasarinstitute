@extends('backoffice.layouts.app')

@section('title', 'E-Journal: Pengaturan Portal')
@section('page-title', 'E-Journal — Pengaturan, Link & Mitra')

@section('content')
<div class="card mb-4">
  <div class="card-header">
    <h3>Pengaturan Umum Portal E-Journal</h3>
    <a href="{{ route('ejournal.home') }}" target="_blank" class="btn btn-info btn-sm"><i class="fas fa-external-link-alt"></i> Buka Portal E-Journal</a>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route('backoffice.ejournal.settings.update') }}" enctype="multipart/form-data">
      @csrf @method('PUT')
      <div class="form-row">
        <div class="form-group"><label>Nama Situs *</label><input type="text" name="site_name" value="{{ $settings->site_name }}" required></div>
        <div class="form-group"><label>Tagline *</label><input type="text" name="tagline" value="{{ $settings->tagline }}" required></div>
      </div>
      <div class="form-group"><label>Judul Hero *</label><input type="text" name="hero_title" value="{{ $settings->hero_title }}" required></div>
      <div class="form-group"><label>Subjudul Hero *</label><input type="text" name="hero_subtitle" value="{{ $settings->hero_subtitle }}" required></div>
      <div class="form-group"><label>Catatan Hero</label><input type="text" name="hero_note" value="{{ $settings->hero_note }}"></div>
      <div class="form-row">
        <div class="form-group"><label>Email Kontak *</label><input type="email" name="email" value="{{ $settings->email }}" required></div>
        <div class="form-group"><label>Lokasi *</label><input type="text" name="location" value="{{ $settings->location }}" required></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label>Deskripsi Footer</label><textarea name="footer_description" rows="2">{{ $settings->footer_description }}</textarea></div>
        <div class="form-group"><label>Catatan Footer</label><textarea name="footer_note" rows="2">{{ $settings->footer_note }}</textarea></div>
      </div>
      <div class="form-row-3">
        <div class="form-group"><label>Logo Baru (Opsional)</label><input type="file" name="logo" accept="image/*"></div>
        <div class="form-group"><label>Banner Baru (Opsional)</label><input type="file" name="banner" accept="image/*"></div>
        <div class="form-group"><label>Interval Acak Jurnal (Detik)</label><input type="number" name="journal_shuffle_interval_seconds" value="{{ $settings->journal_shuffle_interval_seconds }}" min="2" max="120"></div>
      </div>
      <div class="form-group" style="display:flex;gap:24px;flex-wrap:wrap;">
        <label style="display:flex;align-items:center;gap:6px;margin:0;"><input type="checkbox" name="journal_shuffle_on_load" value="1" {{ $settings->journal_shuffle_on_load ? 'checked' : '' }}> Acak urutan jurnal saat halaman dimuat</label>
        <label style="display:flex;align-items:center;gap:6px;margin:0;"><input type="checkbox" name="journal_auto_shuffle" value="1" {{ $settings->journal_auto_shuffle ? 'checked' : '' }}> Acak urutan jurnal otomatis berkala</label>
      </div>
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Pengaturan</button>
    </form>
  </div>
</div>

<div class="card mb-4">
  <div class="card-header"><h3>Link Navigasi Portal E-Journal ({{ $links->count() }})</h3></div>
  <div class="card-body">
    <form method="POST" action="{{ route('backoffice.ejournal.links.store') }}" class="row g-2 align-items-end mb-3">
      @csrf
      <div class="col-md-3"><label class="small fw-bold">Label *</label><input type="text" name="label" class="form-control form-control-sm" required></div>
      <div class="col-md-4"><label class="small fw-bold">URL *</label><input type="text" name="url" class="form-control form-control-sm" placeholder="#jurnal atau https://..." required></div>
      <div class="col-md-2">
        <label class="small fw-bold">Posisi *</label>
        <select name="placement" class="form-select form-select-sm">
          <option value="header">Header</option>
          <option value="footer_important">Footer Penting</option>
          <option value="footer_navigation">Footer Navigasi</option>
          <option value="social">Sosial Media</option>
        </select>
      </div>
      <div class="col-md-1"><label class="small fw-bold">Urut</label><input type="number" name="sort_order" value="0" class="form-control form-control-sm"></div>
      <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm w-100"><i class="fas fa-plus"></i> Tambah</button></div>
    </form>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Posisi</th><th>Label</th><th>URL</th><th>Urut</th><th width="80">Aksi</th></tr></thead>
        <tbody>
          @foreach($links as $lnk)
          <tr>
            <td><span class="badge badge-regular">{{ $lnk->placement }}</span></td>
            <td><strong>{{ $lnk->label }}</strong></td>
            <td><code>{{ $lnk->url }}</code></td>
            <td>{{ $lnk->sort_order }}</td>
            <td>
              <form method="POST" action="{{ route('backoffice.ejournal.links.destroy', $lnk->id) }}" onsubmit="return confirmDelete(event, this, 'Hapus link {{ addslashes($lnk->label) }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3>Mitra Partnership Portal E-Journal ({{ $partners->count() }})</h3></div>
  <div class="card-body">
    <form method="POST" action="{{ route('backoffice.ejournal.partners.store') }}" enctype="multipart/form-data" class="row g-2 align-items-end mb-3">
      @csrf
      <div class="col-md-3"><label class="small fw-bold">Nama Mitra *</label><input type="text" name="name" class="form-control form-control-sm" required></div>
      <div class="col-md-2">
        <label class="small fw-bold">Kategori *</label>
        <select name="category" class="form-select form-select-sm">
          <option value="MITRA AKADEMIK">MITRA AKADEMIK</option>
          <option value="MITRA INDUSTRI">MITRA INDUSTRI</option>
          <option value="MITRA INTERNASIONAL">MITRA INTERNASIONAL</option>
        </select>
      </div>
      <div class="col-md-1">
        <label class="small fw-bold">Baris</label>
        <select name="row_number" class="form-select form-select-sm"><option value="1">1</option><option value="2">2</option></select>
      </div>
      <div class="col-md-2"><label class="small fw-bold">URL</label><input type="url" name="url" class="form-control form-control-sm" placeholder="https://..."></div>
      <div class="col-md-2"><label class="small fw-bold">Logo</label><input type="file" name="logo" class="form-control form-control-sm" accept="image/*"></div>
      <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm w-100"><i class="fas fa-plus"></i> Tambah</button></div>
    </form>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Baris</th><th>Nama</th><th>Kategori</th><th>URL</th><th width="80">Aksi</th></tr></thead>
        <tbody>
          @forelse($partners as $pt)
          <tr>
            <td>Baris {{ $pt->row_number }}</td>
            <td><strong>{{ $pt->name }}</strong></td>
            <td>{{ $pt->category }}</td>
            <td>{{ $pt->url ?: '-' }}</td>
            <td>
              <form method="POST" action="{{ route('backoffice.ejournal.partners.destroy', $pt->id) }}" onsubmit="return confirmDelete(event, this, 'Hapus mitra {{ addslashes($pt->name) }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
              </form>
            </td>
          </tr>
          @empty
          <tr><td colspan="5" class="text-center text-muted py-3">Belum ada mitra E-Journal.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
