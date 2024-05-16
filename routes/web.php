<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

$controller_path = 'App\Http\Controllers';

// Authentication
Route::get('/auth/login-basic', $controller_path . '\authentications\LoginBasic@index')->name('auth-login-basic');
Route::post('/auth/login', $controller_path . '\authentications\LoginBasic@login')->name('auth-login');
Route::post('/auth/logout', $controller_path . '\authentications\LoginBasic@logout')->name('auth-logout');
Route::get('/auth/register-basic', $controller_path . '\authentications\RegisterBasic@index')->name('auth-register-basic');
Route::get('/auth/forgot-password-basic', $controller_path . '\authentications\ForgotPasswordBasic@index')->name('auth-reset-password-basic');
Route::get('/auth/forgot-password', $controller_path . '\authentications\ForgotPasswordBasic@store')->name('auth-reset-password');

// Example Middleware
Route::middleware('SessionMiddleware')->group(function () {
    $controller_path = 'App\Http\Controllers';    
});

Route::group(['middleware' => 'admin.session' ], function () {
    $controller_path = 'App\Http\Controllers';
    // Admin
    Route::get('/auth/update-password', $controller_path . '\authentications\UpdatePassword@index')->name('auth-update-password');
    Route::post('/auth/update-password/store', $controller_path . '\authentications\UpdatePassword@store')->name('auth-store-update-password');

    // Notification
    Route::get('/all-notif', $controller_path . '\NotificationController@index')->name('all-notification');
    Route::get('/read-all-notif', $controller_path . '\NotificationController@readAll')->name('read-all-notification');
    Route::post('/read-notif', $controller_path . '\NotificationController@readNotif')->name('read-notification');

    // Dashboard
    Route::get('/', $controller_path . '\dashboard\Analytics@index')->name('dashboard');
    Route::post('/yearly-booking', $controller_path . '\dashboard\Analytics@yearlyBooking')->name('yearly-booking');

    // Notification
    Route::get('/notifications', $controller_path . '\NotificationController@showAllNotif')->name('notifications-page');

    // Categories
    Route::get('/categories', $controller_path . '\CategoriesController@index')->name('categories-page');
    Route::get('/categories-show/{id}', $controller_path . '\CategoriesController@showCategory')->name('categories-show');
    Route::post('/categories-update', $controller_path . '\CategoriesController@updateCategory')->name('categories-update');
    Route::post('/categories-store', $controller_path . '\CategoriesController@storeCategory')->name('categories-store');
    
    // User
    Route::get('/customer', $controller_path . '\UserController@index')->name('user-page');
    Route::get('/customer/details/{id}', $controller_path . '\UserController@userDetails')->name('user-page-details');
    Route::post('/customer-update-status', $controller_path . '\UserController@updateStatus')->name('user-update-status');
    
    // Partner
    Route::get('/partner', $controller_path . '\PartnerController@index')->name('partner-page');
    Route::get('/partner/details/{id}', $controller_path . '\PartnerController@details')->name('partner-page-details');
    Route::post('/partner-update-status', $controller_path . '\PartnerController@updateStatus')->name('partner-update-status');
    
    // Staff 
    Route::get('/staff', $controller_path . '\StaffController@index')->name('staff-page');
    Route::get('/staff/details/{id}', $controller_path . '\StaffController@details')->name('staff-page-details');
    Route::post('/staff-update-status', $controller_path . '\StaffController@updateStatus')->name('staff-update-status');
    
    // Booking
    Route::get('/bookings', $controller_path . '\BookingsController@index')->name('booking-page');
    Route::get('/bookings/details/{id}', $controller_path . '\BookingsController@details')->name('booking-page-details');
    Route::get('/bookings/print/{id}', $controller_path . '\BookingsController@print')->name('booking-print');
    Route::get('/bookings/print/preview/{id}', $controller_path . '\BookingsController@preview')->name('booking-print-preview');
    
    // Messages
    Route::get('/messages', $controller_path . '\MessagesController@index')->name('dashboard-messages');
    
    // Revenue
    Route::get('/revenue', $controller_path . '\RevenueController@index')->name('revenue-page');
    Route::get('/revenue/details/{id}', $controller_path . '\RevenueController@details')->name('revenue-page-details');

    // Additional
    Route::get('/additional-term', $controller_path . '\AdditionalController@terms')->name('terms-page');
    Route::post('/additional-terms-store', $controller_path . '\AdditionalController@termsStore')->name('terms-page-store');
    Route::get('/additional-term-use', $controller_path . '\AdditionalController@termsUse')->name('terms-use-page');
    Route::post('/additional-terms-use-store', $controller_path . '\AdditionalController@termsUseStore')->name('terms-use-page-store');
    Route::get('/additional-cookie', $controller_path . '\AdditionalController@cookies')->name('cookies-page');
    Route::post('/additional-cookie-store', $controller_path . '\AdditionalController@cookiesStore')->name('cookies-page-store');
    Route::get('/additional-policy', $controller_path . '\AdditionalController@policy')->name('policy-page');
    Route::post('/additional-policy-store', $controller_path . '\AdditionalController@policyStore')->name('policy-page-store');
});

