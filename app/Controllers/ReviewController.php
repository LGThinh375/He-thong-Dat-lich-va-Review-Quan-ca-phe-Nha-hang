<?php
namespace App\Controllers;
use App\Models\Review;
use Throwable;
class ReviewController extends Controller
{
    private function requireCustomer(): int
    {
        if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'customer') {
            header('Location: /login', true, 303);
            exit;
        }

        return (int) $_SESSION['user_id'];
    }
    public function edit(): void
    {
        $customerId = $this->requireCustomer();
        $reviewId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$reviewId || $reviewId < 1) {
            http_response_code(404);
            exit('Không tìm thấy đánh giá.');
        }

        global $PDO;
        $reviewModel = new Review($PDO);
        $review = $reviewModel->findOwnedById($reviewId, $customerId);

        if (!$review) {
            http_response_code(404);
            exit('Đánh giá không tồn tại hoặc bạn không có quyền chỉnh sửa.');
        }
        $this->sendPage('review/edit', [
            'review' => $review,
            'csrfToken' => $_SESSION['csrf_token'],
            'errors' => []
        ]);
    }

    public function update(): void
    {
        $customerId = $this->requireCustomer();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức không được phép.');
        }
        verifyCsrfToken();
        $reviewId = filter_var($_POST['review_id'] ?? null, FILTER_VALIDATE_INT);
        $rating = filter_var($_POST['rating'] ?? null, FILTER_VALIDATE_INT);
        $comment = trim((string) ($_POST['comment'] ?? ''));

        $errors = [];
        if (!$reviewId || $reviewId < 1) {
            $errors[] = 'Đánh giá không hợp lệ.';
        }
        if ($rating === false || $rating < 1 || $rating > 5) {
            $errors[] = 'Vui lòng chọn số sao từ 1 đến 5.';
        }
        if ($comment === '' || mb_strlen($comment, 'UTF-8') < 5) {
            $errors[] = 'Nội dung đánh giá cần có ít nhất 5 ký tự.';
        } elseif (mb_strlen($comment, 'UTF-8') > 3000) {
            $errors[] = 'Nội dung đánh giá không được vượt quá 3000 ký tự.';
        }

        global $PDO;
        $reviewModel = new Review($PDO);
        $review = $reviewId
            ? $reviewModel->findOwnedById((int) $reviewId, $customerId)
            : false;

        if (!$review) {
            http_response_code(404);
            exit('Đánh giá không tồn tại hoặc bạn không có quyền chỉnh sửa.');
        }

        if ($errors) {
            $this->sendPage('review/edit', [
                'review' => array_merge($review, [
                    'rating' => $rating ?: ($review['rating'] ?? 5),
                    'comment' => $comment
                ]),
                'csrfToken' => $_SESSION['csrf_token'],
                'errors' => $errors
            ]);
            return;
        }

        try {
            $reviewModel->updateOwned(
                (int) $reviewId,
                $customerId,
                (int) $rating,
                $comment
            );

            $_SESSION['review_notice'] = [
                'type' => 'success',
                'message' => 'Đánh giá của bạn đã được cập nhật.'
            ];
            header('Location: /profile#danh-gia', true, 303);
            exit;
        } catch (Throwable $e) {
            error_log('Update review failed: ' . $e->getMessage());
            $this->sendPage('review/edit', [
                'review' => array_merge($review, [
                    'rating' => $rating,
                    'comment' => $comment
                ]),
                'csrfToken' => $_SESSION['csrf_token'],
                'errors' => ['Không thể cập nhật đánh giá lúc này. Vui lòng thử lại.']
            ]);
        }
    }
}
