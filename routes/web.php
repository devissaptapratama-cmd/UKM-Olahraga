<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('beranda.index');
// });

Route::redirect('/', '/home/beranda');

foreach (config('menu') as $menu => $data) {
    foreach ($data['sub'] as $page => $label) {
        Route::view("/$menu/$page", "$menu.$page")->name("$menu.$page");
    }
}
