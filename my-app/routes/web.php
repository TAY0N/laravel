<?php

use App\Http\Controllers\PageController;
use Illuminate\Image\Transformations\Rotate;
use Illuminate\Support\Facades\Route;

// 1. Главная страница (именованный маршрут)
Route::get('/', [PageController::class, 'welcome'])->name("home");

// 2. Статическая страница «О нас»
Route::get('/about', [PageController::class, 'about']);

// 3. Маршрут с обязательным параметром
Route::get('/user/{id}', [PageController::class, 'show'])->whereNumber('id');

// 4. Маршрут с необязательным параметром и именем
Route::get('/post/{id?}', [PageController::class, "post"])->name('post');

// 5. Маршрут с двумя параметрами
Route::get('/posts/{post}/comments/{comment}', [PageController::class, 'posts']);

// 6. Именованный маршрут с параметром
Route::get('/posts/{id}', [PageController::class, 'postsId'])->whereNumber('id')->name('posts.show');

Route::get('/hello', [PageController::class, 'hello']);