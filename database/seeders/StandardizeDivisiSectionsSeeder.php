<?php

namespace Database\Seeders;

use App\Models\Divisi;
use App\Models\DivisiSection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StandardizeDivisiSectionsSeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();

        try {
            $configs = [
                'divisi-riset-dan-inovasi' => [
                    'manfaat_peserta' => '<p><span style="font-size: 16px;">Peserta yang mengikuti program pada <strong>Divisi Riset dan Inovasi</strong> akan memperoleh berbagai manfaat strategis untuk pengembangan kapasitas riset dan karir akademik, antara lain:</span></p><ul><li><span style="font-size: 16px;">Peningkatan penguasaan metodologi penelitian kualitatif, kuantitatif, dan campuran (mixed methods) berbasis standar ilmiah terkini.</span></li><li><span style="font-size: 16px;">Pendampingan langsung dari peneliti senior dalam penyusunan proposal hibah riset, pengolahan data, hingga luaran inovasi terapan.</span></li><li><span style="font-size: 16px;">Kesempatan terlibat dalam proyek riset kolaboratif lintas kampus dan lintas disiplin ilmu bersama jaringan peneliti nasional &amp; internasional.</span></li><li><span style="font-size: 16px;">Sertifikat resmi dan portofolio riset yang mendukung kenaikan jabatan fungsional, studi lanjut, maupun kebutuhan akreditasi institusi.</span></li></ul>',
                    'manfaat_keunggulan' => '<p><span style="font-size: 16px;">Manfaat &amp; keunggulan <strong>Divisi Riset dan Inovasi</strong> terletak pada ekosistem riset terpadu yang menghasilkan dampak nyata bagi akademisi, industri, dan masyarakat, didukung oleh:</span></p><ul><li><span style="font-size: 16px;">Tim peneliti multidisiplin berpengalaman dalam riset terapan, kebijakan publik, dan pengembangan inovasi berkelanjutan.</span></li><li><span style="font-size: 16px;">Pendekatan riset berbasis bukti (evidence-based research) yang relevan dengan kebutuhan pemerintah, dunia usaha, dan komunitas.</span></li><li><span style="font-size: 16px;">Integrasi hilirisasi hasil riset menuju publikasi ilmiah bereputasi, kekayaan intelektual, dan produk inovatif.</span></li><li><span style="font-size: 16px;">Jejaring kolaborasi riset bersama perguruan tinggi, lembaga penelitian, dan mitra strategis di dalam maupun luar negeri.</span></li></ul>',
                    'kolaborasi' => '<p><span style="font-size: 16px;">Divisi Riset dan Inovasi Denpasar Institute membuka peluang kolaborasi bagi akademisi, peneliti independen, dan praktisi untuk bergabung sebagai <strong style="font-weight: bold;">Peneliti Mitra, Konsultan Riset, atau Narasumber Ilmiah</strong>.</span></p><p><span style="font-size: 16px;">Kami juga menerima kerja sama penelitian terapan bersama perguruan tinggi, instansi pemerintah, dan sektor industri untuk menjawab tantangan strategis secara ilmiah dan terukur.</span></p>',
                ],
                'divisi-publikasi-dan-hki' => [
                    'manfaat_peserta' => '<p><span style="font-size: 16px;">Peserta yang mengikuti program pada <strong>Divisi Publikasi dan HKI</strong> akan mendapatkan manfaat langsung dalam mempercepat publikasi dan perlindungan karya intelektual, meliputi:</span></p><ul><li><span style="font-size: 16px;">Pendampingan penulisan artikel ilmiah, buku referensi, dan prosiding hingga siap terbit di jurnal terakreditasi SINTA maupun bereputasi internasional.</span></li><li><span style="font-size: 16px;">Kemudahan proses pengecekan plagiarisme, proofreading akademik, serta manajemen referensi ilmiah secara profesional.</span></li><li><span style="font-size: 16px;">Bimbingan teknis pendaftaran Hak Cipta, Paten, Merek, dan Desain Industri sampai terbit sertifikat resmi DJKI Kemenkumham RI.</span></li><li><span style="font-size: 16px;">Peningkatan rekam jejak publikasi (SINTA, Google Scholar, Scopus) untuk mendukung karir dosen, peneliti, dan mahasiswa.</span></li></ul>',
                    'manfaat_keunggulan' => '<p><span style="font-size: 16px;">Manfaat &amp; keunggulan <strong>Divisi Publikasi dan HKI</strong> terletak pada pendampingan menyeluruh serta ekosistem penerbitan ilmiah yang terpercaya, didukung oleh:</span></p><ul><li><span style="font-size: 16px;">Pengelolaan jurnal ilmiah bereputasi dengan standar akreditasi nasional (SINTA) dan indeksasi internasional.</span></li><li><span style="font-size: 16px;">Pendampingan pendaftaran Hak Cipta, Paten, Merek, dan Desain Industri secara cepat dan terintegrasi dengan DJKI Kemenkumham RI.</span></li><li><span style="font-size: 16px;">Dukungan Digital Object Identifier (DOI Crossref), sistem peer-review profesional, serta sertifikasi orisinalitas karya bebas plagiarisme.</span></li><li><span style="font-size: 16px;">Jaringan reviewer dan editor ahli lintas universitas dan lembaga riset di tingkat nasional maupun internasional.</span></li></ul>',
                    'kolaborasi' => '<p><span style="font-size: 16px;">Divisi Publikasi dan HKI Denpasar Institute mengundang akademisi, dosen, peneliti, dan praktisi untuk bergabung dalam <strong style="font-weight: bold;">Dewan Editorial Jurnal, Peer Reviewer Ahli, atau Penulis Kontributor</strong>. Partisipasi aktif Anda mempercepat hilirisasi ilmu pengetahuan dan inovasi bagi kemaslahatan masyarakat luas.</span></p><p><span style="font-size: 16px;">Kami juga membuka kemitraan institusional bagi universitas, pusat studi, dan lembaga riset dalam pengelolaan prosiding seminar internasional, indeksasi jurnal, serta pendampingan HKI sivitas akademika.</span></p><p><span style="font-size: 16px;">Bersama Denpasar Institute, amankan dan diseminasikan karya intelektual Anda ke panggung akademik nasional dan global.</span></p>',
                ],
                'divisi-pengembangan-sdm' => [
                    'manfaat_peserta' => '<p><span style="font-size: 16px;">Peserta yang mengikuti pelatihan di <strong>Divisi Pengembangan SDM</strong> akan memperoleh manfaat nyata dalam peningkatan kompetensi profesional dan kepemimpinan, yaitu:</span></p><ul><li><span style="font-size: 16px;">Penguatan hard skills dan soft skills relevan seperti kepemimpinan, komunikasi strategis, manajemen tim, dan produktivitas kerja modern.</span></li><li><span style="font-size: 16px;">Pembelajaran berbasis studi kasus riil, role-play, dan simulasi praktis yang dapat langsung diterapkan di tempat kerja.</span></li><li><span style="font-size: 16px;">Umpan balik personal dari master trainer dan praktisi HR untuk memetakan potensi serta rencana pengembangan diri.</span></li><li><span style="font-size: 16px;">Sertifikat pelatihan resmi dan perluasan jejaring profesional lintas instansi dan korporasi.</span></li></ul>',
                    'manfaat_keunggulan' => '<p><span style="font-size: 16px;">Manfaat &amp; keunggulan <strong>Divisi Pengembangan SDM</strong> terletak pada kurikulum berbasis kompetensi masa depan dan pendekatan pelatihan yang aplikatif, didukung oleh:</span></p><ul><li><span style="font-size: 16px;">Program training dan workshop yang dirancang khusus (customized corporate training) sesuai kebutuhan riil industri dan organisasi.</span></li><li><span style="font-size: 16px;">Metode pembelajaran interaktif memadukan studi kasus nyata, simulasi kepemimpinan, dan adaptasi AI di tempat kerja.</span></li><li><span style="font-size: 16px;">Fasilitator dan master trainer bersertifikasi dengan pengalaman praktis puluhan tahun di korporasi dan institusi publik.</span></li><li><span style="font-size: 16px;">Evaluasi berkala terhadap dampak pelatihan (training impact evaluation) guna memastikan peningkatan kinerja nyata.</span></li></ul>',
                    'kolaborasi' => '<p><span style="font-size: 16px;">Divisi Pengembangan SDM Denpasar Institute membuka kesempatan bagi para profesional, trainer independen, dan konsultan HR untuk bergabung sebagai <strong style="font-weight: bold;">Master Trainer, Fasilitator Workshop, atau Asesor Kompetensi</strong>.</span></p><p><span style="font-size: 16px;">Kami juga menjalin kemitraan strategis dengan BUMN, instansi pemerintah, rumah sakit, dan korporasi swasta dalam perancangan program talent development, leadership pipeline, serta continuous improvement tim kerja.</span></p><p><span style="font-size: 16px;">Mari wujudkan SDM unggul dan berdaya saing tinggi demi kemajuan berkelanjutan institusi Anda.</span></p>',
                ],
                'divisi-vokasi-dan-sertifikasi' => [
                    'manfaat_peserta' => '<p><span style="font-size: 16px;">Peserta program <strong>Divisi Vokasi dan Sertifikasi</strong> akan mendapatkan manfaat konkrit untuk kesiapan kerja dan pengakuan profesi, antara lain:</span></p><ul><li><span style="font-size: 16px;">Penguasaan keterampilan praktis terapan yang selaras dengan kebutuhan riil dunia usaha dan dunia industri (DUDI).</span></li><li><span style="font-size: 16px;">Kesempatan mengikuti uji kompetensi resmi dan memperoleh sertifikat profesi berstandar nasional (BNSP/SKKNI).</span></li><li><span style="font-size: 16px;">Bimbingan langsung oleh instruktur praktisi dan asesor berlisensi pada fasilitas praktik yang representatif.</span></li><li><span style="font-size: 16px;">Meningkatkan daya saing lulusan serta membuka akses rekomendasi penempatan kerja dan magang industri.</span></li></ul>',
                    'manfaat_keunggulan' => '<p><span style="font-size: 16px;">Manfaat &amp; keunggulan <strong>Divisi Vokasi dan Sertifikasi</strong> terletak pada pengakuan kompetensi resmi berstandar nasional dan kesiapan kerja lulusan, didukung oleh:</span></p><ul><li><span style="font-size: 16px;">Kerja sama erat dengan Lembaga Sertifikasi Profesi (LSP) terlisensi BNSP Republik Indonesia.</span></li><li><span style="font-size: 16px;">Kurikulum vokasi berbasis Standar Kompetensi Kerja Nasional Indonesia (SKKNI) dan standar industri global.</span></li><li><span style="font-size: 16px;">Instruktur praktisi berpengalaman dan Tempat Uji Kompetensi (TUK) yang terstandarisasi serta representatif.</span></li><li><span style="font-size: 16px;">Penyaluran dan rekomendasi kerja bagi lulusan yang telah teruji kompetensinya di berbagai sektor unggulan industri kreatif dan pariwisata.</span></li></ul>',
                    'kolaborasi' => '<p><span style="font-size: 16px;">Divisi Vokasi dan Sertifikasi Denpasar Institute membuka ruang kolaborasi bagi asosiasi profesi, SMK/politeknik, serta dunia usaha dan dunia industri (DUDI) untuk bergabung sebagai <strong style="font-weight: bold;">Mitra Tempat Uji Kompetensi (TUK), Asesor Lisensi, atau Industri Pengguna Lulusan</strong>.</span></p><p><span style="font-size: 16px;">Kami juga memfasilitasi program link and match pendidikan vokasi dengan sertifikasi profesi berskala nasional guna menjamin keterserapan lulusan di dunia kerja.</span></p><p><span style="font-size: 16px;">Kami berkomitmen mencetak tenaga kerja profesional yang siap kerja, beretika, dan bersertifikasi resmi.</span></p>',
                ],
                'divisi-sains-data-dan-ti' => [
                    'manfaat_peserta' => '<p><span style="font-size: 16px;">Peserta program pada <strong>Divisi Sains Data dan TI</strong> akan memperoleh manfaat teknis dan strategis di era transformasi digital, meliputi:</span></p><ul><li><span style="font-size: 16px;">Penguasaan analisis data modern, visualisasi data, statistik terapan, hingga implementasi machine learning dan AI praktis.</span></li><li><span style="font-size: 16px;">Pengalaman praktik langsung membangun proyek digital, dashboard analitik, dan sistem informasi berbasis studi kasus nyata.</span></li><li><span style="font-size: 16px;">Pendampingan olah data riset dan audit sistem informasi oleh tim data scientist dan software engineer berpengalaman.</span></li><li><span style="font-size: 16px;">Portofolio proyek teknologi dan sertifikat kompetensi yang diakui di sektor akademik maupun industri digital.</span></li></ul>',
                    'manfaat_keunggulan' => '<p><span style="font-size: 16px;">Manfaat &amp; keunggulan <strong>Divisi Sains Data dan TI</strong> terletak pada keandalan infrastruktur analitik dan transformasi digital terintegrasi, didukung oleh:</span></p><ul><li><span style="font-size: 16px;">Kapabilitas data science modern meliputi data mining, machine learning, predictive analytics, dan business intelligence.</span></li><li><span style="font-size: 16px;">Pengembangan sistem informasi pendidikan dan manajemen terpadu (SIDIK, SIMAS, E-Office, dan Repository Digital).</span></li><li><span style="font-size: 16px;">Layanan statistik komprehensif, uji validitas data penelitian, dan audit sistem teknologi informasi independen.</span></li><li><span style="font-size: 16px;">Laboratorium komputasi data dan tim data engineer bersertifikasi yang siap mendampingi riset serta digitalisasi organisasi.</span></li></ul>',
                    'kolaborasi' => '<p><span style="font-size: 16px;">Divisi Sains Data dan TI Denpasar Institute mengundang para saintis data, software engineer, data analyst, dan praktisi IT untuk berkolaborasi sebagai <strong style="font-weight: bold;">Tenaga Ahli IT, Konsultan Sistem Informasi, atau Instruktur Data Science</strong>.</span></p><p><span style="font-size: 16px;">Kami juga melayani kemitraan instansi pemerintah, BUMD, dan perguruan tinggi dalam perancangan roadmap transformasi digital, audit sistem, serta pengolahan big data strategis.</span></p><p><span style="font-size: 16px;">Bersama kami, hubungkan data dengan keputusan strategis yang presisi dan berdampak luas.</span></p>',
                ],
                'divisi-bahasa-seni-dan-budaya' => [
                    'manfaat_peserta' => '<p><span style="font-size: 16px;">Peserta program pada <strong>Divisi Bahasa, Seni dan Budaya</strong> akan merasakan manfaat menyeluruh dalam penguasaan komunikasi global dan apresiasi budaya, yaitu:</span></p><ul><li><span style="font-size: 16px;">Peningkatan kemampuan bahasa asing (Inggris, Jepang, Mandarin, dll.) dan Bahasa Indonesia bagi Penutur Asing (BIPA) secara terukur.</span></li><li><span style="font-size: 16px;">Kesiapan optimal menghadapi tes standar internasional (TOEFL, IELTS, TOEIC) melalui modul intensif dan diagnostic test berkala.</span></li><li><span style="font-size: 16px;">Pengalaman edukatif dan autentik dalam workshop seni tradisi, literasi budaya, dan pelestarian kearifan lokal Bali &amp; Nusantara.</span></li><li><span style="font-size: 16px;">Sertifikat kelulusan bahasa/budaya yang bermanfaat untuk persyaratan beasiswa, studi lanjut, maupun karir internasional.</span></li></ul>',
                    'manfaat_keunggulan' => '<p><span style="font-size: 16px;">Manfaat &amp; keunggulan <strong>Divisi Bahasa, Seni dan Budaya</strong> terletak pada harmonisasi penguasaan bahasa global dan pelestarian kearifan lokal, didukung oleh:</span></p><ul><li><span style="font-size: 16px;">Program layanan bahasa berdasarkan Classroom Action Research dan Kajian Empiris yang teruji.</span></li><li><span style="font-size: 16px;">Ruang kelas ber-AC yang nyaman, representatif, serta dilengkapi fasilitas multimedia modern.</span></li><li><span style="font-size: 16px;">Pengajar bergelar Master, lulusan dalam dan luar negeri, serta mengantongi skor resmi TOEFL / IELTS tinggi.</span></li><li><span style="font-size: 16px;">Silabus berstandar internasional dengan modul intensif dan simulasi tes berkala (Diagnostic Test).</span></li><li><span style="font-size: 16px;">Workshop kebudayaan dan seni tradisi Bali yang edukatif bagi pembelajar domestik maupun mancanegara.</span></li></ul>',
                    'kolaborasi' => '<p><span style="font-size: 16px;">Divisi Bahasa, Seni dan Budaya Denpasar Institute menyambut para pengajar bahasa, pegiat seni tradisi, budayawan, dan penerjemah tersumpah untuk berpartisipasi sebagai <strong style="font-weight: bold;">Instruktur Bahasa, Pengajar BIPA, Budayawan Mitra, atau Penerjemah Resmi</strong>.</span></p><p><span style="font-size: 16px;">Kami juga menyelenggarakan program kemitraan kursus bahasa in-house bagi instansi perhotelan, pemerintahan, serta program pertukaran budaya internasional.</span></p><p><span style="font-size: 16px;">Perluas wawasan dan komunikasi global Anda bersama Denpasar Institute tanpa kehilangan akar kearifan nusantara.</span></p>',
                ],
                'divisi-kerja-sama-dan-hi' => [
                    'manfaat_peserta' => '<p><span style="font-size: 16px;">Peserta dan mitra yang terlibat dalam program <strong>Divisi Kerja Sama dan Hubungan Internasional</strong> akan memperoleh manfaat strategis berskala global, antara lain:</span></p><ul><li><span style="font-size: 16px;">Akses langsung ke program mobilitas internasional seperti student exchange, visiting scholar, dan international joint conference.</span></li><li><span style="font-size: 16px;">Perluasan jejaring akademik dan profesional dengan perguruan tinggi, konsulat, serta lembaga riset mancanegara.</span></li><li><span style="font-size: 16px;">Pendampingan penyusunan dokumen kerja sama (MoU, MoA, IA) yang terstruktur dan berorientasi pada implementasi nyata.</span></li><li><span style="font-size: 16px;">Penguatan portofolio internasionalisasi bagi individu maupun peningkatan capaian Indikator Kinerja Utama (IKU) institusi.</span></li></ul>',
                    'manfaat_keunggulan' => '<p><span style="font-size: 16px;">Manfaat &amp; keunggulan <strong>Divisi Kerja Sama dan Hubungan Internasional</strong> terletak pada jejaring kemitraan lintas batas yang kuat dan berdampak strategis, didukung oleh:</span></p><ul><li><span style="font-size: 16px;">Jaringan kemitraan aktif dengan universitas, konsulat, lembaga donor, dan organisasi internasional terkemuka.</span></li><li><span style="font-size: 16px;">Pendampingan legal dan formalisasi kerja sama (MoU, MoA, Implementation Agreement) yang terstruktur dan terarah.</span></li><li><span style="font-size: 16px;">Fasilitasi program pertukaran sivitas (student exchange &amp; staff mobility), riset kolaboratif global, dan joint conference.</span></li><li><span style="font-size: 16px;">Dukungan diplomasi akademik dan akselerasi pencapaian reputasi internasional institusi mitra.</span></li></ul>',
                    'kolaborasi' => '<p><span style="font-size: 16px;">Divisi Kerja Sama dan HI membuka pintu selebar-lebarnya bagi institusi pendidikan tinggi, lembaga riset luar negeri, konsulat jenderal, dan NGO internasional untuk bergabung dalam <strong style="font-weight: bold;">Konsorsium Riset Global, Kemitraan Strategis, atau Program Mobilitas Akademik</strong>.</span></p><p><span style="font-size: 16px;">Hubungi tim Hubungan Internasional kami untuk merancang inisiasi kerja sama bilateral maupun multilateral yang saling menguntungkan.</span></p><p><span style="font-size: 16px;">Bersama kita bangun jembatan kolaborasi global yang berakar pada kearifan lokal Bali dan Nusantara.</span></p>',
                ],
                'divisi-konsultan' => [
                    'manfaat_peserta' => '<p><span style="font-size: 16px;">Peserta dan klien yang menggunakan layanan <strong>Divisi Konsultan</strong> akan memperoleh manfaat nyata dalam pengambilan keputusan dan tata kelola organisasi, meliputi:</span></p><ul><li><span style="font-size: 16px;">Solusi strategis berbasis data dan kajian ilmiah (evidence-based advisory) yang dapat langsung diimplementasikan.</span></li><li><span style="font-size: 16px;">Pendampingan intensif oleh konsultan senior lintas bidang dalam penyusunan Renstra, studi kelayakan, dan naskah akademik.</span></li><li><span style="font-size: 16px;">Transfer pengetahuan dan peningkatan kapasitas tim internal selama proses pendampingan berlangsung.</span></li><li><span style="font-size: 16px;">Laporan evaluasi independen, terukur, dan menjaga standar kerahasiaan data organisasi secara ketat.</span></li></ul>',
                    'manfaat_keunggulan' => '<p><span style="font-size: 16px;">Manfaat &amp; keunggulan <strong>Divisi Konsultan</strong> terletak pada ketajaman analisis multidisiplin dan solusi strategis yang dapat diimplementasikan secara konkret, didukung oleh:</span></p><ul><li><span style="font-size: 16px;">Tim konsultan senior bergelar doktor dan master dari berbagai bidang kepakaran (kebijakan publik, manajemen, hukum, dan ekonomi bisnis).</span></li><li><span style="font-size: 16px;">Metodologi konsultasi berbasis bukti (evidence-based advisory) yang obyektif, independen, dan terukur.</span></li><li><span style="font-size: 16px;">Penyusunan naskah akademik, studi kelayakan (feasibility study), rencana strategis (Renstra), dan evaluasi kebijakan yang komprehensif.</span></li><li><span style="font-size: 16px;">Komitmen kerahasiaan data tingkat tinggi dengan penerapan integritas etika profesi yang ketat.</span></li></ul>',
                    'kolaborasi' => '<p><span style="font-size: 16px;">Divisi Konsultan Denpasar Institute membuka kesempatan bagi para akademisi pakar, praktisi berpengalaman, dan analis kebijakan untuk bergabung sebagai <strong style="font-weight: bold;">Lead Consultant, Tenaga Ahli Bidang, atau Penasihat Strategis</strong>.</span></p><p><span style="font-size: 16px;">Kami juga siap mendampingi kementerian, pemerintah daerah, badan usaha, dan organisasi nirlaba dalam menyelesaikan tantangan manajerial dan kebijakan publik yang kompleks.</span></p><p><span style="font-size: 16px;">Memberikan solusi berbasis bukti untuk pengambilan keputusan yang tepat, berdaya guna, dan berkelanjutan.</span></p>',
                ],
                'divisi-karir-dan-kewirausahaan' => [
                    'manfaat_peserta' => '<p><span style="font-size: 16px;">Peserta program pada <strong>Divisi Karir dan Kewirausahaan</strong> akan memperoleh manfaat praktis untuk akselerasi karir maupun membangun usaha mandiri, antara lain:</span></p><ul><li><span style="font-size: 16px;">Kesiapan memasuki dunia kerja melalui penyusunan CV profesional, personal branding, dan simulasi wawancara bersama praktisi HR.</span></li><li><span style="font-size: 16px;">Pendampingan inkubasi bisnis mulai dari validasi ide, penyusunan Business Model Canvas (BMC), hingga teknik pitching kepada investor.</span></li><li><span style="font-size: 16px;">Akses informasi lowongan kerja, program magang bersertifikat, dan jejaring perusahaan mitra penyerap talenta.</span></li><li><span style="font-size: 16px;">Mentoring berkelanjutan bersama wirausahawan sukses dan career coach untuk menumbuhkan kemandirian ekonomi.</span></li></ul>',
                    'manfaat_keunggulan' => '<p><span style="font-size: 16px;">Manfaat &amp; keunggulan <strong>Divisi Karir dan Kewirausahaan</strong> terletak pada inkubasi bisnis aplikatif dan kesiapan kerja lulusan yang teruji, didukung oleh:</span></p><ul><li><span style="font-size: 16px;">Bimbingan karir personal meliputi review CV profesional, simulasi interview kerja, dan career coaching mendalam.</span></li><li><span style="font-size: 16px;">Inkubator bisnis rintisan (startup incubation) mulai dari validasi ide, business model canvas, hingga akses jejaring investor.</span></li><li><span style="font-size: 16px;">Jaringan luas dengan perusahaan mitra penyedia lowongan kerja dan magang industri bersertifikat.</span></li><li><span style="font-size: 16px;">Mentoring kewirausahaan berkelanjutan bersama para praktisi bisnis sukses dan wirausahawan berpengalaman.</span></li></ul>',
                    'kolaborasi' => '<p><span style="font-size: 16px;">Divisi Karir dan Kewirausahaan mengundang para pengusaha, angel investor, HR recruiter, dan startup founder untuk berkolaborasi sebagai <strong style="font-weight: bold;">Mentor Bisnis, Career Coach, atau Mitra Penyerap Tenaga Kerja</strong>.</span></p><p><span style="font-size: 16px;">Kami juga menyelenggarakan bursa kerja kampus (Job Fair), inkubasi bisnis mahasiswa, dan kemitraan magang industri terstruktur bersama sekolah dan perguruan tinggi mitra.</span></p><p><span style="font-size: 16px;">Mencetak generasi muda mandiri yang berdaya saing, berkarir cemerlang, dan berjiwa wirausaha unggul.</span></p>',
                ],
            ];

            $allDivisi = Divisi::orderBy('urutan')->get();

            foreach ($allDivisi as $divisi) {
                $slug = $divisi->slug;
                // Fallback slug matching for slight slug variations (e.g. divisi-bahasa-seni-budaya)
                $cfg = $configs[$slug] ?? null;
                if (!$cfg) {
                    foreach ($configs as $key => $val) {
                        if (str_contains($slug, explode('-', $key)[1] ?? '')) {
                            $cfg = $val;
                            break;
                        }
                    }
                }
                if (!$cfg) {
                    $cfg = reset($configs);
                }

                // 1. Tentang Divisi (urutan=1, before_program, light)
                $sTentang = DivisiSection::where('divisi_id', $divisi->id)
                    ->where('section_name', 'like', '%tentang%')
                    ->first();
                if ($sTentang) {
                    $sTentang->update([
                        'section_name' => 'Tentang Divisi',
                        'urutan' => 1,
                        'position_after' => 'before_program',
                        'design_style' => 'light',
                        'is_active' => 1,
                    ]);
                } else {
                    DivisiSection::create([
                        'divisi_id' => $divisi->id,
                        'section_name' => 'Tentang Divisi',
                        'content' => $divisi->deskripsi ?: '<p>' . e($divisi->nama) . ' Denpasar Institute berkomitmen menghadirkan layanan profesional, inovatif, dan berdampak nyata.</p>',
                        'urutan' => 1,
                        'position_after' => 'before_program',
                        'design_style' => 'light',
                        'is_active' => 1,
                    ]);
                }

                // Hapus section tambahan "Manfaat bagi Peserta" agar urutan seragam: Tentang Divisi -> Keunggulan Divisi -> Program -> Kolaborasi
                DivisiSection::where('divisi_id', $divisi->id)
                    ->where('section_name', 'like', '%manfaat bagi peserta%')
                    ->delete();

                // 2. Keunggulan Divisi (urutan=2, before_program, accent) — preserve existing images/slider_images!
                $sKeunggulan = DivisiSection::where('divisi_id', $divisi->id)
                    ->where(function ($q) {
                        $q->where('section_name', 'like', '%keunggulan%')
                          ->orWhere('section_name', '=', 'Manfaat');
                    })
                    ->first();
                if (!$sKeunggulan) {
                    $sKeunggulan = new DivisiSection(['divisi_id' => $divisi->id]);
                }
                $sKeunggulan->section_name = 'Keunggulan Divisi';
                $sKeunggulan->content = str_replace('Manfaat &amp; keunggulan', 'Keunggulan', $cfg['manfaat_keunggulan']);
                $sKeunggulan->urutan = 2;
                $sKeunggulan->position_after = 'before_program';
                $sKeunggulan->design_style = 'accent';
                $sKeunggulan->is_active = 1;
                $sKeunggulan->save();

                // 3. Kolaborasi dan Keanggotaan (urutan=3, after_program, accent)
                $sKolaborasi = DivisiSection::where('divisi_id', $divisi->id)
                    ->where('section_name', 'like', '%kolaborasi%')
                    ->first();
                if (!$sKolaborasi) {
                    $sKolaborasi = new DivisiSection(['divisi_id' => $divisi->id]);
                    $sKolaborasi->content = $cfg['kolaborasi'];
                }
                $sKolaborasi->section_name = 'Kolaborasi dan Keanggotaan';
                $sKolaborasi->urutan = 3;
                $sKolaborasi->position_after = 'after_program';
                $sKolaborasi->design_style = 'accent';
                $sKolaborasi->is_active = 1;
                $sKolaborasi->save();
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
