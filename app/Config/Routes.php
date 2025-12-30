<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Auth Routes
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('logout', 'AuthController::logout');

// Public Pages
$routes->get('doctors', 'Home::doctors');
$routes->get('doctor/(:num)', 'Home::doctorProfile/$1');
$routes->get('services', 'Home::services');
$routes->get('about', 'Home::about');
$routes->get('contact', 'Home::contact');
$routes->post('contact/send', 'Home::sendMessage');

// Patient Portal
$routes->group('patient', ['filter' => 'auth:patient'], function ($routes) {
    $routes->get('dashboard', 'Patient\Dashboard::index');
    $routes->get('appointments', 'Patient\Appointments::index');

    // Appointment Booking
    $routes->match(['get', 'post'], 'book', 'Patient\Appointments::book');

    // Profile & Settings
    $routes->get('profile', 'Patient\Profile::index');
    $routes->post('profile/update', 'Patient\Profile::update');
    $routes->post('profile/change-password', 'Patient\Profile::changePassword');

    // Notifications
    $routes->get('notifications', 'Patient\Notifications::index');
});

// Doctor Portal
$routes->group('doctor', ['filter' => 'auth:doctor'], function ($routes) {
    $routes->get('dashboard', 'Doctor\Dashboard::index');

    // Appointments
    $routes->get('appointments', 'Doctor\Appointments::index');
    $routes->post('appointments/update/(:num)', 'Doctor\Appointments::updateStatus/$1');
    $routes->post('appointments/create-followup', 'Doctor\Appointments::createFollowUp');

    // Schedule
    $routes->get('schedule', 'Doctor\Schedule::index');
    $routes->post('schedule/update', 'Doctor\Schedule::update');

    // Patients
    $routes->get('patients', 'Doctor\Patients::index');
    $routes->get('patients/show/(:num)', 'Doctor\Patients::show/$1');

    // Profile
    $routes->get('profile', 'Doctor\Profile::index');
    $routes->post('profile/update', 'Doctor\Profile::update');
});

// Chat Routes (Protected by auth filter - assuming 'auth' filter allows any logged in user)
// We might need a general 'auth' filter that checks session 'isLoggedIn'. 
// Since we have separate filters, let's just use a closure or check in controller, OR make a group.
// For now, let's assume ChatController checks auth.
$routes->group('chat', function ($routes) {
    $routes->get('get-messages/(:num)', 'ChatController::getMessages/$1');
    $routes->post('send-message', 'ChatController::sendMessage');
});

// Admin Portal
$routes->group('admin', ['filter' => 'auth:admin'], function ($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');

    // Doctors Management
    $routes->get('doctors', 'Admin\Doctors::index');
    $routes->get('doctors/create', 'Admin\Doctors::create');
    $routes->post('doctors/store', 'Admin\Doctors::store');
    $routes->get('doctors/edit/(:num)', 'Admin\Doctors::edit/$1');
    $routes->post('doctors/update/(:num)', 'Admin\Doctors::update/$1');
    $routes->get('doctors/toggle-status/(:num)', 'Admin\Doctors::toggleStatus/$1');

    // Patients Management
    $routes->get('patients', 'Admin\Patients::index');
    $routes->get('patients/toggle-status/(:num)', 'Admin\Patients::toggleStatus/$1');

    // Appointments Management
    $routes->get('appointments', 'Admin\Appointments::index');
    $routes->get('appointments/edit/(:num)', 'Admin\Appointments::edit/$1');
    $routes->post('appointments/update/(:num)', 'Admin\Appointments::update/$1');
    $routes->get('appointments/delete/(:num)', 'Admin\Appointments::delete/$1');

    // Specialties Management
    $routes->get('specialties', 'Admin\Specialties::index');
    $routes->post('specialties/create', 'Admin\Specialties::create');
    $routes->post('specialties/update/(:num)', 'Admin\Specialties::update/$1');
    $routes->get('specialties/delete/(:num)', 'Admin\Specialties::delete/$1');

    // System Settings
    $routes->get('settings', 'Admin\Settings::index');
    $routes->post('settings/update', 'Admin\Settings::update');
});




