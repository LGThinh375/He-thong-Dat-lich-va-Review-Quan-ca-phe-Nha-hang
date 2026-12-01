<?php
namespace App\Controllers;
use App\Models\User;
use App\Models\Booking;
use App\Models\Restaurant;
use App\Models\Review;
use PDOException;

class AdminController extends Controller
{
    public function dashboard(): void
    {
        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'admin'
        ) {
            header('Location: /login', true, 303);
            exit;
        }
        global $PDO;
        $userModel = new User($PDO);
        $totalUsers = $userModel->countAllActiveUser();

        $restaurantModel = new Restaurant($PDO);
        $totalRestaurants = $restaurantModel->countAllRestaurant();

        $bookingModel = new Booking($PDO);
        $totalBookings = $bookingModel->countAllBooking();

        $reviewModel = new Review($PDO);
        $totalReviews = $reviewModel->countAllReview();

        $bookings = $bookingModel->getRecentBookings(5);

        $reviews = $reviewModel->getRecentReviews(5);

        $this->sendPage('admin/dashboard', [
            'totalUsers' => $totalUsers,
            'totalRestaurants' => $totalRestaurants,
            'totalBookings' => $totalBookings,
            'totalReviews' => $totalReviews,
            'recentBookings' => $bookings,
            'recentReviews' => $reviews,
            'userModel' => $userModel,
            'bookingModel' => $bookingModel,
            'reviewModel' => $reviewModel,
            'restaurantModel' => $restaurantModel
        ]);
    }
    public function users(): void
    {
        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'admin'
        ) {
            header('Location: /login', true, 303);
            exit;
        }
        global $PDO;
        try 
        {
            $userModel = new User($PDO);
            $users = $userModel->getAllUser();
        } catch(PDOException $e){
            error_log($e->getMessage());
            http_response_code(500);
            exit('Không thể tải danh sách tài khoản.');
        }
        $this->sendPage('admin/account-management', [
            'users' => $users
        ]);
    }
    public function updateUserStatus(): void
    {
        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'admin'
        ) {
            header('Location: /login', true, 303);
            exit;
        }
        verifyCsrfToken();
        $userId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
        $status = $_POST['status'] ?? '';
        if ($userId === (int) $_SESSION['user_id']) {
            $_SESSION['admin_message'] = 'Bạn không thể tự khóa tài khoản của mình.';
            header('Location: /admin/account-management', true, 303);
            exit;
        }
        global $PDO;
        try 
        {
            $userModel = new User($PDO);
            $user = $userModel->findById($userId);
            if(!$user) $_SESSION['admin_message'] = 'Không tìm thấy tài khoản.';
            elseif ($user['role'] === 'admin')
                $_SESSION['admin_message'] = 'Không thể khóa tài khoản quản trị viên khác.';
            else {
                $result = $userModel->updateUserStatus($userId, $status);
                $_SESSION['admin_message'] = $result
                ? 'Cập nhật trạng thái tài khoản thành công.'
                : 'Cập nhật trạng thái tài khoản thất bại.';
            }
        }
        catch (PDOException $e){
            error_log($e->getMessage());
            $_SESSION['admin_message'] = 'Đã xảy ra lỗi khi cập nhật tài khoản.';
        }
        header('Location: /admin/account-management', true, 303);
        exit;
    }
}