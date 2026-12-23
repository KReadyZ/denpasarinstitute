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

use App\Http\Controllers\Ejournal\BackofficeController as EjournalBackofficeController;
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
            Route::get('/journals',                      [EjournalBackofficeController::class, 'journalsIndex'])->name('journals.index');
            Route::post('/journals',                     [EjournalBackofficeController::class, 'journalsStore'])->name('journals.store');
            Route::delete('/journals-bulk',              [EjournalBackofficeController::class, 'journalsBulkDestroy'])->name('journals.bulk-destroy');
            Route::put('/journals/{id}',                 [EjournalBackofficeController::class, 'journalsUpdate'])->name('journals.update');
            Route::patch('/journals/{id}/toggle',        [EjournalBackofficeController::class, 'journalsTogglePublish'])->name('journals.toggle');
            Route::delete('/journals/{id}',              [EjournalBackofficeController::class, 'journalsDestroy'])->name('journals.destroy');

            // Kategori Bidang Ilmu
            Route::get('/categories',                    [EjournalBackofficeController::class, 'categoriesIndex'])->name('categories.index');
            Route::post('/categories',                   [EjournalBackofficeController::class, 'categoriesStore'])->name('categories.store');
            Route::delete('/categories-bulk',            [EjournalBackofficeController::class, 'categoriesBulkDestroy'])->name('categories.bulk-destroy');
            Route::put('/categories/{id}',               [EjournalBackofficeController::class, 'categoriesUpdate'])->name('categories.update');
            Route::delete('/categories/{id}',            [EjournalBackofficeController::class, 'categoriesDestroy'])->name('categories.destroy');

            // Prosiding
            Route::get('/proceedings',                   [EjournalBackofficeController::class, 'proceedingsIndex'])->name('proceedings.index');
            Route::post('/proceedings',                  [EjournalBackofficeController::class, 'proceedingsStore'])->name('proceedings.store');
            Route::delete('/proceedings-bulk',           [EjournalBackofficeController::class, 'proceedingsBulkDestroy'])->name('proceedings.bulk-destroy');
            Route::put('/proceedings/{id}',              [EjournalBackofficeController::class, 'proceedingsUpdate'])->name('proceedings.update');
            Route::patch('/proceedings/{id}/toggle',     [EjournalBackofficeController::class, 'proceedingsTogglePublish'])->name('proceedings.toggle');
            Route::delete('/proceedings/{id}',           [EjournalBackofficeController::class, 'proceedingsDestroy'])->name('proceedings.destroy');

            // Katalog Buku (Book)
            Route::get('/books',                         [EjournalBackofficeController::class, 'booksIndex'])->name('books.index');
            Route::post('/books',                        [EjournalBackofficeController::class, 'booksStore'])->name('books.store');
            Route::put('/books/{slug}',                  [EjournalBackofficeController::class, 'booksUpdate'])->name('books.update');
            Route::patch('/books/{slug}/toggle',         [EjournalBackofficeController::class, 'booksTogglePublish'])->name('books.toggle');
            Route::delete('/books/{slug}',               [EjournalBackofficeController::class, 'booksDestroy'])->name('books.destroy');

            // Tim Pengelola (Editor & Reviewer)
            Route::get('/team',                          [EjournalBackofficeController::class, 'teamIndex'])->name('team.index');
            Route::post('/team',                         [EjournalBackofficeController::class, 'teamStore'])->name('team.store');
            Route::delete('/team-bulk',                  [EjournalBackofficeController::class, 'teamBulkDestroy'])->name('team.bulk-destroy');
            Route::put('/team/{id}',                     [EjournalBackofficeController::class, 'teamUpdate'])->name('team.update');
            Route::patch('/team/{id}/toggle',            [EjournalBackofficeController::class, 'teamTogglePublish'])->name('team.toggle');
            Route::delete('/team/{id}',                  [EjournalBackofficeController::class, 'teamDestroy'])->name('team.destroy');

            // Pendaftar Pengelola Jurnal
            Route::get('/applications',                  [EjournalBackofficeController::class, 'applicationsIndex'])->name('applications.index');
            Route::delete('/applications-bulk',          [EjournalBackofficeController::class, 'applicationsBulkDestroy'])->name('applications.bulk-destroy');
            Route::get('/applications/{id}/file/{type}', [EjournalBackofficeController::class, 'applicationsDownload'])->name('applications.download');
            Route::put('/applications/{id}',             [EjournalBackofficeController::class, 'applicationsUpdate'])->name('applications.update');
            Route::delete('/applications/{id}',          [EjournalBackofficeController::class, 'applicationsDestroy'])->name('applications.destroy');

            // Pengaturan Portal, Link Navigasi & Mitra E-Journal
            Route::get('/settings',                      [EjournalBackofficeController::class, 'settingsIndex'])->name('settings.index');
            Route::put('/settings',                      [EjournalBackofficeController::class, 'settingsUpdate'])->name('settings.update');
            Route::post('/settings/links',               [EjournalBackofficeController::class, 'linksStore'])->name('links.store');
            Route::delete('/settings/links-bulk',        [EjournalBackofficeController::class, 'linksBulkDestroy'])->name('links.bulk-destroy');
            Route::put('/settings/links/{id}',           [EjournalBackofficeController::class, 'linksUpdate'])->name('links.update');
            Route::patch('/settings/links/{id}/toggle',  [EjournalBackofficeController::class, 'linksTogglePublish'])->name('links.toggle');
            Route::delete('/settings/links/{id}',        [EjournalBackofficeController::class, 'linksDestroy'])->name('links.destroy');
            Route::post('/settings/partners',            [EjournalBackofficeController::class, 'partnersStore'])->name('partners.store');
            Route::delete('/settings/partners-bulk',     [EjournalBackofficeController::class, 'partnersBulkDestroy'])->name('partners.bulk-destroy');
            Route::put('/settings/partners/{id}',        [EjournalBackofficeController::class, 'partnersUpdate'])->name('partners.update');
            Route::patch('/settings/partners/{id}/toggle', [EjournalBackofficeController::class, 'partnersTogglePublish'])->name('partners.toggle');
            Route::delete('/settings/partners/{id}',     [EjournalBackofficeController::class, 'partnersDestroy'])->name('partners.destroy');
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
