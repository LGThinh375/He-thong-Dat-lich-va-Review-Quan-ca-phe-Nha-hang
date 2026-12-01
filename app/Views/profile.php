<?php
$this->layout('layouts/user');
$this->start('main'); ?>
<main class="container py-5">
    <?php if (!empty($_SESSION['review_notice'])): ?>
        <?php $reviewNotice = $_SESSION['review_notice']; unset($_SESSION['review_notice']); ?>
        <div class="alert alert-<?= e($reviewNotice['type']) ?> alert-dismissible fade show" role="alert">
            <?= e($reviewNotice['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['profile_message'])): ?>
    <?php $profileMessage = $_SESSION['profile_message']; unset($_SESSION['profile_message']); ?>
        <div class="alert alert-<?= e($profileMessage['type']) ?> alert-dismissible fade show"
            role="alert">
            <?= e($profileMessage['text']) ?>
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Đóng"></button>
        </div>
    <?php endif; ?>
    <div class="mb-4">
        <h2 class="fw-bold">Hồ sơ cá nhân</h2>
        <p class="text-secondary">
            Quản lý thông tin, lịch sử đặt lịch và đánh giá của bạn.
        </p>
    </div>
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="list-group shadow-sm position-sticky" style="top: 100px;">
                <a href="#thong-tin"
                   class="list-group-item list-group-item-action">
                    <i class="fa-solid fa-user me-2"></i>
                    Thông tin cá nhân
                </a>
                <a href="#dat-lich"
                   class="list-group-item list-group-item-action">
                    <i class="fa-solid fa-calendar-check me-2"></i>
                    Lịch sử đặt lịch
                    <span class="badge bg-secondary float-end">
                        <?= count($bookings) ?>
                    </span>
                </a>
                <a href="#danh-gia"
                   class="list-group-item list-group-item-action">
                   <i class="fa-solid fa-star me-2"></i>
                    Đánh giá đã viết
                    <span class="badge bg-secondary float-end">
                        <?= count($reviews) ?>
                    </span>
                </a>
            </div>
        </div>
        <div class="col-lg-9">
            <section id="thong-tin"
                    class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fa-solid fa-user me-2"></i>
                    Thông tin cá nhân</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label text-secondary">
                            Họ và tên:
                        </label>
                        <div class="fw-semibold">
                            <?= e($user['full_name']) ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary">
                            Email:
                        </label>
                        <div class="fw-semibold">
                            <?= e($user['email']) ?>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-secondary">
                            Số điện thoại:
                        </label>
                        <div class="fw-semibold">
                            <?= e($user['phone']) ?: 'Chưa cập nhật' ?>
                        </div>
                    </div>

                    <a href="/profile/edit"
                       class="btn btn-primary-soft">
                        Cập nhật thông tin
                    </a>
                </div>
            </section>
            <section id="dat-lich" class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fa-solid fa-calendar-check me-2"></i>
                        Lịch sử đặt lịch
                    </h5>
                </div>
                <div class="card-body p-2">
                    <?php if (empty($bookings)): ?>
                        <div class="text-center py-2">
                            <i class="fa-solid fa-calendar-xmark fa-2x text-secondary mb-2"></i>
                            <p class="fw-semibold">
                                Bạn chưa có lịch đặt bàn nào.
                            </p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nhà hàng</th>
                                        <th>Thời gian</th>
                                        <th>Số người</th>
                                        <th>Trạng thái</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($bookings as $booking): ?>
                                        <?php
                                        [$statusText, $statusClass]
                                            = $bookingModel->bookingStatus(
                                                $booking['booking_status']
                                            );
                                        ?>
                                        <tr data-booking-id="<?= (int) $booking['id'] ?>">
                                            <td>
                                                <div class="fw-semibold">
                                                    <?= e($booking['restaurant_name']) ?>
                                                </div>
                                                <small class="text-secondary">
                                                    <?= e($booking['restaurant_address']) ?>
                                                </small>
                                            </td>
                                            <td>
                                                <div class="fw-semibold">
                                                    <?= date(
                                                        'd/m/Y',
                                                        strtotime($booking['booking_time'])
                                                    ) ?>
                                                </div>
                                                <small class="text-secondary">
                                                    <?= date(
                                                        'H:i',
                                                        strtotime($booking['booking_time'])
                                                    ) ?>
                                                </small>
                                            </td>
                                            <td>
                                                <i class="fa-solid fa-users me-1"></i>
                                                <?= (int) $booking['party_size'] ?> người
                                            </td>
                                            <td>
                                                <span class="badge <?= e($statusClass) ?>" data-booking-status>
                                                    <?= e($statusText) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php
                                                    $canCancel =
                                                        in_array(
                                                            $booking['booking_status'],
                                                            ['pending', 'confirmed'],
                                                            true
                                                        )
                                                        && strtotime($booking['booking_time']) > time();
                                                ?>
                                                <?php if ($canCancel): ?>
                                                    <form action="/booking/cancel"
                                                        method="POST"
                                                        onsubmit="return confirm('Bạn có chắc chắn muốn hủy đặt bàn này không?');">
                                                        <input type="hidden"
                                                            name="booking_id"
                                                            value="<?= (int) $booking['id'] ?>">
                                                        <input type="hidden"
                                                            name="csrf_token"
                                                            value="<?= e($csrfToken) ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            Hủy đặt bàn
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <span class="text-secondary small">—</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                    <small class="text-secondary mb-0">
                        Lịch sử đặt lịch sẽ hiển thị tại đây.
                    </small>
                </div>
            </section>
            <?php if (!empty($_SESSION['booking_success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= e($_SESSION['booking_success']) ?>
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['booking_success']); ?>
            <?php endif; ?>
            <?php if (!empty($_SESSION['booking_error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= e($_SESSION['booking_error']) ?>
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['booking_error']); ?>
            <?php endif; ?>
            <section id="danh-gia"
                     class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fa-solid fa-star me-2"></i> Đánh giá đã viết</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($reviews)): ?>
                        <div class="text-center py-2">
                            <i class="fa-regular fa-star fa-2x text-secondary mb-2"></i>
                            <h6 class="fw-semibold">
                                Bạn chưa viết đánh giá nào.
                            </h6>
                            <p class="text-secondary">
                                Hãy chia sẻ trải nghiệm của bạn sau khi dùng bữa.
                            </p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($reviews as $review): ?>
                            <?php
                            [$reviewText, $reviewClass]
                                = $reviewModel->reviewStatus(
                                    $review['review_status']
                                );
                            ?>
                            <div class="border rounded-3 p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                    <div>
                                        <h6 class="fw-bold mb-1">
                                            <?= e($review['restaurant_name']) ?>
                                        </h6>
                                        <small class="text-secondary">
                                            <?= e($review['restaurant_address']) ?>
                                        </small>
                                    </div>
                                    <span class="badge <?= e($reviewClass) ?>">
                                        <?= e($reviewText) ?>
                                    </span>
                                </div>
                                <div class="text-warning my-2">
                                    <?php
                                        $rating = (int) $review['rating'];
                                    ?>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <?php if ($i <= $rating): ?>
                                            <i class="fa-solid fa-star"></i>
                                        <?php else: ?>
                                            <i class="fa-regular fa-star"></i>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                    <span class="text-dark fw-semibold ms-1">
                                        <?= $rating ?>/5
                                    </span>
                                </div>
                                <p class="mb-2"
                                   style="white-space: pre-line;"><?= e($review['comment']) ?></p>
                                <small class="text-secondary">
                                    <i class="fa-regular fa-clock me-1"></i>
                                    <?= date(
                                        'd/m/Y H:i',
                                        strtotime($review['created_at'])
                                    ) ?>
                                </small>
                                <div class="mt-3">
                                    <a href="/review/edit?id=<?= (int) $review['id'] ?>"
                                       class="btn btn-sm btn-outline-danger">
                                        <i class="fa-regular fa-pen-to-square me-1"></i>
                                        Chỉnh sửa đánh giá
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <small class="text-secondary mb-0">
                        Các đánh giá của bạn sẽ hiển thị tại đây.
                    </small>
                </div>
            </section>
        </div>
    </div>
</main>
<?php $this->stop(); ?>