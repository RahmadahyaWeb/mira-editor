<?php

use App\Http\Controllers\FlipbookController;
use App\Models\Flipbook;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

// Route root untuk bikin flipbook baru
Route::get('/', function () {
    $slug = Str::uuid(); // buat slug unik
    $flipbook = Flipbook::create([
        'slug' => $slug,
        'page_width' => 360,
        'page_height' => 540,
        'pages' => [['html' => '', 'bg' => '']],
    ]);

    return redirect()->route('flipbook.editor', $slug);
});

// Editor
Route::get('/{slug}', [\App\Http\Controllers\FlipbookController::class, 'editor'])
    ->name('flipbook.editor');

Route::post('/flipbook/save', [FlipbookController::class, 'save']);
Route::post('/flipbook/upload-image', [FlipbookController::class, 'upload_image']);

Route::get('/preview/{slug}', [FlipbookController::class, 'preview'])
    ->name('flipbook.preview');

Route::post('/flipbook/reset-all/{slug}', [FlipbookController::class, 'resetAll']);
