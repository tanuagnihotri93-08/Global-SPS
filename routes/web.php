<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CoreLinkController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SolutionsController;
use App\Http\Controllers\SparesController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/corelink', [CoreLinkController::class, 'index'])->name('corelink');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->middleware('throttle:10,1')->name('contact.submit');
Route::post('/corelink/inquiry', [CoreLinkController::class, 'submit'])->middleware('throttle:10,1')->name('corelink.inquiry');
Route::post('/spares/inquiry', [SparesController::class, 'submit'])->middleware('throttle:10,1')->name('spares.inquiry');
Route::get('/solutions', [SolutionsController::class, 'index'])->name('solutions');
Route::get('/spares', [SparesController::class, 'index'])->name('spares');
Route::get('/news', [NewsController::class, 'index'])->name('news');

Route::get('/dashboard', function () {
    $user = request()->user();

    if ($user->hasAnyRole(['admin', 'editor'])) {
        return redirect()->route('admin.dashboard');
    }

    abort_unless($user->hasRole('user'), 403);

    return view('dashboard');
})->middleware(['auth', 'active'])->name('dashboard');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'active', 'auth.session', 'role:admin|editor', 'permission:access cms dashboard'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

        Route::patch('/products/{product}/publish', [AdminProductController::class, 'togglePublish'])
            ->name('products.publish')
            ->middleware('permission:manage products');
        Route::patch('/products/{product}/restore', [AdminProductController::class, 'restore'])
            ->name('products.restore')
            ->middleware('permission:manage products');

        Route::resource('products', AdminProductController::class)
            ->except(['show'])
            ->middleware('permission:manage products');

        Route::resource('categories', CategoryController::class)
            ->except(['show'])
            ->middleware('permission:manage categories');

        Route::middleware('permission:manage inquiries')->group(function (): void {
            Route::get('/enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
            Route::get('/enquiries/{enquiry}', [EnquiryController::class, 'show'])->name('enquiries.show');
            Route::patch('/enquiries/{enquiry}/status', [EnquiryController::class, 'updateStatus'])->name('enquiries.status');
        });

        Route::middleware(['role:admin', 'permission:manage users'])->group(function (): void {
            Route::get('/users', [UserController::class, 'index'])->name('users.index');
            Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
            Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
            Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        });

        Route::middleware(['role:admin', 'permission:manage settings'])->group(function (): void {
            Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
            Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
        });
    });

require __DIR__.'/auth.php';
