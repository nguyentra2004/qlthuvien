<?php $__env->startSection('title', 'Trang chủ'); ?>

<?php $__env->startSection('content'); ?>
<div class="card mb-3" data-aos="fade-up">
    <div class="card-body">
        <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap">
            <div>
                <div class="text-muted small">Xin chào, <?php echo e(auth()->user()->name); ?>.</div>
                <div class="u-page-title h4 mb-0">Khám phá kho sách</div>
                <div class="text-muted small mt-1">Tra cứu nhanh, xem chi tiết và gửi yêu cầu mượn chỉ với 1 chạm.</div>
            </div>

            <div class="d-flex gap-2">
                <a class="btn btn-outline-primary" href="<?php echo e(route('my-borrowings.index')); ?>">
                    <span class="material-symbols-outlined align-middle" style="font-size:18px">receipt_long</span>
                    Mượn của tôi
                </a>
            </div>
        </div>

        <form class="row g-2 mt-3 align-items-end" method="get" action="<?php echo e(route('home')); ?>">
            <div class="col-12 col-lg-6">
                <label class="form-label fw-semibold mb-1">Tìm kiếm</label>
                <div class="input-group">
                    <span class="input-group-text bg-white" style="border-radius: 14px 0 0 14px; border-color: var(--u-border);">
                        <span class="material-symbols-outlined" style="font-size:18px; color: var(--u-muted)">search</span>
                    </span>
                    <input class="form-control" name="q" value="<?php echo e($q); ?>" placeholder="Tên sách, tác giả hoặc ISBN" style="border-left:0">
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <label class="form-label fw-semibold mb-1">Thể loại</label>
                <select class="form-select" name="category_id">
                    <option value="">Tất cả thể loại</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>" <?php echo e((string)$categoryId === (string)$c->id ? 'selected' : ''); ?>><?php echo e($c->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-12 col-lg-2 d-grid">
                <button class="btn btn-primary">
                    Tìm
                    <span class="material-symbols-outlined align-middle" style="font-size:18px">arrow_forward</span>
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
    <?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-12 col-sm-6 col-lg-4 col-xxl-3" data-aos="fade-up" data-aos-delay="30">
            <a class="text-decoration-none text-dark" href="<?php echo e(route('books.public.show', $book)); ?>">
                <div class="book-card">
                    <img class="book-cover" src="<?php echo e($book->cover_url); ?>" alt="Ảnh bìa">
                    <div class="p-3">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                            <span class="badge-soft gray text-truncate" style="max-width: 65%"><?php echo e($book->category?->name); ?></span>
                            <span class="badge-soft <?php echo e((int)$book->quantity_available > 0 ? 'success' : 'danger'); ?>">
                                <?php echo e((int)$book->quantity_available > 0 ? 'Còn' : 'Hết'); ?>

                            </span>
                        </div>
                        <div class="book-title text-truncate"><?php echo e($book->title); ?></div>
                        <div class="book-meta text-truncate"><?php echo e($book->author); ?></div>
                        <div class="d-flex align-items-center justify-content-between mt-3">
                            <div class="book-meta">Tồn: <span class="text-dark fw-semibold"><?php echo e($book->quantity_available); ?></span></div>
                            <span class="btn btn-sm btn-outline-primary">Xem</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center text-muted py-5">Không tìm thấy sách phù hợp.</div>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="mt-3">
    <?php echo e($books->links('pagination::bootstrap-5')); ?>

</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\13.10.5 DCCNTT\4Nam4\2_2 Nam_4\LARAVEL\ThuVien\resources\views/home.blade.php ENDPATH**/ ?>