<?php

use App\Http\Controllers\UcubixController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UcubixController::class, 'index']);
