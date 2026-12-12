<?php

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\TourController;
use App\Http\Controllers\Frontend\BookingController;
use App\Http\Controllers\Frontend\EnquiryController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\ReviewController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TourAdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BookingAdminController;
use App\Http\Controllers\Admin\ReviewAdminController;
use App\Http\Controllers\Admin\GoogleReviewController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SiteContentController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Frontend\LegalController;
use Illuminate\Support\Facades\Route;

// ========== FRONTEND ROUTES (German) ==========
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/ueber-uns', [HomeController::class, 'about'])->name('about');
Route::get('/kontakt', [ContactController::class, 'index'])->name('contact');
Route::post('/kontakt', [ContactController::class, 'store'])->name('contact.store')->middleware(['throttle:public-forms', 'antispam']);
Route::post('/newsletter', [ContactController::class, 'newsletter'])->name('newsletter.store')->middleware(['throttle:public-forms', 'antispam']);
Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');

// ── Legal pages ───────────────────────────────────────────────────────────
// Required for a travel business selling to customers in DE / AT / CH.
// The page content is edited in the admin settings; each page renders a clearly
// marked notice while its content is still empty, so nothing legal is invented.
Route::get('/impressum', [LegalController::class, 'impressum'])->name('legal.impressum');
Route::get('/datenschutz', [LegalController::class, 'datenschutz'])->name('legal.datenschutz');
Route::get('/agb', [LegalController::class, 'agb'])->name('legal.agb');
Route::get('/widerrufsbelehrung', [LegalController::class, 'widerruf'])->name('legal.widerruf');

// Zanzibar Tours – redirects to external partner site
Route::get('/sansibar-touren', function () {
    return redirect()->away('https://harrydeutscherreiseleiter.com/');
})->name('zanzibar');

// Tanzania Safaris
Route::get('/tansania-safaris', [TourController::class, 'safaris'])->name('safaris');
Route::get('/tansania-safaris/tagesausfluege', [TourController::class, 'dayTrips'])->name('safaris.daytrips');
Route::get('/tansania-safaris/mehrtaegige-safaris', [TourController::class, 'multiDay'])->name('safaris.multiday');

// Tour Detail
Route::get('/tour/{slug}', [TourController::class, 'show'])->name('tour.show');

// Booking
Route::get('/buchen/{slug}', [BookingController::class, 'create'])->name('booking.create');
Route::post('/buchen/{slug}', [BookingController::class, 'store'])->name('booking.store')->middleware(['throttle:public-forms', 'antispam']);
Route::get('/buchung-bestaetigung/{ref}', [BookingController::class, 'confirmation'])->name('booking.confirmation');

// Enquiry (for tours with hidden price)
Route::get('/anfrage/{slug}', [EnquiryController::class, 'create'])->name('enquiry.create');
Route::post('/anfrage/{slug}', [EnquiryController::class, 'store'])->name('enquiry.store')->middleware(['throttle:public-forms', 'antispam']);
Route::get('/anfrage-bestaetigung/{ref}', [EnquiryController::class, 'confirmation'])->name('enquiry.confirmation');

// Reviews
Route::post('/bewertung/{tourId}', [ReviewController::class, 'store'])->name('review.store')->middleware(['throttle:public-forms', 'antispam']);

// Wishlist (session-based)
Route::post('/wunschliste/{tourId}', [TourController::class, 'toggleWishlist'])->name('wishlist.toggle');
Route::get('/wunschliste', [TourController::class, 'wishlist'])->name('wishlist');

// Search
Route::get('/suche', [TourController::class, 'search'])->name('search');


