<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'app');

Route::get('/images/{file}', function (string $file) {
    $path = public_path("images/{$file}");
    if (!file_exists($path)) {
        abort(404);
    }
    $mime = match (pathinfo($file, PATHINFO_EXTENSION)) {
        'glb' => 'model/gltf-binary',
        'gltf' => 'model/gltf+json',
        'svg' => 'image/svg+xml',
        'png' => 'image/png',
        'jpg', 'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        default => 'application/octet-stream',
    };
    return response()->file($path, ['Content-Type' => $mime]);
})->where('file', '.*');

Route::view('/{any}', 'app')->where('any', '.*');
