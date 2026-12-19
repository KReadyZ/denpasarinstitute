@extends('backoffice.layouts.app')

@section('title', 'E-Journal: Kategori Jurnal')
@section('page-title', 'E-Journal — Kategori Jurnal')

@section('content')
@include('backoffice.ejournal._alerts')

<div class="card mb-4">
  <div class="card-header"><h3>Tambah Kategori Baru</h3></div>
  <div class="card-body">
    <form method="POST" action="{{ route('backoffice.ejournal.categories.store') }}" class="row g-3 align-items-end">
      @csrf
      <div class="col-md-6">
        <label class="form-label fw-bold small">Nama Kategori *</label>
        <input type="text" name="name" class="form-control" placeholder="Misal: IT & Computer Science" required>
      </div>
      <div class="col-md-3">
        <label class="form-label fw-bold small">Urutan</label>
        <input type="number" name="sort_order" class="form-control" value="0" min="0">
      </div>
      <div class="col-md-3">
        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-plus"></i> Tambah Kategori</button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3>Daftar Kategori ({{ $categories->count() }})</h3></div>

  <div data-bulk-bar="categories" style="display:none;align-items:center;justify-content:space-between;gap:12px;padding:10px 20px;background:#fef2f2;border-bottom:1px solid #fecaca;">
    <span style="font-size:0.82rem;color:#991b1b;font-weight:600;"><span data-bulk-count>0</span> kategori dipilih</span>
    <form method="POST" action="{{ route('backoffice.ejournal.categories.bulk-destroy') }}" onsubmit="return confirmDelete(event, this, 'Hapus semua kategori yang dipilih?')">
      @csrf @method('DELETE')
      <div data-bulk-ids></div>
      <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus Terpilih</button>
    </form>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th width="38"><input type="checkbox" class="ej-bulk-all" data-bulk-scope="categories" aria-label="Pilih semua"></th>
          <th width="80">Urutan</th>
          <th>Nama Kategori</th>
          <th width="120">Jumlah Jurnal</th>
          <th width="120">Prosiding</th>
          <th width="290">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($categories as $cat)
        <tr>
          <td><input type="checkbox" class="ej-bulk-check" data-bulk-scope="categories" value="{{ $cat->id }}" aria-label="Pilih {{ $cat->name }}"></td>
          <td>{{ $cat->sort_order }}</td>
          <td><strong>{{ $cat->name }}</strong></td>
          <td><span class="badge badge-regular">{{ $cat->journals_count }} Jurnal</span></td>
          <td><span class="badge badge-premium">{{ $cat->proceedings_count }} Prosiding</span></td>
          <td>
            <form method="POST" action="{{ route('backoffice.ejournal.categories.update', $cat->id) }}" style="display:inline-flex;gap:6px;align-items:center;">
              @csrf @method('PUT')
              <input type="text" name="name" value="{{ $cat->name }}" class="form-control form-control-sm" style="width:170px;" required>
              <input type="number" name="sort_order" value="{{ $cat->sort_order }}" min="0" class="form-control form-control-sm" style="width:65px;">
              <button type="submit" class="btn btn-warning btn-sm" title="Simpan"><i class="fas fa-save"></i></button>
            </form>
            <form method="POST" action="{{ route('backoffice.ejournal.categories.destroy', $cat->id) }}" style="display:inline;" onsubmit="return confirmDelete(event, this, 'Hapus kategori {{ addslashes($cat->name) }}?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('scripts')
@include('backoffice.ejournal._scripts')
@endpush
