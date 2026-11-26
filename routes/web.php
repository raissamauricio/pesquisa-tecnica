<?php

use App\Livewire\Cadastro\Cadastrocreate;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/cadastro',Cadastrocreate::class);
