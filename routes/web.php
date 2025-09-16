<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Beranda;
use App\Livewire\TentangKami;

Route::get('/', Beranda::class);
Route::get('/tentang-kami', TentangKami::class);
