<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\RoleController;
use App\Http\Controllers\Auth\VerifyOtpController;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\Category\CreateCategoryController;
use App\Http\Controllers\Category\DeleteCategoryController;
use App\Http\Controllers\Category\UpdateCategoryController;
use App\Http\Controllers\Product\CreateProductController;
use App\Http\Controllers\Product\DeleteProductController;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\Product\UpdateProductController;
use App\Http\Controllers\Supplier\CreateSupplierController;
use App\Http\Controllers\Supplier\DeleteSupplierController;
use App\Http\Controllers\Supplier\SupplierController;
use App\Http\Controllers\Supplier\UpdateSupplierController;
use App\Http\Controllers\Transaction\CreateTransactionController;
use App\Http\Controllers\Transaction\DeleteTransactionController;
use App\Http\Controllers\Transaction\TransactionController;
use App\Http\Controllers\User\DeleteUserController;
use App\Http\Controllers\User\UpdateUserController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {})->name('login');

Route::post('/login', LoginController::class);
Route::post('/register', RegisterController::class);
Route::post('/logout', LogoutController::class);
Route::post('/verify-otp/{url}', VerifyOtpController::class);

Route::group(['middleware' => 'auth:api'], function () {

    Route::group(['middleware' => 'role:admin'], function () {
        Route::group(['prefix' => '/user', 'middleware' => 'permission:module.user'], function () {
            Route::get('/', [UserController::class, 'index']);
            Route::get('{id}', [UserController::class, 'show']);

            Route::put('{id}', UpdateUserController::class);
            Route::delete('{id}', DeleteUserController::class);
        });

        Route::get("/role", [RoleController::class, 'role']);
        Route::put("/role/{id}/update", [RoleController::class, 'update']);
    });

    Route::get('/dashboard', DashboardController::class)->middleware('permission:module.dashboard');

    Route::group(['prefix' => '/transaction', 'middleware' => 'permission:module.transaction'], function () {
        Route::get('/', [TransactionController::class, 'index']);
        Route::get('{id}', [TransactionController::class, 'show']);

        Route::post('/', CreateTransactionController::class);
        Route::delete('{id}', DeleteTransactionController::class);
    });

    Route::group(['prefix' => '/product', 'middleware' => 'permission:module.product'], function () {
        Route::get('/', [ProductController::class, 'index']);
        Route::get('{id}', [ProductController::class, 'show']);

        Route::post('/', CreateProductController::class);
        Route::put('{id}', UpdateProductController::class);
        Route::delete('{id}', DeleteProductController::class);
    });

    Route::group(['prefix' => '/supplier', 'middleware' => 'permission:module.supplier'], function () {
        Route::get('/', [SupplierController::class, 'index']);
        Route::get('{id}', [SupplierController::class, 'show']);

        Route::post('/', CreateSupplierController::class);
        Route::put('{id}', UpdateSupplierController::class);
        Route::delete('{id}', DeleteSupplierController::class);
    });

    Route::group(['prefix' => '/category', 'middleware' => 'permission:module.category'], function () {
        Route::get('/', [CategoryController::class, 'index']);
        Route::get('{id}', [CategoryController::class, 'show']);

        Route::post('/', CreateCategoryController::class);
        Route::put('{id}', UpdateCategoryController::class);
        Route::delete('{id}', DeleteCategoryController::class);
    });

});
