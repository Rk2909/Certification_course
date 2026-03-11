<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CoursesController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\TopicsController;
use App\Http\Controllers\User\DashboardController;
use Illuminate\Support\Facades\Route;

Route::controller(DashboardController::class)->name('user.')->group(function(){
    Route::get('/','index')->name('dashboard');
    Route::get('/course/{course_slug}','show')->name('show');
    Route::get('/htmlPage','htmlPage')->name('htmlPage');
    Route::get('/cssPage','cssPage')->name('cssPage');
    Route::get('/javascriptPage','javascriptPage')->name('javascriptPage');
});
// ---------------- admin controller -------------------------
Route::controller(AdminController::class)->prefix('admin')->name('admin.')->group(function(){
    Route::get('/index','index')->name('index');
});
// ----------------- courses controller -------------------------
Route::controller(CoursesController::class)->prefix('courses')->name('courses.')->group(function(){
    Route::get('/index','index')->name('index');
    Route::get('/create','create')->name('create');
    Route::post('/store','store')->name('store');
    Route::get('/edit/{id}','edit')->name('edit');
    Route::post('/update/{id}','update')->name('update');
    Route::post('/delete/{id}','destroy')->name('destroy');
    // Route::get('/{slug}','show')->name('show');
    });
// ----------------- topics controller -------------------------
Route::controller(TopicsController::class)->prefix('topics')->name('topics.')->group(function(){
    Route::get('/index','index')->name('index');
    Route::get('/create','create')->name('create');
    Route::post('/store','store')->name('store');
    Route::get('/edit/{id}','edit')->name('edit');
    Route::post('/update/{id}','update')->name('update');
    Route::post('/delete/{id}','destroy')->name('destroy');
});
// -------------------- Quiz controller -----------------------
Route::controller(QuizController::class)->prefix('quiz')->name('quiz.')->group(function(){
    Route::get('/create/{id}','create')->name('create');
    Route::get('/index','index')->name('index');
    Route::post('/store','store')->name('store');
    Route::get('/edit/{id}','edit')->name('edit');
    Route::get('/by-topic/{topic_id}','getByTopic');
});