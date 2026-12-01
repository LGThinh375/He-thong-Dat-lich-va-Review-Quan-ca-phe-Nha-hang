<?php $this->layout('layouts/owner'); ?>
<?php $this->start('main'); ?>

<div class="container-fluid px-3 px-lg-4 py-4">
    <div class="owner-page-header d-flex align-items-start gap-3">
        <a href="/owner" class="owner-back-btn" aria-label="Quay lại trang chủ">
            <i class="fa-solid fa-2x fa-arrow-left" style="color: #940000;"></i>
        </a>
        <div class="d-flex align-items-center justify-content-between flex-grow-1 flex-wrap gap-3 mb-4">
            <div>
                <h1 class="h2 fw-bold mb-1 mt-1">
                    Quản lý quán
                </h1>
                <p class="text-secondary mb-0">
                    Quản lý thông tin, hình ảnh và giờ hoạt động của các địa điểm bạn sở hữu.
                </p>
            </div>
            <div>
                <a href="/owner/restaurants/create" class="btn btn-primary-soft">
                    <i class="fa-solid fa-plus me-1"></i>
                    Thêm quán mới
                </a>
            </div>
        </div>
    </div>

    <?php if (!empty($message)): ?>
        <div class="alert alert-<?= e($message['type'] ?? 'info') ?> alert-dismissible fade show" role="alert">
            <?= e($message['text'] ?? '') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($restaurants)): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="fa-solid fa-store fa-3x text-secondary mb-3"></i>
                <h2 class="h5 fw-bold">Bạn chưa có quán nào</h2>
                <p class="text-secondary">Thêm địa điểm đầu tiên để bắt đầu quản lý trên Chạm Vị.</p>
                <a href="/owner/restaurants/create" class="btn btn-primary-soft"><i class="fa-solid fa-plus me-1"></i> Thêm quán mới</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($restaurants as $restaurant): ?>
                <?php
                    $statusLabels = [
                        'active' => ['Đang hiển thị', 'success'],
                        'draft' => ['Bản nháp', 'warning'],
                        'hidden' => ['Đang ẩn', 'secondary']
                    ];
                    [$statusText, $statusColor] = $statusLabels[$restaurant['restaurant_status']] ?? ['Không xác định', 'secondary'];
                ?>
                <div class="col-12 col-xl-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div>
                                    <h2 class="h5 fw-bold mb-1"><?= e($restaurant['name']) ?></h2>
                                    <div class="text-secondary small"><?= e(restaurantTypeLabel($restaurant['restaurant_type'])) ?></div>
                                </div>
                                <span class="badge text-bg-<?= e($statusColor) ?>"><?= e($statusText) ?></span>
                            </div>
                            <hr>
                            <div class="row g-3 small">
                                <div class="col-12"><i class="fa-solid fa-location-dot me-2 text-secondary"></i><?= e($restaurant['address']) ?>, <?= e($restaurant['area']) ?></div>
                                <div class="col-6"><i class="fa-regular fa-clock me-2 text-secondary"></i><?= e(formatTime($restaurant['opening_time'])) ?> – <?= e(formatTime($restaurant['closing_time'])) ?></div>
                                <div class="col-6"><i class="fa-solid fa-phone me-2 text-secondary"></i><?= e($restaurant['phone'] ?: 'Chưa cập nhật') ?></div>
                                <div class="col-6"><i class="fa-solid fa-calendar-check me-2 text-secondary"></i><?= (int) $restaurant['booking_count'] ?> lượt đặt bàn</div>
                                <div class="col-6"><i class="fa-solid fa-star me-2 text-secondary"></i><?= (int) $restaurant['review_count'] ?> đánh giá</div>
                            </div>
                            <div class="d-flex justify-content-end mt-4">
                                <a href="/owner/restaurant/edit?id=<?= (int) $restaurant['id'] ?>" class="btn btn-outline-primary">
                                    <i class="fa-solid fa-pen-to-square me-1"></i> Chỉnh sửa thông tin
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php $this->stop(); ?>
