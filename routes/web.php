<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SettingController;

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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [HomeController::class, 'index']);
Route::get('/detail/{slug}/{id}', [HomeController::class, 'detail']);
Route::get('/all_categories', [HomeController::class, 'all_category']);
Route::get('/category/{slug}/{id}', [HomeController::class, 'category']);
Route::post('/save-comment/{slug}/{id}', [HomeController::class, 'save_comment']);


// User's Post Routes
Route::get('/save-post-form', [HomeController::class, 'save_post_form']);
Route::post('/save-post-form', [HomeController::class, 'save_post_data']);
Route::get('/manage-posts', [HomeController::class, 'manage_posts']);


// Admin Routes
Route::get('/admin/login', [AdminController::class, 'login']);
Route::post('/admin/login', [AdminController::class, 'submit_login']);
Route::get('/admin/logout', [AdminController::class, 'logout']);
Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
// Category Route
Route::resource('/admin/category', CategoryController::class);
Route::get('/admin/category/{id}/delete', [CategoryController::class, 'destroy']);
// Post Route
Route::resource('/admin/post', PostController::class);
Route::get('/admin/post/{id}/delete', [PostController::class, 'destroy']);
// Comment Route
Route::get('/admin/comment', [AdminController::class, 'comments']);
Route::get('/admin/comment/{id}/delete', [AdminController::class, 'delete_comment']);
// User Route
Route::get('/admin/user', [AdminController::class, 'users']);
Route::get('/admin/user/{id}/delete', [AdminController::class, 'delete_user']);
// Settings
Route::get('/admin/setting', [SettingController::class, 'index']);
Route::post('/admin/setting', [SettingController::class, 'save_settings']);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
