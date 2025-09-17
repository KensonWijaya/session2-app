<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('test-submit', function () {
    return view('test-submit');
});

Route::post('/submit', function () {
    return "form has been submitted";
});

Route::put('update', function () {
    return "send request updated";
});

Route::delete('remove', function () {
    return "send request delete";
});

Route::prefix('admin')->group(function () {
    Route::get('/mahasiswa', function () {
        return view('admin.mahasiswa');
    });

    Route::get('/karyawan', function () {
        return view('admin.karyawan');
    });

    Route::get('/dosen', function () {
        return view('admin.dosen');
    });
});

Route::match(['get', 'post'], '/feedback', function (\Illuminate\Http\Request $request) {
    if ($request->isMethod('post')) {
        return 'Form submitted';
    } else if ($request->isMethod('delete')){
        return 'Form deleted';
    }
    return view('feedback');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::post('/submit-contact', function (\Illuminate\Http\Request $request) {
    $name = $request->input('name');
    return "Received name: $name";
});

Route::get('/profile/{username}', function ($username) {
    return view('profile', ['username' => $username]);
});

Route::get('/about', function () {
    return view('about', ['name' => 'Anderies']);
});

// 2.4 Route Fall Back => Fallback route for undefined pages
Route::fallback(function () {
    return response()->view('fallback', [], 404);
});