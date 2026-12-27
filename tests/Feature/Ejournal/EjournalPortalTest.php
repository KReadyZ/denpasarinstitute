<?php

namespace Tests\Feature\Ejournal;

use App\Models\Ejournal\EjournalBook;
use App\Models\Ejournal\EjournalCategory;
use App\Models\Ejournal\EjournalJournal;
use App\Models\Ejournal\EjournalManagerApplication;
use App\Models\Ejournal\EjournalProceeding;
use App\Models\Ejournal\EjournalSiteSetting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EjournalPortalTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('local');

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        Config::set('database.connections.sqlite.foreign_key_constraints', true);

        DB::purge('sqlite');

        Artisan::call('migrate', [
            '--path' => 'database/migrations/ejournal',
            '--force' => true,
        ]);

        EjournalSiteSetting::current();
    }

    public function test_ejournal_public_pages_render_from_separated_migrations(): void
    {
        $category = EjournalCategory::create(['name' => 'IT & Computer Science', 'sort_order' => 0]);

        EjournalJournal::create([
            'category_id' => $category->id,
            'code' => 'JASINTEK',
            'title' => 'Jurnal Aplikasi dan Inovasi IPTEK',
            'description' => 'Deskripsi uji portal ejournal.',
            'is_reputable' => false,
            'is_published' => true,
            'sort_order' => 0,
        ]);

        EjournalJournal::create([
            'category_id' => $category->id,
            'code' => 'JISTI',
            'title' => 'Journal of Intelligent Systems',
            'description' => 'Deskripsi jurnal bereputasi.',
            'is_reputable' => true,
            'is_published' => true,
            'sort_order' => 1,
        ]);

        EjournalProceeding::create([
            'category_id' => $category->id,
            'code' => 'ICST',
            'title' => 'International Conference on Science and Technology',
            'description' => 'Deskripsi prosiding.',
            'is_published' => true,
            'sort_order' => 0,
        ]);

        EjournalBook::create([
            'title' => 'Buku Uji Portal',
            'slug' => 'buku-uji-portal',
            'category' => 'Buku Teks',
            'price' => 95000,
            'price_formatted' => 'Rp 95.000',
            'specs' => ['Penerbit' => 'Denpasar Institute'],
            'synopsis' => ['Sinopsis uji.'],
            'is_published' => true,
        ]);

        $this->get(route('ejournal.home'))
            ->assertOk()
            ->assertSee('JASINTEK');

        $this->get(route('ejournal.proceedings.index'))
            ->assertOk()
            ->assertSee('ICST');

        $this->get(route('ejournal.reputable-journals.index'))
            ->assertOk()
            ->assertSee('JISTI');

        $this->get(route('ejournal.books.index'))
            ->assertOk()
            ->assertSee('Buku Uji Portal')
            ->assertSee('ejournal-assets/books.css', false);

        $this->get(route('ejournal.books.show', 'buku-uji-portal'))
            ->assertOk()
            ->assertSee('Buku Uji Portal')
            ->assertSee('ejournal-assets/books.css', false);
    }

    public function test_public_can_submit_manager_application_reputable_journal_and_book(): void
    {
        $this->post(route('ejournal.manager-applications.store'), [
            'full_name' => 'Dr. Test Reviewer',
            'whatsapp' => '081234567890',
            'affiliation' => 'Denpasar Institute',
            'email' => 'reviewer@example.com',
            'roles' => ['Reviewer'],
            'willing_to_be_listed' => 1,
        ])->assertRedirect(route('ejournal.home') . '#pengelola');

        $this->assertSame(1, EjournalManagerApplication::count());

        $this->post(route('ejournal.reputable-journals.store'), [
            'title' => 'International Journal of Testing',
            'code' => 'IJT-TEST',
            'description' => 'Jurnal uji reputasi.',
        ])->assertRedirect(route('ejournal.reputable-journals.index'));

        $this->assertDatabaseHas('ejournal_journals', [
            'code' => 'IJT-TEST',
            'is_reputable' => 1,
            'is_published' => 0,
        ]);

        $this->post(route('ejournal.books.store'), [
            'title' => 'Buku Pengajuan Publik',
            'category' => 'Buku Monograf',
            'authors' => 'Penulis Uji',
            'description' => 'Deskripsi buku pengajuan publik.',
            'price' => '80000',
            'seller_name' => 'Penjual Publik',
            'seller_wa' => '081234567891',
            'seller_ktp' => '5171020202020002',
            'seller_bank_account' => '9876543210',
            'cover_front' => UploadedFile::fake()->image('front.jpg'),
        ])->assertRedirect(route('ejournal.books.index'));

        $submitted = EjournalBook::where('slug', 'buku-pengajuan-publik')->firstOrFail();
        $this->assertFalse($submitted->is_published);
        Storage::disk('public')->assertExists($submitted->cover_path);
        $raw = DB::table('ejournal_books')->where('id', $submitted->id)->first();
        $this->assertNotSame('5171020202020002', $raw->seller_ktp);
        $this->assertSame('5171020202020002', $submitted->seller_ktp);

        // Draft books must not be accessible on public detail route
        $this->get(route('ejournal.books.show', $submitted->slug))->assertNotFound();
    }
}