Route::group(['middleware' => 'superadmin.session' ], function () {
    $controller_path = 'App\Http\Controllers';

    // Admin
    Route::get('/admin', $controller_path . '\AdminController@index')->name('admin-page');
    Route::post('/admin-store', $controller_path . '\AdminController@storeAdmin')->name('admin-store');
});


// layout
Route::get('/layouts/without-menu', $controller_path . '\layouts\WithoutMenu@index')->name('layouts-without-menu');
Route::get('/layouts/without-navbar', $controller_path . '\layouts\WithoutNavbar@index')->name('layouts-without-navbar');
Route::get('/layouts/fluid', $controller_path . '\layouts\Fluid@index')->name('layouts-fluid');
Route::get('/layouts/container', $controller_path . '\layouts\Container@index')->name('layouts-container');
Route::get('/layouts/blank', $controller_path . '\layouts\Blank@index')->name('layouts-blank');

// example
Route::get('/example/example-page', $controller_path . '\example\exampleController@index')->name('example-menu-page');


// pages
Route::get('/pages/account-settings-account', $controller_path . '\pages\AccountSettingsAccount@index')->name('pages-account-settings-account');
Route::get('/pages/account-settings-notifications', $controller_path . '\pages\AccountSettingsNotifications@index')->name('pages-account-settings-notifications');
Route::get('/pages/account-settings-connections', $controller_path . '\pages\AccountSettingsConnections@index')->name('pages-account-settings-connections');
Route::get('/pages/misc-error', $controller_path . '\pages\MiscError@index')->name('pages-misc-error');
Route::get('/pages/misc-under-maintenance', $controller_path . '\pages\MiscUnderMaintenance@index')->name('pages-misc-under-maintenance');

// cards
Route::get('/cards/basic', $controller_path . '\cards\CardBasic@index')->name('cards-basic');


// extended ui
Route::get('/extended/ui-perfect-scrollbar', $controller_path . '\extended_ui\PerfectScrollbar@index')->name('extended-ui-perfect-scrollbar');
Route::get('/extended/ui-text-divider', $controller_path . '\extended_ui\TextDivider@index')->name('extended-ui-text-divider');

// icons
Route::get('/icons/boxicons', $controller_path . '\icons\Boxicons@index')->name('icons-boxicons');

// form elements
Route::get('/forms/basic-inputs', $controller_path . '\form_elements\BasicInput@index')->name('forms-basic-inputs');
Route::get('/forms/input-groups', $controller_path . '\form_elements\InputGroups@index')->name('forms-input-groups');

// form layouts
Route::get('/form/layouts-vertical', $controller_path . '\form_layouts\VerticalForm@index')->name('form-layouts-vertical');
Route::get('/form/layouts-horizontal', $controller_path . '\form_layouts\HorizontalForm@index')->name('form-layouts-horizontal');

// tables
Route::get('/tables/basic', $controller_path . '\tables\Basic@index')->name('tables-basic');
