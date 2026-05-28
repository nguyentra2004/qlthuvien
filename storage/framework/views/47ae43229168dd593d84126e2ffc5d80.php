<?php $__env->startSection('title', 'Thư viện số | Thông báo'); ?>

<?php $__env->startSection('content'); ?>
    <section class="flex flex-col lg:flex-row lg:justify-between lg:items-end gap-6 mb-12">
        <div>
            <h1 class="text-5xl font-extrabold font-headline tracking-tighter text-on-surface">Thông báo</h1>
            <p class="text-on-surface-variant mt-3 max-w-xl font-body leading-relaxed">Các cảnh báo và tín hiệu vận hành theo dữ liệu thật: quá hạn, tồn kho thấp, và rủi ro cần xử lý.</p>
        </div>
        <div class="flex gap-4 w-full lg:w-auto">
            <a class="w-full sm:w-auto justify-center bg-primary text-on-primary px-6 py-2.5 rounded-full font-bold shadow-lg hover:scale-105 active:scale-95 transition-all flex items-center gap-2" href="<?php echo e(route('borrowings.index', ['status' => 'overdue'])); ?>">
                <span class="material-symbols-outlined">priority_high</span>
                Xem quá hạn
            </a>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-surface-container-lowest rounded-3xl p-6 sm:p-8 shadow-[0px_20px_40px_rgba(44,47,49,0.06)]">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold font-headline">Phiếu mượn quá hạn</h3>
                    <p class="text-sm text-on-surface-variant mt-1">Danh sách quá hạn (tối đa 12).</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-error-container/20 text-error flex items-center justify-center">
                    <span class="material-symbols-outlined">warning</span>
                </div>
            </div>

            <div class="mt-8 space-y-4">
                <?php $__empty_1 = true; $__currentLoopData = $overdue; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-surface-container-low px-5 py-4 rounded-2xl">
                        <div class="min-w-0">
                            <div class="text-sm font-bold truncate"><?php echo e($b->user?->name); ?></div>
                            <div class="text-xs text-on-surface-variant">Hạn: <span class="font-bold text-error"><?php echo e($b->due_date?->format('d/m/Y')); ?></span> · #<?php echo e($b->id); ?></div>
                        </div>
                        <a class="shrink-0 w-full sm:w-auto text-center px-4 py-2 rounded-full bg-error text-on-error text-xs font-bold hover:opacity-90" href="<?php echo e(route('borrowings.index', ['status' => 'overdue', 'q' => $b->user?->name])); ?>">
                            Xem
                        </a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-sm text-on-surface-variant">Không có bản ghi quá hạn.</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-3xl p-6 sm:p-8 shadow-[0px_20px_40px_rgba(44,47,49,0.06)]">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold font-headline">Tồn kho thấp</h3>
                    <p class="text-sm text-on-surface-variant mt-1">Sách còn ít (tối đa 12).</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-secondary-container/40 text-secondary flex items-center justify-center">
                    <span class="material-symbols-outlined">inventory_2</span>
                </div>
            </div>

            <div class="mt-8 space-y-4">
                <?php $__empty_1 = true; $__currentLoopData = $lowStockBooks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-surface-container-low px-5 py-4 rounded-2xl">
                        <div class="min-w-0">
                            <div class="text-sm font-bold truncate"><?php echo e($book->title); ?></div>
                            <div class="text-xs text-on-surface-variant truncate"><?php echo e($book->author); ?></div>
                        </div>
                        <div class="shrink-0 flex items-center justify-between sm:justify-end gap-3">
                            <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase <?php echo e($book->stock_pill_class ?? 'bg-surface-container-low text-on-surface-variant'); ?>">Còn: <?php echo e($book->stock_count ?? (int) $book->quantity_available); ?></span>
                            <a class="p-2 rounded-xl hover:bg-primary/5 text-on-surface-variant hover:text-primary transition-colors" href="<?php echo e(route('books.edit', $book)); ?>" aria-label="Sửa sách">
                                <span class="material-symbols-outlined">edit</span>
                            </a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-sm text-on-surface-variant">Chưa có sách.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', ['active' => 'notifications', 'searchPlaceholder' => 'Tìm thông báo...' ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\13.10.5 DCCNTT\TruongHoc\cntt DA\DoAnChuyenNganh\LARAVEL\ThuVien\resources\views/admin/notifications/index.blade.php ENDPATH**/ ?>