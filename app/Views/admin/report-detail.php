<?php $this->layout('layouts/admin'); ?>
<?php $this->start('main'); ?>
<div class="container-fluid py-4">
    <div class="d-flex align-items-center mb-4 gap-3">
        <a href="/admin/reports" class="owner-back-btn" aria-label="Quay lại trang chủ">
            <i class="fa-solid fa-2x fa-arrow-left" style="color: #940000;"></i>
        </a>
        <div>
            <h2 class="fw-bold">Chi tiết báo cáo</h2>
            <p class="text-secondary mb-0">
                Kiểm tra thông tin trước khi xử lý vi phạm.
            </p>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Thông tin báo cáo</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <strong>Trạng thái:</strong>
                    <?= e($report['report_status']) ?>
                </div>
                <div class="col-md-6">
                    <strong>Người báo cáo:</strong>
                    <?= e($report['reporter_name']) ?>
                </div>
                <div class="col-md-6">
                    <strong>Email:</strong>
                    <?= e($report['reporter_email']) ?>
                </div>
                <div class="col-md-6">
                    <strong>Thời gian:</strong>
                    <?= e(date('d/m/Y H:i', strtotime($report['created_at']))) ?>
                </div>
                <div class="col-md-6">
                    <strong>Đối tượng:</strong>
                    <?= $report['target_type'] === 'review'
                        ? 'Đánh giá'
                        : 'Nhà hàng' ?>
                </div>
                <div class="col-12">
                    <strong>Lý do báo cáo:</strong>
                    <p class="mb-0"><?= e($report['reason']) ?></p>
                </div>
                <div class="col-12">
                    <strong>Mô tả:</strong>
                    <p class="mb-0" style="white-space: pre-line">
                        <?= e($report['description'] ?? 'Không có mô tả thêm.') ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Đối tượng bị báo cáo</h5>
            <?php if ($report['target_type'] === 'review'): ?>
                <p>
                    <strong>Đánh giá của khách hàng:</strong>
                </p>
                <div class="text-warning mb-2">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fa-<?= $i <= (int) $report['review_rating']
                            ? 'solid'
                            : 'regular' ?> fa-star"></i>
                    <?php endfor; ?>
                </div>
                <div class="bg-light rounded p-3">
                    <?= e($report['review_comment'] ?? '') ?>
                </div>
            <?php else: ?>
                <p>
                    <strong>Tên nhà hàng:</strong>
                    <?= e($report['restaurant_name'] ?? '') ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
    <?php if ($report['report_status'] === 'pending'): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Xử lý báo cáo</h5>
                <div class="d-flex flex-wrap gap-3">
                    <form action="/admin/reports/approve" method="POST">
                        <input type="hidden" name="csrf_token"
                        value="<?= e($_SESSION['csrf_token'] ?? '') ?>">    
                        <input type="hidden" name="id"
                                value="<?= (int) $report['id'] ?>">
                        <button type="submit" class="btn btn-success">
                            <i class="fa-solid fa-check me-1"></i>
                            Duyệt báo cáo
                        </button>
                    </form>
                    <form action="/admin/reports/reject" method="POST">
                        <input type="hidden" name="csrf_token"
                            value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
                        <input type="hidden" name="id"
                               value="<?= (int) $report['id'] ?>">
                        <button type="submit" class="btn btn-danger">
                            <i class="fa-solid fa-xmark me-1"></i>
                            Từ chối báo cáo
                        </button>
                    </form>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            Báo cáo này đã được xử lý.
        </div>
    <?php endif; ?>
</div>
<?php $this->stop(); ?>
