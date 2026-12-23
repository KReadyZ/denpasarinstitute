@extends('backoffice.layouts.app')

@section('title', 'E-Journal: Pengaturan Portal')
@section('page-title', 'E-Journal — Pengaturan, Link & Mitra')

@section('content')
@include('backoffice.ejournal._alerts')

@php
  $heroSlides = collect($settings->hero_slides ?? [])->filter(fn ($p) => is_string($p) && $p !== '')->values();
  $partnerPresets = array_values(\App\Models\Ejournal\EjournalPartner::CATEGORY_OPTIONS);
  $placementLabels = [
    'header' => 'Navigasi Utama',
    'footer_important' => 'Footer: Tautan Penting',
    'footer_navigation' => 'Footer: Navigasi Portal',
    'social' => 'Media Sosial',
  ];
@endphp

<div class="card mb-4">
  <div class="card-header" style="flex-wrap:wrap;gap:10px;">
    <h3>Pengaturan Umum Portal E-Journal</h3>
    <a href="{{ route('ejournal.home') }}" target="_blank" rel="noopener noreferrer" class="btn btn-info btn-sm"><i class="fas fa-external-link-alt"></i> Buka Portal E-Journal</a>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route('backoffice.ejournal.settings.update') }}" enctype="multipart/form-data">
      @csrf @method('PUT')
      <input type="hidden" name="hero_slides_present" value="1">

      <div style="font-size:0.82rem;font-weight:700;color:#1e293b;margin-bottom:10px;border-bottom:1px solid #e2e8f0;padding-bottom:6px;">Identitas Institusi &amp; Branding</div>
      <div class="form-row">
        <div class="form-group"><label>Nama Institusi *</label><input type="text" name="site_name" value="{{ $settings->site_name }}" required></div>
        <div class="form-group"><label>Tagline *</label><input type="text" name="tagline" value="{{ $settings->tagline }}" required></div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Logo (JPG/PNG/WEBP, maks. 4 MB)</label>
          @if($settings->logo && \Illuminate\Support\Facades\Storage::disk('public')->exists($settings->logo))
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;padding:8px;border:1px solid #e2e8f0;border-radius:6px;background:#f8fafc;">
              <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($settings->logo) }}" alt="Logo Portal" style="height:44px;width:auto;max-width:120px;object-fit:contain;border-radius:4px;">
              <label style="display:flex;align-items:center;gap:6px;margin:0;font-weight:500;color:#dc2626;"><input type="checkbox" name="remove_logo" value="1"> Hapus logo</label>
            </div>
          @endif
          <input type="file" name="logo" accept="image/jpeg,image/png,image/webp">
        </div>
        <div class="form-group">
          <label>Foto Banner Utama (JPG/PNG/WEBP, maks. 8 MB)</label>
          @if($settings->banner && \Illuminate\Support\Facades\Storage::disk('public')->exists($settings->banner))
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;padding:8px;border:1px solid #e2e8f0;border-radius:6px;background:#f8fafc;">
              <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($settings->banner) }}" alt="Banner Utama" style="height:44px;width:88px;object-fit:cover;border-radius:4px;border:1px solid #cbd5e1;">
              <label style="display:flex;align-items:center;gap:6px;margin:0;font-weight:500;color:#dc2626;"><input type="checkbox" name="remove_banner" value="1"> Hapus banner</label>
            </div>
          @endif
          <input type="file" name="banner" accept="image/jpeg,image/png,image/webp">
          <small class="text-muted">Digunakan jika galeri slider hero belum diisi.</small>
        </div>
      </div>

      <div style="font-size:0.82rem;font-weight:700;color:#1e293b;margin:18px 0 10px;border-bottom:1px solid #e2e8f0;padding-bottom:6px;">Teks &amp; Slider Banner Utama (Hero)</div>
      <div class="form-group"><label>Judul Banner *</label><input type="text" name="hero_title" value="{{ $settings->hero_title }}" required></div>
      <div class="form-group"><label>Subjudul Banner *</label><input type="text" name="hero_subtitle" value="{{ $settings->hero_subtitle }}" required></div>
      <div class="form-group"><label>Catatan Banner *</label><input type="text" name="hero_note" value="{{ $settings->hero_note }}" required></div>

      <div class="form-group">
        <label>Gambar Slider Hero (Maksimal 10 gambar, JPG/PNG/WEBP, maks. 8 MB/file)</label>
        <div id="heroSlidesGrid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:12px;margin-bottom:10px;">
          @foreach($heroSlides as $slidePath)
            @php($slideExists = $slidePath && \Illuminate\Support\Facades\Storage::disk('public')->exists($slidePath))
            <div class="hero-slide-card" draggable="true" style="border:1px solid #cbd5e1;border-radius:8px;overflow:hidden;background:#fff;cursor:grab;">
              <input type="hidden" name="existing_hero_slides[]" value="{{ $slidePath }}">
              <div style="height:96px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                @if($slideExists)
                  <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($slidePath) }}" alt="Slide" style="width:100%;height:100%;object-fit:cover;pointer-events:none;">
                @else
                  <small class="text-muted">File tidak ditemukan</small>
                @endif
              </div>
              <div style="padding:6px;display:flex;align-items:center;justify-content:space-between;gap:4px;background:#f8fafc;border-top:1px solid #e2e8f0;">
                <div style="display:flex;gap:4px;">
                  <button type="button" class="btn btn-secondary btn-sm" style="padding:2px 7px;" data-slide-move="prev" title="Geser ke kiri"><i class="fas fa-arrow-left"></i></button>
                  <button type="button" class="btn btn-secondary btn-sm" style="padding:2px 7px;" data-slide-move="next" title="Geser ke kanan"><i class="fas fa-arrow-right"></i></button>
                </div>
                <button type="button" class="btn btn-danger btn-sm" style="padding:2px 7px;" data-slide-remove title="Hapus slide"><i class="fas fa-trash"></i></button>
              </div>
            </div>
          @endforeach
        </div>
        <div id="heroSlidesNewPreview" style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:8px;"></div>
        <input type="file" id="heroSlidesInput" name="hero_slides[]" accept="image/jpeg,image/png,image/webp" multiple>
        <small class="text-muted">Seret kartu atau klik panah untuk mengubah urutan slide. Perubahan tersimpan saat klik "Simpan Pengaturan".</small>
      </div>

      <div style="font-size:0.82rem;font-weight:700;color:#1e293b;margin:18px 0 10px;border-bottom:1px solid #e2e8f0;padding-bottom:6px;">Acak Katalog Jurnal</div>
      <div class="form-row">
        <div class="form-group">
          <label style="display:flex;align-items:center;gap:8px;margin:0;cursor:pointer;"><input type="checkbox" name="journal_shuffle_on_load" value="1" {{ $settings->journal_shuffle_on_load ? 'checked' : '' }}> Acak urutan saat halaman dimuat</label>
          <small class="text-muted">Jika nonaktif, urutan awal mengikuti Sort Order masing-masing jurnal.</small>
        </div>
        <div class="form-group">
          <label style="display:flex;align-items:center;gap:8px;margin:0;cursor:pointer;"><input type="checkbox" id="journalAutoShuffleToggle" name="journal_auto_shuffle" value="1" {{ $settings->journal_auto_shuffle ? 'checked' : '' }}> Acak isi kartu otomatis berkala</label>
          <small class="text-muted">Jika aktif, isi kartu jurnal berganti otomatis tanpa refresh halaman.</small>
        </div>
      </div>
      <div class="form-group" style="max-width:300px;">
        <label>Interval Acak Otomatis (Detik, 2–120)</label>
        <input type="hidden" id="shuffleIntervalHidden" name="journal_shuffle_interval_seconds" value="{{ $settings->journalShuffleIntervalSeconds() }}" {{ $settings->journal_auto_shuffle ? 'disabled' : '' }}>
        <input type="number" id="shuffleIntervalInput" name="journal_shuffle_interval_seconds" value="{{ $settings->journalShuffleIntervalSeconds() }}" min="2" max="120" required {{ $settings->journal_auto_shuffle ? '' : 'disabled' }}>
      </div>

      <div style="font-size:0.82rem;font-weight:700;color:#1e293b;margin:18px 0 10px;border-bottom:1px solid #e2e8f0;padding-bottom:6px;">Kontak &amp; Tautan Portal</div>
      <div class="form-row">
        <div class="form-group"><label>Email Kontak *</label><input type="email" name="email" value="{{ $settings->email }}" required></div>
        <div class="form-group"><label>Lokasi *</label><input type="text" name="location" value="{{ $settings->location }}" required></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label>URL Kirim Naskah (opsional)</label><input type="url" name="submission_url" value="{{ $settings->submission_url }}" placeholder="https://..."></div>
        <div class="form-group"><label>URL Portal Anggota (opsional)</label><input type="url" name="member_url" value="{{ $settings->member_url }}" placeholder="https://..."></div>
      </div>
      <div class="form-group"><label>URL Form Pengelola (opsional)</label><input type="url" name="manager_url" value="{{ $settings->manager_url }}" placeholder="https://..."></div>

      <div style="font-size:0.82rem;font-weight:700;color:#1e293b;margin:18px 0 10px;border-bottom:1px solid #e2e8f0;padding-bottom:6px;">Konten Footer</div>
      <div class="form-row">
        <div class="form-group"><label>Deskripsi Footer *</label><textarea name="footer_description" rows="3" maxlength="5000" required>{{ $settings->footer_description }}</textarea></div>
        <div class="form-group"><label>Catatan Footer *</label><textarea name="footer_note" rows="3" maxlength="5000" required>{{ $settings->footer_note }}</textarea></div>
      </div>

      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Pengaturan</button>
    </form>
  </div>
