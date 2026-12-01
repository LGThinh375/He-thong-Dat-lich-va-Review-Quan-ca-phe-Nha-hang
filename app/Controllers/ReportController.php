<?php
namespace App\Controllers;
use App\Models\Report;
use PDOException;
class ReportController extends Controller
{
    private function requireAdmin(): void
    {
        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'admin'
        ) {
            header('Location: /login', true, 303);
            exit;
        }
    }
    public function index(): void
    {
        $this->requireAdmin();
        global $PDO;
        try {
            $reportModel = new Report($PDO);
            $reports = $reportModel->getAllReport();
            $this->sendPage('admin/reports', [
                'reports' => $reports
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            exit('Không thể tải danh sách báo cáo.');
        }
    }
    public function show(): void
    {
        $this->requireAdmin();
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            http_response_code(400);
            exit('Mã báo cáo không hợp lệ.');
        }
        global $PDO;
        try {
            $reportModel = new Report($PDO);
            $report = $reportModel->findById($id);
            if (!$report) {
                http_response_code(404);
                exit('Không tìm thấy báo cáo.');
            }
            $this->sendPage('admin/report-detail', [
                'report' => $report
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            exit('Không thể tải chi tiết báo cáo.');
        }
    }
    public function approve(): void
    {  
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }
        verifyCsrfToken();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            $_SESSION['admin_message'] = 'Mã báo cáo không hợp lệ.';
            header('Location: /admin/reports', true, 303);
            exit;
        }
        global $PDO;
        try {
            $reportModel = new Report($PDO);
            $result = $reportModel->approve($id);
            $_SESSION['admin_message'] = $result
                ? 'Duyệt báo cáo thành công.'
                : 'Không thể duyệt báo cáo. Báo cáo có thể đã được xử lý.';
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['admin_message'] = 'Đã xảy ra lỗi khi duyệt báo cáo.';
        }
        header('Location: /admin/reports', true, 303);
        exit;
    }

    public function reject(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }
        verifyCsrfToken();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            $_SESSION['admin_message'] = 'Mã báo cáo không hợp lệ.';
            header('Location: /admin/reports', true, 303);
            exit;
        }
        global $PDO;
        try {
            $reportModel = new Report($PDO);
            $result = $reportModel->reject($id);
            $_SESSION['admin_message'] = $result
                ? 'Từ chối báo cáo thành công.'
                : 'Không thể từ chối báo cáo. Báo cáo có thể đã được xử lý.';
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['admin_message'] = 'Đã xảy ra lỗi khi từ chối báo cáo.';
        }
        header('Location: /admin/reports', true, 303);
        exit;
    }
    public function store(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login', true, 303);
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }
        verifyCsrfToken();
        $reviewId = filter_input(
            INPUT_POST,
            'review_id',
            FILTER_VALIDATE_INT
        );
        $restaurantId = filter_input(
            INPUT_POST,
            'restaurant_id',
            FILTER_VALIDATE_INT
        );
        $reviewId = $reviewId !== false && $reviewId !== null
            ? $reviewId
            : null;
        $restaurantId = $restaurantId !== false && $restaurantId !== null
            ? $restaurantId
            : null;
        $reason = trim($_POST['reason'] ?? '');
        $description = trim($_POST['description'] ?? '');
        if (
            ($reviewId === null && $restaurantId === null) ||
            ($reviewId !== null && $restaurantId !== null) ||
            ($reviewId !== null && $reviewId <= 0) ||
            ($restaurantId !== null && $restaurantId <= 0) ||
            $reason === ''
        ) {
            $_SESSION['report_message'] = 'Thông tin báo cáo không hợp lệ.';
            header('Location: /allplaces', true, 303);
            exit;
        }
        global $PDO;
        try {
            $reportModel = new Report($PDO);
            $result = $reportModel->create(
                (int) $_SESSION['user_id'],
                $reviewId,
                $restaurantId,
                $reason,
                $description !== '' ? $description : null
            );
            $_SESSION['report_message'] = $result
                ? 'Gửi báo cáo thành công. Cảm ơn bạn đã phản hồi.'
                : 'Không thể gửi báo cáo.';

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['report_message'] = 'Đã xảy ra lỗi khi gửi báo cáo.';
        }
        header('Location: /allplaces', true, 303);
        exit;
    }
}