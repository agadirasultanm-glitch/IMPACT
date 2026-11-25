<?php

use App\Models\UploadedFile;
use Illuminate\Support\Facades\Route;

// Public view routes
Route::view('/', 'landing')->name('landing');
Route::view('/portal', 'portal.index')->name('portal');
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.login')->name('register');
Route::view('/admin', 'admin.index')->name('admin.dashboard');

// Serve uploaded files from database so uploads persist on serverless (Vercel).
// Keep local disk 'serve' disabled in config/filesystems.php so this route handles /storage/{path}.
Route::get('/storage/{path}', function (string $path) {
    $file = UploadedFile::where('path', $path)->first();
    if ($file) {
        return response(base64_decode($file->content), 200, [
            'Content-Type' => $file->mime_type,
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }

    $localPath = storage_path('app/public/' . $path);
    if (is_file($localPath)) {
        return response()->file($localPath);
    }

    abort(404);
})->where('path', '.*');
