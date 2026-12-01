<?php $this->layout('layouts/user'); ?>
<?php $this->start('main'); ?>
<?php
$boLocMuc = [
    'relax' => 'Không gian được thiết kế mở',
    'food'  => 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn',
    'date'  => 'Mang phong cách ấm cúng, riêng tư với ánh sáng dịu nhẹ và giai điệu Acoustic',
    'work'  => 'Không gian yên tĩnh, tối ưu hóa cho sự tập trung và sáng tạo'
];
$tieuDeMuc = [
    'relax' => 'Cà phê thư giãn, trò chuyện cùng bạn bè',
    'food'  => 'Cà phê kết hợp ăn uống',
    'date'  => 'Không gian cà phê dành cho hẹn hò',
    'work'  => 'Cà phê học tập và làm việc'
];
?>
<main>
    <section class="places-section section-space" id="allplaces">
        <div class="container">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Trang chủ</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tất cả địa điểm</li>
                </ol>
            </nav>

            <div class="section-heading-row">
                <div class="section-heading">
                    <span class="section-kicker">KHÁM PHÁ CHẠM VỊ</span>
                   <?php
$tieuDeMuc = [
    'relax' => 'Cà phê thư giãn, trò chuyện cùng bạn bè',
    'food'  => 'Cà phê kết hợp ăn uống',
    'date'  => 'Không gian cà phê dành cho hẹn hò',
    'work'  => 'Cà phê học tập và làm việc'
];
?>

<h2><?= e($tieuDeMuc[$muc] ?? 'Tất cả địa điểm') ?></h2>
                    <p>Khám phá các quán cà phê và địa điểm ăn uống trên khắp Việt Nam.</p>
                </div>
                <a href="/" class="text-link"><i class="fa-solid fa-arrow-left me-1"></i> Về trang chủ</a>
            </div>

            <form class="search-panel mb-4" method="get" action="/allplaces">
            <?php if (isset($boLocMuc[$muc])): ?>
                <input type="hidden" name="muc" value="<?= e($muc) ?>">
            <?php endif; ?>
                <div class="search-heading">
                    <span class="search-heading-icon"><i class="fa-solid fa-sliders"></i></span>
                    <div><strong>Tìm địa điểm</strong><small>Lọc danh sách theo nhu cầu</small></div>
                </div>
                <div class="search-field">
                    <label for="q"><i class="fa-solid fa-magnifying-glass"></i> Từ khóa</label>
                    <input id="q" name="q" type="search" value="<?= e($q) ?>" placeholder="Tên quán, địa chỉ...">
                </div>
                <div class="search-field">
                    <label for="area"><i class="fa-solid fa-location-dot"></i> Tỉnh/thành</label>
                    <input id="area" name="area" type="text" value="<?= e($area) ?>" placeholder="Ví dụ: Cần Thơ">
                </div>
                <div class="search-field">
                    <label for="type"><i class="fa-solid fa-utensils"></i> Loại địa điểm</label>
                    <select id="type" name="type">
                        <option value="">Tất cả địa điểm</option>
                        <option value="cafe" <?= $type === 'cafe' ? 'selected' : '' ?>>Quán cà phê</option>
                        <option value="restaurant" <?= $type === 'restaurant' ? 'selected' : '' ?>>Nhà hàng</option>
                        <option value="other" <?= $type === 'other' ? 'selected' : '' ?>>Khác</option>
                    </select>
                </div>
                <button class="btn btn-search" type="submit">Lọc địa điểm <i class="fa-solid fa-arrow-right ms-2"></i></button>
            </form>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <p class="mb-0 text-muted">Tìm thấy <strong><?= count($restaurants) ?></strong> địa điểm</p>
                <?php if ($q !== '' || $area !== '' || $type !== ''): ?>
                    <a href="/allplaces" class="text-link">Xóa bộ lọc <i class="fa-solid fa-rotate-left ms-1"></i></a>
                <?php endif; ?>
            </div>
            <?php if ($dbError): ?>
                <div class="alert alert-warning rounded-4">Chưa thể tải danh sách địa điểm. Vui lòng thử tải lại trang sau.</div>
            <?php elseif ($restaurants): ?>
                <div class="row g-4">
                    <?php foreach ($restaurants as $restaurant): ?>
                        <?php
                        $image = trim((string)($restaurant['cover_image'] ?? ''));
                        if ($image === '') {
                            $image = $restaurant['restaurant_type'] === 'cafe'
                                ? 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=900&q=80'
                                : 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=900&q=80';
                        }
                        ?>
                        <div class="col-md-6 col-lg-4">
                            <article class="place-card h-100">
                                <div class="place-image-wrap">
                                    <img src="<?= e($image) ?>" alt="<?= e($restaurant['name']) ?>" loading="lazy">
                                    <span class="place-type"><?= e(restaurantTypeLabel((string)$restaurant['restaurant_type'])) ?></span>
                                    <button class="favorite-button" type="button" aria-label="Lưu địa điểm" title="Đăng nhập để lưu địa điểm"><i class="fa-regular fa-heart"></i></button>
                                </div>
                                <div class="place-card-body">
                                    <div class="place-rating"><i class="fa-solid fa-star"></i> <?= number_format((float)$restaurant['average_rating'], 1) ?> <span>(<?= (int)$restaurant['review_count'] ?> đánh giá)</span></div>
                                    <h3><?= e($restaurant['name']) ?></h3>
                                    <p class="place-address"><i class="fa-solid fa-location-dot"></i> <?= e($restaurant['area']) ?><?= !empty($restaurant['address']) ? ' · ' . e($restaurant['address']) : '' ?></p>
                                    <p class="place-description"><?= e(mb_strimwidth((string)($restaurant['description'] ?? 'Chưa có mô tả cho địa điểm này.'), 0, 115, '…', 'UTF-8')) ?></p>
                                    <div class="place-card-footer">
                                        <span><i class="fa-regular fa-clock"></i> <?= e(formatTime($restaurant['opening_time'] ?? null)) ?><?= !empty($restaurant['closing_time']) ? ' – ' . e(formatTime($restaurant['closing_time'])) : '' ?></span>
                                        <a href="/restaurant?id=<?= (int)$restaurant['id'] ?>">Chi tiết <i class="fa-solid fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="fa-solid fa-mug-hot"></i></div>
                    <h3>Không tìm thấy địa điểm phù hợp</h3>
                    <p>Hãy thử thay đổi từ khóa hoặc tỉnh/thành bạn đang tìm kiếm.</p>
                    <a href="/allplaces" class="btn btn-primary-soft">Xem tất cả địa điểm</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php $this->stop(); ?>
