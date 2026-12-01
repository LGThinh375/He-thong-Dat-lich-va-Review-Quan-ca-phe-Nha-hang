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
<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <nav class="navbar bg-white border-bottom d-lg-none">
                <div class="container-fluid">
                    <a class="navbar-brand brand-mark" href="/admin/dashboard">
                        <span class="brand-icon">
                            <i class="fa-solid fa-mug-hot"></i>
                        </span>
                        Chạm<span>Vị</span>
                    </a>
                    <button
                        class="navbar-toggler"
                        type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#adminSidebar"
                        aria-controls="adminSidebar"
                        aria-label="Mở menu"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>
            </nav>
            <aside class="col-lg-3 col-xl-2 bg-white border-end min-vh-100 p-3 d-none d-lg-flex flex-column">
                <div class="d-flex justify-content-between">
                    <a class="navbar-brand brand-mark" href="/admin/dashboard">
                        <span class="brand-icon">
                            <i class="fa-solid fa-mug-hot"></i>
                        </span>
                        Chạm<span>Vị</span>
                    </a>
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
                </div>
                <ul class="mt-3 nav nav-pills flex-column gap-2">
                    <li class="nav-item">
                        <a href="/admin/account-management"
                        class="nav-link fw-bold text-white"
                        style="background-color: #940000;">
                            Quản lý tài khoản
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/admin/reports"
                        class="nav-link fw-bold text-white"
                        style="background-color: #940000;">
                            Quản lý vi phạm
                        </a>
                    </li>
                </ul>
            </aside>
            <div
                class="offcanvas offcanvas-start d-lg-none"
                tabindex="-1"
                id="adminSidebar"
                aria-labelledby="adminSidebarLabel"
            >
                <div class="offcanvas-header border-bottom">
                    <h5 class="offcanvas-title brand-mark" id="adminSidebarLabel">
                        <span class="brand-icon">
                            <i class="fa-solid fa-mug-hot"></i>
                        </span>
                        Chạm<span>Vị</span>
                    </h5>
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="offcanvas"
                        aria-label="Đóng"
                    ></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="nav nav-pills flex-column gap-2">
                        <li class="nav-item">
                            <a href="/admin/account-management"
                            class="nav-link fw-bold text-white"
                            style="background-color: #940000;">
                                Quản lý tài khoản
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="/admin/reports"
                            class="nav-link fw-bold text-white"
                            style="background-color: #940000;">
                                Quản lý vi phạm
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-12 col-lg-9 col-xl-10 d-flex flex-column min-vh-100">
                <main class="flex-grow-1 p-3">
                    <?= $this->section('main') ?>
                </main>
                <footer class="text-center border-top bg-white py-3 mt-auto">
                    <span class="small text-secondary">
                        © <?= date('Y') ?> Chạm Vị — Khu vực Admin
                    </span>
                </footer>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/sse/booking-events.js?v=2"></script>
    <script src="/sse/admin-report-events.js"></script>
</body>
</html>
