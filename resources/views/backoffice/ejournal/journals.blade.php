@extends('backoffice.layouts.app')

@section('title', 'E-Journal: Jurnal & Reputable')
@section('page-title', 'E-Journal — Jurnal & Reputable')

@section('content')
<div class="stat-grid">
  <div class="stat-mini">
    <div class="num">{{ $counts['all'] }}</div>
    <div class="lbl">Total Jurnal</div>
  </div>
  <div class="stat-mini">
    <div class="num">{{ $counts['regular'] }}</div>
    <div class="lbl">Jurnal Reguler</div>
  </div>
  <div class="stat-mini">
    <div class="num">{{ $counts['reputable'] }}</div>
    <div class="lbl">Reputable Journal</div>
  </div>
  <div class="stat-mini">
    <div class="num">{{ $counts['draft'] }}</div>
    <div class="lbl">Draft / Menunggu Review</div>
  </div>
</div>

<div class="card">
  <div class="card-header" style="flex-wrap:wrap;gap:12px;">
    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
      <a href="{{ route('backoffice.ejournal.journals.index', ['type' => 'all']) }}" class="btn {{ $type === 'all' ? 'btn-primary' : 'btn-secondary' }}">Semua ({{ $counts['all'] }})</a>
      <a href="{{ route('backoffice.ejournal.journals.index', ['type' => 'regular']) }}" class="btn {{ $type === 'regular' ? 'btn-primary' : 'btn-secondary' }}">Reguler ({{ $counts['regular'] }})</a>
      <a href="{{ route('backoffice.ejournal.journals.index', ['type' => 'reputable']) }}" class="btn {{ $type === 'reputable' ? 'btn-primary' : 'btn-secondary' }}">Reputable ({{ $counts['reputable'] }})</a>
    </div>
    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
      <form method="GET" action="{{ route('backoffice.ejournal.journals.index') }}" style="display:flex;gap:6px;">
        <input type="hidden" name="type" value="{{ $type }}">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode / judul / ISSN..." class="form-control form-control-sm" style="width:220px;">
        <button type="submit" class="btn btn-secondary"><i class="fas fa-search"></i></button>
      </form>
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addJournalModal">
        <i class="fas fa-plus"></i> Tambah Jurnal
      </button>
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th width="55">Urut</th>
          <th width="100">Kode</th>
          <th>Judul &amp; Detail</th>
          <th>Kategori</th>
          <th>Tipe</th>
          <th>Status</th>
          <th width="180">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($journals as $j)
        <tr>
          <td class="text-center">{{ $j->sort_order }}</td>
          <td><strong>{{ $j->code }}</strong><br><small class="text-muted">{{ $j->issn ?: '-' }}</small></td>
          <td>
            <div style="font-weight:600;color:#111;">{{ $j->title }}</div>
            <small class="text-muted">{{ $j->publisher ?: 'Denpasar Institute' }} @if($j->official_email) &bull; {{ $j->official_email }} @endif</small>
          </td>
          <td>{{ $j->category?->name ?: '-' }}</td>
          <td>
            @if($j->is_reputable)
              <span class="badge badge-premium">Reputable</span>
            @else
              <span class="badge badge-regular">Reguler</span>
            @endif
          </td>
          <td>
            <form method="POST" action="{{ route('backoffice.ejournal.journals.toggle', $j->id) }}">
              @csrf @method('PATCH')
              <button type="submit" class="badge {{ $j->is_published ? 'badge-active' : 'badge-inactive' }}" style="border:none;cursor:pointer;">
                {{ $j->is_published ? 'Terbit' : 'Draft' }}
              </button>
            </form>
          </td>
          <td>
            <div class="action-group">
              <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editJournalModal{{ $j->id }}" title="Edit">
                <i class="fas fa-edit"></i>
              </button>
              @if($j->journal_url)
                <a href="{{ $j->journal_url }}" target="_blank" class="btn btn-info btn-sm" title="Buka Jurnal"><i class="fas fa-external-link-alt"></i></a>
              @endif
              <form method="POST" action="{{ route('backoffice.ejournal.journals.destroy', $j->id) }}" onsubmit="return confirmDelete(event, this, 'Hapus jurnal {{ addslashes($j->code) }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>

        {{-- Modal Edit Jurnal --}}
        <div class="modal fade" id="editJournalModal{{ $j->id }}" tabindex="-1">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <form method="POST" action="{{ route('backoffice.ejournal.journals.update', $j->id) }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-header">
                  <h5 class="modal-title">Edit Jurnal: {{ $j->code }}</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <div class="form-row">
                    <div class="form-group">
                      <label>Singkatan / Kode *</label>
                      <input type="text" name="code" value="{{ $j->code }}" required>
                    </div>
                    <div class="form-group">
                      <label>Kategori</label>
                      <select name="category_id">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                          <option value="{{ $cat->id }}" {{ $j->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                  <div class="form-group">
                    <label>Judul Jurnal *</label>
                    <input type="text" name="title" value="{{ $j->title }}" required>
                  </div>
                  <div class="form-group">
                    <label>Deskripsi *</label>
                    <textarea name="description" rows="3" required>{{ $j->description }}</textarea>
                  </div>
                  <div class="form-row-3">
                    <div class="form-group">
                      <label>ISSN / E-ISSN</label>
                      <input type="text" name="issn" value="{{ $j->issn }}">
                    </div>
                    <div class="form-group">
                      <label>Penerbit</label>
                      <input type="text" name="publisher" value="{{ $j->publisher }}">
                    </div>
                    <div class="form-group">
                      <label>Email Resmi</label>
                      <input type="email" name="official_email" value="{{ $j->official_email }}">
                    </div>
                  </div>
                  <div class="form-row-3">
                    <div class="form-group">
                      <label>Link Jurnal</label>
                      <input type="url" name="journal_url" value="{{ $j->journal_url }}">
                    </div>
                    <div class="form-group">
                      <label>Link Current / OJS</label>
                      <input type="url" name="ojs_url" value="{{ $j->ojs_url }}">
                    </div>
                    <div class="form-group">
                      <label>Link Kirim Naskah</label>
                      <input type="url" name="submission_url" value="{{ $j->submission_url }}">
                    </div>
                  </div>
                  <div class="form-row-3">
                    <div class="form-group">
                      <label>Link SINTA</label>
                      <input type="url" name="indexing_links[sinta]" value="{{ $j->indexing_links['sinta'] ?? '' }}">
                    </div>
                    <div class="form-group">
                      <label>Link Garuda</label>
                      <input type="url" name="indexing_links[garuda]" value="{{ $j->indexing_links['garuda'] ?? '' }}">
                    </div>
                    <div class="form-group">
                      <label>Link Scopus</label>
                      <input type="url" name="indexing_links[scopus]" value="{{ $j->indexing_links['scopus'] ?? '' }}">
                    </div>
                  </div>
                  <div class="form-row-3">
                    <div class="form-group">
                      <label>Link Web of Science</label>
                      <input type="url" name="indexing_links[wos]" value="{{ $j->indexing_links['wos'] ?? '' }}">
                    </div>
                    <div class="form-group">
                      <label>Link Copernicus</label>
                      <input type="url" name="indexing_links[copernicus]" value="{{ $j->indexing_links['copernicus'] ?? '' }}">
                    </div>
                    <div class="form-group">
                      <label>Link Pengindeks Lain</label>
                      <input type="url" name="indexing_links[others]" value="{{ $j->indexing_links['others'] ?? '' }}">
                    </div>
                  </div>
                  <div class="form-row-3">
                    <div class="form-group">
                      <label>Cover Baru (Opsional)</label>
                      <input type="file" name="cover" accept="image/*">
                    </div>
                    <div class="form-group">
                      <label>Urutan</label>
                      <input type="number" name="sort_order" value="{{ $j->sort_order }}">
                    </div>
                    <div class="form-group" style="display:flex;flex-direction:column;justify-content:center;gap:6px;padding-top:18px;">
                      <label style="display:flex;align-items:center;gap:6px;margin:0;"><input type="checkbox" name="is_reputable" value="1" {{ $j->is_reputable ? 'checked' : '' }}> Reputable Journal</label>
                      <label style="display:flex;align-items:center;gap:6px;margin:0;"><input type="checkbox" name="is_published" value="1" {{ $j->is_published ? 'checked' : '' }}> Terbitkan (Aktif)</label>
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
        @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data jurnal.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- Modal Tambah Jurnal --}}
