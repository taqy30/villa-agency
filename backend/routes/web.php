<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\Api\TranslationController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;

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

// ============================================================================
// Bahasa & Utilitas ROUTES
// ============================================================================

Route::middleware(['web'])->group(function () {
    /**
     * Language Switcher
     * Must be outside locale middleware to avoid issues
     */
    Route::get('/lang/{locale}', function (string $locale) {
        if (!in_array($locale, ['en', 'id'])) {
            abort(404);
        }
        
        session(['locale' => $locale]);
        session()->save();
        app()->setLocale($locale);
        
        Log::info('Language switcher called', [
            'requested_locale' => $locale,
            'session_locale' => session('locale'),
            'app_locale' => app()->getLocale(),
            'previous_url' => url()->previous(),
        ]);
        
        $previousUrl = url()->previous();
        if ($previousUrl && $previousUrl !== url()->current() && strpos($previousUrl, url('/')) === 0) {
            return redirect($previousUrl);
        }
        
        return redirect()->route('site.home');
    })->name('site.lang.switch');

    /**
     * Translation API
     */
    Route::post('/translate', [TranslationController::class, 'translate'])
        ->name('api.translate');
});

// ============================================================================
// Autentikasi ROUTES
// ============================================================================

Route::middleware(['web'])->group(function () {
    // Login Routes
    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    // Registration Routes
    Route::get('/register', [AuthController::class, 'showRegisterForm'])
        ->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    // Logout Route (POST only for security)
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
    
    // Password Reset Routes
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])
        ->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])
        ->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])
        ->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.update');
});

// ============================================================================
// Public Site ROUTES (with locale middleware)
// ============================================================================

Route::middleware(['web', 'setlocale'])
    ->name('site.')
    ->group(function () {
        
        // --------------------------------------------------------------------
        // HOME ROUTES
        // --------------------------------------------------------------------
        Route::get('/', [HomeController::class, 'index'])
            ->name('home');
        
        // --------------------------------------------------------------------
        // PROPERTY ROUTES
        // --------------------------------------------------------------------
        Route::prefix('properties')
            ->name('properties.')
            ->group(function () {
                // Properties listing
                Route::get('/', [PropertyController::class, 'index'])
                    ->name('index');
                
                // Property details (with query params: ?id=X or ?slug=X)
                Route::get('/details', [PropertyController::class, 'details'])
                    ->name('details');
                
                // API endpoint for AJAX property detail
                Route::get('/api/{id}', [PropertyController::class, 'getPropertyDetail'])
                    ->name('api.detail')
                    ->where('id', '[0-9]+');
                
                // Single property by ID or slug (must be last to avoid conflicts)
                Route::get('/{id}', [PropertyController::class, 'show'])
                    ->name('show')
                    ->where('id', '[0-9A-Za-z\-]+');
            });
        
        // Backward compatibility: property-details route (without prefix)
        Route::get('/property-details', [PropertyController::class, 'details'])
            ->name('property-details');
        
        // --------------------------------------------------------------------
        // NEWS ROUTES
        // --------------------------------------------------------------------
        Route::prefix('news')
            ->name('news.')
            ->group(function () {
                // News listing
                Route::get('/', [NewsController::class, 'index'])
                    ->name('index');
                
                // Comment and Like routes (must be before show route)
                Route::post('/{slug}/comment', [NewsController::class, 'storeComment'])
                    ->name('comment.store')
                    ->where('slug', '[0-9A-Za-z\-]+');
                
                Route::post('/{slug}/like', [NewsController::class, 'toggleLike'])
                    ->name('like.toggle')
                    ->where('slug', '[0-9A-Za-z\-]+');
                
                // Single news by slug
                Route::get('/{slug}', [NewsController::class, 'show'])
                    ->name('show')
                    ->where('slug', '[0-9A-Za-z\-]+');
            });
        
        // --------------------------------------------------------------------
        // CONTACT ROUTES
        // --------------------------------------------------------------------
        Route::get('/contact', [ContactController::class, 'index'])
            ->name('contact');
        Route::post('/contact', [ContactController::class, 'sendMessage'])
            ->name('contact.send');
        
        // --------------------------------------------------------------------
        // LEGACY HTML ROUTES (Redirects for SEO)
        // --------------------------------------------------------------------
        Route::prefix('legacy')->group(function () {
            Route::get('/index.html', fn () => redirect()->route('site.home'));
            Route::get('/properties.html', fn () => redirect()->route('site.properties.index'));
            Route::get('/property-details.html', fn () => redirect()->route('site.properties.details'));
            Route::get('/contact.html', fn () => redirect()->route('site.contact'));
        });
    });

// ============================================================================
// AUTHENTICATED USER ROUTES
// ============================================================================

Route::middleware(['web', 'setlocale', 'auth', 'user'])
    ->name('site.user.')
    ->prefix('user')
    ->group(function () {
        // Add user-specific routes here
        // Example: Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    });

// ============================================================================
// ADMIN ROUTES (Filament handles most admin routes)
// ============================================================================

Route::middleware(['web', 'setlocale', 'auth', 'admin'])
    ->name('site.admin.')
    ->prefix('admin')
    ->group(function () {
        // Admin-specific custom routes can be added here if needed
        // Note: Filament admin panel is already protected by EnsureUserIsAdmin middleware
    });
