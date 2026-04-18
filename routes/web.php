<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ManageLedgerController;
use App\Http\Controllers\ManageAppController;
use App\Http\Controllers\LedgerController;
use App\Http\Controllers\Controller;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/login', function () {
    return view('welcome');
})->name('login');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'app-installed',
])->group(function () {

    // Profile
    Route::get('user/profile', function () {
        return view('profile');
    })->name('profile.show');

    // Dashboard
    Route::get('/dashboard', [Controller::class, 'dashboard'])->name('dashboard');

    // ====================== Apps Management ======================
    Route::get('/apps-manage', [ManageAppController::class, 'index'])->name('apps.manage');

    Route::get('add/{id}/{status}', [ManageAppController::class, 'add'])->name('apps.manage.add');
    Route::post('install/{status}', [ManageAppController::class, 'addAll'])->name('apps.manage.addAll');


    // ====================== Apps Group ======================
    Route::prefix('apps')->name('apps.')->group(function () {

        Route::prefix('ledger')->name('ledger.')->group(function () {

            // Ledger Book
            Route::prefix('book')->name('book.')->group(function () {
                Route::match(['get', 'post'], '/', [ManageLedgerController::class, 'bookMethods'])
                    ->name('index');
            });

            // Ledger Categories
            Route::prefix('categories')->name('categories.')->group(function () {
                Route::get('list/{id}', [LedgerController::class, 'getCategories'])
                    ->name('list');
            });

            // Ledger Entries
            Route::prefix('entries')->name('entries.')->group(function () {
                Route::get('list/{id}', [LedgerController::class, 'getEntries'])
                    ->name('list');

                Route::post('requests', [LedgerController::class, 'getRequests'])
                    ->name('requests');

                Route::get('download', [LedgerController::class, 'transactionsDownload'])
                    ->name('download');
            });

        });

    });

});