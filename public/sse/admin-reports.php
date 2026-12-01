<?php
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
if (
    !isset($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    http_response_code(403);
    exit;
}
session_write_close();
header('Content-Type: text/event-stream; charset=utf-8');
header('Cache-Control: no-cache, no-transform');
header('X-Accel-Buffering: no');
set_time_limit(35);
while (ob_get_level() > 0) {
    ob_end_clean();
}
ob_implicit_flush(true);
try {
    // Lấy ID báo cáo cuối cùng khi bắt đầu kết nối.
    $lastEventId = $_SERVER['HTTP_LAST_EVENT_ID'] ?? '';
    if ($lastEventId !== '' && ctype_digit($lastEventId)) {
        $lastId = (int) $lastEventId;
    } else {
        $lastId = (int) $PDO->query('SELECT COALESCE(MAX(id), 0) FROM reports')->fetchColumn();
    }
    echo "retry: 3000\n\n";
    flush();
    $sql = '
        SELECT
            rp.id,
            rp.reason,
            rp.created_at,
            u.full_name AS reporter_name,
            CASE
                WHEN rp.review_id IS NOT NULL THEN \'Đánh giá\'
                ELSE \'Nhà hàng\'
            END AS target_type,
            r.name AS restaurant_name
        FROM reports rp
        INNER JOIN users u ON u.id = rp.reporter_id
        LEFT JOIN reviews rv ON rv.id = rp.review_id
        LEFT JOIN restaurants r
            ON r.id = COALESCE(rp.restaurant_id, rv.restaurant_id)
        WHERE rp.id > :last_id
        ORDER BY rp.id ASC
    ';
    $statement = $PDO->prepare($sql);
    $startTime = time();
    while (
        !connection_aborted() &&
        time() - $startTime < 25
    ) {
        $statement->execute(['last_id' => $lastId]);
        $reports = $statement->fetchAll(PDO::FETCH_ASSOC);
        foreach ($reports as $report) {
            $lastId = (int) $report['id'];
            $data = [
                'report_id' => $lastId,
                'reporter_name' => $report['reporter_name'],
                'target_type' => $report['target_type'],
                'restaurant_name' => $report['restaurant_name'],
                'reason' => $report['reason'],
                'event_time' => $report['created_at'],
                'message' => $report['reporter_name']
                    . ' đã gửi báo cáo về '
                    . $report['target_type']
                    . ' tại '
                    . ($report['restaurant_name'] ?? 'đối tượng không xác định')
                    . '.'
            ];

            echo "id: {$lastId}\n";
            echo "event: report_created\n";
            echo 'data: ' . json_encode(
                $data,
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            ) . "\n\n";

            flush();
        }
        echo ": heartbeat\n\n";
        flush();
        sleep(2);
    }
} catch (Throwable $e) {
    error_log('Admin Reports SSE error: ' . $e->getMessage());
}
