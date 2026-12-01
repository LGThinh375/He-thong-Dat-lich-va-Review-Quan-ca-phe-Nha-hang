<?php $this->layout('layouts/admin'); ?>
<?php $this->start('main'); ?>
<main>
    <div class="container py-4">
       <div class="owner-page-header d-flex align-items-start gap-3">
            <a href="/admin/dashboard" class="owner-back-btn" aria-label="Quay lại trang chủ">
                <i class="fa-solid fa-2x fa-arrow-left" style="color: #940000;"></i>
            </a>
            <div>
                <h2 class="fw-bold mb-1">Quản lý vi phạm</h2>
                <p class="text-secondary mb-0">
                    Theo dõi và xử lý các báo cáo từ người dùng.
                </p>
            </div>
        </div>
        <?php if (!empty($_SESSION['admin_message'])): ?>
            <div class="alert alert-info alert-dismissible fade show">
                <?= e($_SESSION['admin_message']) ?>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                ></button>
            </div>
            <?php unset($_SESSION['admin_message']); ?>
        <?php endif; ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Mã</th>
                                <th>Người báo cáo</th>
                                <th>Đối tượng</th>
                                <th>Lý do</th>
                                <th>Thời gian</th>
                                <th>Trạng thái</th>
                                <th class="text-center">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($reports)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-secondary">
                                    Chưa có báo cáo nào.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($reports as $report): ?>
                                <tr>
                                    <td>
                                        #<?= (int) $report['id'] ?>
                                    </td>
                                    <td>
                                        <?= e($report['reporter_name']) ?>
                                    </td>
                                    <td>
                                        <?php if ($report['target_type'] === 'review'): ?>
                                            <span class="badge text-bg-primary">
                                                Đánh giá
                                            </span>
                                        <?php else: ?>
                                            <span class="badge text-bg-warning">
                                                Nhà hàng
                                            </span>
                                        <?php endif; ?>

                                        <div class="small text-secondary mt-1">
                                            <?= e($report['restaurant_name']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?= e($report['reason']) ?>
                                    </td>
                                    <td>
                                        <?= !empty($report['created_at'])
                                            ? date(
                                                'd/m/Y H:i',
                                                strtotime($report['created_at'])
                                            )
                                            : '' ?>
                                    </td>
                                    <td>
                                        <?php if ($report['report_status'] === 'pending'): ?>
                                            <span class="badge text-bg-warning">
                                                Chờ xử lý
                                            </span>
                                        <?php elseif ($report['report_status'] === 'approved'): ?>
                                            <span class="badge text-bg-success">
                                                Đã duyệt
                                            </span>
                                        <?php else: ?>
                                            <span class="badge text-bg-secondary">
                                                Đã từ chối
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a
                                            href="/admin/reports/detail?id=<?= (int) $report['id'] ?>"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            Xem chi tiết
                                        </a>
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
</main>
<?php $this->stop(); ?>