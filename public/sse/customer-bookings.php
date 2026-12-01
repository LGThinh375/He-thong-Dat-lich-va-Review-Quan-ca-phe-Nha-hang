<?php
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
if (
    !isset($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'customer'
) {
    http_response_code(403);
    exit;
}
$customerId = (int) $_SESSION['user_id'];
session_write_close();
set_time_limit(0);
ignore_user_abort(false);
header('Content-Type: text/event-stream; charset=utf-8');
header('Cache-Control: no-cache, no-store');
header('X-Accel-Buffering: no');

try {
    // Lấy mốc thời gian khi Customer bắt đầu kết nối.
    $lastCheck = new DateTimeImmutable('now');
    $startTime = time();
    while (!connection_aborted() && time() - $startTime < 25) {
        $sql = "
            SELECT
                b.id,
                b.booking_status,
                b.updated_at,
                r.name AS restaurant_name,
                CASE
                    WHEN POSITION(
                        '[[CANCEL_APPROVED]]'
                        IN COALESCE(b.owner_note, '')
                    ) > 0 THEN 'cancel_approved'

                    WHEN POSITION(
                        '[[CANCEL_REJECTED]]'
                        IN COALESCE(b.owner_note, '')
                    ) > 0 THEN 'cancel_rejected'

                    WHEN b.booking_status = 'confirmed'
                        THEN 'booking_confirmed'

                    WHEN b.booking_status = 'rejected'
                        THEN 'booking_rejected'
                END AS event_type
            FROM bookings b
            JOIN restaurants r ON r.id = b.restaurant_id
            WHERE b.customer_id = :customer_id
                AND b.updated_at > :last_check
                AND (
                    b.booking_status IN ('confirmed', 'rejected', 'cancelled')
                    OR POSITION(
                        '[[CANCEL_REJECTED]]'
                        IN COALESCE(b.owner_note, '')
                    ) > 0
                )
            ORDER BY b.updated_at ASC
        ";
        $statement = $PDO->prepare($sql);
        $statement->execute([
            'customer_id' => $customerId,
            'last_check' => $lastCheck->format('Y-m-d H:i:s.uP')
        ]);
        $bookings = $statement->fetchAll(PDO::FETCH_ASSOC);
        foreach ($bookings as $booking) {
            switch ($booking['event_type']) {
                case 'cancel_approved':
                    $message = 'Nhà hàng ' . $booking['restaurant_name']
                        . ' đã đồng ý hủy đặt bàn của bạn.';
                    break;
                case 'cancel_rejected':
                    $message = 'Nhà hàng ' . $booking['restaurant_name']
                        . ' đã từ chối yêu cầu hủy. Đặt bàn vẫn được giữ.';
                    break;
                case 'booking_confirmed':
                    $message = 'Nhà hàng ' . $booking['restaurant_name']
                        . ' đã xác nhận đặt bàn của bạn.';
                    break;
                case 'booking_rejected':
                    $message = 'Nhà hàng ' . $booking['restaurant_name']
                        . ' đã từ chối yêu cầu đặt bàn của bạn.';
                    break;
                default:
                    continue;
            }
            $data = [
                'booking_id' => (int) $booking['id'],
                'status' => $booking['booking_status'],
                'restaurant_name' => $booking['restaurant_name'],
                'message' => $message,
                'event_type' => $booking['event_type']
            ];
            echo "event: booking_status_updated\n";
            echo 'data: ' . json_encode(
                $data,
                JSON_UNESCAPED_UNICODE
            ) . "\n\n";
            @ob_flush();
            flush();
        }
        // Cập nhật mốc kiểm tra.
        $lastCheck = new DateTimeImmutable('now');
        echo ": heartbeat\n\n";
        @ob_flush();
        flush();
        sleep(2);
    }
} catch (Throwable $e) {
    error_log('Customer SSE error: ' . $e->getMessage());
}
