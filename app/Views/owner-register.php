<?php $this->layout('layouts/user'); ?>
<?php $this->start('main'); ?>
<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">

            <div class="card register-card shadow-sm">
                <div class="card-body p-4 p-md-4">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold mb-2">Đăng ký tài khoản chủ quán</h3>
                        <p class="text-secondary small mb-0">
                            Tham gia Chạm Vị để quản lý địa điểm và theo dõi hoạt động kinh doanh
                        </p>
                    </div>

                    <?php if (!empty($error['general'])): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error['general']) ?>
                        </div>
                    <?php endif; ?>

                    <form action="/owner/register" method="POST">
                        <input type="hidden" name="csrf_token"
                               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fa-solid fa-user"></i>
                                </span>
                                <input type="text"
                                       class="form-control"
                                       name="full_name"
                                       placeholder="Họ và tên *"
                                       value="<?= htmlspecialchars($full_name ?? '') ?>"
                                       required>
                            </div>
                            <?php if (!empty($error['full_name'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($error['full_name']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fa-solid fa-envelope"></i>
                                </span>
                                <input type="email"
                                       class="form-control"
                                       name="email"
                                       placeholder="Email *"
                                       value="<?= htmlspecialchars($email ?? '') ?>"
                                       required>
                            </div>
                            <?php if (!empty($error['email'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($error['email']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fa-solid fa-phone"></i>
                                </span>
                                <input type="tel"
                                       class="form-control"
                                       name="phone"
                                       placeholder="Số điện thoại *"
                                       value="<?= htmlspecialchars($phone ?? '') ?>"
                                       required>
                            </div>
                            <?php if (!empty($error['phone'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($error['phone']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fa-solid fa-lock"></i>
                                </span>
                                <input type="password"
                                       class="form-control"
                                       name="password"
                                       placeholder="Mật khẩu *"
                                       required>
                            </div>
                            <?php if (!empty($error['password'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($error['password']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-4">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fa-solid fa-shield-halved"></i>
                                </span>
                                <input type="password"
                                       class="form-control"
                                       name="confirm_password"
                                       placeholder="Xác nhận mật khẩu *"
                                       required>
                            </div>
                            <?php if (!empty($error['confirm_password'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($error['confirm_password']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-primary-soft w-100">
                            Đăng ký
                        </button>
                    </form>
                    <p class="text-center text-secondary small mt-4 mb-0">
                        Đã có tài khoản?
                        <a href="/login"
                           class="login-link fw-bold text-decoration-none">
                            Đăng nhập
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>
<?php $this->stop(); ?>