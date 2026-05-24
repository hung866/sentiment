<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CrawlController;
use App\Http\Controllers\AIReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    // Dashboard = Crawl comment
    Route::get('/dashboard', [CrawlController::class, 'index'])->name('dashboard');
    Route::post('/dashboard', [CrawlController::class, 'crawl'])->name('crawl.tiki');
    Route::post('/reset-display', [CrawlController::class, 'resetDisplay'])->name('reset.display');
    Route::post('/crawl-lazada', [CrawlController::class, 'crawlLazada'])->name('crawl.lazada');
    Route::post('/comments/filter-and-save', [CrawlController::class, 'filterAndSave'])->name('comments.filterAndSave');
    Route::post('/analyze', [CrawlController::class, 'analyze'])->name('analyze');
    Route::post('/api/analyze-comments', [\App\Http\Controllers\GeminiController::class, 'analyzeComments'])->name('api.analyze');
    Route::post('/api/generate-reply', [\App\Http\Controllers\GeminiController::class, 'generateSellerReply'])->name('api.generateReply');
    Route::get('/ai-review/chat/{product}', [AIReviewController::class, 'chat'])->name('ai-review.chat');
    Route::post('/ai-review/ask', [AIReviewController::class, 'ask'])->name('ai-review.ask');

    // Summary
    Route::get('/summary', [CrawlController::class, 'summaryIndex'])->name('summary.index');
    Route::get('/summary/{productId}/{shopId}', [CrawlController::class, 'summary'])->name('summary');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
