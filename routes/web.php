<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Catch-all route for SPA - serve index.html for all non-file routes
Route::fallback(function () {
    $indexPath = public_path('index.html');
    
    // If index.html exists in public folder (React build), serve it
    if (file_exists($indexPath)) {
        return file_get_contents($indexPath);
    }
    
    // Otherwise return 404
    return abort(404);
});
