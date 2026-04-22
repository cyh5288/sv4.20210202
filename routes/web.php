<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Tdd3Controller;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';


Route::get('/tdd3/delete/{id}',[Tdd3Controller::class, 'destroy']);
Route::get('/tdd3/cost', [Tdd3Controller::class, 'cost'])->name('tdd3.cost');
Route::resource('/tdd3', Tdd3Controller::class);
