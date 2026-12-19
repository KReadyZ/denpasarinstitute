@extends('backoffice.layouts.app')

@section('title', 'E-Journal: Pendaftar Pengelola')
@section('page-title', 'E-Journal — Pendaftar Pengelola Jurnal')

@section('content')
@include('backoffice.ejournal._alerts')

<div class="card">
  <div class="card-header" style="flex-wrap:wrap;gap:12px;">
    <h3>Daftar Pendaftar Pengelola ({{ $applications->count() }})</h3>
    <form method="GET" action="{{ route('backoffice.ejournal.applications.index') }}" style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
      <select name="listed" class="form-select form-select-sm" style="width:180px;" onchange="this.form.submit()">
        <option value="all" {{ $listed === 'all' ? 'selected' : '' }}>Semua Kesediaan</option>
        <option value="yes" {{ $listed === 'yes' ? 'selected' : '' }}>Bersedia Dicantumkan</option>
        <option value="no" {{ $listed === 'no' ? 'selected' : '' }}>Tidak Bersedia</option>
      </select>
      <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama / WA / afiliasi..." class="form-control form-control-sm" style="width:220px;">
      <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-search"></i></button>
    </form>
  </div>

  <div data-bulk-bar="applications" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 20px;background:#fef2f2;border-bottom:1px solid #fecaca;">
    <span style="font-size:0.82rem;color:#991b1b;font-weight:600;"><span data-bulk-count>0</span> pendaftar dipilih</span>
    <form method="POST" action="{{ route('backoffice.ejournal.applications.bulk-destroy') }}" onsubmit="return confirmDelete(event, this, 'Hapus semua data pendaftar terpilih beserta berkas unggahannya?')">
      @csrf @method('DELETE')
      <div data-bulk-ids></div>
      <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus Terpilih</button>
    </form>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th width="38"><input type="checkbox" class="ej-bulk-all" data-bulk-scope="applications" aria-label="Pilih semua"></th>
          <th>Nama &amp; Afiliasi</th>
          <th>Kontak</th>
          <th>Peran &amp; Jurnal Pilihan</th>
          <th width="90">Bersedia</th>
          <th>Tanggal Daftar</th>
          <th width="250">Aksi &amp; Berkas</th>
        </tr>
      </thead>
      <tbody>
        @forelse($applications as $app)
        @php
          $hasPhoto = $app->hasStoredFile('photo_path');
          $hasStatement = $app->hasStoredFile('statement_letter_path');
          $hasCv = $app->hasStoredFile('cv_path');
        @endphp
        <tr>
          <td><input type="checkbox" class="ej-bulk-check" data-bulk-scope="applications" value="{{ $app->id }}" aria-label="Pilih {{ $app->full_name }}"></td>
          <td>
            <div style="font-weight:600;">{{ $app->full_name }}</div>
            <small class="text-muted">{{ $app->affiliation ?: '-' }} @if($app->field_of_study) &bull; {{ $app->field_of_study }} @endif</small>
          </td>
          <td>
            <div>{{ $app->whatsapp }}</div>
            <small class="text-muted">{{ $app->email ?: '-' }}</small>
          </td>
          <td>
            @foreach(($app->roles ?? []) as $r)
              <span class="badge badge-regular">{{ $r }}</span>
            @endforeach
            <div class="mt-1"><small class="text-muted">{{ implode(', ', $app->journals ?? []) ?: '-' }}</small></div>
          </td>
          <td>
            @if($app->willing_to_be_listed)
              <span class="badge badge-active">Ya</span>
            @else
              <span class="badge badge-inactive">Tidak</span>
            @endif
          </td>
          <td style="white-space:nowrap;">{{ $app->created_at?->format('d M Y H:i') }}</td>
          <td>
            <div class="action-group" style="flex-wrap:wrap;gap:4px;">
              <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#appDetailModal{{ $app->id }}" title="Detail"><i class="fas fa-eye"></i></button>
              <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#appEditModal{{ $app->id }}" title="Edit"><i class="fas fa-edit"></i></button>
              @if($hasPhoto)
                <a href="{{ route('backoffice.ejournal.applications.download', [$app->id, 'photo']) }}" class="btn btn-secondary btn-sm" title="Unduh Foto"><i class="fas fa-image"></i></a>
              @endif
              @if($hasStatement)
                <a href="{{ route('backoffice.ejournal.applications.download', [$app->id, 'statement']) }}" class="btn btn-secondary btn-sm" title="Unduh Surat Pernyataan"><i class="fas fa-file-signature"></i></a>
              @endif
              @if($hasCv)
                <a href="{{ route('backoffice.ejournal.applications.download', [$app->id, 'cv']) }}" class="btn btn-secondary btn-sm" title="Unduh CV"><i class="fas fa-file-pdf"></i></a>
              @endif
              <form method="POST" action="{{ route('backoffice.ejournal.applications.destroy', $app->id) }}" onsubmit="return confirmDelete(event, this, 'Hapus pendaftar {{ addslashes($app->full_name) }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pendaftar pengelola jurnal.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- Modals Detail & Edit Pendaftar --}}
