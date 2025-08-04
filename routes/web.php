<?php

use Illuminate\Support\Facades\Route;

Route::get('/home', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about', ['position' => 'Bassist']);
});


// Tugas Pa Dika

//1. 2 Artikel judul, isi
Route::get('/blog', function () {
    return view('blog');
});

//2. Halaman kontak
Route::get('/contact', function () {
    return view('contact');
});