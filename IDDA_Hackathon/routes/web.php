<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvestmentController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\BusinessController;

// Redirect root to login
Route::get('/', function () {
    if (session()->has('is_authenticated')) {
        return redirect()->route('dashboard.business');
    }
    return redirect()->route('login');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard routes
Route::prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/business', [DashboardController::class, 'business'])->name('business');
});

// Investment API routes
Route::prefix('api/investment')->name('api.investment.')->group(function () {
    Route::get('/portfolio', [InvestmentController::class, 'getPortfolioData'])->name('portfolio');
    Route::get('/trades', [InvestmentController::class, 'getMyTrades'])->name('trades');
    Route::get('/watchlist', [InvestmentController::class, 'getWatchlist'])->name('watchlist');
    Route::get('/top-movers', [InvestmentController::class, 'getTopMovers'])->name('top-movers');
    Route::get('/stock/{symbol}', [InvestmentController::class, 'getStockData'])->name('stock');
});

// Chat API routes
Route::prefix('api/chat')->name('api.chat.')->group(function () {
    Route::post('/message', [ChatController::class, 'sendMessage'])->name('message');
});

// Business API routes
Route::prefix('api/business')->name('api.business.')->group(function () {
    // Products
    Route::get('/products', [BusinessController::class, 'getProducts'])->name('products.index');
    Route::post('/products', [BusinessController::class, 'createProduct'])->name('products.create');
    Route::put('/products/{id}', [BusinessController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{id}', [BusinessController::class, 'deleteProduct'])->name('products.delete');
    
    // B2B Companies
    Route::get('/b2b-companies', [BusinessController::class, 'getB2BCompanies'])->name('b2b-companies.index');
    Route::post('/b2b-companies', [BusinessController::class, 'createB2BCompany'])->name('b2b-companies.create');
    Route::put('/b2b-companies/{id}', [BusinessController::class, 'updateB2BCompany'])->name('b2b-companies.update');
    Route::delete('/b2b-companies/{id}', [BusinessController::class, 'deleteB2BCompany'])->name('b2b-companies.delete');
    
    // Orders
    Route::get('/orders', [BusinessController::class, 'getOrders'])->name('orders.index');
    Route::post('/orders', [BusinessController::class, 'createOrder'])->name('orders.create');
    Route::put('/orders/{id}', [BusinessController::class, 'updateOrder'])->name('orders.update');
    Route::delete('/orders/{id}', [BusinessController::class, 'deleteOrder'])->name('orders.delete');
    
    // Messages
    Route::get('/messages', [BusinessController::class, 'getMessages'])->name('messages.index');
    Route::post('/messages', [BusinessController::class, 'createMessage'])->name('messages.create');
    Route::put('/messages/{id}', [BusinessController::class, 'updateMessage'])->name('messages.update');
    Route::delete('/messages/{id}', [BusinessController::class, 'deleteMessage'])->name('messages.delete');
    
    // Requests
    Route::get('/requests', [BusinessController::class, 'getRequests'])->name('requests.index');
    Route::post('/requests', [BusinessController::class, 'createRequest'])->name('requests.create');
    Route::put('/requests/{id}', [BusinessController::class, 'updateRequest'])->name('requests.update');
    Route::delete('/requests/{id}', [BusinessController::class, 'deleteRequest'])->name('requests.delete');
    
    // Product Announcements
    Route::get('/product-announcements', [BusinessController::class, 'getProductAnnouncements'])->name('product-announcements.index');
    Route::post('/product-announcements', [BusinessController::class, 'createProductAnnouncement'])->name('product-announcements.create');
    Route::put('/product-announcements/{id}', [BusinessController::class, 'updateProductAnnouncement'])->name('product-announcements.update');
    Route::delete('/product-announcements/{id}', [BusinessController::class, 'deleteProductAnnouncement'])->name('product-announcements.delete');
    
    // Feedbacks
    Route::get('/feedbacks', [BusinessController::class, 'getFeedbacks'])->name('feedbacks.index');
    Route::post('/feedbacks', [BusinessController::class, 'createFeedback'])->name('feedbacks.create');
    Route::put('/feedbacks/{id}', [BusinessController::class, 'updateFeedback'])->name('feedbacks.update');
    Route::delete('/feedbacks/{id}', [BusinessController::class, 'deleteFeedback'])->name('feedbacks.delete');
    
    // AI Analysis
    Route::post('/analyze-company', [BusinessController::class, 'analyzeCompany'])->name('analyze-company');
});
