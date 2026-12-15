<?php

use Illuminate\Support\Facades\Route;

use Module\Sales\Controllers\CollectionController;
use Module\Sales\Controllers\CollectionRequestController;
use Module\Sales\Controllers\OrderInvoiceController;

Route::prefix('/order')->group(function () {
    Route::post('/store-invoice', [OrderInvoiceController::class, 'api_store']);
    Route::post('/update-invoice', [OrderInvoiceController::class, 'updateInvoice']);
});

Route::prefix('/sales-report')->group(function () {
    Route::post('/sales', [OrderInvoiceController::class, 'sale_invoices']);
    Route::post('/sale-invoices', [OrderInvoiceController::class, 'accepted_invoice']);
    Route::get('/sale/{id}', [OrderInvoiceController::class, 'sale_invoice_orders']);

    Route::post('/product-summary', [OrderInvoiceController::class, 'product_summary']);

    Route::post('/customer-sales', [OrderInvoiceController::class, 'customer_sales']);
    Route::post('/customer-ledger', [OrderInvoiceController::class, 'customer_ledger']);

    Route::post('/customer-sale-details', [OrderInvoiceController::class, 'customerSaleDetailsApi']);
});

Route::post('/collections', [CollectionController::class, 'collections']);

Route::prefix('/collection')->name('collection.')->group(function () {
    Route::post('/dues', [CollectionController::class, 'duesApi']);

    Route::post('/submit', [CollectionRequestController::class, 'submitDuePayment']);
    Route::post('/payment-status', [CollectionRequestController::class, 'paymentStatus']);
    Route::post('/invoice-details', [CollectionRequestController::class, 'invoiceDetails']);

    Route::post('/update-payment-status', [CollectionRequestController::class, 'updatePaymentStatus'])->name('update_payment_status');

    // not implemented
    Route::get('/return', [CollectionController::class, 'return'])->name('return');
    Route::post('/store-return-invoice-', [OrderInvoiceController::class, 'store_return_invoice'])->name('store_return_invoice');
});