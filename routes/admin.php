<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProjectAdminController;
use App\Http\Controllers\Admin\PostAdminController;
use App\Http\Controllers\Admin\InquiryAdminController;
use App\Http\Controllers\Admin\NewsletterController;
use App\Http\Controllers\Admin\CommentAdminController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\SupportController;


Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Projects & Posts
    Route::resource('projects', ProjectAdminController::class);
    Route::resource('posts', PostAdminController::class);

    // Inquiries
    Route::get('inquiries', [InquiryAdminController::class, 'index'])->name('inquiries.index');
    Route::get('inquiries/{inquiry}', [InquiryAdminController::class, 'show'])->name('inquiries.show');
    Route::get('inquiries/{inquiry}/reply', [InquiryAdminController::class, 'replyForm'])->name('inquiries.reply');
    Route::post('inquiries/{inquiry}/reply', [InquiryAdminController::class, 'sendReply'])->name('inquiries.sendReply');
    Route::delete('inquiries/{inquiry}', [InquiryAdminController::class, 'destroy'])->name('inquiries.destroy');

    // Newsletter
    Route::resource('newsletters', NewsletterController::class);

    // Comments
    Route::resource('comments', CommentAdminController::class)->except(['show', 'edit', 'create']);
    Route::patch('comments/{comment}/approve', [CommentAdminController::class, 'approve'])->name('comments.approve');

    // Contact (Admin only)
    Route::get('contacts', [ContactController::class, 'indexAdmin'])->name('contacts.index');
    Route::get('contacts/{contact}', [ContactController::class, 'show'])->name('contacts.show');
    Route::delete('contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');

    // User Management
    Route::get('users', [UserManagementController::class, 'index'])->name('users.index');
    Route::get('users/{user}/edit', [UserManagementController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [UserManagementController::class, 'update'])->name('users.update');
    Route::delete('users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
    Route::get('users/create', [UserManagementController::class, 'create'])->name('users.create');
    Route::post('users', [UserManagementController::class, 'store'])->name('users.store');

    // settings
    Route::resource('settings', SettingController::class)->except(['show']);

    // Admin Profile (inside settings)
    Route::get('/settings/profile', [AdminProfileController::class, 'edit'])->name('settings.profile');
    Route::put('/settings/profile', [AdminProfileController::class, 'update'])->name('settings.profile.update');

    // Help & Support page
    Route::get('/settings/help', [SupportController::class, 'index'])->name('settings.help');

});
