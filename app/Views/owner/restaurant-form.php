<?php $this->layout('layouts/owner'); ?>
<?php $this->start('main'); ?>

<?php
    $value = static fn(string $key, string $default = ''): string => (string) ($restaurant[$key] ?? $default);
    $timeValue = static function (?string $time): string {
        return $time ? substr((string) $time, 0, 5) : '';
    };
?>

<div class="container-fluid px-3 px-lg-4 py-4">
    <div class="owner-page-header d-flex align-items-start gap-3">
        <a href="/owner" class="owner-back-btn" aria-label="Quay lại trang chủ">
            <i class="fa-solid fa-2x fa-arrow-left" style="color: #940000;"></i>
        </a>
        <div>
            <h1 class="h2 fw-bold mt-1 mb-1"><?= $isEdit ? 'Chỉnh sửa địa điểm' : 'Thêm địa điểm mới' ?></h1>
            <p class="text-secondary mb-0">Cập nhật chính xác thông tin để khách hàng dễ dàng tìm thấy quán của bạn.</p>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <div class="fw-bold mb-1">Vui lòng kiểm tra lại:</div>
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= $isEdit ? '/owner/restaurant/update' : '/owner/restaurants/store' ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int) $restaurant['id'] ?>">
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-12 col-xl-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3"><h2 class="h5 fw-bold mb-0">Thông tin cơ bản</h2></div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tên quán <span class="text-danger">*</span></label>
                            <input class="form-control" type="text" name="name" maxlength="180" required value="<?= e($value('name')) ?>" placeholder="Ví dụ: Trạm Tĩnh Coffee">
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Loại hình <span class="text-danger">*</span></label>
                                <select class="form-select" name="restaurant_type" required>
                                    <option value="cafe" <?= $value('restaurant_type', 'cafe') === 'cafe' ? 'selected' : '' ?>>Quán cà phê</option>
                                    <option value="restaurant" <?= $value('restaurant_type') === 'restaurant' ? 'selected' : '' ?>>Nhà hàng / quán ăn</option>
                                    <option value="other" <?= $value('restaurant_type') === 'other' ? 'selected' : '' ?>>Địa điểm ăn uống khác</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Số điện thoại</label>
                                <input class="form-control" type="text" name="phone" maxlength="30" value="<?= e($value('phone')) ?>" placeholder="Số điện thoại liên hệ">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Mô tả quán</label>
                            <textarea class="form-control" name="description" rows="5" placeholder="Giới thiệu không gian, phong cách và điểm nổi bật của quán..."><?= e($value('description')) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Địa chỉ cụ thể <span class="text-danger">*</span></label>
                            <input class="form-control" type="text" name="address" maxlength="255" required value="<?= e($value('address')) ?>" placeholder="Số nhà, tên đường, phường/xã...">
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Tỉnh / thành phố <span class="text-danger">*</span></label>
                            <input class="form-control" type="text" name="area" maxlength="120" required value="<?= e($value('area')) ?>" placeholder="Ví dụ: TP. Hồ Chí Minh">
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3"><h2 class="h5 fw-bold mb-0">Giờ hoạt động</h2></div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Giờ mở cửa</label>
                                <input class="form-control" type="text" name="opening_time" value="<?= e($timeValue($value('opening_time', '07:00'))) ?>" pattern="([01][0-9]|2[0-3]):[0-5][0-9]" placeholder="07:00" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Giờ đóng cửa</label>
                                <input class="form-control" type="text" name="closing_time" value="<?= e($timeValue($value('closing_time', '22:00'))) ?>" pattern="([01][0-9]|2[0-3]):[0-5][0-9]|24:00" placeholder="22:00 hoặc 24:00" required>
                            </div>
                        </div>
                        <div class="form-text mt-2">Có thể nhập 24:00 nếu quán hoạt động đến hết ngày.</div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3"><h2 class="h5 fw-bold mb-0">Trạng thái hiển thị</h2></div>
                    <div class="card-body p-4">
                        <select class="form-select" name="restaurant_status">
                            <option value="draft" <?= $value('restaurant_status', 'draft') === 'draft' ? 'selected' : '' ?>>Bản nháp – chưa hiển thị cho khách</option>
                            <option value="active" <?= $value('restaurant_status') === 'active' ? 'selected' : '' ?>>Đang hiển thị – khách có thể tìm thấy</option>
                            <option value="hidden" <?= $value('restaurant_status') === 'hidden' ? 'selected' : '' ?>>Ẩn địa điểm</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3"><h2 class="h5 fw-bold mb-0">Ảnh đại diện</h2></div>
                    <div class="card-body p-4">
                        <?php if (!empty($restaurant['cover_image'])): ?>
                            <img src="<?= e($restaurant['cover_image']) ?>" alt="Ảnh đại diện quán" class="img-fluid rounded mb-3 w-100" style="max-height:220px;object-fit:cover;">
                        <?php endif; ?>
                        <input class="form-control" type="file" name="cover_image" accept="image/jpeg,image/png,image/webp">
                        <div class="form-text">JPG, PNG hoặc WEBP; tối đa 5 MB. Để trống nếu muốn giữ ảnh hiện tại.</div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3"><h2 class="h5 fw-bold mb-0">Thư viện hình ảnh</h2></div>
                    <div class="card-body p-4">
                        <label class="form-label fw-semibold">Thêm nhiều ảnh</label>
                        <input class="form-control" type="file" name="gallery_images[]" accept="image/jpeg,image/png,image/webp" multiple>
                        <div class="form-text mb-3">Mỗi ảnh tối đa 5 MB. Có thể chọn nhiều ảnh cùng lúc.</div>
                        <?php if (!empty($images)): ?>
                            <div class="row g-2">
                                <?php foreach ($images as $image): ?>
                                    <div class="col-6">
                                        <div class="border rounded p-2 h-100">
                                            <img src="<?= e($image['image_path']) ?>" alt="<?= e($image['alt_text']) ?>" class="img-fluid rounded w-100" style="height:105px;object-fit:cover;">
                                            <button class="btn btn-sm btn-outline-danger w-100 mt-2"
                                                    type="submit"
                                                    formaction="/owner/restaurant/image/delete"
                                                    formmethod="POST"
                                                    name="image_id"
                                                    value="<?= (int) $image['id'] ?>"
                                                    onclick="return confirm('Bạn có chắc muốn xóa ảnh này?');">
                                                <i class="fa-solid fa-trash me-1"></i> Xóa ảnh
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php elseif ($isEdit): ?>
                            <p class="small text-secondary mb-0">Chưa có ảnh thư viện.</p>
                        <?php else: ?>
                            <p class="small text-secondary mb-0">Ảnh thư viện sẽ được thêm sau khi tạo quán.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="/owner/restaurants" class="btn btn-outline-secondary">Hủy</a>
            <button type="submit" class="btn btn-primary-soft px-4"><i class="fa-solid fa-floppy-disk me-1"></i> <?= $isEdit ? 'Lưu thay đổi' : 'Tạo địa điểm' ?></button>
        </div>
    </form>
</div>

<?php $this->stop(); ?>
