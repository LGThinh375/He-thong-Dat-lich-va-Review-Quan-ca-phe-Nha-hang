<?php $this->layout('layouts/owner'); ?>
<?php $this->start('main'); ?>
<div class="container-fluid px-3 px-lg-4 py-4">
    <div class="owner-page-header d-flex align-items-start gap-3">
        <a href="/owner" class="owner-back-btn" aria-label="Quay lại trang chủ">
            <i class="fa-solid fa-2x fa-arrow-left" style="color: #940000;"></i>
        </a>
        <div class="flex-grow-1">
            <h1 class="owner-page-title">
                Quản lý đặt bàn
            </h1>
            <p class="owner-page-description">
                Theo dõi và xử lý các yêu cầu đặt bàn tại nhà hàng của bạn.
            </p>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h2 class="h5 fw-bold mb-0">
                Danh sách yêu cầu đặt bàn
            </h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Khách hàng</th>
                            <th>Nhà hàng</th>
                            <th>Ngày giờ</th>
                            <th>Số khách</th>
                            <th>Ghi chú</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody  id="booking-table-body"
                            data-booking-table
                            data-booking-view="owner"
                            data-csrf-token="<?= e($csrfToken) ?>">
                        <?php if (empty($bookings)): ?>
                            <tr id="empty-booking-row">
                                <td colspan="7" class="text-center py-4 text-secondary">
                                    Chưa có lượt đặt bàn nào
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($bookings as $booking): ?>
                                <?php
                                [$statusText, $statusClass] =
                                    $bookingModel->bookingStatus(
                                        $booking['booking_status']
                                    );
                                    $isCancelRequested = str_contains(
                                        $booking['owner_note'] ?? '',
                                        '[[CANCEL_REQUESTED]]'
                                    );
                                ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold">
                                            <?= e($booking['customer_name']) ?>
                                        </div>
                                        <small class="text-secondary">
                                            <?= e($booking['customer_phone'] ?? '') ?>
                                        </small>
                                        <br>
                                        <small class="text-secondary">
                                            <?= e($booking['customer_email'] ?? '') ?>
                                        </small>
                                    </td>
                                    <td>
                                        <?= e($booking['restaurant_name']) ?>
                                    </td>
                                    <td class="text-nowrap">
                                        <?= date(
                                            'd/m/Y H:i',
                                            strtotime($booking['booking_time'])
                                        ) ?>
                                    </td>
                                    <td>
                                        <?= (int)$booking['party_size'] ?> người
                                    </td>
                                    <td style="max-width:200px;">
                                        <?= e($booking['note'] ?: 'Không có') ?>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column align-items-start gap-2">
                                            <span class="badge <?= e($statusClass) ?>">
                                                <?= e($statusText) ?>
                                            </span>
                                            <?php if ($isCancelRequested): ?>
                                                <span class="badge bg-warning text-dark">
                                                    <i class="fa-solid fa-clock me-1"></i>
                                                    Khách yêu cầu hủy
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if (
                                            $booking['booking_status'] === 'confirmed'
                                            && $isCancelRequested
                                        ): ?>
                                            <div class="d-flex gap-2 flex-wrap">

                                                <form method="POST"
                                                    action="/owner/booking/cancel/approve"
                                                    onsubmit="return confirm('Bạn đồng ý hủy lượt đặt bàn này?');">

                                                    <input type="hidden"
                                                        name="csrf_token"
                                                        value="<?= e($csrfToken) ?>">

                                                    <input type="hidden"
                                                        name="booking_id"
                                                        value="<?= (int) $booking['id'] ?>">

                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fa-solid fa-check me-1"></i>
                                                        Đồng ý hủy
                                                    </button>
                                                </form>

                                                <form method="POST"
                                                    action="/owner/booking/cancel/reject"
                                                    onsubmit="return confirm('Bạn không đồng ý yêu cầu hủy này?');">
                                                    <input type="hidden"
                                                        name="csrf_token"
                                                        value="<?= e($csrfToken) ?>">
                                                    <input type="hidden"
                                                        name="booking_id"
                                                        value="<?= (int) $booking['id'] ?>">
                                                    <button type="submit"
                                                            class="btn btn-outline-secondary btn-sm">
                                                        <i class="fa-solid fa-xmark me-1"></i>
                                                        Từ chối
                                                    </button>
                                                </form>
                                            </div>
                                        <?php elseif ($booking['booking_status'] === 'pending'): ?>
                                            <div class="d-flex gap-2">
                                                <form method="POST" action="/owner/bookings/status">
                                                    <input type="hidden"
                                                        name="csrf_token"
                                                        value="<?= e($csrfToken) ?>">
                                                    <input type="hidden"
                                                        name="booking_id"
                                                        value="<?= (int) $booking['id'] ?>">
                                                    <input type="hidden"
                                                        name="booking_status"
                                                        value="confirmed">
                                                    <button type="submit" class="btn btn-success btn-sm">
                                                        <i class="fa-solid fa-check me-1"></i>
                                                        Xác nhận
                                                    </button>
                                                </form>
                                                <form method="POST" action="/owner/bookings/status">
                                                    <input type="hidden"
                                                        name="csrf_token"
                                                        value="<?= e($csrfToken) ?>">
                                                    <input type="hidden"
                                                        name="booking_id"
                                                        value="<?= (int) $booking['id'] ?>">
                                                    <input type="hidden"
                                                        name="booking_status"
                                                        value="rejected">
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fa-solid fa-xmark me-1"></i>
                                                        Từ chối
                                                    </button>
                                                </form>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-secondary">Đã xử lý</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $this->stop(); ?>
