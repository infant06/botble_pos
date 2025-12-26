<?php

use Botble\Base\Facades\AdminHelper;
use Adrient\Pos\Http\Controllers\PosController;
use Illuminate\Support\Facades\Route;

AdminHelper::registerRoutes(function (): void {
    Route::group(['prefix' => 'pos', 'as' => 'pos.'], function (): void {
        Route::get('/', [PosController::class, 'index'])
            ->name('index')
            ->permission('pos.index');

        Route::get('products', [PosController::class, 'getProducts'])
            ->name('products')
            ->permission('pos.index');

        Route::get('products/{id}', [PosController::class, 'getProduct'])
            ->name('products.show')
            ->permission('pos.index');

        Route::get('customers', [PosController::class, 'getCustomers'])
            ->name('customers')
            ->permission('pos.index');

        Route::post('customers', [PosController::class, 'createCustomer'])
            ->name('customers.create')
            ->permission('pos.create');

        Route::post('checkout', [PosController::class, 'checkout'])
            ->name('checkout')
            ->permission('pos.create');

        Route::post('apply-coupon', [PosController::class, 'applyCoupon'])
            ->name('apply-coupon')
            ->permission('pos.create');

        Route::get('barcode/{code}', [PosController::class, 'scanBarcode'])
            ->name('barcode')
            ->permission('pos.index');
    });
});
