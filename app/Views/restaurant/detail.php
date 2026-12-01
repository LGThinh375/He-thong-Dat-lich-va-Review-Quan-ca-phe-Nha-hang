<?php $this->layout('layouts/user'); ?>
<?php $this->start('main'); ?>
<main class="container py-5">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb"><li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li><li class="breadcrumb-item active" aria-current="page"><?= e($restaurant['name']) ?></li></ol>
    </nav>
    <?php if ($notice): ?>
        <div class="alert alert-<?= e($notice['type']) ?> alert-dismissible fade show" role="alert">
            <?= e($notice['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    <?php endif; ?>
    <section class="row g-4 align-items-start mb-5">
        <div class="col-lg-7">
            <img src="<?= e($coverImage) ?>" alt="<?= e($restaurant['name']) ?>" class="w-100 rounded-4 shadow-sm" style="height:420px;object-fit:cover">
            <?php if (count($images) > 1): ?>
                <div class="row g-2 mt-2">
                    <?php foreach (array_slice($images, 0, 4) as $image): ?>
                        <div class="col-3"><img src="<?= e($image['image_path']) ?>" alt="<?= e($image['alt_text'] ?: $restaurant['name']) ?>" class="w-100 rounded-3" style="height:100px;object-fit:cover"></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="col-lg-5">
            <span class="badge text-bg-light mb-2"><?= $restaurant['restaurant_type'] === 'cafe' ? 'Quán cà phê' : ($restaurant['restaurant_type'] === 'restaurant' ? 'Nhà hàng' : 'Địa điểm ăn uống') ?></span>
            <h1 class="fw-bold mb-3"><?= e($restaurant['name']) ?></h1>
            <div class="text-warning mb-3"><i class="fa-solid fa-star"></i> <strong class="text-dark"><?= number_format($averageRating, 1) ?>/5</strong> <span class="text-secondary">(<?= count($reviews) ?> đánh giá)</span></div>
            <p class="text-secondary"><i class="fa-solid fa-location-dot me-2"></i><?= e($restaurant['address']) ?>, <?= e($restaurant['area']) ?></p>
            <?php if (!empty($restaurant['phone'])): ?><p><i class="fa-solid fa-phone me-2 text-secondary"></i><?= e($restaurant['phone']) ?></p><?php endif; ?>
            <?php if (!empty($restaurant['opening_time']) || !empty($restaurant['closing_time'])): ?><p><i class="fa-regular fa-clock me-2 text-secondary"></i><?= e(substr((string)$restaurant['opening_time'], 0, 5)) ?> – <?= e(substr((string)$restaurant['closing_time'], 0, 5)) ?></p><?php endif; ?>
            <div class="d-flex flex-wrap gap-2">
                <a href="/booking?restaurant_id=<?= (int)$restaurant['id'] ?>"
                class="btn btn-primary-soft">
                    <i class="fa-regular fa-calendar-check me-2"></i>
                    Đặt bàn ngay
                </a>

                <?php if (($_SESSION['role'] ?? '') === 'customer' && !empty($_SESSION['user_id'])): ?>
                    <button type="button"
                            class="btn btn-outline-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#reportRestaurantModal">
                        <i class="fa-solid fa-flag me-1"></i>
                        Báo cáo nhà hàng
                    </button>
                <?php endif; ?>
            </div>
            <hr>
            <h5 class="fw-bold">Giới thiệu</h5>
            <p style="white-space:pre-line"><?= e($restaurant['description'] ?: 'Địa điểm chưa cập nhật phần giới thiệu.') ?></p>
        </div>
    </section>
    <section class="mb-5" id="thuc-don">
        <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h3 fw-bold mb-0">Thực đơn</h2><span class="text-secondary small"><?= count($menuItems) ?> món</span></div>
        <?php if (!$menuItems): ?>
            <div class="alert alert-light border">Quán chưa cập nhật thực đơn.</div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($menuItems as $item): ?>
                    <div class="col-md-6 col-lg-4"><article class="card h-100 border-0 shadow-sm overflow-hidden">
                        <?php if (!empty($item['image_path'])): ?><img src="<?= e($item['image_path']) ?>" alt="<?= e($item['name']) ?>" style="height:180px;object-fit:cover"><?php endif; ?>
                        <div class="card-body"><h3 class="h6 fw-bold"><?= e($item['name']) ?></h3><p class="text-secondary small mb-2"><?= e($item['description'] ?? '') ?></p><strong class="text-success"><?= number_format((float)$item['price'], 0, ',', '.') ?> đ</strong></div>
                    </article></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
    <section id="danh-gia" class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h3 fw-bold mb-0">Đánh giá từ khách hàng</h2><span class="text-secondary small"><?= count($reviews) ?> đánh giá</span></div>
        <?php if (!$reviews): ?><div class="alert alert-light border">Chưa có đánh giá công khai cho địa điểm này.</div><?php else: ?>
            <div class="row g-3">
                <?php foreach ($reviews as $review): ?>
                    <div class="col-12"><article class="card border-0 shadow-sm"><div class="card-body">
                        <div class="d-flex justify-content-between flex-wrap gap-2"><strong><?= e($review['full_name']) ?></strong><small class="text-secondary"><?= date('d/m/Y H:i', strtotime($review['created_at'])) ?></small></div>
                        <div class="text-warning my-2"><?php for ($star = 1; $star <= 5; $star++): ?><i class="fa-<?= $star <= (int)$review['rating'] ? 'solid' : 'regular' ?> fa-star"></i><?php endfor; ?></div>
                        <p class="mb-2" style="white-space:pre-line"><?= e($review['comment']) ?></p>
                        <?php if (
                            ($_SESSION['role'] ?? '') === 'customer' &&
                            !empty($_SESSION['user_id']) &&
                            (int) $_SESSION['user_id'] !== (int) $review['customer_id']
                        ): ?>
                            <button type="button"
                                    class="btn btn-outline-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#reportReviewModal<?= (int) $review['id'] ?>">
                                <i class="fa-solid fa-flag me-1"></i>
                                Báo cáo đánh giá
                            </button>
                        <?php endif; ?>
                    </div></article></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (($_SESSION['role'] ?? '') === 'customer' && !empty($_SESSION['user_id'])): ?>
            <?php if (!empty($myReview)): ?>
                <div class="alert alert-light border mt-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                    <span>Bạn đã gửi đánh giá cho địa điểm này. Bạn có thể xem và chỉnh sửa trong hồ sơ cá nhân.</span>
                    <a class="btn btn-outline-danger btn-sm flex-shrink-0" href="/review/edit?id=<?= (int) $myReview['id'] ?>">
                        <i class="fa-regular fa-pen-to-square me-1"></i> Chỉnh sửa đánh giá
                    </a>
                </div>
            <?php else: ?>
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold">Chia sẻ trải nghiệm của bạn</h3>
                        <p class="text-secondary small">Đánh giá chân thực giúp những khách hàng khác lựa chọn địa điểm phù hợp.</p>
                        <form method="post" action="/restaurant?id=<?= (int) $restaurant['id'] ?>#danh-gia">
                            <input type="hidden" name="action" value="review">
                            <input type="hidden" name="csrf_token"
                                value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
                            <div class="mb-3">
                                <label for="rating" class="form-label">Số sao</label>
                                <select class="form-select" id="rating" name="rating" required>
                                    <option value="">Chọn số sao</option>
                                    <?php for ($star = 5; $star >= 1; $star--): ?>
                                        <option value="<?= $star ?>"><?= $star ?> sao</option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="comment" class="form-label">Nội dung đánh giá</label>
                                <textarea class="form-control" id="comment" name="comment" rows="4" minlength="5" maxlength="3000" required placeholder="Chia sẻ không gian, chất lượng món ăn, thái độ phục vụ và trải nghiệm của bạn..."></textarea>
                            </div>
                            <button class="btn btn-primary-soft" type="submit">
                                <i class="fa-solid fa-paper-plane me-2"></i>Gửi đánh giá
                            </button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        <?php elseif (empty($_SESSION['user_id'])): ?>
            <p class="mt-3"><a href="/login">Đăng nhập</a> để gửi đánh giá.</p>
        <?php endif; ?>
    </section>
    <?php if (($_SESSION['role'] ?? '') === 'customer' && !empty($_SESSION['user_id'])): ?>
        <div class="modal fade" id="reportRestaurantModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="/report/store" method="POST">

                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">Báo cáo nhà hàng</h5>
                            <button type="button" class="btn-close"
                                    data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <input type="hidden" name="csrf_token"
                                value="<?= e($_SESSION['csrf_token'] ?? '') ?>">

                            <input type="hidden" name="restaurant_id"
                                value="<?= (int) $restaurant['id'] ?>">

                            <label class="form-label">Lý do báo cáo</label>
                            <select name="reason" class="form-select" required>
                                <option value="">-- Chọn lý do --</option>
                                <option value="Thông tin sai lệch">Thông tin sai lệch</option>
                                <option value="Nhà hàng đã đóng cửa">Nhà hàng đã đóng cửa</option>
                                <option value="Hình ảnh không phù hợp">Hình ảnh không phù hợp</option>
                                <option value="Nội dung vi phạm">Nội dung vi phạm</option>
                                <option value="Khác">Khác</option>
                            </select>

                            <label class="form-label mt-3">Mô tả thêm</label>
                            <textarea name="description" class="form-control"
                                    rows="3" maxlength="2000"
                                    placeholder="Nhập nội dung báo cáo..."></textarea>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-danger">
                                <i class="fa-solid fa-paper-plane me-1"></i>
                                Gửi báo cáo
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <?php if (($_SESSION['role'] ?? '') === 'customer' && !empty($_SESSION['user_id'])): ?>
        <?php foreach ($reviews as $review): ?>
            <?php if ((int) $_SESSION['user_id'] !== (int) $review['customer_id']): ?>
                <div class="modal fade"
                    id="reportReviewModal<?= (int) $review['id'] ?>"
                    tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <form action="/report/store" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Báo cáo đánh giá</h5>
                                    <button type="button" class="btn-close"
                                            data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="csrf_token"
                                        value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
                                    <input type="hidden" name="review_id"
                                        value="<?= (int) $review['id'] ?>">
                                    <label class="form-label">Lý do báo cáo</label>
                                    <select name="reason" class="form-select" required>
                                        <option value="">-- Chọn lý do --</option>
                                        <option value="Đánh giá giả mạo">Đánh giá giả mạo</option>
                                        <option value="Ngôn từ không phù hợp">Ngôn từ không phù hợp</option>
                                        <option value="Thông tin sai sự thật">Thông tin sai sự thật</option>
                                        <option value="Spam hoặc quảng cáo">Spam hoặc quảng cáo</option>
                                        <option value="Khác">Khác</option>
                                    </select>
                                    <label class="form-label mt-3">Mô tả thêm</label>
                                    <textarea name="description"
                                            class="form-control"
                                            rows="3"
                                            maxlength="2000"
                                            placeholder="Nhập nội dung báo cáo..."></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Hủy</button>
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fa-solid fa-paper-plane me-1"></i>
                                        Gửi báo cáo
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
</main>
<?php $this->stop(); ?>