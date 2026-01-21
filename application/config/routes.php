<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/

/*
|--------------------------------------------------------------------------
| URI ROUTING - UJI_DB System
|--------------------------------------------------------------------------
*/

$route['default_controller'] = 'auth/login';
$route['404_override'] = '';
$route['translate_uri_dashes'] = TRUE;

// =============================================
// AUTH ROUTES
// =============================================
$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';
$route['auth/do_login'] = 'auth/do_login';

// =============================================
// DASHBOARD ROUTES
// =============================================
$route['dashboard'] = 'dashboard/index';
$route['dashboard/analytics'] = 'dashboard/analytics';
$route['dashboard/predictive'] = 'dashboard/predictive';
$route['dashboard/table'] = 'dashboard/table';
$route['dashboard/get_chart_data'] = 'dashboard/get_chart_data';

// =============================================
// PENGIRIMAN (DELIVERY) ROUTES
// =============================================
$route['pengiriman'] = 'pengiriman/index';
$route['pengiriman/create'] = 'pengiriman/create';
$route['pengiriman/store'] = 'pengiriman/store';
$route['pengiriman/edit/(:num)'] = 'pengiriman/edit/$1';
$route['pengiriman/update/(:num)'] = 'pengiriman/update/$1';
$route['pengiriman/detail/(:num)'] = 'pengiriman/detail/$1';
$route['pengiriman/delete/(:num)'] = 'pengiriman/delete/$1';
$route['pengiriman/update_status/(:num)'] = 'pengiriman/update_status/$1';

// =============================================
// JADWAL (SCHEDULE) ROUTES
// =============================================
$route['jadwal'] = 'jadwal/index';
$route['jadwal/create'] = 'jadwal/create';
$route['jadwal/store'] = 'jadwal/store';
$route['jadwal/edit/(:num)'] = 'jadwal/edit/$1';
$route['jadwal/update/(:num)'] = 'jadwal/update/$1';
$route['jadwal/delete/(:num)'] = 'jadwal/delete/$1';
$route['jadwal/calendar'] = 'jadwal/calendar';

// =============================================
// MASTER DATA ROUTES
// =============================================
// Customer
$route['master/customer'] = 'master/customer';
$route['master/customer_store'] = 'master/customer_store';
$route['master/customer_update'] = 'master/customer_update';
$route['master/customer_delete'] = 'master/customer_delete';

// RC Unit
$route['master/rc-unit'] = 'master/rc_unit';
$route['master/rc_unit_store'] = 'master/rc_unit_store';
$route['master/rc_unit_update'] = 'master/rc_unit_update';
$route['master/rc_unit_delete'] = 'master/rc_unit_delete';

// Stock Kereta
$route['master/stock-kereta'] = 'master/stock_kereta';
$route['master/stock_kereta_update'] = 'master/stock_kereta_update';

// =============================================
// REPORT ROUTES
// =============================================
$route['report'] = 'report/index';
$route['report/tabung-siluman'] = 'report/tabung_siluman';
$route['report/pengiriman/pdf'] = 'report/pengiriman_pdf';
$route['report/pengiriman/excel'] = 'report/pengiriman_excel';
$route['report/revenue/pdf'] = 'report/revenue_pdf';
$route['report/revenue/excel'] = 'report/revenue_excel';
$route['report/predictive/pdf'] = 'report/predictive_pdf';

// =============================================
// ANALYTICS ROUTES
// =============================================
$route['analytics/revenue'] = 'analytics/revenue';
$route['analytics/customer'] = 'analytics/customer';
$route['analytics/zone'] = 'analytics/zone';
$route['analytics/performance'] = 'analytics/performance';

// =============================================
// API ROUTES (AJAX)
// =============================================
$route['api/dashboard_stats'] = 'api/get_dashboard_stats';
$route['api/chart_data/(:any)'] = 'api/get_chart_data/$1';
$route['api/predictive'] = 'api/get_predictive_data';
$route['api/siluman'] = 'api/get_siluman_data';
$route['api/schedule_check'] = 'api/check_schedule';
