<?php $this->layout('layouts/owner'); ?>
<?php $this->start('main'); ?>

<div class="container-fluid px-3 px-lg-4 py-4">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div>
            <span class="text-uppercase small fw-bold" style="letter-spacing: .12em; color: #940000;">KHU VỰC CHỦ QUÁN</span>
            <h1 class="h2 fw-bold mt-1 mb-1">Dashboard</h1>
            <p class="text-secondary mb-0">
                Xin chào <?= e($_SESSION['full_name'] ?? 'Chủ quán') ?>,
                đây là tình hình hoạt động của các địa điểm bạn quản lý.
            </p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="/owner/restaurants" class="btn btn-outline-primary">
                <i class="fa-solid fa-store me-1"></i> Quản lý quán
            </a>

            <a href="/owner/bookings" class="btn btn-outline-primary">
                <i class="fa-solid fa-calendar-check me-1"></i>
                Quản lý đặt bàn
            </a>
            <a href="/owner/restaurants/create" class="btn btn-primary-soft">
                <i class="fa-solid fa-plus me-1"></i> Thêm quán
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary small mb-2">Quán đang quản lý</div>
                        <div class="h2 fw-bold mb-0"><?= (int)$totalRestaurants ?></div>
                    </div>
                    <span class="rounded-3 p-3" style="background:#f8e6e6;color:#940000;"><i class="fa-solid fa-store fa-xl"></i></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary small mb-2">Tổng lượt đặt bàn</div>
                        <div class="h2 fw-bold mb-0"><?= (int)$totalBookings ?></div>
                    </div>
                    <span class="rounded-3 p-3 bg-primary-subtle text-primary"><i class="fa-solid fa-calendar-check fa-xl"></i></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary small mb-2">Đặt bàn chờ xác nhận</div>
                        <div class="h2 fw-bold mb-0"><?= (int)$pendingBookings ?></div>
                    </div>
                    <span class="rounded-3 p-3 bg-warning-subtle text-warning"><i class="fa-solid fa-hourglass-half fa-xl"></i></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary small mb-2">Tổng lượt đánh giá</div>
                        <div class="h2 fw-bold mb-0"><?= (int)$totalReviews ?></div>
                        <small class="text-secondary">
                            <i class="fa-solid fa-star text-warning me-1"></i>
                            <?= number_format((float)$averageRating, 1) ?>/5 điểm trung bình
                        </small>
                    </div>
                    <span class="rounded-3 p-3 bg-warning-subtle text-warning"><i class="fa-solid fa-star fa-xl"></i></span>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h2 class="h5 fw-bold mb-0"><i class="fa-solid fa-store me-2" style="color:#940000;"></i>Quán của tôi</h2>
        </div>
        <div class="card-body">
            <?php if (empty($restaurants)): ?>
                <div class="text-center py-4">
                    <i class="fa-solid fa-shop fa-2x text-secondary mb-3"></i>
                    <h3 class="h6 fw-bold">Bạn chưa có địa điểm nào</h3>
                    <p class="text-secondary mb-0">Các địa điểm được liên kết với tài khoản chủ quán sẽ hiển thị tại đây.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tên địa điểm</th>
                                <th>Khu vực</th>
                                <th>Giờ hoạt động</th>
                                <th>Đặt bàn</th>
                                <th>Đánh giá</th>
                                <th>Trạng thái</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($restaurants as $restaurant): ?>
                            <?php
                                $statusLabels = [
                                    'active' => ['Đang hiển thị', 'bg-success'],
                                    'draft' => ['Bản nháp', 'bg-warning text-dark'],
                                    'hidden' => ['Đang ẩn', 'bg-secondary']
                                ];
                                [$restaurantStatus, $restaurantStatusClass] =
                                    $statusLabels[$restaurant['restaurant_status']] ?? ['Không xác định', 'bg-secondary'];
                            ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= e($restaurant['name']) ?></div>
                                    <small class="text-secondary"><?= e(restaurantTypeLabel($restaurant['restaurant_type'])) ?></small>
                                </td>
                                <td>
                                    <div><?= e($restaurant['area']) ?></div>
                                    <small class="text-secondary"><?= e($restaurant['address']) ?></small>
                                </td>
                                <td class="text-nowrap">
                                    <?= e(formatTime($restaurant['opening_time'])) ?>
                                    –
                                    <?= e(formatTime($restaurant['closing_time'])) ?>
                                </td>
                                <td><?= (int)$restaurant['booking_count'] ?></td>
                                <td><?= (int)$restaurant['review_count'] ?></td>
                                <td><span class="badge <?= e($restaurantStatusClass) ?>"><?= e($restaurantStatus) ?></span></td>
                                <td>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <a href="/owner/restaurant/edit?id=<?= (int) $restaurant['id'] ?>"
                                        class="btn btn-sm btn-outline-primary">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                            Sửa
                                        </a>
                                        <a href="/owner/menu?restaurant_id=<?= (int) $restaurant['id'] ?>"
                                        class="btn btn-sm btn-outline-primary">
                                            <i class="fa-solid fa-utensils"></i>
                                            Thực đơn
                                        </a>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h2 class="h5 fw-bold mb-0"><i class="fa-solid fa-calendar-check me-2" style="color:#940000;"></i>Lượt đặt bàn gần đây</h2>
        </div>
        <div class="card-body">
            <?php if (empty($recentBookings)): ?>
                <div class="text-center text-secondary py-4">
                    <i class="fa-regular fa-calendar-xmark fa-2x mb-2"></i>
                    <p class="mb-0">Chưa có lượt đặt bàn nào tại các quán của bạn.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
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
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $this->stop(); ?>
