<?php

use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WebController::class, 'home'])->name('home');
Route::get('/leaderboard', [WebController::class, 'leaderboard'])->name('leaderboard');
Route::get('/pesan-kesan', [WebController::class, 'feedbackForm'])->name('feedback.form');
Route::get('/terima-kasih/{feedback}', [WebController::class, 'thankYou'])->name('feedback.thankyou');
Route::post('/feedback', [WebController::class, 'storeFeedback'])->name('feedback.store');
Route::get('/admin', [WebController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin', [WebController::class, 'adminLogin'])->name('admin.login.post');
Route::post('/admin/logout', [WebController::class, 'adminLogout'])->name('admin.logout');
Route::get('/dashboard', [WebController::class, 'dashboard'])->name('dashboard');
Route::put('/feedback/{feedback}', [WebController::class, 'updateFeedback'])->name('feedback.update');
Route::delete('/feedback/{feedback}', [WebController::class, 'destroyFeedback'])->name('feedback.destroy');