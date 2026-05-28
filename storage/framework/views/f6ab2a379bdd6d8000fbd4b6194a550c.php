<?php $__env->startSection('title', 'Thư viện số | Danh sách sách'); ?>

<?php $__env->startSection('content'); ?>
        <section class="flex justify-between items-end mb-12">
            <div>
                <nav class="flex items-center gap-2 text-xs text-on-surface-variant mb-3 font-medium tracking-wide">
                    <span>Kho lưu trữ</span>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    <span class="text-primary">Kho sách</span>
                </nav>
                <h1 class="text-5xl font-extrabold font-headline tracking-tighter text-on-surface">Bộ sưu tập sách</h1>
                <p class="text-on-surface-variant mt-3 max-w-md font-body leading-relaxed">Quản lý và theo dõi kho sách thư viện với giao diện thống nhất theo thiết kế.</p>
            </div>
            <div class="flex gap-4">
                <form method="get" action="<?php echo e(route('books.index')); ?>" class="flex items-center gap-2 bg-surface-container-low px-4 py-2.5 rounded-xl text-on-surface-variant font-medium text-sm relative" id="book_filter_form">
                    <span class="material-symbols-outlined text-[20px]">filter_list</span>
                    <input type="hidden" name="category_id" id="book_filter_category" value="<?php echo e($categoryId); ?>"/>
                    <button type="button" class="flex items-center gap-2" id="book_filter_btn">
                        <span class="text-sm font-medium" id="book_filter_label">Tất cả thể loại</span>
                        <span class="material-symbols-outlined text-[18px]">expand_more</span>
                    </button>
                    <button class="hidden" type="submit">Lọc</button>

                    <div id="book_filter_dd" class="absolute left-0 right-0 top-full mt-2 bg-white/90 rounded-2xl shadow-[0px_24px_60px_rgba(44,47,49,0.14)] border border-outline-variant/20 overflow-hidden hidden z-10">
                        <div class="px-4 py-3 bg-surface-container-low/40">
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
                                <input id="book_filter_search" type="text" class="w-full h-11 pl-10 pr-3 rounded-xl bg-white border-none focus:ring-2 focus:ring-primary/25 text-sm" placeholder="Tìm thể loại..." autocomplete="off">
                            </div>
                        </div>
                        <div class="max-h-56 overflow-auto p-1" id="book_filter_list">
                            <button type="button" class="book_filter_item w-full text-left px-4 py-3 rounded-xl hover:bg-surface-container-low/60 focus:outline-none focus:ring-2 focus:ring-primary/25 transition-colors" data-id="" data-name="Tất cả thể loại">
                                <div class="text-sm font-bold truncate">Tất cả thể loại</div>
                            </button>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <button type="button" class="book_filter_item w-full text-left px-4 py-3 rounded-xl hover:bg-surface-container-low/60 focus:outline-none focus:ring-2 focus:ring-primary/25 transition-colors" data-id="<?php echo e($c->id); ?>" data-name="<?php echo e($c->name); ?>">
                                    <div class="text-sm font-bold truncate"><?php echo e($c->name); ?></div>
                                </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </form>
                <a class="bg-primary text-on-primary px-6 py-2.5 rounded-full font-bold shadow-lg hover:scale-105 active:scale-95 transition-all flex items-center gap-2" href="<?php echo e(route('books.create')); ?>">
                    <span class="material-symbols-outlined">add</span>
                    Thêm sách
                </a>
            </div>
        </section>

        <script>
          (function () {
            const form = document.getElementById('book_filter_form');
            const btn = document.getElementById('book_filter_btn');
            const dd = document.getElementById('book_filter_dd');
            const label = document.getElementById('book_filter_label');
            const hidden = document.getElementById('book_filter_category');
            const search = document.getElementById('book_filter_search');
            const items = Array.from(document.querySelectorAll('.book_filter_item'));

            function openDd() { dd.classList.remove('hidden'); requestAnimationFrame(() => search && search.focus()); }
            function closeDd() {
              dd.classList.add('hidden');
              if (search) search.value = '';
              items.forEach((it) => it.classList.remove('hidden'));
            }

            // hydrate label
            const current = items.find((it) => String(it.dataset.id || '') === String(hidden.value || ''));
            if (current) label.textContent = String(current.dataset.name || '').trim() || 'Tất cả thể loại';

            btn.addEventListener('click', () => (dd.classList.contains('hidden') ? openDd() : closeDd()));
            items.forEach((it) => {
              it.addEventListener('click', () => {
                hidden.value = String(it.dataset.id || '');
                label.textContent = String(it.dataset.name || '').trim() || 'Tất cả thể loại';
                closeDd();
                form.submit();
              });
            });
            search.addEventListener('input', () => {
              const q = search.value.trim().toLowerCase();
              items.forEach((it) => {
                const nm = String(it.dataset.name || '').toLowerCase();
                it.classList.toggle('hidden', q && !nm.includes(q));
              });
            });
            document.addEventListener('click', (e) => {
              const t = e.target;
              if (!(t instanceof Node)) return;
              if (dd.contains(t) || btn.contains(t)) return;
              closeDd();
            });
            document.addEventListener('keydown', (e) => {
              if (e.key === 'Escape') closeDd();
            });
          })();
        </script>

        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-12">
            <div class="lg:col-span-8 bg-surface-container-lowest p-6 sm:p-8 rounded-3xl shadow-[0px_20px_40px_rgba(44,47,49,0.06)] flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6 relative overflow-hidden">
                <div class="relative z-10">
                    <p class="text-sm font-bold text-on-surface-variant uppercase tracking-widest mb-2">Tình trạng kho</p>
                    <div class="text-6xl font-extrabold font-headline text-on-surface"><?php echo e(number_format($inventoryHealth)); ?></div>
                    <p class="text-sm text-on-surface-variant mt-2 font-medium flex items-center gap-1">
                        <span class="material-symbols-outlined text-green-500 text-sm">inventory_2</span>
                        <span class="text-green-600"><?php echo e(number_format($availableCount)); ?></span> sẵn có
                    </p>
                </div>
                <div class="relative z-10 flex gap-4">
                    <div class="flex flex-col items-center p-4 bg-surface-container-low rounded-2xl">
                        <span class="text-xl font-bold font-headline"><?php echo e(number_format($availableCount)); ?></span>
                        <span class="text-[10px] uppercase tracking-tighter font-bold text-on-surface-variant">Còn sẵn</span>
                    </div>
                    <div class="flex flex-col items-center p-4 bg-tertiary-container/30 rounded-2xl">
                        <span class="text-xl font-bold font-headline text-tertiary"><?php echo e(number_format($onLoanCount)); ?></span>
                        <span class="text-[10px] uppercase tracking-tighter font-bold text-on-tertiary-fixed-variant">Đang mượn</span>
                    </div>
                </div>
                <div class="absolute -right-20 -bottom-20 w-64 h-64 bg-primary/5 rounded-full blur-3xl"></div>
            </div>

            <div class="lg:col-span-4 bg-primary p-6 sm:p-8 rounded-3xl shadow-xl flex flex-col justify-between text-on-primary">
                <div class="flex justify-between items-start">
                    <span class="material-symbols-outlined text-4xl">auto_stories</span>
                    <span class="bg-white/20 px-3 py-1 rounded-full text-xs font-bold">Ưu tiên</span>
                </div>
                <div>
                    <h3 class="text-2xl font-bold font-headline leading-tight">Bảo trì danh mục dự kiến vào Chủ nhật.</h3>
                    <button class="mt-4 text-sm font-bold flex items-center gap-2 hover:underline" type="button" onclick="return false;">
                        Xem chi tiết <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </button>
                </div>
            </div>
        </section>

        <section class="bg-surface-container-lowest rounded-[2rem] shadow-[0px_20px_40px_rgba(44,47,49,0.06)] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[900px]">
                <thead>
                    <tr class="bg-surface-container-low/50">
                        <th class="px-4 sm:px-8 py-5 text-[11px] uppercase tracking-[0.2em] font-extrabold text-on-surface-variant">Sách</th>
                        <th class="px-4 sm:px-8 py-5 text-[11px] uppercase tracking-[0.2em] font-extrabold text-on-surface-variant">Thể loại</th>
                        <th class="hidden md:table-cell px-4 sm:px-8 py-5 text-[11px] uppercase tracking-[0.2em] font-extrabold text-on-surface-variant text-center">Trạng thái</th>
                        <th class="px-4 sm:px-8 py-5 text-[11px] uppercase tracking-[0.2em] font-extrabold text-on-surface-variant text-center">Tồn</th>
                        <th class="px-4 sm:px-8 py-5 text-[11px] uppercase tracking-[0.2em] font-extrabold text-on-surface-variant text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-container-low">
                    <?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="group hover:bg-surface-container-low/30 transition-all cursor-pointer">
                            <td class="px-4 sm:px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="h-16 w-12 rounded-lg bg-surface-container shadow-sm overflow-hidden flex-shrink-0">
                                        <?php if($book->cover_image_path): ?>
                                            <img alt="Ảnh bìa" class="w-full h-full object-cover" src="<?php echo e(asset('storage/'.$book->cover_image_path)); ?>"/>
                                        <?php else: ?>
                                            <div class="w-full h-full flex items-center justify-center text-[10px] font-bold text-on-surface-variant">Không ảnh</div>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <p class="font-bold text-on-surface font-headline"><?php echo e($book->title); ?></p>
                                        <p class="text-sm text-on-surface-variant font-body"><?php echo e($book->author); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 sm:px-8 py-6">
                                <span class="px-3 py-1 <?php echo e($book->category_badge_class ?? 'bg-secondary-container text-on-secondary-container'); ?> text-[11px] font-bold rounded-full uppercase tracking-wider"><?php echo e($book->category?->name); ?></span>
                            </td>
                            <td class="hidden md:table-cell px-4 sm:px-8 py-6 text-center">
                                <div class="flex justify-center">
                                    <span class="w-2.5 h-2.5 <?php echo e($book->stock_dot_class ?? 'bg-surface-variant'); ?> rounded-full <?php echo e($book->stock_pulse_class ?? ''); ?>"></span>
                                </div>
                            </td>
                            <td class="px-4 sm:px-8 py-6 text-center font-headline font-bold text-on-surface"><?php echo e(str_pad((string)($book->stock_count ?? (int) $book->quantity_available), 2, '0', STR_PAD_LEFT)); ?></td>
                            <td class="px-4 sm:px-8 py-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <a class="p-2 text-on-surface-variant hover:text-primary transition-colors hover:bg-primary/5 rounded-lg" href="<?php echo e(route('books.edit', $book)); ?>">
                                        <span class="material-symbols-outlined">edit</span>
                                    </a>
                                    <form method="post" action="<?php echo e(route('books.destroy', $book)); ?>" class="js-confirm" data-confirm-title="Xác nhận xóa sách" data-confirm-message="Bạn có chắc muốn xóa sách này? Thao tác này không thể hoàn tác.">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button class="p-2 text-on-surface-variant hover:text-error transition-colors hover:bg-error/5 rounded-lg" type="submit">
                                            <span class="material-symbols-outlined">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td class="px-8 py-10 text-center text-on-surface-variant font-medium" colspan="5">Chưa có sách.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                </table>
            </div>

            <div class="px-4 sm:px-8 py-6 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 bg-surface-container-low/20">
                <p class="text-sm text-on-surface-variant font-medium">
                    Hiển thị <span class="font-bold text-on-surface"><?php echo e($books->total() ? $from : 0); ?> - <?php echo e($books->total() ? $to : 0); ?></span> / <?php echo e(number_format($books->total())); ?> sách
                </p>
                <div class="flex gap-2">
                    <a class="w-10 h-10 flex items-center justify-center rounded-xl border border-outline-variant text-on-surface-variant hover:bg-white hover:text-primary transition-all <?php echo e($books->onFirstPage() ? 'pointer-events-none opacity-50' : ''); ?>" href="<?php echo e($books->previousPageUrl() ?? '#'); ?>">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </a>

                    <?php $__currentLoopData = [$books->currentPage(), $books->currentPage()+1, $books->currentPage()+2]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($p <= $books->lastPage()): ?>
                            <a class="w-10 h-10 flex items-center justify-center rounded-xl font-bold <?php echo e($p === $books->currentPage() ? 'bg-primary text-on-primary shadow-md' : 'bg-white border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary transition-all'); ?>" href="<?php echo e($books->url($p)); ?>">
                                <?php echo e($p); ?>

                            </a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <a class="w-10 h-10 flex items-center justify-center rounded-xl border border-outline-variant text-on-surface-variant hover:bg-white hover:text-primary transition-all <?php echo e($books->hasMorePages() ? '' : 'pointer-events-none opacity-50'); ?>" href="<?php echo e($books->nextPageUrl() ?? '#'); ?>">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </a>
                </div>
            </div>
        </section>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', ['active' => 'books', 'searchPlaceholder' => 'Tìm kiếm sách, tác giả, ISBN...'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\13.10.5 DCCNTT\TruongHoc\cntt DA\DoAnChuyenNganh\LARAVEL\ThuVien\resources\views/books/index.blade.php ENDPATH**/ ?>