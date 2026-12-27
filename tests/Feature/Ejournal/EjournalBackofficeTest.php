<?php

namespace Tests\Feature\Ejournal;

use App\Models\Ejournal\EjournalBook;
use App\Models\Ejournal\EjournalCategory;
use App\Models\Ejournal\EjournalJournal;
use App\Models\Ejournal\EjournalManagerApplication;
use App\Models\Ejournal\EjournalPartner;
use App\Models\Ejournal\EjournalPortalLink;
use App\Models\Ejournal\EjournalProceeding;
use App\Models\Ejournal\EjournalSiteSetting;
use App\Models\Ejournal\EjournalTeamMember;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EjournalBackofficeTest extends TestCase
{
    private User $jurnalUser;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('local');

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        Config::set('database.connections.sqlite.foreign_key_constraints', true);

        DB::purge('sqlite');

        $this->createDefaultTables();
        $this->createEjournalTables();

        $this->jurnalUser = User::forceCreate([
            'name' => 'Admin Jurnal Test',
            'email' => 'jurnal@test.local',
            'password' => bcrypt('password123'),
            'role' => 'jurnal',
            'is_active' => true,
        ]);
    }

    private function createDefaultTables(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('jurnal');
            $table->boolean('is_active')->default(true);
            $table->string('verification_status')->nullable();
            $table->timestamps();
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general');
            $table->string('label')->nullable();
            $table->timestamps();
        });
    }

    private function createEjournalTables(): void
    {
        Schema::create('ejournal_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('ejournal_journals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('ejournal_categories')->nullOnDelete();
            $table->string('code')->unique();
            $table->string('title');
            $table->text('description');
            $table->string('issn')->nullable();
            $table->string('publisher')->nullable();
            $table->string('official_email')->nullable();
            $table->json('indexing_links')->nullable();
            $table->string('journal_url', 2048)->nullable();
            $table->string('cover')->nullable();
            $table->string('ojs_url', 2048)->nullable();
            $table->string('submission_url', 2048)->nullable();
            $table->boolean('is_reputable')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('ejournal_proceedings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('ejournal_categories')->nullOnDelete();
            $table->string('code')->unique();
            $table->string('title');
            $table->text('description');
            $table->string('isbn_issn')->nullable();
            $table->string('organizer')->nullable();
            $table->string('event_date')->nullable();
            $table->string('location')->nullable();
            $table->string('publisher')->nullable();
            $table->json('indexing_links')->nullable();
            $table->string('detail_url', 2048)->nullable();
            $table->string('proceeding_url', 2048)->nullable();
            $table->string('cover')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('ejournal_team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('initials', 4);
            $table->string('institution');
            $table->string('journals')->nullable();
            $table->string('role');
            $table->string('photo')->nullable();
            $table->string('sinta_url', 2048)->nullable();
            $table->string('scopus_url', 2048)->nullable();
            $table->string('orcid_url', 2048)->nullable();
            $table->string('google_scholar_url', 2048)->nullable();
            $table->string('others_url', 2048)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('ejournal_manager_applications', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('whatsapp', 50);
            $table->string('affiliation')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('field_of_study')->nullable();
            $table->boolean('has_editorial_experience')->nullable();
            $table->json('roles')->nullable();
            $table->json('journals')->nullable();
            $table->text('short_profile')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('orcid_id', 100)->nullable();
            $table->string('sinta_id', 100)->nullable();
            $table->string('scopus_id', 100)->nullable();
            $table->string('google_scholar_id', 100)->nullable();
            $table->boolean('willing_to_be_listed')->default(true);
            $table->string('statement_letter_path')->nullable();
            $table->string('cv_path')->nullable();
            $table->timestamps();
        });

        Schema::create('ejournal_portal_links', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->string('url', 2048);
            $table->string('placement');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('ejournal_partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category')->default('MITRA INDUSTRI');
            $table->unsignedTinyInteger('row_number')->default(1);
            $table->string('logo')->nullable();
            $table->string('url', 2048)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('ejournal_site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->default('Denpasar Institute');
            $table->string('tagline')->default('Research & Innovation');
            $table->string('hero_title')->default('E-Journal Denpasar Institute');
            $table->string('hero_subtitle')->default('Portal Resmi Jurnal Ilmiah');
            $table->string('hero_note')->default('Catatan');
            $table->string('logo')->nullable();
            $table->string('banner')->nullable();
            $table->json('hero_slides')->nullable();
            $table->string('email')->default('info@denpasarinstitute.id');
            $table->string('location')->default('Denpasar, Bali');
            $table->text('footer_description')->nullable();
            $table->text('footer_note')->nullable();
            $table->string('submission_url', 2048)->nullable();
            $table->string('member_url', 2048)->nullable();
            $table->string('manager_url', 2048)->nullable();
            $table->boolean('journal_shuffle_on_load')->default(false);
            $table->boolean('journal_auto_shuffle')->default(false);
            $table->unsignedSmallInteger('journal_shuffle_interval_seconds')->default(5);
            $table->timestamps();
        });

        Schema::create('ejournal_books', function (Blueprint $table) {
            $table->id();
            $table->string('title', 500);
            $table->string('slug', 255)->unique();
            $table->string('category', 120)->default('Buku Ilmiah')->index();
            $table->unsignedBigInteger('price')->default(0);
            $table->string('price_formatted', 100)->default('Hubungi Kami');
            $table->string('price_raw', 100)->nullable();
            $table->unsignedBigInteger('discount_price')->default(0);
            $table->string('discount_price_formatted', 100)->nullable();
            $table->string('cover_url', 2048)->nullable();
            $table->string('cover_path', 500)->nullable();
            $table->string('cover_back_url', 2048)->nullable();
            $table->string('cover_back_path', 500)->nullable();
            $table->longText('table_of_contents')->nullable();
            $table->string('table_of_contents_file_url', 2048)->nullable();
            $table->string('table_of_contents_file_path', 500)->nullable();
            $table->text('authors')->nullable();
            $table->string('isbn', 120)->nullable()->index();
            $table->string('detail_url', 2048)->nullable();
            $table->json('specs')->nullable();
            $table->json('synopsis')->nullable();
            $table->string('seller_name', 255)->nullable();
            $table->string('seller_whatsapp', 60)->nullable();
            $table->text('seller_address')->nullable();
            $table->text('seller_ktp')->nullable();
            $table->string('seller_bank_name', 120)->nullable();
            $table->text('seller_bank_account')->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function test_jurnal_role_can_view_dashboard_with_ejournal_stats(): void
    {
        $cat = EjournalCategory::create(['name' => 'Teknologi', 'sort_order' => 0]);
        EjournalJournal::create([
            'category_id' => $cat->id,
            'code' => 'JTEST',
            'title' => 'Journal Test',
            'description' => 'Desc',
            'is_reputable' => true,
            'is_published' => true,
            'sort_order' => 0,
        ]);
        EjournalProceeding::create([
            'category_id' => $cat->id,
            'code' => 'PTEST',
            'title' => 'Proceeding Test',
            'description' => 'Desc',
            'is_published' => true,
            'sort_order' => 0,
        ]);
        EjournalTeamMember::create([
            'name' => 'Dr. Test',
            'initials' => 'DT',
            'institution' => 'DI',
            'role' => 'Editor',
            'is_published' => true,
        ]);
        EjournalManagerApplication::create([
            'full_name' => 'Calon Pengelola',
            'whatsapp' => '08123456789',
            'willing_to_be_listed' => true,
        ]);

        $response = $this->actingAs($this->jurnalUser)->get(route('backoffice.dashboard'));
        $response->assertOk();
        $response->assertSee('Ringkasan Portal E-Journal');
        $response->assertSee('Jurnal &amp; Prosiding Terbit', false);
        $response->assertSee('Calon Pengelola');
    }

    public function test_journal_dynamic_indexing_links_filters_and_bulk_delete(): void
    {
        $this->actingAs($this->jurnalUser);

        // Duplicate normalized indexing label must fail validation
        $this->post(route('backoffice.ejournal.journals.store'), [
            'code' => 'DUP1',
            'title' => 'Duplicate Test',
            'description' => 'Desc',
            'indexing_items_present' => 1,
            'indexing_items' => [
                ['label' => 'SINTA', 'url' => 'https://sinta.kemdiktisaintek.go.id/a'],
                ['label' => 'sinta', 'url' => 'https://sinta.kemdiktisaintek.go.id/b'],
            ],
        ])->assertSessionHasErrors('indexing_items');

        // Store with built-in + custom indexer
        $this->post(route('backoffice.ejournal.journals.store'), [
            'code' => 'J1',
            'title' => 'Journal One',
            'description' => 'Desc',
            'is_published' => '1',
            'indexing_items_present' => 1,
            'indexing_items' => [
                ['label' => 'SINTA', 'url' => 'https://sinta.kemdiktisaintek.go.id/1'],
                ['label' => 'DOAJ', 'url' => 'https://doaj.org/toc/1234'],
            ],
        ])->assertRedirect();

        $j1 = EjournalJournal::where('code', 'J1')->firstOrFail();
        $this->assertSame([
            'sinta' => 'https://sinta.kemdiktisaintek.go.id/1',
            'DOAJ' => 'https://doaj.org/toc/1234',
        ], $j1->indexing_links);

        // Clearing all indexing items sets indexing_links to null
        $this->put(route('backoffice.ejournal.journals.update', $j1->id), [
            'code' => 'J1',
            'title' => 'Journal One',
            'description' => 'Desc',
            'indexing_items_present' => 1,
        ])->assertRedirect();
        $this->assertNull($j1->fresh()->indexing_links);

        // Status filter view works
        $j2 = EjournalJournal::create([
            'code' => 'J2',
            'title' => 'Published Journal',
            'description' => 'Desc',
            'is_published' => true,
        ]);
        $this->get(route('backoffice.ejournal.journals.index', ['status' => 'draft']))
            ->assertOk()
            ->assertSee('Journal One')
            ->assertDontSee('Published Journal');

        // Bulk delete
        $this->delete(route('backoffice.ejournal.journals.bulk-destroy'), [
            'ids' => [$j1->id, $j2->id],
        ])->assertRedirect();
        $this->assertSame(0, EjournalJournal::count());
    }

    public function test_proceeding_indexing_links_and_bulk_delete(): void
    {
        $this->actingAs($this->jurnalUser);

        $this->post(route('backoffice.ejournal.proceedings.store'), [
            'code' => 'PROC1',
            'title' => 'Proc One',
            'description' => 'Desc',
            'is_published' => '1',
            'indexing_items_present' => 1,
            'indexing_items' => [
                ['label' => 'Scopus', 'url' => 'https://www.scopus.com/source/1'],
                ['label' => 'IEEE Xplore', 'url' => 'https://ieeexplore.ieee.org/1'],
            ],
        ])->assertRedirect();

        $p = EjournalProceeding::where('code', 'PROC1')->firstOrFail();
        $this->assertSame([
            'scopus' => 'https://www.scopus.com/source/1',
            'IEEE Xplore' => 'https://ieeexplore.ieee.org/1',
        ], $p->indexing_links);

        $this->get(route('backoffice.ejournal.proceedings.index', ['q' => 'PROC1', 'status' => 'published']))
            ->assertOk()
            ->assertSee('Proc One');

        $this->delete(route('backoffice.ejournal.proceedings.bulk-destroy'), ['ids' => [$p->id]])
            ->assertRedirect();
        $this->assertSame(0, EjournalProceeding::count());
    }

    public function test_settings_hero_slides_reorder_delete_and_action_urls(): void
    {
        $this->actingAs($this->jurnalUser);

        EjournalSiteSetting::current();

        // Upload 2 slides + action URLs
        $this->put(route('backoffice.ejournal.settings.update'), [
            'site_name' => 'Denpasar Institute',
            'tagline' => 'Research',
            'hero_title' => 'Hero',
            'hero_subtitle' => 'Sub',
            'hero_note' => 'Note',
            'email' => 'info@denpasarinstitute.id',
            'location' => 'Denpasar',
            'footer_description' => 'Footer desc',
            'footer_note' => 'Footer note',
            'submission_url' => 'https://example.com/submit',
            'member_url' => 'https://example.com/member',
            'manager_url' => 'https://example.com/manager',
            'journal_shuffle_interval_seconds' => 10,
            'hero_slides_present' => 1,
            'hero_slides' => [
                UploadedFile::fake()->image('slide1.jpg'),
                UploadedFile::fake()->image('slide2.jpg'),
            ],
        ])->assertRedirect();

        $settings = EjournalSiteSetting::current()->fresh();
        $this->assertSame('https://example.com/submit', $settings->submission_url);
        $this->assertSame('https://example.com/member', $settings->member_url);
        $this->assertSame('https://example.com/manager', $settings->manager_url);
        $this->assertCount(2, $settings->hero_slides);
        [$s1, $s2] = $settings->hero_slides;
        Storage::disk('public')->assertExists($s1);
        Storage::disk('public')->assertExists($s2);

        // Remove slide 1, keep slide 2, and ensure injected path is ignored
        $this->put(route('backoffice.ejournal.settings.update'), [
            'site_name' => 'Denpasar Institute',
            'tagline' => 'Research',
            'hero_title' => 'Hero',
            'hero_subtitle' => 'Sub',
            'hero_note' => 'Note',
            'email' => 'info@denpasarinstitute.id',
            'location' => 'Denpasar',
            'footer_description' => 'Footer desc',
            'footer_note' => 'Footer note',
            'journal_shuffle_interval_seconds' => 10,
            'hero_slides_present' => 1,
            'existing_hero_slides' => [$s2, 'evil/injected.jpg'],
        ])->assertRedirect();

        $settings = $settings->fresh();
        $this->assertSame([$s2], $settings->hero_slides);
        Storage::disk('public')->assertMissing($s1);
        Storage::disk('public')->assertExists($s2);

        $this->get(route('backoffice.ejournal.settings.index'))
            ->assertOk()
            ->assertSee('https://example.com/submit')
            ->assertSee('Gambar Slider Hero');
    }

    public function test_links_and_partners_crud_toggle_svg_and_validation(): void
    {
        $this->actingAs($this->jurnalUser);

        // Reject bad portal link URL
        $this->post(route('backoffice.ejournal.links.store'), [
            'label' => 'Bad',
            'url' => 'javascript:alert(1)',
            'placement' => 'header',
        ])->assertSessionHasErrors('url');

        // Create, update, toggle, bulk delete link
        $this->post(route('backoffice.ejournal.links.store'), [
            'label' => 'Prosiding',
            'url' => '/ejournal/prosiding',
            'placement' => 'header',
            'sort_order' => 2,
            'is_published' => '1',
        ])->assertRedirect();

        $link = EjournalPortalLink::firstOrFail();
        $this->assertTrue($link->is_published);

        $this->put(route('backoffice.ejournal.links.update', $link->id), [
            'label' => 'Prosiding Baru',
            'url' => '#prosiding',
            'placement' => 'footer_navigation',
            'sort_order' => 5,
        ])->assertRedirect();

        $link->refresh();
        $this->assertSame('Prosiding Baru', $link->label);
        $this->assertFalse($link->is_published);

        $this->patch(route('backoffice.ejournal.links.toggle', $link->id))->assertRedirect();
        $this->assertTrue($link->fresh()->is_published);

        $this->delete(route('backoffice.ejournal.links.bulk-destroy'), ['ids' => [$link->id]])->assertRedirect();
        $this->assertSame(0, EjournalPortalLink::count());

        // Partner with custom category + SVG logo + sort_order + toggle + edit + delete
        $svg = UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"></svg>');
        $this->post(route('backoffice.ejournal.partners.store'), [
            'name' => 'Mitra SVG',
            'category' => 'MITRA PEMERINTAH',
            'row_number' => 2,
            'sort_order' => 7,
            'url' => 'https://mitra.example.com',
            'logo' => $svg,
            'is_published' => '1',
        ])->assertRedirect();

        $partner = EjournalPartner::firstOrFail();
        $this->assertSame('MITRA PEMERINTAH', $partner->category);
        $this->assertSame(7, $partner->sort_order);
        Storage::disk('public')->assertExists($partner->logo);

        $oldLogo = $partner->logo;
        $this->put(route('backoffice.ejournal.partners.update', $partner->id), [
            'name' => 'Mitra Updated',
            'category' => 'MITRA AKADEMIK',
            'row_number' => 1,
            'sort_order' => 1,
            'remove_logo' => '1',
        ])->assertRedirect();

        $partner->refresh();
        $this->assertSame('Mitra Updated', $partner->name);
        $this->assertFalse($partner->is_published);
        $this->assertNull($partner->logo);
        Storage::disk('public')->assertMissing($oldLogo);

        $this->patch(route('backoffice.ejournal.partners.toggle', $partner->id))->assertRedirect();
        $this->assertTrue($partner->fresh()->is_published);

        $this->delete(route('backoffice.ejournal.partners.bulk-destroy'), ['ids' => [$partner->id]])->assertRedirect();
        $this->assertSame(0, EjournalPartner::count());
    }

    public function test_application_edit_private_download_and_legacy_public_fallback(): void
    {
        $this->actingAs($this->jurnalUser);

        Storage::disk('public')->put('ejournal/manager-applications/cvs/legacy.pdf', 'legacy-cv');

        $app = EjournalManagerApplication::create([
            'full_name' => 'Dr. Awal',
            'whatsapp' => '0811111111',
            'willing_to_be_listed' => false,
            'cv_path' => 'ejournal/manager-applications/cvs/legacy.pdf',
        ]);

        // Legacy file on public disk is still downloadable via authenticated route
        $this->get(route('backoffice.ejournal.applications.download', [$app->id, 'cv']))
            ->assertOk();

        // Update with new private CV on local disk + willing_to_be_listed = true
        $newCv = UploadedFile::fake()->create('new-cv.pdf', 100, 'application/pdf');
        $this->put(route('backoffice.ejournal.applications.update', $app->id), [
            'full_name' => 'Dr. Revisi',
            'whatsapp' => '0822222222',
            'roles' => ['Editor', 'Reviewer'],
            'journals' => ['Journal Test (JT)'],
            'has_editorial_experience' => '1',
            'willing_to_be_listed' => '1',
            'cv' => $newCv,
        ])->assertRedirect();

        $app->refresh();
        $this->assertSame('Dr. Revisi', $app->full_name);
        $this->assertTrue($app->willing_to_be_listed);
        $this->assertTrue($app->has_editorial_experience);
        $this->assertSame(['Editor', 'Reviewer'], $app->roles);
        $this->assertSame(['Journal Test (JT)'], $app->journals);
        Storage::disk('public')->assertMissing('ejournal/manager-applications/cvs/legacy.pdf');
        Storage::disk('local')->assertExists($app->cv_path);

        $this->get(route('backoffice.ejournal.applications.index', ['listed' => 'yes']))
            ->assertOk()
            ->assertSee('Dr. Revisi');

        $cvPath = $app->cv_path;
        $this->delete(route('backoffice.ejournal.applications.bulk-destroy'), ['ids' => [$app->id]])->assertRedirect();
        $this->assertSame(0, EjournalManagerApplication::count());
        Storage::disk('local')->assertMissing($cvPath);
    }

    public function test_categories_and_team_views_filters_and_bulk_delete(): void
    {
        $this->actingAs($this->jurnalUser);

        $cat = EjournalCategory::create(['name' => 'Ekonomi', 'sort_order' => 1]);
        $this->get(route('backoffice.ejournal.categories.index'))
            ->assertOk()
            ->assertSee('Ekonomi');
        $this->post(route('backoffice.ejournal.categories.store'), ['name' => 'Neg', 'sort_order' => -1])
            ->assertSessionHasErrors('sort_order');
        $this->delete(route('backoffice.ejournal.categories.bulk-destroy'), ['ids' => [$cat->id]])->assertRedirect();
        $this->assertSame(0, EjournalCategory::count());

        $ed = EjournalTeamMember::create([
            'name' => 'Dr. Editor',
            'initials' => 'DE',
            'institution' => 'DI',
            'role' => 'Editor',
            'is_published' => true,
        ]);
        $rev = EjournalTeamMember::create([
            'name' => 'Dr. Reviewer',
            'initials' => 'DR',
            'institution' => 'UNUD',
            'role' => 'Reviewer',
            'is_published' => false,
        ]);

        $this->get(route('backoffice.ejournal.team.index', ['role' => 'Editor', 'status' => 'published', 'q' => 'Editor']))
            ->assertOk()
            ->assertSee('Dr. Editor')
            ->assertDontSee('Dr. Reviewer');

        $this->delete(route('backoffice.ejournal.team.bulk-destroy'), ['ids' => [$ed->id, $rev->id]])->assertRedirect();
        $this->assertSame(0, EjournalTeamMember::count());
    }

    public function test_books_crud_encryption_orphan_cleanup_and_sync_preserves_internal_data(): void
    {
        $this->actingAs($this->jurnalUser);

        $cover1 = UploadedFile::fake()->image('cover1.jpg');
        $toc1 = UploadedFile::fake()->create('toc1.pdf', 50, 'application/pdf');

        $this->post(route('backoffice.ejournal.books.store'), [
            'title' => 'Buku Uji Database',
            'category' => 'Buku Referensi',
            'price' => '125000',
            'discount_price' => '99000',
            'authors' => 'Dr. Uji',
            'isbn' => '978-623-0001',
            'synopsis' => "Paragraf satu.\n\nParagraf dua.",
            'cover_file' => $cover1,
            'table_of_contents_file' => $toc1,
            'seller_name' => 'Penjual Uji',
            'seller_wa' => '081234567890',
            'seller_ktp' => '5171010101010001',
            'seller_bank_name' => 'BCA',
            'seller_bank_account' => '1234567890',
            'is_published' => '1',
        ])->assertRedirect();

        $book = EjournalBook::where('slug', 'buku-uji-database')->firstOrFail();
        $this->assertSame('Rp 125.000', $book->price_formatted);
        $this->assertSame('Rp 99.000', $book->discount_price_formatted);
        $this->assertSame(['Paragraf satu.', 'Paragraf dua.'], $book->synopsis);
        Storage::disk('public')->assertExists($book->cover_path);
        Storage::disk('public')->assertExists($book->table_of_contents_file_path);

        // Seller sensitive columns must be encrypted in raw DB and hidden in JSON
        $rawRow = DB::table('ejournal_books')->where('id', $book->id)->first();
        $this->assertNotSame('5171010101010001', $rawRow->seller_ktp);
        $this->assertNotSame('1234567890', $rawRow->seller_bank_account);
        $this->assertSame('5171010101010001', $book->seller_ktp);
        $this->assertSame('1234567890', $book->seller_bank_account);
        $this->assertArrayNotHasKey('seller_ktp', $book->toArray());
        $this->assertArrayNotHasKey('seller_bank_account', $book->toArray());

        // Edit without uploading a new file keeps existing uploaded cover intact
        $oldCover = $book->cover_path;
        $oldToc = $book->table_of_contents_file_path;
        $this->put(route('backoffice.ejournal.books.update', $book->slug), [
            'title' => 'Buku Uji Database Revisi',
            'category' => 'Buku Ajar',
            'price' => 'Gratis',
            'cover_url' => '',
            'is_published' => '1',
        ])->assertRedirect();

        $book->refresh();
        $this->assertSame('Buku Uji Database Revisi', $book->title);
        $this->assertSame('Gratis', $book->price_formatted);
        $this->assertSame($oldCover, $book->cover_path);
        Storage::disk('public')->assertExists($oldCover);

        // Replacing cover deletes old cover file
        $cover2 = UploadedFile::fake()->image('cover2.jpg');
        $this->put(route('backoffice.ejournal.books.update', $book->slug), [
            'title' => 'Buku Uji Database Revisi',
            'category' => 'Buku Ajar',
            'price' => '150000',
            'cover_file' => $cover2,
            'is_published' => '0',
        ])->assertRedirect();

        $book->refresh();
        $this->assertFalse($book->is_published);
        Storage::disk('public')->assertMissing($oldCover);
        Storage::disk('public')->assertExists($book->cover_path);

        // Sync preserves draft status, local cover, specs, synopsis, and seller data
        Http::fake([
            'https://penerbityaguwipa.com/catalog?page=1' => Http::response(
                '<html><body>'
                . '<a href="https://penerbityaguwipa.com/catalog/buku-uji-database">'
                . '<h2 class="h2catalog">Buku Uji Database Sync</h2>'
                . '<span class="pricecatalog">Rp 175.000</span>'
                . '<img src="https://penerbityaguwipa.com/cover-remote.png" />'
                . '</a>'
                . '<a href="https://penerbityaguwipa.com/catalog/buku-baru-sync">'
                . '<h2 class="h2catalog">Buku Baru Sync</h2>'
                . '<span class="pricecatalog">Rp 85.000</span>'
                . '<img src="https://penerbityaguwipa.com/baru.png" />'
                . '</a>'
                . '</body></html>',
                200,
            ),
        ]);

        $this->artisan('ejournal:sync-books')->assertSuccessful();

        $book->refresh();
        $this->assertSame('Buku Uji Database Sync', $book->title);
        $this->assertSame('Rp 175.000', $book->price_formatted);
        $this->assertFalse($book->is_published);
        $this->assertNotNull($book->cover_path);
        $this->assertNull($book->cover_url);
        $this->assertSame('Penjual Uji', $book->seller_name);
        $this->assertSame('5171010101010001', $book->seller_ktp);

        $syncedNew = EjournalBook::where('slug', 'buku-baru-sync')->firstOrFail();
        $this->assertTrue($syncedNew->is_published);
        $this->assertSame('Rp 85.000', $syncedNew->price_formatted);

        // Backoffice index & filter work with SQL pagination
        $this->get(route('backoffice.ejournal.books.index', ['q' => 'Sync', 'status' => 'draft']))
            ->assertOk()
            ->assertSee('Buku Uji Database Sync')
            ->assertDontSee('Buku Baru Sync');

        // Toggle publish & delete cleans up all stored files
        $this->patch(route('backoffice.ejournal.books.toggle', $book->slug))->assertRedirect();
        $this->assertTrue($book->fresh()->is_published);

        $finalCover = $book->cover_path;
        $this->delete(route('backoffice.ejournal.books.destroy', $book->slug))->assertRedirect();
        $this->assertDatabaseMissing('ejournal_books', ['id' => $book->id]);
        Storage::disk('public')->assertMissing($finalCover);
        Storage::disk('public')->assertMissing($oldToc);
    }
}
