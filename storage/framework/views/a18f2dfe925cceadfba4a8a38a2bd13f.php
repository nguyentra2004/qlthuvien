<?php $__env->startSection('title', 'Chi tiết sách'); ?>

<?php $__env->startSection('content'); ?>
<nav class="mb-3" aria-label="breadcrumb" data-aos="fade-up">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a class="text-decoration-none" href="<?php echo e(route('home')); ?>">Trang chủ</a></li>
        <li class="breadcrumb-item active" aria-current="page">Chi tiết sách</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-12 col-lg-4">
        <div class="book-card u-sticky" data-aos="fade-up">
            <img class="book-cover" src="<?php echo e($book->cover_url); ?>" alt="Ảnh bìa">
            <div class="p-3 p-md-4">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <span class="badge-soft gray"><?php echo e($book->category?->name ?? '—'); ?></span>
                    <span class="badge-soft <?php echo e((int)$book->quantity_available > 0 ? 'success' : 'danger'); ?>">
                        <?php echo e((int)$book->quantity_available > 0 ? 'Còn sách' : 'Hết sách'); ?>

                    </span>
                </div>
                <h1 class="h4 mt-3 mb-1 book-title"><?php echo e($book->title); ?></h1>
                <div class="book-meta">Tác giả: <span class="text-dark fw-semibold"><?php echo e($book->author); ?></span></div>

                <div class="d-grid gap-2 mt-3">
                    <a class="btn btn-outline-primary" href="<?php echo e(route('my-borrowings.index')); ?>">
                        <span class="material-symbols-outlined align-middle" style="font-size:18px">receipt_long</span>
                        Xem mượn của tôi
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card" data-aos="fade-up" data-aos-delay="60">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap">
                    <div>
                        <div class="text-muted small">Yêu cầu mượn</div>
                        <div class="u-page-title h5 mb-0">Xin mượn sách</div>
                        <div class="text-muted small mt-1">Admin sẽ duyệt trước khi tính mượn và trừ kho.</div>
                    </div>
                    <a class="btn btn-outline-primary" href="<?php echo e(route('home')); ?>">
                        <span class="material-symbols-outlined align-middle" style="font-size:18px">arrow_back</span>
                        Quay lại
                    </a>
                </div>

                <hr>

                <form method="post" action="<?php echo e(route('books.public.request-borrow', $book)); ?>" class="row g-3 align-items-end">
                    <?php echo csrf_field(); ?>
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-semibold">Số lượng</label>
                        <input name="quantity" type="number" min="1" value="<?php echo e(old('quantity', 1)); ?>" class="form-control">
                        <div class="form-text">Mặc định hạn trả là 7 ngày (sau khi admin duyệt).</div>
                    </div>
                    <div class="col-12 col-md-8">
                        <button class="btn btn-primary w-100" <?php echo e((int)$book->quantity_available <= 0 ? 'disabled' : ''); ?>>
                            <span class="material-symbols-outlined align-middle" style="font-size:20px">handshake</span>
                            Gửi yêu cầu mượn
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-3 mt-0">
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="90">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="fw-semibold mb-2">Thông tin sách</div>
                        <div class="d-grid gap-2">
                            <div class="d-flex justify-content-between gap-3">
                                <div class="text-muted">ISBN</div>
                                <div class="fw-semibold text-end"><?php echo e($book->isbn); ?></div>
                            </div>
                            <div class="d-flex justify-content-between gap-3">
                                <div class="text-muted">Thể loại</div>
                                <div class="fw-semibold text-end"><?php echo e($book->category?->name ?? '—'); ?></div>
                            </div>
                            <div class="d-flex justify-content-between gap-3">
                                <div class="text-muted">Tồn kho</div>
                                <div class="fw-semibold text-end"><?php echo e($book->quantity_available); ?> / <?php echo e($book->quantity_total); ?></div>
                            </div>
                        </div>
                        <div class="text-muted small mt-3">Bạn có thể gửi yêu cầu mượn ngay khi còn sách.</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="120">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="fw-semibold mb-2">Lưu ý</div>
                        <ul class="mb-0 text-muted">
                            <li>Nếu sách hết, bạn vẫn có thể theo dõi và quay lại sau.</li>
                            <li>Trạng thái “Chờ duyệt” sẽ hiển thị trong trang mượn của bạn.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-3 d-none" data-aos="fade-up" data-aos-delay="120">
            <div class="card-body">
                <div class="fw-semibold mb-2">Lưu ý</div>
                <ul class="mb-0 text-muted">
                    <li>Nếu sách hết, bạn vẫn có thể theo dõi và quay lại sau.</li>
                    <li>Trạng thái “Chờ duyệt” sẽ hiển thị trong trang mượn của bạn.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\13.10.5 DCCNTT\4Nam4\2_2 Nam_4\LARAVEL\ThuVien\resources\views/books/public-show.blade.php ENDPATH**/ ?>