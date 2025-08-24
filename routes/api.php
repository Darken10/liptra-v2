<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (V1 & V2)
|--------------------------------------------------------------------------
|
| Le préfixe "/api" est appliqué automatiquement par bootstrap/app.php.
| Ici, on structure V1 (historique) et V2 (nouvelle) conformément au guide.
|
*/

// Paiement (root)
Route::post('process-payment/{provider}', [\App\Http\Controllers\Api\PaymentController::class, 'process'])
    ->name('api.process-payment');

// =====================
// V1 (historique)
// =====================
Route::name('api.v1.')->group(function () {
    // Auth V1 (si conservée)
    Route::prefix('auth')->name('auth.')->group(function () {
        // POST /api/auth/register, /login, /me ...
    });

    // Compagnie: gestion voyages et passagers
    Route::middleware('auth:sanctum')->prefix('compagnie')->name('compagnie.')->group(function () {
        Route::get('voyages', [\App\Http\Controllers\Api\V1\Compagnie\VoyagesController::class, 'index'])->name('voyages.index');
        Route::get('voyages/{id}/show-with-passagers', [\App\Http\Controllers\Api\V1\Compagnie\VoyagesController::class, 'showWithPassagers'])->name('voyages.show-with-passagers');
        Route::get('voyages/{id}/instance-details', [\App\Http\Controllers\Api\V1\Compagnie\VoyagesController::class, 'instanceDetails'])->name('voyages.instance-details');
    });

    // Validation ticket
    Route::prefix('ticket')->name('ticket.')->group(function () {
        Route::get('verification/{code}', [\App\Http\Controllers\Api\V1\TicketValidationController::class, 'verify'])->name('verification');
        Route::post('valider', [\App\Http\Controllers\Api\V1\TicketValidationController::class, 'validateTicket'])->name('valider');
    });

    // Posts (social)
    Route::prefix('posts')->name('posts.')->group(function () {
        // GET /api/posts
        // POST /api/posts/{id}/like, /unlike
        // GET/POST /api/posts/{id}/comments
    });
});

// =====================
// V2 (nouvelle API)
// =====================
Route::prefix('v2')->name('api.v2.')->group(function () {
    // Auth V2
    Route::prefix('auth')->name('auth.')->group(function () {
        Route::post('register', [\App\Http\Controllers\Api\V2\AuthController::class, 'register'])->name('register');
        Route::post('login', [\App\Http\Controllers\Api\V2\AuthController::class, 'login'])->name('login');
        Route::post('logout', [\App\Http\Controllers\Api\V2\AuthController::class, 'logout'])->middleware('auth:sanctum')->name('logout');
        Route::post('send-otp', [\App\Http\Controllers\Api\V2\AuthController::class, 'sendOtp'])->name('send-otp');
        Route::post('verify-otp', [\App\Http\Controllers\Api\V2\AuthController::class, 'verifyOtp'])->name('verify-otp');
        Route::post('forgot-password', [\App\Http\Controllers\Api\V2\AuthController::class, 'forgotPassword'])->name('forgot-password');
        Route::post('reset-password', [\App\Http\Controllers\Api\V2\AuthController::class, 'resetPassword'])->name('reset-password');
    });

    // Voyages (trips)
    Route::prefix('trips')->name('trips.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\V2\TripsController::class, 'index'])->name('index');
        Route::get('{id}', [\App\Http\Controllers\Api\V2\TripsController::class, 'show'])->name('show');
        Route::get('{id}/seats', [\App\Http\Controllers\Api\V2\TripsController::class, 'seats'])->name('seats');
    });

    // Tickets (protégés)
    Route::middleware('auth:sanctum')->prefix('tickets')->name('tickets.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\V2\TicketsController::class, 'index'])->name('index');
        Route::get('{id}', [\App\Http\Controllers\Api\V2\TicketsController::class, 'show'])->name('show');
        Route::post('/', [\App\Http\Controllers\Api\V2\TicketsController::class, 'store'])->name('store');
        Route::post('{id}/cancel', [\App\Http\Controllers\Api\V2\TicketsController::class, 'cancel'])->name('cancel');
        Route::post('{id}/transfer', [\App\Http\Controllers\Api\V2\TicketsController::class, 'transfer'])->name('transfer');
        Route::get('{id}/qr-code', [\App\Http\Controllers\Api\V2\TicketsController::class, 'qrCode'])->name('qr');
    });

    // Notifications (protégées)
    Route::middleware('auth:sanctum')->prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\V2\NotificationsController::class, 'index'])->name('index');
        Route::post('mark-as-read', [\App\Http\Controllers\Api\V2\NotificationsController::class, 'markAsRead'])->name('mark-as-read');
        Route::post('mark-all-as-read', [\App\Http\Controllers\Api\V2\NotificationsController::class, 'markAllAsRead'])->name('mark-all-as-read');
        Route::delete('{id}', [\App\Http\Controllers\Api\V2\NotificationsController::class, 'destroy'])->name('destroy');
        Route::delete('/', [\App\Http\Controllers\Api\V2\NotificationsController::class, 'destroyAll'])->name('destroy-all');
    });

    // Articles (publics + actions protégées au besoin)
    Route::prefix('articles')->name('articles.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\V2\ArticlesController::class, 'index'])->name('index');
        Route::get('{id}', [\App\Http\Controllers\Api\V2\ArticlesController::class, 'show'])->name('show');
        Route::post('{id}/like', [\App\Http\Controllers\Api\V2\ArticlesController::class, 'like'])->middleware('auth:sanctum')->name('like');
        Route::get('{id}/comments', [\App\Http\Controllers\Api\V2\ArticlesController::class, 'commentsIndex'])->name('comments.index');
        Route::post('{id}/comments', [\App\Http\Controllers\Api\V2\ArticlesController::class, 'commentsStore'])->middleware('auth:sanctum')->name('comments.store');
        Route::get('categories', [\App\Http\Controllers\Api\V2\ArticlesController::class, 'categories'])->name('categories');
    });
});
