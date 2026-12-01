<?php
namespace App\Controllers;
use App\Models\Restaurant;
use App\Models\Review;
use PDOException;
use Throwable;
class RestaurantController extends Controller
{
    public function allPlaces(): void
    {
        // Lấy tham số tìm kiếm từ URL
        $q = trim((string) ($_GET['q'] ?? ''));
        $type = trim((string) ($_GET['type'] ?? ''));
        $area = trim((string) ($_GET['area'] ?? ''));
        $muc = trim((string) ($_GET['muc'] ?? ''));
        $restaurants = [];
        $dbError = false;
        global $PDO;
        try {
            $restaurantModel = new Restaurant($PDO);
            $restaurants = $restaurantModel->searchRestaurants(
                $q,
                $type,
                $area,
                $muc
            );
        } catch (Throwable $e) {
            $dbError = true;
            error_log(
                'All restaurants page error: ' . $e->getMessage()
            );
        }
        // Truyền dữ liệu sang View
        $this->sendPage('allplaces', [
            'q' => $q,
            'type' => $type,
            'area' => $area,
            'muc' => $muc,
            'restaurants' => $restaurants,
            'dbError' => $dbError
        ]);
    }
    public function detail(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            http_response_code(404);
            exit('Không tìm thấy địa điểm.');
        }
        global $PDO;
        $restaurantModel = new Restaurant($PDO);
        $restaurant = $restaurantModel->findById($id);
        if (!$restaurant || $restaurant['restaurant_status'] !== 'active') {
            http_response_code(404);
            exit('Địa điểm không tồn tại hoặc hiện không được hiển thị.');
        }

        $reviewModel = new Review($PDO);
        $notice = $_SESSION['restaurant_notice'] ?? null;
        unset($_SESSION['restaurant_notice']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'review') {
            if (($_SESSION['role'] ?? '') !== 'customer' || empty($_SESSION['user_id'])) {
                $_SESSION['restaurant_notice'] = ['type' => 'warning', 'message' => 'Vui lòng đăng nhập bằng tài khoản khách hàng để gửi đánh giá.'];
                header('Location: /login', true, 303);
                exit;
            }

            $token = $_POST['csrf_token'] ?? '';
            if (!is_string($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
                $notice = ['type' => 'danger', 'message' => 'Phiên gửi biểu mẫu không hợp lệ. Vui lòng tải lại trang.'];
            } else {
                $rating = filter_var($_POST['rating'] ?? null, FILTER_VALIDATE_INT);
                $comment = trim((string)($_POST['comment'] ?? ''));
                if (!$rating || $rating < 1 || $rating > 5) {
                    $notice = ['type' => 'danger', 'message' => 'Vui lòng chọn số sao từ 1 đến 5.'];
                } elseif ($comment === '' || mb_strlen($comment) < 5) {
                    $notice = ['type' => 'danger', 'message' => 'Nội dung đánh giá cần có ít nhất 5 ký tự.'];
                } else {
                    try {
                        $reviewModel->create((int)$_SESSION['user_id'], $id, null, $rating, $comment);
                        $_SESSION['restaurant_notice'] = ['type' => 'success', 'message' => 'Đánh giá của bạn đã được gửi thành công.'];
                        header('Location: /restaurant?id=' . $id . '#danh-gia', true, 303);
                        exit;
                    } catch (PDOException $exception) {
                        error_log('Create restaurant review failed: ' . $exception->getMessage());
                        $notice = ['type' => 'warning', 'message' => 'Bạn có thể đã đánh giá địa điểm này trước đó hoặc hệ thống chưa thể lưu đánh giá.'];
                    }
                }
            }
        }

        $images = $restaurantModel->getImagesByRestaurant($id);
        $menuItems = $restaurantModel->getMenuByRestaurant($id);
        $reviews = $reviewModel->getByRestaurant($id);
        $myReview = !empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'customer'
            ? $reviewModel->findByCustomerAndRestaurant((int) $_SESSION['user_id'], $id)
            : false;
        $averageRating = 0.0;
        if ($reviews) {
            $averageRating = array_sum(array_map(static fn($review) => (int)$review['rating'], $reviews)) / count($reviews);
        }
        $coverImage = trim((string)($restaurant['cover_image'] ?? ''));
        if ($coverImage === '' && !empty($images)) {
            $coverImage = $images[0]['image_path'];
        }
        if ($coverImage === '') {
            $coverImage = $restaurant['restaurant_type'] === 'cafe'
                ? 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=1400&q=85'
                : 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1400&q=85';
        }
        $this->sendPage('restaurant/detail', [
            'restaurant' => $restaurant,
            'images' => $images,
            'menuItems' => $menuItems,
            'reviews' => $reviews,
            'myReview' => $myReview,
            'averageRating' => $averageRating,
            'coverImage' => $coverImage,
            'notice' => $notice
        ]);
    }
}
