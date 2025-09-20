<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\HireController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\CookieConsentController;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Blog & Posts
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/posts/{id}', [BlogController::class, 'show'])->name('posts.show');

// Tags & Categories
Route::get('/tags/{tag}', [TagController::class, 'show'])->name('tags.show');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

// About & Hire
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/hire', [HireController::class, 'index'])->name('hire.index');
Route::post('/hire', [HireController::class, 'store'])->name('hire.store');

// Projects
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');

// Newsletter
Route::post('/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// Search
Route::get('/search', [SearchController::class, 'index'])->name('search');

// Comments
Route::middleware('auth')->group(function(){
    Route::post('/posts/{post}/comments', [App\Http\Controllers\CommentController::class, 'store'])->name('comments.store');
    Route::post('/comments/{comment}/reply', [App\Http\Controllers\CommentController::class, 'reply'])->name('comments.reply');
});


// Contact
Route::get('/contact', fn () => view('contact.index'))->name('contact.index');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Docs (static pages)
Route::view('/privacy', 'docs.privacy')->name('privacy');
Route::view('/cookie', 'docs.cookie')->name('cookie');
Route::view('/termsAndConditions', 'docs.termsAndConditions')->name('termsAndConditions');
Route::view('/contentsAndCommunityGuidelines', 'docs.contentsAndCommunityGuidelines')->name('contentsAndCommunityGuidelines');
Route::view('/copyrightAndDmcaPolicy', 'docs.copyrightAndDmcaPolicy')->name('copyrightAndDmcaPolicy');
Route::view('/disclaimer', 'docs.disclaimer')->name('disclaimer');

// Cookie Consent
Route::post('/cookie-consent', [CookieConsentController::class, 'store'])->name('cookie.consent');
