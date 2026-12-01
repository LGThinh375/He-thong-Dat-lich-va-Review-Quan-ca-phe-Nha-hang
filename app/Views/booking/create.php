<?php $this->layout('layouts/user');
$this->start('main');?>
<main class="section-space">
    <div class="container" style="max-width: 760px">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="/">Trang chủ</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="/restaurant?id=<?= (int)$restaurant['id'] ?>">
                        <?= e($restaurant['name']) ?>
                    </a>
                </li>
                <li class="breadcrumb-item active">
                    Đặt bàn
                </li>
            </ol>
        </nav>
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">
                <h2 class="mb-2">Đặt bàn</h2>
                <p class="text-muted mb-4">
                    Điền thông tin bên dưới để gửi yêu cầu đặt bàn.
                </p>
                <div class="alert alert-light border rounded-3 mb-4">
                    <h5 class="mb-1">
                        <?= e($restaurant['name']) ?>
                    </h5>
                    <p class="mb-0 text-muted">
                        <i class="fa-solid fa-location-dot me-1"></i>
                        <?= e($restaurant['address']) ?>,
                        <?= e($restaurant['area']) ?>
                    </p>
                </div>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <form method="post" action="/booking">
                    <input type="hidden"
                           name="csrf_token"
                           value="<?= e($csrfToken) ?>">
                    <input type="hidden"
                           name="restaurant_id"
                           value="<?= (int)$restaurant['id'] ?>">
                    <div class="mb-3">
                        <label for="booking_time" class="form-label">
                            Ngày và giờ đến <span class="text-danger">*</span>
                        </label>
                        <input
                            type="datetime-local"
                            class="form-control"
                            id="booking_time"
                            name="booking_time"
                            min="<?= e((new DateTimeImmutable(
                                'now',
                                new DateTimeZone('Asia/Ho_Chi_Minh')
                            ))->format('Y-m-d\TH:i')) ?>"
                            value="<?= e($old['booking_time'] ?? '') ?>"
                            required>
                    </div>
                    <div class="mb-3">
                        <label for="party_size" class="form-label">
                            Số lượng khách <span class="text-danger">*</span>
                        </label>
                        <input
                            type="number"
                            class="form-control"
                            id="party_size"
                            name="party_size"
                            min="1"
                            max="50"
                            value="<?= e((string)($old['party_size'] ?? '2')) ?>"
                            required>
                        <small class="text-muted">
                            Số lượng từ 1 đến 50 người.
                        </small>
                    </div>

                    <div class="mb-4">
                        <label for="note" class="form-label">
                            Ghi chú
                        </label>

                        <textarea
                            class="form-control"
                            id="note"
                            name="note"
                            rows="4"
                            maxlength="1000"
                            placeholder="Ví dụ: Muốn ngồi gần cửa sổ..."><?= e($old['note'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="/restaurant?id=<?= (int)$restaurant['id'] ?>"
                           class="btn btn-outline-secondary flex-fill">
                            Quay lại
                        </a>

                        <button type="submit"
                                class="btn btn-primary-soft flex-fill">
                            <i class="fa-regular fa-calendar-check me-2"></i>
                            Gửi yêu cầu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
<?php $this->stop(); ?>