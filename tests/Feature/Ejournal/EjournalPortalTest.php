<?php

namespace Tests\Feature\Ejournal;

use App\Models\Ejournal\EjournalCategory;
use App\Models\Ejournal\EjournalJournal;
use App\Models\Ejournal\EjournalManagerApplication;
use App\Models\Ejournal\EjournalProceeding;
use App\Models\Ejournal\EjournalSiteSetting;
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

        Config::set('database.connections.ejournal', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]);

        DB::purge('ejournal');

        Artisan::call('migrate', [
            '--database' => 'ejournal',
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
            ->assertOk();
    }

    public function test_public_can_submit_manager_application_and_reputable_journal(): void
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

        $this->assertDatabaseHas('journals', [
            'code' => 'IJT-TEST',
            'is_reputable' => 1,
            'is_published' => 0,
        ], 'ejournal');
    }
}
