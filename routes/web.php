<?php

use App\Http\Controllers\ProfileController;
use App\Models\Admin\DukunganAplikasi\WelcomeSection;
use App\Models\Admin\DukunganAplikasi\WelcomeSetting;
use App\Models\Admin\DukunganAplikasi\WelcomeFooterGroup;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('website.default.index', [
        'welcomeSections' => WelcomeSection::orderedForWelcome(),
        'welcomeSettings' => WelcomeSetting::first(),
        'welcomeFooterGroups' => WelcomeFooterGroup::with(['links' => fn ($query) => $query->where('is_active', true)->orderBy('orders')->orderBy('id')])->where('is_active', true)->orderBy('orders')->orderBy('id')->get(),
    ]);
});

Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
require __DIR__.'/template.php';

