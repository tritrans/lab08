<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QueryController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('products', ProductController::class);
Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/profiles', [ProfileController::class, 'index'])->name('profiles.index');

// Advanced Queries Routes
Route::prefix('queries')->name('queries.')->group(function () {
    Route::get('/', [QueryController::class, 'dashboard'])->name('dashboard');
    Route::get('/expensive-products', [QueryController::class, 'expensiveProducts'])->name('expensive-products');
    Route::get('/categories-count', [QueryController::class, 'categoriesWithProductCount'])->name('categories-count');
    Route::get('/students-courses', [QueryController::class, 'studentsWithCourseCount'])->name('students-courses');
});