<div class="modal fade" id="addJournalModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" action="{{ route('backoffice.ejournal.journals.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Tambah Jurnal Baru</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="form-row">
            <div class="form-group">
              <label>Singkatan / Kode *</label>
              <input type="text" name="code" placeholder="Misal: IJOLIDA" required>
            </div>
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
          <div class="form-group">
            <label>Judul Jurnal *</label>
            <input type="text" name="title" required>
          </div>
          <div class="form-group">
            <label>Deskripsi *</label>
            <textarea name="description" rows="3" required></textarea>
          </div>
          <div class="form-row-3">
            <div class="form-group"><label>ISSN / E-ISSN</label><input type="text" name="issn"></div>
            <div class="form-group"><label>Penerbit</label><input type="text" name="publisher" value="Denpasar Institute"></div>
            <div class="form-group"><label>Email Resmi</label><input type="email" name="official_email"></div>
          </div>
          <div class="form-row-3">
            <div class="form-group"><label>Link Jurnal</label><input type="url" name="journal_url" placeholder="https://..."></div>
            <div class="form-group"><label>Link Current / OJS</label><input type="url" name="ojs_url" placeholder="https://..."></div>
            <div class="form-group"><label>Link Kirim Naskah</label><input type="url" name="submission_url" placeholder="https://..."></div>
          </div>
          <div class="form-row-3">
            <div class="form-group"><label>Link SINTA</label><input type="url" name="indexing_links[sinta]"></div>
            <div class="form-group"><label>Link Garuda</label><input type="url" name="indexing_links[garuda]"></div>
            <div class="form-group"><label>Link Scopus</label><input type="url" name="indexing_links[scopus]"></div>
          </div>
          <div class="form-row-3">
            <div class="form-group"><label>Cover Jurnal</label><input type="file" name="cover" accept="image/*"></div>
            <div class="form-group"><label>Urutan</label><input type="number" name="sort_order" value="0"></div>
            <div class="form-group" style="display:flex;flex-direction:column;justify-content:center;gap:6px;padding-top:18px;">
              <label style="display:flex;align-items:center;gap:6px;margin:0;"><input type="checkbox" name="is_reputable" value="1"> Reputable Journal</label>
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
