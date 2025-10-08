<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');


// ================== USER AUTH ==================
$routes->post('auth/register', 'AuthController::register');
$routes->post('auth/login', 'AuthController::login');
$routes->post('auth', 'AuthController::auth'); // Auth test


// ================== TURF OWNER AUTH ==================
$routes->group('turf-owner', function($routes) {
    $routes->post('register', 'TurfOwnerAuth::register');
    $routes->post('login', 'TurfOwnerAuth::login');
});


// ================== LOCATION ==================
$routes->get('countries', 'LocationController::countries');
$routes->get('states', 'LocationController::states');
$routes->post('cities', 'LocationController::cities');
$routes->post('statesByCountry', 'LocationController::statesByCountry');
$routes->post('citiesByState', 'LocationController::citiesByState');


// ================== TURF ==================
$routes->group('turf', function($routes) {
    $routes->get('/', 'TurfController::index');
    $routes->post('create', 'TurfController::create');            
    $routes->post('owner', 'TurfController::byOwner');            
    $routes->put('update/(:segment)', 'TurfController::update/$1');  
    $routes->get('(:segment)', 'TurfController::show/$1');  
    $routes->post('byLocation', 'TurfController::byLocation'); 
    $routes->delete('delete/(:segment)', 'TurfController::delete/$1');
     
});


// ================== SPORT ==================
$routes->group('sport', ['namespace' => 'App\Controllers'], function($routes) {
    $routes->get('/', 'SportController::index');
    $routes->get('(:segment)', 'SportController::show/$1');
    $routes->post('create', 'SportController::create');
    $routes->put('update/(:segment)', 'SportController::update/$1');
    $routes->delete('delete/(:segment)', 'SportController::delete/$1');

    $routes->get('turfs', 'SportController::getTurfs');
    $routes->get('by-turf/(:segment)', 'SportController::getByTurf/$1');
});


// ================== PRICE ==================
$routes->group('price', function($routes) {
    $routes->get('/', 'PriceController::index');       
    $routes->get('(:segment)', 'PriceController::show/$1'); 
    $routes->post('create', 'PriceController::create');     
    $routes->put('update/(:segment)', 'PriceController::update/$1'); 
    $routes->delete('delete/(:segment)', 'PriceController::delete/$1'); 
});


// ================== BOOKINGS ==================
$routes->group('bookings', ['namespace' => 'App\Controllers'], function($routes) {
    $routes->get('/', 'BookingController::index');              
    $routes->get('slots', 'BookingController::getBookedSlots'); 
    $routes->post('bookSlot', 'BookingController::bookSlot');  
});




// ================== SLOTS ==================
$routes->group('slots', function($routes) {
    $routes->post('save', 'SlotController::save');       
    $routes->get('by-turf-sport-day/(:segment)/(:segment)/(:segment)', 'SlotController::getByTurfSportDay/$1/$2/$3');
    $routes->get('with-prices/(:segment)/(:segment)/(:segment)', 'SlotController::getWithPrices/$1/$2/$3'); // ✅ NEW: slots joined with prices
    $routes->put('toggle-status/(:segment)', 'SlotController::toggleStatus/$1'); //active status toggle

});


// ================== SCHEDULE ==================
$routes->group('schedule', function($routes) {
    $routes->post('create', 'ScheduleController::create');  
    $routes->get('/', 'ScheduleController::index');         
    $routes->get('(:segment)', 'ScheduleController::show/$1'); 
    $routes->put('update/(:segment)', 'ScheduleController::update/$1'); 
    $routes->delete('delete/(:segment)', 'ScheduleController::delete/$1'); 
});


// ================== SLOT PRICES ==================
$routes->group('slot-prices', function($routes) {
    $routes->post('save', 'SlotPriceController::savePrices');
    $routes->put('update/(:any)', 'SlotPriceController::updatePrice/$1'); 
    $routes->get('get/(:any)/(:any)', 'SlotPriceController::getPrices/$1/$2'); 
    $routes->get('slot/(:segment)', 'SlotPriceController::getPriceBySlot/$1'); // ✅ Get price by slotId
});



// ================== CLEANUP ==================
$routes->get('cleanup/run', 'CleanupController::run');

// ================== TURF IMAGES ==================
$routes->group('turf-images', ['namespace' => 'App\Controllers'], function($routes) {
    $routes->get('/', 'TurfImageController::index');                      // Get all images
    $routes->get('turf/(:segment)', 'TurfImageController::index/$1');     // Get images by turf_id
    $routes->get('(:num)', 'TurfImageController::show/$1');               // Get single image by id
    $routes->post('upload/(:segment)', 'TurfImageController::upload/$1'); // Upload images
    $routes->put('update/(:segment)', 'TurfImageController::update/$1');  // Add more images (better as PUT)
    $routes->delete('delete/(:num)', 'TurfImageController::delete/$1');   // Delete image
});
// ================== sport IMAGES ==================
$routes->group('sport-images', ['namespace' => 'App\Controllers'], function($routes) {
    $routes->get('(:segment)?', 'SportImageController::index/$1');
    $routes->get('turf/(:segment)/sport/(:segment)', 'SportImageController::getByTurfAndSport/$1/$2');
    $routes->post('upload/turf/(:segment)/sport/(:segment)', 'SportImageController::upload/$1/$2');
    $routes->post('update/turf/(:segment)', 'SportImageController::update/$1');
    $routes->delete('(:segment)', 'SportImageController::delete/$1');
    $routes->get('single/(:segment)', 'SportImageController::show/$1');
    

});





