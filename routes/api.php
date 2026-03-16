<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Mpesaresponse;
use App\Models\user;
use App\Http\Middleware\Kernel;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::post('validation', [Mpesaresponse::class, 'validation']);
Route::post('confirmation', [Mpesaresponse::class, 'confirmation']);

