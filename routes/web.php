<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\TableController;
use App\Livewire\CreateOrder;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\KitchenController;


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
    return redirect()->route('login');
});
Auth::routes();
Route::middleware(['auth'])->group(function () {
    // admin only 
    Route::middleware(['role:admin'])->group(function() {
        Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
        Route::resource('categories', CategoryController::class);
        Route::resource('menu-items', MenuItemController::class);
        Route::resource('tables', TableController::class);
        Route::get('/sales/history', [OrderController::class, 'salesHistory'])
        ->name('orders.history');
    });
    // Admin and Cashier
    Route::middleware(['role:admin,cashier'])->group(function() {
        Route::resource('orders', OrderController::class);
       
    });
    //Kitchen
    Route::middleware(['role:admin,kitchen'])->group(function() {
        Route::get('/kitchen', [KitchenController::class, 'index']);
    });
    Route::patch('/kitchen/{order}/status', [KitchenController::class, 'updateStatus'])
    ->name('kitchen.update');

    Route::patch('/orders/{order}/complete',[OrderController::class,'complete'])
    ->name('orders.complete');
    
    

});    