<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ─────────────────────────────────────────────────────────────
//  PUBLIC ROUTES
// ─────────────────────────────────────────────────────────────
$routes->get('/',                    'Home::index');
$routes->get('/packages',            'Packages::index');
$routes->get('/packages/(:segment)', 'Packages::detail/$1');
$routes->get('/about',               'About::index');
$routes->get('/contact',             'Contact::index');

// ─────────────────────────────────────────────────────────────
//  ADMIN AUTH (tanpa filter — harus bisa diakses sebelum login)
// ─────────────────────────────────────────────────────────────
$routes->get('/admin/login',  'Admin\Auth::login');
$routes->post('/admin/login', 'Admin\Auth::loginProcess');
$routes->get('/admin/logout', 'Admin\Auth::logout');

// Redirect /admin ke /admin/dashboard
$routes->get('/admin', 'Admin\Dashboard::index', ['filter' => 'adminauth']);

// ─────────────────────────────────────────────────────────────
//  ADMIN PROTECTED (semua wajib lolos filter adminauth)
// ─────────────────────────────────────────────────────────────
$routes->group('admin', ['filter' => 'adminauth'], static function ($routes) {
    $routes->get('dashboard',                   'Admin\Dashboard::index');

    // Paket — CRUD
    $routes->get('packages',                    'Admin\PackagesAdmin::index');
    $routes->get('packages/create',             'Admin\PackagesAdmin::create');
    $routes->post('packages/store',             'Admin\PackagesAdmin::store');
    $routes->get('packages/edit/(:num)',         'Admin\PackagesAdmin::edit/$1');
    $routes->post('packages/update/(:num)',      'Admin\PackagesAdmin::update/$1');
    $routes->post('packages/delete/(:num)',      'Admin\PackagesAdmin::delete/$1');
    $routes->post('packages/toggle/(:num)',      'Admin\PackagesAdmin::toggleStatus/$1');
    $routes->post('packages/toggle-featured/(:num)', 'Admin\PackagesAdmin::toggleFeatured/$1');
    $routes->get('packages/move-up/(:num)',      'Admin\PackagesAdmin::moveUp/$1');
    $routes->get('packages/move-down/(:num)',    'Admin\PackagesAdmin::moveDown/$1');
    
    // Settings Admin
    $routes->get('settings',                     'Admin\SettingsAdmin::index');
    $routes->post('settings/update',             'Admin\SettingsAdmin::update');

    // Guest Histories
    $routes->get('guest-histories',              'Admin\GuestHistoryAdmin::index');
    $routes->get('guest-histories/create',       'Admin\GuestHistoryAdmin::create');
    $routes->post('guest-histories/store',       'Admin\GuestHistoryAdmin::store');
    $routes->get('guest-histories/edit/(:num)',   'Admin\GuestHistoryAdmin::edit/$1');
    $routes->post('guest-histories/update/(:num)', 'Admin\GuestHistoryAdmin::update/$1');
    $routes->post('guest-histories/delete/(:num)', 'Admin\GuestHistoryAdmin::delete/$1');
});
