<?php

use Illuminate\Support\Facades\Route;

// CataLIMS public catalog (index-test3). This project has no login.
Route::view('/', 'index-test3')->name('catalog');
Route::redirect('/index-test3', '/');