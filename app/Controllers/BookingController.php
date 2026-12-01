<?php
namespace App\Controllers;
use App\Models\Booking;
use App\Models\Restaurant;
use Throwable;
use DateTimeZone;
use DateTimeImmutable;
class BookingController extends Controller
{
    function create(): void
    {
        global $PDO;
        if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'customer') {
            header('Location: /login', true, 303);
            exit;
        }
        $restaurantId = filter_input(INPUT_GET, 'restaurant_id', FILTER_VALIDATE_INT);
        try {
            $restaurantModel = new Restaurant($PDO);
            $restaurant = $restaurantModel->findById($restaurantId);
            if (!$restaurant || $restaurant['restaurant_status'] !== 'active'
            ) {
                http_response_code(404);
                echo 'Không tìm thấy nhà hàng hoặc nhà hàng không hoạt động.';
                return;
            }
            $this->sendPage('booking/create', [
                'restaurant' => $restaurant,
                'errors' => [],
                'old' => [],
                'csrfToken' => $_SESSION['csrf_token']
            ]);
        } catch (Throwable $e) {
            error_log('Booking create error: ' . $e->getMessage());
            http_response_code(500);
            echo 'Không thể tải biểu mẫu đặt bàn.';
        }
    }
    public function store(): void
    {
        global $PDO;
        if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'customer') 
        {
            header('Location: /login', true, 303);
            exit;
        }
        verifyCsrfToken();
        $restaurantId = filter_input(INPUT_POST, 'restaurant_id', FILTER_VALIDATE_INT);
        $bookingTimeInput = trim($_POST['booking_time'] ?? '');
        $partySize = filter_input(INPUT_POST, 'party_size', FILTER_VALIDATE_INT);
        $note = trim($_POST['note'] ?? '');
        $old = [
            'booking_time' => $bookingTimeInput,
            'party_size' => $_POST['party_size'] ?? '',
            'note' => $note
        ];
        $errors = [];
        try {
            $restaurantModel = new Restaurant($PDO);
            $restaurant = $restaurantId ? $restaurantModel->findById($restaurantId) : false;
            if (!$restaurant || $restaurant['restaurant_status'] !== 'active') 
            {
                $errors[] = 'Nhà hàng không tồn tại hoặc không hoạt động.';
            }
            if (
                $partySize === false || $partySize < 1 || $partySize > 50
            ) {
                $errors[] = 'Số lượng khách phải từ 1 đến 50 người.';
            }

            if (mb_strlen($note, 'UTF-8') > 1000) {
                $errors[] = 'Ghi chú không được vượt quá 1000 ký tự.';
            }
            $timezone = new DateTimeZone('Asia/Ho_Chi_Minh');
            $bookingTime = DateTimeImmutable::createFromFormat(
                '!Y-m-d\TH:i',
                $bookingTimeInput,
                $timezone
            );
            $dateErrors = DateTimeImmutable::getLastErrors();
            if (
                !$bookingTime ||
                ($dateErrors !== false &&
                    ($dateErrors['warning_count'] > 0 ||
                     $dateErrors['error_count'] > 0))
            ) {
                $errors[] = 'Ngày giờ đặt bàn không hợp lệ.';
            } elseif (
                $bookingTime <= new DateTimeImmutable('now', $timezone)
            ) {
                $errors[] = 'Thời gian đặt bàn phải ở trong tương lai.';
            }
            if ($errors) {
                if (!$restaurant) {
                    header('Location: /allplaces', true, 303);
                    exit;
                }

                $this->sendPage('booking/create', [
                    'restaurant' => $restaurant,
                    'errors' => $errors,
                    'old' => $old,
                    'csrfToken' => $_SESSION['csrf_token']
                ]);
                return;
            }
            $bookingModel = new Booking($PDO);
            $success = $bookingModel->create(
                (int) $_SESSION['user_id'],
                (int) $restaurantId,
                $bookingTime->format('Y-m-d H:i:sP'),
                (int) $partySize,
                $note !== '' ? $note : null
            );
            if (!$success) {
                throw new \RuntimeException('Không thể lưu yêu cầu đặt bàn.');
            }

            $_SESSION['booking_success'] = 'Yêu cầu đặt bàn đã được gửi. Vui lòng chờ nhà hàng xác nhận.';
            header('Location: /profile', true, 303);
            exit;
        } catch (Throwable $e) {
            error_log('Booking store error: ' . $e->getMessage());
            if (!empty($restaurant)) {
                $this->sendPage('booking/create', [
                    'restaurant' => $restaurant,
                    'errors' => ['Đã xảy ra lỗi khi gửi yêu cầu. Vui lòng thử lại.'],
                    'old' => $old,
                    'csrfToken' => $_SESSION['csrf_token']
                ]);
                return;
            }
            http_response_code(500);
            echo 'Không thể xử lý yêu cầu đặt bàn.';
        }
    }
    public function ownerBookings(): void
    {
        global $PDO;
        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'owner'
        ) {
            header('Location: /login', true, 303);
            exit;
        }
        try {
            $bookingModel = new Booking($PDO);
            $bookings = $bookingModel->getBookingsByOwner(
                (int) $_SESSION['user_id']
            );
            $this->sendPage('owner/bookings', [
                'bookings' => $bookings,
                'bookingModel' => $bookingModel,
                'csrfToken' => $_SESSION['csrf_token']
            ]);
        } catch (Throwable $e) {
            error_log('Owner bookings error: ' . $e->getMessage());
            http_response_code(500);
            echo 'Không thể tải danh sách đặt bàn.';
        }
    } 
    public function updateStatus(): void
    {
        global $PDO;
        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'owner'
        ) {
            header('Location: /login', true, 303);
            exit;
        }
        verifyCsrfToken();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /owner/bookings', true, 303);
            exit;
        }
        $bookingId = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT);
        $newStatus = $_POST['booking_status'] ?? '';
        if (!$bookingId || $bookingId <= 0) {
            $_SESSION['booking_error'] = 'Mã đặt bàn không hợp lệ.';
            header('Location: /owner/bookings', true, 303);
            exit;
        }
        try {
            $bookingModel = new Booking($PDO);
            $success = $bookingModel->updateStatusByOwner(
                (int) $bookingId,
                (int) $_SESSION['user_id'],
                $newStatus
            );
            if ($success) {
                $_SESSION['booking_success'] =
                    $newStatus === 'confirmed'
                    ? 'Đã xác nhận yêu cầu đặt bàn.'
                    : 'Đã từ chối yêu cầu đặt bàn.';
            } else {
                $_SESSION['booking_error'] =
                    'Không thể cập nhật. Yêu cầu có thể đã được xử lý hoặc không thuộc nhà hàng của bạn.';
            }
        } catch (Throwable $e) {
            error_log('Booking status error: ' . $e->getMessage());
            $_SESSION['booking_error'] = 'Đã xảy ra lỗi khi cập nhật trạng thái.';
        }
        header('Location: /owner/bookings', true, 303);
        exit;
    }  
    public function cancel(): void
    {
        global $PDO;
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }
        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'customer'
        ) {
            header('Location: /login', true, 303);
            exit;
        }
        verifyCsrfToken();
        $bookingId = filter_input(
            INPUT_POST,
            'booking_id',
            FILTER_VALIDATE_INT
        );
        if (!$bookingId || $bookingId <= 0) {
            $_SESSION['booking_error'] = 'Lượt đặt bàn không hợp lệ.';
            header('Location: /profile#dat-lich', true, 303);
            exit;
        }
        try {
            $bookingModel = new Booking($PDO);
            $result = $bookingModel->requestCancelByCustomer(
                (int) $bookingId,
                (int) $_SESSION['user_id']
            );
            if ($result) {
                $_SESSION['booking_success'] =
                    'Yêu cầu hủy đặt bàn đã được gửi.';
            } else {
                $_SESSION['booking_error'] =
                    'Không thể hủy hoặc gửi yêu cầu hủy. Có thể lượt đặt bàn đã được xử lý, đã qua thời gian đặt hoặc không thuộc tài khoản của bạn.';
            }
        } catch (Throwable $e) {
            error_log('Booking cancel error: ' . $e->getMessage());
            $_SESSION['booking_error'] =
                'Đã xảy ra lỗi khi gửi yêu cầu hủy.';
        }
        header('Location: /profile#dat-lich', true, 303);
        exit;
    }
    public function approveCancel(): void
    {
        global $PDO;
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }
        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'owner'
        ) {
            header('Location: /login', true, 303);
            exit;
        }
        verifyCsrfToken();
        $bookingId = filter_input(
            INPUT_POST,
            'booking_id',
            FILTER_VALIDATE_INT
        );
        if (!$bookingId || $bookingId <= 0) {
            $_SESSION['booking_error'] = 'Mã đặt bàn không hợp lệ.';
            header('Location: /owner/bookings', true, 303);
            exit;
        }
        try {
            $bookingModel = new Booking($PDO);
            $result = $bookingModel->approveCancelRequest(
                (int) $bookingId,
                (int) $_SESSION['user_id']
            );
            if ($result) {
                $_SESSION['booking_success'] =
                    'Đã đồng ý yêu cầu hủy đặt bàn.';
            } else {
                $_SESSION['booking_error'] =
                    'Không thể xử lý yêu cầu hủy này.';
            }
        } catch (Throwable $e) {
            error_log('Approve cancel error: ' . $e->getMessage());
            $_SESSION['booking_error'] =
                'Đã xảy ra lỗi khi đồng ý hủy đặt bàn.';
        }
        header('Location: /owner/bookings', true, 303);
        exit;
    }
    public function rejectCancel(): void
    {
        global $PDO;
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }
        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'owner'
        ) {
            header('Location: /login', true, 303);
            exit;
        }
        verifyCsrfToken();
        $bookingId = filter_input(
            INPUT_POST,
            'booking_id',
            FILTER_VALIDATE_INT
        );
        if (!$bookingId || $bookingId <= 0) {
            $_SESSION['booking_error'] = 'Mã đặt bàn không hợp lệ.';
            header('Location: /owner/bookings', true, 303);
            exit;
        }
        try {
            $bookingModel = new Booking($PDO);
            $result = $bookingModel->rejectCancelRequest(
                (int) $bookingId,
                (int) $_SESSION['user_id']
            );
            if ($result) {
                $_SESSION['booking_success'] =
                    'Đã từ chối yêu cầu hủy. Đặt bàn vẫn được xác nhận.';
            } else {
                $_SESSION['booking_error'] =
                    'Không thể xử lý yêu cầu hủy này.';
            }
        } catch (Throwable $e) {
            error_log('Reject cancel error: ' . $e->getMessage());
            $_SESSION['booking_error'] =
                'Đã xảy ra lỗi khi từ chối yêu cầu hủy.';
        }
        header('Location: /owner/bookings', true, 303);
        exit;
    }
}