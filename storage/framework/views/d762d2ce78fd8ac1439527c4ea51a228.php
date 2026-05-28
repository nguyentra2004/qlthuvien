<?php $__env->startSection('title', 'Quản lý mượn/trả - Thư viện số'); ?>

<?php $__env->startSection('topbar_search'); ?>
    <form class="flex items-center flex-1 max-w-xl" method="get" action="<?php echo e(route('borrowings.index')); ?>">
        <input type="hidden" name="status" value="<?php echo e($status); ?>">
        <div class="relative w-full group">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant group-focus-within:text-primary transition-colors">search</span>
            <input name="q" value="<?php echo e($q); ?>" class="w-full pl-12 pr-4 py-2.5 bg-surface-container-highest border-none rounded-xl focus:ring-2 focus:ring-primary/20 text-sm transition-all" placeholder="Tìm phiếu mượn, người dùng hoặc ISBN..." type="text"/>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
        <section class="mb-10 flex justify-between items-end">
            <div>
                <h2 class="text-4xl font-extrabold tracking-tight text-on-surface mb-2">Hoạt động mượn/trả</h2>
                <p class="text-on-surface-variant font-medium">Theo dõi và quản lý vòng đời mượn/trả của kho sách.</p>
            </div>
            <div class="flex gap-3">
                <div class="bg-surface-container-low px-4 py-2 rounded-xl flex items-center gap-4">
                    <div class="flex flex-col">
                        <span class="text-[10px] uppercase font-bold text-on-surface-variant tracking-wider">Đang mượn</span>
                        <span class="text-xl font-extrabold text-primary"><?php echo e(str_pad((string)$totalActive, 2, '0', STR_PAD_LEFT)); ?></span>
                    </div>
                    <div class="w-[1px] h-8 bg-outline-variant/20"></div>
                    <div class="flex flex-col">
                        <span class="text-[10px] uppercase font-bold text-on-surface-variant tracking-wider">Quá hạn</span>
                        <span class="text-xl font-extrabold text-error"><?php echo e(str_pad((string)$overdueCount, 2, '0', STR_PAD_LEFT)); ?></span>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-10">
            <div class="lg:col-span-8 bg-surface-container-lowest rounded-[2rem] p-6 sm:p-8 shadow-[0px_20px_40px_rgba(44,47,49,0.04)] relative overflow-hidden">
                <div class="relative z-10">
                    <h3 class="text-lg font-bold mb-6">Lưu thông theo tuần</h3>
                    <div class="flex items-end gap-3 h-32 mb-4">
                        <?php $__currentLoopData = $weekFlow; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex-1 rounded-t-lg transition-colors <?php echo e($d['barClass']); ?> <?php echo e($d['hoverClass']); ?>" style="height: <?php echo e($d['heightPct']); ?>%"></div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="flex justify-between text-[10px] font-bold text-on-surface-variant uppercase tracking-tighter">
                        <?php $__currentLoopData = $weekFlow; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="<?php echo e($d['labelClass']); ?>"><?php echo e($d['label']); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-primary/5 rounded-full blur-3xl"></div>
            </div>

            <div class="lg:col-span-4 bg-secondary-container text-on-secondary-container rounded-[2rem] p-6 sm:p-8 flex flex-col justify-between shadow-lg relative overflow-hidden group">
                <div class="relative z-10">
                    <span class="material-symbols-outlined text-4xl mb-4" style="font-variation-settings:'FILL' 1;">auto_awesome</span>
                    <h3 class="text-2xl font-extrabold leading-tight mb-2">Dự báo mượn sách thông minh</h3>
                    <p class="text-sm font-medium opacity-80">Hệ thống dự báo lượng mượn sẽ tăng khoảng 15% vào tuần tới dựa trên xu hướng hiện tại.</p>
                </div>
                <button class="relative z-10 mt-6 bg-white/20 backdrop-blur-md py-3 rounded-xl font-bold text-sm hover:bg-white/30 transition-all" type="button">Xem phân tích</button>
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:scale-125 transition-transform duration-700">
                    <span class="material-symbols-outlined text-[120px]">psychology</span>
                </div>
            </div>
        </section>

        <section class="bg-surface-container-lowest rounded-[2rem] shadow-[0px_20px_40px_rgba(44,47,49,0.06)] overflow-hidden">
            <div class="px-8 py-6 flex justify-between items-center bg-white">
                <div class="flex gap-4">
                    <a class="px-5 py-2 <?php echo e($status==='all' ? 'bg-surface-container-high text-on-surface' : 'text-on-surface-variant hover:bg-surface-container-high'); ?> text-sm font-bold rounded-full transition-colors" href="<?php echo e(route('borrowings.index', ['status' => 'all', 'q' => $q])); ?>">Tất cả</a>
                    <a class="px-5 py-2 <?php echo e($status==='pending' ? 'bg-surface-container-high text-on-surface' : 'text-on-surface-variant hover:bg-surface-container-high'); ?> text-sm font-bold rounded-full transition-colors" href="<?php echo e(route('borrowings.index', ['status' => 'pending', 'q' => $q])); ?>">
                        Chờ duyệt
                        <?php if(($pendingCount ?? 0) > 0): ?>
                            <span class="ml-2 inline-flex items-center justify-center min-w-[22px] h-[22px] px-2 rounded-full bg-secondary-container text-on-secondary-container text-[10px] font-extrabold"><?php echo e($pendingCount); ?></span>
                        <?php endif; ?>
                    </a>
                    <a class="px-5 py-2 <?php echo e($status==='active' ? 'bg-surface-container-high text-on-surface' : 'text-on-surface-variant hover:bg-surface-container-high'); ?> text-sm font-bold rounded-full transition-colors" href="<?php echo e(route('borrowings.index', ['status' => 'active', 'q' => $q])); ?>">Đang mượn</a>
                    <a class="px-5 py-2 <?php echo e($status==='overdue' ? 'bg-surface-container-high text-on-surface' : 'text-on-surface-variant hover:bg-surface-container-high'); ?> text-sm font-bold rounded-full transition-colors" href="<?php echo e(route('borrowings.index', ['status' => 'overdue', 'q' => $q])); ?>">Quá hạn</a>
                </div>
                <div class="flex items-center gap-2 text-on-surface-variant cursor-pointer hover:text-primary transition-colors">
                    <span class="material-symbols-outlined text-xl">filter_list</span>
                    <span class="text-sm font-bold">Bộ lọc nâng cao</span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low/50">
                            <th class="px-8 py-4 text-[11px] font-extrabold uppercase tracking-widest text-on-surface-variant">Người mượn</th>
                            <th class="px-8 py-4 text-[11px] font-extrabold uppercase tracking-widest text-on-surface-variant">Sách</th>
                            <th class="px-8 py-4 text-[11px] font-extrabold uppercase tracking-widest text-on-surface-variant text-center">Ngày mượn</th>
                            <th class="px-8 py-4 text-[11px] font-extrabold uppercase tracking-widest text-on-surface-variant text-center">Hạn trả</th>
                            <th class="px-8 py-4 text-[11px] font-extrabold uppercase tracking-widest text-on-surface-variant">Trạng thái</th>
                            <th class="px-8 py-4 text-[11px] font-extrabold uppercase tracking-widest text-on-surface-variant text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container-low">
                        <?php $__empty_1 = true; $__currentLoopData = $borrowings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="group hover:bg-surface-container-low/30 transition-colors">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-slate-200 overflow-hidden ring-2 ring-white shadow-sm flex items-center justify-center">
                                            <span class="material-symbols-outlined text-on-surface-variant text-[18px]">person</span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold leading-none mb-1"><?php echo e($b->user?->name); ?></p>
                                            <p class="text-[11px] text-on-surface-variant">ID: #U-<?php echo e($b->user_id); ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-5">
                                    <div class="max-w-[200px]">
                                        <p class="text-sm font-bold truncate"><?php echo e($b->first_detail?->book?->title); ?></p>
                                        <p class="text-[11px] text-on-surface-variant"><?php echo e($b->first_detail?->book?->author); ?></p>
                                    </div>
                                </td>
                                <td class="px-8 py-5 text-center">
                                    <span class="text-xs font-medium text-on-surface-variant"><?php echo e($b->borrow_date?->format('M d, Y')); ?></span>
                                </td>
                                <td class="px-8 py-5 text-center">
                                    <?php if($b->is_overdue): ?>
                                        <span class="text-xs font-bold text-error"><?php echo e($b->due_date?->format('M d, Y')); ?></span>
                                    <?php elseif($b->is_returned): ?>
                                        <span class="text-xs font-bold text-on-surface-variant line-through"><?php echo e($b->due_date?->format('M d, Y')); ?></span>
                                    <?php else: ?>
                                        <span class="text-xs font-bold text-on-surface"><?php echo e($b->due_date?->format('M d, Y')); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-8 py-5">
                                    <?php if($b->is_pending): ?>
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high text-on-surface text-[10px] font-extrabold uppercase">
                                            <span class="w-1.5 h-1.5 rounded-full bg-secondary animate-pulse"></span>
                                            Chờ duyệt
                                        </span>
                                    <?php elseif($b->is_overdue): ?>
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-error-container text-on-error-container text-[10px] font-extrabold uppercase">
                                            <span class="w-1.5 h-1.5 rounded-full bg-error animate-pulse"></span>
                                            Quá hạn
                                        </span>
                                    <?php elseif($b->is_returned): ?>
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary/10 text-primary text-[10px] font-extrabold uppercase">
                                            <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                            Đã trả
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container text-[10px] font-extrabold uppercase">
                                            <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                                            Đang mượn
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-8 py-5">
                                    <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <?php if($b->is_pending): ?>
                                            <form method="post" action="<?php echo e(route('borrowings.approve', $b->id)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <button class="p-2 text-secondary hover:bg-secondary/10 rounded-lg transition-colors" title="Duyệt cho mượn" type="submit">
                                                    <span class="material-symbols-outlined">check_circle</span>
                                                </button>
                                            </form>
                                        <?php elseif(!$b->is_returned): ?>
                                            <form method="post" action="<?php echo e(route('borrowings.return', $b->id)); ?>" class="js-return-form">
                                                <?php echo csrf_field(); ?>
                                                <button class="p-2 text-primary hover:bg-primary/10 rounded-lg transition-colors js-return-open" title="Trả sách" type="button" data-borrowing-id="<?php echo e($b->id); ?>" data-user="<?php echo e($b->user?->name); ?>" data-book="<?php echo e($b->first_detail?->book?->title); ?>">
                                                    <span class="material-symbols-outlined">assignment_return</span>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        <a class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-colors" title="Xem chi tiết" href="<?php echo e(route('borrowings.show', $b->id)); ?>">
                                            <span class="material-symbols-outlined">visibility</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td class="px-8 py-10 text-center text-on-surface-variant font-medium" colspan="6">Chưa có bản ghi mượn.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="px-8 py-4 bg-surface-container-low/20 flex justify-between items-center">
                <p class="text-xs text-on-surface-variant font-medium">Hiển thị <?php echo e($showing); ?> / <?php echo e($borrowings->total()); ?> bản ghi mượn</p>
                <div class="flex items-center gap-4">
                    <a class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg disabled:opacity-30 <?php echo e($borrowings->onFirstPage() ? 'pointer-events-none opacity-30' : ''); ?>" href="<?php echo e($borrowings->previousPageUrl() ?? '#'); ?>">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </a>
                    <div class="flex gap-1">
                        <?php $__currentLoopData = [$borrowings->currentPage(), $borrowings->currentPage()+1, $borrowings->currentPage()+2]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($p <= $borrowings->lastPage()): ?>
                                <a class="w-8 h-8 rounded-lg <?php echo e($p === $borrowings->currentPage() ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-high'); ?> text-xs font-bold flex items-center justify-center" href="<?php echo e($borrowings->url($p)); ?>"><?php echo e($p); ?></a>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <a class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg <?php echo e($borrowings->hasMorePages() ? '' : 'pointer-events-none opacity-30'); ?>" href="<?php echo e($borrowings->nextPageUrl() ?? '#'); ?>">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </a>
                </div>
            </div>
        </section>

        <section class="mt-12 grid grid-cols-3 gap-6">
            <div class="bg-surface-container-low p-6 rounded-2xl flex items-start gap-4">
                <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-primary shadow-sm">
                    <span class="material-symbols-outlined">event_repeat</span>
                </div>
                <div>
                    <h4 class="font-bold text-sm mb-1">Chính sách gia hạn</h4>
                    <p class="text-xs text-on-surface-variant leading-relaxed">Người dùng có thể gia hạn 1 lần nếu sách chưa bị người khác đặt trước.</p>
                </div>
            </div>
            <div class="bg-surface-container-low p-6 rounded-2xl flex items-start gap-4">
                <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-tertiary shadow-sm">
                    <span class="material-symbols-outlined">mail</span>
                </div>
                <div>
                    <h4 class="font-bold text-sm mb-1">Nhắc tự động</h4>
                    <p class="text-xs text-on-surface-variant leading-relaxed">Email nhắc được gửi trước hạn trả 48 giờ.</p>
                </div>
            </div>
            <div class="bg-surface-container-low p-6 rounded-2xl flex items-start gap-4">
                <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-error shadow-sm">
                    <span class="material-symbols-outlined">gavel</span>
                </div>
                <div>
                    <h4 class="font-bold text-sm mb-1">Phí quá hạn</h4>
                    <p class="text-xs text-on-surface-variant leading-relaxed">1.000đ/ngày cho sách quá hạn.</p>
                </div>
            </div>
        </section>

        <div class="fixed bottom-8 right-8">
            <a class="w-14 h-14 bg-secondary text-white rounded-full shadow-2xl flex items-center justify-center hover:scale-110 active:scale-95 transition-all group" href="<?php echo e(route('borrowings.create')); ?>">
                <span class="material-symbols-outlined text-3xl group-hover:rotate-90 transition-transform duration-300">add</span>
            </a>
        </div>

        <!-- Return confirmation modal (custom, đồng bộ giao diện) -->
        <div id="returnModal" class="fixed inset-0 z-[80] hidden">
            <div id="returnModalOverlay" class="absolute inset-0 bg-black/30 backdrop-blur-[2px]"></div>
            <div class="absolute inset-0 flex items-center justify-center p-6">
                <div class="w-full max-w-md bg-surface-container-lowest rounded-3xl shadow-[0px_24px_80px_rgba(0,0,0,0.20)] overflow-hidden border border-outline-variant/20">
                    <div class="p-6 sm:p-7">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-primary-container/30 text-primary flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined">assignment_return</span>
                                </div>
                                <div>
                                    <h3 class="text-lg font-extrabold font-headline">Xác nhận trả sách</h3>
                                    <p class="text-sm text-on-surface-variant mt-1 leading-relaxed">
                                        Bạn có chắc muốn đánh dấu <span class="font-bold text-on-surface" id="returnModalBook">—</span> là đã trả cho
                                        <span class="font-bold text-on-surface" id="returnModalUser">—</span>?
                                    </p>
                                </div>
                            </div>
                            <button type="button" id="returnModalClose" class="w-10 h-10 rounded-xl hover:bg-surface-container-low transition-colors text-on-surface-variant">
                                <span class="material-symbols-outlined">close</span>
                            </button>
                        </div>

                        <div class="mt-6 flex flex-col sm:flex-row gap-3 sm:justify-end">
                            <button type="button" id="returnModalCancel" class="w-full sm:w-auto px-6 py-3 rounded-full bg-surface-container-low text-on-surface-variant font-bold hover:bg-surface-container-high transition-colors">
                                Hủy
                            </button>
                            <button type="button" id="returnModalConfirm" class="w-full sm:w-auto px-6 py-3 rounded-full bg-gradient-to-r from-primary to-primary-dim text-on-primary font-extrabold shadow-lg shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all">
                                Xác nhận
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
          (function () {
            const modal = document.getElementById('returnModal');
            const overlay = document.getElementById('returnModalOverlay');
            const btnClose = document.getElementById('returnModalClose');
            const btnCancel = document.getElementById('returnModalCancel');
            const btnConfirm = document.getElementById('returnModalConfirm');
            const elUser = document.getElementById('returnModalUser');
            const elBook = document.getElementById('returnModalBook');

            if (!modal || !overlay || !btnClose || !btnCancel || !btnConfirm || !elUser || !elBook) return;

            let currentForm = null;

            function open(form, user, book) {
              currentForm = form;
              elUser.textContent = user || '—';
              elBook.textContent = book || '—';
              modal.classList.remove('hidden');
              document.documentElement.classList.add('overflow-hidden');
            }
            function close() {
              modal.classList.add('hidden');
              document.documentElement.classList.remove('overflow-hidden');
              currentForm = null;
            }

            document.querySelectorAll('.js-return-open').forEach((btn) => {
              btn.addEventListener('click', () => {
                const form = btn.closest('form');
                const user = btn.getAttribute('data-user') || '';
                const book = btn.getAttribute('data-book') || '';
                open(form, user, book);
              });
            });

            overlay.addEventListener('click', close);
            btnClose.addEventListener('click', close);
            btnCancel.addEventListener('click', close);
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });

            btnConfirm.addEventListener('click', () => {
              if (!currentForm) return close();
              btnConfirm.disabled = true;
              btnConfirm.classList.add('opacity-70', 'pointer-events-none');
              currentForm.submit();
            });
          })();
        </script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', ['active' => 'borrowings'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\13.10.5 DCCNTT\4Nam4\2_2 Nam_4\LARAVEL\ThuVien\resources\views/borrowings/index.blade.php ENDPATH**/ ?>