<?php $__env->startSection('title', 'Thư viện số | Sửa thể loại'); ?>

<?php $__env->startSection('content'); ?>
    <section class="flex justify-between items-end mb-12">
        <div>
            <h1 class="text-5xl font-extrabold font-headline tracking-tighter text-on-surface">Sửa thể loại</h1>
            <p class="text-on-surface-variant mt-3 max-w-md font-body leading-relaxed">Cập nhật thông tin thể loại: <span class="font-bold text-on-surface"><?php echo e($category->name); ?></span>.</p>
        </div>
        <div class="flex gap-4">
            <a class="bg-surface-container-low px-6 py-2.5 rounded-full font-bold text-on-surface-variant hover:bg-surface-container-high transition-colors flex items-center gap-2" href="<?php echo e(route('categories.index')); ?>">
                <span class="material-symbols-outlined">arrow_back</span>
                Quay lại
            </a>
        </div>
    </section>

    <section class="bg-surface-container-lowest rounded-[2rem] p-8 md:p-12 shadow-[0px_20px_40px_rgba(44,47,49,0.06)] border-none relative overflow-hidden max-w-3xl w-full mx-auto">
        <form method="post" action="<?php echo e(route('categories.update', $category)); ?>" class="space-y-8">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="space-y-2">
                <div class="flex items-center gap-3 mb-2">
                    <span class="material-symbols-outlined text-primary bg-primary-container/30 p-2 rounded-xl">category</span>
                    <h2 class="font-headline text-xl font-bold">Thông tin thể loại</h2>
                </div>

                <label class="text-on-surface-variant text-sm font-semibold ml-1" for="name">Tên thể loại</label>
                <input name="name" id="name" type="text" value="<?php echo e(old('name', $category->name)); ?>" class="w-full h-14 px-4 bg-surface-container-low border-none rounded-xl text-on-surface focus:ring-2 focus:ring-primary/40 transition-all duration-200" required>
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-xs text-error font-medium mt-1 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">error</span><?php echo e($message); ?>

                    </p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="pt-4 flex flex-col md:flex-row-reverse gap-4">
                <button class="w-full md:w-auto px-10 py-4 bg-gradient-to-r from-primary to-primary-dim text-on-primary font-bold rounded-full hover:scale-[1.03] active:scale-95 transition-all duration-200 shadow-lg shadow-primary/20 flex items-center justify-center gap-2" type="submit">
                    Cập nhật
                    <span class="material-symbols-outlined">arrow_forward</span>
                </button>
                <a class="w-full md:w-auto px-10 py-4 bg-secondary-container text-on-secondary-container font-bold rounded-full hover:bg-secondary-fixed transition-all duration-200 flex items-center justify-center gap-2" href="<?php echo e(route('categories.index')); ?>">
                    Hủy
                </a>
            </div>
        </form>

        <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-primary/5 rounded-full blur-2xl"></div>
    </section>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', ['active' => 'categories', 'searchPlaceholder' => 'Sửa thể loại...'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\13.10.5 DCCNTT\TruongHoc\cntt DA\DoAnChuyenNganh\LARAVEL\ThuVien\resources\views/categories/edit.blade.php ENDPATH**/ ?>