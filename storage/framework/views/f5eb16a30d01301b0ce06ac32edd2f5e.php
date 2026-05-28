<?php $__env->startSection('title', 'Mượn sách của tôi'); ?>

<?php $__env->startSection('content'); ?>
<div class="card mb-3" data-aos="fade-up">
    <div class="card-body d-flex align-items-start justify-content-between flex-wrap gap-3">
        <div>
            <div class="text-muted small">Theo dõi yêu cầu & lịch sử</div>
            <div class="u-page-title h4 mb-0">Mượn sách của tôi</div>
        </div>
        <a class="btn btn-primary" href="<?php echo e(route('home')); ?>">
            <span class="material-symbols-outlined align-middle" style="font-size:20px">add</span>
            Xin mượn sách
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-4" data-aos="fade-up" data-aos-delay="30">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="fw-semibold">Yêu cầu chờ duyệt</div>
                    <span class="badge-soft warning"><?php echo e(count($pendingBorrowings ?? [])); ?></span>
                </div>
                <div class="text-muted small mt-1">Admin cần duyệt trước khi tính mượn & trừ kho.</div>

                <div class="mt-3 d-grid gap-2">
                    <?php $__empty_1 = true; $__currentLoopData = ($pendingBorrowings ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a class="text-decoration-none" href="<?php echo e(route('books.public.show', $b->first_detail?->book ?? 0)); ?>">
                            <div class="d-flex align-items-center gap-3 p-2 rounded-3" style="background: rgba(0,87,189,.06); border: 1px solid rgba(0,87,189,.14);">
                                <img src="<?php echo e($b->first_detail?->book?->cover_url ?? asset('images/MacDinh.png')); ?>" alt="" class="rounded" style="width:44px;height:44px;object-fit:cover;">
                                <div class="min-w-0">
                                    <div class="fw-semibold text-dark text-truncate"><?php echo e($b->first_detail?->book?->title ?? '—'); ?></div>
                                    <div class="small text-muted text-truncate">SL: <?php echo e($b->first_detail?->quantity ?? 0); ?> • Trạng thái: Chờ duyệt • Mã: #<?php echo e($b->id); ?></div>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-muted small">Chưa có yêu cầu nào.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8" data-aos="fade-up" data-aos-delay="60">
        <div class="card">
            <div class="card-body">
                <div class="fw-semibold mb-2">Đang mượn</div>
                <div class="table-responsive">
                    <table class="table table-striped mb-0 align-middle">
                        <thead>
                            <tr>
                                <th style="width: 80px">#</th>
                                <th>Sách</th>
                                <th class="text-end">SL</th>
                                <th>Ngày mượn</th>
                                <th>Hạn trả</th>
                                <th class="text-end">Phạt</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $activeBorrowings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($b->id); ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="<?php echo e($b->first_detail?->book?->cover_url ?? asset('images/MacDinh.png')); ?>" alt="" class="rounded" style="width:38px;height:38px;object-fit:cover;">
                                            <div class="min-w-0">
                                                <div class="fw-semibold text-truncate"><?php echo e($b->first_detail?->book?->title); ?></div>
                                                <div class="small text-muted text-truncate"><?php echo e($b->first_detail?->book?->author); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-end"><?php echo e($b->first_detail?->quantity); ?></td>
                                    <td><?php echo e($b->borrow_date?->format('d/m/Y')); ?></td>
                                    <td><?php echo e($b->due_date?->format('d/m/Y')); ?></td>
                                    <td class="text-end">
                                        <?php if(($b->fine_amount ?? 0) > 0): ?>
                                            <span class="badge text-bg-danger"><?php echo e(number_format($b->fine_amount)); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">0</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($b->status === 'overdue'): ?>
                                            <span class="badge text-bg-danger">Quá hạn</span>
                                        <?php else: ?>
                                            <span class="badge text-bg-warning">Đang mượn</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Bạn chưa có sách đang mượn.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <?php echo e($activeBorrowings->links('pagination::bootstrap-5')); ?>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3" data-aos="fade-up" data-aos-delay="90">
    <div class="card-body">
        <div class="fw-semibold mb-2">Lịch sử mượn (đã trả)</div>
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th style="width: 80px">#</th>
                        <th>Sách</th>
                        <th class="text-end">SL</th>
                        <th>Ngày mượn</th>
                        <th>Hạn trả</th>
                        <th>Ngày trả</th>
                        <th class="text-end">Phạt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $historyBorrowings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($b->id); ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="<?php echo e($b->first_detail?->book?->cover_url ?? asset('images/MacDinh.png')); ?>" alt="" class="rounded" style="width:38px;height:38px;object-fit:cover;">
                                    <div class="min-w-0">
                                        <div class="fw-semibold text-truncate"><?php echo e($b->first_detail?->book?->title); ?></div>
                                        <div class="small text-muted text-truncate"><?php echo e($b->first_detail?->book?->author); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-end"><?php echo e($b->first_detail?->quantity); ?></td>
                            <td><?php echo e($b->borrow_date?->format('d/m/Y')); ?></td>
                            <td><?php echo e($b->due_date?->format('d/m/Y')); ?></td>
                            <td><?php echo e($b->return_date?->format('d/m/Y') ?? '—'); ?></td>
                            <td class="text-end">
                                <?php if(($b->fine_amount ?? 0) > 0): ?>
                                    <span class="badge text-bg-danger"><?php echo e(number_format($b->fine_amount)); ?></span>
                                <?php else: ?>
                                    <span class="text-muted">0</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Chưa có lịch sử.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <?php echo e($historyBorrowings->links('pagination::bootstrap-5')); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\13.10.5 DCCNTT\4Nam4\2_2 Nam_4\LARAVEL\ThuVien\resources\views/my-borrowings/index.blade.php ENDPATH**/ ?>