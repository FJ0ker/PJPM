<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BasicController;

// Homepage
Route::get('/', [BasicController::class, 'homepage']);

// Organization Information

    // Vision, Mission, Objective
    Route::get('/visi-misi-objektif', function () { return view('info.mission'); });

    // Organization Chart
    Route::get('/carta-organisasi', function () { return view('info.organization-chart'); });

    // Organization's Constitution
    Route::get('/perlembagaan-persatuan', function () { return view('info.constitution'); });

    // History
    Route::get('/sejarah', function () { return view('info.history'); });

// News

    // President Page
    Route::get('/laman-presiden', [BasicController::class, 'lamanPresiden']);

    // Latest News
    Route::get('/berita-terkini', [BasicController::class, 'berita']);
    Route::get('/berita/{id}', [BasicController::class, 'detailBerita']);

    // Programs / Activities
    Route::get('/program-aktiviti', function () { return view('news.program-activity'); });

    // Bulletin
    Route::get('/buletin', [BasicController::class, 'bulletin']);

// Gallery
Route::get('/galeri', [BasicController::class, 'galleries']);
Route::get('/galeri/{id}', [\App\Http\Controllers\BasicController::class, 'galleryDetail'])->name('gallery.detail');

// Contact Us
Route::get('/hubungi-kami', function () { return view('contact-us'); });
