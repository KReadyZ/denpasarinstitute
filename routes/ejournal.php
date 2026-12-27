<?php

/*
|--------------------------------------------------------------------------
| E-Journal Module Routes (Public Portal & Backoffice)
|--------------------------------------------------------------------------
|
| Seluruh route khusus fitur E-Journal dipisahkan di file ini agar
| pengembangan modul E-Journal tidak bercampur dengan route utama DI.
| File ini di-load dari routes/web.php.
|
*/

use App\Http\Controllers\Ejournal\Backoffice\BookController as EjournalBookController;
use App\Http\Controllers\Ejournal\Backoffice\CategoryController as EjournalCategoryController;
use App\Http\Controllers\Ejournal\Backoffice\JournalController as EjournalJournalController;
use App\Http\Controllers\Ejournal\Backoffice\ManagerApplicationController as EjournalManagerApplicationController;
use App\Http\Controllers\Ejournal\Backoffice\ProceedingController as EjournalProceedingController;
use App\Http\Controllers\Ejournal\Backoffice\SettingController as EjournalSettingController;
use App\Http\Controllers\Ejournal\Backoffice\TeamMemberController as EjournalTeamMemberController;
use App\Http\Controllers\Ejournal\PortalController as EjournalPortalController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// [MODULE: EJOURNAL] — BACKOFFICE ROUTES (/backoffice/ejournal/*)
// =========================================================================
Route::prefix('backoffice')
    ->name('backoffice.')
    ->middleware(['backoffice:superadmin,jurnal'])
    ->group(function () {
        Route::prefix('ejournal')->name('ejournal.')->group(function () {
            // Jurnal & Reputable Journal
            Route::get('/journals',                      [EjournalJournalController::class, 'index'])->name('journals.index');
            Route::post('/journals',                     [EjournalJournalController::class, 'store'])->name('journals.store');
            Route::delete('/journals-bulk',              [EjournalJournalController::class, 'bulkDestroy'])->name('journals.bulk-destroy');
            Route::put('/journals/{id}',                 [EjournalJournalController::class, 'update'])->name('journals.update');
            Route::patch('/journals/{id}/toggle',        [EjournalJournalController::class, 'togglePublish'])->name('journals.toggle');
            Route::delete('/journals/{id}',              [EjournalJournalController::class, 'destroy'])->name('journals.destroy');

            // Kategori Bidang Ilmu
            Route::get('/categories',                    [EjournalCategoryController::class, 'index'])->name('categories.index');
            Route::post('/categories',                   [EjournalCategoryController::class, 'store'])->name('categories.store');
            Route::delete('/categories-bulk',            [EjournalCategoryController::class, 'bulkDestroy'])->name('categories.bulk-destroy');
            Route::put('/categories/{id}',               [EjournalCategoryController::class, 'update'])->name('categories.update');
            Route::delete('/categories/{id}',            [EjournalCategoryController::class, 'destroy'])->name('categories.destroy');

            // Prosiding
            Route::get('/proceedings',                   [EjournalProceedingController::class, 'index'])->name('proceedings.index');
            Route::post('/proceedings',                  [EjournalProceedingController::class, 'store'])->name('proceedings.store');
            Route::delete('/proceedings-bulk',           [EjournalProceedingController::class, 'bulkDestroy'])->name('proceedings.bulk-destroy');
            Route::put('/proceedings/{id}',              [EjournalProceedingController::class, 'update'])->name('proceedings.update');
            Route::patch('/proceedings/{id}/toggle',     [EjournalProceedingController::class, 'togglePublish'])->name('proceedings.toggle');
            Route::delete('/proceedings/{id}',           [EjournalProceedingController::class, 'destroy'])->name('proceedings.destroy');

            // Katalog Buku (Book)
            Route::get('/books',                         [EjournalBookController::class, 'index'])->name('books.index');
            Route::post('/books',                        [EjournalBookController::class, 'store'])->name('books.store');
            Route::put('/books/{slug}',                  [EjournalBookController::class, 'update'])->name('books.update');
            Route::patch('/books/{slug}/toggle',         [EjournalBookController::class, 'togglePublish'])->name('books.toggle');
            Route::delete('/books/{slug}',               [EjournalBookController::class, 'destroy'])->name('books.destroy');

            // Tim Pengelola (Editor & Reviewer)
            Route::get('/team',                          [EjournalTeamMemberController::class, 'index'])->name('team.index');
            Route::post('/team',                         [EjournalTeamMemberController::class, 'store'])->name('team.store');
            Route::delete('/team-bulk',                  [EjournalTeamMemberController::class, 'bulkDestroy'])->name('team.bulk-destroy');
            Route::put('/team/{id}',                     [EjournalTeamMemberController::class, 'update'])->name('team.update');
            Route::patch('/team/{id}/toggle',            [EjournalTeamMemberController::class, 'togglePublish'])->name('team.toggle');
            Route::delete('/team/{id}',                  [EjournalTeamMemberController::class, 'destroy'])->name('team.destroy');

            // Pendaftar Pengelola Jurnal
            Route::get('/applications',                  [EjournalManagerApplicationController::class, 'index'])->name('applications.index');
            Route::delete('/applications-bulk',          [EjournalManagerApplicationController::class, 'bulkDestroy'])->name('applications.bulk-destroy');
            Route::get('/applications/{id}/file/{type}', [EjournalManagerApplicationController::class, 'download'])->name('applications.download');
            Route::put('/applications/{id}',             [EjournalManagerApplicationController::class, 'update'])->name('applications.update');
            Route::delete('/applications/{id}',          [EjournalManagerApplicationController::class, 'destroy'])->name('applications.destroy');

            // Pengaturan Portal, Link Navigasi & Mitra E-Journal
            Route::get('/settings',                      [EjournalSettingController::class, 'index'])->name('settings.index');
            Route::put('/settings',                      [EjournalSettingController::class, 'update'])->name('settings.update');
            Route::post('/settings/links',               [EjournalSettingController::class, 'linksStore'])->name('links.store');
            Route::delete('/settings/links-bulk',        [EjournalSettingController::class, 'linksBulkDestroy'])->name('links.bulk-destroy');
            Route::put('/settings/links/{id}',           [EjournalSettingController::class, 'linksUpdate'])->name('links.update');
            Route::patch('/settings/links/{id}/toggle',  [EjournalSettingController::class, 'linksTogglePublish'])->name('links.toggle');
            Route::delete('/settings/links/{id}',        [EjournalSettingController::class, 'linksDestroy'])->name('links.destroy');
            Route::post('/settings/partners',            [EjournalSettingController::class, 'partnersStore'])->name('partners.store');
            Route::delete('/settings/partners-bulk',     [EjournalSettingController::class, 'partnersBulkDestroy'])->name('partners.bulk-destroy');
            Route::put('/settings/partners/{id}',        [EjournalSettingController::class, 'partnersUpdate'])->name('partners.update');
            Route::patch('/settings/partners/{id}/toggle', [EjournalSettingController::class, 'partnersTogglePublish'])->name('partners.toggle');
            Route::delete('/settings/partners/{id}',     [EjournalSettingController::class, 'partnersDestroy'])->name('partners.destroy');
        });
    });

// =========================================================================
// [MODULE: EJOURNAL] — PUBLIC PORTAL ROUTES (/ejournal/*)
// =========================================================================
Route::prefix('ejournal')->name('ejournal.')->group(function () {
    Route::get('/', [EjournalPortalController::class, 'home'])->name('home');
    Route::get('/prosiding', [EjournalPortalController::class, 'proceedings'])->name('proceedings.index');
    Route::get('/book', [EjournalPortalController::class, 'books'])->name('books.index');
    Route::get('/book/{slug}', [EjournalPortalController::class, 'bookDetail'])->name('books.show');
    Route::get('/reputable-journals', [EjournalPortalController::class, 'reputableJournals'])->name('reputable-journals.index');
    Route::post('/form-pengelola', [EjournalPortalController::class, 'storeManagerApplication'])->name('manager-applications.store');
    Route::post('/form-reputable-journal', [EjournalPortalController::class, 'storeReputableJournal'])->name('reputable-journals.store');
    Route::post('/form-buku', [EjournalPortalController::class, 'storeBookSubmission'])->name('books.store');
});
