<?php
$this->layout('layouts/user');
$this->start('main');
$fullName = $oldInput['full_name'] ?? $user['full_name'];
$email = $oldInput['email'] ?? $user['email'];
$phone = $oldInput['phone'] ?? $user['phone'];
?>
<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h4 class="fw-bold mb-0">
                        <i class="fa-solid fa-user-pen me-2"></i>
                        Cập nhật thông tin cá nhân
                    </h4>
                </div>
                <div class="card-body p-4">
                    <?php if (!empty($message)): ?>
                        <div class="alert alert-<?= e($message['type']) ?>">
                            <?= e($message['text']) ?>
                        </div>
                    <?php endif; ?>

                    <form action="/profile/update" method="POST">
                        <input type="hidden"
                               name="csrf_token"
                               value="<?= e($csrfToken) ?>">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Họ và tên
                            </label>
                            <input type="text"
                                   name="full_name"
                                   class="form-control"
                                   value="<?= e($fullName) ?>"
                                   maxlength="100"
                                   required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Email
                            </label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="<?= e($email) ?>"
                                   required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Số điện thoại
                            </label>
                            <input type="tel"
                                   name="phone"
                                   class="form-control"
                                   value="<?= e($phone ?? '') ?>"
                                   placeholder="Nhập số điện thoại">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit"
                                    class="btn btn-primary-soft">
                                <i class="fa-solid fa-floppy-disk me-1"></i>
                                Lưu thay đổi
                            </button>
                            <a href="/profile"
                               class="btn btn-outline-secondary">
                                Hủy
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php $this->stop(); ?>
