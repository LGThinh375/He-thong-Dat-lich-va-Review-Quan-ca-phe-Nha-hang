<?php $this->layout('layouts/user');
$this->start('main');?>
<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
            <div class="card register-card shadow-sm">
                <div class="card-body p-4 p-md-4">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold mb-2">Đăng nhập</h3>
                    </div>
                    <?php if ($error !== ''): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>
                    <?php if (($_GET['registered'] ?? '') === 'owner'): ?>
                        <div class="alert alert-success">
                            Đăng ký chủ quán thành công. Vui lòng đăng nhập để vào Dashboard.
                        </div>
                    <?php endif; ?>

                    <form action="/login" method="POST">
                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(
                                $_SESSION['csrf_token'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                        >

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">
                                Email:
                            </label>
                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                value="<?= htmlspecialchars(
                                    $email,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                placeholder="Nhập email"
                                required
                            >
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold">
                                Mật khẩu:
                            </label>
                            <input
                                type="password"
                                class="form-control"
                                id="password"
                                name="password"
                                placeholder="Nhập mật khẩu"
                                required
                            >
                        </div>
                        <button type="submit" class="btn btn-primary-soft w-100">
                            Đăng nhập
                        </button>
                    </form>
                    <p class="text-center mt-4 mb-0">
                        Chưa có tài khoản?
                        <a href="/register" class="logo-link fw-bold">Đăng ký</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>
<?php $this->stop(); ?>