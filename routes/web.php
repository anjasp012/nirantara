<?php

use Illuminate\Support\Facades\Route;

include_once __DIR__ . '/admin.php';

Route::livewire('/', 'pages::public.home')->name('public.home');
Route::livewire('/about', 'pages::public.about')->name('public.about');
Route::livewire('/contact', 'pages::public.contact')->name('public.contact');
Route::livewire('/gallery', 'pages::public.gallery')->name('public.gallery');
Route::livewire('/packages', 'pages::public.packages')->name('public.packages');
Route::livewire('/destinations', 'pages::public.destinations')->name('public.destinations');
Route::livewire('/package/{slug}', 'pages::public.package-detail')->name('public.package-detail');
Route::livewire('/destination/{slug}', 'pages::public.destination-detail')->name('public.destination-detail');
Route::livewire('/testimonials', 'pages::public.testimonials')->name('public.testimonials');
Route::livewire('/blog', 'pages::public.blog')->name('public.blog');
