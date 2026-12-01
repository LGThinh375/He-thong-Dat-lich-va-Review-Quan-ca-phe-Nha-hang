<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Khu vực quản lý dành cho chủ quán Chạm Vị.">
    <title>Khu vực chủ quán — Chạm Vị</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
        <div class="container-fluid px-3 px-lg-4">
            <a class="navbar-brand brand-mark" href="/"><span class="brand-icon"><i class="fa-solid fa-mug-hot"></i></span> Chạm<span>Vị</span></a>
            <div class="d-flex align-items-center gap-2">
                <div class="dropdown">
                    <button
                        class="btn btn-light position-relative"
                        type="button"
                        id="notificationBell"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="fa-solid fa-bell" style="color: #940000";></i>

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
                <span class="text-secondary d-none d-sm-inline">
                    <?= e($_SESSION['full_name'] ?? 'Chủ quán') ?>
                </span>
                <a href="/" class="btn btn-outline-secondary btn-sm">
                    <i class="fa-solid fa-house me-1"></i> Trang chủ
                </a>
                <form action="/logout" method="POST" class="m-0">
                    <button type="submit" class="btn btn-primary-soft btn-sm">
                        <i class="fa-solid fa-right-from-bracket me-1"></i> Đăng xuất
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main>
        <?= $this->section('main') ?>
    </main>

    <footer class="border-top bg-white py-3 mt-5">
        <div class="container-fluid px-3 px-lg-4 d-flex justify-content-between flex-wrap gap-2 small text-secondary">
            <span>© <?= date('Y') ?> Chạm Vị — Khu vực chủ quán</span>
            <span>Quản lý địa điểm của bạn</span>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/sse/booking-events.js?v=2"></script>
</body>
</html>
