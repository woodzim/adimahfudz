<?php

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegulationController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Writer\NewsController as WriterNewsController;
use App\Http\Controllers\Writer\CategoryController as WriterCategoryController;
use App\Http\Controllers\Writer\GalleryController as WriterGalleryController;
use App\Http\Controllers\UserNewsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\PasswordResetRequestController;
use App\Http\Controllers\UserGalleryController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\SearchController;
use App\Services\SeoService;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Writer\ProfileController as WriterProfileController;


Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/search/results', [SearchController::class, 'results'])->name('search.results');

Route::get('/', function () {
    $seo = SeoService::forHome();
    return view('landing.home', compact('seo')); 
})->name('home');

Route::get('/tentang', function () {
    $seo = SeoService::forAbout();
    return view('landing.about.about', compact('seo')); 
})->name('about');

Route::get('/struktur-organisasi', function () {
    $seo = SeoService::forStructure();
    return view('landing.structure.index', compact('seo'));
})->name('structure');

Route::get('/kontak', function () {
    $seo = SeoService::forContact();
    return view('landing.contact.contact', compact('seo'));
})->name('contact');

// ========== DYNAMIC PAGES ==========
Route::get('/berita', [UserNewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [UserNewsController::class, 'show'])->name('news.show');

Route::get('/galeri', [UserGalleryController::class, 'index'])->name('gallery.index');

Route::prefix('regulasi')->name('regulations.')->group(function () {
    Route::get('/', [RegulationController::class, 'index'])->name('index');
    Route::get('/{slug}', [RegulationController::class, 'show'])->name('detail');
    Route::get('/view/{slug}', [RegulationController::class, 'viewPdf'])->name('viewPdf');
});

// ========== SEO FILES ==========
Route::get('/sitemap.xml', function () {
    if (file_exists(public_path('sitemap.xml'))) {
        return response()->file(public_path('sitemap.xml'));
    }
    Artisan::call('sitemap:generate');
    return response()->file(public_path('sitemap.xml'));
});

Route::get('/robots.txt', function () {
    if (!file_exists(public_path('robots.txt'))) {
        Artisan::call('sitemap:generate');
    }
    return response()->file(public_path('robots.txt'));
});

// ========== WRITER ROUTES ==========
Route::middleware(['auth', 'writer'])->prefix('writer')->name('writer.')->group(function () {
    
    Route::get('/dashboard', function () {
        return view('writer.dashboard');
    })->name('dashboard');

    Route::get('/profile', [WriterProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [WriterProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/password', [WriterProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/email/send-verification', [WriterProfileController::class, 'sendEmailVerification'])->name('profile.sendVerification');
    
    Route::get('/news', [WriterNewsController::class, 'index'])->name('news.index');
    Route::get('/news/create', [WriterNewsController::class, 'create'])->name('news.create');
    Route::post('/news', [WriterNewsController::class, 'store'])->name('news.store');
    Route::get('/news/{news}', [WriterNewsController::class, 'show'])->name('news.show');
    Route::get('/news/{news}/edit', [WriterNewsController::class, 'edit'])->name('news.edit');
    Route::put('/news/{news}', [WriterNewsController::class, 'update'])->name('news.update');
    Route::delete('/news/{news}', [WriterNewsController::class, 'destroy'])->name('news.destroy');

    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [WriterCategoryController::class, 'index'])->name('index');
        Route::get('/create', [WriterCategoryController::class, 'create'])->name('create');
        Route::post('/', [WriterCategoryController::class, 'store'])->name('store');
        Route::get('/{category}/edit', [WriterCategoryController::class, 'edit'])->name('edit');
        Route::put('/{category}', [WriterCategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [WriterCategoryController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('gallery')->name('gallery.')->group(function () {
        Route::get('/', [WriterGalleryController::class, 'index'])->name('index');
        Route::get('/create', [WriterGalleryController::class, 'create'])->name('create');
        Route::post('/', [WriterGalleryController::class, 'store'])->name('store');
        Route::get('/{gallery}/edit', [WriterGalleryController::class, 'edit'])->name('edit');
        Route::put('/{gallery}', [WriterGalleryController::class, 'update'])->name('update');
        Route::delete('/{gallery}', [WriterGalleryController::class, 'destroy'])->name('destroy');
    });

    // Notifications
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Writer\NotificationController::class, 'index'])->name('index');
        Route::get('/summary', [\App\Http\Controllers\Writer\NotificationController::class, 'summary'])->name('summary');
        Route::get('/count', [\App\Http\Controllers\Writer\NotificationController::class, 'count'])->name('count');
        Route::post('/{type}/{id}/read', [\App\Http\Controllers\Writer\NotificationController::class, 'markRead'])->name('mark-read');
    });
});

// ========== EMAIL VERIFICATION ROUTES (NO AUTH REQUIRED) ==========
Route::get('/admin/profile/email/verify', [ProfileController::class, 'verifyEmail'])->name('admin.profile.verifyEmail');
Route::get('/admin/profile/email/set-password', [ProfileController::class, 'showSetPassword'])->name('admin.profile.showSetPassword');
Route::post('/admin/profile/email/set-password', [ProfileController::class, 'setPassword'])->name('admin.profile.setPassword');

// Writer email verification routes (no auth required)
Route::get('/writer/profile/email/verify', [\App\Http\Controllers\Writer\ProfileController::class, 'verifyEmail'])->name('writer.profile.verifyEmail');
Route::get('/writer/profile/email/set-password', [\App\Http\Controllers\Writer\ProfileController::class, 'showSetPassword'])->name('writer.profile.showSetPassword');
Route::post('/writer/profile/email/set-password', [\App\Http\Controllers\Writer\ProfileController::class, 'setPassword'])->name('writer.profile.setPassword');

// ========== ADMIN ROUTES ==========
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Admin Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/email/send-verification', [ProfileController::class, 'sendEmailVerification'])->name('profile.sendVerification');

    // User Management (admin/superadmin only)
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });

    // Password Reset Requests Management
    Route::prefix('password-resets')->name('password-resets.')->group(function () {
        Route::get('/pending', [PasswordResetRequestController::class, 'getPendingRequests'])->name('pending');
        Route::get('/count', [PasswordResetRequestController::class, 'getPendingCount'])->name('count');
        Route::post('/{resetRequest}/send-form', [PasswordResetRequestController::class, 'sendResetForm'])->name('send-form');
        Route::get('/{resetRequest}/preview-email', [PasswordResetRequestController::class, 'previewEmail'])->name('preview-email');
        Route::post('/{resetRequest}/send-email', [PasswordResetRequestController::class, 'sendEmailNow'])->name('send-email');
        Route::post('/{resetRequest}/reset-password', [PasswordResetRequestController::class, 'resetUserPassword'])->name('reset-password');
    });

    // Notifications 
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('index');
        Route::get('/summary', [\App\Http\Controllers\Admin\NotificationController::class, 'summary'])->name('summary');
        Route::get('/count', [\App\Http\Controllers\Admin\NotificationController::class, 'count'])->name('count');
        Route::post('/{type}/{id}/read', [\App\Http\Controllers\Admin\NotificationController::class, 'markRead'])->name('mark-read');
    });

    // Category Management
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::get('/{category}/edit', [CategoryController::class, 'edit'])->name('edit');
        Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
    });
        
    // News Management (Full CRUD for admin)
    Route::prefix('news')->name('news.')->group(function () {
        Route::get('/', [AdminNewsController::class, 'index'])->name('index');
        Route::get('/create', [AdminNewsController::class, 'create'])->name('create');
        Route::post('/', [AdminNewsController::class, 'store'])->name('store');
        Route::get('/{news}', [AdminNewsController  ::class, 'show'])->name('show');
        Route::get('/{news}/edit', [AdminNewsController::class, 'edit'])->name('edit');
        Route::put('/{news}', [AdminNewsController::class, 'update'])->name('update');
        Route::delete('/{news}', [AdminNewsController::class, 'destroy'])->name('destroy');
        Route::post('/{news}/publish', [AdminNewsController::class, 'publish'])->name('publish');
        Route::post('/{news}/unpublish', [AdminNewsController::class, 'unpublish'])->name('unpublish');
    });


    Route::prefix('gallery')->name('gallery.')->group(function () {
        Route::get('/', [GalleryController::class, 'index'])->name('index');
        Route::get('/create', [GalleryController::class, 'create'])->name('create');
        Route::post('/', [GalleryController::class, 'store'])->name('store');
        Route::get('/{gallery}/edit', [GalleryController::class, 'edit'])->name('edit');
        Route::put('/{gallery}', [GalleryController::class, 'update'])->name('update');
        Route::delete('/{gallery}', [GalleryController::class, 'destroy'])->name('destroy');
    });
});    

require __DIR__.'/auth.php';