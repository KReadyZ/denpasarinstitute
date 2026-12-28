<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        if (Schema::hasTable('hero_sliders')) {
            $seminarHeroSlides = [
                [
                    'title' => 'Seminar & Workshop Nasional Denpasar Institute',
                    'subtitle' => 'Dokumentasi kegiatan peningkatan kompetensi akademisi, peneliti, dan profesional lintas institusi.',
                    'background_image' => 'image/seminar/hero/seminar_hero_01.jpg',
                    'button_text' => 'Lihat Kegiatan',
                    'button_url' => '/berita',
                    'order' => 11,
                ],
                [
                    'title' => 'Forum Riset & Kolaborasi Ilmiah',
                    'subtitle' => 'Membangun ekosistem riset kolaboratif dan diseminasi ilmu pengetahuan bersama mitra nasional.',
                    'background_image' => 'image/seminar/hero/seminar_hero_02.jpg',
                    'button_text' => 'Jelajahi Divisi',
                    'button_url' => '/#divisi-detail',
                    'order' => 12,
                ],
                [
                    'title' => 'Pelatihan & Pengembangan SDM Unggul',
                    'subtitle' => 'Program capacity building dan sertifikasi kompetensi yang aplikatif dan berdampak nyata.',
                    'background_image' => 'image/seminar/hero/seminar_hero_03.jpg',
                    'button_text' => 'Daftar Program',
                    'button_url' => '/admission',
                    'order' => 13,
                ],
                [
                    'title' => 'Diskusi Panel & Kemitraan Strategis',
                    'subtitle' => 'Menghubungkan akademisi, pemerintah, dan dunia usaha dalam inovasi berkelanjutan.',
                    'background_image' => 'image/seminar/hero/seminar_hero_04.jpg',
                    'button_text' => 'Kemitraan Kami',
                    'button_url' => '/partner-with-di',
                    'order' => 14,
                ],
                [
                    'title' => 'Konferensi & Publikasi Ilmiah Bereputasi',
                    'subtitle' => 'Mendorong publikasi jurnal terakreditasi nasional dan internasional melalui E-Journal DI.',
                    'background_image' => 'image/seminar/hero/seminar_hero_05.jpg',
                    'button_text' => 'Buka E-Journal',
                    'button_url' => '/ejournal',
                    'order' => 15,
                ],
                [
                    'title' => 'Pemberdayaan & Pengabdian Masyarakat',
                    'subtitle' => 'Sinergi nyata Denpasar Institute untuk kemajuan sumber daya manusia di Bali dan Nusantara.',
                    'background_image' => 'image/seminar/hero/seminar_hero_06.jpg',
                    'button_text' => 'Bergabung Bersama Kami',
                    'button_url' => '/grcs-club',
                    'order' => 16,
                ],
                [
                    'title' => 'Sertifikasi Profesi & Vokasi Terapan',
                    'subtitle' => 'Mencetak tenaga profesional siap kerja melalui standar kompetensi nasional dan global.',
                    'background_image' => 'image/seminar/hero/seminar_hero_07.jpg',
                    'button_text' => 'Lihat Program',
                    'button_url' => '/admission',
                    'order' => 17,
                ],
                [
                    'title' => 'Jejaring Konsultan & Pakar Multidisiplin',
                    'subtitle' => 'Pendampingan kebijakan, manajemen, dan transformasi digital berbasis bukti ilmiah.',
                    'background_image' => 'image/seminar/hero/seminar_hero_08.jpg',
                    'button_text' => 'Tim Konsultan',
                    'button_url' => '/konsultan',
                    'order' => 18,
                ],
                [
                    'title' => 'Transforming Ideas into Action',
                    'subtitle' => 'Ruang kolaborasi terbuka bagi akademisi, praktisi, dan institusi mitra di seluruh Indonesia.',
                    'background_image' => 'image/seminar/hero/seminar_hero_09.jpg',
                    'button_text' => 'Hubungi Kami',
                    'button_url' => '/partner-with-di',
                    'order' => 19,
                ],
            ];

            foreach ($seminarHeroSlides as $slide) {
                $exists = DB::table('hero_sliders')
                    ->where('background_image', $slide['background_image'])
                    ->exists();

                if (! $exists) {
                    DB::table('hero_sliders')->insert([
                        'title' => $slide['title'],
                        'subtitle' => $slide['subtitle'],
                        'background_image' => $slide['background_image'],
                        'logo_image' => null,
                        'button_text' => $slide['button_text'],
                        'button_url' => $slide['button_url'],
                        'stats' => null,
                        'order' => $slide['order'],
                        'is_active' => 1,
                        'type' => 'banner',
                        'divisi_name' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }

        if (Schema::hasTable('divisis') && Schema::hasTable('divisi_sections') && Schema::hasColumn('divisi_sections', 'slider_images')) {
            $divisiSeminarMap = [
                'divisi-riset-dan-inovasi' => [
                    'image/seminar/divisi/seminar_div_11_01.jpg',
                    'image/seminar/divisi/seminar_div_11_02.jpg',
                    'image/seminar/divisi/seminar_div_11_03.jpg',
                    'image/seminar/divisi/seminar_div_11_04.jpg',
                ],
                'divisi-publikasi-dan-hki' => [
                    'image/seminar/divisi/seminar_div_12_01.jpg',
                    'image/seminar/divisi/seminar_div_12_02.jpg',
                    'image/seminar/divisi/seminar_div_12_03.jpg',
                    'image/seminar/divisi/seminar_div_12_04.jpg',
                ],
                'divisi-pengembangan-sdm' => [
                    'image/seminar/divisi/seminar_div_13_01.jpg',
                    'image/seminar/divisi/seminar_div_13_02.jpg',
                    'image/seminar/divisi/seminar_div_13_03.jpg',
                    'image/seminar/divisi/seminar_div_13_04.jpg',
                ],
                'divisi-vokasi-dan-sertifikasi' => [
                    'image/seminar/divisi/seminar_div_14_01.jpg',
                    'image/seminar/divisi/seminar_div_14_02.jpg',
                    'image/seminar/divisi/seminar_div_14_03.jpg',
                    'image/seminar/divisi/seminar_div_14_04.jpg',
                ],
                'divisi-sains-data-dan-ti' => [
                    'image/seminar/divisi/seminar_div_15_01.jpg',
                    'image/seminar/divisi/seminar_div_15_02.jpg',
                    'image/seminar/divisi/seminar_div_15_03.jpg',
                    'image/seminar/divisi/seminar_div_15_04.jpg',
                ],
                'divisi-bahasa-seni-dan-budaya' => [
                    'image/seminar/divisi/seminar_div_16_01.jpg',
                    'image/seminar/divisi/seminar_div_16_02.jpg',
                    'image/seminar/divisi/seminar_div_16_03.jpg',
                    'image/seminar/divisi/seminar_div_16_04.jpg',
                ],
                'divisi-kerja-sama-dan-hi' => [
                    'image/seminar/divisi/seminar_div_17_01.jpg',
                    'image/seminar/divisi/seminar_div_17_02.jpg',
                    'image/seminar/divisi/seminar_div_17_03.jpg',
                    'image/seminar/divisi/seminar_div_17_04.jpg',
                ],
                'divisi-konsultan' => [
                    'image/seminar/divisi/seminar_div_18_01.jpg',
                    'image/seminar/divisi/seminar_div_18_02.jpg',
                    'image/seminar/divisi/seminar_div_18_03.jpg',
                    'image/seminar/divisi/seminar_div_18_04.jpg',
                ],
                'divisi-karir-dan-kewirausahaan' => [
                    'image/seminar/divisi/seminar_div_19_01.jpg',
                    'image/seminar/divisi/seminar_div_19_02.jpg',
                    'image/seminar/divisi/seminar_div_19_03.jpg',
                    'image/seminar/divisi/seminar_div_19_04.jpg',
                ],
            ];

            foreach ($divisiSeminarMap as $slug => $seminarImages) {
                $divisi = DB::table('divisis')->where('slug', $slug)->first(['id']);
                if (! $divisi) {
                    continue;
                }

                $section = DB::table('divisi_sections')
                    ->where('divisi_id', $divisi->id)
                    ->whereRaw('LOWER(section_name) LIKE ?', ['%keunggulan%'])
                    ->orderBy('urutan')
                    ->first();

                if (! $section) {
                    continue;
                }

                $existing = [];
                if (! empty($section->slider_images)) {
                    $decoded = json_decode((string) $section->slider_images, true);
                    if (is_array($decoded)) {
                        $existing = array_values(array_filter($decoded, fn ($v) => is_string($v) && trim($v) !== ''));
                    }
                }

                if ($existing === [] && ! empty($section->image)) {
                    $existing[] = (string) $section->image;
                }

                $merged = $existing;
                foreach ($seminarImages as $img) {
                    if (! in_array($img, $merged, true)) {
                        $merged[] = $img;
                    }
                }

                $update = [
                    'slider_images' => json_encode($merged, JSON_UNESCAPED_SLASHES),
                    'updated_at' => $now,
                ];

                if (empty($section->image)) {
                    $update['image'] = $seminarImages[0];
                }

                DB::table('divisi_sections')->where('id', $section->id)->update($update);
            }
        }
    }

    public function down(): void
    {
        // Non-destructive rollback: keep existing slides and division photos intact.
    }
};