</div>

{{-- ==================== LINK NAVIGASI PORTAL ==================== --}}
<div class="card mb-4">
  <div class="card-header" style="flex-wrap:wrap;gap:10px;">
    <h3>Link Navigasi Portal E-Journal ({{ $links->count() }})</h3>
    <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
      <select id="linkFilterPlacement" class="form-select form-select-sm" style="width:170px;">
        <option value="all">Semua Posisi</option>
        @foreach($placementLabels as $pKey => $pLabel)
          <option value="{{ $pKey }}">{{ $pLabel }}</option>
        @endforeach
      </select>
      <select id="linkFilterStatus" class="form-select form-select-sm" style="width:130px;">
        <option value="all">Semua Status</option>
        <option value="1">Aktif</option>
        <option value="0">Nonaktif</option>
      </select>
      <input type="text" id="linkFilterSearch" placeholder="Cari label / URL..." class="form-control form-control-sm" style="width:170px;">
    </div>
  </div>
  <div class="card-body" style="padding-bottom:12px;">
    <form method="POST" action="{{ route('backoffice.ejournal.links.store') }}" class="row g-2 align-items-end">
      @csrf
      <div class="col-md-3"><label class="small fw-bold">Label *</label><input type="text" name="label" class="form-control form-control-sm" required></div>
      <div class="col-md-3"><label class="small fw-bold">URL / Path / Anchor *</label><input type="text" name="url" class="form-control form-control-sm" placeholder="https://, /prosiding, #jurnal" required></div>
      <div class="col-md-2">
        <label class="small fw-bold">Posisi *</label>
        <select name="placement" class="form-select form-select-sm">
          @foreach($placementLabels as $pKey => $pLabel)
            <option value="{{ $pKey }}">{{ $pLabel }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-1"><label class="small fw-bold">Urut</label><input type="number" name="sort_order" value="0" min="0" class="form-control form-control-sm"></div>
      <div class="col-md-1">
        <label class="small fw-bold d-block">Aktif</label>
        <input type="checkbox" name="is_published" value="1" checked style="width:18px;height:18px;margin-top:4px;accent-color:#CC0000;">
      </div>
      <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm w-100"><i class="fas fa-plus"></i> Tambah</button></div>
    </form>
  </div>

  <div data-bulk-bar="links" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 20px;background:#fef2f2;border-top:1px solid #fecaca;border-bottom:1px solid #fecaca;">
    <span style="font-size:0.82rem;color:#991b1b;font-weight:600;"><span data-bulk-count>0</span> link dipilih</span>
    <form method="POST" action="{{ route('backoffice.ejournal.links.bulk-destroy') }}" onsubmit="return confirmDelete(event, this, 'Hapus semua link navigasi yang dipilih?')">
      @csrf @method('DELETE')
      <div data-bulk-ids></div>
      <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus Terpilih</button>
    </form>
  </div>

  <div class="table-wrap">
    <table id="linksTable">
      <thead>
        <tr>
          <th width="38"><input type="checkbox" class="ej-bulk-all" data-bulk-scope="links" aria-label="Pilih semua link"></th>
          <th>Posisi</th>
          <th>Label</th>
          <th>URL</th>
          <th width="65">Urut</th>
          <th width="90">Status</th>
          <th width="110">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($links as $lnk)
        <tr data-placement="{{ $lnk->placement }}" data-status="{{ $lnk->is_published ? '1' : '0' }}" data-search="{{ mb_strtolower($lnk->label . ' ' . $lnk->url) }}">
          <td><input type="checkbox" class="ej-bulk-check" data-bulk-scope="links" value="{{ $lnk->id }}" aria-label="Pilih {{ $lnk->label }}"></td>
          <td><span class="badge badge-regular">{{ $placementLabels[$lnk->placement] ?? $lnk->placement }}</span></td>
          <td><strong>{{ $lnk->label }}</strong></td>
          <td><code style="word-break:break-all;">{{ $lnk->url }}</code></td>
          <td>{{ $lnk->sort_order }}</td>
          <td>
            <form method="POST" action="{{ route('backoffice.ejournal.links.toggle', $lnk->id) }}">
              @csrf @method('PATCH')
              <button type="submit" class="badge {{ $lnk->is_published ? 'badge-active' : 'badge-inactive' }}" style="border:none;cursor:pointer;">
                {{ $lnk->is_published ? 'Aktif' : 'Nonaktif' }}
              </button>
            </form>
          </td>
          <td>
            <div class="action-group">
              <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editLinkModal{{ $lnk->id }}" title="Edit"><i class="fas fa-edit"></i></button>
              <form method="POST" action="{{ route('backoffice.ejournal.links.destroy', $lnk->id) }}" onsubmit="return confirmDelete(event, this, 'Hapus link {{ addslashes($lnk->label) }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-muted py-3">Belum ada link navigasi.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- ==================== MITRA PARTNERSHIP ==================== --}}
