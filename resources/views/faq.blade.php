@extends('layouts.app')

@section('title', 'FAQ (Pertanyaan Umum) | Denpasar Institute')

@section('content')
<section class="faq-hero">
  <div class="faq-hero-inner">
    <span class="faq-eyebrow"><i class="fas fa-circle-question"></i> Pusat Bantuan</span>
    <h1>Frequently Asked Questions (FAQ)</h1>
    <p>Temukan jawaban cepat seputar Denpasar Institute, program divisi, pendaftaran peserta, keanggotaan Konsultan &amp; GRCS Club, kemitraan, serta publikasi E-Journal.</p>
  </div>
</section>

<section class="faq-main">
  <div class="faq-container">
    @php
      $dbFaqs = collect();
      try {
        if (\Illuminate\Support\Facades\Schema::hasTable('faqs')) {
          $dbFaqs = \App\Models\Faq::active()->ordered()->get();
        }
      } catch (\Throwable $e) {
        $dbFaqs = collect();
      }

      if ($dbFaqs->isNotEmpty()) {
        $faqGroups = $dbFaqs->groupBy('category')->map(function ($items, $category) {
          return [
            'title' => $category,
            'icon'  => $items->first()->category_icon ?: \App\Models\Faq::iconForCategory($category),
            'items' => $items->map(fn ($f) => ['q' => $f->question, 'a' => $f->answer])->values()->all(),
          ];
        })->values()->all();
      } else {
        $faqGroups = [
          [
            'title' => 'Tentang Denpasar Institute',
            'icon'  => 'fas fa-building-columns',
            'items' => [
              [
                'q' => 'Apa itu Denpasar Institute?',
                'a' => 'Denpasar Institute adalah Lembaga Riset dan Pengembangan Sumber Daya Manusia (SDM) yang berlokasi di Denpasar, Bali. Kami menyelenggarakan program penelitian, publikasi ilmiah, pelatihan, vokasi &amp; sertifikasi, konsultasi, serta kerja sama nasional maupun internasional.'
              ],
              [
                'q' => 'Ada berapa divisi layanan di Denpasar Institute?',
                'a' => 'Denpasar Institute memiliki 9 divisi utama: Divisi Riset dan Inovasi, Publikasi dan HKI, Pengembangan SDM, Vokasi dan Sertifikasi, Sains Data dan TI, Bahasa Seni dan Budaya, Kerja Sama dan Hubungan Internasional, Konsultan, serta Karir dan Kewirausahaan.'
              ],
              [
                'q' => 'Di mana lokasi kantor dan bagaimana cara menghubungi Denpasar Institute?',
                'a' => 'Kantor kami berlokasi di Denpasar, Bali, Indonesia. Anda dapat menghubungi kami melalui email resmi partners@denpasarinstitute.com atau WhatsApp Sekretariat di +62 823-2132-7880 / +62 851-1311-9963.'
              ],
            ],
          ],
          [
            'title' => 'Program & Pendaftaran (Admission)',
            'icon'  => 'fas fa-graduation-cap',
            'items' => [
              [
                'q' => 'Bagaimana cara mendaftar program pelatihan atau sertifikasi?',
                'a' => 'Anda dapat mendaftar secara online melalui halaman <a href="/admission" class="faq-link">Formulir Pendaftaran (Admission)</a>. Pilih divisi dan program yang diminati, lengkapi data diri, dan lakukan konfirmasi pembayaran sesuai petunjuk.'
              ],
              [
                'q' => 'Apakah peserta mendapatkan sertifikat resmi setelah menyelesaikan program?',
                'a' => 'Ya. Setiap peserta yang menyelesaikan program pelatihan akan menerima sertifikat resmi dari Denpasar Institute. Khusus untuk program sertifikasi kompetensi, uji kompetensi dilaksanakan bekerja sama dengan LSP terlisensi BNSP.'
              ],
              [
                'q' => 'Apakah program tersedia secara online maupun offline?',
                'a' => 'Ya, program kami tersedia dalam format tatap muka (offline di Denpasar maupun in-house di instansi mitra), daring (online interaktif), serta hybrid sesuai kebutuhan peserta dan institusi.'
              ],
            ],
          ],
          [
            'title' => 'Konsultan, GRCS Club & Kemitraan',
            'icon'  => 'fas fa-handshake',
            'items' => [
              [
                'q' => 'Bagaimana cara bergabung sebagai Konsultan atau anggota GRCS Club?',
                'a' => 'Akademisi, peneliti, maupun praktisi dapat mendaftar melalui halaman <a href="/konsultan" class="faq-link">Konsultan</a> atau <a href="/grcs-club" class="faq-link">GRCS Club</a>. Setelah mengisi formulir dan lolos verifikasi, anggota akan memperoleh kartu keanggotaan (e-card) serta akses ke jejaring riset dan kolaborasi.'
              ],
              [
                'q' => 'Bagaimana instansi/kampus dapat menjalin kerja sama (Partners) dengan Denpasar Institute?',
                'a' => 'Institusi pendidikan, pemerintah, maupun dunia usaha dapat mengajukan proposal atau diskusi kemitraan melalui halaman <a href="/partner-with-di" class="faq-link">Partners</a> untuk penyusunan MoU/MoA, riset bersama, pelatihan in-house, maupun penyelenggaraan konferensi.'
              ],
              [
                'q' => 'Bagaimana cara mengakses dan mengirimkan naskah ke E-Journal Denpasar Institute?',
                'a' => 'Anda dapat langsung mengakses portal publikasi ilmiah kami melalui menu <a href="/ejournal" class="faq-link">E-Journal</a> untuk melihat daftar jurnal, panduan penulisan, serta proses submit artikel ilmiah.'
              ],
            ],
          ],
        ];
      }
    @endphp

    @foreach($faqGroups as $gIdx => $group)
      <div class="faq-group">
        <h2 class="faq-group-title">
          <span class="faq-group-icon"><i class="{{ $group['icon'] }}"></i></span>
          {{ $group['title'] }}
        </h2>
        <div class="faq-list">
          @foreach($group['items'] as $iIdx => $item)
            <div class="faq-item {{ $gIdx === 0 && $iIdx === 0 ? 'is-open' : '' }}">
              <button type="button" class="faq-question" onclick="toggleFaqItem(this)" aria-expanded="{{ $gIdx === 0 && $iIdx === 0 ? 'true' : 'false' }}">
                <span>{{ $item['q'] }}</span>
                <i class="fas fa-chevron-down faq-chevron"></i>
              </button>
              <div class="faq-answer">
                <div class="faq-answer-inner">
                  {!! $item['a'] !!}
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    @endforeach

    <div class="faq-cta-box">
      <div>
        <h3>Masih punya pertanyaan lain?</h3>
        <p>Tim Sekretariat Denpasar Institute siap membantu Anda mendapatkan informasi lengkap terkait program dan kerja sama.</p>
      </div>
      <div class="faq-cta-actions">
        <a href="https://wa.me/6282321327880" target="_blank" rel="noopener noreferrer" class="faq-btn-wa">
          <i class="fab fa-whatsapp"></i> Chat WhatsApp
        </a>
        <a href="{{ route('admission.create') }}" class="faq-btn-primary">
          <i class="fas fa-file-signature"></i> Daftar Program
        </a>
      </div>
    </div>
  </div>
