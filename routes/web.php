<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MyBorrowingsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\BookPublicController;
use App\Http\Controllers\UserBorrowRequestController;
use App\Http\Controllers\Admin\NotificationsController;
use App\Http\Controllers\Admin\HelpController;
use App\Http\Controllers\Admin\ProfileController;

Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    return (auth()->user()->role ?? 'user') === 'admin'
        ? redirect()->route('dashboard')
        : redirect()->route('home');
});

Route::get('/site-map', function () {
    return view('site-map');
})->name('site-map');

Route::get('/home', [HomeController::class, 'index'])->middleware('auth')->name('home');

Route::get('/books/{book}', [BookPublicController::class, 'show'])
    ->middleware('auth')
    ->name('books.public.show');

Route::post('/books/{book}/request-borrow', [UserBorrowRequestController::class, 'store'])
    ->middleware('auth')
    ->name('books.public.request-borrow');

Route::get('/my-borrowings', [MyBorrowingsController::class, 'index'])
    ->middleware('auth')
    ->name('my-borrowings.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', UserController::class)->except(['show']);
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::get('/notifications', [NotificationsController::class, 'index'])->name('admin.notifications.index');
    Route::get('/help', [HelpController::class, 'index'])->name('admin.help.index');
    Route::get('/profile', [ProfileController::class, 'show'])->name('admin.profile.show');
    Route::post('/profile', [ProfileController::class, 'update'])->name('admin.profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('admin.profile.password');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('admin.profile.avatar');
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('books', BookController::class)->except(['show']);

    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('/borrowings/create', [BorrowingController::class, 'create'])->name('borrowings.create');
    Route::get('/borrowings/{id}', [BorrowingController::class, 'show'])->name('borrowings.show');
    Route::post('/borrowings', [BorrowingController::class, 'store'])->name('borrowings.store');
    Route::post('/borrowings/{id}/return', [BorrowingController::class, 'markReturned'])->name('borrowings.return');
    Route::post('/borrowings/{id}/approve', [BorrowingController::class, 'approve'])->name('borrowings.approve');
});
