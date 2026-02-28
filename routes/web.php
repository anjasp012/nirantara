<?php

use Illuminate\Support\Facades\Route;

include_once __DIR__ . '/admin.php';

Route::livewire('/', 'pages::public.home')->name('public.home');
Route::livewire('/about', 'pages::public.about')->name('public.about');
Route::livewire('/contact', 'pages::public.contact')->name('public.contact');
Route::livewire('/gallery', 'pages::public.gallery')->name('public.gallery');
