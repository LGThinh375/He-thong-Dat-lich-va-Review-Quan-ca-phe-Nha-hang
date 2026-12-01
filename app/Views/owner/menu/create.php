
<?php $this->layout('layouts/owner'); ?>

<?php $this->start('main'); ?>

<div class="container py-4">

    <div class="mb-4">
        <h2>Thêm món ăn</h2>
        <p class="text-muted mb-0">
            Quán: <?= e($restaurant['name']) ?>
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="/owner/menu/store" method="POST" enctype="multipart/form-data">
                <input type="hidden"
                    name="csrf_token"
                    value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
                <input type="hidden" name="restaurant_id" value="<?= (int) $restaurant['id'] ?>">
                <div class="mb-3">
                    <label for="name" class="form-label">
                        Tên món ăn <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                        class="form-control"
                        id="name"
                        name="name"
                        maxlength="160"
                        placeholder="Ví dụ: Cà phê sữa đá"
                        required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">
                        Mô tả món ăn
                    </label>
                    <textarea class="form-control"
                              id="description"
                              name="description"
                              rows="4"
                              placeholder="Nhập mô tả món ăn..."></textarea>
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label">
                        Giá bán (VNĐ) <span class="text-danger">*</span>
                    </label>
                    <input type="number"
                        class="form-control"
                        id="price"
                        name="price"
                        min="0"
                        step="1"
                        placeholder="Ví dụ: 25000"
                        required>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">
                        Hình ảnh món ăn
                        <span class="text-muted">(Không bắt buộc)</span>
                    </label>
                    <input
                        type="file"
                        class="form-control"
                        id="image"
                        name="image"
                        accept="image/jpeg,image/png,image/webp"
                    >
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn text-white"
                    style="background-color: #940000; border-color: #940000;">
                        <i class="fa-solid fa-plus"></i>
                        Thêm món
                    </button>
                    <a href="/owner/menu?restaurant_id=<?= (int) $restaurant['id'] ?>"
                       class="btn btn-outline-secondary">
                        Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->stop(); ?>
