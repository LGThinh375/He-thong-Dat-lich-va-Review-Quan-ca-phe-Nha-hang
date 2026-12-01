<?php
namespace App\Controllers;
use App\Models\User;
use PDOException;
class OwnerRegisterController extends Controller
{
    public function index(): void
    {
        if (($_SESSION['role'] ?? '') === 'owner') {
            header('Location: /owner/', true, 303);
            exit;
        }
        $this->sendPage('owner-register', [
            'error' => [],
            'full_name' => '',
            'email' => '',
            'phone' => ''
        ]);
    }

    public function register(): void
    {   
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }
        global $PDO;

        $user = new User($PDO);
        $error = [];
        $full_name = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        verifyCsrfToken();
        if ($full_name === '') {
            $error['full_name'] = 'Vui lòng nhập họ tên.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error['email'] = 'Email không hợp lệ.';
        }
        if ($phone === '') {
            $error['phone'] = 'Vui lòng nhập số điện thoại.';
        } elseif (!preg_match('/^[0-9]{10,11}$/', $phone)) {
            $error['phone'] = 'Số điện thoại phải gồm 10–11 chữ số.';
        }
        if (!is_string($password) || strlen($password) < 8) {
            $error['password'] = 'Mật khẩu phải có ít nhất 8 ký tự.';
        }
        if (!is_string($confirmPassword) || $password !== $confirmPassword) {
            $error['confirm_password'] = 'Mật khẩu xác nhận không khớp.';
        }

        if (empty($error)) {
            if ($user->findByEmail($email) !== false) {
                $error['email'] = 'Email này đã được sử dụng.';
            } else {
                try {
                    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                    $user->createOwner($full_name, $email, $phone, $passwordHash);
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    header('Location: /login?registered=owner', true, 303);
                    exit;
                } catch (PDOException $e) {
                    error_log($e->getMessage());
                    $error['general'] = 'Không thể tạo tài khoản chủ quán. Vui lòng thử lại.';
                }
            }
        }

        $this->sendPage('owner-register', [
            'error' => $error,
            'full_name' => $full_name,
            'email' => $email,
            'phone' => $phone
        ]);
    }
}
