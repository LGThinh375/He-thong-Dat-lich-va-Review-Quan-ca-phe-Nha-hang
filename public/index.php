<?php
require_once dirname(__DIR__) . '/src/bootstrap.php';

use Bramus\Router\Router;
$router = new Router();
//Trang chủ cho user
$router->get('/', '\App\Controllers\HomeController@index');
$router->get('/index.php', '\App\Controllers\HomeController@index');

//Đăng ký
$router->get('/register', '\App\Controllers\RegisterController@index');
$router->post('/register', '\App\Controllers\RegisterController@register');

// Đăng ký dành riêng cho chủ quán
$router->get('/owner/register', '\App\Controllers\OwnerRegisterController@index');
$router->post('/owner/register', '\App\Controllers\OwnerRegisterController@register');

//Đăng nhập
$router->get('/login', '\App\Controllers\LoginController@index');
$router->post('/login', '\App\Controllers\LoginController@login');

//Đăng xuất
$router->post('/logout', '\App\Controllers\LoginController@logout');

//Hồ sơ cá nhân
$router->get('/profile', '\App\Controllers\ProfileController@index');

// Cập nhật thông tin cá nhân
$router->get('/profile/edit', '\App\Controllers\ProfileController@edit');
$router->post('/profile/update', '\App\Controllers\ProfileController@update');

//Trang chủ cho admin
$router->get('/admin/dashboard', '\App\Controllers\AdminController@dashboard');

//Quản lý tài khoản admin
$router->get('/admin/account-management', '\App\Controllers\AdminController@users');
$router->post('/admin/account-management/status', '\App\Controllers\AdminController@updateUserStatus');

// Dashboard dành cho chủ quán
$router->get('/owner', '\App\Controllers\OwnerController@dashboard');
$router->get('/owner/', '\App\Controllers\OwnerController@dashboard');

// Quản lý địa điểm dành cho chủ quán
$router->get('/owner/restaurants', '\App\Controllers\OwnerController@restaurants');
$router->get('/owner/restaurants/create', '\App\Controllers\OwnerController@createRestaurant');
$router->post('/owner/restaurants/store', '\App\Controllers\OwnerController@storeRestaurant');
$router->get('/owner/restaurant/edit', '\App\Controllers\OwnerController@editRestaurant');
$router->post('/owner/restaurant/update', '\App\Controllers\OwnerController@updateRestaurant');
$router->post('/owner/restaurant/image/delete', '\App\Controllers\OwnerController@deleteRestaurantImage');

// Hiển thị tất cả địa điểm quán ăn
$router->get('/allplaces', '\App\Controllers\RestaurantController@allPlaces');

// Hiển thị chi tiết địa điểm
$router->get('/restaurant', '\App\Controllers\RestaurantController@detail');
$router->post('/restaurant', '\App\Controllers\RestaurantController@detail');

// Khách hàng viết và chỉnh sửa đánh giá
$router->get('/review/edit', '\\App\\Controllers\\ReviewController@edit');
$router->post('/review/update', '\\App\\Controllers\\ReviewController@update');

// Khách hàng đặt bàn
$router->get('/booking', '\App\Controllers\BookingController@create');
$router->post('/booking', '\App\Controllers\BookingController@store');

// Chủ quán quản lý yêu cầu đặt bàn
$router->get('/owner/bookings', '\App\Controllers\BookingController@ownerBookings');

// Chủ quán xác nhận hoặc từ chối
$router->post('/owner/bookings/status', '\App\Controllers\BookingController@updateStatus');

// Khách gửi yêu cầu hủy
$router->post('/booking/cancel', '\App\Controllers\BookingController@cancel');

// Chủ quán đồng ý hủy
$router->post('/owner/booking/cancel/approve', '\App\Controllers\BookingController@approveCancel');

// Chủ quán từ chối hủy
$router->post('/owner/booking/cancel/reject', '\App\Controllers\BookingController@rejectCancel');

// Quản lý thực đơn
$router->get('/owner/menu', '\App\Controllers\MenuItemController@index');

// Thêm món thực đơn
$router->get('/owner/menu/create', '\App\Controllers\MenuItemController@create');
$router->post('/owner/menu/store', '\App\Controllers\MenuItemController@store');

// Sửa món thực đơn
$router->get('/owner/menu/edit', '\App\Controllers\MenuItemController@edit');
$router->post('/owner/menu/update', '\App\Controllers\MenuItemController@update');

// Xóa món thực đơn
$router->post('/owner/menu/delete', '\App\Controllers\MenuItemController@delete');

// Khách hàng gửi báo cáo
$router->post('/report/store', '\App\Controllers\ReportController@store');

// Admin quản lý báo cáo
$router->get('/admin/reports', '\App\Controllers\ReportController@index');

// Admin xem chi tiết báo cáo
$router->get('/admin/reports/detail', '\App\Controllers\ReportController@show');

// Admin duyệt báo cáo
$router->post('/admin/reports/approve', '\App\Controllers\ReportController@approve');

// Admin từ chối báo cáo
$router->post('/admin/reports/reject', '\App\Controllers\ReportController@reject'); 

$router->run();
