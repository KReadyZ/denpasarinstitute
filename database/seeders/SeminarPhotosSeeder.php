<?php

namespace Database\Seeders;

use App\Models\DivisiSection;
use App\Models\HeroSlider;
use Illuminate\Database\Seeder;

class SeminarPhotosSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus entri lama yang memakai path storage/ agar tidak duplikat dengan path public/image/
        HeroSlider::where('background_image', 'like', 'slider/backgrounds/seminar_hero_%')->delete();

        // 1. Tambahkan slide dokumentasi seminar baru ke Hero Slider TANPA mengganti 10 slide bawaan
        $seminarSlides = [
            [
                'background_image' => 'image/seminar/hero/seminar_hero_01.jpg',
                'title'            => 'Seminar & Workshop Nasional Denpasar Institute',
                'subtitle'         => 'Dokumentasi kegiatan peningkatan kompetensi akademisi, peneliti, dan profesional lintas institusi.',
                'button_text'      => 'Lihat Kegiatan',
                'button_url'       => '/berita',
                'order'            => 11,
            ],
            [
                'background_image' => 'image/seminar/hero/seminar_hero_02.jpg',
                'title'            => 'Forum Riset & Kolaborasi Ilmiah',
                'subtitle'         => 'Membangun ekosistem riset kolaboratif dan diseminasi ilmu pengetahuan bersama mitra nasional.',
                'button_text'      => 'Jelajahi Divisi',
                'button_url'       => '/#divisi-detail',
                'order'            => 12,
            ],
            [
                'background_image' => 'image/seminar/hero/seminar_hero_03.jpg',
                'title'            => 'Pelatihan & Pengembangan SDM Unggul',
                'subtitle'         => 'Program capacity building dan sertifikasi kompetensi yang aplikatif dan berdampak nyata.',
                'button_text'      => 'Daftar Program',
                'button_url'       => '/admission',
                'order'            => 13,
            ],
            [
                'background_image' => 'image/seminar/hero/seminar_hero_04.jpg',
                'title'            => 'Diskusi Panel & Kemitraan Strategis',
                'subtitle'         => 'Menghubungkan akademisi, pemerintah, dan dunia usaha dalam inovasi berkelanjutan.',
                'button_text'      => 'Kemitraan Kami',
                'button_url'       => '/partner-with-di',
                'order'            => 14,
            ],
            [
                'background_image' => 'image/seminar/hero/seminar_hero_05.jpg',
                'title'            => 'Konferensi & Publikasi Ilmiah Bereputasi',
                'subtitle'         => 'Mendorong publikasi jurnal terakreditasi nasional dan internasional melalui E-Journal DI.',
                'button_text'      => 'Buka E-Journal',
                'button_url'       => '/ejournal',
                'order'            => 15,
            ],
            [
                'background_image' => 'image/seminar/hero/seminar_hero_06.jpg',
                'title'            => 'Pemberdayaan & Pengabdian Masyarakat',
                'subtitle'         => 'Sinergi nyata Denpasar Institute untuk kemajuan sumber daya manusia di Bali dan Nusantara.',
                'button_text'      => 'Bergabung Bersama Kami',
                'button_url'       => '/grcs-club',
                'order'            => 16,
            ],
            [
                'background_image' => 'image/seminar/hero/seminar_hero_07.jpg',
                'title'            => 'Sertifikasi Profesi & Vokasi Terapan',
                'subtitle'         => 'Mencetak tenaga profesional siap kerja melalui standar kompetensi nasional dan global.',
                'button_text'      => 'Lihat Program',
                'button_url'       => '/admission',
                'order'            => 17,
            ],
            [
                'background_image' => 'image/seminar/hero/seminar_hero_08.jpg',
                'title'            => 'Jejaring Konsultan & Pakar Multidisiplin',
                'subtitle'         => 'Pendampingan kebijakan, manajemen, dan transformasi digital berbasis bukti ilmiah.',
                'button_text'      => 'Tim Konsultan',
                'button_url'       => '/konsultan',
                'order'            => 18,
            ],
            [
                'background_image' => 'image/seminar/hero/seminar_hero_09.jpg',
                'title'            => 'Transforming Ideas into Action',
                'subtitle'         => 'Ruang kolaborasi terbuka bagi akademisi, praktisi, dan institusi mitra di seluruh Indonesia.',
                'button_text'      => 'Hubungi Kami',
                'button_url'       => '/partner-with-di',
                'order'            => 19,
            ],
        ];

        $defaultType = HeroSlider::value('type') ?: 'general';

        foreach ($seminarSlides as $slide) {
            HeroSlider::updateOrCreate(
                ['background_image' => $slide['background_image']],
                array_merge($slide, [
                    'is_active' => true,
                    'type'      => $defaultType,
                ])
            );
        }

        // 2. Tambahkan masing-masing 4 foto seminar ke slider Keunggulan Divisi (semua 9 divisi)
        $keunggulanSections = DivisiSection::where('section_name', 'like', '%keunggulan%')
            ->orderBy('divisi_id')
            ->get();

        $slotIds = [11, 12, 13, 14, 15, 16, 17, 18, 19];
        foreach ($keunggulanSections as $idx => $sec) {
            $fileDivId = in_array($sec->divisi_id, $slotIds, true) ? $sec->divisi_id : $slotIds[$idx % count($slotIds)];
            $photos = [];
            // Pertahankan foto lama jika bukan foto seminar
            if ($sec->image && !str_contains($sec->image, 'seminar_div_')) {
                $photos[] = $sec->image;
            }
            for ($p = 1; $p <= 4; $p++) {
                $photos[] = sprintf('image/seminar/divisi/seminar_div_%d_%02d.jpg', $fileDivId, $p);
            }
            $photos = array_values(array_unique($photos));
            $sec->image = $photos[0];
            $sec->slider_images = $photos;
            $sec->save();
        }
    }
}
