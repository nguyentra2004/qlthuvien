<?php $__env->startSection('title', 'Thư viện số | Sửa người dùng'); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-3xl mx-auto">
        <section class="flex items-end justify-between gap-6 mb-8">
            <div>
                <h1 class="text-4xl font-extrabold tracking-tight text-on-surface mb-2">Sửa người dùng</h1>
                <p class="text-on-surface-variant font-medium">Cập nhật thông tin tài khoản.</p>
            </div>
            <a class="px-6 py-3 rounded-full bg-surface-container-low text-on-surface-variant font-bold hover:bg-surface-container-high transition-colors" href="<?php echo e(route('users.index')); ?>">
                Quay lại
            </a>
        </section>

        <div class="bg-surface-container-lowest rounded-3xl p-6 sm:p-8 shadow-[0px_20px_40px_rgba(44,47,49,0.06)]">
            <form method="post" action="<?php echo e(route('users.update', $user->id)); ?>" class="space-y-6" novalidate>
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <label class="block">
                        <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Họ tên</span>
                        <input name="name" value="<?php echo e(old('name', $user->name)); ?>" class="mt-2 w-full h-14 px-4 bg-surface-container-low border-none rounded-xl text-on-surface focus:ring-2 focus:ring-primary/40 transition-all" required>
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="mt-2 text-xs font-bold text-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </label>

                    <label class="block">
                        <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Địa chỉ email</span>
                        <input name="email" type="email" value="<?php echo e(old('email', $user->email)); ?>" class="mt-2 w-full h-14 px-4 bg-surface-container-low border-none rounded-xl text-on-surface focus:ring-2 focus:ring-primary/40 transition-all" required>
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="mt-2 text-xs font-bold text-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <label class="block">
                        <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Vai trò</span>
                        <div class="mt-2 relative">
                            <input type="hidden" name="role" id="u_edit_role" value="<?php echo e(old('role', $user->role ?? 'user')); ?>"/>
                            <button type="button" class="w-full h-14 px-4 rounded-xl bg-surface-container-low border-none focus:ring-2 focus:ring-primary/20 shadow-[inset_0_0_0_1px_rgba(171,173,175,0.18)] flex items-center justify-between gap-3 text-sm font-semibold text-on-surface" id="u_edit_role_btn">
                                <span class="truncate text-left" id="u_edit_role_label">Người dùng</span>
                                <span class="material-symbols-outlined text-on-surface-variant">expand_more</span>
                            </button>
                            <div id="u_edit_role_dd" class="absolute left-0 right-0 mt-2 bg-white/90 rounded-2xl shadow-[0px_24px_60px_rgba(44,47,49,0.14)] border border-outline-variant/20 overflow-hidden hidden z-10">
                                <div class="p-1">
                                    <button type="button" class="w-full text-left px-4 py-3 rounded-xl hover:bg-surface-container-low/60 focus:outline-none focus:ring-2 focus:ring-primary/25 transition-colors u-edit-role-item" data-value="user" data-label="Người dùng">Người dùng</button>
                                    <button type="button" class="w-full text-left px-4 py-3 rounded-xl hover:bg-surface-container-low/60 focus:outline-none focus:ring-2 focus:ring-primary/25 transition-colors u-edit-role-item" data-value="admin" data-label="Quản trị">Quản trị</button>
                                </div>
                            </div>
                        </div>
                        <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="mt-2 text-xs font-bold text-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </label>

                    <label class="block">
                        <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Trạng thái</span>
                        <div class="mt-2 flex items-center justify-between gap-4 h-14 px-4 rounded-xl bg-surface-container-low shadow-[inset_0_0_0_1px_rgba(171,173,175,0.18)]">
                            <div class="min-w-0">
                                <div class="text-sm font-semibold text-on-surface truncate">Trạng thái tài khoản</div>
                                <div class="text-[11px] text-on-surface-variant font-medium" id="u_edit_status_hint">Hoạt động</div>
                            </div>
                            <input type="hidden" name="status" id="u_edit_status" value="<?php echo e(old('status', $user->status ?? 'active')); ?>"/>
                            <button type="button" class="relative inline-flex items-center h-8 w-14 rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-primary/25" id="u_edit_status_toggle" aria-label="Toggle status">
                                <span class="sr-only">Trạng thái</span>
                                <span class="inline-block h-7 w-7 transform rounded-full bg-white shadow transition-transform" id="u_edit_status_knob"></span>
                            </button>
                        </div>
                        <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="mt-2 text-xs font-bold text-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <label class="block">
                        <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Mật khẩu mới (tuỳ chọn)</span>
                        <input name="password" type="password" class="mt-2 w-full h-14 px-4 bg-surface-container-low border-none rounded-xl text-on-surface focus:ring-2 focus:ring-primary/40 transition-all">
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="mt-2 text-xs font-bold text-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </label>

                    <label class="block">
                        <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Xác nhận mật khẩu mới</span>
                        <input name="password_confirmation" type="password" class="mt-2 w-full h-14 px-4 bg-surface-container-low border-none rounded-xl text-on-surface focus:ring-2 focus:ring-primary/40 transition-all">
                    </label>
                </div>

                <div class="pt-4 flex flex-col sm:flex-row-reverse gap-3">
                    <button class="w-full sm:w-auto px-10 py-4 bg-gradient-to-r from-primary to-primary-dim text-on-primary font-bold rounded-full hover:scale-[1.02] active:scale-95 transition-all shadow-lg shadow-primary/20" type="submit">
                        Cập nhật
                    </button>
                    <a class="w-full sm:w-auto px-10 py-4 bg-surface-container-low text-on-surface-variant font-bold rounded-full hover:bg-surface-container-high transition-colors text-center" href="<?php echo e(route('users.index')); ?>">
                        Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
      (function () {
        const roleHidden = document.getElementById('u_edit_role');
        const roleBtn = document.getElementById('u_edit_role_btn');
        const roleDd = document.getElementById('u_edit_role_dd');
        const roleLabel = document.getElementById('u_edit_role_label');
        const roleItems = Array.from(document.querySelectorAll('.u-edit-role-item'));

        const statusHidden = document.getElementById('u_edit_status');
        const statusToggle = document.getElementById('u_edit_status_toggle');
        const statusKnob = document.getElementById('u_edit_status_knob');
        const statusHint = document.getElementById('u_edit_status_hint');

        function closeRole() { roleDd && roleDd.classList.add('hidden'); }
        function syncRole() {
          const v = String(roleHidden?.value || 'user');
          roleLabel.textContent = v === 'admin' ? 'Quản trị' : 'Người dùng';
        }
        syncRole();

        roleBtn && roleBtn.addEventListener('click', () => {
          if (!roleDd) return;
          roleDd.classList.toggle('hidden');
        });
        roleItems.forEach((it) => {
          it.addEventListener('click', () => {
            const v = it.getAttribute('data-value') || 'user';
            const lb = it.getAttribute('data-label') || it.textContent || '';
            if (roleHidden) roleHidden.value = v;
            if (roleLabel) roleLabel.textContent = lb.trim();
            closeRole();
          });
        });

        function setStatus(value) {
          const v = value === 'disabled' ? 'disabled' : 'active';
          if (statusHidden) statusHidden.value = v;
          const isActive = v === 'active';
          if (statusHint) statusHint.textContent = isActive ? 'Hoạt động' : 'Tạm khóa';
          if (statusToggle) statusToggle.classList.toggle('bg-primary', isActive);
          if (statusToggle) statusToggle.classList.toggle('bg-surface-container-highest', !isActive);
          if (statusKnob) statusKnob.style.transform = isActive ? 'translateX(24px)' : 'translateX(0px)';
        }
        setStatus(String(statusHidden?.value || 'active'));

        statusToggle && statusToggle.addEventListener('click', () => {
          const cur = String(statusHidden?.value || 'active');
          setStatus(cur === 'active' ? 'disabled' : 'active');
        });

        document.addEventListener('click', (e) => {
          const t = e.target;
          if (!(t instanceof Node)) return;
          if (roleDd && (roleDd.contains(t) || (roleBtn && roleBtn.contains(t)))) return;
          closeRole();
        });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeRole(); });
      })();
    </script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', ['active' => 'users', 'searchPlaceholder' => 'Tìm người dùng...' ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\13.10.5 DCCNTT\TruongHoc\cntt DA\DoAnChuyenNganh\LARAVEL\ThuVien\resources\views/users/edit.blade.php ENDPATH**/ ?>