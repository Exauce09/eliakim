<?php

use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\CvController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HiringManagerController;
use App\Http\Controllers\JobPostingController;
use App\Http\Controllers\PipelineController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'index'])->name('public.home');
Route::get('/confidentialite', [PublicController::class, 'privacy'])->name('public.privacy');
Route::get('/suivi', [PublicController::class, 'trackForm'])->name('public.track.form');
Route::post('/suivi', [PublicController::class, 'trackLookup'])
    ->middleware('throttle:10,1')
    ->name('public.track.lookup');
Route::get('/suivi/{token}', [PublicController::class, 'trackApplication'])->name('public.track');
Route::get('/offres/{jobPosting}', [PublicController::class, 'showJob'])->name('public.jobs.show');
Route::get('/offres/{jobPosting}/postuler', [PublicController::class, 'applyForm'])->name('public.jobs.apply');
Route::post('/offres/{jobPosting}/postuler', [PublicController::class, 'storeApplication'])
    ->middleware('throttle:5,1')
    ->name('public.jobs.apply.store');
Route::get('/offres/{jobPosting}/merci', [PublicController::class, 'applySuccess'])->name('public.jobs.apply.success');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pipeline', [PipelineController::class, 'index'])->name('pipeline.index');
    Route::get('/mes-recrutements', [HiringManagerController::class, 'index'])->name('manager.index');

    Route::resource('job-postings', JobPostingController::class)->except(['show']);
    Route::resource('candidates', CandidateController::class)->only(['index', 'show', 'update']);
    Route::resource('applications', ApplicationController::class)->only(['index', 'create', 'store', 'show']);

    Route::patch('/applications/{application}/status', [ApplicationController::class, 'updateStatus'])->name('applications.status');
    Route::patch('/applications/{application}/start-date', [ApplicationController::class, 'updateStartDate'])->name('applications.start-date');
    Route::post('/applications/{application}/notes', [ApplicationController::class, 'storeNote'])->name('applications.notes');
    Route::post('/applications/{application}/recalculate-match', [ApplicationController::class, 'recalculateMatch'])->name('applications.recalculate-match');
    Route::post('/applications/{application}/archive', [ApplicationController::class, 'archive'])->name('applications.archive');

    Route::post('/cvs', [CvController::class, 'store'])->name('cvs.store');
    Route::get('/cvs/{cv}/download', [CvController::class, 'download'])->name('cvs.download');

    Route::get('/archives', [ArchiveController::class, 'index'])->name('archives.index');
    Route::post('/archives/{application}/restore', [ArchiveController::class, 'restore'])->name('archives.restore');

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings/purge', [SettingsController::class, 'purgeExpired'])->name('settings.purge');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
