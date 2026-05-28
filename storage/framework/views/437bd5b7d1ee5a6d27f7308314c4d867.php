<?php $__env->startSection('title', 'Thư viện số | Sửa sách'); ?>

<?php $__env->startSection('content'); ?>
    <section class="flex justify-between items-end mb-12">
        <div>
            <h1 class="text-5xl font-extrabold font-headline tracking-tighter text-on-surface">Sửa sách</h1>
            <p class="text-on-surface-variant mt-3 max-w-xl font-body leading-relaxed">Cập nhật thông tin sách và ảnh bìa.</p>
        </div>
        <div class="flex gap-4">
            <a class="bg-surface-container-low px-6 py-2.5 rounded-full font-bold text-on-surface-variant hover:bg-surface-container-high transition-colors flex items-center gap-2" href="<?php echo e(route('books.index')); ?>">
                <span class="material-symbols-outlined">arrow_back</span>
                Quay lại
            </a>
        </div>
    </section>

    <section class="bg-surface-container-lowest rounded-[2rem] p-8 md:p-12 shadow-[0px_20px_40px_rgba(44,47,49,0.06)] border-none relative overflow-hidden max-w-5xl w-full mx-auto">
        <form method="post" action="<?php echo e(route('books.update', $book)); ?>" enctype="multipart/form-data" class="space-y-10">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <label class="block">
                    <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Tên sách</span>
                    <input name="title" type="text" value="<?php echo e(old('title', $book->title)); ?>" class="mt-2 w-full h-14 px-4 bg-surface-container-low border-none rounded-xl text-on-surface focus:ring-2 focus:ring-primary/40 transition-all" required>
                    <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="mt-2 text-xs font-bold text-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>

                <label class="block">
                    <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Tác giả</span>
                    <input name="author" type="text" value="<?php echo e(old('author', $book->author)); ?>" class="mt-2 w-full h-14 px-4 bg-surface-container-low border-none rounded-xl text-on-surface focus:ring-2 focus:ring-primary/40 transition-all" required>
                    <?php $__errorArgs = ['author'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="mt-2 text-xs font-bold text-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>

                <label class="block">
                    <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">ISBN</span>
                    <input name="isbn" type="text" value="<?php echo e(old('isbn', $book->isbn)); ?>" class="mt-2 w-full h-14 px-4 bg-surface-container-low border-none rounded-xl text-on-surface focus:ring-2 focus:ring-primary/40 transition-all" required>
                    <?php $__errorArgs = ['isbn'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="mt-2 text-xs font-bold text-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>

                <label class="block">
                    <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Thể loại</span>
                    <input type="hidden" name="category_id" id="category_id_edit" value="<?php echo e(old('category_id', $book->category_id)); ?>" required>
                    <div class="mt-2 relative">
                        <button type="button" id="cat_btn_edit" class="w-full h-14 px-4 bg-surface-container-low border-none rounded-xl text-on-surface focus:ring-2 focus:ring-primary/40 transition-all shadow-[inset_0_0_0_1px_rgba(171,173,175,0.14)] flex items-center justify-between gap-3">
                            <span class="truncate text-left" id="cat_label_edit">-- Chọn thể loại --</span>
                            <span class="material-symbols-outlined text-on-surface-variant">expand_more</span>
                        </button>

                        <div id="cat_dd_edit" class="absolute left-0 right-0 mt-2 bg-white/90 rounded-2xl shadow-[0px_24px_60px_rgba(44,47,49,0.14)] border border-outline-variant/20 overflow-hidden hidden">
                            <div class="px-4 py-3 bg-surface-container-low/40">
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
                                    <input id="cat_search_edit" type="text" class="w-full h-11 pl-10 pr-3 rounded-xl bg-white border-none focus:ring-2 focus:ring-primary/25 text-sm" placeholder="Tìm thể loại..." autocomplete="off">
                                </div>
                            </div>
                            <div class="max-h-56 overflow-auto p-1" id="cat_list_edit">
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <button type="button" class="cat_item_edit w-full text-left px-4 py-3 rounded-xl hover:bg-surface-container-low/60 focus:outline-none focus:ring-2 focus:ring-primary/25 transition-colors" data-id="<?php echo e($c->id); ?>" data-name="<?php echo e($c->name); ?>">
                                        <div class="text-sm font-bold truncate"><?php echo e($c->name); ?></div>
                                    </button>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                    <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="mt-2 text-xs font-bold text-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>

                <label class="block">
                    <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Tổng số lượng</span>
                    <input name="quantity_total" type="number" min="0" value="<?php echo e(old('quantity_total', $book->quantity_total)); ?>" class="mt-2 w-full h-14 px-4 bg-surface-container-low border-none rounded-xl text-on-surface focus:ring-2 focus:ring-primary/40 transition-all" required>
                    <?php $__errorArgs = ['quantity_total'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="mt-2 text-xs font-bold text-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>

                <label class="block">
                    <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Số lượng còn lại</span>
                    <input name="quantity_available" type="number" min="0" value="<?php echo e(old('quantity_available', $book->quantity_available)); ?>" class="mt-2 w-full h-14 px-4 bg-surface-container-low border-none rounded-xl text-on-surface focus:ring-2 focus:ring-primary/40 transition-all" required>
                    <?php $__errorArgs = ['quantity_available'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="mt-2 text-xs font-bold text-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>

                <div class="block md:col-span-2">
                    <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Ảnh bìa (tuỳ chọn)</span>
                    <div class="mt-2">
                        <label class="group flex items-center justify-between gap-4 bg-surface-container-low rounded-2xl px-5 py-4 cursor-pointer hover:bg-surface-container-high transition-colors shadow-[inset_0_0_0_1px_rgba(171,173,175,0.18)]">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="material-symbols-outlined text-primary bg-primary-container/30 p-2 rounded-xl">image</span>
                                <div class="min-w-0">
                                    <div class="text-sm font-bold text-on-surface truncate" id="cover_name_edit"><?php echo e($book->cover_image_path ? 'Đã có ảnh bìa' : 'Chưa chọn file'); ?></div>
                                    <div class="text-xs text-on-surface-variant truncate">Chọn ảnh bìa mới (JPG/PNG/WEBP) tối đa 10MB</div>
                                </div>
                            </div>
                            <span class="px-4 py-2 rounded-full bg-white text-on-surface-variant font-bold text-xs group-hover:text-primary transition-colors">Chọn file</span>
                            <input id="cover_input_edit" name="cover" type="file" accept="image/*" class="hidden">
                        </label>
                    </div>
                    <?php $__errorArgs = ['cover'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="mt-2 text-xs font-bold text-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <?php if($book->cover_image_path): ?>
                        <div class="mt-4 flex items-center gap-4 bg-surface-container-low rounded-2xl p-4">
                            <img src="<?php echo e(asset('storage/'.$book->cover_image_path)); ?>" alt="" class="rounded-xl" style="width:72px;height:72px;object-fit:cover;">
                            <div class="text-xs text-on-surface-variant">
                                <div class="font-bold text-on-surface">Ảnh bìa hiện tại</div>
                                <div class="font-mono"><?php echo e($book->cover_image_path); ?></div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="pt-2 flex flex-col md:flex-row-reverse gap-4">
                <button class="w-full md:w-auto px-10 py-4 bg-gradient-to-r from-primary to-primary-dim text-on-primary font-bold rounded-full hover:scale-[1.03] active:scale-95 transition-all duration-200 shadow-lg shadow-primary/20 flex items-center justify-center gap-2" type="submit">
                    Cập nhật
                    <span class="material-symbols-outlined">arrow_forward</span>
                </button>
                <a class="w-full md:w-auto px-10 py-4 bg-secondary-container text-on-secondary-container font-bold rounded-full hover:bg-secondary-fixed transition-all duration-200 flex items-center justify-center gap-2" href="<?php echo e(route('books.index')); ?>">
                    Hủy
                </a>
            </div>
        </form>

        <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-primary/5 rounded-full blur-2xl"></div>
    </section>

    <script>
      (function () {
        // category dropdown (custom to avoid native select UI)
        const btn = document.getElementById('cat_btn_edit');
        const dd = document.getElementById('cat_dd_edit');
        const label = document.getElementById('cat_label_edit');
        const hidden = document.getElementById('category_id_edit');
        const search = document.getElementById('cat_search_edit');
        const items = Array.from(document.querySelectorAll('.cat_item_edit'));
        const oldId = (hidden && hidden.value ? String(hidden.value) : '');

        function openDd() {
          if (!dd) return;
          dd.classList.remove('hidden');
          requestAnimationFrame(() => search && search.focus());
        }
        function closeDd() {
          if (!dd) return;
          dd.classList.add('hidden');
          if (search) search.value = '';
          items.forEach((it) => it.classList.remove('hidden'));
        }
        function setValue(id, nameText) {
          if (hidden) hidden.value = id;
          if (label) label.textContent = nameText;
        }

        if (oldId) {
          const chosen = items.find((it) => String(it.dataset.id) === oldId);
          if (chosen) setValue(oldId, chosen.dataset.name || chosen.textContent.trim());
        }

        if (btn && dd) {
          btn.addEventListener('click', () => (dd.classList.contains('hidden') ? openDd() : closeDd()));
          document.addEventListener('click', (e) => {
            if (!dd || !btn) return;
            const target = e.target;
            if (target instanceof Node && (dd.contains(target) || btn.contains(target))) return;
            closeDd();
          });
          document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeDd();
          });
        }

        items.forEach((it) => {
          it.addEventListener('click', () => {
            const id = String(it.dataset.id || '');
            const nm = String(it.dataset.name || it.textContent || '').trim();
            if (id) setValue(id, nm);
            closeDd();
          });
        });

        if (search) {
          search.addEventListener('input', () => {
            const q = search.value.trim().toLowerCase();
            items.forEach((it) => {
              const nm = String(it.dataset.name || '').toLowerCase();
              it.classList.toggle('hidden', q && !nm.includes(q));
            });
          });
        }

        const input = document.getElementById('cover_input_edit');
        const name = document.getElementById('cover_name_edit');
        if (!input || !name) return;
        input.addEventListener('change', () => {
          const f = input.files && input.files[0];
          name.textContent = f ? f.name : '<?php echo e($book->cover_image_path ? 'Đã có ảnh bìa' : 'Chưa chọn file'); ?>';
        });
      })();
    </script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', ['active' => 'books', 'searchPlaceholder' => 'Sửa thông tin sách...'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\13.10.5 DCCNTT\TruongHoc\cntt DA\DoAnChuyenNganh\LARAVEL\ThuVien\resources\views/books/edit.blade.php ENDPATH**/ ?>