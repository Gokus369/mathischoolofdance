<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ---------- Public site ----------
$routes->get('/', 'Home::index');
$routes->get('programs', 'Programs::index');
$routes->get('programs/(:segment)', 'Programs::show/$1');
$routes->get('gallery', 'Gallery::index');
$routes->post('enquiry', 'Enquiry::submit');
$routes->post('review', 'Review::submit');
$routes->get('register', 'Register::index');
$routes->post('register', 'Register::submit');
$routes->get('sitemap.xml', 'Seo::sitemap');
$routes->get('robots.txt', 'Seo::robots');

// ---------- Admin (everything except login is guarded by the adminauth filter) ----------
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::attempt');
    $routes->post('logout', 'Auth::logout');

    $routes->get('/', 'Dashboard::index');

    $routes->get('programs', 'Programs::index');
    $routes->get('programs/new', 'Programs::create');
    $routes->post('programs', 'Programs::store');
    $routes->get('programs/(:num)/edit', 'Programs::edit/$1');
    $routes->post('programs/(:num)', 'Programs::update/$1');
    $routes->post('programs/(:num)/delete', 'Programs::delete/$1');

    $routes->get('gallery', 'Gallery::index');
    $routes->post('gallery', 'Gallery::upload');
    $routes->get('gallery/(:num)/edit', 'Gallery::edit/$1');
    $routes->post('gallery/(:num)', 'Gallery::update/$1');
    $routes->post('gallery/(:num)/delete', 'Gallery::delete/$1');
    $routes->post('gallery/sort', 'Gallery::sort');

    $routes->get('registrations', 'Registrations::index');
    $routes->get('registrations/export', 'Registrations::export');
    $routes->get('registrations/(:num)', 'Registrations::show/$1');
    $routes->post('registrations/(:num)', 'Registrations::update/$1');
    $routes->post('registrations/(:num)/delete', 'Registrations::delete/$1');

    $routes->get('enquiries', 'Enquiries::index');
    $routes->get('enquiries/(:num)', 'Enquiries::show/$1');
    $routes->post('enquiries/(:num)/toggle', 'Enquiries::toggle/$1');
    $routes->post('enquiries/(:num)/delete', 'Enquiries::delete/$1');

    $routes->get('reviews', 'Reviews::index');
    $routes->get('reviews/new', 'Reviews::create');
    $routes->post('reviews', 'Reviews::store');
    $routes->get('reviews/(:num)/edit', 'Reviews::edit/$1');
    $routes->post('reviews/(:num)', 'Reviews::update/$1');
    $routes->post('reviews/(:num)/toggle', 'Reviews::toggle/$1');
    $routes->post('reviews/(:num)/delete', 'Reviews::delete/$1');

    $routes->get('preview', 'Editor::legacy');
    $routes->get('editor', 'Editor::index');
    $routes->post('editor/save', 'Editor::save');
    $routes->post('editor/upload', 'Editor::upload');
    $routes->post('editor/reset-photo', 'Editor::resetPhoto');
    $routes->post('editor/publish', 'Editor::publish');
    $routes->post('editor/discard', 'Editor::discard');

    $routes->get('settings', 'Settings::index');
    $routes->post('settings', 'Settings::save');

    $routes->get('account', 'Account::index');
    $routes->post('account', 'Account::save');
});
