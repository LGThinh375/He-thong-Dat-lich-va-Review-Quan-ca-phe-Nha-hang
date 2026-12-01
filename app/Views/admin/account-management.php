<?php $this->layout('layouts/admin'); ?>
<?php $this->start('main'); ?>
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="owner-page-header d-flex align-items-start gap-3">
            <a href="/admin/dashboard" class="owner-back-btn" aria-label="Quay lại trang chủ">
                <i class="fa-solid fa-2x fa-arrow-left" style="color: #940000;"></i>
            </a>
            <div>
                <h2 class="fw-bold mb-1">Quản lý tài khoản</h2>
                <p class="text-secondary mb-0">
                    Quản lý thông tin và trạng thái người dùng
                </p>
            </div>
        </div>
    </div>
    <?php if (!empty($_SESSION['admin_message'])): ?>
        <div class="alert alert-info alert-dismissible fade show"
            role="alert">
            <?= e($_SESSION['admin_message']) ?>
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Đóng">
            </button>
        </div>
        <?php unset($_SESSION['admin_message']); ?>
    <?php endif; ?>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3"
                     style="background-color: #f8eaea; color: #940000;">
                    <i class="fa-solid fa-users fs-4"></i>
                </div>

                <div>
                    <p class="text-secondary mb-1">Tổng số tài khoản</p>
                    <h4 class="fw-bold mb-0">
                        <?= count($users) ?>
                    </h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Danh sách tài khoản</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <input
                    type="text"
                    id="searchUser"
                    class="form-control"
                    placeholder="Tìm kiếm theo tên hoặc email"
                >
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle"
                       id="userTable">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Họ và tên</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Vai trò</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $user): ?>
                        <?php
                        $roleText = match ($user['role']) {
                            'admin' => 'Quản trị viên',
                            'owner' => 'Chủ nhà hàng',
                            default => 'Khách hàng'
                        };
                        $statusText = match ($user['account_status']) {
                            'suspended' => 'Đã khóa',
                            default => 'Hoạt động'
                        };
                        $statusClass = match ($user['account_status']) {
                            'suspended' => 'danger',
                            default => 'success'
                        };
                        ?>
                        <tr>
                            <td><?= e((string)$user['id']) ?></td>
                            <td class="fw-semibold">
                                <?= e($user['full_name']) ?>
                            </td>
                            <td><?= e($user['email']) ?></td>
                            <td>
                                <?= e($user['phone'] ?? 'Chưa cập nhật') ?>
                            </td>
                            <td>
                                <span class="badge bg-secondary">
                                    <?= e($roleText) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?= $statusClass ?>">
                                    <?= e($statusText) ?>
                                </span>
                            </td>
                            <td>
                                <?= date(
                                    'd/m/Y',
                                    strtotime($user['created_at'])
                                ) ?>
                            </td>
                            <td>
                                <?php if ($user['role'] !== 'admin'
                                    && (int) $user['id'] !== (int) $_SESSION['user_id']): ?>
                                    <form action="/admin/account-management/status"
                                        method="POST"
                                        onsubmit="return confirm('Bạn có chắc muốn thay đổi trạng thái tài khoản này?');">
                                        <input type="hidden"
                                            name="csrf_token"
                                            value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
                                        <input type="hidden"
                                            name="user_id"
                                            value="<?= e((string) $user['id']) ?>">
                                        <?php if ($user['account_status'] === 'active'): ?>
                                            <input type="hidden"
                                                name="status"
                                                value="suspended">
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">
                                                <i class="fa-solid fa-lock me-1"></i>
                                                Khóa
                                            </button>
                                        <?php else: ?>
                                            <input type="hidden"
                                                name="status"
                                                value="active">
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-success">
                                                <i class="fa-solid fa-lock-open me-1"></i>
                                                Mở khóa
                                            </button>
                                        <?php endif; ?>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted small">Không khả dụng</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="8"
                                class="text-center text-secondary py-4">
                                Chưa có tài khoản nào.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    document.getElementById('searchUser').addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll('#userTable tbody tr');
        rows.forEach(function (row) {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    });
</script>
<?php $this->stop(); ?>
