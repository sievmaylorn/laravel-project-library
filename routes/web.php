<?php
// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\AuthController;
// use App\Http\Controllers\BookBorrowController;
// use App\Http\Controllers\BooksController;
// use App\Http\Controllers\DashboardController;

// ✅ Homepage (protected if you want)
// Route::get('/', function () {
//     return view('homepage');
// })->name('home');

// Route::get('/', function () {
//     return view('homepage');
// })->middleware('auth')->name('home');

// Route::middleware('auth:sanctum')->get('/dashboard', [DashboardController::class, 'index']);


// ✅ Register page
// Route::get('/registration', [AuthController::class, 'register'])->name('registration');
// Route::post('/registration', [AuthController::class, 'registrationPost'])->name('registration.post');

// ✅ Login page
// Route::get('/login', [AuthController::class, 'login'])->name('login');
// Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');

// ✅ Logout
// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



// Dashboard 
// Route::get('/dashboarduser', [DashboardController::class, 'index'])->name('dashboard.index');

// Route::post('/store', [DashboardController::class, 'store'])->name('dashboard.store');

// Route::put('/{id}', [DashboardController::class, 'update'])->name('update');

// Route::delete('/{id}', [DashboardController::class, 'destroy'])->name('delete');

// BookBorrow
// Route::get('/bookborrow', [BookBorrowController::class, 'index'])->name('bookborrow.index');

// Route::post('/bookborrow/store', [BookBorrowController::class, 'store'])->name('bookborrow.store');

// Route::put('/bookborrow/{id}', [BookBorrowController::class, 'update'])->name('bookborrow.update');

// Route::delete('/bookborrow/{id}', [BookBorrowController::class, 'destroy'])->name('bookborrow.destroy');

// Books
// Route::get('/bookspage', [BooksController::class, 'index'])->name('books.index');

// Route::post('/bookspage/store', [BooksController::class, 'store'])->name('books.store');

// Route::put('/bookspage/{id}', [BooksController::class, 'update'])->name('update');

// Route::delete('/bookspage/{id}', [BooksController::class, 'destroy'])->name('books.destroy');

// About Page
// routes/web.php
// Route::get('/aboutpage', function () {
//     return view('Books.Aboutpage'); // resources/views/Aboutpage.blade.php
// })->name('about');

