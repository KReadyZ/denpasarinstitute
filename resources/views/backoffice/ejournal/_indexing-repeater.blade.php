@props(['items' => [], 'idPrefix' => 'idx'])
@php
    $normalizedItems = collect($items ?? [])->values()->all();
    $presetId = $idPrefix . '-indexer-presets';
@endphp
<div class="ej-indexing-repeater" data-indexing-repeater data-next-index="{{ count($normalizedItems) }}" style="border:1px solid #e2e8f0;border-radius:8px;padding:12px;background:#f8fafc;margin-bottom:16px;">
  <input type="hidden" name="indexing_items_present" value="1">
  <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:8px;flex-wrap:wrap;">
    <div>
      <strong style="font-size:0.82rem;color:#1e293b;">Tautan Pengindex</strong>
      <div style="font-size:0.72rem;color:#64748b;">Tambah, ubah, atau hapus tautan profil pada lembaga pengindex (bisa pengindex kustom).</div>
    </div>
    <button type="button" class="btn btn-secondary btn-sm" data-add-indexing-row>
      <i class="fas fa-plus"></i> Tambah Pengindex
    </button>
  </div>

  <datalist id="{{ $presetId }}">
    @foreach(\App\Models\Ejournal\Concerns\HasIndexingLinks::defaultIndexingOptions() as $presetLabel)
      <option value="{{ $presetLabel }}"></option>
    @endforeach
  </datalist>

  <div data-indexing-rows style="display:flex;flex-direction:column;gap:8px;">
    @foreach($normalizedItems as $idx => $item)
      <div class="ej-indexing-row" data-indexing-row style="display:grid;grid-template-columns:1fr 2fr auto;gap:8px;align-items:center;">
        <input type="text" name="indexing_items[{{ $idx }}][label]" value="{{ $item['label'] ?? '' }}" list="{{ $presetId }}" maxlength="100" placeholder="Nama Pengindex (SINTA, DOAJ, ...)" class="form-control form-control-sm">
        <input type="url" name="indexing_items[{{ $idx }}][url]" value="{{ $item['url'] ?? '' }}" maxlength="2048" placeholder="https://..." class="form-control form-control-sm">
        <button type="button" class="btn btn-danger btn-sm" data-remove-indexing-row title="Hapus baris"><i class="fas fa-times"></i></button>
      </div>
    @endforeach
  </div>
  <div data-indexing-empty style="font-size:0.75rem;color:#94a3b8;padding:4px 0;{{ count($normalizedItems) > 0 ? 'display:none;' : '' }}">
    Belum ada tautan pengindex. Klik "Tambah Pengindex" untuk menambahkan.
  </div>

  <template data-indexing-template>
    <div class="ej-indexing-row" data-indexing-row style="display:grid;grid-template-columns:1fr 2fr auto;gap:8px;align-items:center;">
      <input type="text" name="indexing_items[__INDEX__][label]" list="{{ $presetId }}" maxlength="100" placeholder="Nama Pengindex (SINTA, DOAJ, ...)" class="form-control form-control-sm">
      <input type="url" name="indexing_items[__INDEX__][url]" maxlength="2048" placeholder="https://..." class="form-control form-control-sm">
      <button type="button" class="btn btn-danger btn-sm" data-remove-indexing-row title="Hapus baris"><i class="fas fa-times"></i></button>
    </div>
  </template>
</div>
