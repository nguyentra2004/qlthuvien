<?php $__env->startSection('title', 'Thư viện số | Quản lý người dùng'); ?>

<?php $__env->startSection('topbar_search'); ?>
    <form class="flex items-center flex-1 max-w-xl" method="get" action="<?php echo e(route('users.index')); ?>">
        <input type="hidden" name="role" value="<?php echo e($role); ?>">
        <input type="hidden" name="status" value="<?php echo e($status); ?>">
        <div class="relative w-full group">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant group-focus-within:text-primary transition-colors">search</span>
            <input name="q" value="<?php echo e($q); ?>" class="w-full pl-12 pr-4 py-2.5 bg-surface-container-highest border-none rounded-xl focus:ring-2 focus:ring-primary/20 text-sm transition-all" placeholder="Tìm theo tên hoặc email..." type="text"/>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-8 max-w-7xl mx-auto">
        <section class="flex flex-col lg:flex-row lg:justify-between lg:items-end gap-6">
            <div>
                <h1 class="text-4xl font-extrabold tracking-tight text-on-surface mb-2">Quản lý người dùng</h1>
                <p class="text-on-surface-variant max-w-lg">Theo dõi và quản lý quyền truy cập của sinh viên và cán bộ trong hệ thống.</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
                <a class="w-full sm:w-auto flex items-center justify-center gap-2 px-6 py-2.5 bg-gradient-to-r from-primary to-primary-container text-on-primary rounded-full font-bold text-sm shadow-md hover:scale-[1.02] transition-transform" href="<?php echo e(route('users.create')); ?>">
                    <span class="material-symbols-outlined text-lg">person_add</span>
                    Thêm người dùng
                </a>
            </div>
        </section>

        <section id="filters" class="bg-surface-container-lowest rounded-xl shadow-[0px_20px_40px_rgba(44,47,49,0.06)] p-5 sm:p-6">
            <form method="get" action="<?php echo e(route('users.index')); ?>" class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4" id="user_filter_form">
                <input type="hidden" name="q" value="<?php echo e($q); ?>"/>
                <input type="hidden" name="role" id="user_filter_role" value="<?php echo e($role); ?>"/>
                <input type="hidden" name="status" id="user_filter_status" value="<?php echo e($status); ?>"/>

                <div class="flex items-center gap-2 text-on-surface-variant">
                    <span class="material-symbols-outlined">tune</span>
                    <span class="text-sm font-bold">Bộ lọc</span>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
                    <!-- Role dropdown -->
                    <div class="flex items-center gap-2 bg-surface-container-low px-4 py-2.5 rounded-xl text-on-surface-variant font-medium text-sm relative w-full sm:w-64" id="user_role_wrap">
                        <span class="material-symbols-outlined text-[20px]">group</span>
                        <button type="button" class="flex items-center justify-between gap-2 w-full" id="user_role_btn">
                            <span class="text-sm font-medium truncate" id="user_role_label">Tất cả vai trò</span>
                            <span class="material-symbols-outlined text-[18px]">expand_more</span>
                        </button>
                        <div id="user_role_dd" class="absolute left-0 right-0 top-full mt-2 bg-white/90 rounded-2xl shadow-[0px_24px_60px_rgba(44,47,49,0.14)] border border-outline-variant/20 overflow-hidden hidden z-10">
                            <div class="p-1">
                                <button type="button" class="user_role_item w-full text-left px-4 py-3 rounded-xl hover:bg-surface-container-low/60 focus:outline-none focus:ring-2 focus:ring-primary/25 transition-colors" data-id="all" data-name="Tất cả vai trò">
                                    <div class="text-sm font-bold truncate">Tất cả vai trò</div>
                                </button>
                                <button type="button" class="user_role_item w-full text-left px-4 py-3 rounded-xl hover:bg-surface-container-low/60 focus:outline-none focus:ring-2 focus:ring-primary/25 transition-colors" data-id="admin" data-name="Quản trị">
                                    <div class="text-sm font-bold truncate">Quản trị</div>
                                </button>
                                <button type="button" class="user_role_item w-full text-left px-4 py-3 rounded-xl hover:bg-surface-container-low/60 focus:outline-none focus:ring-2 focus:ring-primary/25 transition-colors" data-id="user" data-name="Người dùng">
                                    <div class="text-sm font-bold truncate">Người dùng</div>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Status dropdown -->
                    <div class="flex items-center gap-2 bg-surface-container-low px-4 py-2.5 rounded-xl text-on-surface-variant font-medium text-sm relative w-full sm:w-64" id="user_status_wrap">
                        <span class="material-symbols-outlined text-[20px]">toggle_on</span>
                        <button type="button" class="flex items-center justify-between gap-2 w-full" id="user_status_btn">
                            <span class="text-sm font-medium truncate" id="user_status_label">Tất cả trạng thái</span>
                            <span class="material-symbols-outlined text-[18px]">expand_more</span>
                        </button>
                        <div id="user_status_dd" class="absolute left-0 right-0 top-full mt-2 bg-white/90 rounded-2xl shadow-[0px_24px_60px_rgba(44,47,49,0.14)] border border-outline-variant/20 overflow-hidden hidden z-10">
                            <div class="p-1">
                                <button type="button" class="user_status_item w-full text-left px-4 py-3 rounded-xl hover:bg-surface-container-low/60 focus:outline-none focus:ring-2 focus:ring-primary/25 transition-colors" data-id="all" data-name="Tất cả trạng thái">
                                    <div class="text-sm font-bold truncate">Tất cả trạng thái</div>
                                </button>
                                <button type="button" class="user_status_item w-full text-left px-4 py-3 rounded-xl hover:bg-surface-container-low/60 focus:outline-none focus:ring-2 focus:ring-primary/25 transition-colors" data-id="active" data-name="Hoạt động">
                                    <div class="text-sm font-bold truncate">Hoạt động</div>
                                </button>
                                <button type="button" class="user_status_item w-full text-left px-4 py-3 rounded-xl hover:bg-surface-container-low/60 focus:outline-none focus:ring-2 focus:ring-primary/25 transition-colors" data-id="disabled" data-name="Tạm khóa">
                                    <div class="text-sm font-bold truncate">Tạm khóa</div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>

        <script>
          (function () {
            const form = document.getElementById('user_filter_form');
            if (!form) return;

            const roleBtn = document.getElementById('user_role_btn');
            const roleDd = document.getElementById('user_role_dd');
            const roleLabel = document.getElementById('user_role_label');
            const roleHidden = document.getElementById('user_filter_role');
            const roleItems = Array.from(document.querySelectorAll('.user_role_item'));

            const statusBtn = document.getElementById('user_status_btn');
            const statusDd = document.getElementById('user_status_dd');
            const statusLabel = document.getElementById('user_status_label');
            const statusHidden = document.getElementById('user_filter_status');
            const statusItems = Array.from(document.querySelectorAll('.user_status_item'));

            function closeAll() {
              roleDd && roleDd.classList.add('hidden');
              statusDd && statusDd.classList.add('hidden');
            }
            function toggle(dd) {
              const isHidden = dd.classList.contains('hidden');
              closeAll();
              dd.classList.toggle('hidden', !isHidden);
            }

            function hydrate() {
              const r = roleItems.find((it) => String(it.dataset.id || '') === String(roleHidden.value || 'all'));
              if (r) roleLabel.textContent = String(r.dataset.name || '').trim() || 'Tất cả vai trò';
              const s = statusItems.find((it) => String(it.dataset.id || '') === String(statusHidden.value || 'all'));
              if (s) statusLabel.textContent = String(s.dataset.name || '').trim() || 'Tất cả trạng thái';
            }
            hydrate();

            roleBtn && roleBtn.addEventListener('click', () => roleDd && toggle(roleDd));
            statusBtn && statusBtn.addEventListener('click', () => statusDd && toggle(statusDd));

            roleItems.forEach((it) => {
              it.addEventListener('click', () => {
                roleHidden.value = String(it.dataset.id || 'all');
                roleLabel.textContent = String(it.dataset.name || '').trim();
                closeAll();
                form.submit();
              });
            });
            statusItems.forEach((it) => {
              it.addEventListener('click', () => {
                statusHidden.value = String(it.dataset.id || 'all');
                statusLabel.textContent = String(it.dataset.name || '').trim();
                closeAll();
                form.submit();
              });
            });

            document.addEventListener('click', (e) => {
              const t = e.target;
              if (!(t instanceof Node)) return;
              if ((roleDd && roleDd.contains(t)) || (roleBtn && roleBtn.contains(t))) return;
              if ((statusDd && statusDd.contains(t)) || (statusBtn && statusBtn.contains(t))) return;
              closeAll();
            });
            document.addEventListener('keydown', (e) => {
              if (e.key === 'Escape') closeAll();
            });
          })();
        </script>

        <section class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-[0px_20px_40px_rgba(44,47,49,0.06)] flex flex-col justify-between">
                <span class="text-on-surface-variant font-label text-xs uppercase tracking-wider font-bold">Tổng người dùng</span>
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-3xl font-headline font-extrabold text-on-surface"><?php echo e(number_format($totalUsers)); ?></span>
                    <?php if(!is_null($userGrowthPct)): ?>
                        <span class="<?php echo e($userGrowth >= 0 ? 'text-emerald-600' : 'text-error'); ?> text-xs font-bold">
                            <?php echo e($userGrowth >= 0 ? '+' : ''); ?><?php echo e($userGrowthPct); ?>%
                        </span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-[0px_20px_40px_rgba(44,47,49,0.06)] flex flex-col justify-between">
                <span class="text-on-surface-variant font-label text-xs uppercase tracking-wider font-bold">Đang hoạt động</span>
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-3xl font-headline font-extrabold text-on-surface"><?php echo e(number_format($activeNow)); ?></span>
                    <div class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></div>
                </div>
            </div>
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-[0px_20px_40px_rgba(44,47,49,0.06)] flex flex-col justify-between">
                <span class="text-on-surface-variant font-label text-xs uppercase tracking-wider font-bold">Đăng ký mới</span>
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-3xl font-headline font-extrabold text-on-surface"><?php echo e(number_format($newThisWeek)); ?></span>
                <span class="text-on-surface-variant text-xs font-medium">Tuần này</span>
                </div>
            </div>
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-[0px_20px_40px_rgba(44,47,49,0.06)] flex flex-col justify-between border-2 border-primary/10">
                <span class="text-primary font-label text-xs uppercase tracking-wider font-bold">Chờ duyệt</span>
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-3xl font-headline font-extrabold text-primary"><?php echo e(str_pad((string)$pendingApproval, 2, '0', STR_PAD_LEFT)); ?></span>
                    <span class="material-symbols-outlined text-primary text-xl">priority_high</span>
                </div>
            </div>
        </section>

        <section class="bg-surface-container-lowest rounded-xl shadow-[0px_20px_40px_rgba(44,47,49,0.06)] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[860px]">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="px-4 sm:px-8 py-5 text-xs font-bold text-on-surface-variant uppercase tracking-widest font-label">Người dùng</th>
                        <th class="px-4 sm:px-8 py-5 text-xs font-bold text-on-surface-variant uppercase tracking-widest font-label">Vai trò</th>
                        <th class="hidden md:table-cell px-4 sm:px-8 py-5 text-xs font-bold text-on-surface-variant uppercase tracking-widest font-label">Online</th>
                        <th class="hidden md:table-cell px-4 sm:px-8 py-5 text-xs font-bold text-on-surface-variant uppercase tracking-widest font-label">Tài khoản</th>
                        <th class="px-4 sm:px-8 py-5 text-xs font-bold text-on-surface-variant uppercase tracking-widest font-label text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-container-low">
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-4 sm:px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="h-10 w-10 rounded-xl bg-surface-container-high flex items-center justify-center text-on-surface-variant font-bold text-sm ring-2 ring-transparent group-hover:ring-primary/10 transition-all">
                                        <?php echo e(strtoupper(mb_substr($u->name, 0, 1))); ?>

                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-on-surface"><?php echo e($u->name); ?></div>
                                        <div class="text-xs text-on-surface-variant"><?php echo e($u->email); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 sm:px-8 py-6">
                                <span class="px-3 py-1 <?php echo e($u->role_badge_class ?? 'bg-primary-container text-on-primary-container'); ?> rounded-full text-[10px] font-bold uppercase tracking-wider">
                                    <?php echo e($u->role_label ?? 'Người dùng'); ?>

                                </span>
                            </td>
                            <td class="hidden md:table-cell px-4 sm:px-8 py-6">
                                <div class="flex items-center gap-2">
                                    <div class="h-1.5 w-1.5 rounded-full <?php echo e(($u->is_active ?? false) ? 'bg-emerald-500' : 'bg-surface-variant'); ?>"></div>
                                    <span class="text-xs font-medium <?php echo e(($u->is_active ?? false) ? 'text-on-surface' : 'text-on-surface-variant'); ?>"><?php echo e(($u->is_active ?? false) ? 'Đang hoạt động' : 'Ngoại tuyến'); ?></span>
                                </div>
                            </td>
                            <td class="hidden md:table-cell px-4 sm:px-8 py-6">
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider <?php echo e($u->account_status_badge_class ?? 'bg-surface-container-low text-on-surface-variant'); ?>">
                                    <?php echo e($u->account_status_label ?? '—'); ?>

                                </span>
                            </td>
                            <td class="px-4 sm:px-8 py-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <a class="p-2 text-on-surface-variant hover:bg-primary-container hover:text-on-primary-container rounded-lg transition-all" href="<?php echo e(route('users.edit', $u->id)); ?>" aria-label="Sửa người dùng">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </a>
                                    <form method="post" action="<?php echo e(route('users.destroy', $u->id)); ?>" class="js-confirm inline-block"
                                          data-confirm-title="Xác nhận xóa người dùng"
                                          data-confirm-message="Bạn có chắc muốn xóa người dùng này? Thao tác này không thể hoàn tác.">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button class="p-2 text-on-surface-variant hover:bg-error-container hover:text-on-error-container rounded-lg transition-all" type="submit" aria-label="Xóa người dùng">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td class="px-8 py-10 text-center text-on-surface-variant font-medium" colspan="5">Chưa có người dùng.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                </table>
            </div>

            <div class="px-4 sm:px-8 py-4 bg-surface-container-low flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
                <p class="text-xs font-medium text-on-surface-variant">Hiển thị <?php echo e($showing); ?> / <?php echo e(number_format($users->total())); ?> người dùng</p>
                <div class="flex gap-1">
                    <a class="h-8 w-8 flex items-center justify-center rounded-lg bg-white shadow-sm text-on-surface-variant hover:text-primary disabled:opacity-50 <?php echo e($users->onFirstPage() ? 'pointer-events-none opacity-50' : ''); ?>" href="<?php echo e($users->previousPageUrl() ?? '#'); ?>">
                        <span class="material-symbols-outlined text-lg">chevron_left</span>
                    </a>
                    <?php $__currentLoopData = [$users->currentPage(), $users->currentPage()+1, $users->currentPage()+2]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($p <= $users->lastPage()): ?>
                            <a class="h-8 w-8 flex items-center justify-center rounded-lg <?php echo e($p === $users->currentPage() ? 'bg-primary text-on-primary' : 'bg-white shadow-sm text-on-surface-variant hover:text-primary'); ?> font-bold text-xs" href="<?php echo e($users->url($p)); ?>"><?php echo e($p); ?></a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <a class="h-8 w-8 flex items-center justify-center rounded-lg bg-white shadow-sm text-on-surface-variant hover:text-primary <?php echo e($users->hasMorePages() ? '' : 'pointer-events-none opacity-50'); ?>" href="<?php echo e($users->nextPageUrl() ?? '#'); ?>">
                        <span class="material-symbols-outlined text-lg">chevron_right</span>
                    </a>
                </div>
            </div>
        </section>
    </div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', ['active' => 'users', 'searchPlaceholder' => 'Tìm người dùng...' ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\13.10.5 DCCNTT\TruongHoc\cntt DA\DoAnChuyenNganh\LARAVEL\ThuVien\resources\views/users/index.blade.php ENDPATH**/ ?>