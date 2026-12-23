<dialog id="book-dialog" class="manager-dialog"
    data-open-on-load="{{ $errors->bookSubmission->any() ? 'true' : 'false' }}"
    aria-labelledby="book-dialog-title">
    <button type="button" class="dialog-close" id="close-book-form" aria-label="Tutup form katalog">×</button>
    <div class="manager-dialog-header">
        <h2 id="book-dialog-title">Form Pengajuan Katalog Buku</h2>
        <p class="manager-dialog-subtitle">Lengkapi data karya di bawah ini untuk diajukan dan ditinjau oleh admin sebelum ditampilkan di katalog {{ $settings->site_name }}.</p>
    </div>
    @if ($errors->bookSubmission->any())
        <div class="manager-alert manager-alert-error" role="alert">
            <strong>Mohon periksa kembali isian berikut:</strong>
            <ul>
                @foreach ($errors->bookSubmission->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form class="manager-form" action="{{ route('ejournal.books.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="manager-grid-2">
            <div class="manager-field">
                <label for="bk-title">Judul Buku / Karya <span class="required-mark">*</span></label>
                <input id="bk-title" type="text" name="title" value="{{ old('title') }}" required maxlength="255" placeholder="Masukkan judul lengkap buku atau karya">
                @error('title', 'bookSubmission')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="manager-field">
                <label for="bk-category">Kategori Terbitan</label>
                <select id="bk-category" name="category">
                    @foreach (['Buku Referensi', 'Buku Monograf', 'Buku Ajar', 'Buku Teks', 'Karya Fiksi', 'Prosiding', 'Buku Ilmiah'] as $catOpt)
                        <option value="{{ $catOpt }}" @selected(old('category', 'Buku Referensi') === $catOpt)>{{ $catOpt }}</option>
                    @endforeach
                </select>
                @error('category', 'bookSubmission')<small class="field-error">{{ $message }}</small>@enderror
            </div>
        </div>
        <div class="manager-field">
            <label for="bk-proceeding-title">Judul Prosiding</label>
            <input id="bk-proceeding-title" type="text" name="proceeding_title" value="{{ old('proceeding_title') }}" maxlength="255" placeholder="Opsional (isi jika merupakan prosiding)">
        </div>
        <div class="manager-grid-2">
            <div class="manager-field">
                <label for="bk-seminar-title">Judul Seminar / Konferensi</label>
                <input id="bk-seminar-title" type="text" name="seminar_title" value="{{ old('seminar_title') }}" maxlength="255" placeholder="Judul seminar / konferensi (opsional)">
            </div>
            <div class="manager-field">
                <label for="bk-seminar-abbr">Singkatan Seminar / Konferensi</label>
                <input id="bk-seminar-abbr" type="text" name="seminar_abbr" value="{{ old('seminar_abbr') }}" maxlength="120" placeholder="Singkatan seminar / konferensi (opsional)">
            </div>
        </div>
        <div class="manager-grid-2">
            <div class="manager-field">
                <label for="bk-editor">Editor</label>
                <input id="bk-editor" type="text" name="editor" value="{{ old('editor') }}" maxlength="500" placeholder="Nama editor">
            </div>
            <div class="manager-field">
                <label for="bk-authors">Penulis <span class="required-mark">*</span></label>
                <input id="bk-authors" type="text" name="authors" value="{{ old('authors') }}" required maxlength="1000" placeholder="Nama lengkap penulis">
                @error('authors', 'bookSubmission')<small class="field-error">{{ $message }}</small>@enderror
            </div>
        </div>
        <div class="manager-grid-2">
            <div class="manager-field">
                <label for="bk-publisher">Penerbit</label>
                <input id="bk-publisher" type="text" name="publisher" value="{{ old('publisher', $settings->site_name) }}" maxlength="255" placeholder="Nama penerbit">
            </div>
            <div class="manager-field">
                <label for="bk-organizer">Lembaga Penyelenggara</label>
                <input id="bk-organizer" type="text" name="organizer" value="{{ old('organizer') }}" maxlength="255" placeholder="Nama lembaga penyelenggara">
            </div>
        </div>
        <div class="manager-grid-2">
            <div class="manager-field">
                <label for="bk-isbn">ISBN</label>
                <input id="bk-isbn" type="text" name="isbn" value="{{ old('isbn') }}" maxlength="120" placeholder="Contoh: 978-623-...">
            </div>
            <div class="manager-field">
                <label for="bk-issn">ISSN</label>
                <input id="bk-issn" type="text" name="issn" value="{{ old('issn') }}" maxlength="120" placeholder="Contoh: 2715-...">
            </div>
        </div>
        <div class="manager-grid-2">
            <div class="manager-field">
                <label for="bk-size">Ukuran</label>
                <input id="bk-size" type="text" name="size" value="{{ old('size') }}" maxlength="120" placeholder="Contoh: 15,5 cm x 23 cm">
            </div>
            <div class="manager-field">
                <label for="bk-pages">Jumlah Halaman</label>
                <input id="bk-pages" type="text" name="pages" value="{{ old('pages') }}" maxlength="60" placeholder="Contoh: xii + 210 halaman">
            </div>
        </div>
        <div class="manager-field">
            <label for="bk-published-at">Bulan &amp; Tahun Terbit</label>
            <input id="bk-published-at" type="text" name="published_at" value="{{ old('published_at') }}" maxlength="120" placeholder="Contoh: Desember 2026">
        </div>
        <div class="manager-field">
            <label for="bk-description">Deskripsi <span class="required-mark">*</span></label>
            <textarea id="bk-description" name="description" class="summernote-public" rows="4" required maxlength="20000" placeholder="Tuliskan deskripsi singkat mengenai isi buku atau karya">{{ old('description') }}</textarea>
            @error('description', 'bookSubmission')<small class="field-error">{{ $message }}</small>@enderror
        </div>
        <div class="manager-grid-2">
            <div class="manager-field">
                <label for="bk-price">Harga <span class="required-mark">*</span></label>
                <input id="bk-price" type="text" name="price" value="{{ old('price') }}" required maxlength="100" placeholder="Contoh: 115000 atau Gratis">
                <small class="field-hint">Catatan : Tuliskan Gratis jika Karya ini disumbangkan</small>
                @error('price', 'bookSubmission')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="manager-field">
                <label for="bk-discount-price">Harga Diskon</label>
                <input id="bk-discount-price" type="text" name="discount_price" value="{{ old('discount_price') }}" maxlength="100" placeholder="Contoh: 95000">
                <small class="field-hint">Catatan : Kosongkan jika Program ini tidak ada Diskon</small>
            </div>
        </div>
        <fieldset class="manager-field">
            <legend>Informasi Penjual / Penyedia</legend>
            <div class="manager-grid-2">
                <div class="manager-field">
                    <label for="bk-seller-name">Penjual/Penyedia <span class="required-mark">*</span></label>
                    <input id="bk-seller-name" type="text" name="seller_name" value="{{ old('seller_name') }}" required maxlength="255" placeholder="Nama lengkap penjual / penyedia">
                    @error('seller_name', 'bookSubmission')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="manager-field">
                    <label for="bk-seller-wa">No WA <span class="required-mark">*</span></label>
                    <input id="bk-seller-wa" type="text" name="seller_wa" value="{{ old('seller_wa') }}" required maxlength="60" placeholder="Contoh: 081234567890">
                    @error('seller_wa', 'bookSubmission')<small class="field-error">{{ $message }}</small>@enderror
                </div>
            </div>
            <div class="manager-field">
                <label for="bk-seller-address">Alamat</label>
                <textarea id="bk-seller-address" name="seller_address" rows="2" maxlength="1000" placeholder="Alamat lengkap">{{ old('seller_address') }}</textarea>
            </div>
            <div class="manager-grid-2">
                <div class="manager-field">
                    <label for="bk-seller-ktp">No KTP</label>
                    <input id="bk-seller-ktp" type="text" name="seller_ktp" value="{{ old('seller_ktp') }}" maxlength="60" placeholder="Nomor induk kependudukan (NIK)">
                </div>
                <div class="manager-field">
                    <label for="bk-seller-bank">Nama Bank</label>
                    <input id="bk-seller-bank" type="text" name="seller_bank_name" value="{{ old('seller_bank_name') }}" maxlength="120" placeholder="Contoh: BCA / BRI / Mandiri / BPD Bali">
                </div>
            </div>
            <div class="manager-field">
                <label for="bk-seller-account">Nomer Rekening</label>
                <input id="bk-seller-account" type="text" name="seller_bank_account" value="{{ old('seller_bank_account') }}" maxlength="120" placeholder="Nomor rekening bank">
            </div>
        </fieldset>
        <div class="manager-grid-2">
            <div class="manager-field">
                <label for="bk-cover-front">Cover Depan</label>
                <input id="bk-cover-front" type="file" name="cover_front" accept="image/jpeg,image/png,image/webp">
                <small class="field-hint">note: ukuran gambar 350x500 pixel. (recommended)</small>
                @error('cover_front', 'bookSubmission')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="manager-field">
                <label for="bk-cover-back">Cover Belakang</label>
                <input id="bk-cover-back" type="file" name="cover_back" accept="image/jpeg,image/png,image/webp">
                <small class="field-hint">note: ukuran gambar 350x500 pixel. (recommended)</small>
                @error('cover_back', 'bookSubmission')<small class="field-error">{{ $message }}</small>@enderror
            </div>
        </div>
        <div class="manager-field">
            <label for="bk-toc-file">Daftar Isi (Upload File PDF/DOC/Gambar)</label>
            <input id="bk-toc-file" type="file" name="table_of_contents_file" accept=".pdf,.doc,.docx,image/jpeg,image/png,image/webp">
            <small class="field-hint">Opsional — atau tuliskan daftar isi langsung pada kolom di bawah ini.</small>
        </div>
        <div class="manager-field">
            <label for="bk-toc-text">Daftar Isi (Teks)</label>
            <textarea id="bk-toc-text" name="table_of_contents" class="summernote-public" rows="3" maxlength="20000" placeholder="Tuliskan ringkasan daftar isi (opsional)">{{ old('table_of_contents') }}</textarea>
        </div>
        <div class="manager-form-actions">
            <button type="button" class="button button-outline" id="cancel-book-form">Batal</button>
            <button type="submit" class="button button-blue">Kirim Pengajuan Katalog</button>
        </div>
    </form>
</dialog>
