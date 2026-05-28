<?php $__env->startSection('title', 'Thư viện số | Hồ sơ'); ?>

<?php $__env->startSection('content'); ?>
    <section class="flex justify-between items-end mb-12">
        <div>
            <h1 class="text-5xl font-extrabold font-headline tracking-tighter text-on-surface">Hồ sơ</h1>
            <p class="text-on-surface-variant mt-3 max-w-xl font-body leading-relaxed">Quản lý thông tin cá nhân, ảnh đại diện và bảo mật tài khoản.</p>
        </div>
    </section>

    <?php if(session('success')): ?>
        <div class="mb-8 bg-primary/10 text-primary px-6 py-4 rounded-2xl font-bold flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="mb-8 bg-error-container/20 text-on-error-container px-6 py-4 rounded-2xl font-bold">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined">error</span>
                Có lỗi xảy ra, vui lòng kiểm tra lại.
            </div>
        </div>
    <?php endif; ?>

    <section class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="bg-surface-container-lowest rounded-3xl p-8 shadow-[0px_20px_40px_rgba(44,47,49,0.06)]">
            <h3 class="text-xl font-bold font-headline">Avatar</h3>
            <p class="text-sm text-on-surface-variant mt-1">Upload ảnh đại diện (jpg/png/webp, tối đa 10MB).</p>

            <div class="mt-6 flex flex-col sm:flex-row sm:items-center gap-6">
                <div class="w-20 h-20 rounded-2xl overflow-hidden bg-surface-container-high flex items-center justify-center ring-2 ring-primary/10">
                    <?php if($user->avatar_path): ?>
                        <img class="w-full h-full object-cover" alt="Avatar" src="<?php echo e(asset('storage/'.$user->avatar_path)); ?>"/>
                    <?php else: ?>
                        <span class="material-symbols-outlined text-4xl text-on-surface-variant">person</span>
                    <?php endif; ?>
                </div>
                <form method="post" action="<?php echo e(route('admin.profile.avatar')); ?>" enctype="multipart/form-data" class="flex-1 w-full">
                    <?php echo csrf_field(); ?>
                    <label class="group flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-surface-container-low rounded-2xl px-5 py-4 cursor-pointer hover:bg-surface-container-high transition-colors shadow-[inset_0_0_0_1px_rgba(171,173,175,0.18)]">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="material-symbols-outlined text-primary bg-primary-container/30 p-2 rounded-xl">photo_camera</span>
                            <div class="min-w-0">
                                <div class="text-sm font-bold text-on-surface truncate" id="avatar_name">Chưa chọn file</div>
                                <div class="text-xs text-on-surface-variant truncate">Chọn ảnh (JPG/PNG/WEBP) tối đa 10MB</div>
                            </div>
                        </div>
                        <span class="shrink-0 w-full sm:w-auto text-center px-4 py-2 rounded-full bg-white text-on-surface-variant font-bold text-xs group-hover:text-primary transition-colors">Chọn file</span>
                        <input id="avatar_input" name="avatar" type="file" accept="image/*" class="hidden"/>
                    </label>
                    <?php $__errorArgs = ['avatar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="mt-2 text-xs font-bold text-error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <button class="mt-4 bg-primary text-on-primary px-5 py-2.5 rounded-full font-bold shadow-lg hover:scale-105 active:scale-95 transition-all inline-flex items-center gap-2" type="submit">
                        <span class="material-symbols-outlined">upload</span>
                        Cập nhật avatar
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2 bg-surface-container-lowest rounded-3xl p-8 shadow-[0px_20px_40px_rgba(44,47,49,0.06)]">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-xl font-bold font-headline">Tài khoản</h3>
                    <p class="text-sm text-on-surface-variant mt-1">Cập nhật thông tin cơ bản.</p>

                    <form method="post" action="<?php echo e(route('admin.profile.update')); ?>" class="mt-6 space-y-4">
                        <?php echo csrf_field(); ?>
                        <label class="block">
                            <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Tên</span>
                            <input name="name" value="<?php echo e(old('name', $user->name)); ?>" class="mt-2 w-full rounded-xl bg-surface-container-highest border-none focus:ring-2 focus:ring-primary/20"/>
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="mt-2 text-xs font-bold text-error"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </label>
                        <label class="block">
                            <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Địa chỉ email</span>
                            <input value="<?php echo e($user->email); ?>" class="mt-2 w-full rounded-xl bg-surface-container-highest border-none opacity-70" disabled/>
                        </label>
                        <button class="bg-primary text-on-primary px-5 py-2.5 rounded-full font-bold shadow-lg hover:scale-105 active:scale-95 transition-all inline-flex items-center gap-2" type="submit">
                            <span class="material-symbols-outlined">save</span>
                            Lưu
                        </button>
                    </form>
                </div>

                <div>
                    <h3 class="text-xl font-bold font-headline">Bảo mật</h3>
                    <p class="text-sm text-on-surface-variant mt-1">Đổi mật khẩu đăng nhập.</p>

                    <form method="post" action="<?php echo e(route('admin.profile.password')); ?>" class="mt-6 space-y-4">
                        <?php echo csrf_field(); ?>
                        <label class="block">
                            <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Mật khẩu hiện tại</span>
                            <input name="current_password" type="password" class="mt-2 w-full rounded-xl bg-surface-container-highest border-none focus:ring-2 focus:ring-primary/20"/>
                            <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="mt-2 text-xs font-bold text-error"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </label>
                        <label class="block">
                            <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Mật khẩu mới</span>
                            <input name="password" type="password" class="mt-2 w-full rounded-xl bg-surface-container-highest border-none focus:ring-2 focus:ring-primary/20"/>
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="mt-2 text-xs font-bold text-error"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </label>
                        <label class="block">
                            <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Xác nhận mật khẩu mới</span>
                            <input name="password_confirmation" type="password" class="mt-2 w-full rounded-xl bg-surface-container-highest border-none focus:ring-2 focus:ring-primary/20"/>
                        </label>
                        <button class="bg-secondary text-white px-5 py-2.5 rounded-full font-bold shadow-lg hover:scale-105 active:scale-95 transition-all inline-flex items-center gap-2" type="submit">
                            <span class="material-symbols-outlined">lock_reset</span>
                            Cập nhật mật khẩu
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <script>
      (function () {
        const input = document.getElementById('avatar_input');
        const name = document.getElementById('avatar_name');
        if (!input || !name) return;
        input.addEventListener('change', () => {
          const f = input.files && input.files[0];
          name.textContent = f ? f.name : 'Chưa chọn file';
        });
      })();
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', ['active' => 'profile', 'searchPlaceholder' => 'Tìm trong hồ sơ...' ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\13.10.5 DCCNTT\TruongHoc\cntt DA\DoAnChuyenNganh\LARAVEL\ThuVien\resources\views/admin/profile/show.blade.php ENDPATH**/ ?>