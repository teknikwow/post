<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->post('permintaan', 'Home::submitInquiry');
$routes->post('invoice/search', 'Home::searchInvoice');
$routes->get('invoice/(:segment)/messages', 'Home::invoiceMessages/$1');
$routes->get('invoice/(:segment)/download', 'Home::downloadInvoice/$1');
$routes->post('invoice/(:segment)/sign', 'Home::signInvoice/$1');
$routes->post('invoice/(:segment)/chat', 'Home::sendInvoiceMessage/$1');
$routes->get('invoice/(:segment)', 'Home::invoice/$1');
$routes->get('layanan/(:segment)', 'Home::category/$1');
$routes->get('proyek/(:num)', 'Home::project/$1');

$routes->get('admin/login', 'AdminAuth::login');
$routes->post('admin/login', 'AdminAuth::attempt');
$routes->post('admin/logout', 'AdminAuth::logout');

$routes->group('admin', ['filter' => 'adminAuth'], static function (RouteCollection $routes): void {
    $routes->get('/', 'Admin::index');
    $routes->get('company', 'Admin::company');
    $routes->post('company', 'Admin::saveCompany');
    $routes->get('catalog', 'Admin::catalog');
    $routes->post('catalog/category/save', 'Admin::saveCategory');
    $routes->post('catalog/category/(:num)/delete', 'Admin::deleteCategory/$1');
    $routes->post('catalog/project/save', 'Admin::saveProject');
    $routes->post('catalog/project/(:num)/delete', 'Admin::deleteProject/$1');
    $routes->get('products', 'Admin::products');
    $routes->post('products/save', 'Admin::saveProduct');
    $routes->post('products/(:num)/delete', 'Admin::deleteProduct/$1');
    $routes->get('permintaan/(:num)', 'Admin::inquiry/$1');
    $routes->get('permintaan/(:num)/messages', 'Admin::inquiryMessages/$1');
    $routes->post('permintaan/(:num)/delete', 'Admin::deleteInquiry/$1');
    $routes->get('permintaan/(:num)/download', 'Admin::downloadInvoicePdf/$1');
    $routes->post('permintaan/(:num)/quote', 'Admin::saveQuote/$1');
    $routes->post('permintaan/(:num)/chat', 'Admin::sendInquiryMessage/$1');
    $routes->get('users', 'Admin::users');
    $routes->post('users/save', 'Admin::saveUser');
    $routes->post('users/(:num)/delete', 'Admin::deleteUser/$1');
    $routes->get('password', 'Admin::password');
    $routes->post('password', 'Admin::updatePassword');
    $routes->post('permintaan/(:num)/status', 'Admin::updateStatus/$1');
});
