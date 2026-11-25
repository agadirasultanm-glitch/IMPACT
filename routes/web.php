<?php

use App\Models\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;

// Public view routes
Route::view('/', 'landing')->name('landing');
Route::view('/portal', 'portal.index')->name('portal');
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.login')->name('register');
Route::view('/admin', 'admin.index')->name('admin.dashboard');

// Serve files stored in the database (fallback to local disk)
Route::get('/storage/{path}', function (string $path) {
    Log::info('Storage route hit, path: ' . $path);
    $file = UploadedFile::where('path', $path)->first();
    if ($file) {
        Log::info('File found in DB');
        return response(base64_decode($file->content), 200, [
            'Content-Type' => $file->mime_type,
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }
    Log::info('File not found in DB, trying local disk');
    $localPath = storage_path('app/public/' . $path);
    if (is_file($localPath)) {
        return response()->file($localPath);
    }
    abort(404);
})->where('path', '.*');

// Debug route to list all uploaded file records (development only)
Route::get('/debug/uploaded-files', function () {
    return App\Models\UploadedFile::all();
});
