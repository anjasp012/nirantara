<?php


Route::livewire('/admin/dashboard', 'pages::admin.dashboard')->name('admin.dashboard');

// Packages CRUD
Route::group(['prefix' => 'admin/packages'], function () {
    Route::livewire('/', 'pages::admin.packages.index')->name('admin.packages.index');
    Route::livewire('/tambah', 'pages::admin.packages.tambah')->name('admin.packages.tambah');
    Route::livewire('/{package}/ubah', 'pages::admin.packages.ubah')->name('admin.packages.ubah');
});

// Other Admin Pages (Shells)
Route::livewire('/admin/bookings', 'pages::admin.bookings')->name('admin.bookings');
Route::livewire('/admin/destinations', 'pages::admin.destinations')->name('admin.destinations');
Route::livewire('/admin/itineraries', 'pages::admin.itineraries')->name('admin.itineraries');
Route::livewire('/admin/addons', 'pages::admin.addons')->name('admin.addons');
Route::livewire('/admin/pages', 'pages::admin.pages')->name('admin.pages');
Route::livewire('/admin/gallery', 'pages::admin.gallery')->name('admin.gallery');
Route::livewire('/admin/testimonials', 'pages::admin.testimonials')->name('admin.testimonials');
Route::livewire('/admin/blog', 'pages::admin.blog')->name('admin.blog');
Route::livewire('/admin/faq', 'pages::admin.faq')->name('admin.faq');
