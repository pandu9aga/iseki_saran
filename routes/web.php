<?php

use App\Http\Controllers\Leader\LeaderController;
use App\Http\Controllers\Leader\LeaderMemberController;
use App\Http\Controllers\Leader\LeaderSuggestionController;
use App\Http\Controllers\Leader\CommentController;
use App\Http\Controllers\Leader\UserController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\Member\MemberController;
use App\Http\Controllers\Member\SuggestionController;
use App\Http\Middleware\LeaderMiddleware;
use App\Http\Middleware\MemberMiddleware;
use Illuminate\Support\Facades\Route;

// Route::get('/', [MemberController::class, 'index'])->name('/');
Route::get('/', [MainController::class, 'index'])->name('/');
Route::get('/login', [MainController::class, 'index'])->name('login');
Route::post('/login/auth', [MainController::class, 'login'])->name('login.auth');
Route::post('/login/member', [MainController::class, 'login_member'])->name('login.member');
Route::get('/logout', [MainController::class, 'logout'])->name('logout');
Route::get('/logout_member', [MainController::class, 'logout_member'])->name('logout.member');

// Route internal untuk generate PDF di background, diamankan dengan APP_KEY sebagai secret
Route::post('/internal/generate-pdf/{id}', [\App\Http\Controllers\Leader\LeaderSuggestionController::class, 'generatePdfInternal'])
    ->middleware('internal.secret')
    ->name('internal.generate.pdf');


Route::middleware(LeaderMiddleware::class)->group(function () {
    Route::get('/dashboard', [LeaderController::class, 'index'])->name('dashboard');

    Route::get('/user', [UserController::class, 'index'])->name('leader.users.index');
    Route::post('/user/store', [UserController::class, 'store'])->name('leader.users.store');
    Route::put('/user/update/{id}', [UserController::class, 'update'])->name('leader.users.update');
    Route::delete('/user/delete/{id}', [UserController::class, 'destroy'])->name('leader.users.destroy');

    Route::get('/leader/suggestion', [LeaderSuggestionController::class, 'index'])->name('leader.suggestion');
    Route::get('/leader/suggestion/filter', [LeaderSuggestionController::class, 'filter'])->name('leader.suggestion.filter');
    Route::get('/leader/suggestion/not-submit', [LeaderSuggestionController::class, 'notSubmit'])->name('leader.suggestion.notSubmit');
    Route::get('/leader/suggestion/not-submit/filter', [LeaderSuggestionController::class, 'notSubmitFilter'])->name('leader.suggestion.notSubmit.filter');
    Route::get('/leader/suggestion/not-sign', [LeaderSuggestionController::class, 'notSign'])->name('leader.suggestion.notSign');
    Route::get('/leader/suggestion/not-sign/filter', [LeaderSuggestionController::class, 'notSignFilter'])->name('leader.suggestion.notSign.filter');
    Route::get('/leader/suggestion/rangkuman', [LeaderSuggestionController::class, 'rangkuman'])->name('leader.suggestion.rangkuman');
    Route::get('/leader/suggestion/detail-per-saran', [LeaderSuggestionController::class, 'detailPerSaran'])->name('leader.suggestion.detailPerSaran');
    Route::get('/leader/suggestion/detail-per-saran/data', [LeaderSuggestionController::class, 'detailPerSaranData'])->name('leader.suggestion.detailPerSaran.data');
    Route::get('/leader/suggestion/detail-per-saran/export', [LeaderSuggestionController::class, 'exportDetailPerSaran'])->name('leader.suggestion.detailPerSaran.export');
    Route::get('/leader/suggestion/export-excel-month', [LeaderSuggestionController::class, 'exportExcelMonth'])->name('leader.suggestion.exportExcelMonth');
    Route::delete('/leader/suggestion/delete/{Id_Suggestion}', [LeaderSuggestionController::class, 'destroy'])->name('leader.suggestion.destroy');
    Route::get('/leader/suggestion/{id}', [LeaderSuggestionController::class, 'show'])->name('leader.suggestion.show');
    Route::post('/leader/suggestion/{id}/update-field', [LeaderSuggestionController::class, 'updateField'])->name('leader.suggestion.updateField');
    Route::get('/leader/suggestion/{id}/export', [LeaderSuggestionController::class, 'export'])->name('leader.suggestion.export');
    Route::post('/leader/suggestion/{id}/finalize', [LeaderSuggestionController::class, 'finalizeSuggestion'])->name('leader.suggestion.finalize');
    Route::post('/leader/suggestion/{id}/save-all', [LeaderSuggestionController::class, 'saveAll'])->name('leader.suggestion.saveAll');
    Route::get('/leadersuggestions/export-all', [LeaderSuggestionController::class, 'exportAll'])->name('leader.suggestion.exportAll');
    Route::post('/leader/suggestion/export-all-pdf', [LeaderSuggestionController::class, 'exportAllPdf'])->name('leader.suggestion.exportAllPdf');
    Route::get('/leader/suggestion/export-all-pdf/list', [LeaderSuggestionController::class, 'exportAllPdfList'])->name('leader.suggestion.exportAllPdf.list');
    Route::post('/leader/suggestion/regenerate-all-pdf', [LeaderSuggestionController::class, 'regenerateAllPdf'])->name('leader.suggestion.regenerateAllPdf');

    Route::get('/member', [LeaderMemberController::class, 'index'])->name('member');

    Route::get('/leader/comment', [CommentController::class, 'index'])->name('leader.comment.index');
    Route::post('/leader/comment', [CommentController::class, 'store'])->name('leader.comment.store');
    Route::put('/leader/comment/{id}', [CommentController::class, 'update'])->name('leader.comment.update');
    Route::delete('/leader/comment/{id}', [CommentController::class, 'destroy'])->name('leader.comment.destroy');
});

Route::middleware(MemberMiddleware::class)->group(function () {
    Route::get('/home', [MemberController::class, 'index'])->name('home');

    Route::post('/suggestion', [SuggestionController::class, 'store'])->name('suggestion.store');
    Route::get('/suggestion/create', [SuggestionController::class, 'create'])->name('suggestion.create');
    Route::post('/suggestion/insert', [SuggestionController::class, 'insert'])->name('suggestion.insert');
    Route::get('/suggestion/{id}', [SuggestionController::class, 'show'])->name('suggestion.show');
    Route::post('/suggestion/{id}/update-field', [SuggestionController::class, 'updateField'])->name('suggestion.updateField');
    Route::delete('/suggestion/delete/{Id_Suggestion}', [SuggestionController::class, 'destroy'])->name('suggestion.destroy');
});
