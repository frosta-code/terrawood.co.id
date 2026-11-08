<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\Admin\AdminController;

// ====================================================
// ADMIN CMS ROUTES
// ====================================================
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::get('/login', fn() => redirect()->route('admin.login'))->name('login');
Route::post('/admin/login', [AdminController::class, 'authenticate'])->name('admin.authenticate');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Global Settings & Menu Manager
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    Route::post('/menus', [AdminController::class, 'storeMenu'])->name('menus.store');
    Route::put('/menus/{menu}', [AdminController::class, 'updateMenu'])->name('menus.update');
    Route::delete('/menus/{menu}', [AdminController::class, 'deleteMenu'])->name('menus.delete');

    // Home Page Section Builder
    Route::get('/home', [AdminController::class, 'homeBuilder'])->name('home');
    Route::post('/home/sections/reorder', [AdminController::class, 'reorderHomeSections'])->name('home.sections.reorder');
    Route::post('/home/sections/{section}/toggle', [AdminController::class, 'toggleHomeSection'])->name('home.sections.toggle');
    Route::put('/home/sections/{section}', [AdminController::class, 'updateHomeSection'])->name('home.sections.update');

    // Hero Stats CRUD
    Route::post('/home/hero-stats', [AdminController::class, 'storeHeroStat'])->name('hero-stats.store');
    Route::post('/home/hero-stats/bulk', [AdminController::class, 'bulkUpdateHeroStats'])->name('hero-stats.bulk-update');
    Route::put('/home/hero-stats/{stat}', [AdminController::class, 'updateHeroStat'])->name('hero-stats.update');
    Route::delete('/home/hero-stats/{stat}', [AdminController::class, 'deleteHeroStat'])->name('hero-stats.delete');

    // Milestones CRUD
    Route::post('/home/milestones', [AdminController::class, 'storeMilestone'])->name('milestones.store');
    Route::post('/home/milestones/bulk', [AdminController::class, 'bulkUpdateMilestones'])->name('milestones.bulk-update');
    Route::put('/home/milestones/{milestone}', [AdminController::class, 'updateMilestone'])->name('milestones.update');
    Route::delete('/home/milestones/{milestone}', [AdminController::class, 'deleteMilestone'])->name('milestones.delete');

    // Wood Materials CRUD (Section 03 Marquee Showcase)
    Route::post('/home/wood-materials', [AdminController::class, 'storeWoodMaterial'])->name('wood-materials.store');
    Route::post('/home/wood-materials/bulk', [AdminController::class, 'bulkUpdateWoodMaterials'])->name('wood-materials.bulk-update');
    Route::delete('/home/wood-materials/{material}', [AdminController::class, 'deleteWoodMaterial'])->name('wood-materials.delete');

    // Master Data Produk & Kategori
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::get('/products/{product}/edit', [AdminController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}', [AdminController::class, 'deleteProduct'])->name('products.delete');
    Route::post('/product-categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/product-categories/{category}', [AdminController::class, 'deleteCategory'])->name('categories.delete');

    // Master Data FAQ + Drag & Drop Ordering
    Route::get('/faqs', [AdminController::class, 'faqs'])->name('faqs');
    Route::post('/faqs', [AdminController::class, 'storeFaq'])->name('faqs.store');
    Route::put('/faqs/{faq}', [AdminController::class, 'updateFaq'])->name('faqs.update');
    Route::delete('/faqs/{faq}', [AdminController::class, 'deleteFaq'])->name('faqs.delete');
    Route::post('/faqs/reorder', [AdminController::class, 'reorderFaqs'])->name('faqs.reorder');

    // About Us Dynamic Section Builder
    Route::get('/about', [AdminController::class, 'aboutBuilder'])->name('about');
    Route::post('/about/sections', [AdminController::class, 'storeAboutSection'])->name('about.sections.store');
    Route::post('/about/sections/{section}/toggle', [AdminController::class, 'toggleAboutSection'])->name('about.sections.toggle');
    Route::put('/about/sections/{section}', [AdminController::class, 'updateAboutSection'])->name('about.sections.update');
    Route::delete('/about/sections/{section}', [AdminController::class, 'deleteAboutSection'])->name('about.sections.delete');

    // Contact Us Settings & Inbox Leads
    Route::get('/messages', [AdminController::class, 'messages'])->name('messages');
    Route::post('/messages/{message}/toggle-read', [AdminController::class, 'toggleReadMessage'])->name('messages.toggle-read');
    Route::delete('/messages/{message}', [AdminController::class, 'deleteMessage'])->name('messages.delete');
    Route::post('/contact-page', [AdminController::class, 'updateContactPage'])->name('contact-page.update');

    // SEO & Dynamic Slug Manager
    Route::get('/seo', [AdminController::class, 'seoManager'])->name('seo');
    Route::put('/seo/{page}', [AdminController::class, 'updateSeoPage'])->name('seo.update');

    // Reset Analytics Data
    Route::post('/analytics/reset', [AdminController::class, 'resetAnalytics'])->name('analytics.reset');
});

// ====================================================
// FRONTEND PUBLIC ROUTES (1:1 LUZEN + DYNAMIC CMS SLUGS)
// ====================================================
Route::get('/lang/{locale}', [FrontendController::class, 'switchLanguage'])->name('lang.switch');
Route::post('/track-event', [FrontendController::class, 'trackEvent'])->name('track.event');
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/home/home-v1', [FrontendController::class, 'home']);
Route::get('/home/home-v2', [FrontendController::class, 'home']);
Route::get('/home/home-v3', [FrontendController::class, 'home']);

// Our Product / Projects
Route::get('/projects', [FrontendController::class, 'products'])->name('products');
Route::get('/our-product', [FrontendController::class, 'products'])->name('our-product');
Route::get('/services', [FrontendController::class, 'products']);
Route::get('/projects/{slug}', [FrontendController::class, 'productDetail'])->name('products.detail');
Route::get('/our-product/{slug}', [FrontendController::class, 'productDetail']);
Route::get('/product/{slug}', [FrontendController::class, 'productDetail']);

// FAQ
Route::get('/faq', [FrontendController::class, 'faq'])->name('faq');
Route::get('/faqs', [FrontendController::class, 'faq']);

// About Us
Route::get('/about', [FrontendController::class, 'about'])->name('about');
Route::get('/about-us', [FrontendController::class, 'about']);

// Contact Us (Supports V1, V2, V3 & Default) & Location
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::get('/contact-us', [FrontendController::class, 'contact']);
Route::get('/location', [FrontendController::class, 'location'])->name('location');
Route::get('/contact/contact-v1', fn() => app(FrontendController::class)->contact('v1'));
Route::get('/contact/contact-v2', fn() => app(FrontendController::class)->contact('v2'));
Route::get('/contact/contact-v3', fn() => app(FrontendController::class)->contact('v3'));
Route::post('/contact/submit', [FrontendController::class, 'submitContact'])->name('contact.submit');

// Dynamic custom slug catch-all (for SEO custom slugs edited in Admin)
Route::get('/{slug}', [FrontendController::class, 'dynamicPage'])->where('slug', '[A-Za-z0-9\-_]+');
