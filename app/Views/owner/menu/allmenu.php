
<?php $this->layout('layouts/owner'); ?>

<?php $this->start('main'); ?>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="owner-page-header d-flex align-items-start gap-3">
            <a href="/owner" class="owner-back-btn" aria-label="Quay lại trang chủ">
                <i class="fa-solid fa-2x fa-arrow-left" style="color: #940000;"></i>
            </a>
            <div>
                <h2 class="mb-1">Quản lý thực đơn</h2>
                <p class="text-muted mb-0">
                    Quán: <?= e($restaurant['name']) ?>
                </p>
            </div>
        </div>
        <a href="/owner/menu/create?restaurant_id=<?= (int) $restaurant['id'] ?>"
           class="btn text-white" style="background-color: #940000;">
            <i class="fa-solid fa-plus"></i>
            Thêm món
        </a>
    </div>
    <?php if (!empty($_SESSION['menu_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= e($_SESSION['menu_success']) ?>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['menu_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['menu_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= e($_SESSION['menu_error']) ?>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['menu_error']); ?>
    <?php endif; ?>
    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (empty($menuItems)): ?>
                <div class="text-center py-5">
                    <i class="fa-solid fa-utensils fa-3x text-muted mb-3"></i>
                    <h5>Quán chưa có món ăn nào</h5>
                    <p class="text-muted">
                        Hãy thêm món ăn đầu tiên vào thực đơn của quán.
                    </p>
                    <a href="/owner/menu/create?restaurant_id=<?= (int) $restaurant['id'] ?>"
                       class="btn text-white" style="background-color: #940000;">
                        Thêm món ngay
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">STT</th>
                                <th>Tên món</th>
                                <th>Mô tả</th>
                                <th>Giá</th>
                                <th>Trạng thái</th>
                                <th>Hình ảnh</th>
                                <th style="width: 180px;">Thao tác</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($menuItems as $index => $item): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <strong>
                                            <?= e($item['name']) ?>
                                        </strong>
                                    </td>
                                    <td>
                                        <?= e($item['description'] ?? '') ?>
                                    </td>

                                    <td class="fw-semibold text-danger">
                                        <?= number_format(
                                            (float) $item['price'],
                                            0,
                                            ',',
                                            '.'
                                        ) ?> đ
                                    </td>

                                    <td>
                                        <?php if ($item['is_available']): ?>
                                            <span class="badge bg-success">
                                                Đang bán
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">
                                                Ngừng bán
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($item['image_path'])): ?>
                                            <img
                                                src="<?= e($item['image_path']) ?>"
                                                alt="<?= e($item['name']) ?>"
                                                width="80"
                                                height="60"
                                                style="object-fit: cover; border-radius: 8px;"
                                            >
                                        <?php else: ?>
                                            <span class="text-muted">Chưa có ảnh</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">

                                            <a href="/owner/menu/edit?id=<?= (int) $item['id'] ?>"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fa-solid fa-pen"></i>
                                                Sửa
                                            </a>

                                            <form action="/owner/menu/delete"
                                                  method="POST"
                                                  onsubmit="return confirm('Bạn có chắc chắn muốn xóa món này không?');">

                                                <input type="hidden"
                                                       name="id"
                                                       value="<?= (int) $item['id'] ?>">

                                                <input type="hidden"
                                                       name="csrf_token"
                                                       value="<?= e($csrfToken) ?>">

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger">
                                                    <i class="fa-solid fa-trash"></i>
                                                    Xóa
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>

<?php $this->stop(); ?>
