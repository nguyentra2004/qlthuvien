<?php $__env->startSection('title', 'Thư viện số | Cài đặt'); ?>

<?php $__env->startSection('content'); ?>
    <section class="flex justify-between items-end mb-12">
        <div>
            <h1 class="text-5xl font-extrabold font-headline tracking-tighter text-on-surface">Cài đặt</h1>
            <p class="text-on-surface-variant mt-3 max-w-md font-body leading-relaxed">Tùy chỉnh hệ thống, chính sách mượn trả, và cấu hình hiển thị.</p>
        </div>
        <div class="flex gap-4">
            <button class="bg-surface-container-low px-6 py-2.5 rounded-full font-bold text-on-surface-variant hover:bg-surface-container-high transition-colors flex items-center gap-2" type="button" onclick="return false;">
                <span class="material-symbols-outlined">restart_alt</span>
                Đặt lại
            </button>
            <button class="bg-primary text-on-primary px-6 py-2.5 rounded-full font-bold shadow-lg hover:scale-105 active:scale-95 transition-all flex items-center gap-2" type="button" onclick="return false;">
                <span class="material-symbols-outlined">save</span>
                Lưu thay đổi
            </button>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="bg-surface-container-lowest rounded-3xl p-8 shadow-[0px_20px_40px_rgba(44,47,49,0.06)]">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold font-headline">Chính sách mượn</h3>
                    <p class="text-sm text-on-surface-variant mt-1">Quy định mượn, trả và gia hạn.</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-primary-container/30 text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined">policy</span>
                </div>
            </div>

            <div class="mt-8 space-y-4">
                <label class="block">
                    <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Số ngày tối đa</span>
                    <input class="mt-2 w-full rounded-xl bg-surface-container-highest border-none focus:ring-2 focus:ring-primary/20" value="14" type="number" min="1"/>
                </label>
                <label class="block">
                    <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Phạt mỗi ngày (VND)</span>
                    <input class="mt-2 w-full rounded-xl bg-surface-container-highest border-none focus:ring-2 focus:ring-primary/20" value="1000" type="number" min="0" step="100"/>
                </label>
                <label class="block">
                    <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Cho phép gia hạn</span>
                    <div class="mt-2 relative">
                        <button type="button" class="w-full h-12 px-4 rounded-xl bg-surface-container-highest border-none focus:ring-2 focus:ring-primary/20 shadow-[inset_0_0_0_1px_rgba(171,173,175,0.18)] flex items-center justify-between gap-3 text-sm font-semibold text-on-surface" data-dd-btn="renewals">
                            <span class="truncate text-left" data-dd-label="renewals">Có</span>
                            <span class="material-symbols-outlined text-on-surface-variant">expand_more</span>
                        </button>
                        <input type="hidden" value="Có" data-dd-hidden="renewals"/>
                        <div class="absolute left-0 right-0 mt-2 bg-white/90 rounded-2xl shadow-[0px_24px_60px_rgba(44,47,49,0.14)] border border-outline-variant/20 overflow-hidden hidden z-10" data-dd="renewals">
                            <div class="p-1">
                                <button type="button" class="w-full text-left px-4 py-3 rounded-xl hover:bg-surface-container-low/60 focus:outline-none focus:ring-2 focus:ring-primary/25 transition-colors" data-dd-item="renewals" data-value="Có">Có</button>
                                <button type="button" class="w-full text-left px-4 py-3 rounded-xl hover:bg-surface-container-low/60 focus:outline-none focus:ring-2 focus:ring-primary/25 transition-colors" data-dd-item="renewals" data-value="Không">Không</button>
                            </div>
                        </div>
                    </div>
                </label>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-3xl p-8 shadow-[0px_20px_40px_rgba(44,47,49,0.06)]">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold font-headline">Thông báo</h3>
                    <p class="text-sm text-on-surface-variant mt-1">Nhắc hạn trả và cảnh báo quá hạn.</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-secondary-container/40 text-secondary flex items-center justify-center">
                    <span class="material-symbols-outlined">notifications_active</span>
                </div>
            </div>

            <div class="mt-8 space-y-5">
                <label class="flex items-center justify-between gap-4 bg-surface-container-low px-5 py-4 rounded-2xl">
                    <div>
                        <div class="text-sm font-bold">Nhắc trước hạn trả</div>
                        <div class="text-xs text-on-surface-variant">Gửi nhắc trước hạn trả.</div>
                    </div>
                    <input checked class="rounded" type="checkbox"/>
                </label>
                <label class="flex items-center justify-between gap-4 bg-surface-container-low px-5 py-4 rounded-2xl">
                    <div>
                        <div class="text-sm font-bold">Cảnh báo quá hạn</div>
                        <div class="text-xs text-on-surface-variant">Cảnh báo khi quá hạn.</div>
                    </div>
                    <input checked class="rounded" type="checkbox"/>
                </label>
                <label class="block">
                    <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Nhắc trước (giờ)</span>
                    <input class="mt-2 w-full rounded-xl bg-surface-container-highest border-none focus:ring-2 focus:ring-primary/20" value="48" type="number" min="1"/>
                </label>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-3xl p-8 shadow-[0px_20px_40px_rgba(44,47,49,0.06)]">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold font-headline">Giao diện</h3>
                    <p class="text-sm text-on-surface-variant mt-1">Tùy chỉnh giao diện admin.</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-tertiary-container/30 text-tertiary flex items-center justify-center">
                    <span class="material-symbols-outlined">palette</span>
                </div>
            </div>

            <div class="mt-8 space-y-4">
                <label class="block">
                    <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Chủ đề</span>
                    <div class="mt-2 relative">
                        <button type="button" class="w-full h-12 px-4 rounded-xl bg-surface-container-highest border-none focus:ring-2 focus:ring-primary/20 shadow-[inset_0_0_0_1px_rgba(171,173,175,0.18)] flex items-center justify-between gap-3 text-sm font-semibold text-on-surface" data-dd-btn="theme">
                            <span class="truncate text-left" data-dd-label="theme">Sáng</span>
                            <span class="material-symbols-outlined text-on-surface-variant">expand_more</span>
                        </button>
                        <input type="hidden" value="Sáng" data-dd-hidden="theme"/>
                        <div class="absolute left-0 right-0 mt-2 bg-white/90 rounded-2xl shadow-[0px_24px_60px_rgba(44,47,49,0.14)] border border-outline-variant/20 overflow-hidden hidden z-10" data-dd="theme">
                            <div class="p-1">
                                <button type="button" class="w-full text-left px-4 py-3 rounded-xl hover:bg-surface-container-low/60 focus:outline-none focus:ring-2 focus:ring-primary/25 transition-colors" data-dd-item="theme" data-value="Sáng">Sáng</button>
                                <button type="button" class="w-full text-left px-4 py-3 rounded-xl hover:bg-surface-container-low/60 focus:outline-none focus:ring-2 focus:ring-primary/25 transition-colors" data-dd-item="theme" data-value="Tối (sắp có)">Tối (sắp có)</button>
                            </div>
                        </div>
                    </div>
                </label>
                <label class="block">
                    <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Mật độ menu</span>
                    <div class="mt-2 relative">
                        <button type="button" class="w-full h-12 px-4 rounded-xl bg-surface-container-highest border-none focus:ring-2 focus:ring-primary/20 shadow-[inset_0_0_0_1px_rgba(171,173,175,0.18)] flex items-center justify-between gap-3 text-sm font-semibold text-on-surface" data-dd-btn="density">
                            <span class="truncate text-left" data-dd-label="density">Thoải mái</span>
                            <span class="material-symbols-outlined text-on-surface-variant">expand_more</span>
                        </button>
                        <input type="hidden" value="Thoải mái" data-dd-hidden="density"/>
                        <div class="absolute left-0 right-0 mt-2 bg-white/90 rounded-2xl shadow-[0px_24px_60px_rgba(44,47,49,0.14)] border border-outline-variant/20 overflow-hidden hidden z-10" data-dd="density">
                            <div class="p-1">
                                <button type="button" class="w-full text-left px-4 py-3 rounded-xl hover:bg-surface-container-low/60 focus:outline-none focus:ring-2 focus:ring-primary/25 transition-colors" data-dd-item="density" data-value="Thoải mái">Thoải mái</button>
                                <button type="button" class="w-full text-left px-4 py-3 rounded-xl hover:bg-surface-container-low/60 focus:outline-none focus:ring-2 focus:ring-primary/25 transition-colors" data-dd-item="density" data-value="Gọn">Gọn</button>
                            </div>
                        </div>
                    </div>
                </label>
                <div class="mt-4 p-5 rounded-2xl bg-surface-container-low text-xs text-on-surface-variant leading-relaxed">
                    Lưu ý: Trang Cài đặt hiện là UI theo thiết kế. Khi bạn muốn, mình sẽ nối các cấu hình này vào database để lưu thật.
                </div>
            </div>
        </div>
    </section>

    <script>
      (function () {
        const btns = Array.from(document.querySelectorAll('[data-dd-btn]'));
        function closeAll() {
          btns.forEach((b) => {
            const key = b.getAttribute('data-dd-btn');
            const dd = document.querySelector(`[data-dd="${key}"]`);
            if (dd) dd.classList.add('hidden');
          });
        }

        btns.forEach((b) => {
          const key = b.getAttribute('data-dd-btn');
          const dd = document.querySelector(`[data-dd="${key}"]`);
          const label = document.querySelector(`[data-dd-label="${key}"]`);
          const hidden = document.querySelector(`[data-dd-hidden="${key}"]`);
          const items = Array.from(document.querySelectorAll(`[data-dd-item="${key}"]`));
          if (!dd) return;

          b.addEventListener('click', () => {
            const isHidden = dd.classList.contains('hidden');
            closeAll();
            dd.classList.toggle('hidden', !isHidden);
          });

          items.forEach((it) => {
            it.addEventListener('click', () => {
              const v = it.getAttribute('data-value') || it.textContent || '';
              if (label) label.textContent = v;
              if (hidden) hidden.value = v;
              dd.classList.add('hidden');
            });
          });
        });

        document.addEventListener('click', (e) => {
          const t = e.target;
          if (!(t instanceof Node)) return;
          if ((t instanceof HTMLElement) && (t.closest('[data-dd]') || t.closest('[data-dd-btn]'))) return;
          closeAll();
        });
        document.addEventListener('keydown', (e) => {
          if (e.key === 'Escape') closeAll();
        });
      })();
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', ['active' => 'settings', 'searchPlaceholder' => 'Tìm trong cài đặt...'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\13.10.5 DCCNTT\TruongHoc\cntt DA\DoAnChuyenNganh\LARAVEL\ThuVien\resources\views/settings/index.blade.php ENDPATH**/ ?>