</section>
@endsection

@push('styles')
<style>
  .faq-hero {
    background: linear-gradient(135deg, #990000 0%, #cc0000 55%, #b30000 100%);
    color: #fff;
    padding: 185px 20px 68px;
    text-align: center;
  }
  @media (max-width: 991px) {
    .faq-hero {
      padding: 135px 20px 56px;
    }
  }
  @media (max-width: 768px) {
    .faq-hero {
      padding: 72px 20px 48px;
    }
  }
  .faq-hero-inner {
    max-width: 780px;
    margin: 0 auto;
  }
  .faq-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.16);
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 600;
    letter-spacing: 0.4px;
    margin-bottom: 16px;
  }
  .faq-hero h1 {
    font-size: clamp(1.85rem, 3.6vw, 2.6rem);
    font-weight: 800;
    margin: 0 0 12px;
    line-height: 1.2;
  }
  .faq-hero p {
    font-size: 1rem;
    opacity: 0.94;
    line-height: 1.65;
    margin: 0;
  }
  .faq-main {
    background: #f8fafc;
    padding: 56px 20px 80px;
  }
  .faq-container {
    max-width: 900px;
    margin: 0 auto;
  }
  .faq-group {
    margin-bottom: 36px;
  }
  .faq-group-title {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 1.2rem;
    font-weight: 700;
    color: #111827;
    margin: 0 0 16px;
  }
  .faq-group-icon {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: #fff1f2;
    color: #cc0000;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
  }
  .faq-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  .faq-item {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    overflow: hidden;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
  }
  .faq-item.is-open {
    border-color: #cc0000;
    box-shadow: 0 6px 20px rgba(204, 0, 0, 0.08);
  }
  .faq-question {
    width: 100%;
    text-align: left;
    background: transparent;
    border: none;
    padding: 18px 22px;
    font-family: inherit;
    font-size: 0.98rem;
    font-weight: 600;
    color: #111827;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    cursor: pointer;
  }
  .faq-question:hover {
    color: #cc0000;
  }
  .faq-chevron {
    font-size: 0.82rem;
    color: #6b7280;
    transition: transform 0.25s ease, color 0.25s ease;
    flex-shrink: 0;
  }
  .faq-item.is-open .faq-chevron {
    transform: rotate(180deg);
    color: #cc0000;
  }
  .faq-answer {
    display: grid;
    grid-template-rows: 0fr;
    transition: grid-template-rows 0.25s ease;
  }
  .faq-item.is-open .faq-answer {
    grid-template-rows: 1fr;
  }
  .faq-answer-inner {
    overflow: hidden;
    padding: 0 22px;
    color: #4b5563;
    font-size: 0.94rem;
    line-height: 1.7;
  }
  .faq-item.is-open .faq-answer-inner {
    padding: 0 22px 18px;
  }
  .faq-link {
    color: #cc0000;
    font-weight: 600;
    text-decoration: underline;
  }
  .faq-cta-box {
    margin-top: 44px;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-left: 4px solid #cc0000;
    border-radius: 12px;
    padding: 28px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
  }
  .faq-cta-box h3 {
    margin: 0 0 6px;
    font-size: 1.15rem;
    font-weight: 700;
    color: #111827;
  }
  .faq-cta-box p {
    margin: 0;
    font-size: 0.92rem;
    color: #4b5563;
  }
  .faq-cta-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
  }
  .faq-btn-wa, .faq-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none;
    transition: transform 0.15s ease, opacity 0.15s ease;
  }
  .faq-btn-wa {
    background: #16a34a;
    color: #fff;
  }
  .faq-btn-primary {
    background: #cc0000;
    color: #fff;
  }
  .faq-btn-wa:hover, .faq-btn-primary:hover {
    opacity: 0.92;
    transform: translateY(-1px);
  }
</style>
@endpush

@push('scripts')
<script>
function toggleFaqItem(btn) {
  var item = btn.closest('.faq-item');
  if (!item) return;
  var isOpen = item.classList.toggle('is-open');
  btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
}
</script>
@endpush
