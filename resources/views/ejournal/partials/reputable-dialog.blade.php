<dialog id="reputable-dialog" class="manager-dialog"
    data-open-on-load="{{ $errors->reputableJournal->any() ? 'true' : 'false' }}"
    aria-labelledby="reputable-dialog-title">
    <button type="button" class="dialog-close" id="close-reputable-form"
        aria-label="Tutup form reputable journal">×</button>
    <div class="manager-dialog-header">
        <h2 id="reputable-dialog-title">Form Reputable Journal</h2>
        <p class="manager-dialog-subtitle">Ajukan data jurnal bereputasi untuk ditinjau dan ditampilkan oleh admin
            di portal.</p>
    </div>
    @if ($errors->reputableJournal->any())
        <div class="manager-alert manager-alert-error" role="alert">
            <strong>Mohon periksa kembali isian berikut:</strong>
            <ul>
                @foreach ($errors->reputableJournal->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form class="manager-form" action="{{ route('ejournal.reputable-journals.store') }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        <div class="manager-grid-2">
            <div class="manager-field">
                <label for="rj-title">Nama Jurnal <span class="required-mark">*</span></label>
                <input id="rj-title" type="text" name="title" value="{{ old('title') }}" required maxlength="255"
                    placeholder="Masukkan nama lengkap jurnal">
                @error('title', 'reputableJournal')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="manager-field">
                <label for="rj-code">Singkatan Jurnal <span class="required-mark">*</span></label>
                <input id="rj-code" type="text" name="code" value="{{ old('code') }}" required maxlength="255"
                    placeholder="Contoh: JPB">
                @error('code', 'reputableJournal')<small class="field-error">{{ $message }}</small>@enderror
            </div>
        </div>
        <div class="manager-grid-2">
            <div class="manager-field">
                <label for="rj-issn">E-ISSN</label>
                <input id="rj-issn" type="text" name="issn" value="{{ old('issn') }}" maxlength="255"
                    placeholder="Contoh: 2715-1234">
                @error('issn', 'reputableJournal')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="manager-field">
                <label for="rj-publisher">Penerbit</label>
                <input id="rj-publisher" type="text" name="publisher" value="{{ old('publisher') }}" maxlength="255"
                    placeholder="Nama penerbit jurnal">
                @error('publisher', 'reputableJournal')<small class="field-error">{{ $message }}</small>@enderror
            </div>
        </div>
        <div class="manager-field">
            <label for="rj-email">Email Resmi</label>
            <input id="rj-email" type="email" name="official_email" value="{{ old('official_email') }}"
                maxlength="255" placeholder="editorial@jurnal.ac.id">
            @error('official_email', 'reputableJournal')<small class="field-error">{{ $message }}</small>@enderror
        </div>
        <fieldset class="manager-field">
            <legend>Link Pengindex</legend>
            <div class="manager-grid-2">
                <div class="manager-field">
                    <label for="rj-garuda">Garuda</label>
                    <input id="rj-garuda" type="url" name="indexing_links[garuda]"
                        value="{{ old('indexing_links.garuda') }}" maxlength="2048"
                        placeholder="https://garuda.kemdiktisaintek.go.id/...">
                    @error('indexing_links.garuda', 'reputableJournal')<small
                    class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="manager-field">
                    <label for="rj-sinta">SINTA</label>
                    <input id="rj-sinta" type="url" name="indexing_links[sinta]"
                        value="{{ old('indexing_links.sinta') }}" maxlength="2048"
                        placeholder="https://sinta.kemdiktisaintek.go.id/...">
                    @error('indexing_links.sinta', 'reputableJournal')<small
                    class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="manager-field">
                    <label for="rj-scopus">Scopus</label>
                    <input id="rj-scopus" type="url" name="indexing_links[scopus]"
                        value="{{ old('indexing_links.scopus') }}" maxlength="2048"
                        placeholder="https://www.scopus.com/...">
                    @error('indexing_links.scopus', 'reputableJournal')<small
                    class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="manager-field">
                    <label for="rj-wos">Web of Science (WOS)</label>
                    <input id="rj-wos" type="url" name="indexing_links[wos]" value="{{ old('indexing_links.wos') }}"
                        maxlength="2048" placeholder="https://mjl.clarivate.com/...">
                    @error('indexing_links.wos', 'reputableJournal')<small
                    class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="manager-field">
                    <label for="rj-copernicus">Copernicus</label>
                    <input id="rj-copernicus" type="url" name="indexing_links[copernicus]"
                        value="{{ old('indexing_links.copernicus') }}" maxlength="2048"
                        placeholder="https://journals.indexcopernicus.com/...">
                    @error('indexing_links.copernicus', 'reputableJournal')<small
                    class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="manager-field">
                    <label for="rj-others">Others</label>
                    <input id="rj-others" type="url" name="indexing_links[others]"
                        value="{{ old('indexing_links.others') }}" maxlength="2048" placeholder="https://...">
                    @error('indexing_links.others', 'reputableJournal')<small
                    class="field-error">{{ $message }}</small>@enderror
                </div>
            </div>
        </fieldset>
        <div class="manager-grid-2">
            <div class="manager-field">
                <label for="rj-journal-url">Link Jurnal (Button Link Jurnal)</label>
                <input id="rj-journal-url" type="url" name="journal_url" value="{{ old('journal_url') }}"
                    maxlength="2048" placeholder="https://...">
                @error('journal_url', 'reputableJournal')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="manager-field">
                <label for="rj-ojs-url">Link Current Jurnal (Button Current Jurnal)</label>
                <input id="rj-ojs-url" type="url" name="ojs_url" value="{{ old('ojs_url') }}" maxlength="2048"
                    placeholder="https://ojs.../issue/current">
                @error('ojs_url', 'reputableJournal')<small class="field-error">{{ $message }}</small>@enderror
            </div>
        </div>
        <div class="manager-field">
            <label for="rj-cover">Unggah Cover Jurnal</label>
            <input id="rj-cover" type="file" name="cover" accept="image/jpeg,image/png,image/webp">
            <small class="field-hint">Format gambar (JPEG/PNG/WEBP), maksimal 4 MB.</small>
            @error('cover', 'reputableJournal')<small class="field-error">{{ $message }}</small>@enderror
        </div>
        <div class="manager-field">
            <label for="rj-description">Deskripsi Jurnal <span class="required-mark">*</span></label>
            <textarea id="rj-description" name="description" rows="4" required maxlength="10000"
                placeholder="Tuliskan deskripsi singkat mengenai ruang lingkup dan fokus jurnal">{{ old('description') }}</textarea>
            @error('description', 'reputableJournal')<small class="field-error">{{ $message }}</small>@enderror
        </div>
        <div class="manager-form-actions">
            <button type="button" class="button button-outline" id="cancel-reputable-form">Batal</button>
            <button type="submit" class="button button-blue">Ajukan Jurnal</button>
        </div>
    </form>
</dialog>
