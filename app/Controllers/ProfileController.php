<?php
namespace App\Controllers;
use App\Models\User;
use App\Models\Booking;
use App\Models\Review;
class ProfileController extends Controller
{
    public function index(): void
    {
        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'customer'
        ) {
            header('Location: /login', true, 303);
            exit;
        }
        global $PDO;
        $userId = (int) $_SESSION['user_id'];
        $userModel = new User($PDO);
        $user = $userModel->findById($userId);

        if(!$user){
            http_response_code(404);
            exit('Không tìm thấy tài khoản');
        }
        $bookingModel = new Booking($PDO);
        $bookings = $bookingModel->findByCustomer($userId);

        $reviewModel = new Review($PDO);
        $reviews = $reviewModel->findByCustomer($userId);
        $this->sendPage('profile', [
            'user' => $user,
            'bookings' => $bookings,
            'reviews' => $reviews,
            'bookingModel' => $bookingModel,
            'reviewModel' => $reviewModel,
            'csrfToken' => $_SESSION['csrf_token']
        ]);
    }
    public function edit(): void
    {
        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'customer'
        ) {
            header('Location: /login', true, 303);
            exit;
        }
        global $PDO;
        $userModel = new User($PDO);
        $user = $userModel->findById((int) $_SESSION['user_id']);
        if (!$user) {
            http_response_code(404);
            exit('Không tìm thấy tài khoản');
        }
        $oldInput = $_SESSION['profile_old_input'] ?? [];
        unset($_SESSION['profile_old_input']);
        $message = $_SESSION['profile_message'] ?? null;
        unset($_SESSION['profile_message']);
        $this->sendPage('profile-edit', [
            'user' => $user,
            'oldInput' => $oldInput,
            'message' => $message,
            'csrfToken' => $_SESSION['csrf_token']
        ]);
    }
    public function update(): void
    {
        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'customer'
        ) {
            header('Location: /login', true, 303);
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /profile/edit', true, 303);
            exit;
        }
        if (
            !isset($_POST['csrf_token'], $_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
        ) {
            http_response_code(403);
            exit('Yêu cầu không hợp lệ (CSRF)');
        }
        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $_SESSION['profile_old_input'] = [
            'full_name' => $fullName,
            'email' => $email,
            'phone' => $phone
        ];
        if ($fullName === '' || mb_strlen($fullName) > 100) {
            $_SESSION['profile_message'] = [
                'type' => 'danger',
                'text' => 'Họ tên không được để trống và tối đa 100 ký tự.'
            ];
            header('Location: /profile/edit', true, 303);
            exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['profile_message'] = [
                'type' => 'danger',
                'text' => 'Địa chỉ email không hợp lệ.'
            ];

            header('Location: /profile/edit', true, 303);
            exit;
        }
        global $PDO;
        $userId = (int) $_SESSION['user_id'];
        $userModel = new User($PDO);
        if ($userModel->emailExists($email, $userId)) {
            $_SESSION['profile_message'] = [
                'type' => 'danger',
                'text' => 'Email này đã được sử dụng bởi tài khoản khác.'
            ];
            header('Location: /profile/edit', true, 303);
            exit;
        }
        if ($userModel->updateUser($userId, $fullName, $phone, $email)) {
            unset($_SESSION['profile_old_input']);
            $_SESSION['profile_message'] = [
                'type' => 'success',
                'text' => 'Cập nhật thông tin cá nhân thành công!'
            ];
            header('Location: /profile', true, 303);
            exit;
        }
        $_SESSION['profile_message'] = [
            'type' => 'danger',
            'text' => 'Không thể cập nhật thông tin. Vui lòng thử lại.'
        ];
        header('Location: /profile/edit', true, 303);
        exit;
    }
}