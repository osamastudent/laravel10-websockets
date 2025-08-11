<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use BeyondCode\LaravelWebSockets\HttpApi\Controllers\FetchUsersController;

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
use App\Mail\TestMail;
use Illuminate\Support\Facades\Mail;

Route::get('/test-queue', function () {
    Mail::to('osama@example.com')->queue(new TestMail([
        'email' => 'osama@example.com',
        'name' => 'Osama',
        'address' => 'Karachi'
    ]));
    return 'Queued!';
});


Route::get("queuesJobsTesting", [ProductController::class,"queuesJobsTesting"])->name("queuesJobsTesting");
Route::get("cronJobsTesting", [ProductController::class,"cronJobsTesting"])->name("cronJobsTesting");
Route::get("products", [ProductController::class,"index"])->name("products");
Route::post("products", [ProductController::class,"store"])->name("products.store");
Route::get("products/delete/{id}", [ProductController::class,"delete"])->name("products.delete");

Route::get("users", [UserController::class,"index"])->name("users");
Route::post("store-message", [UserController::class,"storeMessage"])->name("storeMessage");

// Route::get("/", [ChatController::class,"index"])->name("home");
Route::post("broadCastChat", [ChatController::class,"broadCastChat"])->name("broadCastChat");
Route::get("chat", [ChatController::class,"chat"])->name("chat");
Route::post("chat", [ChatController::class,"chatStore"])->name("chatStore");



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