@foreach($applications as $app)
@php
  $hasPhoto = $app->hasStoredFile('photo_path');
  $hasStatement = $app->hasStoredFile('statement_letter_path');
  $hasCv = $app->hasStoredFile('cv_path');
  $appJournals = array_values(array_filter($app->journals ?? [], static fn ($j) => is_string($j) && trim($j) !== ''));
  $appRoles = is_array($app->roles) ? $app->roles : [];
@endphp

<div class="modal fade" id="appDetailModal{{ $app->id }}" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Pendaftar: {{ $app->full_name }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered table-sm mb-0">
          <tr><th width="210">Nama Lengkap</th><td>{{ $app->full_name }}</td></tr>
          <tr><th>HP / WhatsApp</th><td>{{ $app->whatsapp }}</td></tr>
          <tr><th>Email</th><td>{{ $app->email ?: '-' }}</td></tr>
          <tr><th>Afiliasi / Institusi</th><td>{{ $app->affiliation ?: '-' }}</td></tr>
          <tr><th>Bidang Ilmu</th><td>{{ $app->field_of_study ?: '-' }}</td></tr>
          <tr><th>Alamat</th><td>{{ $app->address ?: '-' }}</td></tr>
          <tr><th>Pengalaman Editorial</th><td>{{ $app->has_editorial_experience ? 'Ya' : 'Tidak' }}</td></tr>
          <tr><th>Bersedia Dicantumkan</th><td>{{ $app->willing_to_be_listed ? 'Ya, bersedia dicantumkan di website' : 'Tidak bersedia' }}</td></tr>
          <tr><th>Peran Dipilih</th><td>{{ implode(', ', $appRoles) ?: '-' }}</td></tr>
          <tr><th>Jurnal Dipilih</th><td>{{ implode(', ', $appJournals) ?: '-' }}</td></tr>
          <tr><th>ID Akademik</th><td>ORCID: {{ $app->orcid_id ?: '-' }} | SINTA: {{ $app->sinta_id ?: '-' }} | Scopus: {{ $app->scopus_id ?: '-' }} | Scholar: {{ $app->google_scholar_id ?: '-' }}</td></tr>
          <tr><th>Profil Singkat</th><td>{{ $app->short_profile ?: '-' }}</td></tr>
          <tr><th>Berkas Unggahan</th><td>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
              @if($hasPhoto)
                <a href="{{ route('backoffice.ejournal.applications.download', [$app->id, 'photo']) }}" class="btn btn-sm btn-secondary"><i class="fas fa-image"></i> Unduh Foto</a>
              @endif
              @if($hasStatement)
                <a href="{{ route('backoffice.ejournal.applications.download', [$app->id, 'statement']) }}" class="btn btn-sm btn-warning"><i class="fas fa-file-signature"></i> Unduh Surat Pernyataan</a>
              @endif
              @if($hasCv)
                <a href="{{ route('backoffice.ejournal.applications.download', [$app->id, 'cv']) }}" class="btn btn-sm btn-info"><i class="fas fa-file-pdf"></i> Unduh CV</a>
              @endif
              @if(!$hasPhoto && !$hasStatement && !$hasCv) - @endif
            </div>
          </td></tr>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-warning" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#appEditModal{{ $app->id }}"><i class="fas fa-edit"></i> Edit Data</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="appEditModal{{ $app->id }}" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" action="{{ route('backoffice.ejournal.applications.update', $app->id) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title">Edit Pendaftar: {{ $app->full_name }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div style="font-size:0.8rem;font-weight:700;color:#334155;margin-bottom:8px;">Data Diri &amp; Kontak</div>
          <div class="form-row">
            <div class="form-group"><label>Nama Lengkap dengan Gelar *</label><input type="text" name="full_name" value="{{ $app->full_name }}" required></div>
            <div class="form-group"><label>HP / WhatsApp *</label><input type="text" name="whatsapp" value="{{ $app->whatsapp }}" maxlength="50" required></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Afiliasi / Institusi</label><input type="text" name="affiliation" value="{{ $app->affiliation }}"></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" value="{{ $app->email }}"></div>
          </div>
          <div class="form-group"><label>Bidang Ilmu</label><input type="text" name="field_of_study" value="{{ $app->field_of_study }}"></div>
          <div class="form-group"><label>Alamat</label><textarea name="address" rows="2" maxlength="1000">{{ $app->address }}</textarea></div>

          <hr style="margin:14px 0;border-color:#e2e8f0;">
          <div style="font-size:0.8rem;font-weight:700;color:#334155;margin-bottom:8px;">Peran &amp; Jurnal Pilihan</div>
          <div class="form-group" style="display:flex;gap:24px;flex-wrap:wrap;">
            <label style="display:flex;align-items:center;gap:6px;margin:0;"><input type="checkbox" name="has_editorial_experience" value="1" {{ $app->has_editorial_experience ? 'checked' : '' }}> Pengalaman Editor / Reviewer</label>
            <label style="display:flex;align-items:center;gap:6px;margin:0;"><input type="checkbox" name="willing_to_be_listed" value="1" {{ $app->willing_to_be_listed ? 'checked' : '' }}> Bersedia dicantumkan di website</label>
          </div>
          <div class="form-group">
            <label>Daftar Sebagai</label>
            <div class="form-check-wrap" style="display:grid;grid-template-columns:repeat(2,1fr);gap:6px;">
              @foreach($roleOptions as $rOpt)
                <label style="display:flex;align-items:center;gap:6px;margin:0;font-weight:500;">
                  <input type="checkbox" name="roles[]" value="{{ $rOpt }}" {{ in_array($rOpt, $appRoles, true) ? 'checked' : '' }}> {{ $rOpt }}
                </label>
              @endforeach
            </div>
          </div>
          <div class="form-group" data-journal-tags>
            <label>Daftar pada Jurnal</label>
            <div data-journal-chips style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:8px;">
              @foreach($appJournals as $jName)
                <span data-journal-chip style="display:inline-flex;align-items:center;gap:6px;background:#e0e7ff;color:#3730a3;font-size:0.76rem;font-weight:600;padding:4px 10px;border-radius:16px;">
                  <span>{{ $jName }}</span>
                  <input type="hidden" name="journals[]" value="{{ $jName }}">
                  <button type="button" data-remove-chip style="background:none;border:none;color:#3730a3;font-weight:700;cursor:pointer;padding:0;line-height:1;">&times;</button>
                </span>
              @endforeach
            </div>
            <div style="display:flex;gap:6px;flex-wrap:wrap;">
              <input type="text" data-journal-input list="ej-journal-options-{{ $app->id }}" placeholder="Ketik atau pilih jurnal..." class="form-control form-control-sm" style="flex:1;min-width:200px;">
              <datalist id="ej-journal-options-{{ $app->id }}">
                @foreach($availableJournals as $jOpt)
                  <option value="{{ \App\Models\Ejournal\EjournalManagerApplication::formatJournalOption($jOpt) }}"></option>
                @endforeach
              </datalist>
              <button type="button" class="btn btn-secondary btn-sm" data-add-chip><i class="fas fa-plus"></i> Tambah</button>
            </div>
          </div>
          <div class="form-group"><label>Profil Singkat</label><textarea name="short_profile" rows="3" maxlength="5000">{{ $app->short_profile }}</textarea></div>

          <hr style="margin:14px 0;border-color:#e2e8f0;">
          <div style="font-size:0.8rem;font-weight:700;color:#334155;margin-bottom:8px;">ID Akademik &amp; Pengindex</div>
          <div class="form-row">
            <div class="form-group"><label>ORCID ID</label><input type="text" name="orcid_id" value="{{ $app->orcid_id }}" maxlength="100"></div>
            <div class="form-group"><label>SINTA ID</label><input type="text" name="sinta_id" value="{{ $app->sinta_id }}" maxlength="100"></div>
            <div class="form-group"><label>SCOPUS ID</label><input type="text" name="scopus_id" value="{{ $app->scopus_id }}" maxlength="100"></div>
            <div class="form-group"><label>Google Scholar ID</label><input type="text" name="google_scholar_id" value="{{ $app->google_scholar_id }}" maxlength="100"></div>
          </div>

          <hr style="margin:14px 0;border-color:#e2e8f0;">
          <div style="font-size:0.8rem;font-weight:700;color:#334155;margin-bottom:8px;">Berkas Unggahan (Disimpan Privat)</div>
          <div class="form-row-3">
            <div class="form-group" style="margin-bottom:0;">
              <label>Foto Setengah Badan</label>
              @if($hasPhoto)
                <div style="margin-bottom:6px;display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                  <a href="{{ route('backoffice.ejournal.applications.download', [$app->id, 'photo']) }}" class="btn btn-secondary btn-sm"><i class="fas fa-download"></i> Unduh</a>
                  <label style="display:flex;align-items:center;gap:4px;margin:0;font-size:0.74rem;color:#dc2626;"><input type="checkbox" name="remove_photo" value="1"> Hapus</label>
                </div>
              @endif
              <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label>Surat Pernyataan</label>
              @if($hasStatement)
                <div style="margin-bottom:6px;display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                  <a href="{{ route('backoffice.ejournal.applications.download', [$app->id, 'statement']) }}" class="btn btn-secondary btn-sm"><i class="fas fa-download"></i> Unduh</a>
                  <label style="display:flex;align-items:center;gap:4px;margin:0;font-size:0.74rem;color:#dc2626;"><input type="checkbox" name="remove_statement_letter" value="1"> Hapus</label>
                </div>
              @endif
              <input type="file" name="statement_letter" accept=".pdf,.doc,.docx,image/jpeg,image/png">
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label>CV</label>
              @if($hasCv)
                <div style="margin-bottom:6px;display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                  <a href="{{ route('backoffice.ejournal.applications.download', [$app->id, 'cv']) }}" class="btn btn-secondary btn-sm"><i class="fas fa-download"></i> Unduh</a>
                  <label style="display:flex;align-items:center;gap:4px;margin:0;font-size:0.74rem;color:#dc2626;"><input type="checkbox" name="remove_cv" value="1"> Hapus</label>
                </div>
              @endif
              <input type="file" name="cv" accept=".pdf,.doc,.docx">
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
  function addJournalChip(container) {
    var input = container.querySelector('[data-journal-input]');
    var chips = container.querySelector('[data-journal-chips]');
    if (!input || !chips) return;
    var val = input.value.trim();
    if (!val) return;

    var exists = Array.from(chips.querySelectorAll('input[name="journals[]"]')).some(function(el) {
      return el.value.toLowerCase() === val.toLowerCase();
    });
    if (exists) {
      input.value = '';
      return;
    }

    var chip = document.createElement('span');
    chip.setAttribute('data-journal-chip', '');
    chip.style.cssText = 'display:inline-flex;align-items:center;gap:6px;background:#e0e7ff;color:#3730a3;font-size:0.76rem;font-weight:600;padding:4px 10px;border-radius:16px;';

    var label = document.createElement('span');
    label.textContent = val;

    var hidden = document.createElement('input');
    hidden.type = 'hidden';
    hidden.name = 'journals[]';
    hidden.value = val;

    var rm = document.createElement('button');
    rm.type = 'button';
    rm.setAttribute('data-remove-chip', '');
    rm.style.cssText = 'background:none;border:none;color:#3730a3;font-weight:700;cursor:pointer;padding:0;line-height:1;';
    rm.textContent = '\u00d7';

    chip.appendChild(label);
    chip.appendChild(hidden);
    chip.appendChild(rm);
    chips.appendChild(chip);
    input.value = '';
  }

  document.addEventListener('click', function(e) {
    var addBtn = e.target.closest('[data-add-chip]');
    if (addBtn) {
      var container = addBtn.closest('[data-journal-tags]');
      if (container) addJournalChip(container);
      return;
    }
    var rmBtn = e.target.closest('[data-remove-chip]');
    if (rmBtn) {
      var chip = rmBtn.closest('[data-journal-chip]');
      if (chip) chip.remove();
    }
  });

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && e.target.matches('[data-journal-input]')) {
      e.preventDefault();
      var container = e.target.closest('[data-journal-tags]');
      if (container) addJournalChip(container);
    }
  });
})();
</script>
@endpush
