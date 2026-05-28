<?php $__env->startSection('title', 'Thư viện số | Trợ giúp'); ?>

<?php $__env->startSection('content'); ?>
    <section class="flex justify-between items-end mb-12">
        <div>
            <h1 class="text-5xl font-extrabold font-headline tracking-tighter text-on-surface">Trung tâm trợ giúp</h1>
            <p class="text-on-surface-variant mt-3 max-w-xl font-body leading-relaxed">Hướng dẫn thao tác nhanh, giải thích luồng mượn-trả, và các lỗi thường gặp.</p>
        </div>
        <div class="flex gap-4">
            <a class="bg-primary text-on-primary px-6 py-2.5 rounded-full font-bold shadow-lg hover:scale-105 active:scale-95 transition-all flex items-center gap-2" href="<?php echo e(route('borrowings.create')); ?>">
                <span class="material-symbols-outlined">add</span>
                Tạo phiếu mượn
            </a>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-surface-container-lowest rounded-3xl p-8 shadow-[0px_20px_40px_rgba(44,47,49,0.06)]">
            <h3 class="text-xl font-bold font-headline">Câu hỏi thường gặp</h3>
            <div class="mt-6 space-y-4">
                <details class="group bg-surface-container-low rounded-2xl px-5 py-4">
                    <summary class="cursor-pointer list-none flex items-center justify-between gap-4">
                        <span class="font-bold">Làm sao tạo phiếu mượn mới?</span>
                        <span class="material-symbols-outlined text-on-surface-variant group-open:rotate-180 transition-transform">expand_more</span>
                    </summary>
                    <div class="mt-3 text-sm text-on-surface-variant leading-relaxed">
                        Vào <span class="font-bold">Mượn/Trả</span> hoặc nhấn nút <span class="font-bold">Tạo phiếu mượn</span>, chọn người mượn, chọn sách, đặt hạn trả, rồi lưu.
                    </div>
                </details>
                <details class="group bg-surface-container-low rounded-2xl px-5 py-4">
                    <summary class="cursor-pointer list-none flex items-center justify-between gap-4">
                        <span class="font-bold">Vì sao không thể xóa Thể loại / Sách?</span>
                        <span class="material-symbols-outlined text-on-surface-variant group-open:rotate-180 transition-transform">expand_more</span>
                    </summary>
                    <div class="mt-3 text-sm text-on-surface-variant leading-relaxed">
                        Do ràng buộc khóa ngoại: Thể loại đang có Sách, hoặc Sách đã phát sinh mượn. Hệ thống sẽ báo lỗi thân thiện để bạn xử lý.
                    </div>
                </details>
                <details class="group bg-surface-container-low rounded-2xl px-5 py-4">
                    <summary class="cursor-pointer list-none flex items-center justify-between gap-4">
                        <span class="font-bold">Cập nhật ảnh đại diện ở đâu?</span>
                        <span class="material-symbols-outlined text-on-surface-variant group-open:rotate-180 transition-transform">expand_more</span>
                    </summary>
                    <div class="mt-3 text-sm text-on-surface-variant leading-relaxed">
                        Nhấn vào avatar trên cùng → <span class="font-bold">Hồ sơ</span> → Tải ảnh đại diện. Ảnh được lưu trong <span class="font-mono text-xs">storage/app/public/avatars</span>.
                    </div>
                </details>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-3xl p-8 shadow-[0px_20px_40px_rgba(44,47,49,0.06)]">
            <h3 class="text-xl font-bold font-headline">Liên kết nhanh</h3>
            <div class="mt-6 space-y-3">
                <a class="flex items-center justify-between gap-4 bg-surface-container-low px-5 py-4 rounded-2xl hover:bg-surface-container-high transition-colors" href="<?php echo e(route('admin.notifications.index')); ?>">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-primary">notifications</span>
                        <span class="font-bold">Cảnh báo hệ thống</span>
                    </div>
                    <span class="material-symbols-outlined text-on-surface-variant">arrow_forward</span>
                </a>
                <a class="flex items-center justify-between gap-4 bg-surface-container-low px-5 py-4 rounded-2xl hover:bg-surface-container-high transition-colors" href="<?php echo e(route('settings.index')); ?>">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-secondary">settings</span>
                        <span class="font-bold">Cài đặt</span>
                    </div>
                    <span class="material-symbols-outlined text-on-surface-variant">arrow_forward</span>
                </a>
                <a class="flex items-center justify-between gap-4 bg-surface-container-low px-5 py-4 rounded-2xl hover:bg-surface-container-high transition-colors" href="<?php echo e(route('admin.profile.show')); ?>">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-tertiary">person</span>
                        <span class="font-bold">Hồ sơ</span>
                    </div>
                    <span class="material-symbols-outlined text-on-surface-variant">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', ['active' => 'help', 'searchPlaceholder' => 'Tìm trong trợ giúp...' ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\13.10.5 DCCNTT\TruongHoc\cntt DA\DoAnChuyenNganh\LARAVEL\ThuVien\resources\views/admin/help/index.blade.php ENDPATH**/ ?>