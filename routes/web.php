<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\PromosiController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\StaticPageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// ============================================
// PUBLIC ROUTES (Guest & Authenticated)
// ============================================

// Landing Page
Route::get('/', [StaticPageController::class, 'welcome'])->name('home');

// Static Pages
Route::get('/about', [StaticPageController::class, 'about'])->name('about');
Route::get('/help', [StaticPageController::class, 'help'])->name('help');
Route::get('/contact', [StaticPageController::class, 'contact'])->name('contact');
Route::post('/contact', [StaticPageController::class, 'sendContactMessage'])->name('contact.send');
Route::get('/terms', [StaticPageController::class, 'terms'])->name('terms');
Route::get('/privacy', [StaticPageController::class, 'privacy'])->name('privacy');
Route::get('/faq', [StaticPageController::class, 'faq'])->name('faq');

// Public Event Browse (dapat diakses tanpa login)
Route::get('/browse-events', [EventController::class, 'browse'])->name('events.browse');
Route::get('/browse-events/{event}', [EventController::class, 'publicShow'])->name('events.public.show');

// ============================================
// AUTHENTICATION ROUTES
// ============================================
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    
    // Register
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');
    
    // Forgot Password
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    
    // Reset Password
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Email Verification Routes
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [VerificationController::class, 'show'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->name('verification.verify');
    Route::post('/email/resend', [VerificationController::class, 'resend'])->name('verification.resend');
});

