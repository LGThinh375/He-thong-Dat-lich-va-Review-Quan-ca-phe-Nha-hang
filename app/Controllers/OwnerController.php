<?php
namespace App\Controllers;
use App\Models\Restaurant;
use PDOException;
class OwnerController extends Controller
{
    private function requireOwner(): int
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: /login', true, 303);
            exit;
        }
        if (($_SESSION['role'] ?? '') !== 'owner') {
            header('Location: /', true, 303);
            exit;
        }
        return (int) $_SESSION['user_id'];
    }
    private function restaurantModel(): Restaurant
    {
        global $PDO;
        return new Restaurant($PDO);
    }

    private function formDataFromPost(?array $current = null): array
    {
        $opening = trim((string) ($_POST['opening_time'] ?? ''));
        $closing = trim((string) ($_POST['closing_time'] ?? ''));

        return [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'restaurant_type' => trim((string) ($_POST['restaurant_type'] ?? 'cafe')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'address' => trim((string) ($_POST['address'] ?? '')),
            'area' => trim((string) ($_POST['area'] ?? '')),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'opening_time' => $opening,
            'closing_time' => $closing,
            'cover_image' => $current['cover_image'] ?? null,
            'restaurant_status' => trim((string) ($_POST['restaurant_status'] ?? 'draft'))
        ];
    }

    private function validateRestaurant(array $data): array
    {
        $errors = [];
        if ($data['name'] === '' || strlen($data['name']) > 180) {
            $errors[] = 'Tên quán không được để trống và tối đa 180 ký tự.';
        }
        if (!in_array($data['restaurant_type'], ['cafe', 'restaurant', 'other'], true)) {
            $errors[] = 'Vui lòng chọn loại hình quán hợp lệ.';
        }
        if ($data['address'] === '' || strlen($data['address']) > 255) {
            $errors[] = 'Địa chỉ không được để trống và tối đa 255 ký tự.';
        }
        if ($data['area'] === '' || strlen($data['area']) > 120) {
            $errors[] = 'Khu vực/tỉnh thành không được để trống và tối đa 120 ký tự.';
        }
        if (strlen($data['phone']) > 30) {
            $errors[] = 'Số điện thoại tối đa 30 ký tự.';
        }
        $timePattern = '/^(?:[01]\d|2[0-3]):[0-5]\d$/';
        if (!preg_match($timePattern, $data['opening_time'])) {
            $errors[] = 'Giờ mở cửa không hợp lệ (định dạng HH:MM).';
        }
        if (
            !preg_match($timePattern, $data['closing_time'])
            && $data['closing_time'] !== '24:00'
        ) {
            $errors[] = 'Giờ đóng cửa không hợp lệ (có thể nhập 24:00).';
        }
        if (!in_array($data['restaurant_status'], ['draft', 'active', 'hidden'], true)) {
            $errors[] = 'Trạng thái quán không hợp lệ.';
        }
        return $errors;
    }

    /**
     * Lưu ảnh vào public/uploads/restaurants. Chỉ chấp nhận ảnh raster an toàn,
     * kiểm tra MIME thực tế và giới hạn dung lượng 5 MB.
     */
    private function uploadImage(array $file, array &$errors, string $label): ?string
    {
        if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Không thể tải ' . $label . '. Vui lòng thử lại.';
            return null;
        }
        if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
            $errors[] = $label . ' không được vượt quá 5 MB.';
            return null;
        }

        $tmp = $file['tmp_name'] ?? '';
        if (!is_uploaded_file($tmp)) {
            $errors[] = 'Tệp ' . $label . ' không hợp lệ.';
            return null;
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmp);
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];
        if (!isset($extensions[$mime]) || @getimagesize($tmp) === false) {
            $errors[] = $label . ' phải là ảnh JPG, PNG hoặc WEBP.';
            return null;
        }

        $directory = dirname(__DIR__, 2) . '/public/uploads/restaurants';
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            $errors[] = 'Không thể tạo thư mục lưu ảnh.';
            return null;
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
        if (!move_uploaded_file($tmp, $directory . '/' . $filename)) {
            $errors[] = 'Không thể lưu ' . $label . '.';
            return null;
        }
        return '/uploads/restaurants/' . $filename;
    }

    private function uploadGalleryImages(int $restaurantId, int $ownerId, array &$errors): void
    {
        if (empty($_FILES['gallery_images']['name']) || !is_array($_FILES['gallery_images']['name'])) {
            return;
        }

        $model = $this->restaurantModel();
        $files = $_FILES['gallery_images'];
        foreach ($files['name'] as $index => $name) {
            if (($files['error'][$index] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $file = [
                'name' => $name,
                'type' => $files['type'][$index] ?? '',
                'tmp_name' => $files['tmp_name'][$index] ?? '',
                'error' => $files['error'][$index] ?? UPLOAD_ERR_NO_FILE,
                'size' => $files['size'][$index] ?? 0
            ];
            $path = $this->uploadImage($file, $errors, 'ảnh thư viện');
            if ($path !== null) {
                if (!$model->addImageForOwner($restaurantId, $ownerId, $path, (string) pathinfo($name, PATHINFO_FILENAME))) {
                    $this->removeLocalImage($path);
                    $errors[] = 'Không thể thêm ảnh vào thư viện quán.';
                }
            }
        }
    }

    private function removeLocalImage(?string $path): void
    {
        if (!$path || !str_starts_with($path, '/uploads/restaurants/')) {
            return;
        }
        $fullPath = dirname(__DIR__, 2) . '/public' . $path;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    private function renderRestaurantForm(array $restaurant, array $errors = [], array $images = [], bool $isEdit = false): void
    {
        $this->sendPage('owner/restaurant-form', [
            'restaurant' => $restaurant,
            'errors' => $errors,
            'images' => $images,
            'isEdit' => $isEdit,
            'csrfToken' => $_SESSION['csrf_token']
        ]);
    }

    public function dashboard(): void
    {
        $ownerId = $this->requireOwner();
        global $PDO;

        $restaurantModel = new Restaurant($PDO);
        $bookingModel = new \App\Models\Booking($PDO);
        $reviewModel = new \App\Models\Review($PDO);

        $restaurants = $restaurantModel->getByOwner($ownerId);
        $totalRestaurants = $restaurantModel->countByOwner($ownerId);
        $totalBookings = $bookingModel->countBookingsByOwner($ownerId);
        $pendingBookings = $bookingModel->countPendingBookingsByOwner($ownerId);
        $totalReviews = $reviewModel->countReviewsByOwner($ownerId);
        $averageRating = $reviewModel->getAverageRatingByOwner($ownerId);
        $recentBookings = $bookingModel->getRecentBookingsByOwner($ownerId, 5);

        $this->sendPage('owner/dashboard', [
            'restaurants' => $restaurants,
            'totalRestaurants' => $totalRestaurants,
            'totalBookings' => $totalBookings,
            'pendingBookings' => $pendingBookings,
            'totalReviews' => $totalReviews,
            'averageRating' => $averageRating,
            'recentBookings' => $recentBookings,
            'bookingModel' => $bookingModel
        ]);
    }

    public function restaurants(): void
    {
        $ownerId = $this->requireOwner();
        $restaurants = $this->restaurantModel()->getByOwner($ownerId);
        $message = $_SESSION['owner_flash'] ?? null;
        unset($_SESSION['owner_flash']);

        $this->sendPage('owner/restaurants', [
            'restaurants' => $restaurants,
            'message' => $message
        ]);
    }

    public function createRestaurant(): void
    {
        $this->requireOwner();
        $this->renderRestaurantForm([
            'id' => null,
            'name' => '',
            'restaurant_type' => 'cafe',
            'description' => '',
            'address' => '',
            'area' => '',
            'phone' => '',
            'opening_time' => '07:00',
            'closing_time' => '22:00',
            'cover_image' => null,
            'restaurant_status' => 'draft'
        ]);
    }

    public function editRestaurant(): void
    {
        $ownerId = $this->requireOwner();
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $restaurant = $id ? $this->restaurantModel()->findOwnedById((int) $id, $ownerId) : false;
        if ($restaurant === false) {
            $_SESSION['owner_flash'] = ['type' => 'danger', 'text' => 'Không tìm thấy quán hoặc bạn không có quyền chỉnh sửa.'];
            header('Location: /owner/restaurants', true, 303);
            exit;
        }
        $images = $this->restaurantModel()->getImagesByOwner((int) $id, $ownerId);
        $this->renderRestaurantForm($restaurant, [], $images, true);
    }

    public function storeRestaurant(): void
    {
        $ownerId = $this->requireOwner();

        $data = $this->formDataFromPost();
        $errors = $this->validateRestaurant($data);
        $data['cover_image'] = $this->uploadImage($_FILES['cover_image'] ?? [], $errors, 'ảnh đại diện');
        verifyCsrfToken();
        if (!empty($errors)) {
            $this->removeLocalImage($data['cover_image']);
            $data['cover_image'] = null;
            $this->renderRestaurantForm($data, $errors);
            return;
        }

        try {
            $restaurantId = $this->restaurantModel()->createForOwner($ownerId, $data);
            $this->uploadGalleryImages($restaurantId, $ownerId, $errors);
            $_SESSION['owner_flash'] = [
                'type' => empty($errors) ? 'success' : 'warning',
                'text' => empty($errors)
                    ? 'Đã thêm địa điểm mới. Bạn có thể tiếp tục cập nhật hình ảnh và thông tin.'
                    : 'Đã tạo địa điểm, nhưng một số ảnh chưa tải lên được: ' . implode(' ', $errors)
            ];
            header('Location: /owner/restaurants', true, 303);
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->removeLocalImage($data['cover_image']);
            $this->renderRestaurantForm($data, ['Không thể lưu địa điểm. Vui lòng kiểm tra dữ liệu và thử lại.']);
        }
    }

    public function updateRestaurant(): void
    {
        $ownerId = $this->requireOwner();
        verifyCsrfToken();

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        $model = $this->restaurantModel();
        $current = $id ? $model->findOwnedById((int) $id, $ownerId) : false;
        if ($current === false) {
            http_response_code(404);
            exit('Không tìm thấy địa điểm hoặc bạn không có quyền chỉnh sửa.');
        }

        $data = $this->formDataFromPost($current);
        $errors = $this->validateRestaurant($data);
        $newCover = $this->uploadImage($_FILES['cover_image'] ?? [], $errors, 'ảnh đại diện');
        if ($newCover !== null) {
            $data['cover_image'] = $newCover;
        }

        if (!empty($errors)) {
            $this->removeLocalImage($newCover);
            $data['cover_image'] = $current['cover_image'] ?? null;
            $images = $model->getImagesByOwner((int) $id, $ownerId);
            $data['id'] = (int) $id;
            $this->renderRestaurantForm($data, $errors, $images, true);
            return;
        }

        try {
            $model->updateOwned((int) $id, $ownerId, $data);
            if ($newCover !== null) {
                $this->removeLocalImage($current['cover_image'] ?? null);
            }
            $this->uploadGalleryImages((int) $id, $ownerId, $errors);
            $_SESSION['owner_flash'] = [
                'type' => empty($errors) ? 'success' : 'warning',
                'text' => empty($errors)
                    ? 'Thông tin địa điểm đã được cập nhật.'
                    : 'Thông tin đã được cập nhật, nhưng một số ảnh chưa tải lên được: ' . implode(' ', $errors)
            ];
            header('Location: /owner/restaurants', true, 303);
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->removeLocalImage($newCover);
            $images = $model->getImagesByOwner((int) $id, $ownerId);
            $data['id'] = (int) $id;
            $this->renderRestaurantForm($data, ['Không thể cập nhật địa điểm. Vui lòng thử lại.'], $images, true);
        }
    }

    public function deleteRestaurantImage(): void
    {
        $ownerId = $this->requireOwner();
        verifyCsrfToken();
        $imageId = filter_var($_POST['image_id'] ?? null, FILTER_VALIDATE_INT);
        $model = $this->restaurantModel();
        $image = $imageId ? $model->findImageOwnedById((int) $imageId, $ownerId) : false;

        if ($image && $model->deleteImageOwned((int) $imageId, $ownerId)) {
            $this->removeLocalImage($image['image_path']);
            $_SESSION['owner_flash'] = ['type' => 'success', 'text' => 'Đã xóa ảnh khỏi thư viện.'];
            header('Location: /owner/restaurants', true, 303);
            exit;
        }

        $_SESSION['owner_flash'] = ['type' => 'danger', 'text' => 'Không thể xóa ảnh này.'];
        header('Location: /owner/restaurants', true, 303);
        exit;
    }
}