// ========== ADMIN ROUTES (English) ==========
Route::prefix('admin')->name('admin.')->group(function () {

    // Auth
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Protected admin routes (admin middleware handles auth check)
    Route::middleware(['admin'])->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/analytics', [DashboardController::class, 'analytics'])->name('analytics');

        // Tours Management
        Route::resource('tours', TourAdminController::class);
        Route::post('/tours/{tour}/gallery', [TourAdminController::class, 'uploadGallery'])->name('tours.gallery.upload');
        Route::delete('/tours/{tour}/gallery/{gallery}', [TourAdminController::class, 'deleteGallery'])->name('tours.gallery.delete');
        Route::match(['GET','POST'], '/tours/{tour}/toggle-featured', [TourAdminController::class, 'toggleFeatured'])->name('tours.toggle-featured');
        Route::match(['GET','POST'], '/tours/{tour}/toggle-active', [TourAdminController::class, 'toggleActive'])->name('tours.toggle-active');

        // Categories
        Route::resource('categories', CategoryController::class);

        // Bookings
        Route::get('/bookings', [BookingAdminController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [BookingAdminController::class, 'show'])->name('bookings.show');
        Route::patch('/bookings/{booking}/status', [BookingAdminController::class, 'updateStatus'])->name('bookings.update-status');
        Route::get('/bookings/{booking}/pdf', [BookingAdminController::class, 'downloadPdf'])->name('bookings.pdf');

        // External reviews (Google / TripAdvisor)  manual import
        // Static segments must precede the {googleReview} binding.
        Route::get('/google-reviews', [GoogleReviewController::class, 'index'])->name('google-reviews.index');
        Route::post('/google-reviews', [GoogleReviewController::class, 'store'])->name('google-reviews.store');
        Route::post('/google-reviews/import', [GoogleReviewController::class, 'import'])->name('google-reviews.import');
        Route::put('/google-reviews/{googleReview}', [GoogleReviewController::class, 'update'])->name('google-reviews.update');
        Route::patch('/google-reviews/{googleReview}/visible', [GoogleReviewController::class, 'toggleVisible'])->name('google-reviews.toggle-visible');
        Route::patch('/google-reviews/{googleReview}/featured', [GoogleReviewController::class, 'toggleFeatured'])->name('google-reviews.toggle-featured');
        Route::delete('/google-reviews/{googleReview}', [GoogleReviewController::class, 'destroy'])->name('google-reviews.destroy');

        // Reviews
        Route::get('/reviews', [ReviewAdminController::class, 'index'])->name('reviews.index');
        Route::patch('/reviews/{review}/approve', [ReviewAdminController::class, 'approve'])->name('reviews.approve');
        Route::patch('/reviews/{review}/feature', [ReviewAdminController::class, 'feature'])->name('reviews.feature');
        Route::delete('/reviews/{review}', [ReviewAdminController::class, 'destroy'])->name('reviews.destroy');

        // Users
        Route::resource('users', UserController::class);

        // Media
        Route::get('/media', [MediaController::class, 'index'])->name('media.index');
        Route::post('/media', [MediaController::class, 'upload'])->name('media.upload');
        Route::delete('/media/{file}', [MediaController::class, 'destroy'])->name('media.destroy');

        // Settings
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');

        // Hero Slides (reorder must come before {heroSlide} to avoid binding conflict)
        Route::get('/hero-slides', [HeroSlideController::class, 'index'])->name('hero-slides.index');
        Route::post('/hero-slides', [HeroSlideController::class, 'store'])->name('hero-slides.store');
        Route::post('/hero-slides/reorder', [HeroSlideController::class, 'reorder'])->name('hero-slides.reorder');
        Route::post('/hero-slides/{heroSlide}', [HeroSlideController::class, 'update'])->name('hero-slides.update');
        Route::delete('/hero-slides/{heroSlide}', [HeroSlideController::class, 'destroy'])->name('hero-slides.destroy');
        Route::post('/hero-slides/{heroSlide}/toggle', [HeroSlideController::class, 'toggleActive'])->name('hero-slides.toggle');

        // Site Content (images + page text)
        Route::get('/content/images', [SiteContentController::class, 'images'])->name('content.images');
        Route::post('/content/images', [SiteContentController::class, 'saveImages'])->name('content.images.save');
        Route::get('/content/home', [SiteContentController::class, 'home'])->name('content.home');
        Route::post('/content/home', [SiteContentController::class, 'saveHome'])->name('content.home.save');
        Route::get('/content/about', [SiteContentController::class, 'about'])->name('content.about');
        Route::post('/content/about', [SiteContentController::class, 'saveAbout'])->name('content.about.save');
        Route::get('/content/legal', [SiteContentController::class, 'legal'])->name('content.legal');
        Route::post('/content/legal', [SiteContentController::class, 'saveLegal'])->name('content.legal.save');
        Route::get('/content/colors', [SiteContentController::class, 'colors'])->name('content.colors');
        Route::post('/content/colors', [SiteContentController::class, 'saveColors'])->name('content.colors.save');

        // Newsletter
        Route::get('/newsletter', [SettingsController::class, 'newsletter'])->name('newsletter.index');
        Route::get('/newsletter/export', [SettingsController::class, 'exportNewsletter'])->name('newsletter.export');

        // Contact Messages
        Route::get('/messages', [SettingsController::class, 'messages'])->name('messages.index');
        Route::get('/messages/{message}', [SettingsController::class, 'showMessage'])->name('messages.show');
        Route::patch('/messages/{message}/read', [SettingsController::class, 'markRead'])->name('messages.mark-read');
        Route::delete('/messages/bulk', [SettingsController::class, 'bulkDestroyMessages'])->name('messages.bulk-destroy');
        Route::delete('/messages/{message}', [SettingsController::class, 'destroyMessage'])->name('messages.destroy');
    });
});
