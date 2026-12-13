<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\{BookController, BorrowingController, DashboardController, ProfileController};
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::get('/dashboard', DashboardController::class)
    ->middleware('auth')->name('dashboard');

// Rate-limited registration (nauuna sa auth.php kaya ito ang mananaig)
Route::post('register', [RegisteredUserController::class, 'store'])
    ->middleware(['guest', 'throttle:5,1']);

Route::middleware('auth')->group(function () {
    // Books (catalog: lahat nakakakita; admin lang ang nagma-manage)
    Route::get('books/{book}/cover', [BookController::class, 'cover'])->name('books.cover');
    Route::post('books', [BookController::class, 'store'])->middleware('throttle:10,1')->name('books.store');
    Route::resource('books', BookController::class)->except(['store']);

    // Borrowings (user: sariling records; admin: lahat)
    Route::post('borrowings', [BorrowingController::class, 'store'])->middleware('throttle:10,1')->name('borrowings.store');
    Route::resource('borrowings', BorrowingController::class)->except(['store', 'show']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin area (RBAC)
Route::middleware(['auth', 'can:admin'])->prefix('admin')->group(function () {
    Route::get('users', fn () => view('admin.users', ['users' => User::orderBy('id')->paginate(20)]))
        ->name('admin.users');
});

require __DIR__.'/auth.php';