<div class="card">
  <div class="card-header" style="flex-wrap:wrap;gap:10px;">
    <h3>Mitra Partnership Portal E-Journal ({{ $partners->count() }})</h3>
    <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
      <select id="partnerFilterRow" class="form-select form-select-sm" style="width:130px;">
        <option value="all">Semua Baris</option>
        <option value="1">Baris 1</option>
        <option value="2">Baris 2</option>
      </select>
      <select id="partnerFilterStatus" class="form-select form-select-sm" style="width:130px;">
        <option value="all">Semua Status</option>
        <option value="1">Terbit</option>
        <option value="0">Draft</option>
      </select>
      <input type="text" id="partnerFilterSearch" placeholder="Cari mitra..." class="form-control form-control-sm" style="width:170px;">
    </div>
  </div>
  <div class="card-body" style="padding-bottom:12px;">
    <form method="POST" action="{{ route('backoffice.ejournal.partners.store') }}" enctype="multipart/form-data" class="row g-2 align-items-end">
      @csrf
      <div class="col-md-3"><label class="small fw-bold">Nama Mitra *</label><input type="text" name="name" class="form-control form-control-sm" required></div>
      <div class="col-md-2">
        <label class="small fw-bold">Kategori / Label *</label>
        <input type="text" name="category" list="partner-category-presets" value="MITRA INDUSTRI" class="form-control form-control-sm" placeholder="Label bebas..." required>
      </div>
      <div class="col-md-1">
        <label class="small fw-bold">Baris</label>
        <select name="row_number" class="form-select form-select-sm"><option value="1">1</option><option value="2">2</option></select>
      </div>
      <div class="col-md-1"><label class="small fw-bold">Urut</label><input type="number" name="sort_order" value="0" min="0" class="form-control form-control-sm"></div>
      <div class="col-md-2"><label class="small fw-bold">URL Website</label><input type="url" name="url" class="form-control form-control-sm" placeholder="https://..."></div>
      <div class="col-md-2"><label class="small fw-bold">Logo (PNG/SVG/JPG)</label><input type="file" name="logo" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp,image/svg+xml"></div>
      <div class="col-md-1">
        <label class="small fw-bold d-block">Terbit</label>
        <input type="checkbox" name="is_published" value="1" checked style="width:18px;height:18px;margin-top:4px;accent-color:#CC0000;">
      </div>
      <div class="col-12 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Mitra</button>
      </div>
    </form>
    <datalist id="partner-category-presets">
      @foreach($partnerPresets as $preset)
        <option value="{{ $preset }}"></option>
      @endforeach
    </datalist>
  </div>

  <div data-bulk-bar="partners" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 20px;background:#fef2f2;border-top:1px solid #fecaca;border-bottom:1px solid #fecaca;">
    <span style="font-size:0.82rem;color:#991b1b;font-weight:600;"><span data-bulk-count>0</span> mitra dipilih</span>
    <form method="POST" action="{{ route('backoffice.ejournal.partners.bulk-destroy') }}" onsubmit="return confirmDelete(event, this, 'Hapus semua mitra yang dipilih beserta logonya?')">
      @csrf @method('DELETE')
      <div data-bulk-ids></div>
      <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus Terpilih</button>
    </form>
  </div>

  <div class="table-wrap">
    <table id="partnersTable">
      <thead>
        <tr>
          <th width="38"><input type="checkbox" class="ej-bulk-all" data-bulk-scope="partners" aria-label="Pilih semua mitra"></th>
          <th width="56">Logo</th>
          <th>Nama</th>
          <th>Kategori</th>
          <th width="85">Baris</th>
          <th width="65">Urut</th>
          <th>URL</th>
          <th width="90">Status</th>
          <th width="110">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($partners as $pt)
        <tr data-row="{{ $pt->row_number }}" data-status="{{ $pt->is_published ? '1' : '0' }}" data-search="{{ mb_strtolower($pt->name . ' ' . $pt->category) }}">
          <td><input type="checkbox" class="ej-bulk-check" data-bulk-scope="partners" value="{{ $pt->id }}" aria-label="Pilih {{ $pt->name }}"></td>
          <td>
            @if($pt->logo && \Illuminate\Support\Facades\Storage::disk('public')->exists($pt->logo))
              <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($pt->logo) }}" alt="{{ $pt->name }}" style="width:36px;height:36px;border-radius:50%;object-fit:contain;background:#f8fafc;border:1px solid #cbd5e1;padding:2px;">
            @else
              <div style="width:36px;height:36px;border-radius:50%;background:#f1f5f9;color:#64748b;display:flex;align-items:center;justify-content:center;border:1px solid #e2e8f0;"><i class="fas fa-building" style="font-size:0.85rem;"></i></div>
            @endif
          </td>
          <td><strong>{{ $pt->name }}</strong></td>
          <td><span class="badge badge-regular">{{ $pt->category }}</span></td>
          <td>Baris {{ $pt->row_number }}</td>
          <td>{{ $pt->sort_order }}</td>
          <td>
            @if($pt->url)
              <a href="{{ $pt->url }}" target="_blank" rel="noopener noreferrer" style="word-break:break-all;">{{ \Illuminate\Support\Str::limit($pt->url, 40) }}</a>
            @else
              -
            @endif
          </td>
          <td>
            <form method="POST" action="{{ route('backoffice.ejournal.partners.toggle', $pt->id) }}">
              @csrf @method('PATCH')
              <button type="submit" class="badge {{ $pt->is_published ? 'badge-active' : 'badge-inactive' }}" style="border:none;cursor:pointer;">
                {{ $pt->is_published ? 'Terbit' : 'Draft' }}
              </button>
            </form>
          </td>
          <td>
            <div class="action-group">
              <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editPartnerModal{{ $pt->id }}" title="Edit"><i class="fas fa-edit"></i></button>
              <form method="POST" action="{{ route('backoffice.ejournal.partners.destroy', $pt->id) }}" onsubmit="return confirmDelete(event, this, 'Hapus mitra {{ addslashes($pt->name) }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="9" class="text-center text-muted py-3">Belum ada mitra E-Journal.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- Modals Edit Link --}}
