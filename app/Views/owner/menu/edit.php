<?php $this->layout('layouts/owner'); ?>
<?php $this->start('main'); ?>
<div class="container py-4">
    <div class="mb-4">
        <h2 class="fw-bold">Chỉnh sửa món ăn</h2>
        <p class="text-muted mb-0">
            Cập nhật thông tin món ăn tại
            <?= e($restaurant['name']) ?>
        </p>
    </div>
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form action="/owner/menu/update"
                method="POST"
                enctype="multipart/form-data">
                <input type="hidden"
                    name="csrf_token"
                    value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
                <input
                    type="hidden"
                    name="id"
                    value="<?= (int) $menuItem['id'] ?>"
                >
                <div class="mb-3">
                    <label for="name" class="form-label">
                        Tên món ăn
                    </label>
                    <input
                        type="text"
                        class="form-control"
                        id="name"
                        name="name"
                        maxlength="160"
                        value="<?= e($menuItem['name']) ?>"
                        required
                    >
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">
                        Mô tả
                    </label>
                    <textarea
                        class="form-control"
                        id="description"
                        name="description"
                        rows="4"
                    ><?= e($menuItem['description'] ?? '') ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label">
                        Giá món ăn (VNĐ)
                    </label>
                    <input
                        type="number"
                        class="form-control"
                        id="price"
                        name="price"
                        min="0"
                        step="1"
                        value="<?= e((string) $menuItem['price']) ?>"
                        required
                    >
                </div>
                <div class="mb-3">
                    <label class="form-label">
                        Hình ảnh hiện tại
                    </label>
                    <?php if (!empty($menuItem['image_path'])): ?>
                        <div class="mb-2">
                            <img
                                src="<?= e($menuItem['image_path']) ?>"
                                alt="<?= e($menuItem['name']) ?>"
                                width="180"
                                height="130"
                                style="object-fit: cover; border-radius: 8px;"
                            >
                        </div>
                    <?php else: ?>
                        <p class="text-muted">
                            Món ăn này chưa có hình ảnh.
                        </p>
                    <?php endif; ?>
                </div>
                <div class="mb-4">
                    <label for="image" class="form-label">
                        Chọn hình ảnh mới
                        <span class="text-muted">(Không bắt buộc)</span>
                    </label>
                    <input
                        type="file"
                        class="form-control"
                        id="image"
                        name="image"
                        accept="image/jpeg,image/png,image/webp"
                    >
                    <div class="form-text">
                        Nếu không chọn ảnh mới, ảnh hiện tại sẽ được giữ nguyên.
                        Chỉ chấp nhận JPG, PNG, WEBP; tối đa 2 MB.
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-soft">
                        <i class="fa-solid fa-floppy-disk me-1"></i>
                        Lưu thay đổi
                    </button>

                    <a
                        href="/owner/menu?restaurant_id=<?= (int) $restaurant['id'] ?>"
                        class="btn btn-outline-secondary"
                    >
                        Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $this->stop(); ?>
