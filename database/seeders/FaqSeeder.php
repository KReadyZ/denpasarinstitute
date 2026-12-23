<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'category'      => 'Tentang Denpasar Institute',
                'category_icon' => 'fas fa-building-columns',
                'question'      => 'Apa itu Denpasar Institute?',
                'answer'        => 'Denpasar Institute adalah Lembaga Riset dan Pengembangan Sumber Daya Manusia (SDM) yang berlokasi di Denpasar, Bali. Kami menyelenggarakan program penelitian, publikasi ilmiah, pelatihan, vokasi &amp; sertifikasi, konsultasi, serta kerja sama nasional maupun internasional.',
                'order'         => 1,
            ],
            [
                'category'      => 'Tentang Denpasar Institute',
                'category_icon' => 'fas fa-building-columns',
                'question'      => 'Ada berapa divisi layanan di Denpasar Institute?',
                'answer'        => 'Denpasar Institute memiliki 9 divisi utama: Divisi Riset dan Inovasi, Publikasi dan HKI, Pengembangan SDM, Vokasi dan Sertifikasi, Sains Data dan TI, Bahasa Seni dan Budaya, Kerja Sama dan Hubungan Internasional, Konsultan, serta Karir dan Kewirausahaan.',
                'order'         => 2,
            ],
            [
                'category'      => 'Tentang Denpasar Institute',
                'category_icon' => 'fas fa-building-columns',
                'question'      => 'Di mana lokasi kantor dan bagaimana cara menghubungi Denpasar Institute?',
                'answer'        => 'Kantor kami berlokasi di Denpasar, Bali, Indonesia. Anda dapat menghubungi kami melalui email resmi partners@denpasarinstitute.com atau WhatsApp Sekretariat di +62 823-2132-7880 / +62 851-1311-9963.',
                'order'         => 3,
            ],
            [
                'category'      => 'Program & Pendaftaran (Admission)',
                'category_icon' => 'fas fa-graduation-cap',
                'question'      => 'Bagaimana cara mendaftar program pelatihan atau sertifikasi?',
                'answer'        => 'Anda dapat mendaftar secara online melalui halaman <a href="/admission" class="faq-link">Formulir Pendaftaran (Admission)</a>. Pilih divisi dan program yang diminati, lengkapi data diri, dan lakukan konfirmasi pembayaran sesuai petunjuk.',
                'order'         => 4,
            ],
            [
                'category'      => 'Program & Pendaftaran (Admission)',
                'category_icon' => 'fas fa-graduation-cap',
                'question'      => 'Apakah peserta mendapatkan sertifikat resmi setelah menyelesaikan program?',
                'answer'        => 'Ya. Setiap peserta yang menyelesaikan program pelatihan akan menerima sertifikat resmi dari Denpasar Institute. Khusus untuk program sertifikasi kompetensi, uji kompetensi dilaksanakan bekerja sama dengan LSP terlisensi BNSP.',
                'order'         => 5,
            ],
            [
                'category'      => 'Program & Pendaftaran (Admission)',
                'category_icon' => 'fas fa-graduation-cap',
                'question'      => 'Apakah program tersedia secara online maupun offline?',
                'answer'        => 'Ya, program kami tersedia dalam format tatap muka (offline di Denpasar maupun in-house di instansi mitra), daring (online interaktif), serta hybrid sesuai kebutuhan peserta dan institusi.',
                'order'         => 6,
            ],
            [
                'category'      => 'Konsultan, GRCS Club & Kemitraan',
                'category_icon' => 'fas fa-handshake',
                'question'      => 'Bagaimana cara bergabung sebagai Konsultan atau anggota GRCS Club?',
                'answer'        => 'Akademisi, peneliti, maupun praktisi dapat mendaftar melalui halaman <a href="/konsultan" class="faq-link">Konsultan</a> atau <a href="/grcs-club" class="faq-link">GRCS Club</a>. Setelah mengisi formulir dan lolos verifikasi, anggota akan memperoleh kartu keanggotaan (e-card) serta akses ke jejaring riset dan kolaborasi.',
                'order'         => 7,
            ],
            [
                'category'      => 'Konsultan, GRCS Club & Kemitraan',
                'category_icon' => 'fas fa-handshake',
                'question'      => 'Bagaimana instansi/kampus dapat menjalin kerja sama (Partners) dengan Denpasar Institute?',
                'answer'        => 'Institusi pendidikan, pemerintah, maupun dunia usaha dapat mengajukan proposal atau diskusi kemitraan melalui halaman <a href="/partner-with-di" class="faq-link">Partners</a> untuk penyusunan MoU/MoA, riset bersama, pelatihan in-house, maupun penyelenggaraan konferensi.',
                'order'         => 8,
            ],
            [
                'category'      => 'Konsultan, GRCS Club & Kemitraan',
                'category_icon' => 'fas fa-handshake',
                'question'      => 'Bagaimana cara mengakses dan mengirimkan naskah ke E-Journal Denpasar Institute?',
                'answer'        => 'Anda dapat langsung mengakses portal publikasi ilmiah kami melalui menu <a href="/ejournal" class="faq-link">E-Journal</a> untuk melihat daftar jurnal, panduan penulisan, serta proses submit artikel ilmiah.',
                'order'         => 9,
            ],
        ];

        foreach ($items as $item) {
            Faq::updateOrCreate(
                ['question' => $item['question']],
                array_merge($item, ['is_active' => true])
            );
        }
    }
}
