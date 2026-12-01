<!doctype html>
<html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Khám phá quán cà phê, nhà hàng và đặt lịch dễ dàng. Xem đánh giá thực tế trước khi lựa chọn.">
        <title>Chạm Vị — Khám phá quán ngon</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
        <link href="/css/style.css" rel="stylesheet">
    </head>
    <body>
        <?php
        $isLoggedIn = isset($_SESSION['user_id']);
        ?>
        <nav class="navbar navbar-expand-lg navbar-light site-navbar sticky-top">
            <div class="container">
                <a class="navbar-brand brand-mark" href="/"><span class="brand-icon"><i class="fa-solid fa-mug-hot"></i></span> Chạm<span>Vị</span></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Mở menu"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link active" href="/">Trang chủ</a></li>
                        <li class="nav-item"><a class="nav-link" href="/#dia-diem">Khám phá</a></li>
                        <li class="nav-item"><a class="nav-link" href="/#loi-ich">Về chúng tôi</a></li>
                    </ul>
                    <?php if ($isLoggedIn): ?>
                        <div class="dropdown">
                            <button
                                class="btn btn-light position-relative"
                                type="button"
                                id="notificationBell"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="fa-solid fa-bell" style="color: #940000;"></i>
                                <span
                                    id="notificationCount"
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none">
                                    0
                                </span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end p-2 shadow"
                                style="width: 320px;">
                                <div class="d-flex justify-content-between px-2 py-2">
                                    <strong>Thông báo</strong>
                                    <button
                                        type="button"
                                        class="btn btn-link btn-sm p-0"
                                        style="color: #940000";
                                        id="clearNotifications">
                                        Xóa danh sách
                                    </button>
                                </div>
                                <hr class="my-1">
                                <div id="notificationList">
                                    <p class="empty-notification text-secondary small text-center py-3 mb-0">
                                        Chưa có thông báo
                                    </p>
                                </div>
                            </div>
                        </div>
                        <?php if (($_SESSION['role'] ?? '') === 'owner'): ?>
                            <a href="/owner/" class="btn btn-login">Dashboard chủ quán</a>
                        <?php elseif (($_SESSION['role'] ?? '') === 'customer'): ?>
                            <a href="/profile" class="btn btn-login">Xem thông tin</a>
                        <?php endif; ?>
                        <form action="/logout" method="POST">
                            <button type="submit" class="btn btn-primary-soft">
                                Đăng xuất
                            </button>
        </form>
                    <?php else: ?>
                        <a href="/login" class="btn btn-login">Đăng nhập</a>
                        <a href="/register" class="btn btn-primary-soft">Tạo tài khoản</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>

        <main>
            <?= $this->section('main') ?>
        </main>
        
        <footer class="site-footer"><div class="container"><div class="footer-main"><a class="navbar-brand brand-mark" href="/"><span class="brand-icon"><i class="fa-solid fa-mug-hot"></i></span> Chạm<span>Vị</span></a><p>Tìm một nơi hay. Tạo một khoảnh khắc đáng nhớ.</p><div class="footer-links"><a href="/">Trang chủ</a><a href="/#dia-diem">Khám phá</a><a href="/#loi-ich">Về chúng tôi</a><a href="/login">Đăng nhập</a></div></div><div class="footer-bottom"><span>© <?= date('Y') ?> Chạm Vị. Dự án học phần CT275.</span><span>Made for good moments <i class="fa-solid fa-heart"></i></span></div></div></footer>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <?php if (($_SESSION['role'] ?? '') === 'customer'): ?>
            <script src="/sse/customer-booking-events.js"></script>
        <?php endif; ?>    </body>
</html>