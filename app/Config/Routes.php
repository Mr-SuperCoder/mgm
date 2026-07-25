<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Authentication
$routes->get('/', 'Auth\Login::index');

$routes->get('login', 'Auth\Login::index');
$routes->post('auth/login/auth', 'Auth\Login::auth');

$routes->get('dashboard', 'Dashboard::index');

$routes->get('logout', 'Auth\Login::logout');

// Inventory
$routes->get('inventory/parts', 'Inventory\Parts::index');


$routes->get('inventory/categories', 'Inventory\Categories::index');
$routes->post('inventory/categories/store', 'Inventory\Categories::store');
$routes->post('inventory/categories/update/(:num)', 'Inventory\Categories::update/$1');
$routes->get('inventory/categories/delete/(:num)', 'Inventory\Categories::delete/$1');
$routes->get('inventory/categories/export', 'Inventory\Categories::export');



$routes->group('inventory', function($routes) {

    // ================= SUPPLIERS =================
    $routes->get('suppliers', 'Inventory\Suppliers::index');
    $routes->get('suppliers/create', 'Inventory\Suppliers::create');
    $routes->post('suppliers/store', 'Inventory\Suppliers::store');
    $routes->get('suppliers/edit/(:num)', 'Inventory\Suppliers::edit/$1');
    $routes->post('suppliers/update/(:num)', 'Inventory\Suppliers::update/$1');
    $routes->get('suppliers/delete/(:num)', 'Inventory\Suppliers::delete/$1');

   // ================= PARTS =================
$routes->get('parts', 'Inventory\Parts::index');
$routes->post('parts/store', 'Inventory\Parts::store');

$routes->get('parts/edit/(:num)', 'Inventory\Parts::edit/$1');      // ✅ ADD THIS
$routes->post('parts/update/(:num)', 'Inventory\Parts::update/$1');  // ✅ ADD THIS

$routes->get('parts/delete/(:num)', 'Inventory\Parts::delete/$1');
$routes->get('parts/export', 'Inventory\Parts::export');
});


$routes->get('inventory/items', 'Inventory\Items::index');
$routes->post('inventory/items/store', 'Inventory\Items::store');
$routes->post('inventory/items/update/(:num)', 'Inventory\Items::update/$1');
$routes->get('inventory/items/delete/(:num)', 'Inventory\Items::delete/$1');

$routes->group('inventory', function($routes){

    $routes->get('purchase-orders', 'Inventory\PurchaseOrders::index');

    $routes->post(
        'purchase-orders/store',
        'Inventory\PurchaseOrders::store'
    );

    $routes->get(
        'purchase-orders/delete/(:num)',
        'Inventory\PurchaseOrders::delete/$1'
    );

});

$routes->get('inventory/purchase-orders/view/(:num)', 'Inventory\PurchaseOrders::view/$1');
$routes->get('inventory/purchase-orders/download/(:num)', 'Inventory\PurchaseOrders::download/$1');
// ✅ ADD THESE (EDIT + UPDATE)
$routes->get('inventory/purchase-orders/edit/(:num)', 'Inventory\PurchaseOrders::edit/$1');

$routes->post('inventory/purchase-orders/update/(:num)', 'Inventory\PurchaseOrders::update/$1');

$routes->group('inventory/reports', function($routes) {
    $routes->get('purchase', 'Inventory\Parts::purchaseReport');
    // ✅ ADD THESE
    $routes->get('purchase/pdf', 'Inventory\Parts::purchaseReportPdf');
    $routes->get('purchase/excel', 'Inventory\Parts::purchaseReportExcel');
});

$routes->group('sales', function($routes) {

    // Customers
    $routes->get('customers', 'Sales\Customers::index');
    $routes->post('customers/store', 'Sales\Customers::store');
    $routes->get('customers/edit/(:num)', 'Sales\Customers::edit/$1');
    $routes->post('customers/update/(:num)', 'Sales\Customers::update/$1');
    $routes->get('customers/delete/(:num)', 'Sales\Customers::delete/$1');


    // Sell / Invoice
    $routes->get('sell', 'Sales\Sell::index');
    $routes->post('sell/store', 'Sales\Sell::store');

    $routes->get('sell/view/(:num)', 'Sales\Sell::view/$1');
    $routes->get('sell/edit/(:num)', 'Sales\Sell::edit/$1');
    $routes->post('sell/update/(:num)', 'Sales\Sell::update/$1');
    $routes->get('sell/delete/(:num)', 'Sales\Sell::delete/$1');

    
    // Sales Report
    $routes->get('report', 'Sales\Sell::report');

    $routes->get('report', 'Sales\Sell::report');
    $routes->get('report/pdf', 'Sales\Sell::reportPdf');
    $routes->get('report/excel', 'Sales\Sell::reportExcel');

   // Sales Report
$routes->get('report', 'Sales\Sell::report');
$routes->get('report/view/(:num)', 'Sales\Sell::reportView/$1');
$routes->get('report/pdf', 'Sales\Sell::reportPdf');
$routes->get('report/excel', 'Sales\Sell::reportExcel');

// ================= QUOTATIONS =================
$routes->get('quotations', 'Sales\Quotations::index');
$routes->post('quotations/store', 'Sales\Quotations::store');

$routes->get('quotations/view/(:num)', 'Sales\Quotations::view/$1');
$routes->get('quotations/edit/(:num)', 'Sales\Quotations::edit/$1');
$routes->post('quotations/update/(:num)', 'Sales\Quotations::update/$1');
$routes->get('quotations/delete/(:num)', 'Sales\Quotations::delete/$1');
$routes->get('quotations/download/(:num)', 'Sales\Quotations::download/$1');

}
);


$routes->get('sales/sell/download/(:num)', 'Sales\Sell::download/$1');


$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('users', 'Admin::users');
    $routes->post('users/create', 'Admin::createUser');
    $routes->post('users/update/(:num)', 'Admin::updateUser/$1');
    $routes->get('users/delete/(:num)', 'Admin::deleteUser/$1');
});








// Payments

// ================= PAYMENTS =================

$routes->group('sales/payments', function($routes){

    // Payment page
    $routes->get(
        '/',
        'Sales\Payments::index'
    );


    // Load customer unpaid invoices (AJAX)
    $routes->get(
        'customer/(:num)',
        'Sales\Payments::customer/$1'
    );


    // Save payment
    $routes->post(
        'store',
        'Sales\Payments::store'
    );

    $routes->get(
    'sales/payments/invoices/(:num)',
    'Sales\Payments::invoices/$1'
);


});

$routes->get(
    'sales/payments/view/(:num)',
    'Sales\Payments::view/$1'
);

$routes->get(
    'sales/payments/download/(:num)',
    'Sales\Payments::download/$1'
);


$routes->get(
    'sales/payments/receipt/(:num)',
    'Sales\Payments::receipt/$1'
);


$routes->get(
    'sales/payments/receipt/download/(:num)',
    'Sales\Payments::receiptDownload/$1'
);
$routes->get('inventory/reports/stock', 'Inventory\Parts::stockReport');

$routes->get('inventory/reports/stock/pdf', 'Inventory\Parts::stockPdf');

$routes->get('inventory/reports/stock/excel', 'Inventory\Parts::stockExcel');