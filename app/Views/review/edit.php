<?php
$this->layout('layouts/user');
$this->start('main');
?>
<main class="container py-5" style="max-width: 820px;">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="/profile#danh-gia">Hồ sơ cá nhân</a></li>
            <li class="breadcrumb-item active" aria-current="page">Chỉnh sửa đánh giá</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5">
            <span class="badge rounded-pill text-bg-light mb-3">ĐÁNH GIÁ CỦA BẠN</span>
            <h1 class="h3 fw-bold mb-2">Chỉnh sửa đánh giá</h1>
            <p class="text-secondary mb-4">
                Địa điểm: <strong class="text-dark"><?= e($review['restaurant_name']) ?></strong>
            </p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="/review/update">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                <input type="hidden" name="review_id" value="<?= (int) $review['id'] ?>">

                <div class="mb-4">
                    <label for="rating" class="form-label fw-semibold">Mức độ hài lòng</label>
                    <select class="form-select" id="rating" name="rating" required>
                        <?php for ($star = 5; $star >= 1; $star--): ?>
                            <option value="<?= $star ?>" <?= (int) $review['rating'] === $star ? 'selected' : '' ?>>
                                <?= $star ?> sao<?= $star === 5 ? ' – Rất hài lòng' : ($star === 1 ? ' – Chưa hài lòng' : '') ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="comment" class="form-label fw-semibold">Nội dung đánh giá</label>
                    <textarea
                        class="form-control"
                        id="comment"
                        name="comment"
                        rows="6"
                        minlength="5"
                        maxlength="3000"
                        required
                        placeholder="Chia sẻ trải nghiệm thực tế của bạn..."><?= e($review['comment']) ?></textarea>
                    <div class="form-text">Từ 5 đến 3.000 ký tự. Vui lòng sử dụng ngôn từ lịch sự và chia sẻ trải nghiệm thực tế.</div>
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2">
                    <a href="/profile#danh-gia" class="btn btn-outline-secondary flex-fill">Hủy</a>
                    <button type="submit" class="btn btn-primary-soft flex-fill">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>
<?php $this->stop(); ?>