// ============================================
// AUTHENTICATED ROUTES
// ============================================
Route::middleware(['auth', 'verified'])->group(function () {
    
    // ============================================
    // DASHBOARD
    // ============================================
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');
    Route::get('/dashboard/upcoming-events', [DashboardController::class, 'upcomingEvents'])->name('dashboard.upcoming');
    
    // ============================================
    // EVENT ROUTES
    // ============================================
    Route::prefix('events')->name('events.')->group(function () {
        // Main CRUD
        Route::get('/', [EventController::class, 'index'])->name('index');
        Route::get('/create', [EventController::class, 'create'])->name('create');
        Route::post('/', [EventController::class, 'store'])->name('store');
        Route::get('/{event}', [EventController::class, 'show'])->name('show');
        Route::get('/{event}/edit', [EventController::class, 'edit'])->name('edit')->middleware('can:update,event');
        Route::put('/{event}', [EventController::class, 'update'])->name('update')->middleware('can:update,event');
        Route::delete('/{event}', [EventController::class, 'destroy'])->name('destroy')->middleware('can:delete,event');
        
        // Event Registration & Attendance
        Route::post('/{event}/register', [EventController::class, 'register'])->name('register');
        Route::post('/{event}/unregister', [EventController::class, 'unregister'])->name('unregister');
        Route::get('/{event}/attendees', [EventController::class, 'attendees'])->name('attendees');
        Route::post('/{event}/check-in/{user}', [EventController::class, 'checkIn'])->name('checkin')->middleware('can:update,event');
        
        // Bookmark/Wishlist
        Route::post('/{event}/bookmark', [EventController::class, 'bookmark'])->name('bookmark');
        Route::delete('/{event}/bookmark', [EventController::class, 'removeBookmark'])->name('bookmark.remove');
        
        // Share Event
        Route::get('/{event}/share', [EventController::class, 'share'])->name('share');
        
        // Event Gallery
        Route::get('/{event}/gallery', [EventController::class, 'gallery'])->name('gallery');
        Route::post('/{event}/gallery', [EventController::class, 'uploadGalleryImage'])->name('gallery.upload')->middleware('can:update,event');
        Route::delete('/{event}/gallery/{image}', [EventController::class, 'deleteGalleryImage'])->name('gallery.delete')->middleware('can:update,event');
        
        // Event Schedule
        Route::get('/{event}/schedule', [EventController::class, 'schedule'])->name('schedule');
        
        // Event FAQs
        Route::get('/{event}/faqs', [EventController::class, 'faqs'])->name('faqs');
        
        // Duplicate Event
        Route::post('/{event}/duplicate', [EventController::class, 'duplicate'])->name('duplicate')->middleware('can:update,event');
        
        // Cancel Event
        Route::post('/{event}/cancel', [EventController::class, 'cancel'])->name('cancel')->middleware('can:update,event');
        
        // Publish/Unpublish Event
        Route::post('/{event}/publish', [EventController::class, 'publish'])->name('publish')->middleware('can:update,event');
        Route::post('/{event}/unpublish', [EventController::class, 'unpublish'])->name('unpublish')->middleware('can:update,event');
    });
    
    // ============================================
    // REVIEW & RATING ROUTES
    // ============================================
    Route::prefix('events/{event}')->name('events.')->group(function () {
        // Reviews
        Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
        Route::get('/reviews/{review}', [ReviewController::class, 'show'])->name('reviews.show');
        Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update')->middleware('can:update,review');
        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy')->middleware('can:delete,review');
        
        // Review Likes
        Route::post('/reviews/{review}/like', [ReviewController::class, 'like'])->name('reviews.like');
        Route::delete('/reviews/{review}/like', [ReviewController::class, 'unlike'])->name('reviews.unlike');
        
        // Review Report
        Route::post('/reviews/{review}/report', [ReviewController::class, 'report'])->name('reviews.report');
        
        // Rating
        Route::get('/rating', [RatingController::class, 'create'])->name('rating.create');
        Route::post('/rating', [RatingController::class, 'store'])->name('rating.store');
    });
    
    // User's Ratings
    Route::prefix('rating')->name('rating.')->group(function () {
        Route::get('/', [RatingController::class, 'index'])->name('index');
        Route::get('/{rating}', [RatingController::class, 'show'])->name('show');
        Route::get('/{rating}/edit', [RatingController::class, 'edit'])->name('edit')->middleware('can:update,rating');
        Route::put('/{rating}', [RatingController::class, 'update'])->name('update')->middleware('can:update,rating');
        Route::delete('/{rating}', [RatingController::class, 'destroy'])->name('destroy')->middleware('can:delete,rating');
    });
    
    // ============================================
    // CATEGORY ROUTES
    // ============================================
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/{category}', [CategoryController::class, 'show'])->name('show');
        Route::get('/{category}/events', [CategoryController::class, 'events'])->name('events');
    });
    
    // ============================================
    // LOCATION ROUTES
    // ============================================
    Route::prefix('locations')->name('locations.')->group(function () {
        Route::get('/', [LocationController::class, 'index'])->name('index');
        Route::get('/{location}', [LocationController::class, 'show'])->name('show');
        Route::get('/{location}/events', [LocationController::class, 'events'])->name('events');
    });
    
    // ============================================
    // PROFILE ROUTES
    // ============================================
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('show');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
        
        // Profile Picture
        Route::post('/picture', [ProfileController::class, 'updatePicture'])->name('picture.update');
        Route::delete('/picture', [ProfileController::class, 'deletePicture'])->name('picture.delete');
        
        // Cover Photo
        Route::post('/cover', [ProfileController::class, 'updateCover'])->name('cover.update');
        Route::delete('/cover', [ProfileController::class, 'deleteCover'])->name('cover.delete');
        
        // Social Links
        Route::put('/social', [ProfileController::class, 'updateSocial'])->name('social.update');
        
        // Change Password
        Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    });
    
    // Public Profile View
    Route::get('/u/{username}', [ProfileController::class, 'showPublic'])->name('profile.public');
    Route::get('/u/{username}/events', [ProfileController::class, 'publicEvents'])->name('profile.public.events');
    Route::get('/u/{username}/reviews', [ProfileController::class, 'publicReviews'])->name('profile.public.reviews');
    
    // Follow/Unfollow User
    Route::post('/u/{user}/follow', [ProfileController::class, 'follow'])->name('profile.follow');
    Route::delete('/u/{user}/follow', [ProfileController::class, 'unfollow'])->name('profile.unfollow');
    Route::get('/u/{username}/followers', [ProfileController::class, 'followers'])->name('profile.followers');
    Route::get('/u/{username}/following', [ProfileController::class, 'following'])->name('profile.following');
    
    // ============================================
    // HISTORY ROUTES
    // ============================================
    Route::prefix('history')->name('history.')->group(function () {
        Route::get('/', [HistoryController::class, 'index'])->name('index');
        Route::get('/attended', [HistoryController::class, 'attended'])->name('attended');
        Route::get('/created', [HistoryController::class, 'created'])->name('created');
        Route::get('/bookmarked', [HistoryController::class, 'bookmarked'])->name('bookmarked');
        Route::get('/registered', [HistoryController::class, 'registered'])->name('registered');
        Route::get('/cancelled', [HistoryController::class, 'cancelled'])->name('cancelled');
        Route::delete('/{history}', [HistoryController::class, 'destroy'])->name('destroy');
        Route::post('/clear', [HistoryController::class, 'clear'])->name('clear');
    });
    
    // ============================================
    // WISHLIST ROUTES
    // ============================================
    Route::prefix('wishlist')->name('wishlist.')->group(function () {
        Route::get('/', [WishlistController::class, 'index'])->name('index');
        Route::post('/{event}', [WishlistController::class, 'add'])->name('add');
        Route::delete('/{event}', [WishlistController::class, 'remove'])->name('remove');
        Route::post('/clear', [WishlistController::class, 'clear'])->name('clear');
    });
    
    // ============================================
    // PROMOTION ROUTES
    // ============================================
    Route::prefix('promosi')->name('promosi.')->group(function () {
        Route::get('/', [PromosiController::class, 'index'])->name('index');
        Route::get('/create', [PromosiController::class, 'create'])->name('create')->middleware('organizer');
        Route::post('/', [PromosiController::class, 'store'])->name('store')->middleware('organizer');
        Route::get('/{promosi}', [PromosiController::class, 'show'])->name('show');
        Route::get('/{promosi}/edit', [PromosiController::class, 'edit'])->name('edit')->middleware('can:update,promosi');
        Route::put('/{promosi}', [PromosiController::class, 'update'])->name('update')->middleware('can:update,promosi');
        Route::delete('/{promosi}', [PromosiController::class, 'destroy'])->name('destroy')->middleware('can:delete,promosi');
        
        // Apply Promo Code
        Route::post('/apply', [PromosiController::class, 'apply'])->name('apply');
        Route::post('/validate', [PromosiController::class, 'validate'])->name('validate');
        
        // Promo Statistics
        Route::get('/{promosi}/stats', [PromosiController::class, 'stats'])->name('stats')->middleware('can:update,promosi');
        
        // Activate/Deactivate Promo
        Route::post('/{promosi}/activate', [PromosiController::class, 'activate'])->name('activate')->middleware('can:update,promosi');
        Route::post('/{promosi}/deactivate', [PromosiController::class, 'deactivate'])->name('deactivate')->middleware('can:update,promosi');
    });
    
    // ============================================
    // TICKET ROUTES
    // ============================================
    Route::prefix('tickets')->name('tickets.')->group(function () {
        Route::get('/', [TicketController::class, 'index'])->name('index');
        Route::get('/{ticket}', [TicketController::class, 'show'])->name('show')->middleware('can:view,ticket');
        Route::get('/{ticket}/download', [TicketController::class, 'download'])->name('download')->middleware('can:view,ticket');
        Route::get('/{ticket}/pdf', [TicketController::class, 'generatePDF'])->name('pdf')->middleware('can:view,ticket');
        Route::get('/{ticket}/qr', [TicketController::class, 'qrCode'])->name('qr')->middleware('can:view,ticket');
        Route::post('/{ticket}/cancel', [TicketController::class, 'cancel'])->name('cancel')->middleware('can:cancel,ticket');
        Route::post('/{ticket}/transfer', [TicketController::class, 'transfer'])->name('transfer')->middleware('can:transfer,ticket');
        Route::post('/{ticket}/resend', [TicketController::class, 'resend'])->name('resend')->middleware('can:view,ticket');
        
        // Ticket Verification (for event organizers)
        Route::post('/{ticket}/verify', [TicketController::class, 'verify'])->name('verify');
        Route::get('/scan', [TicketController::class, 'scanPage'])->name('scan');
    });
    
    // ============================================
    // BOOKING ROUTES
    // ============================================
    Route::prefix('booking')->name('booking.')->group(function () {
        Route::get('/{event}', [BookingController::class, 'create'])->name('create');
        Route::post('/{event}', [BookingController::class, 'store'])->name('store');
        Route::get('/{booking}/summary', [BookingController::class, 'summary'])->name('summary')->middleware('can:view,booking');
        Route::get('/{booking}/payment', [BookingController::class, 'payment'])->name('payment')->middleware('can:view,booking');
        Route::post('/{booking}/payment', [BookingController::class, 'processPayment'])->name('payment.process')->middleware('can:view,booking');
        Route::get('/{booking}/confirmation', [BookingController::class, 'confirmation'])->name('confirmation')->middleware('can:view,booking');
        Route::post('/{booking}/cancel', [BookingController::class, 'cancel'])->name('cancel')->middleware('can:cancel,booking');
        
        // Booking Invoice
        Route::get('/{booking}/invoice', [BookingController::class, 'invoice'])->name('invoice')->middleware('can:view,booking');
        Route::get('/{booking}/invoice/download', [BookingController::class, 'downloadInvoice'])->name('invoice.download')->middleware('can:view,booking');
    });
    
    // ============================================
    // PAYMENT ROUTES
    // ============================================
    Route::prefix('payment')->name('payment.')->group(function () {
        Route::post('/process', [PaymentController::class, 'process'])->name('process');
        Route::get('/callback', [PaymentController::class, 'callback'])->name('callback');
        Route::post('/webhook', [PaymentController::class, 'webhook'])->name('webhook');
        Route::get('/success', [PaymentController::class, 'success'])->name('success');
        Route::get('/failed', [PaymentController::class, 'failed'])->name('failed');
        Route::get('/pending', [PaymentController::class, 'pending'])->name('pending');
        
        // Payment History
        Route::get('/history', [PaymentController::class, 'history'])->name('history');
        Route::get('/history/{payment}', [PaymentController::class, 'show'])->name('show');
        
        // Refund
        Route::post('/{payment}/refund', [PaymentController::class, 'refund'])->name('refund');
    });
    
    // ============================================
    // NOTIFICATION ROUTES
    // ============================================
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::get('/unread', [NotificationController::class, 'unread'])->name('unread');
        Route::get('/{notification}', [NotificationController::class, 'show'])->name('show');
        Route::post('/{notification}/read', [NotificationController::class, 'markAsRead'])->name('read');
        Route::post('/read-all', [NotificationController::class, 'markAllAsRead'])->name('read-all');
        Route::delete('/{notification}', [NotificationController::class, 'destroy'])->name('destroy');
        Route::post('/clear-all', [NotificationController::class, 'clearAll'])->name('clear-all');
        
        // Get notification count
        Route::get('/count/unread', [NotificationController::class, 'unreadCount'])->name('count.unread');
    });
    
    // ============================================
    // SEARCH ROUTES
    // ============================================
    Route::get('/search', [SearchController::class, 'index'])->name('search');
    Route::get('/search/events', [SearchController::class, 'events'])->name('search.events');
    Route::get('/search/users', [SearchController::class, 'users'])->name('search.users');
    Route::get('/search/suggestions', [SearchController::class, 'suggestions'])->name('search.suggestions');
    Route::get('/search/autocomplete', [SearchController::class, 'autocomplete'])->name('search.autocomplete');
    Route::post('/search/save', [SearchController::class, 'saveSearch'])->name('search.save');
    Route::get('/search/history', [SearchController::class, 'history'])->name('search.history');
    Route::delete('/search/history/{search}', [SearchController::class, 'deleteHistory'])->name('search.history.delete');
    Route::post('/search/history/clear', [SearchController::class, 'clearHistory'])->name('search.history.clear');
    
    // ============================================
    // REPORT ROUTES
    // ============================================
    Route::prefix('report')->name('report.')->group(function () {
        Route::post('/event/{event}', [ReportController::class, 'reportEvent'])->name('event');
        Route::post('/user/{user}', [ReportController::class, 'reportUser'])->name('user');
        Route::post('/review/{review}', [ReportController::class, 'reportReview'])->name('review');
        Route::get('/my-reports', [ReportController::class, 'myReports'])->name('my');
    });
    
    // ============================================
    // ORGANIZER ROUTES
    // ============================================
    Route::prefix('organizer')->name('organizer.')->middleware('organizer')->group(function () {
        // Dashboard
        Route::get('/dashboard', [OrganizerController::class, 'dashboard'])->name('dashboard');
        Route::get('/dashboard/stats', [OrganizerController::class, 'dashboardStats'])->name('dashboard.stats');
        
        // Events Management
        Route::get('/events', [OrganizerController::class, 'events'])->name('events');
        Route::get('/events/draft', [OrganizerController::class, 'draftEvents'])->name('events.draft');
        Route::get('/events/published', [OrganizerController::class, 'publishedEvents'])->name('events.published');
        Route::get('/events/past', [OrganizerController::class, 'pastEvents'])->name('events.past');
        Route::get('/events/cancelled', [OrganizerController::class, 'cancelledEvents'])->name('events.cancelled');
        
        // Analytics
        Route::get('/analytics', [OrganizerController::class, 'analytics'])->name('analytics');
        Route::get('/analytics/{event}', [OrganizerController::class, 'eventAnalytics'])->name('analytics.event');
        Route::get('/analytics/{event}/sales', [OrganizerController::class, 'salesAnalytics'])->name('analytics.sales');
        Route::get('/analytics/{event}/attendees', [OrganizerController::class, 'attendeeAnalytics'])->name('analytics.attendees');
        Route::get('/analytics/{event}/export', [OrganizerController::class, 'exportAnalytics'])->name('analytics.export');
        
        // Earnings
        Route::get('/earnings', [OrganizerController::class, 'earnings'])->name('earnings');
        Route::get('/earnings/summary', [OrganizerController::class, 'earningsSummary'])->name('earnings.summary');
        Route::get('/earnings/{event}', [OrganizerController::class, 'eventEarnings'])->name('earnings.event');
        Route::get('/earnings/export', [OrganizerController::class, 'exportEarnings'])->name('earnings.export');
        
        // Payouts
        Route::get('/payouts', [OrganizerController::class, 'payouts'])->name('payouts');
        Route::get('/payouts/create', [OrganizerController::class, 'createPayout'])->name('payouts.create');
        Route::post('/payouts/request', [OrganizerController::class, 'requestPayout'])->name('payouts.request');
        Route::get('/payouts/{payout}', [OrganizerController::class, 'showPayout'])->name('payouts.show');
        Route::get('/payouts/history', [OrganizerController::class, 'payoutHistory'])->name('payouts.history');
        
        // Attendee Management
        Route::get('/attendees', [OrganizerController::class, 'attendees'])->name('attendees');
        Route::get('/attendees/{event}', [OrganizerController::class, 'eventAttendees'])->name('attendees.event');
        Route::get('/attendees/{event}/export', [OrganizerController::class, 'exportAttendees'])->name('attendees.export');
        Route::post('/attendees/{event}/send-email', [OrganizerController::class, 'sendEmailToAttendees'])->name('attendees.email');
        
        // Reviews Management
        Route::get('/reviews', [OrganizerController::class, 'reviews'])->name('reviews');
        Route::get('/reviews/{event}', [OrganizerController::class, 'eventReviews'])->name('reviews.event');
        Route::post('/reviews/{review}/respond', [OrganizerController::class, 'respondToReview'])->name('reviews.respond');
        
        // Promotions Management
        Route::get('/promotions', [OrganizerController::class, 'promotions'])->name('promotions');
        Route::get('/promotions/active', [OrganizerController::class, 'activePromotions'])->name('promotions.active');
        Route::get('/promotions/expired', [OrganizerController::class, 'expiredPromotions'])->name('promotions.expired');
        
        // Team Management
        Route::get('/team', [OrganizerController::class, 'team'])->name('team');
        Route::post('/team/invite', [OrganizerController::class, 'inviteTeamMember'])->name('team.invite');
        Route::delete('/team/{member}', [OrganizerController::class, 'removeTeamMember'])->name('team.remove');
        Route::put('/team/{member}/role', [OrganizerController::class, 'updateMemberRole'])->name('team.role');
        
        // Scanner App
        Route::get('/scanner', [OrganizerController::class, 'scanner'])->name('scanner');
        Route::post('/scanner/verify-ticket', [OrganizerController::class, 'verifyTicket'])->name('scanner.verify');
        
        // Reports
        Route::get('/reports', [OrganizerController::class, 'reports'])->name('reports');
        Route::get('/reports/sales', [OrganizerController::class, 'salesReport'])->name('reports.sales');
        Route::get('/reports/attendance', [OrganizerController::class, 'attendanceReport'])->name('reports.attendance');
        Route::get('/reports/revenue', [OrganizerController::class, 'revenueReport'])->name('reports.revenue');
    });
    
    // ============================================
    // SETTINGS ROUTES
    // ============================================
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingsController::class, 'index'])->name('index');
        
        // Account Settings
        Route::get('/account', [SettingsController::class, 'account'])->name('account');
        Route::put('/account', [SettingsController::class, 'updateAccount'])->name('account.update');
        Route::delete('/account', [SettingsController::class, 'deleteAccount'])->name('account.delete');
        
        // Privacy Settings
        Route::get('/privacy', [SettingsController::class, 'privacy'])->name('privacy');
        Route::put('/privacy', [SettingsController::class, 'updatePrivacy'])->name('privacy.update');
        
        // Notification Settings
        Route::get('/notifications', [SettingsController::class, 'notifications'])->name('notifications');
        Route::put('/notifications', [SettingsController::class, 'updateNotifications'])->name('notifications.update');
        
        // Email Preferences
        Route::get('/email-preferences', [SettingsController::class, 'emailPreferences'])->name('email');
        Route::put('/email-preferences', [SettingsController::class, 'updateEmailPreferences'])->name('email.update');
        
        // Payment Methods
        Route::get('/payment', [SettingsController::class, 'payment'])->name('payment');
        Route::post('/payment', [SettingsController::class, 'addPaymentMethod'])->name('payment.add');
        Route::put('/payment/{method}', [SettingsController::class, 'updatePaymentMethod'])->name('payment.update');
        Route::delete('/payment/{method}', [SettingsController::class, 'removePaymentMethod'])->name('payment.remove');
        Route::post('/payment/{method}/default', [SettingsController::class, 'setDefaultPayment'])->name('payment.default');
        
        // Security Settings
        Route::get('/security', [SettingsController::class, 'security'])->name('security');
        Route::put('/security/password', [SettingsController::class, 'updatePassword'])->name('security.password');
        Route::post('/security/2fa/enable', [SettingsController::class, 'enableTwoFactor'])->name('security.2fa.enable');
        Route::post('/security/2fa/disable', [SettingsController::class, 'disableTwoFactor'])->name('security.2fa.disable');
        Route::get('/security/sessions', [SettingsController::class, 'sessions'])->name('security.sessions');
        Route::delete('/security/sessions/{session}', [SettingsController::class, 'revokeSession'])->name('security.sessions.revoke');
        Route::post('/security/sessions/revoke-all', [SettingsController::class, 'revokeAllSessions'])->name('security.sessions.revoke-all');
        
        // Connected Accounts
        Route::get('/connected-accounts', [SettingsController::class, 'connectedAccounts'])->name('connected');
        Route::post('/connected-accounts/{provider}', [SettingsController::class, 'connectAccount'])->name('connected.add');
        Route::delete('/connected-accounts/{provider}', [SettingsController::class, 'disconnectAccount'])->name('connected.remove');
        
        // Blocked Users
        Route::get('/blocked-users', [SettingsController::class, 'blockedUsers'])->name('blocked');
        Route::post('/blocked-users/{user}', [SettingsController::class, 'blockUser'])->name('blocked.add');
        Route::delete('/blocked-users/{user}', [SettingsController::class, 'unblockUser'])->name('blocked.remove');
        
        // Data Export
        Route::get('/data-export', [SettingsController::class, 'dataExport'])->name('export');
        Route::post('/data-export/request', [SettingsController::class, 'requestDataExport'])->name('export.request');
        Route::get('/data-export/download/{export}', [SettingsController::class, 'downloadDataExport'])->name('export.download');
        
        // Language & Region
        Route::get('/language', [SettingsController::class, 'language'])->name('language');
        Route::put('/language', [SettingsController::class, 'updateLanguage'])->name('language.update');
        
        // Appearance
        Route::get('/appearance', [SettingsController::class, 'appearance'])->name('appearance');
        Route::put('/appearance', [SettingsController::class, 'updateAppearance'])->name('appearance.update');
    });
});

