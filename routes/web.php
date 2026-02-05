<?php

use Illuminate\Support\Facades\Route;

Route::get('/hello-world', fn() => view(view:'hello_world'));

Route::get('/hello', fn() => view('hello', [
    'name' => '山田',
    'course' => 'Laravel'
]));

Route::get('/', fn() => view(view: 'index'));
Route::get('/curriculum', fn() => view(view: 'curriculum'));
Route::get('/business', fn() => view(view: 'business'));
Route::get('/company_info', fn() => view(view: 'company_info'));
Route::get('/contact_insert', fn() => view(view: 'contact_insert'));
Route::get('/contact', fn() => view(view: 'contact'));
Route::get('/information', fn() => view(view: 'information'));
Route::get('/recruit_info', fn() => view(view: 'recruit_info'));
Route::get('/recuruit_farst_info', fn() => view(view: 'recuruit_farst_info'));
Route::get('/recuruit_career_info', fn() => view(view: 'recuruit_career_info'));
Route::get('/entry_complete', fn() => view(view: 'entry_complete'));
Route::get('/instagram', fn() => view(view: 'instagram'));
Route::get('/fake_instagram', fn() => view(view: 'fake_instagram'));

