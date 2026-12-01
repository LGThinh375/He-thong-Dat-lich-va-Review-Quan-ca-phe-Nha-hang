<?php
namespace App\Controllers;
use App\Models\User;
use PDOException;
class LoginController extends Controller
{
    public function index(): void
    {
        $this->sendPage('login', [
            'error' => '',
            'email' => '',
            'csrfToken' => $_SESSION['csrf_token']
        ]);
    }
    public function login(): void
    {
        global $PDO;
        $user = new User($PDO);
        $error = '';
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $csrfToken = $_POST['csrf_token'] ?? '';

        if (
            !is_string($csrfToken) ||
            !hash_equals($_SESSION['csrf_token'], $csrfToken)
        ) {
            $error = 'Yêu cầu không hợp lệ. Vui lòng thử lại.';
        } elseif (
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            !is_string($password) ||
            $password === ''
        ) {
            $error = 'Vui lòng nhập email hợp lệ và mật khẩu.';
        }
        else {
            try {
                $account = $user->findByEmail($email);

                if (
                    $account === false ||
                    !password_verify($password, $account['password_hash'])
                ) {
                    $error = 'Email hoặc mật khẩu không chính xác.';
                } elseif (
                    strtolower((string) $account['account_status']) !== 'active'
                ) {
                    $error = 'Tài khoản hiện không thể đăng nhập.';
                } else {
                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $account['id'];
                    $_SESSION['full_name'] = $account['full_name'];
                    $_SESSION['email'] = $account['email'];
                    $_SESSION['role'] = $account['role'];
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                    switch ($account['role']) {
                        case 'admin':
                            $destination = '/admin/dashboard';
                            break;

                        case 'owner':
                            $destination = '/owner/';
                            break;

                        default:
                            $destination = '/';
                            break;
                    }
                    header('Location: ' . $destination, true, 303);
                    exit;
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $error = 'Có lỗi xảy ra. Vui lòng thử lại sau.';
            }
        }
        $this->sendPage('login', [
            'error' => $error,
            'email' => $email
        ]);
    }
    public function logout(): void
    {
        unset(
            $_SESSION['user_id'],
            $_SESSION['full_name'],
            $_SESSION['email'],
            $_SESSION['role']
        );
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
        header('Location: /', true, 303);
        exit;
    }
}