@foreach($links as $lnk)
<div class="modal fade" id="editLinkModal{{ $lnk->id }}" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="{{ route('backoffice.ejournal.links.update', $lnk->id) }}">
        @csrf @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title">Edit Tautan Navigasi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="form-group"><label>Teks Tautan *</label><input type="text" name="label" value="{{ $lnk->label }}" required></div>
          <div class="form-group">
            <label>Posisi *</label>
            <select name="placement" required>
              @foreach($placementLabels as $pKey => $pLabel)
                <option value="{{ $pKey }}" {{ $lnk->placement === $pKey ? 'selected' : '' }}>{{ $pLabel }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label>URL atau Anchor *</label>
            <input type="text" name="url" value="{{ $lnk->url }}" required>
            <small class="text-muted">Gunakan https://..., path internal seperti /prosiding, atau anchor seperti #jurnal.</small>
          </div>
          <div class="form-row">
            <div class="form-group" style="margin-bottom:0;"><label>Urutan</label><input type="number" name="sort_order" value="{{ $lnk->sort_order }}" min="0"></div>
            <div class="form-group" style="display:flex;align-items:center;padding-top:22px;margin-bottom:0;">
              <label style="display:flex;align-items:center;gap:6px;margin:0;"><input type="checkbox" name="is_published" value="1" {{ $lnk->is_published ? 'checked' : '' }}> Tampilkan</label>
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

{{-- Modals Edit Mitra --}}
@foreach($partners as $pt)
<div class="modal fade" id="editPartnerModal{{ $pt->id }}" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" action="{{ route('backoffice.ejournal.partners.update', $pt->id) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title">Edit Mitra: {{ $pt->name }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="form-row">
            <div class="form-group"><label>Nama Mitra *</label><input type="text" name="name" value="{{ $pt->name }}" required></div>
            <div class="form-group"><label>Jenis / Label Mitra *</label><input type="text" name="category" list="partner-category-presets" value="{{ $pt->category }}" required></div>
          </div>
          <div class="form-group"><label>Link Website Mitra (Opsional)</label><input type="url" name="url" value="{{ $pt->url }}" placeholder="https://..."></div>
          <div class="form-group">
            <label>Logo Mitra (JPG/PNG/WEBP/SVG, maks. 4 MB)</label>
            @if($pt->logo && \Illuminate\Support\Facades\Storage::disk('public')->exists($pt->logo))
              <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;padding:8px;border:1px solid #e2e8f0;border-radius:6px;background:#f8fafc;">
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($pt->logo) }}" alt="{{ $pt->name }}" style="width:48px;height:48px;object-fit:contain;border-radius:6px;background:#fff;border:1px solid #cbd5e1;padding:2px;">
                <label style="display:flex;align-items:center;gap:6px;margin:0;font-weight:500;color:#dc2626;"><input type="checkbox" name="remove_logo" value="1"> Hapus logo saat ini</label>
              </div>
            @endif
            <input type="file" name="logo" accept="image/jpeg,image/png,image/webp,image/svg+xml">
          </div>
          <div class="form-row-3">
            <div class="form-group" style="margin-bottom:0;">
              <label>Baris Marquee *</label>
              <select name="row_number" required>
                <option value="1" {{ (int) $pt->row_number === 1 ? 'selected' : '' }}>Baris 1 (Gerak ke Kiri)</option>
                <option value="2" {{ (int) $pt->row_number === 2 ? 'selected' : '' }}>Baris 2 (Gerak ke Kanan)</option>
              </select>
            </div>
            <div class="form-group" style="margin-bottom:0;"><label>Urutan</label><input type="number" name="sort_order" value="{{ $pt->sort_order }}" min="0"></div>
            <div class="form-group" style="display:flex;align-items:center;padding-top:22px;margin-bottom:0;">
              <label style="display:flex;align-items:center;gap:6px;margin:0;"><input type="checkbox" name="is_published" value="1" {{ $pt->is_published ? 'checked' : '' }}> Tampilkan di portal</label>
            </div>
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
@endsection

@push('scripts')
@include('backoffice.ejournal._scripts')
<script>
(function() {
  // Auto-shuffle toggle disables interval input while still submitting saved value
  var autoToggle = document.getElementById('journalAutoShuffleToggle');
  var intervalInput = document.getElementById('shuffleIntervalInput');
  var intervalHidden = document.getElementById('shuffleIntervalHidden');
  function syncShuffleInterval() {
    if (!autoToggle || !intervalInput || !intervalHidden) return;
    if (autoToggle.checked) {
      intervalInput.disabled = false;
      intervalHidden.disabled = true;
    } else {
      intervalHidden.value = intervalInput.value || intervalHidden.value || '5';
      intervalInput.disabled = true;
      intervalHidden.disabled = false;
    }
  }
  if (autoToggle) {
    autoToggle.addEventListener('change', syncShuffleInterval);
    syncShuffleInterval();
  }

  // Hero slides reorder, remove, drag & drop, and new upload preview
  var slidesGrid = document.getElementById('heroSlidesGrid');
  var slidesInput = document.getElementById('heroSlidesInput');
  var slidesPreview = document.getElementById('heroSlidesNewPreview');
  var draggedCard = null;

  if (slidesGrid) {
    slidesGrid.addEventListener('click', function(e) {
      var rmBtn = e.target.closest('[data-slide-remove]');
      if (rmBtn) {
        var card = rmBtn.closest('.hero-slide-card');
        if (card) card.remove();
        return;
      }
      var mvBtn = e.target.closest('[data-slide-move]');
      if (mvBtn) {
        var item = mvBtn.closest('.hero-slide-card');
        if (!item) return;
        if (mvBtn.getAttribute('data-slide-move') === 'prev' && item.previousElementSibling) {
          slidesGrid.insertBefore(item, item.previousElementSibling);
        } else if (mvBtn.getAttribute('data-slide-move') === 'next' && item.nextElementSibling) {
          slidesGrid.insertBefore(item.nextElementSibling, item);
        }
      }
    });

    slidesGrid.addEventListener('dragstart', function(e) {
      var card = e.target.closest('.hero-slide-card');
      if (!card) return;
      draggedCard = card;
      card.style.opacity = '0.5';
    });
    slidesGrid.addEventListener('dragend', function() {
      if (draggedCard) draggedCard.style.opacity = '1';
      draggedCard = null;
    });
    slidesGrid.addEventListener('dragover', function(e) {
      e.preventDefault();
    });
    slidesGrid.addEventListener('drop', function(e) {
      e.preventDefault();
      var target = e.target.closest('.hero-slide-card');
      if (!draggedCard || !target || draggedCard === target) return;
      var cards = Array.from(slidesGrid.querySelectorAll('.hero-slide-card'));
      var fromIdx = cards.indexOf(draggedCard);
      var toIdx = cards.indexOf(target);
      if (fromIdx < toIdx) {
        slidesGrid.insertBefore(draggedCard, target.nextElementSibling);
      } else {
        slidesGrid.insertBefore(draggedCard, target);
      }
    });
  }

  if (slidesInput && slidesPreview) {
    slidesInput.addEventListener('change', function() {
      slidesPreview.innerHTML = '';
      var existingCount = slidesGrid ? slidesGrid.querySelectorAll('.hero-slide-card').length : 0;
      if (existingCount + slidesInput.files.length > 10) {
        if (typeof window.showDiToast === 'function') {
          window.showDiToast('error', 'Terlalu Banyak Slide', 'Total gambar slider hero maksimal 10 gambar.');
        }
      }
      Array.from(slidesInput.files).forEach(function(file) {
        var wrap = document.createElement('div');
        wrap.style.cssText = 'width:110px;height:68px;border:2px dashed #0ea5e9;border-radius:6px;overflow:hidden;background:#f0f9ff;position:relative;';
        var img = document.createElement('img');
        img.style.cssText = 'width:100%;height:100%;object-fit:cover;';
        img.src = URL.createObjectURL(file);
        wrap.appendChild(img);
        slidesPreview.appendChild(wrap);
      });
    });
  }

  // Client-side filter for Links table
  function filterLinksTable() {
    var placement = (document.getElementById('linkFilterPlacement') || {}).value || 'all';
    var status = (document.getElementById('linkFilterStatus') || {}).value || 'all';
    var q = ((document.getElementById('linkFilterSearch') || {}).value || '').trim().toLowerCase();
    document.querySelectorAll('#linksTable tbody tr[data-placement]').forEach(function(tr) {
      var show = (placement === 'all' || tr.getAttribute('data-placement') === placement)
        && (status === 'all' || tr.getAttribute('data-status') === status)
        && (q === '' || (tr.getAttribute('data-search') || '').indexOf(q) !== -1);
      tr.style.display = show ? '' : 'none';
    });
  }
  ['linkFilterPlacement', 'linkFilterStatus'].forEach(function(id) {
    var el = document.getElementById(id);
    if (el) el.addEventListener('change', filterLinksTable);
  });
  var linkSearch = document.getElementById('linkFilterSearch');
  if (linkSearch) linkSearch.addEventListener('input', filterLinksTable);

  // Client-side filter for Partners table
  function filterPartnersTable() {
    var row = (document.getElementById('partnerFilterRow') || {}).value || 'all';
    var status = (document.getElementById('partnerFilterStatus') || {}).value || 'all';
    var q = ((document.getElementById('partnerFilterSearch') || {}).value || '').trim().toLowerCase();
    document.querySelectorAll('#partnersTable tbody tr[data-row]').forEach(function(tr) {
      var show = (row === 'all' || tr.getAttribute('data-row') === row)
        && (status === 'all' || tr.getAttribute('data-status') === status)
        && (q === '' || (tr.getAttribute('data-search') || '').indexOf(q) !== -1);
      tr.style.display = show ? '' : 'none';
    });
  }
  ['partnerFilterRow', 'partnerFilterStatus'].forEach(function(id) {
    var el = document.getElementById(id);
    if (el) el.addEventListener('change', filterPartnersTable);
  });
  var partnerSearch = document.getElementById('partnerFilterSearch');
  if (partnerSearch) partnerSearch.addEventListener('input', filterPartnersTable);
})();
</script>
@endpush
