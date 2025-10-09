<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

$routes->get('web/report/(:any)/(:any)', 'Adminapis::view_report/$1/$2');
$routes->post('admin_apis/check_mem', 'Adminapis::check_mem');
$routes->post('admin_apis/purchase_plan', 'Adminapis::purchase_plan');
$routes->post('admin_apis/get_user_dt', 'Adminapis::get_user_dt');
$routes->post('admin_apis/get_plans', 'Adminapis::get_plans');
$routes->post('admin_apis/register_now', 'Adminapis::register_now');
$routes->post('admin_apis/get_dash12', 'Adminapis::get_dash12');
$routes->post('admin_apis/login_now', 'Adminapis::login_now');
$routes->post('admin_apis/forgot_now', 'Adminapis::forgot_now');
$routes->post('admin_apis/token_update', 'Adminapis::token_update');
$routes->post('admin_apis/change_pass_now', 'Adminapis::change_pass_now');
$routes->post('admin_apis/get_user_by_id', 'Adminapis::get_user_by_id');
$routes->post('admin_apis/ver_email', 'Adminapis::ver_email');
$routes->post('admin_apis/profile_up_now', 'Adminapis::profile_up_now');
$routes->post('admin_apis/file_upload', 'Adminapis::file_upload');
$routes->post('admin_apis/get_noties', 'Adminapis::get_noties');
$routes->post('admin_apis/get_users', 'Adminapis::get_users');
$routes->get('admin_apis/tmp456', 'Adminapis::tmp456');

$routes->get('paypalcon/connect', 'Paypalcon::connect');
$routes->get('paypalcon/callback', 'Paypalcon::callback');

$routes->get('stripecon/connect', 'Stripecon::connect');
$routes->get('stripecon/callback', 'Stripecon::callback');

$routes->get('stripe/redirectToPaymentGateway', 'Stripecontroller::redirectToPaymentGateway');
$routes->get('stripe/handlePaymentResponse', 'Stripecontroller::handlePaymentResponse');
$routes->get('stripe/cancelPayment', 'Stripecontroller::cancelPayment');

$routes->post('plan/create_plan_now', 'Plancon::create_plan_now');
$routes->post('plan/del_plan', 'Plancon::del_plan');
$routes->post('plan/get_plan_by_id', 'Plancon::get_plan_by_id');
$routes->post('plan/delete_all_plan', 'Plancon::delete_all_plan');
$routes->post('plan/get_plan_list', 'Plancon::get_plan_list');

$routes->post('website/create_web_now', 'Webcon::create_web_now');
$routes->post('website/del_web', 'Webcon::del_web');
$routes->post('website/get_web_by_id', 'Webcon::get_web_by_id');
$routes->post('website/delete_all_web', 'Webcon::del_web_all');
$routes->post('website/get_web_list', 'Webcon::get_web_list');


$routes->post('chat/get_last_conv', 'Chatcon::get_last_conv');
$routes->post('chat/get_convs/(:any)', 'Chatcon::get_convs/$1');
$routes->post('chat/create_conv_now', 'Chatcon::create_conv_now');
$routes->post('chat/get_msgs/(:any)', 'Chatcon::get_msgs/$1');
$routes->post('chat/send_msg', 'Chatcon::send_msg');
$routes->post('chat/get_ai_msg', 'Chatcon::get_ai_msg');
$routes->post('chat/delete_chat/(:any)', 'Chatcon::delete_chat/$1');


$routes->post('ana_report/get_ana_report', 'Analyticscon::get_ana_report');

$routes->get('google_login', 'GoogleLoginController::login');
$routes->get('google/auth/callback', 'GoogleLoginController::callback');
$routes->get('google_logout', 'GoogleLoginController::logout');

if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
