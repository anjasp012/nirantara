<?php

use Illuminate\Support\Facades\Route;

include_once __DIR__ . '/admin.php';

Route::livewire('/', 'pages::public.home')->name('public.home');
