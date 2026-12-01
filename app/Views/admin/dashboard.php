<?php $this->layout('layouts/admin'); ?>

<?php $this->start('main'); ?>

<main class="container-fluid py-4 px-lg-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h2 class="fw-bold mb-1">Tổng quan hệ thống</h2>
            <p class="text-secondary mb-0">
                Chào mừng Admin đến với hệ thống quản trị Chạm Vị.
            </p>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-user-shield fs-5" style="color: #940000;"></i>
                    <span class="fw-semibold text-dark">
                        <?= e($_SESSION['full_name'] ?? 'Admin') ?>
                    </span>
            </div>
            <form action="/logout" method="POST">
                <input type="hidden"
                    name="csrf_token"
                    value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
                <button type="submit"
                        class="btn w-100 text-white"
                        style="background-color: #940000;">
                    <i class="fa-solid fa-right-from-bracket me-2"></i>
                    Đăng xuất
                </button>
            </form>
        </div>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-secondary mb-2">
                                Tổng tài khoản
                            </p>
                            <h3 class="fw-bold mb-0">
                                <?= $totalUsers ?>
                            </h3>
                        </div>
                        <div class="rounded-3 p-3"
                             style="background-color: #f8e6e6;
                                    color: #940000;">
                            <i class="fa-solid fa-users fa-xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between
                                align-items-center">
                        <div>
                            <p class="text-secondary mb-2">
                                Nhà hàng hoạt động
                            </p>
                            <h3 class="fw-bold mb-0">
                                <?= $totalRestaurants ?>
                            </h3>
                        </div>
                        <div class="rounded-3 p-3
                                    bg-success-subtle text-success">
                            <i class="fa-solid fa-store fa-xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-secondary mb-2">
                                Tổng lượt đặt lịch
                            </p>
                            <h3 class="fw-bold mb-0">
                                <?= $totalBookings ?>
                            </h3>
                        </div>
                        <div class="rounded-3 p-3 bg-warning-subtle text-warning">
                            <i class="fa-solid fa-calendar-check fa-xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-secondary mb-2">
                                Tổng đánh giá
                            </p>
                            <h3 class="fw-bold mb-0">
                                <?= (int) $totalReviews ?>
                            </h3>
                        </div>
                        <div class="rounded-3 p-3 bg-primary-subtle text-primary">
                            <i class="fa-solid fa-star fa-xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="fa-solid fa-calendar-check me-2" style="color: #940000;"></i>
                Đặt lịch gần đây
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Khách hàng</th>
                            <th>Nhà hàng</th>
                            <th>Thời gian</th>
                            <th>Số người</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody id="booking-table-body" data-booking-table data-booking-view="dashboard">
                        <?php if (empty($recentBookings)): ?>
                            <tr>
                                <td colspan="5"
                                    class="text-center text-secondary py-4">
                                    Chưa có dữ liệu đặt lịch.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recentBookings as $booking): ?>
                                <?php
                                [$statusText, $statusClass]
                                    = $bookingModel->bookingStatus(
                                        $booking['booking_status']
                                    );
                                ?>
                                <tr>
                                    <td class="fw-semibold">
                                        <?= e($booking['full_name']) ?>
                                    </td>
                                    <td>
                                        <?= e($booking['restaurant_name']) ?>
                                    </td>
                                    <td>
                                        <?= date(
                                            'd/m/Y H:i', strtotime($booking['booking_time'])
                                        ) ?>
                                    </td>
                                    <td>
                                        <?= (int) $booking['party_size'] ?>
                                        người
                                    </td>
                                    <td>
                                        <span class="badge <?= e($statusClass) ?>">
                                            <?= e($statusText) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="fa-solid fa-star me-2"  style="color: #940000;"></i>
                    Đánh giá gần đây
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Khách hàng</th>
                            <th>Nhà hàng</th>
                            <th>Đánh giá</th>
                            <th>Nội dung</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentReviews)): ?>
                            <tr>
                                <td colspan="5"
                                    class="text-center text-secondary py-4">
                                    Chưa có dữ liệu đánh giá.
                                </td>
                            </tr>
                        <?php else: ?>


                            <?php foreach ($recentReviews as $review): ?>

                                <?php
                                [$statusText, $statusClass]
                                    = $reviewModel->reviewStatus(
                                        $review['review_status']
                                    );
                                ?>

                                <tr>

                                    <td class="fw-semibold">
                                        <?= e($review['full_name']) ?>
                                    </td>

                                    <td>
                                        <?= e($review['restaurant_name']) ?>
</td>

                                    <td class="text-warning">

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

                                    </td>

                                    <td style="max-width: 250px;">

                                        <div class="text-truncate"
                                             style="max-width: 250px;">

                                            <?= e($review['comment']) ?>

                                        </div>

                                    </td>

                                    <td>

                                        <span class="badge <?= e($statusClass) ?>">
                                            <?= e($statusText) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<?php $this->stop(); ?>