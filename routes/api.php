<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\NewsletterController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Auth Routes (Public)
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);

// Auth Routes (Protected)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    
    // Admin Routes
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index']);
        
        // Articles
        Route::apiResource('articles', ArticleController::class);
        
        // Categories
        Route::apiResource('categories', CategoryController::class);
        
        // Tags
        Route::apiResource('tags', TagController::class);
        
        // Comments
        Route::get('/comments', [CommentController::class, 'index']);
        Route::post('/comments/{id}/approve', [CommentController::class, 'approve']);
        Route::post('/comments/{id}/reject', [CommentController::class, 'reject']);
        Route::delete('/comments/{id}', [CommentController::class, 'destroy']);
        
        // Projects
        Route::apiResource('projects', ProjectController::class);
        
        // Newsletter Management
        Route::get('/subscribers', [NewsletterController::class, 'index']);
        Route::get('/settings', [SettingsController::class, 'index']);
        Route::put('/settings', [SettingsController::class, 'update']);
    });
});

// Newsletter
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe']);
Route::post('/newsletter/unsubscribe/{email}', [NewsletterController::class, 'unsubscribe']);

// Public Settings
Route::get('/settings', [SettingsController::class, 'getPublic']);

// Public Routes
Route::get('/articles', [ArticleController::class, 'publicIndex']);
Route::get('/articles/featured', [ArticleController::class, 'featured']);
Route::get('/articles/most-popular', [ArticleController::class, 'mostPopular']);
Route::get('/articles/search/{term}', [ArticleController::class, 'search']);
Route::get('/articles/{slug}', [ArticleController::class, 'publicShow']);

Route::get('/categories', [CategoryController::class, 'publicIndex']);
Route::get('/categories/{slug}', [CategoryController::class, 'publicShow']);

Route::get('/tags', [TagController::class, 'publicIndex']);
Route::get('/tags/{slug}', [TagController::class, 'publicShow']);

Route::get('/articles/{slug}/comments', [CommentController::class, 'publicIndex']);

Route::get('/projects', [ProjectController::class, 'publicIndex']);
Route::get('/projects/{slug}', [ProjectController::class, 'publicShow']);

Route::post('/articles/{slug}/comments', [CommentController::class, 'store']);
