<?php

use App\Models\Pages;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ------------ Admin Routes -------------
Route::get('/admin', 'App\Http\Controllers\admin\AuthController@login')->name('admin.login');
Route::post('admin/check_login', 'App\Http\Controllers\admin\AuthController@check_login')->name('admin.check_login');

Route::namespace('App\Http\Controllers\admin')->middleware(['check.session'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', 'DashboardController@dashboard')->name('dashboard')->middleware('permission:dashboard');
    Route::get('logout', 'AuthController@logout')->name('logout');

    Route::get('vehicle_types', 'VehicleTypesController@index')->name('vehicle_types')->middleware('permission:vehicle-types');
    Route::get('vehicle_types/create', 'VehicleTypesController@create')->name('vehicle_types.create')->middleware('permission:vehicle-types-create');
    Route::post('vehicle_types', 'VehicleTypesController@store')->name('vehicle_types.store')->middleware('permission:vehicle-types-save');
    Route::get('vehicle_types/list', 'VehicleTypesController@list')->name('vehicle_types.list')->middleware('permission:vehicle-types');
    Route::get('vehicle_types/edit/{id}', 'VehicleTypesController@create')->name('vehicle_types.edit')->middleware('permission:vehicle-types-edit');
    Route::delete('vehicle_types/delete/{id}', 'VehicleTypesController@destroy')->name('vehicle_types.destroy')->middleware('permission:vehicle-types-delete');
    Route::post('vehicle_types/change_status', 'VehicleTypesController@changeStatus')->name('vehicle_types.status')->middleware('permission:vehicle-types-save');

    Route::get('vehicle_makes', 'VehicleMakesController@index')->name('vehicle_makes')->middleware('permission:vehicle-makes');
    Route::get('vehicle_makes/create', 'VehicleMakesController@create')->name('vehicle_makes.create')->middleware('permission:vehicle-makes-create');
    Route::post('vehicle_makes', 'VehicleMakesController@store')->name('vehicle_makes.store')->middleware('permission:vehicle-makes-save');
    Route::get('vehicle_makes/list', 'VehicleMakesController@list')->name('vehicle_makes.list')->middleware('permission:vehicle-makes');
    Route::get('vehicle_makes/edit/{id}', 'VehicleMakesController@create')->name('vehicle_makes.edit')->middleware('permission:vehicle-makes-edit');
    Route::delete('vehicle_makes/delete/{id}', 'VehicleMakesController@destroy')->name('vehicle_makes.destroy')->middleware('permission:vehicle-makes-delete');
    Route::post('vehicle_makes/change_status', 'VehicleMakesController@changeStatus')->name('vehicle_makes.status')->middleware('permission:vehicle-makes-save');


    Route::get('vehicle_models', 'VehicleModelsController@index')->name('vehicle_models')->middleware('permission:vehicle-models');
    Route::get('vehicle_models/create', 'VehicleModelsController@create')->name('vehicle_models.create')->middleware('permission:vehicle-models-create');
    Route::post('vehicle_models', 'VehicleModelsController@store')->name('vehicle_models.store')->middleware('permission:vehicle-models-save');
    Route::get('vehicle_models/list', 'VehicleModelsController@list')->name('vehicle_models.list')->middleware('permission:vehicle-models');
    Route::get('vehicle_models/edit/{id}', 'VehicleModelsController@create')->name('vehicle_models.edit')->middleware('permission:vehicle-models-edit');
    Route::delete('vehicle_models/delete/{id}', 'VehicleModelsController@destroy')->name('vehicle_models.destroy')->middleware('permission:vehicle-models-delete');
    Route::post('vehicle_models/change_status', 'VehicleModelsController@changeStatus')->name('vehicle_models.status')->middleware('permission:vehicle-models-save');

    Route::get('companies', 'CompaniesController@index')->name('companies')->middleware('permission:companies');
    Route::get('companies/list', 'CompaniesController@list')->name('companies.list')->middleware('permission:companies');
    Route::get('companies/create', 'CompaniesController@create')->name('companies.create')->middleware('permission:companies-create');
    Route::get('companies/edit/{id}', 'CompaniesController@create')->name('companies.edit')->middleware('permission:companies-edit');
    Route::post('companies', 'CompaniesController@store')->name('companies.store')->middleware('permission:companies-save');
    Route::post('companies/change_status', 'CompaniesController@changeStatus')->name('companies.status')->middleware('permission:companies-save');
    Route::delete('companies/delete/{id}', 'CompaniesController@destroy')->name('companies.destroy')->middleware('permission:companies-delete');

    Route::get('customers', 'CustomersController@index')->name('customers')->middleware('permission:customers');
    Route::get('customers/list', 'CustomersController@list')->name('customers.list')->middleware('permission:customers');
    Route::get('customers/create', 'CustomersController@create')->name('customers.create')->middleware('permission:customers-create');
    Route::get('customers/edit/{id}', 'CustomersController@create')->name('customers.edit')->middleware('permission:customers-edit');
    Route::post('customers', 'CustomersController@store')->name('customers.store')->middleware('permission:customers-save');
    Route::post('customers/change_status', 'CustomersController@changeStatus')->name('customers.status')->middleware('permission:customers-save');
    Route::delete('customers/delete/{id}', 'CustomersController@destroy')->name('customers.destroy')->middleware('permission:customers-delete');

    Route::get('drivers', 'DriversController@index')->name('drivers')->middleware('permission:drivers');
    Route::get('drivers/list', 'DriversController@list')->name('drivers.list')->middleware('permission:drivers');
    Route::get('drivers/create', 'DriversController@create')->name('drivers.create')->middleware('permission:drivers-create');
    Route::get('drivers/edit/{id}', 'DriversController@create')->name('drivers.edit')->middleware('permission:drivers-edit');
    Route::post('drivers', 'DriversController@store')->name('drivers.store')->middleware('permission:drivers-save');
    Route::post('drivers/change_status', 'DriversController@changeStatus')->name('drivers.status')->middleware('permission:drivers-save');
    Route::delete('drivers/delete/{id}', 'DriversController@destroy')->name('drivers.destroy')->middleware('permission:drivers-delete');
    Route::post("get_vehicle_models", "DriversController@getVehicleModels")->name("drivers.vehicle_models");

    Route::get("rates", "RatesController@index")->name("rates")->middleware('permission:rates');
    Route::get("rates/create", "RatesController@create")->name("rates.create")->middleware('permission:rates-create');
    Route::get("rates/edit/{id}", "RatesController@create")->name("rates.edit")->middleware('permission:rates-edit');
    Route::get("rates/list", "RatesController@list")->name("rates.list")->middleware('permission:rates');
    Route::post("rates", "RatesController@store")->name("rates.store")->middleware('permission:rates-save');
    Route::post("rates/change_status", "RatesController@changeStatus")->name("rates.status")->middleware('permission:rates-save');
    Route::delete("rates/delete/{id}", "RatesController@destroy")->name("rates.destroy")->middleware('permission:rates-delete');

    Route::get("location_suggestions", "LocationSuggestionsController@index")->name("location_suggestions")->middleware('permission:location-suggestions');
    Route::get("location_suggestions/create", "LocationSuggestionsController@create")->name("location_suggestions.create")->middleware('permission:location-suggestions-create');
    Route::get("location_suggestions/edit/{id}", "LocationSuggestionsController@create")->name("location_suggestions.edit")->middleware('permission:location-suggestions-edit');
    Route::get("location_suggestions/list", "LocationSuggestionsController@list")->name("location_suggestions.list")->middleware('permission:location-suggestions');
    Route::post("location_suggestions", "LocationSuggestionsController@store")->name("location_suggestions.store")->middleware('permission:location-suggestions-save');
    Route::post("location_suggestions/change_status", "LocationSuggestionsController@changeStatus")->name("location_suggestions.status")->middleware('permission:location-suggestions');
    Route::delete("location_suggestions/delete/{id}", "LocationSuggestionsController@destroy")->name("location_suggestions.destroy")->middleware('permission:location-suggestions-delete');

    Route::get("pages/{identifier}", "PagesController@index")->name("pages.show")->where('identifier', implode('|', array_keys(Pages::IDENTIFIERS)));
    Route::post("pages/{identifier}", "PagesController@store")->name("pages.store")->where('identifier', implode('|', array_keys(Pages::IDENTIFIERS)));

    Route::get("discounts", "DiscountsController@index")->name("discounts")->middleware('permission:discounts');
    Route::get("discounts/create", "DiscountsController@create")->name("discounts.create")->middleware('permission:discounts-create');
    Route::get("discounts/edit/{id}", "DiscountsController@create")->name("discounts.edit")->middleware('permission:discounts-edit');
    Route::get("discounts/list", "DiscountsController@list")->name("discounts.list")->middleware('permission:discounts');
    Route::post("discounts", "DiscountsController@store")->name("discounts.store")->middleware('permission:discounts-save');
    Route::post("discounts/change_status", "DiscountsController@changeStatus")->name("discounts.status")->middleware('permission:discounts-save');
    Route::delete("discounts/delete/{id}", "DiscountsController@destroy")->name("discounts.destroy")->middleware('permission:discounts-delete');

    Route::get("feedbacks/customer", "FeedbacksController@customer")->name("feedbacks.customer")->middleware('permission:feedbacks-customer');
    Route::get("feedbacks/driver", "FeedbacksController@driver")->name("feedbacks.driver")->middleware('permission:feedbacks-driver');
    Route::get("feedbacks/cabby", "FeedbacksController@cabby")->name("feedbacks.cabby")->middleware('permission:feedbacks-cabby');
    Route::get("feedbacks/customer-list", "FeedbacksController@customerList")->name("feedbacks.customer.list");

    Route::get('complaints/customers', 'ComplaintsController@customer')->name('complaints.customer')->middleware('permission:complaints-from-customer');
    Route::get('complaints/drivers', 'ComplaintsController@driver')->name('complaints.driver')->middleware('permission:complaints-from-driver');
    Route::get('complaints/customer-list', 'ComplaintsController@customerList')->name('complaints.customer.list')->middleware('permission:complaints-from-customer');
    Route::get('complaints/driver-list', 'ComplaintsController@driverList')->name('complaints.driver.list')->middleware('permission:complaints-from-driver');

    Route::get("reports/drivers", "ReportsController@drivers")->name("reports.drivers")->middleware('permission:reports-driver');
    Route::get("reports/drivers-list", "ReportsController@driversList")->name("reports.drivers.list")->middleware('permission:reports-driver');
    Route::get("reports/customers", "ReportsController@customers")->name("reports.customers")->middleware('permission:reports-customer');
    Route::get("reports/rides", "ReportsController@rides")->name("reports.rides")->middleware('permission:reports-rides');
    Route::get("reports/companies", "ReportsController@companies")->name("reports.companies")->middleware('permission:reports-companies');

    Route::get('reports/drivers-export/excel', "ReportsController@exportToExcel")->name('reports.drivers.export.excel')->middleware('permission:reports-driver-excel-export');
    Route::get('reports/drivers-export/pdf', "ReportsController@exportToPdf")->name('reports.drivers.export.pdf');

    Route::get("reports/customers-list", "ReportsController@customersList")->name("reports.customers.list")->middleware('permission:reports-customer');
    Route::get("reports/customers-export/excel", "ReportsController@customersExportToExcel")->name('reports.customers.export.excel')->middleware('permission:reports-customer-excel-export');

    Route::get("reports/companies-list", "ReportsController@companiesList")->name("reports.companies.list")->middleware('permission:reports-companies');
    Route::get("reports/companies-export/excel", "ReportsController@companiesExportToExcel")->name('reports.companies.export.excel')->middleware('permission:reports-companies-excel-export');

    Route::get("reports/rides-list", "ReportsController@ridesList")->name("reports.rides.list")->middleware('permission:reports-rides');
    Route::get("reports/rides-export/excel", "ReportsController@rideExportToExcel")->name('reports.rides.export.excel')->middleware('permission:reports-rides-excel-export');

    Route::get("rides", "RidesController@index")->name("rides.all")->middleware('permission:rides');
    Route::get("rides/all", "RidesController@allRidesList")->name("rides.all.list")->middleware('permission:rides-all');
    Route::get("rides/completed", "RidesController@completedRides")->name("rides.completed")->middleware('permission:rides-completed');
    Route::get("rides/completed-list", "RidesController@completedRidesList")->name("rides.completed.list")->middleware('permission:rides-completed');
    Route::get("rides/cancelled", "RidesController@cancelledRides")->name("rides.cancelled")->middleware('permission:rides-canceled');
    Route::get("rides/cancelled-list", "RidesController@cancelledRidesList")->name("rides.cancelled.list")->middleware('permission:rides-canceled');
    Route::get("rides/ongoing", "RidesController@ongoingRides")->name("rides.ongoing")->middleware('permission:rides-ongoing');
    Route::get("rides/ongoing-list", "RidesController@ongoingRidesList")->name("rides.ongoing.list")->middleware('permission:rides-ongoing');
    Route::get("rides/active", "RidesController@activeRides")->name("rides.active")->middleware('permission:rides-active');
    Route::get("rides/active-list", "RidesController@activeRidesList")->name("rides.active.list")->middleware('permission:rides-active');

    Route::get("accounts/payment-history", "AccountsController@paymentHistory")->name("accounts.payment.history")->middleware('permission:payment-history');
    Route::get("accounts/payment-history-list", "AccountsController@paymentHistoryList")->name("accounts.payment.history.list")->middleware('permission:payment-history');

    Route::get("accounts/drivers", "AccountsController@driverAccounts")->name("accounts.drivers")->middleware('permission:accounts-driver');
    Route::get("accounts/drivers-list", "AccountsController@driverAccountsList")->name("accounts.drivers.list")->middleware('permission:accounts-driver');

    Route::get("accounts/customers", "AccountsController@customerAccounts")->name("accounts.customers")->middleware('permission:accounts-customer');
    Route::get("accounts/customers-list", "AccountsController@customerAccountsList")->name("accounts.customers.list")->middleware('permission:accounts-customer');

    Route::get("accounts", "AccountsController@index")->name("accounts")->middleware('permission:accounts');

    Route::get("roles", "RolesController@index")->name("roles")->middleware('permission:roles');
    Route::get("roles/list", "RolesController@rolesList")->name("roles.list")->middleware('permission:roles');
    Route::get("roles/create", "RolesController@create")->name("roles.create")->middleware('permission:roles-create');
    Route::get("roles/edit/{id}", "RolesController@create")->name("roles.edit")->middleware('permission:roles-edit');
    Route::post("roles", "RolesController@store")->name("roles.store")->middleware('permission:roles-save');
    Route::delete("roles/delete/{id}", "RolesController@destroy")->name("roles.destroy")->middleware('permission:roles-delete');

    Route::get("users", "UsersController@index")->name("users")->middleware('permission:users');
    Route::get("users/create", "UsersController@create")->name("users.create")->middleware('permission:users-create');
    Route::get("users/edit/{id}", "UsersController@create")->name("users.edit")->middleware('permission:users-edit');
    Route::get("users/list", "UsersController@list")->name("users.list")->middleware('permission:users');
    Route::post("users", "UsersController@store")->name("users.store")->middleware('permission:users-save');
    Route::delete("users/delete/{id}", "UsersController@destroy")->name("users.destroy")->middleware('permission:users-delete');

    Route::get('live_map', 'DashboardController@live_map')->name('live_map');
    Route::get('get_driver_list', 'DashboardController@get_driver_list')->name('get_driver_list');

    Route::get('polygon_map/create', 'PolygonMapController@create')->name('polygon_map.create');
    Route::post("polygon_map_rates", "PolygonMapController@store")->name("polygon_map.store");
    Route::get('polygon_map', 'PolygonMapController@index')->name('polygon_map');
    Route::get("polygon_map/edit/{id}", "PolygonMapController@create")->name("polygon_map.edit")->middleware('permission:rates-edit');
    Route::get("polygon_map/list", "PolygonMapController@list")->name("polygon_map.list")->middleware('permission:rates');
    Route::post("polygon_map/change_status", "PolygonMapController@changeStatus")->name("polygon_map.status")->middleware('permission:rates-save');
    Route::delete("polygon_map/delete/{id}", "PolygonMapController@destroy")->name("polygon_map.destroy")->middleware('permission:rates-delete');
});
