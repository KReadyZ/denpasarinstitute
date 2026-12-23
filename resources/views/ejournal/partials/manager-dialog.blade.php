<dialog id="manager-dialog" class="manager-dialog"
    data-open-on-load="{{ $errors->managerApplication->any() ? 'true' : 'false' }}"
    aria-labelledby="manager-dialog-title">
    <button type="button" class="dialog-close" id="close-manager-form" aria-label="Tutup form pengelola">×</button>
    <div class="manager-dialog-header">
        <h2 id="manager-dialog-title">Form Pendaftaran Sebagai Manajer, Editor, dan/atau Reviewer</h2>
        <p class="manager-dialog-subtitle">Lengkapi data di bawah ini untuk mendaftar sebagai pengelola, editor,
            atau reviewer jurnal.</p>
    </div>
    @if ($errors->managerApplication->any())
        <div class="manager-alert manager-alert-error" role="alert">
            <strong>Mohon periksa kembali isian berikut:</strong>
            <ul>
                @foreach ($errors->managerApplication->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form class="manager-form" action="{{ route('ejournal.manager-applications.store') }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        <div class="manager-field">
            <label for="mf-full-name">Nama Lengkap dengan Gelar <span class="required-mark">*</span></label>
            <input id="mf-full-name" type="text" name="full_name" value="{{ old('full_name') }}" required
                maxlength="255" placeholder="Contoh: Dr. I Wayan Contoh, S.Kom., M.Kom.">
            @error('full_name', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
        </div>
        <div class="manager-grid-2">
            <div class="manager-field">
                <label for="mf-whatsapp">HP/ Whatsapp <span class="required-mark">*</span></label>
                <input id="mf-whatsapp" type="text" name="whatsapp" value="{{ old('whatsapp') }}" required
                    maxlength="50" placeholder="Contoh: 081234567890">
                @error('whatsapp', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="manager-field">
                <label for="mf-email">Email</label>
                <input id="mf-email" type="email" name="email" value="{{ old('email') }}" maxlength="255"
                    placeholder="nama@institusi.ac.id">
                @error('email', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
            </div>
        </div>
        <div class="manager-grid-2">
            <div class="manager-field">
                <label for="mf-affiliation">Afiliasi/Institusi</label>
                <input id="mf-affiliation" type="text" name="affiliation" value="{{ old('affiliation') }}"
                    maxlength="255" placeholder="Nama universitas / lembaga">
                @error('affiliation', 'managerApplication')<small
                class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="manager-field">
                <label for="mf-field-of-study">Bidang Ilmu</label>
                <input id="mf-field-of-study" type="text" name="field_of_study" value="{{ old('field_of_study') }}"
                    maxlength="255" placeholder="Contoh: Ekonomi, Pariwisata, Informatika">
                @error('field_of_study', 'managerApplication')<small
                class="field-error">{{ $message }}</small>@enderror
            </div>
        </div>
        <div class="manager-field">
            <label for="mf-address">Alamat</label>
            <textarea id="mf-address" name="address" rows="2" maxlength="1000"
                placeholder="Alamat lengkap">{{ old('address') }}</textarea>
            @error('address', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
        </div>
        <fieldset class="manager-field">
            <legend>Memiliki Pengalaman sebagai Editor atau Reviewer</legend>
            <div class="choice-row">
                <label class="choice-item"><input type="radio" name="has_editorial_experience" value="1"
                        @checked(old('has_editorial_experience') === '1')><span>Ya</span></label>
                <label class="choice-item"><input type="radio" name="has_editorial_experience" value="0"
                        @checked(old('has_editorial_experience') === '0')><span>Tidak</span></label>
            </div>
            @error('has_editorial_experience', 'managerApplication')<small
            class="field-error">{{ $message }}</small>@enderror
        </fieldset>
        <fieldset class="manager-field">
            <legend>Daftar Sebagai (boleh pilih lebih dari satu)</legend>
            <div class="choice-grid">
                @foreach (\App\Models\Ejournal\EjournalManagerApplication::ROLE_OPTIONS as $roleOption)
                    <label class="choice-item">
                        <input type="checkbox" name="roles[]" value="{{ $roleOption }}" @checked(in_array($roleOption, old('roles', []), true))>
                        <span>{{ $roleOption }}</span>
                    </label>
                @endforeach
            </div>
            @error('roles', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
            @error('roles.*', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
        </fieldset>
        <fieldset class="manager-field">
            <legend>Daftar pada Jurnal (boleh pilih lebih dari satu)</legend>
            <div class="choice-list">
                @forelse ($formJournals as $formJournal)
                    <label class="choice-item">
                        <input type="checkbox" name="journals[]" value="{{ $formJournal->id }}"
                            @checked(in_array((string) $formJournal->id, array_map('strval', old('journals', [])), true))>
                        <span>{{ $loop->iteration }}.
                            {{ \App\Models\Ejournal\EjournalManagerApplication::formatJournalOption($formJournal) }}</span>
                    </label>
                @empty
                    <p class="field-hint">Belum ada jurnal yang tersedia.</p>
                @endforelse
            </div>
            @error('journals', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
            @error('journals.*', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
        </fieldset>
        <div class="manager-field">
            <label for="mf-short-profile">Tuliskan Profil Singkat <span class="field-hint-inline">(contoh profil
                    singkat bisa dilihat di <a
                        href="{{ \App\Models\Ejournal\EjournalManagerApplication::PROFILE_EXAMPLE_URL }}" target="_blank"
                        rel="noopener noreferrer">www.konsultan.denpasarinstitute.com</a>):</span></label>
            <textarea id="mf-short-profile" name="short_profile" rows="3" maxlength="5000"
                placeholder="Tuliskan profil singkat Anda">{{ old('short_profile') }}</textarea>
            @error('short_profile', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
        </div>
        <div class="manager-field">
            <label for="mf-photo">Unggah Foto Setengah Badan untuk dimuat di web Jurnal Denpasar Institute (JPEG
                Max. 9 MB)</label>
            <input id="mf-photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
            <small class="field-hint">Format gambar (JPEG/PNG/WEBP), maksimal 9 MB.</small>
            @error('photo', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
        </div>
        <div class="manager-grid-2">
            <div class="manager-field">
                <label for="mf-orcid">ORCID ID</label>
                <input id="mf-orcid" type="text" name="orcid_id" value="{{ old('orcid_id') }}" maxlength="100"
                    placeholder="Contoh: 0000-0002-1825-0097">
                @error('orcid_id', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="manager-field">
                <label for="mf-sinta">SINTA ID</label>
                <input id="mf-sinta" type="text" name="sinta_id" value="{{ old('sinta_id') }}" maxlength="100"
                    placeholder="Masukkan SINTA ID">
                @error('sinta_id', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="manager-field">
                <label for="mf-scopus">SCOPUS ID</label>
                <input id="mf-scopus" type="text" name="scopus_id" value="{{ old('scopus_id') }}" maxlength="100"
                    placeholder="Masukkan SCOPUS ID">
                @error('scopus_id', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="manager-field">
                <label for="mf-scholar">Google Scholar ID</label>
                <input id="mf-scholar" type="text" name="google_scholar_id" value="{{ old('google_scholar_id') }}"
                    maxlength="100" placeholder="Masukkan Google Scholar ID">
                @error('google_scholar_id', 'managerApplication')<small
                class="field-error">{{ $message }}</small>@enderror
            </div>
        </div>
        <fieldset class="manager-field">
            <legend>Saya bersedia menjadi anggota tim editors dan/atau reviewers. Foto &amp; Profil singkat diri
                saya boleh dicantumkan di website Denpasar Institute. <span class="required-mark">*</span></legend>
            <div class="choice-row">
                <label class="choice-item"><input type="radio" name="willing_to_be_listed" value="1" required
                        @checked(old('willing_to_be_listed') === '1')><span>Ya</span></label>
                <label class="choice-item"><input type="radio" name="willing_to_be_listed" value="0" required
                        @checked(old('willing_to_be_listed') === '0')><span>Tidak</span></label>
            </div>
            @error('willing_to_be_listed', 'managerApplication')<small
            class="field-error">{{ $message }}</small>@enderror
        </fieldset>
        <div class="manager-field">
            <label for="mf-statement">Unggah Surat Pernyataan</label>
            <small class="field-hint">Template tersedia: <a
                    href="{{ \App\Models\Ejournal\EjournalManagerApplication::STATEMENT_TEMPLATE_URL }}" target="_blank"
                    rel="noopener noreferrer">Unduh template surat pernyataan (Google Docs)</a></small>
            <input id="mf-statement" type="file" name="statement_letter" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
            <small class="field-hint">Maksimal 10 MB (PDF/DOC/DOCX/Gambar).</small>
            @error('statement_letter', 'managerApplication')<small
            class="field-error">{{ $message }}</small>@enderror
        </div>
        <div class="manager-field">
            <label for="mf-cv">Unggah CV</label>
            <input id="mf-cv" type="file" name="cv" accept=".pdf,.doc,.docx">
            <small class="field-hint">Maksimal 10 MB (PDF/DOC/DOCX).</small>
            @error('cv', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
        </div>
        <div class="manager-form-actions">
            <button type="button" class="button button-outline" id="cancel-manager-form">Batal</button>
            <button type="submit" class="button button-blue">Daftar sebagai Pengelola</button>
        </div>
    </form>
</dialog>
