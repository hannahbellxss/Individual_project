<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn (): array => ['status' => 'ok']);