// ============================================
// ADMIN ROUTES
// ============================================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified', 'admin'])->group(function () {
    
    // Dashboard
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [AdminController::class, 'stats'])->name('dashboard.stats');
    Route::get('/dashboard/recent-activity', [AdminController::class, 'recentActivity'])->name('dashboard.activity');
    
    // ============================================
    // USER MANAGEMENT
    // ============================================
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [AdminController::class, 'users'])->name('index');
        Route::get('/create', [AdminController::class, 'createUser'])->name('create');
        Route::post('/', [AdminController::class, 'storeUser'])->name('store');
        Route::get('/{user}', [AdminController::class, 'showUser'])->name('show');
        Route::get('/{user}/edit', [AdminController::class, 'editUser'])->name('edit');
        Route::put('/{user}', [AdminController::class, 'updateUser'])->name('update');
        Route::delete('/{user}', [AdminController::class, 'deleteUser'])->name('delete');
        
        // User Actions
        Route::post('/{user}/ban', [AdminController::class, 'banUser'])->name('ban');
        Route::post('/{user}/unban', [AdminController::class, 'unbanUser'])->name('unban');
        Route::post('/{user}/suspend', [AdminController::class, 'suspendUser'])->name('suspend');
        Route::post('/{user}/unsuspend', [AdminController::class, 'unsuspendUser'])->name('unsuspend');
        Route::post('/{user}/verify', [AdminController::class, 'verifyUser'])->name('verify');
        Route::post('/{user}/unverify', [AdminController::class, 'unverifyUser'])->name('unverify');
        Route::post('/{user}/reset-password', [AdminController::class, 'resetUserPassword'])->name('reset-password');
        Route::post('/{user}/send-email', [AdminController::class, 'sendEmailToUser'])->name('send-email');
        
        // User Activity
        Route::get('/{user}/activity', [AdminController::class, 'userActivity'])->name('activity');
        Route::get('/{user}/events', [AdminController::class, 'userEvents'])->name('events');
        Route::get('/{user}/tickets', [AdminController::class, 'userTickets'])->name('tickets');
        Route::get('/{user}/payments', [AdminController::class, 'userPayments'])->name('payments');
        
        // Bulk Actions
        Route::post('/bulk/delete', [AdminController::class, 'bulkDeleteUsers'])->name('bulk.delete');
        Route::post('/bulk/ban', [AdminController::class, 'bulkBanUsers'])->name('bulk.ban');
        Route::post('/bulk/send-email', [AdminController::class, 'bulkSendEmail'])->name('bulk.email');
        
        // Export Users
        Route::get('/export', [AdminController::class, 'exportUsers'])->name('export');
        
        // User Roles
        Route::get('/{user}/roles', [AdminController::class, 'userRoles'])->name('roles');
        Route::post('/{user}/roles', [AdminController::class, 'assignRole'])->name('roles.assign');
        Route::delete('/{user}/roles/{role}', [AdminController::class, 'removeRole'])->name('roles.remove');
    });
    
    // ============================================
    // EVENT MANAGEMENT
    // ============================================
    Route::prefix('events')->name('events.')->group(function () {
        Route::get('/', [AdminController::class, 'events'])->name('index');
        Route::get('/pending', [AdminController::class, 'pendingEvents'])->name('pending');
        Route::get('/approved', [AdminController::class, 'approvedEvents'])->name('approved');
        Route::get('/rejected', [AdminController::class, 'rejectedEvents'])->name('rejected');
        Route::get('/flagged', [AdminController::class, 'flaggedEvents'])->name('flagged');
        Route::get('/cancelled', [AdminController::class, 'cancelledEvents'])->name('cancelled');
        
        Route::get('/{event}', [AdminController::class, 'showEvent'])->name('show');
        Route::get('/{event}/edit', [AdminController::class, 'editEvent'])->name('edit');
        Route::put('/{event}', [AdminController::class, 'updateEvent'])->name('update');
        Route::delete('/{event}', [AdminController::class, 'deleteEvent'])->name('delete');
        
        // Event Moderation
        Route::post('/{event}/approve', [AdminController::class, 'approveEvent'])->name('approve');
        Route::post('/{event}/reject', [AdminController::class, 'rejectEvent'])->name('reject');
        Route::post('/{event}/flag', [AdminController::class, 'flagEvent'])->name('flag');
        Route::post('/{event}/unflag', [AdminController::class, 'unflagEvent'])->name('unflag');
        Route::post('/{event}/feature', [AdminController::class, 'featureEvent'])->name('feature');
        Route::post('/{event}/unfeature', [AdminController::class, 'unfeatureEvent'])->name('unfeature');
        Route::post('/{event}/force-cancel', [AdminController::class, 'forceCancelEvent'])->name('force-cancel');
        
        // Event Statistics
        Route::get('/{event}/statistics', [AdminController::class, 'eventStatistics'])->name('statistics');
        Route::get('/{event}/attendees', [AdminController::class, 'eventAttendees'])->name('attendees');
        Route::get('/{event}/revenue', [AdminController::class, 'eventRevenue'])->name('revenue');
        
        // Bulk Actions
        Route::post('/bulk/approve', [AdminController::class, 'bulkApproveEvents'])->name('bulk.approve');
        Route::post('/bulk/reject', [AdminController::class, 'bulkRejectEvents'])->name('bulk.reject');
        Route::post('/bulk/delete', [AdminController::class, 'bulkDeleteEvents'])->name('bulk.delete');
        
        // Export Events
        Route::get('/export', [AdminController::class, 'exportEvents'])->name('export');
    });
    
    // ============================================
    // CATEGORY MANAGEMENT
    // ============================================
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [AdminController::class, 'categories'])->name('index');
        Route::get('/create', [AdminController::class, 'createCategory'])->name('create');
        Route::post('/', [AdminController::class, 'storeCategory'])->name('store');
        Route::get('/{category}/edit', [AdminController::class, 'editCategory'])->name('edit');
        Route::put('/{category}', [AdminController::class, 'updateCategory'])->name('update');
        Route::delete('/{category}', [AdminController::class, 'deleteCategory'])->name('delete');
        Route::post('/{category}/reorder', [AdminController::class, 'reorderCategory'])->name('reorder');
    });
    
    // ============================================
    // REPORTS & MODERATION
    // ============================================
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [AdminController::class, 'reports'])->name('index');
        Route::get('/pending', [AdminController::class, 'pendingReports'])->name('pending');
        Route::get('/resolved', [AdminController::class, 'resolvedReports'])->name('resolved');
        Route::get('/dismissed', [AdminController::class, 'dismissedReports'])->name('dismissed');
        
        Route::get('/{report}', [AdminController::class, 'showReport'])->name('show');
        Route::post('/{report}/resolve', [AdminController::class, 'resolveReport'])->name('resolve');
        Route::post('/{report}/dismiss', [AdminController::class, 'dismissReport'])->name('dismiss');
        Route::post('/{report}/take-action', [AdminController::class, 'takeActionOnReport'])->name('action');
        
        // Report Types
        Route::get('/type/events', [AdminController::class, 'eventReports'])->name('type.events');
        Route::get('/type/users', [AdminController::class, 'userReports'])->name('type.users');
        Route::get('/type/reviews', [AdminController::class, 'reviewReports'])->name('type.reviews');
        
        // Bulk Actions
        Route::post('/bulk/resolve', [AdminController::class, 'bulkResolveReports'])->name('bulk.resolve');
        Route::post('/bulk/dismiss', [AdminController::class, 'bulkDismissReports'])->name('bulk.dismiss');
    });
    
    // ============================================
    // REVIEWS MANAGEMENT
    // ============================================
    Route::prefix('reviews')->name('reviews.')->group(function () {
        Route::get('/', [AdminController::class, 'reviews'])->name('index');
        Route::get('/flagged', [AdminController::class, 'flaggedReviews'])->name('flagged');
        Route::get('/{review}', [AdminController::class, 'showReview'])->name('show');
        Route::delete('/{review}', [AdminController::class, 'deleteReview'])->name('delete');
        Route::post('/{review}/flag', [AdminController::class, 'flagReview'])->name('flag');
        Route::post('/{review}/unflag', [AdminController::class, 'unflagReview'])->name('unflag');
        Route::post('/{review}/hide', [AdminController::class, 'hideReview'])->name('hide');
        Route::post('/{review}/show', [AdminController::class, 'showReview'])->name('show-action');
        
        // Bulk Actions
        Route::post('/bulk/delete', [AdminController::class, 'bulkDeleteReviews'])->name('bulk.delete');
        Route::post('/bulk/hide', [AdminController::class, 'bulkHideReviews'])->name('bulk.hide');
    });
    
    // ============================================
    // PROMOTIONS MANAGEMENT
    // ============================================
    Route::prefix('promotions')->name('promotions.')->group(function () {
        Route::get('/', [AdminController::class, 'promotions'])->name('index');
        Route::get('/{promosi}', [AdminController::class, 'showPromotion'])->name('show');
        Route::delete('/{promosi}', [AdminController::class, 'deletePromotion'])->name('delete');
        Route::post('/{promosi}/disable', [AdminController::class, 'disablePromotion'])->name('disable');
        Route::post('/{promosi}/enable', [AdminController::class, 'enablePromotion'])->name('enable');
        Route::get('/{promosi}/usage', [AdminController::class, 'promotionUsage'])->name('usage');
    });
    
    // ============================================
    // PAYMENTS & TRANSACTIONS
    // ============================================
    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/', [AdminController::class, 'payments'])->name('index');
        Route::get('/pending', [AdminController::class, 'pendingPayments'])->name('pending');
        Route::get('/completed', [AdminController::class, 'completedPayments'])->name('completed');
        Route::get('/failed', [AdminController::class, 'failedPayments'])->name('failed');
        Route::get('/refunded', [AdminController::class, 'refundedPayments'])->name('refunded');
        
        Route::get('/{payment}', [AdminController::class, 'showPayment'])->name('show');
        Route::post('/{payment}/refund', [AdminController::class, 'refundPayment'])->name('refund');
        Route::post('/{payment}/verify', [AdminController::class, 'verifyPayment'])->name('verify');
        
        // Export Payments
        Route::get('/export', [AdminController::class, 'exportPayments'])->name('export');
    });
    
    // ============================================
    // PAYOUTS MANAGEMENT
    // ============================================
    Route::prefix('payouts')->name('payouts.')->group(function () {
        Route::get('/', [AdminController::class, 'payouts'])->name('index');
        Route::get('/pending', [AdminController::class, 'pendingPayouts'])->name('pending');
        Route::get('/approved', [AdminController::class, 'approvedPayouts'])->name('approved');
        Route::get('/rejected', [AdminController::class, 'rejectedPayouts'])->name('rejected');
        Route::get('/completed', [AdminController::class, 'completedPayouts'])->name('completed');
        
        Route::get('/{payout}', [AdminController::class, 'showPayout'])->name('show');
        Route::post('/{payout}/approve', [AdminController::class, 'approvePayout'])->name('approve');
        Route::post('/{payout}/reject', [AdminController::class, 'rejectPayout'])->name('reject');
        Route::post('/{payout}/complete', [AdminController::class, 'completePayout'])->name('complete');
        
        // Bulk Actions
        Route::post('/bulk/approve', [AdminController::class, 'bulkApprovePayouts'])->name('bulk.approve');
        Route::post('/bulk/reject', [AdminController::class, 'bulkRejectPayouts'])->name('bulk.reject');
    });
    
    // ============================================
    // ANALYTICS & STATISTICS
    // ============================================
    Route::prefix('analytics')->name('analytics.')->group(function () {
        Route::get('/', [AdminController::class, 'analytics'])->name('index');
        Route::get('/overview', [AdminController::class, 'analyticsOverview'])->name('overview');
        Route::get('/users', [AdminController::class, 'userAnalytics'])->name('users');
        Route::get('/events', [AdminController::class, 'eventAnalytics'])->name('events');
        Route::get('/revenue', [AdminController::class, 'revenueAnalytics'])->name('revenue');
        Route::get('/tickets', [AdminController::class, 'ticketAnalytics'])->name('tickets');
        Route::get('/growth', [AdminController::class, 'growthAnalytics'])->name('growth');
        Route::get('/engagement', [AdminController::class, 'engagementAnalytics'])->name('engagement');
        Route::get('/geographic', [AdminController::class, 'geographicAnalytics'])->name('geographic');
        
        // Export Analytics
        Route::post('/export', [AdminController::class, 'exportAnalytics'])->name('export');
    });
    
    // ============================================
    // NOTIFICATIONS MANAGEMENT
    // ============================================
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [AdminController::class, 'notifications'])->name('index');
        Route::get('/create', [AdminController::class, 'createNotification'])->name('create');
        Route::post('/', [AdminController::class, 'sendNotification'])->name('send');
        Route::get('/{notification}', [AdminController::class, 'showNotification'])->name('show');
        Route::delete('/{notification}', [AdminController::class, 'deleteNotification'])->name('delete');
        
        // Broadcast Notifications
        Route::get('/broadcast/create', [AdminController::class, 'createBroadcast'])->name('broadcast.create');
        Route::post('/broadcast/send', [AdminController::class, 'sendBroadcast'])->name('broadcast.send');
        Route::get('/broadcast/history', [AdminController::class, 'broadcastHistory'])->name('broadcast.history');
    });
    
    // ============================================
    // EMAIL MANAGEMENT
    // ============================================
    Route::prefix('emails')->name('emails.')->group(function () {
        Route::get('/', [AdminController::class, 'emails'])->name('index');
        Route::get('/templates', [AdminController::class, 'emailTemplates'])->name('templates');
        Route::get('/templates/create', [AdminController::class, 'createEmailTemplate'])->name('templates.create');
        Route::post('/templates', [AdminController::class, 'storeEmailTemplate'])->name('templates.store');
        Route::get('/templates/{template}/edit', [AdminController::class, 'editEmailTemplate'])->name('templates.edit');
        Route::put('/templates/{template}', [AdminController::class, 'updateEmailTemplate'])->name('templates.update');
        Route::delete('/templates/{template}', [AdminController::class, 'deleteEmailTemplate'])->name('templates.delete');
        
        Route::get('/send', [AdminController::class, 'sendEmailForm'])->name('send.form');
        Route::post('/send', [AdminController::class, 'sendEmail'])->name('send');
        Route::get('/history', [AdminController::class, 'emailHistory'])->name('history');
        Route::get('/failed', [AdminController::class, 'failedEmails'])->name('failed');
        Route::post('/failed/{email}/retry', [AdminController::class, 'retryEmail'])->name('failed.retry');
    });
    
    // ============================================
    // SYSTEM SETTINGS
    // ============================================
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [AdminController::class, 'settings'])->name('index');
        
        // General Settings
        Route::get('/general', [AdminController::class, 'generalSettings'])->name('general');
        Route::put('/general', [AdminController::class, 'updateGeneralSettings'])->name('general.update');
        
        // Site Settings
        Route::get('/site', [AdminController::class, 'siteSettings'])->name('site');
        Route::put('/site', [AdminController::class, 'updateSiteSettings'])->name('site.update');
        
        // Email Settings
        Route::get('/email', [AdminController::class, 'emailSettings'])->name('email');
        Route::put('/email', [AdminController::class, 'updateEmailSettings'])->name('email.update');
        Route::post('/email/test', [AdminController::class, 'testEmail'])->name('email.test');
        
        // Payment Gateway Settings
        Route::get('/payment-gateway', [AdminController::class, 'paymentGatewaySettings'])->name('payment-gateway');
        Route::put('/payment-gateway', [AdminController::class, 'updatePaymentGatewaySettings'])->name('payment-gateway.update');
        
        // Commission Settings
        Route::get('/commission', [AdminController::class, 'commissionSettings'])->name('commission');
        Route::put('/commission', [AdminController::class, 'updateCommissionSettings'])->name('commission.update');
        
        // SEO Settings
        Route::get('/seo', [AdminController::class, 'seoSettings'])->name('seo');
        Route::put('/seo', [AdminController::class, 'updateSeoSettings'])->name('seo.update');
        
        // Social Media Settings
        Route::get('/social-media', [AdminController::class, 'socialMediaSettings'])->name('social-media');
        Route::put('/social-media', [AdminController::class, 'updateSocialMediaSettings'])->name('social-media.update');
        
        // Security Settings
        Route::get('/security', [AdminController::class, 'securitySettings'])->name('security');
        Route::put('/security', [AdminController::class, 'updateSecuritySettings'])->name('security.update');
        
        // Maintenance Mode
        Route::get('/maintenance', [AdminController::class, 'maintenanceSettings'])->name('maintenance');
        Route::post('/maintenance/enable', [AdminController::class, 'enableMaintenance'])->name('maintenance.enable');
        Route::post('/maintenance/disable', [AdminController::class, 'disableMaintenance'])->name('maintenance.disable');
        
        // Cache Management
        Route::get('/cache', [AdminController::class, 'cacheSettings'])->name('cache');
        Route::post('/cache/clear', [AdminController::class, 'clearCache'])->name('cache.clear');
        Route::post('/cache/clear-views', [AdminController::class, 'clearViewCache'])->name('cache.clear-views');
        Route::post('/cache/clear-routes', [AdminController::class, 'clearRouteCache'])->name('cache.clear-routes');
        Route::post('/cache/clear-config', [AdminController::class, 'clearConfigCache'])->name('cache.clear-config');
        
        // Backup Settings
        Route::get('/backup', [AdminController::class, 'backupSettings'])->name('backup');
        Route::post('/backup/create', [AdminController::class, 'createBackup'])->name('backup.create');
        Route::get('/backup/download/{backup}', [AdminController::class, 'downloadBackup'])->name('backup.download');
        Route::delete('/backup/{backup}', [AdminController::class, 'deleteBackup'])->name('backup.delete');
        
        // API Settings
        Route::get('/api', [AdminController::class, 'apiSettings'])->name('api');
        Route::put('/api', [AdminController::class, 'updateApiSettings'])->name('api.update');
        Route::post('/api/generate-key', [AdminController::class, 'generateApiKey'])->name('api.generate-key');
    });
    
    // ============================================
    // ROLES & PERMISSIONS
    // ============================================
    Route::prefix('roles')->name('roles.')->group(function () {
        Route::get('/', [AdminController::class, 'roles'])->name('index');
        Route::get('/create', [AdminController::class, 'createRole'])->name('create');
        Route::post('/', [AdminController::class, 'storeRole'])->name('store');
        Route::get('/{role}/edit', [AdminController::class, 'editRole'])->name('edit');
        Route::put('/{role}', [AdminController::class, 'updateRole'])->name('update');
        Route::delete('/{role}', [AdminController::class, 'deleteRole'])->name('delete');
        
        // Permissions
        Route::get('/{role}/permissions', [AdminController::class, 'rolePermissions'])->name('permissions');
        Route::post('/{role}/permissions', [AdminController::class, 'updateRolePermissions'])->name('permissions.update');
    });
    
    Route::prefix('permissions')->name('permissions.')->group(function () {
        Route::get('/', [AdminController::class, 'permissions'])->name('index');
        Route::get('/create', [AdminController::class, 'createPermission'])->name('create');
        Route::post('/', [AdminController::class, 'storePermission'])->name('store');
        Route::get('/{permission}/edit', [AdminController::class, 'editPermission'])->name('edit');
        Route::put('/{permission}', [AdminController::class, 'updatePermission'])->name('update');
        Route::delete('/{permission}', [AdminController::class, 'deletePermission'])->name('delete');
    });
    
    // ============================================
    // ACTIVITY LOG
    // ============================================
    Route::prefix('activity-log')->name('activity.')->group(function () {
        Route::get('/', [AdminController::class, 'activityLog'])->name('index');
        Route::get('/{log}', [AdminController::class, 'showActivityLog'])->name('show');
        Route::delete('/{log}', [AdminController::class, 'deleteActivityLog'])->name('delete');
        Route::post('/clear', [AdminController::class, 'clearActivityLog'])->name('clear');
        Route::get('/export', [AdminController::class, 'exportActivityLog'])->name('export');
        
        // Filter by type
        Route::get('/type/users', [AdminController::class, 'userActivityLog'])->name('type.users');
        Route::get('/type/events', [AdminController::class, 'eventActivityLog'])->name('type.events');
        Route::get('/type/payments', [AdminController::class, 'paymentActivityLog'])->name('type.payments');
        Route::get('/type/admin', [AdminController::class, 'adminActivityLog'])->name('type.admin');
    });
    
    // ============================================
    // SYSTEM LOGS
    // ============================================
    Route::prefix('logs')->name('logs.')->group(function () {
        Route::get('/', [AdminController::class, 'systemLogs'])->name('index');
        Route::get('/errors', [AdminController::class, 'errorLogs'])->name('errors');
        Route::get('/access', [AdminController::class, 'accessLogs'])->name('access');
        Route::get('/security', [AdminController::class, 'securityLogs'])->name('security');
        Route::delete('/{log}', [AdminController::class, 'deleteLog'])->name('delete');
        Route::post('/clear', [AdminController::class, 'clearLogs'])->name('clear');
    });
    
    // ============================================
    // PAGES MANAGEMENT
    // ============================================
    Route::prefix('pages')->name('pages.')->group(function () {
        Route::get('/', [AdminController::class, 'pages'])->name('index');
        Route::get('/create', [AdminController::class, 'createPage'])->name('create');
        Route::post('/', [AdminController::class, 'storePage'])->name('store');
        Route::get('/{page}/edit', [AdminController::class, 'editPage'])->name('edit');
        Route::put('/{page}', [AdminController::class, 'updatePage'])->name('update');
        Route::delete('/{page}', [AdminController::class, 'deletePage'])->name('delete');
        Route::post('/{page}/publish', [AdminController::class, 'publishPage'])->name('publish');
        Route::post('/{page}/unpublish', [AdminController::class, 'unpublishPage'])->name('unpublish');
    });
    
    // ============================================
    // MENU MANAGEMENT
    // ============================================
    Route::prefix('menus')->name('menus.')->group(function () {
        Route::get('/', [AdminController::class, 'menus'])->name('index');
        Route::get('/create', [AdminController::class, 'createMenu'])->name('create');
        Route::post('/', [AdminController::class, 'storeMenu'])->name('store');
        Route::get('/{menu}/edit', [AdminController::class, 'editMenu'])->name('edit');
        Route::put('/{menu}', [AdminController::class, 'updateMenu'])->name('update');
        Route::delete('/{menu}', [AdminController::class, 'deleteMenu'])->name('delete');
        Route::post('/{menu}/reorder', [AdminController::class, 'reorderMenu'])->name('reorder');
    });
    
    // ============================================
    // MEDIA LIBRARY
    // ============================================
    Route::prefix('media')->name('media.')->group(function () {
        Route::get('/', [AdminController::class, 'mediaLibrary'])->name('index');
        Route::post('/upload', [AdminController::class, 'uploadMedia'])->name('upload');
        Route::get('/{media}', [AdminController::class, 'showMedia'])->name('show');
        Route::put('/{media}', [AdminController::class, 'updateMedia'])->name('update');
        Route::delete('/{media}', [AdminController::class, 'deleteMedia'])->name('delete');
        Route::post('/bulk/delete', [AdminController::class, 'bulkDeleteMedia'])->name('bulk.delete');
    });
    
    // ============================================
    // FEATURED CONTENT
    // ============================================
    Route::prefix('featured')->name('featured.')->group(function () {
        Route::get('/', [AdminController::class, 'featuredContent'])->name('index');
        Route::post('/events/{event}', [AdminController::class, 'addFeaturedEvent'])->name('events.add');
        Route::delete('/events/{event}', [AdminController::class, 'removeFeaturedEvent'])->name('events.remove');
        Route::post('/reorder', [AdminController::class, 'reorderFeatured'])->name('reorder');
    });
    
    // ============================================
    // ANNOUNCEMENTS
    // ============================================
    Route::prefix('announcements')->name('announcements.')->group(function () {
        Route::get('/', [AdminController::class, 'announcements'])->name('index');
        Route::get('/create', [AdminController::class, 'createAnnouncement'])->name('create');
        Route::post('/', [AdminController::class, 'storeAnnouncement'])->name('store');
        Route::get('/{announcement}/edit', [AdminController::class, 'editAnnouncement'])->name('edit');
        Route::put('/{announcement}', [AdminController::class, 'updateAnnouncement'])->name('update');
        Route::delete('/{announcement}', [AdminController::class, 'deleteAnnouncement'])->name('delete');
        Route::post('/{announcement}/publish', [AdminController::class, 'publishAnnouncement'])->name('publish');
        Route::post('/{announcement}/unpublish', [AdminController::class, 'unpublishAnnouncement'])->name('unpublish');
    });
    
    // ============================================
    // SUPPORT TICKETS
    // ============================================
    Route::prefix('support')->name('support.')->group(function () {
        Route::get('/', [AdminController::class, 'supportTickets'])->name('index');
        Route::get('/open', [AdminController::class, 'openTickets'])->name('open');
        Route::get('/closed', [AdminController::class, 'closedTickets'])->name('closed');
        Route::get('/{ticket}', [AdminController::class, 'showTicket'])->name('show');
        Route::post('/{ticket}/assign/{user}', [AdminController::class, 'assignTicket'])->name('assign');
        Route::post('/{ticket}/respond', [AdminController::class, 'respondToTicket'])->name('respond');
        Route::post('/{ticket}/close', [AdminController::class, 'closeTicket'])->name('close');
        Route::post('/{ticket}/reopen', [AdminController::class, 'reopenTicket'])->name('reopen');
        Route::delete('/{ticket}', [AdminController::class, 'deleteTicket'])->name('delete');
    });
});