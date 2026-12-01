<?php
namespace App\Controllers;
use App\Models\User;
use PDOException;
class RegisterController extends Controller
{
    public function index(): void
    {
        $this->sendPage('register', [
            'error' => [],
            'full_name' => '',
            'email' => '',
            'phone' => '',
            'csrfToken' => $_SESSION['csrf_token']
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
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        verifyCsrfToken();
        if($full_name==='') $error['full_name'] = 'Vui lòng nhập họ tên';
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

        if (!is_string($confirmPassword)
            || $password !== $confirmPassword) {
            $error['confirm_password'] = 'Mật khẩu xác nhận không khớp.';
        }
        if(empty($error)){
            if($user->findByEmail($email) !== false) $error['email'] = 'Email này đã được sử dụng.';
            else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                try{
                    $user->create($full_name, $email, $phone, $passwordHash);
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    header('Location: /login', true, 303);
                    exit;
                } catch(PDOException $e){
                    error_log($e->getMessage());
                    $error['general'] = 'Không thể tạo tài khoản, vui lòng thử lại';
                }
            }
        }
        $this->sendPage('register', [
            'error' => $error,
            'full_name' => $full_name,
            'email' => $email,
            'phone' => $phone
        ]);
    }
}