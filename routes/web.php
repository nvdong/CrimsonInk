<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\EditorUploadController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PageContentController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\PostCategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\TattooStyleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\MediaController;
use App\Models\Booking;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Mỗi trang tĩnh = 1 route đặt tên + 1 method trong PageController
| + 1 view riêng trong resources/views/pages.
*/

Route::get('/',                        [PageController::class, 'home'])->name('page.home');
Route::get('/about-us',                [PageController::class, 'aboutUs'])->name('page.about-us');
Route::get('/tattoo/hanoi',            [PageController::class, 'aboutUs'])->name('page.tattoo-hanoi');
Route::get('/faqs',                    [PageController::class, 'faqs'])->name('page.faqs');
Route::get('/gallery',                 [PageController::class, 'gallery'])->name('page.gallery');
Route::get('/contact-us',              [PageController::class, 'contactUs'])->name('page.contact-us');
Route::get('/book-now',                [PageController::class, 'contactUs'])->name('page.book-now');
Route::get('/blog',                    [PageController::class, 'blog'])->name('page.blog');
Route::get('/blog/{slug}',             [PageController::class, 'blogPost'])->name('page.blog.show');

Route::get('/artists',         [PageController::class, 'artists'])->name('page.artists');
Route::get('/artists/{slug}',  [PageController::class, 'artist'])->name('page.artists.show');

Route::get('/tattoo-styles',                   [PageController::class, 'tattooStyles'])->name('page.tattoo-styles');
// Một route cho mọi phong cách. Slug trùng URL cũ (realism-tattoos,
// japanese-tattoos, tribal-tattoos, cartoon-tattoos) nên link cũ vẫn chạy.
Route::get('/tattoo-styles/{slug}',            [PageController::class, 'tattooStyle'])->name('page.tattoo-styles.show');

Route::post('/contact-us', [ContactController::class, 'store'])->name('contact.store');

/* sitemap.xml sinh từ DB — xem SitemapController. robots.txt vẫn là file tĩnh
   trong public/ vì nginx phục vụ trước khi request chạm tới Laravel. */
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

/* Đổi ngôn ngữ (2 lá cờ trên menu) */
Route::get('/lang/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');


