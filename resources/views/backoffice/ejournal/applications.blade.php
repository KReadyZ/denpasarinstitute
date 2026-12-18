@extends('backoffice.layouts.app')

@section('title', 'E-Journal: Pendaftar Pengelola')
@section('page-title', 'E-Journal — Pendaftar Pengelola Jurnal')

@section('content')
<div class="card">
  <div class="card-header">
    <h3>Daftar Pendaftar Pengelola ({{ $applications->count() }})</h3>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Nama &amp; Afiliasi</th>
          <th>Kontak</th>
          <th>Peran &amp; Jurnal Pilihan</th>
          <th>Tanggal Daftar</th>
          <th width="130">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($applications as $app)
        <tr>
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
          <td>{{ $app->created_at?->format('d M Y H:i') }}</td>
          <td>
            <div class="action-group">
              <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#appDetailModal{{ $app->id }}" title="Detail"><i class="fas fa-eye"></i></button>
              <form method="POST" action="{{ route('backoffice.ejournal.applications.destroy', $app->id) }}" onsubmit="return confirmDelete(event, this, 'Hapus pendaftar {{ addslashes($app->full_name) }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>

        <div class="modal fade" id="appDetailModal{{ $app->id }}" tabindex="-1">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Detail Pendaftar: {{ $app->full_name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <table class="table table-bordered table-sm mb-3">
                  <tr><th width="200">Nama Lengkap</th><td>{{ $app->full_name }}</td></tr>
                  <tr><th>HP / WhatsApp</th><td>{{ $app->whatsapp }}</td></tr>
                  <tr><th>Email</th><td>{{ $app->email ?: '-' }}</td></tr>
                  <tr><th>Afiliasi / Institusi</th><td>{{ $app->affiliation ?: '-' }}</td></tr>
                  <tr><th>Bidang Ilmu</th><td>{{ $app->field_of_study ?: '-' }}</td></tr>
                  <tr><th>Alamat</th><td>{{ $app->address ?: '-' }}</td></tr>
                  <tr><th>Pengalaman Editorial</th><td>{{ $app->has_editorial_experience ? 'Ya' : 'Tidak' }}</td></tr>
                  <tr><th>Peran Dipilih</th><td>{{ implode(', ', $app->roles ?? []) ?: '-' }}</td></tr>
                  <tr><th>Jurnal Dipilih</th><td>{{ implode(', ', $app->journals ?? []) ?: '-' }}</td></tr>
                  <tr><th>ID Akademik</th><td>ORCID: {{ $app->orcid_id ?: '-' }} | SINTA: {{ $app->sinta_id ?: '-' }} | Scopus: {{ $app->scopus_id ?: '-' }} | Scholar: {{ $app->google_scholar_id ?: '-' }}</td></tr>
                  <tr><th>Profil Singkat</th><td>{{ $app->short_profile ?: '-' }}</td></tr>
                  <tr><th>Berkas</th><td>
                    @if($app->photo_path) <a href="{{ asset('storage/' . $app->photo_path) }}" target="_blank" class="btn btn-sm btn-secondary">Foto</a> @endif
                    @if($app->statement_letter_path) <a href="{{ asset('storage/' . $app->statement_letter_path) }}" target="_blank" class="btn btn-sm btn-warning">Surat Pernyataan</a> @endif
                    @if($app->cv_path) <a href="{{ asset('storage/' . $app->cv_path) }}" target="_blank" class="btn btn-sm btn-info">CV</a> @endif
                    @if(!$app->photo_path && !$app->statement_letter_path && !$app->cv_path) - @endif
                  </td></tr>
                </table>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
              </div>
            </div>
          </div>
        </div>
        @empty
        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pendaftar pengelola jurnal.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
