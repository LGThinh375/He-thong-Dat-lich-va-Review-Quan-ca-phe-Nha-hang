<?php
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit;
}
$role = $_SESSION['role'] ?? '';
$userId = (int) $_SESSION['user_id'];
if (!in_array($role, ['admin', 'owner'], true)) {
    http_response_code(403);
    exit;
}
//Phân quyền truy vấn
$whereRole = '';
$params = [];
if ($role === 'owner') {
    $whereRole = ' AND r.owner_id = :user_id';
    $params['user_id'] = $userId;
}
// Giải phóng session
session_write_close();
// 3. SSE headers
header('Content-Type: text/event-stream; charset=utf-8');
header('Cache-Control: no-cache, no-transform');
header('X-Accel-Buffering: no');
set_time_limit(35);
while (ob_get_level() > 0) {
    ob_end_clean();
}
ob_implicit_flush(true);
try {
    //Lấy ID booking cuối cùng
    $lastEventId = $_SERVER['HTTP_LAST_EVENT_ID'] ?? '';
    if ($lastEventId !== '' && ctype_digit($lastEventId)) {
        $lastId = (int) $lastEventId;
    } else {
        $sqlMax = '
            SELECT COALESCE(MAX(b.id), 0)
            FROM bookings b
            INNER JOIN restaurants r ON r.id = b.restaurant_id
            WHERE 1 = 1
            ' . $whereRole;

        $statement = $PDO->prepare($sqlMax);
        $statement->execute($params);

        $lastId = (int) $statement->fetchColumn();
    }
    echo "retry: 3000\n\n";
    flush();
    //Truy vấn booking mới
    $sql = '
        SELECT
            b.id,
            b.booking_time,
            b.party_size,
            b.booking_status,
            b.note,
            u.full_name AS customer_name,
            r.name AS restaurant_name
        FROM bookings b
        INNER JOIN restaurants r ON r.id = b.restaurant_id
        INNER JOIN users u ON u.id = b.customer_id
        WHERE b.id > :last_id
        ' . $whereRole . '
        ORDER BY b.id ASC
    ';
    $statement = $PDO->prepare($sql);
    // Truy vấn các yêu cầu hủy đặt bàn của Customer.
    $cancelSql = '
        SELECT
            b.id,
            b.booking_time,
            b.party_size,
            b.booking_status,
            b.owner_note,
            u.full_name AS customer_name,
            r.name AS restaurant_name
        FROM bookings b
        INNER JOIN restaurants r ON r.id = b.restaurant_id
        INNER JOIN users u ON u.id = b.customer_id
        WHERE b.booking_status = :booking_status
        AND POSITION(
            :cancel_marker IN COALESCE(b.owner_note, \'\')
        ) > 0
        ' . $whereRole . '
        ORDER BY b.updated_at ASC
    ';

    $cancelStatement = $PDO->prepare($cancelSql);

    // Ghi nhớ yêu cầu hủy đã gửi trong kết nối hiện tại.
    $sentCancelRequests = [];
    $startTime = time();
    $lastHeartbeat = time();
    //Theo dõi booking trong 25 giây
    while (
        !connection_aborted() &&
        (time() - $startTime) < 25
    ) {
        $queryParams = $params;
        $queryParams['last_id'] = $lastId;
        $statement->execute($queryParams);
        $bookings = $statement->fetchAll(PDO::FETCH_ASSOC);
        foreach ($bookings as $booking) {
            $lastId = (int) $booking['id'];
            echo "id: {$lastId}\n";
            echo "event: booking_created\n";
            echo 'data: ' . json_encode(
                $booking,
                JSON_UNESCAPED_UNICODE |
                JSON_UNESCAPED_SLASHES
            ) . "\n\n";
            flush();
        }
        // Kiểm tra yêu cầu hủy đặt bàn mới.
        $cancelParams = $params;
        $cancelParams['booking_status'] = 'confirmed';
        $cancelParams['cancel_marker'] = '[[CANCEL_REQUESTED]]';

        $cancelStatement->execute($cancelParams);

        $cancelRequests = $cancelStatement->fetchAll(PDO::FETCH_ASSOC);

        foreach ($cancelRequests as $booking) {

            $bookingId = (int) $booking['id'];

            // Tránh gửi lặp lại trong cùng kết nối SSE.
            if (isset($sentCancelRequests[$bookingId])) {
                continue;
            }

            $sentCancelRequests[$bookingId] = true;

            $data = [
                'booking_id' => $bookingId,
                'customer_name' => $booking['customer_name'],
                'restaurant_name' => $booking['restaurant_name'],
                'booking_time' => $booking['booking_time'],
                'party_size' => (int) $booking['party_size'],
                'message' => $booking['customer_name']
                    . ' đã yêu cầu hủy đặt bàn tại '
                    . $booking['restaurant_name'] . '.'
            ];

            echo "event: booking_cancel_requested\n";
            echo 'data: ' . json_encode(
                $data,
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            ) . "\n\n";

            flush();
        }
        // Heartbeat mỗi 10 giây
        if (time() - $lastHeartbeat >= 10) {
            echo ": heartbeat\n\n";
            flush();
            $lastHeartbeat = time();
        }
        sleep(2);
    }
} catch (Throwable $e) {
    error_log('SSE booking error: ' . $e->getMessage());
}
