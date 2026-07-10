<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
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

// Auth::loginUsingId(1);
Route::get('/', function () {
  return (auth()->check()) ? redirect(route('dashboard.index')) : redirect(route('login'));
})->name('home');

Route::middleware('guest')->group(function(){
  Route::get('/login', [AuthController::class, 'login'])->name('login');
  Route::post('/login', [AuthController::class, 'cekLogin'])->name('login.store');
});

Route::middleware('auth')->group(function(){
  Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

  Route::get('/dashboard', DashboardController::class)->name('dashboard.index');
  Route::resource('/user', UserController::class)->middleware('role:admin,supervisor');
  Route::resource('/item', \App\Http\Controllers\ItemController::class)->middleware('role:admin,supervisor,warehouse');

  Route::prefix('transaction')->group(function () {
      Route::get('/in', [\App\Http\Controllers\StockTransactionController::class, 'createIn'])
          ->name('transaction.in')->middleware('role:admin');
      Route::post('/in', [\App\Http\Controllers\StockTransactionController::class, 'storeIn'])
          ->name('transaction.storeIn')->middleware('role:admin');
      Route::get('/out', [\App\Http\Controllers\StockTransactionController::class, 'createOut'])
          ->name('transaction.out')->middleware('role:admin,warehouse');
      Route::post('/out', [\App\Http\Controllers\StockTransactionController::class, 'storeOut'])
          ->name('transaction.storeOut')->middleware('role:admin,warehouse');
  });


  Route::prefix('setting')->middleware('role:admin')->group(function () {
      Route::get('/', [\App\Http\Controllers\SettingController::class, 'index'])->name('setting.index');
      Route::post('/upload-logo', [\App\Http\Controllers\SettingController::class, 'uploadLogo'])->name('setting.uploadLogo');
      Route::post('/email', [\App\Http\Controllers\SettingController::class, 'saveEmailSettings'])->name('setting.saveEmail');
      Route::get('/email-logs', [\App\Http\Controllers\SettingController::class, 'emailLogs'])->name('setting.emailLogs');
      Route::post('/trigger-email', [\App\Http\Controllers\SettingController::class, 'triggerEmail'])->name('setting.triggerEmail');
      Route::post('/test-email', [\App\Http\Controllers\SettingController::class, 'testEmail'])->name('setting.testEmail');
  });

  Route::prefix('report')->middleware('role:admin,supervisor,warehouse')->group(function () {
      Route::get('/stock', [\App\Http\Controllers\ReportController::class, 'stock'])->name('report.stock');
      Route::get('/stock/print', [\App\Http\Controllers\ReportController::class, 'printStock'])->name('report.stock.print');

      Route::get('/in', [\App\Http\Controllers\ReportController::class, 'in'])->name('report.in');
      Route::get('/in/print', [\App\Http\Controllers\ReportController::class, 'printIn'])->name('report.in.print');

      Route::get('/out', [\App\Http\Controllers\ReportController::class, 'out'])->name('report.out');
      Route::get('/out/print', [\App\Http\Controllers\ReportController::class, 'printOut'])->name('report.out.print');
  });

  Route::prefix('/profile')->middleware('role:admin,supervisor')->group(function(){
    Route::get('/show', [ProfileController::class, 'index'])->name('profile.show');
    Route::get('/editdata', [ProfileController::class, 'editdata'])->name('profile.editdata');
    Route::post('/editdata', [ProfileController::class, 'storeEditData'])->name('profile.editdata.update');
    Route::get('/editfoto', [ProfileController::class, 'editfoto'])->name('profile.editfoto');
    Route::post('/editfoto', [ProfileController::class, 'storeEditFoto'])->name('profile.editfoto.update');
  });

});
