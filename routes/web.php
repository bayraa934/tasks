<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    //Task Controller
    Route::get('/tasks',[TaskController::class,'index'])->name('task.index');
    Route::get('/task/create',[TaskController::class,'create'])->name('task.create');
    Route::post('/task/create',[TaskController::class,'store'])->name('task.store');
    Route::get('/task/{id}/update',[TaskController::class,'update'])->name('task.update');
    Route::put('/task/{id}/edit',[TaskController::class,'edit'])->name('task.edit');

});



require __DIR__.'/auth.php';
