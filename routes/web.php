<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('beranda.index');
// });

// Route::redirect('/', '/home/beranda');

Route::redirect('/', '/home/sambutan');

foreach (config('menu') as $menu => $data) {
    foreach ($data['sub'] as $page => $label) {
        Route::view("/$menu/$page", "$menu.$page")->name("$menu.$page");
    }
}

// Route::view('/home/beranda', 'beranda.index')->name('home.beranda');
