<?php


Route::livewire('/admin/dashboard', 'pages::admin.dashboard')->name('admin.dashboard');

// Packages CRUD
Route::group(['prefix' => 'admin/packages'], function () {
    Route::livewire('/', 'pages::admin.packages.index')->name('admin.packages.index');
    Route::livewire('/tambah', 'pages::admin.packages.tambah')->name('admin.packages.tambah');
    Route::livewire('/{package}/ubah', 'pages::admin.packages.ubah')->name('admin.packages.ubah');
});

// Destinations CRUD
Route::group(['prefix' => 'admin/destinations'], function () {
    Route::livewire('/', 'pages::admin.destinations.index')->name('admin.destinations.index');
    Route::livewire('/tambah', 'pages::admin.destinations.tambah')->name('admin.destinations.tambah');
    Route::livewire('/{destination}/ubah', 'pages::admin.destinations.ubah')->name('admin.destinations.ubah');
});

// Other Admin Pages
Route::livewire('/admin/gallery', 'pages::admin.gallery')->name('admin.gallery');
Route::livewire('/admin/testimonials', 'pages::admin.testimonials')->name('admin.testimonials');
Route::livewire('/admin/blog', 'pages::admin.blog')->name('admin.blog');
Route::livewire('/admin/faq', 'pages::admin.faq')->name('admin.faq');
