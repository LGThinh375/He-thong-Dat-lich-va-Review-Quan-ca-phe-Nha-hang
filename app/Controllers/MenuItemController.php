<?php
namespace App\Controllers;
use App\Models\MenuItem;
use App\Models\Restaurant;
class MenuItemController extends Controller
{
    private function requireOwner(): bool
    {
        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['role'] ?? '') !== 'owner'
        ) {
            header('Location: /dangnhap.php', true, 303);
            exit;
        }
        return true;
    }
    private function getOwnedRestaurant(int $restaurantId): array|false
    {
        global $PDO;
        $restaurantModel = new Restaurant($PDO);
        $restaurant = $restaurantModel->findById($restaurantId);
        if (
            !$restaurant ||
            (int)$restaurant['owner_id'] !== (int)$_SESSION['user_id']
        ) {
            return false;
        }
        return $restaurant;
    }
    public function index(): void
    {
        $this->requireOwner();
        global $PDO;
        $restaurantId = filter_input(
            INPUT_GET,
            'restaurant_id',
            FILTER_VALIDATE_INT
        );
        if (!$restaurantId || $restaurantId <= 0) {
            http_response_code(400);
            exit('Mã quán không hợp lệ.');
        }
        $restaurant = $this->getOwnedRestaurant($restaurantId);
        if (!$restaurant) {
            http_response_code(403);
            exit('Bạn không có quyền quản lý thực đơn của quán này.');
        }
        $menuModel = new MenuItem($PDO);
        $menuItems = $menuModel->getByRestaurant(
            $restaurantId,
            (int)$_SESSION['user_id']
        );
        $this->sendPage('owner/menu/allmenu', [
            'restaurant' => $restaurant,
            'menuItems' => $menuItems
        ]);
    }
    public function create(): void
    {
        $this->requireOwner();
        $restaurantId = filter_input(INPUT_GET, 'restaurant_id', FILTER_VALIDATE_INT);
        if (!$restaurantId || $restaurantId <= 0) {
            http_response_code(400);
            exit('Mã quán không hợp lệ.');
        }
        $restaurant = $this->getOwnedRestaurant($restaurantId);
        if (!$restaurant) {
            http_response_code(403);
            exit('Bạn không có quyền quản lý quán này.');
        }
        $this->sendPage('owner/menu/create', [
            'restaurant' => $restaurant
        ]);
    }
    public function store(): void
    {
        $this->requireOwner();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức không được hỗ trợ.');
        }
        verifyCsrfToken();
        global $PDO;
        $restaurantId = filter_var(
            $_POST['restaurant_id'] ?? null,
            FILTER_VALIDATE_INT
        );
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $priceInput = trim($_POST['price'] ?? '');
        $imagePath = $this->uploadMenuImage();
        $restaurant = $restaurantId
            ? $this->getOwnedRestaurant($restaurantId)
            : false;
        if (!$restaurant) {
            http_response_code(403);
            exit('Quán không hợp lệ hoặc bạn không có quyền quản lý.');
        }
        if ($name === '' || mb_strlen($name) > 160) {
            $_SESSION['menu_error'] = 'Tên món không được để trống và tối đa 160 ký tự.';
        } elseif (
            $priceInput === '' ||
            !is_numeric($priceInput) ||
            (float)$priceInput < 0
        ) {
            $_SESSION['menu_error'] = 'Giá món ăn không hợp lệ.';
        } else {
            $menuModel = new MenuItem($PDO);
            $result = $menuModel->create(
                $restaurantId,
                (int)$_SESSION['user_id'],
                $name,
                $description,
                (float)$priceInput,
                $imagePath
            );
            $_SESSION[$result ? 'menu_success' : 'menu_error'] =
                $result ? 'Thêm món ăn thành công.' : 'Không thể thêm món ăn.';
        }
        header(
            'Location: /owner/menu?restaurant_id=' . $restaurantId,
            true,
            303
        );
        exit;
    }
    public function edit(): void
    {
        $this->requireOwner();
        global $PDO;
        $menuItemId = filter_input(
            INPUT_GET,
            'id',
            FILTER_VALIDATE_INT
        );
        if (!$menuItemId || $menuItemId <= 0) {
            http_response_code(400);
            exit('Mã món ăn không hợp lệ.');
        }
        $menuModel = new MenuItem($PDO);
        $menuItem = $menuModel->findById(
            $menuItemId,
            (int)$_SESSION['user_id']
        );
        if (!$menuItem) {
            http_response_code(404);
            exit('Không tìm thấy món ăn hoặc bạn không có quyền truy cập.');
        }
        $restaurant = $this->getOwnedRestaurant(
            (int)$menuItem['restaurant_id']
        );
        $this->sendPage('owner/menu/edit', [
            'restaurant' => $restaurant,
            'menuItem' => $menuItem
        ]);
    }
      public function update(): void
    {
        $this->requireOwner();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức không được hỗ trợ.');
        }
        verifyCsrfToken();
        global $PDO;
        $menuItemId = filter_var(
            $_POST['id'] ?? null,
            FILTER_VALIDATE_INT
        );
        if (!$menuItemId || $menuItemId <= 0) {
            http_response_code(400);
            exit('Mã món ăn không hợp lệ.');
        }
        $menuModel = new MenuItem($PDO);
        $menuItem = $menuModel->findById(
            $menuItemId,
            (int)$_SESSION['user_id']
        );
        if (!$menuItem) {
            http_response_code(404);
            exit('Không tìm thấy món ăn hoặc bạn không có quyền sửa.');
        }
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $priceInput = trim($_POST['price'] ?? '');
        if ($name === '' || mb_strlen($name) > 160) {
            $_SESSION['menu_error'] = 'Tên món không được để trống và tối đa 160 ký tự.';
        } elseif (
            $priceInput === '' ||
            !is_numeric($priceInput) ||
            (float)$priceInput < 0
        ) {
            $_SESSION['menu_error'] = 'Giá món ăn không hợp lệ.';
        } else {
            $result = $menuModel->update(
                $menuItemId,
                (int)$_SESSION['user_id'],
                $name,
                $description,
                (float)$priceInput
            );

            $_SESSION[$result ? 'menu_success' : 'menu_error'] =
                $result ? 'Cập nhật món ăn thành công.' : 'Không thể cập nhật món ăn.';
        }
        header(
            'Location: /owner/menu?restaurant_id=' . (int)$menuItem['restaurant_id'],
            true,
            303
        );
        exit;
    }
    public function delete(): void
    {
        $this->requireOwner();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức không được hỗ trợ.');
        }
        verifyCsrfToken();
        global $PDO;
        $menuItemId = filter_var(
            $_POST['id'] ?? null,
            FILTER_VALIDATE_INT
        );
        if (!$menuItemId || $menuItemId <= 0) {
            http_response_code(400);
            exit('Mã món ăn không hợp lệ.');
        }
        $menuModel = new MenuItem($PDO);
        $menuItem = $menuModel->findById(
            $menuItemId,
            (int)$_SESSION['user_id']
        );
        if (!$menuItem) {
            http_response_code(404);
            exit('Không tìm thấy món ăn hoặc bạn không có quyền xóa.');
        }
        $result = $menuModel->delete(
            $menuItemId,
            (int)$_SESSION['user_id']
        );
        $_SESSION[$result ? 'menu_success' : 'menu_error'] =
            $result ? 'Xóa món ăn thành công.' : 'Không thể xóa món ăn.';
        header(
            'Location: /owner/menu?restaurant_id=' . (int)$menuItem['restaurant_id'],
            true,
            303
        );
        exit;
    }
    private function uploadMenuImage(): ?string
    {
        if (
            !isset($_FILES['image']) ||
            $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE
        ) {
            return null;
        }
        $file = $_FILES['image'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('Không thể tải ảnh lên.');
        }
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);
        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];
        if (!isset($allowedTypes[$mimeType])) {
            throw new \RuntimeException('Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.');
        }
        $fileName = bin2hex(random_bytes(16))
        . '.' . $allowedTypes[$mimeType];
        $uploadDir = dirname(__DIR__, 2). '/public/uploads/menu/';
        if (
            !is_dir($uploadDir) &&
            !mkdir($uploadDir, 0755, true) &&
            !is_dir($uploadDir)
        ) {
            throw new \RuntimeException('Không thể tạo thư mục lưu ảnh.');
        }
        $destination = $uploadDir . $fileName;
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new \RuntimeException('Không thể lưu ảnh.');
        }
        return '/uploads/menu/' . $fileName;
    }
}