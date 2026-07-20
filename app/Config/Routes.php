<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('tentang', 'Home::about');
$routes->get('galeri', 'Home::gallery');
$routes->get('perpustakaan', 'Home::library');
$routes->get('perpustakaan/pinjam/(:num)', 'Home::borrowPage/$1');
$routes->post('perpustakaan/borrow-request', 'Home::borrowRequest');
$routes->get('perpustakaan/peminjaman', 'Home::loans');
$routes->post('perpustakaan/peminjaman/kembalikan/(:num)', 'Home::returnBook/$1');
$routes->post('perpustakaan/peminjaman/upload-proof/(:num)', 'Home::uploadProof/$1');
$routes->post('perpustakaan/peminjaman/batalkan/(:num)', 'Home::cancelBorrow/$1');
$routes->post('perpustakaan/peminjaman/laporkan-hilang/(:num)', 'Home::reportLost/$1');
$routes->post('subscribe', 'Home::subscribe');


// Authentication Routes (POST only, GET is handled via modals)
$routes->post('login/user', 'Auth::processLoginUser');
$routes->post('login/admin', 'Auth::processLoginAdmin');
$routes->post('register', 'Auth::processRegister');
$routes->post('forgot-password', 'Auth::forgotPassword');
$routes->get('logout', 'Auth::logout');


// Admin Dashboard Routes Group
$routes->group('admin', function($routes) {
    $routes->get('/', 'Admin::index');
    $routes->get('dashboard', 'Admin::dashboard');
    $routes->get('tentang', 'Admin::about');
    $routes->get('galeri', 'Admin::gallery');
    $routes->get('perpustakaan', 'Admin::library');
    $routes->get('peminjaman', 'Admin::peminjaman');
    $routes->get('peminjaman/detail/(:num)', 'Admin::borrowDetail/$1');
    
    // Admin Perpustakaan Actions
    $routes->post('perpustakaan/add-book', 'Admin::addBook');
    $routes->post('perpustakaan/add-borrow', 'Admin::addBorrow');
    $routes->get('perpustakaan/update-status/(:num)/(:any)', 'Admin::updateBorrowStatus/$1/$2');
    $routes->get('perpustakaan/edit/(:num)', 'Admin::editBook/$1');
    $routes->post('perpustakaan/update/(:num)', 'Admin::updateBook/$1');
    $routes->get('perpustakaan/delete/(:num)', 'Admin::deleteBook/$1');
    $routes->get('perpustakaan/clear-blacklist/(:num)', 'Admin::clearBlacklist/$1');
    $routes->get('perpustakaan/verify-payment/(:num)', 'Admin::verifyPayment/$1');
    
    // Admin CMS Update Actions
    $routes->post('update-content', 'Admin::updateContent');
    $routes->post('update-image', 'Admin::updateImage');
    $routes->post('reset-password', 'Admin::resetPassword');
});

