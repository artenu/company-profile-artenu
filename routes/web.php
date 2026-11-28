<?php

use Illuminate\Support\Facades\Route;

// Language Switcher Route
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['id', 'en'])) {
        session()->put('locale', $locale);
        session()->save();
    }

    return redirect()->back(302, [
        'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
    ], route('home'));
})->name('lang.switch');

// Halaman Beranda (Statis)
Route::get('/', function () {
    if (request()->has('lang') && in_array(request('lang'), ['id', 'en'])) {
        session()->put('locale', request('lang'));
        session()->save();
    }

    $locale = session('locale', config('app.locale', 'en'));
    app()->setLocale($locale);

    return response()
        ->view('home', compact('locale'))
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
})->name('home');

// Halaman Karir (General Talent Pool)
Route::get('/careers', function () {
    if (request()->has('lang') && in_array(request('lang'), ['id', 'en'])) {
        session()->put('locale', request('lang'));
        session()->save();
    }

    $locale = session('locale', config('app.locale', 'en'));
    app()->setLocale($locale);

    return response()
        ->view('careers', compact('locale'))
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
})->name('careers');