Route::prefix('admin')->namespace('Admin')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('admin.login');
    Route::post('/login', [LoginController::class, 'loginStore'])->name('admin.loginStore');
    Route::get('/callback', [LoginController::class, 'callback'])->name('admin.callback');
    Route::get('/logout', [DashboardController::class, 'logout'])->name('admin.logout');

    Route::prefix('booking')->middleware('auth')->group(function () {
        Route::get('/', [BookingController::class, 'index'])->name('admin.booking');
        Route::get('/detail/{id}', [BookingController::class, 'show'])->name('admin.booking.show');
        Route::post('/store', [BookingController::class, 'store'])->name('admin.booking.store');
        Route::get('/{id}/edit', [BookingController::class, 'edit'])->name('admin.booking.edit');
        Route::post('/update', [BookingController::class, 'update'])->name('admin.booking.update');
    });


    Route::prefix('setting')->middleware('auth')->group(function () {
        Route::get('/', [SettingController::class, 'index'])->name('admin.setting');
        Route::post('/update', [SettingController::class, 'update'])->name('admin.setting.update');

        Route::get('/create', [SettingController::class, 'create'])->name('admin.setting.create');
        Route::post('/store', [SettingController::class, 'store'])->name('admin.setting.store');
        Route::get('/{id}/delete', [SettingController::class, 'delete'])->name('admin.setting.delete');
    });

    Route::prefix('page')->middleware('auth')->group(function () {
        Route::get('/', [PageContentController::class, 'index'])->name('admin.page');
        Route::get('/create', [PageContentController::class, 'create'])->name('admin.page.create');
        Route::post('/store', [PageContentController::class, 'store'])->name('admin.page.store');
        Route::get('/{id}/edit', [PageContentController::class, 'edit'])->name('admin.page.edit');
        Route::post('/update', [PageContentController::class, 'update'])->name('admin.page.update');
        Route::get('/{id}/delete', [PageContentController::class, 'delete'])->name('admin.page.delete');
        Route::get('/{id}/sections/scaffold', [PageContentController::class, 'scaffoldSections'])->name('admin.page.sections.scaffold');
    });

    Route::prefix('post-category')->middleware('auth')->group(function () {
        Route::get('/', [PostCategoryController::class, 'index'])->name('admin.post-category');
        Route::get('/create', [PostCategoryController::class, 'create'])->name('admin.post-category.create');
        Route::post('/store', [PostCategoryController::class, 'store'])->name('admin.post-category.store');
        Route::get('/{id}/edit', [PostCategoryController::class, 'edit'])->name('admin.post-category.edit');
        Route::post('/update', [PostCategoryController::class, 'update'])->name('admin.post-category.update');
        Route::get('/{id}/delete', [PostCategoryController::class, 'delete'])->name('admin.post-category.delete');
    });

    /* Ảnh chèn trong trình soạn thảo (summernote) của mọi màn admin.
       Lưu file vào public/upload rồi trả URL, thay vì nhúng base64 vào DB. */
    Route::post('/editor/upload-image', [EditorUploadController::class, 'store'])
        ->middleware('auth')->name('admin.editor.upload-image');

    Route::prefix('post')->middleware('auth')->group(function () {
        Route::get('/', [PostController::class, 'index'])->name('admin.post');
        Route::get('/create', [PostController::class, 'create'])->name('admin.post.create');
        Route::post('/store', [PostController::class, 'store'])->name('admin.post.store');
        Route::get('/{id}/edit', [PostController::class, 'edit'])->name('admin.post.edit');
        Route::post('/update', [PostController::class, 'update'])->name('admin.post.update');
        Route::get('/{id}/delete', [PostController::class, 'delete'])->name('admin.post.delete');
        Route::get('/{id}/restore', [PostController::class, 'restore'])->name('admin.post.restore');
    });

    Route::prefix('review')->middleware('auth')->group(function () {
        Route::get('/', [ReviewController::class, 'index'])->name('admin.review');
        Route::get('/create', [ReviewController::class, 'create'])->name('admin.review.create');
        Route::post('/store', [ReviewController::class, 'store'])->name('admin.review.store');
        Route::get('/{id}/edit', [ReviewController::class, 'edit'])->name('admin.review.edit');
        Route::post('/update', [ReviewController::class, 'update'])->name('admin.review.update');
        Route::get('/{id}/delete', [ReviewController::class, 'delete'])->name('admin.review.delete');
    });

    Route::prefix('faq')->middleware('auth')->group(function () {
        Route::get('/', [FaqController::class, 'index'])->name('admin.faq');
        Route::get('/create', [FaqController::class, 'create'])->name('admin.faq.create');
        Route::post('/store', [FaqController::class, 'store'])->name('admin.faq.store');
        Route::get('/{id}/edit', [FaqController::class, 'edit'])->name('admin.faq.edit');
        Route::post('/update', [FaqController::class, 'update'])->name('admin.faq.update');
        Route::get('/{id}/delete', [FaqController::class, 'delete'])->name('admin.faq.delete');
    });

    Route::prefix('artist')->middleware('auth')->group(function () {
        Route::get('/', [ArtistController::class, 'index'])->name('admin.artist');
        Route::get('/create', [ArtistController::class, 'create'])->name('admin.artist.create');
        Route::post('/store', [ArtistController::class, 'store'])->name('admin.artist.store');
        Route::get('/{id}/edit', [ArtistController::class, 'edit'])->name('admin.artist.edit');
        Route::post('/update', [ArtistController::class, 'update'])->name('admin.artist.update');
        Route::get('/{id}/delete', [ArtistController::class, 'delete'])->name('admin.artist.delete');
        Route::get('/{id}/restore', [ArtistController::class, 'restore'])->name('admin.artist.restore');
    });

    Route::prefix('style')->middleware('auth')->group(function () {
        Route::get('/', [TattooStyleController::class, 'index'])->name('admin.style');
        Route::get('/create', [TattooStyleController::class, 'create'])->name('admin.style.create');
        Route::post('/store', [TattooStyleController::class, 'store'])->name('admin.style.store');
        Route::get('/{id}/edit', [TattooStyleController::class, 'edit'])->name('admin.style.edit');
        Route::post('/update', [TattooStyleController::class, 'update'])->name('admin.style.update');
        Route::get('/{id}/delete', [TattooStyleController::class, 'delete'])->name('admin.style.delete');
        Route::get('/{id}/restore', [TattooStyleController::class, 'restore'])->name('admin.style.restore');
    });

    Route::prefix('menu')->middleware('auth')->group(function () {
        Route::get('/', [MenuItemController::class, 'index'])->name('admin.menu');
        Route::get('/create', [MenuItemController::class, 'create'])->name('admin.menu.create');
        Route::post('/store', [MenuItemController::class, 'store'])->name('admin.menu.store');
        Route::get('/{id}/edit', [MenuItemController::class, 'edit'])->name('admin.menu.edit');
        Route::post('/update', [MenuItemController::class, 'update'])->name('admin.menu.update');
        Route::get('/{id}/delete', [MenuItemController::class, 'delete'])->name('admin.menu.delete');
    });

    Route::prefix('media')->middleware('auth')->group(function () {
        Route::get('/', [MediaController::class, 'index'])->name('admin.media');
        Route::get('/create', [MediaController::class, 'create'])->name('admin.media.create');
        Route::post('/store', [MediaController::class, 'store'])->name('admin.media.store');
        Route::get('/{id}/edit', [MediaController::class, 'edit'])->name('admin.media.edit');
        Route::post('/update', [MediaController::class, 'update'])->name('admin.media.update');
        Route::get('/{id}/delete', [MediaController::class, 'delete'])->name('admin.media.delete');
    });
    // Quản lý tài khoản quản trị — chỉ role = admin, xem EnsureUserIsAdmin.
    Route::prefix('user')->middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('admin.user');
        Route::get('/create', [UserController::class, 'create'])->name('admin.user.create');
        Route::post('/store', [UserController::class, 'store'])->name('admin.user.store');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('admin.user.edit');
        Route::post('/update', [UserController::class, 'update'])->name('admin.user.update');
        Route::get('/{id}/delete', [UserController::class, 'delete'])->name('admin.user.delete');
    });

    Route::get('/', [DashboardController::class, 'index'])->middleware('auth')->name('admin.index');
});
