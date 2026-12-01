<?php
use App\Controllers\HomeController;
use App\Models\Restaurant;
?>
<?php $this->layout('layouts/user'); ?>

<?php $this->start('main'); ?>
<?php
$q = $q ?? '';
$area = $area ?? '';
$type = $type ?? '';
$restaurants = $restaurants ?? [];
$dbError = $dbError ?? false;
?>
<main>
    <section class="hero-section">
        <div class="hero-orb orb-one"></div><div class="hero-orb orb-two"></div>
        <div class="container hero-content">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 hero-copy">
                    <div class="eyebrow"><span class="eyebrow-dot"></span> TÌM ĐÚNG CHỖ, CHẠM ĐÚNG VỊ</div>
                    <h1>Điểm đến lý tưởng<br>đang <em>chờ bạn khám phá.</em></h1>
                    <p class="hero-description">Từ góc cà phê yên tĩnh đến nhà hàng cho buổi hẹn đặc biệt — tìm địa điểm hợp gu, xem đánh giá và đặt lịch chỉ trong vài bước.</p>
                    <div class="hero-actions">
                        <a href="#dia-diem" class="btn btn-hero">Khám phá địa điểm <i class="fa-solid fa-arrow-right ms-2"></i></a>
                        <div class="trust-note"><span class="trust-icon"><i class="fa-solid fa-heart"></i></span><span><strong>Chọn theo gu của bạn</strong><small>Đọc review trước khi ghé</small></span></div>
                    </div>
                    <div class="hero-stats">
                        <div><strong>01</strong><span>Tìm kiếm dễ dàng</span></div>
                        <div><strong>02</strong><span>Đánh giá chân thực</span></div>
                        <div><strong>03</strong><span>Đặt lịch tiện lợi</span></div>
                    </div>
                </div>
                <div class="col-lg-6 hero-visual-wrap">
                    <div class="hero-visual" style="position: relative; overflow: visible;">
                        <img class="hero-main-image" src="https://images.unsplash.com/photo-1445116572660-236099ec97a0?auto=format&fit=crop&w=1100&q=85" alt="Không gian quán cà phê ấm cúng" fetchpriority="high">
                        <div class="image-shade"></div>
                        <div class="floating-card floating-review" style="position: absolute; top: 10%; left: 20px; z-index: 10; white-space: nowrap; max-width: calc(100% - 40px);">
                            <span class="review-stars">★★★★★</span><strong>Chọn nơi đáng nhớ</strong><small>Tham khảo trải nghiệm cộng đồng</small></div>
                        
                        <div class="floating-card floating-booking" style="position: absolute; bottom: 15%; right: 20px; z-index: 10; white-space: nowrap; max-width: calc(100% - 40px);">
                            <span class="booking-icon"><i class="fa-regular fa-calendar-check"></i></span><span><strong>Đặt lịch nhanh</strong><small style="display: block;">Chủ động thời gian của bạn</small></span></div>
                        <div class="image-caption"><span class="caption-line"></span><span>GOOD PLACE. GOOD TASTE.</span></div>
                    </div>
                    <div class="hero-decoration decoration-ring"></div>
                    <div class="hero-decoration decoration-star">✳</div>
                </div>
            </div>
        </div>
    </section>

    <section class="search-section" aria-label="Tìm địa điểm">
        <div class="container">
            <form class="search-panel" method="get" action="/allplaces">
                <div class="search-heading"><span class="search-heading-icon"><i class="fa-solid fa-sliders"></i></span><div><strong>Tìm nơi hợp gu</strong><small>Bắt đầu từ điều bạn đang tìm kiếm</small></div></div>
                <div class="search-field"><label for="q"><i class="fa-solid fa-magnifying-glass"></i> Từ khóa</label><input id="q" name="q" type="search" value="<?= e($q) ?>" placeholder="Tên quán, món ăn, địa chỉ..."></div>
                <div class="search-field"><label for="area"><i class="fa-solid fa-location-dot"></i> Khu vực</label><input id="area" name="area" type="text" value="<?= e($area) ?>" placeholder="Ví dụ: Ninh Kiều"></div>
                <div class="search-field"><label for="type"><i class="fa-solid fa-utensils"></i> Loại địa điểm</label><select id="type" name="type"><option value="">Tất cả địa điểm</option><option value="cafe" <?= $type === 'cafe' ? 'selected' : '' ?>>Quán cà phê</option><option value="restaurant" <?= $type === 'restaurant' ? 'selected' : '' ?>>Nhà hàng</option><option value="other" <?= $type === 'other' ? 'selected' : '' ?>>Khác</option></select></div>
                <button class="btn btn-search" type="submit">Tìm kiếm <i class="fa-solid fa-arrow-right ms-2"></i></button>
            </form>
        </div>
    </section>

    <section class="category-section section-space" id="loi-ich">
        <div class="container">
            <div class="section-heading text-center">
                <span class="section-kicker">BẠN ĐANG CẦN GÌ?</span>
                <h2>Chọn tâm trạng, tìm điểm đến</h2>
                <p>Mỗi cuộc hẹn đều xứng đáng có một không gian phù hợp.</p>
            </div>
            <div class="row g-3 category-grid">
                <div class="col-6 col-lg-3">
    <a class="category-card category-coffee" href="/allplaces?muc=relax">
        <span class="category-icon"><i class="fa-solid fa-mug-hot"></i></span>
        <strong>Cà phê & trà</strong>
        <small>Góc nhỏ để thư giãn</small>
        <span class="category-arrow"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
    </a>
