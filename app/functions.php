<?php
function e($value): string
{
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}
function verifyCsrfToken(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (
        empty($_SESSION['csrf_token']) ||
        empty($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        exit('Yêu cầu không hợp lệ. CSRF token không chính xác.');
    }
}
function redirect(string $url): void
{
    header('Location: ' . $url, true, 303);
    exit;
}
function formatTime(?string $time): string
{
    return $time ? substr($time, 0, 5) : '';
}

function restaurantTypeLabel(string $type): string
{
    return match ($type) {
        'cafe' => 'Quán cà phê',
        'restaurant' => 'Nhà hàng',
        default => 'Địa điểm ăn uống',
    };
}