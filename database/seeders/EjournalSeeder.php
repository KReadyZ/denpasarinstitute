<?php

namespace Database\Seeders;

use App\Models\Ejournal\EjournalBook;
use App\Models\Ejournal\EjournalCategory;
use App\Models\Ejournal\EjournalJournal;
use App\Models\Ejournal\EjournalManagerApplication;
use App\Models\Ejournal\EjournalPartner;
use App\Models\Ejournal\EjournalPortalLink;
use App\Models\Ejournal\EjournalProceeding;
use App\Models\Ejournal\EjournalSiteSetting;
use App\Models\Ejournal\EjournalTeamMember;
use App\Services\Ejournal\BookCatalogService;
use Illuminate\Database\Seeder;

class EjournalSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Site Settings
        EjournalSiteSetting::updateOrCreate(
            ['id' => 1],
            [
                'site_name' => 'Denpasar Institute',
                'tagline' => 'Research & Innovation',
                'hero_title' => 'E-Journal Denpasar Institute',
                'hero_subtitle' => 'Portal Resmi Jurnal Ilmiah & Publikasi Akademik Denpasar Institute',
                'hero_note' => 'Dikelola oleh akademisi, peneliti dan mahasiswa seluruh Indonesia.',
                'email' => 'partners@denpasarinstitute.com',
                'location' => 'Denpasar, Bali Indonesia',
                'footer_description' => 'Portal Jurnal Ilmiah resmi dikelola oleh Lembaga Riset & Pengembangan SDM Denpasar Institute',
                'footer_note' => 'Dikelola secara profesional untuk memajukan publikasi penelitian dan diseminasi ilmu pengetahuan.',
                'journal_shuffle_on_load' => false,
                'journal_auto_shuffle' => false,
                'journal_shuffle_interval_seconds' => 5,
            ]
        );

        // 2. Categories
        $catMap = [];
        $categories = [
            ['name' => 'IT & Computer Science', 'sort_order' => 0],
            ['name' => 'Natural Science & Environment', 'sort_order' => 1],
            ['name' => 'Tourism & Hospitality', 'sort_order' => 2],
            ['name' => 'Culture & Anthropology', 'sort_order' => 3],
            ['name' => 'Interdisciplinary', 'sort_order' => 4],
        ];
        foreach ($categories as $c) {
            $cat = EjournalCategory::updateOrCreate(['name' => $c['name']], ['sort_order' => $c['sort_order']]);
            $catMap[$c['name']] = $cat->id;
        }

        // 3. Journals (12 regular + 5 reputable)
        $journals = [
            [
                'cat' => 'Culture & Anthropology', 'code' => 'IJOLIDA', 'title' => 'International Journal of Linguistics and Discourse Analytics',
                'description' => 'International Journal of Linguistics and Discourse Analytics merupakan wadah publikasi penelitian dan kajian ilmiah. Deskripsi contoh dapat diperbarui melalui backoffice.',
                'issn' => '2721-8880', 'publisher' => 'Denpasar Institute', 'official_email' => 'ijolida@denpasarinstitute.com',
                'indexing_links' => ['sinta' => 'https://sinta.kemdiktisaintek.go.id/journals/profile/8830', 'garuda' => 'https://garuda.kemdiktisaintek.go.id/journal/view/18123', 'others' => 'https://scholar.google.com/citations?user=aXYg8vkAAAAJ&hl=en'],
                'journal_url' => 'https://ejournal.denpasarinstitute.com/index.php/IJOLIDA', 'ojs_url' => 'https://ejournal.denpasarinstitute.com/index.php/IJOLIDA/issue/current',
                'is_reputable' => false, 'sort_order' => 0, 'is_published' => true,
            ],
            [
                'cat' => 'Natural Science & Environment', 'code' => 'JHPSM', 'title' => 'Journal of Health Promotion and Service Management',
                'description' => 'Journal of Health Promotion and Service Management merupakan wadah publikasi penelitian dan kajian ilmiah. Deskripsi contoh dapat diperbarui melalui backoffice.',
                'issn' => '2999-0003', 'publisher' => 'Denpasar Institute', 'official_email' => 'jhpsm@denpasarinstitute.com',
                'indexing_links' => ['sinta' => 'https://sinta.kemdiktisaintek.go.id/', 'garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881'],
                'journal_url' => 'https://ejournal.denpasarinstitute.com/index.php/JHPSM', 'ojs_url' => 'https://ejournal.denpasarinstitute.com/index.php/JHPSM/issue/current',
                'is_reputable' => false, 'sort_order' => 1, 'is_published' => true,
            ],
            [
                'cat' => 'IT & Computer Science', 'code' => 'JASINTEK', 'title' => 'Jurnal Aplikasi dan Inovasi IPTEK',
                'description' => 'Jurnal Aplikasi dan Inovasi IPTEK merupakan wadah publikasi penelitian dan kajian ilmiah. Deskripsi contoh dapat diperbarui melalui backoffice.',
                'issn' => '2721-1061', 'publisher' => 'Denpasar Institute', 'official_email' => 'jasintek@denpasarinstitute.com',
                'indexing_links' => ['sinta' => 'https://sinta.kemdiktisaintek.go.id/journals/profile/9448', 'garuda' => 'https://garuda.kemdiktisaintek.go.id/journal/view/18105', 'others' => 'https://scholar.google.com/citations?user=f0i654oAAAAJ&hl=en'],
                'journal_url' => 'https://ejournal.denpasarinstitute.com/index.php/JASINTEK', 'ojs_url' => 'https://ejournal.denpasarinstitute.com/index.php/JASINTEK/issue/current',
                'is_reputable' => false, 'sort_order' => 2, 'is_published' => true,
            ],
            [
                'cat' => 'Culture & Anthropology', 'code' => 'IJAS', 'title' => 'International Journal of Art and Socio-Cultural Studies',
                'description' => 'International Journal of Art and Socio-Cultural Studies merupakan wadah publikasi penelitian dan kajian ilmiah. Deskripsi contoh dapat diperbarui melalui backoffice.',
                'issn' => '2999-0001', 'publisher' => 'Denpasar Institute', 'official_email' => 'ijas@denpasarinstitute.com',
                'indexing_links' => ['sinta' => 'https://sinta.kemdiktisaintek.go.id/', 'garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881', 'others' => 'https://scholar.google.com/citations?user=NG5yIq0AAAAJ&hl=id'],
                'journal_url' => 'https://ejournal.denpasarinstitute.com/index.php/IJAS', 'ojs_url' => 'https://ejournal.denpasarinstitute.com/index.php/IJAS/issue/current',
                'is_reputable' => false, 'sort_order' => 3, 'is_published' => true,
            ],
            [
                'cat' => 'Interdisciplinary', 'code' => 'JSEA', 'title' => 'Jurnal Sains Ekonomi dan Akuntansi (JSEA)',
                'description' => 'Jurnal Sains Ekonomi dan Akuntansi (JSEA) merupakan wadah publikasi penelitian dan kajian ilmiah. Deskripsi contoh dapat diperbarui melalui backoffice.',
                'issn' => '2999-0002', 'publisher' => 'Denpasar Institute', 'official_email' => 'latifabagroup@gmail.com',
                'indexing_links' => ['sinta' => 'https://sinta.kemdiktisaintek.go.id/', 'garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881'],
                'journal_url' => 'https://ejournal.denpasarinstitute.com/index.php/jsea', 'ojs_url' => 'https://ejournal.denpasarinstitute.com/index.php/jsea/issue/current',
                'is_reputable' => false, 'sort_order' => 4, 'is_published' => true,
            ],
            [
                'cat' => 'Interdisciplinary', 'code' => 'JSET', 'title' => 'Jurnal SDM dan Ekonomi Terapan',
                'description' => 'Jurnal SDM dan Ekonomi Terapan merupakan wadah publikasi penelitian dan kajian ilmiah. Deskripsi contoh dapat diperbarui melalui backoffice.',
                'issn' => '2999-0004', 'publisher' => 'Denpasar Institute', 'official_email' => 'jset@denpasarinstitute.com',
                'indexing_links' => ['sinta' => 'https://sinta.kemdiktisaintek.go.id/', 'garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881'],
                'journal_url' => 'https://ejournal.denpasarinstitute.com/index.php/JSET', 'ojs_url' => 'https://ejournal.denpasarinstitute.com/index.php/JSET/issue/current',
                'is_reputable' => false, 'sort_order' => 5, 'is_published' => true,
            ],
            [
                'cat' => 'Interdisciplinary', 'code' => 'JPTP', 'title' => 'Jurnal Pendidikan dan Teknologi Pembelajaran',
                'description' => 'Jurnal Pendidikan dan Teknologi Pembelajaran merupakan wadah publikasi penelitian dan kajian ilmiah. Deskripsi contoh dapat diperbarui melalui backoffice.',
                'issn' => '2999-0005', 'publisher' => 'Denpasar Institute', 'official_email' => 'jptp@denpasarinstitute.com',
                'indexing_links' => ['sinta' => 'https://sinta.kemdiktisaintek.go.id/', 'garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881'],
                'journal_url' => 'https://ejournal.denpasarinstitute.com/index.php/jptp', 'ojs_url' => 'https://ejournal.denpasarinstitute.com/index.php/jptp/issue/current',
                'is_reputable' => false, 'sort_order' => 6, 'is_published' => true,
            ],
            [
                'cat' => 'Tourism & Hospitality', 'code' => 'JSPP', 'title' => 'Jurnal Sains Pariwisata dan Perhotelan',
                'description' => 'Jurnal Sains Pariwisata dan Perhotelan merupakan wadah publikasi penelitian dan kajian ilmiah. Deskripsi contoh dapat diperbarui melalui backoffice.',
                'issn' => '3032-7938', 'publisher' => 'Denpasar Institute', 'official_email' => 'jspp@denpasarinstitute.com',
                'indexing_links' => ['wos' => 'https://webofscience.zendesk.com/hc/en-us', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/', 'garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881', 'others' => 'https://www.cabi.org/', 'scopus' => 'https://www.scopus.com/pages/home'],
                'journal_url' => 'https://ejournal.denpasarinstitute.com/index.php/jspp', 'ojs_url' => 'https://ejournal.denpasarinstitute.com/index.php/jspp/issue/current',
                'is_reputable' => false, 'sort_order' => 7, 'is_published' => true,
            ],
            [
                'cat' => 'IT & Computer Science', 'code' => 'JKSTA', 'title' => 'Jurnal Komputasi Terapan dan Sistem Aplikasi',
                'description' => 'Jurnal Komputasi Terapan dan Sistem Aplikasi merupakan wadah publikasi penelitian dan kajian ilmiah. Deskripsi contoh dapat diperbarui melalui backoffice.',
                'issn' => '2999-0006', 'publisher' => 'Denpasar Institute', 'official_email' => 'jksta@denpasarinstitute.com',
                'indexing_links' => ['sinta' => 'https://sinta.kemdiktisaintek.go.id/', 'garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881'],
                'journal_url' => 'https://ejournal.denpasarinstitute.com/index.php/JKSTA', 'ojs_url' => 'https://ejournal.denpasarinstitute.com/index.php/JKSTA/issue/current',
                'is_reputable' => false, 'sort_order' => 8, 'is_published' => true,
            ],
            [
                'cat' => 'Interdisciplinary', 'code' => 'JUNEK', 'title' => 'Jurnal Neraca Keadilan',
                'description' => 'Jurnal Neraca Keadilan merupakan wadah publikasi penelitian dan kajian ilmiah. Deskripsi contoh dapat diperbarui melalui backoffice.',
                'issn' => '2999-0007', 'publisher' => 'Denpasar Institute', 'official_email' => 'jnk@denpasarinstitute.com',
                'indexing_links' => ['sinta' => 'https://sinta.kemdiktisaintek.go.id/', 'garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881'],
                'journal_url' => 'https://ejournal.denpasarinstitute.com/index.php/JNK', 'ojs_url' => 'https://ejournal.denpasarinstitute.com/index.php/JNK/issue/current',
                'is_reputable' => false, 'sort_order' => 9, 'is_published' => true,
            ],
            [
                'cat' => 'IT & Computer Science', 'code' => 'JSDKA', 'title' => 'Jurnal Sains Data dan Kecerdasan Artifisial',
                'description' => 'Jurnal Sains Data dan Kecerdasan Artifisial merupakan wadah publikasi penelitian dan kajian ilmiah. Deskripsi contoh dapat diperbarui melalui backoffice.',
                'issn' => '2999-0008', 'publisher' => 'Denpasar Institute', 'official_email' => 'jsdka@denpasarinstitute.com',
                'indexing_links' => ['sinta' => 'https://sinta.kemdiktisaintek.go.id/', 'garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881'],
                'journal_url' => 'https://ejournal.denpasarinstitute.com/index.php/jsdka', 'ojs_url' => 'https://ejournal.denpasarinstitute.com/index.php/jsdka/issue/current',
                'is_reputable' => false, 'sort_order' => 10, 'is_published' => true,
            ],
            [
                'cat' => 'Interdisciplinary', 'code' => 'JCDDC', 'title' => 'Journal of Creative Design and Digital Communication',
                'description' => 'Journal of Creative Design and Digital Communication merupakan wadah publikasi penelitian dan kajian ilmiah. Deskripsi contoh dapat diperbarui melalui backoffice.',
                'issn' => '2999-0009', 'publisher' => 'Denpasar Institute', 'official_email' => 'jcddc@denpasarinstitute.com',
                'indexing_links' => ['sinta' => 'https://sinta.kemdiktisaintek.go.id/', 'garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881'],
                'journal_url' => 'https://ejournal.denpasarinstitute.com/index.php/jcddc', 'ojs_url' => 'https://ejournal.denpasarinstitute.com/index.php/jcddc/issue/current',
                'is_reputable' => false, 'sort_order' => 11, 'is_published' => true,
            ],
            [
                'cat' => 'Interdisciplinary', 'code' => 'IJABE', 'title' => 'International Journal of Applied Business and Economics',
                'description' => 'Jurnal internasional bereputasi (data dummy) yang mempublikasikan riset empiris di bidang manajemen bisnis terapan, ekonomi digital, dan keuangan berkelanjutan.',
                'issn' => '2988-1101', 'publisher' => 'Denpasar Institute Press (Dummy)', 'official_email' => 'ijabe@denpasarinstitute.com',
                'indexing_links' => ['wos' => 'https://mjl.clarivate.com/', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/', 'garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881', 'scopus' => 'https://www.scopus.com/'],
                'journal_url' => 'https://ejournal.denpasarinstitute.com/', 'ojs_url' => 'https://ejournal.denpasarinstitute.com/',
                'is_reputable' => true, 'sort_order' => 1, 'is_published' => true,
            ],
            [
                'cat' => 'IT & Computer Science', 'code' => 'JISTI', 'title' => 'Journal of Intelligent Systems and Technological Innovation',
                'description' => 'Publikasi bereputasi (data dummy) untuk penelitian kecerdasan buatan, rekayasa perangkat lunak, komputasi terapan, dan inovasi teknologi informasi.',
                'issn' => '2988-2202', 'publisher' => 'Denpasar Institute Press (Dummy)', 'official_email' => 'jisti@denpasarinstitute.com',
                'indexing_links' => ['sinta' => 'https://sinta.kemdiktisaintek.go.id/', 'garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881', 'scopus' => 'https://www.scopus.com/'],
                'journal_url' => 'https://ejournal.denpasarinstitute.com/', 'ojs_url' => 'https://ejournal.denpasarinstitute.com/',
                'is_reputable' => true, 'sort_order' => 2, 'is_published' => true,
            ],
            [
                'cat' => 'Natural Science & Environment', 'code' => 'APJPH', 'title' => 'Asia-Pacific Journal of Public Health and Wellness',
                'description' => 'Jurnal bereputasi (data dummy) yang berfokus pada promosi kesehatan masyarakat, epidemiologi, dan manajemen pelayanan kesehatan di kawasan Asia-Pasifik.',
                'issn' => '2988-3303', 'publisher' => 'Denpasar Institute Press (Dummy)', 'official_email' => 'apjph@denpasarinstitute.com',
                'indexing_links' => ['wos' => 'https://mjl.clarivate.com/', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/', 'scopus' => 'https://www.scopus.com/'],
                'journal_url' => 'https://ejournal.denpasarinstitute.com/', 'ojs_url' => 'https://ejournal.denpasarinstitute.com/',
                'is_reputable' => true, 'sort_order' => 3, 'is_published' => true,
            ],
            [
                'cat' => 'Interdisciplinary', 'code' => 'IJCLG', 'title' => 'International Journal of Comparative Law and Governance',
                'description' => 'Jurnal bereputasi (data dummy) yang mengkaji perbandingan hukum, tata kelola pemerintahan, kebijakan publik, serta regulasi ekonomi global.',
                'issn' => '2988-4404', 'publisher' => 'Denpasar Institute Press (Dummy)', 'official_email' => 'ijclg@denpasarinstitute.com',
                'indexing_links' => ['sinta' => 'https://sinta.kemdiktisaintek.go.id/', 'garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881'],
                'journal_url' => 'https://ejournal.denpasarinstitute.com/', 'ojs_url' => 'https://ejournal.denpasarinstitute.com/',
                'is_reputable' => true, 'sort_order' => 4, 'is_published' => true,
            ],
            [
                'cat' => 'Interdisciplinary', 'code' => 'JSSR-D', 'title' => 'Journal of Social Sciences and Regional Studies (Draft Review)',
                'description' => 'Contoh pengajuan Reputable Journal dummy yang masih berstatus menunggu persetujuan admin (is_published = false).',
                'issn' => '2988-5505', 'publisher' => 'Denpasar Institute Press (Dummy)', 'official_email' => 'jssrd@denpasarinstitute.com',
                'indexing_links' => ['sinta' => 'https://sinta.kemdiktisaintek.go.id/'],
                'journal_url' => 'https://ejournal.denpasarinstitute.com/', 'ojs_url' => 'https://ejournal.denpasarinstitute.com/',
                'is_reputable' => true, 'sort_order' => 5, 'is_published' => false,
            ],
        ];

        foreach ($journals as $j) {
            $catId = $catMap[$j['cat']] ?? null;
            unset($j['cat']);
            $j['category_id'] = $catId;
            EjournalJournal::updateOrCreate(['code' => $j['code']], $j);
        }

        // 4. Team Members (17 members)
        $members = [
            ['name' => 'I Nyoman Cahyadi Wijaya', 'initials' => 'IW', 'institution' => 'Politeknik Negeri Bali', 'journals' => 'JSPP', 'role' => 'Editor', 'sinta_url' => 'https://sinta.kemdiktisaintek.go.id/', 'scopus_url' => 'https://www.scopus.com/pages/home', 'orcid_url' => 'https://orcid.org/', 'google_scholar_url' => 'https://scholar.google.co.id/', 'sort_order' => 0],
            ['name' => 'Daeng Sani Ferdiansyah', 'initials' => 'DF', 'institution' => 'Institut Agama Islam Hamzanwadi NW Pancor', 'journals' => 'JSPP', 'role' => 'Editor', 'sort_order' => 1],
            ['name' => 'Hilwa Aliyyah Fiddien', 'initials' => 'HF', 'institution' => 'Airlangga University', 'journals' => 'JCDDC, JNK, IJOLIDA +1', 'role' => 'Reviewer', 'sort_order' => 2],
            ['name' => 'Zahra Salsabilla Andira', 'initials' => 'ZA', 'institution' => 'Universitas Airlangga', 'journals' => 'IJOLIDA, IJAS', 'role' => 'Reviewer', 'sort_order' => 3],
            ['name' => 'Pedro Yohanes Kawer', 'initials' => 'PK', 'institution' => 'Dinas Pariwisata Raja Ampat', 'journals' => 'JSPP', 'role' => 'Reviewer', 'sort_order' => 4],
            ['name' => 'Lukman Ahmadi Bulkaini', 'initials' => 'LB', 'institution' => 'Politeknik Pariwisata Lombok', 'journals' => 'JSPP', 'role' => 'Reviewer', 'sort_order' => 5],
            ['name' => 'I Gusti Ayu Suci Nurtirtawatty', 'initials' => 'IN', 'institution' => 'Politeknik Negeri Bali', 'journals' => 'JSPP', 'role' => 'Reviewer', 'sort_order' => 6],
            ['name' => 'Vicky Hanoi', 'initials' => 'VH', 'institution' => 'Politeknik Negeri Bali', 'journals' => 'JSPP', 'role' => 'Reviewer', 'sort_order' => 7],
            ['name' => 'I Made Subaga', 'initials' => 'IS', 'institution' => 'Kuta Heritage managed by Accor', 'journals' => 'JSPP', 'role' => 'Reviewer', 'sort_order' => 8],
            ['name' => 'I Ketut Edi Artawan', 'initials' => 'IA', 'institution' => 'Taco Casa Group', 'journals' => 'JSPP', 'role' => 'Reviewer', 'sort_order' => 9],
            ['name' => 'Faisal Riza Hasbullah', 'initials' => 'FH', 'institution' => 'Balai Penjaminan Mutu Pendidikan', 'journals' => 'JPTP', 'role' => 'Reviewer', 'sort_order' => 10],
            ['name' => 'Ary Marheni', 'initials' => 'AM', 'institution' => 'Universitas Hindu Negeri Sugriwa', 'journals' => 'JSPP', 'role' => 'Reviewer', 'sort_order' => 11],
            ['name' => 'I Nengah Laba', 'initials' => 'IL', 'institution' => 'Universitas Dhyana Pura', 'journals' => 'JSET', 'role' => 'Reviewer', 'sort_order' => 12],
            ['name' => 'Wahyu Pradnyana', 'initials' => 'WP', 'institution' => 'Magister Pariwisata, Universitas Udayana', 'journals' => 'JSPP', 'role' => 'Reviewer', 'sort_order' => 13],
            ['name' => 'Alvina Wijayanto', 'initials' => 'AW', 'institution' => 'Universitas Airlangga', 'journals' => 'IJOLIDA', 'role' => 'Reviewer', 'sort_order' => 14],
            ['name' => 'Sadad Halim', 'initials' => 'SH', 'institution' => 'Manajemen Informatika', 'journals' => 'JASINTEK', 'role' => 'Reviewer', 'sort_order' => 15],
            ['name' => 'Muhammad Rif’ah', 'initials' => 'MR', 'institution' => 'Universitas Muhammadiyah Makassar', 'journals' => 'JPTP', 'role' => 'Reviewer', 'sort_order' => 16],
        ];
        foreach ($members as $m) {
            EjournalTeamMember::updateOrCreate(['name' => $m['name']], array_merge($m, ['is_published' => true]));
        }

        // 5. Portal Links
        $links = [
            ['label' => 'Beranda', 'url' => '#beranda', 'placement' => 'header', 'sort_order' => 0],
            ['label' => 'Jurnal', 'url' => '#jurnal', 'placement' => 'header', 'sort_order' => 1],
            ['label' => 'Prosiding', 'url' => '/ejournal/prosiding', 'placement' => 'header', 'sort_order' => 2],
            ['label' => 'Book', 'url' => '/ejournal/book', 'placement' => 'header', 'sort_order' => 3],
            ['label' => 'Reputable Journal', 'url' => '/ejournal/reputable-journals', 'placement' => 'header', 'sort_order' => 4],
            ['label' => 'Manajemen', 'url' => '#pengelola', 'placement' => 'header', 'sort_order' => 5],

            ['label' => 'Denpasar Institute', 'url' => '/', 'placement' => 'footer_important', 'sort_order' => 0],
            ['label' => 'Daftar Jurnal', 'url' => '#jurnal', 'placement' => 'footer_important', 'sort_order' => 1],
            ['label' => 'Tentang Kami', 'url' => '/', 'placement' => 'footer_important', 'sort_order' => 2],
            ['label' => 'Konsultan', 'url' => '/konsultan', 'placement' => 'footer_important', 'sort_order' => 3],
            ['label' => 'Bursa SDM', 'url' => '/bursa-sdm', 'placement' => 'footer_important', 'sort_order' => 4],
            ['label' => 'GRCS Club', 'url' => '/grcs-club', 'placement' => 'footer_important', 'sort_order' => 5],
            ['label' => 'News & Event', 'url' => '/berita', 'placement' => 'footer_important', 'sort_order' => 6],
            ['label' => 'Kontak Kami', 'url' => '#kontak', 'placement' => 'footer_important', 'sort_order' => 7],

            ['label' => 'Beranda', 'url' => '#beranda', 'placement' => 'footer_navigation', 'sort_order' => 0],
            ['label' => 'Daftar Jurnal', 'url' => '#jurnal', 'placement' => 'footer_navigation', 'sort_order' => 1],
            ['label' => 'Website Utama DI', 'url' => '/', 'placement' => 'footer_navigation', 'sort_order' => 2],
            ['label' => 'Portal Anggota', 'url' => '/backoffice/login', 'placement' => 'footer_navigation', 'sort_order' => 3],
        ];
        foreach ($links as $l) {
            EjournalPortalLink::updateOrCreate(
                ['label' => $l['label'], 'placement' => $l['placement']],
                array_merge($l, ['is_published' => true])
            );
        }

        // 6. Proceedings (3 proceedings dari ejournal)
        foreach ([
            ['ICST', 'International Conference on Science and Technology', 'IT & Computer Science', '978-623-8011-01-4', 'Denpasar Institute', '2026', 'Denpasar, Bali', 'https://ejournal.denpasarinstitute.com/index.php/ICST', 'https://ejournal.denpasarinstitute.com/index.php/ICST/issue/current', ['garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881', 'others' => 'https://scholar.google.com/']],
            ['ICTH', 'International Conference on Tourism and Hospitality', 'Tourism & Hospitality', '978-623-8011-02-1', 'Denpasar Institute', '2026', 'Denpasar, Bali', 'https://ejournal.denpasarinstitute.com/index.php/ICTH', 'https://ejournal.denpasarinstitute.com/index.php/ICTH/issue/current', ['garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/']],
            ['SNRI', 'Seminar Nasional Riset & Inovasi Berkelanjutan', 'Interdisciplinary', '978-623-8011-03-8', 'Denpasar Institute', '2026', 'Online / Hybrid', 'https://ejournal.denpasarinstitute.com/index.php/SNRI', 'https://ejournal.denpasarinstitute.com/index.php/SNRI/issue/current', ['garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881']],
        ] as $index => [$code, $title, $category, $isbnIssn, $organizer, $eventDate, $location, $detailUrl, $proceedingUrl, $indexingLinks]) {
            EjournalProceeding::updateOrCreate(['code' => $code], [
                'title' => $title,
                'category_id' => $catMap[$category] ?? null,
                'description' => $title . ' menghimpun makalah ilmiah hasil konferensi dan seminar akademik.',
                'isbn_issn' => $isbnIssn,
                'organizer' => $organizer,
                'event_date' => $eventDate,
                'location' => $location,
                'publisher' => 'Denpasar Institute Press',
                'indexing_links' => $indexingLinks,
                'detail_url' => $detailUrl,
                'proceeding_url' => $proceedingUrl,
                'sort_order' => $index,
                'is_published' => true,
            ]);
        }

        // 7. Partners (12 partners dari ejournal)
        foreach ([
            ['The Hotel School', 'MITRA INDUSTRI', 1, 0],
            ['Four Star by Trans Hotel', 'MITRA INDUSTRI', 1, 1],
            ['Ausbildung', 'MITRA INDUSTRI', 1, 2],
            ['Amnaya Resort Bali', 'MITRA INDUSTRI', 1, 3],
            ['Marriott International', 'MITRA INDUSTRI', 1, 4],
            ['Denpasar Institute Press', 'MITRA AKADEMIK', 1, 5],
            ['GCOM Education', 'MITRA INTERNASIONAL', 2, 0],
            ['Bursa SDM Indonesia', 'MITRA INTERNASIONAL', 2, 1],
            ['Bali Language Art & Culture', 'MITRA INTERNASIONAL', 2, 2],
            ['TAFE', 'MITRA INTERNASIONAL', 2, 3],
            ['The Hotel School Sydney', 'MITRA INTERNASIONAL', 2, 4],
            ['Ausbildung Jerman', 'MITRA INTERNASIONAL', 2, 5],
        ] as [$name, $category, $rowNumber, $sortOrder]) {
            EjournalPartner::updateOrCreate(['name' => $name], [
                'category' => $category,
                'row_number' => $rowNumber,
                'sort_order' => $sortOrder,
                'is_published' => true,
            ]);
        }

        // 8. Sample Manager Application
        if (EjournalManagerApplication::count() === 0) {
            EjournalManagerApplication::create([
                'full_name' => 'I Made Danuyasa',
                'whatsapp' => '085858777754',
                'affiliation' => 'denpasar institute',
                'email' => 'danu.yasa09@gmail.com',
                'address' => 'jl gn Andakasa',
                'field_of_study' => 'ekonomi',
                'has_editorial_experience' => false,
                'roles' => ['Journal Manager'],
                'journals' => ['Jurnal Sains Ekonomi dan Akuntansi (JSEA)'],
                'short_profile' => 'test',
                'orcid_id' => '369',
                'sinta_id' => '369',
                'scopus_id' => '369',
                'google_scholar_id' => '369',
                'willing_to_be_listed' => true,
            ]);
        }

        // 7. Pastikan 4 Role Internal Staf Backoffice terdaftar rapi (Super Admin, Admin DI, Admin Finance, Admin Jurnal)
        if (\Illuminate\Support\Facades\Schema::hasTable('roles')) {
            $internalRoles = [
                [
                    'slug'        => 'superadmin',
                    'name'        => 'Super Admin',
                    'category'    => 'internal',
                    'description' => 'Akses penuh ke seluruh menu: Denpasar Institute, Keuangan, E-Journal, dan Kelola Admin & Role.',
                    'badge_color' => '#CC0000',
                    'icon'        => 'fa-crown',
                    'is_system'   => true,
                    'is_active'   => true,
                    'order'       => 1,
                ],
                [
                    'slug'        => 'admin',
                    'name'        => 'Admin DI',
                    'category'    => 'internal',
                    'description' => 'Fokus operasional Denpasar Institute: penerimaan peserta (admission), berita, event, konsultan, GRCS, divisi, dan pengaturan website DI.',
                    'badge_color' => '#2563eb',
                    'icon'        => 'fa-user-tie',
                    'is_system'   => true,
                    'is_active'   => true,
                    'order'       => 2,
                ],
                [
                    'slug'        => 'finance',
                    'name'        => 'Admin Finance',
                    'category'    => 'internal',
                    'description' => 'Fokus manajemen keuangan: Keuangan Umum, Keuangan Program, dan Kategori Keuangan.',
                    'badge_color' => '#16a34a',
                    'icon'        => 'fa-calculator',
                    'is_system'   => true,
                    'is_active'   => true,
                    'order'       => 3,
                ],
                [
                    'slug'        => 'jurnal',
                    'name'        => 'Admin Jurnal',
                    'category'    => 'internal',
                    'description' => 'Fokus backoffice E-Journal: Jurnal & Reputable, Kategori Jurnal, Prosiding, Tim Pengelola, Pendaftar Pengelola, dan Pengaturan E-Journal.',
                    'badge_color' => '#0ea5e9',
                    'icon'        => 'fa-book-open',
                    'is_system'   => true,
                    'is_active'   => true,
                    'order'       => 4,
                ],
            ];

            foreach ($internalRoles as $rData) {
                \App\Models\Role::updateOrCreate(['slug' => $rData['slug']], $rData);
            }
        }

        // 9. Books catalog (import from JSON only when table is empty)
        if (EjournalBook::count() === 0) {
            app(BookCatalogService::class)->importFromJson();
        }
    }
}