</div>

<div class="col-6 col-lg-3">
    <a class="category-card category-food" href="/allplaces?muc=food">
        <span class="category-icon"><i class="fa-solid fa-utensils"></i></span>
        <strong>Ăn uống</strong>
        <small>Khám phá vị ngon mới</small>
        <span class="category-arrow"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
    </a>
</div>

<div class="col-6 col-lg-3">
    <a class="category-card category-date" href="/allplaces?muc=date">
        <span class="category-icon"><i class="fa-solid fa-heart"></i></span>
        <strong>Hẹn hò</strong>
        <small>Không gian cho hai người</small>
        <span class="category-arrow"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
    </a>
</div>

<div class="col-6 col-lg-3">
    <a class="category-card category-work" href="/allplaces?muc=work">
        <span class="category-icon"><i class="fa-solid fa-laptop"></i></span>
        <strong>Làm việc</strong>
        <small>Tìm góc tập trung</small>
        <span class="category-arrow"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
    </a>
</div>
        </div>
    </section>

    <section class="places-section section-space" id="dia-diem">
        <div class="container">
            <div class="section-heading-row">
                <div class="section-heading"><span class="section-kicker">GỢI Ý DÀNH CHO BẠN</span><h2><?= ($q !== '' || $area !== '' || $type !== '') ? 'Kết quả tìm kiếm' : 'Địa điểm nổi bật' ?></h2><p>Khám phá những địa điểm đã được đăng trên Chạm Vị.</p></div>
                <a href="/allplaces" class="text-link">Xem tất cả <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>

            <?php if ($dbError): ?>
                <div class="alert alert-warning rounded-4">Chưa thể tải danh sách địa điểm. Vui lòng thử tải lại trang sau.</div>
            <?php elseif (count($restaurants) > 0): ?>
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
                                    <img
                                        src="<?= e($image) ?>"
                                        alt="<?= e($restaurant['name']) ?>"
                                        loading="lazy">
                                    <span class="place-type"><?= e(restaurantTypeLabel((string) $restaurant['restaurant_type'])) ?></span>
                                    <button class="favorite-button" type="button" aria-label="Lưu địa điểm" title="Đăng nhập để lưu địa điểm">
                                        <i class="fa-regular fa-heart"></i>
                                    </button>
                                </div>

                                <div class="place-card-body">
                                    <div class="place-rating">
                                        <i class="fa-solid fa-star"></i>
                                        <?= number_format((float)$restaurant['average_rating'], 1) ?>
                                        <span>(<?= (int)$restaurant['review_count'] ?> đánh giá)</span>
                                    </div>

                                    <h3><?= e($restaurant['name']) ?></h3>

                                    <p class="place-address">
                                        <i class="fa-solid fa-location-dot"></i>
                                        <?= e($restaurant['area']) ?><?= !empty($restaurant['address']) ? ' · ' . e($restaurant['address']) : '' ?>
                                    </p>

                                    <p class="place-description">
                                        <?= e(mb_strimwidth((string)($restaurant['description'] ?? 'Chưa có mô tả cho địa điểm này.'), 0, 115, '…', 'UTF-8')) ?>
                                    </p>

                                    <div class="place-card-footer">
                                        <span>
                                            <i class="fa-regular fa-clock"></i>
                                            <?= e(formatTime($restaurant['opening_time'] ?? null)) ?><?= !empty($restaurant['closing_time']) ? ' – ' . e(formatTime($restaurant['closing_time'])) : '' ?>
                                        </span>
                                        <a href="/restaurant?id=<?= (int)$restaurant['id'] ?>" aria-label="Xem <?= e($restaurant['name']) ?>">
                                            Chi tiết <i class="fa-solid fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state"><div class="empty-state-icon"><i class="fa-solid fa-mug-hot"></i></div><h3>Địa điểm thú vị sẽ sớm xuất hiện!</h3><p>Hiện chưa có địa điểm nào phù hợp. Bạn có thể thử từ khóa khác hoặc quay lại sau nhé.</p><a href="/allplaces" class="btn btn-primary-soft">Xóa bộ lọc <i class="fa-solid fa-rotate-left ms-1"></i></a></div>
            <?php endif; ?>
        </div>
    </section>

    <section class="cta-section">
        <div class="container"><div class="cta-card"><div class="cta-deco cta-deco-one"></div><div class="cta-deco cta-deco-two"></div><div class="cta-copy"><span class="section-kicker">BẠN LÀ CHỦ QUÁN?</span><h2>Đưa địa điểm của bạn<br>đến gần khách hàng hơn.</h2><p>Quản lý thông tin quán và tiếp cận những người đang tìm kiếm trải nghiệm mới.</p><a href="/owner/register" class="btn btn-cta">Tham gia cùng Chạm Vị <i class="fa-solid fa-arrow-right ms-2"></i></a></div><div class="cta-illustration"><div class="cta-circle"><i class="fa-solid fa-store"></i></div><span class="cta-spark spark-one">✦</span><span class="cta-spark spark-two">✳</span></div></div></div>
    </section>
</main>


<?php $this->stop(); ?>