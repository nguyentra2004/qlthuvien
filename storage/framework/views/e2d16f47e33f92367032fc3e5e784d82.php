<!DOCTYPE html>
<html class="light" lang="vi">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?php echo $__env->yieldContent('title', 'Thư viện số'); ?></title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "inverse-on-surface": "#9a9d9f",
              "surface-tint": "#0057bd",
              "error-container": "#fb5151",
              "surface-variant": "#d9dde0",
              "surface-container-lowest": "#ffffff",
              "surface-dim": "#d0d5d8",
              "on-background": "#2c2f31",
              "on-tertiary-container": "#5e106a",
              "primary-fixed-dim": "#5391ff",
              "tertiary-container": "#f199f7",
              "on-surface-variant": "#595c5e",
              "on-primary-fixed-variant": "#002a62",
              "tertiary-dim": "#7b2f85",
              "error": "#b31b25",
              "surface": "#f5f7f9",
              "on-tertiary-fixed-variant": "#681c73",
              "outline-variant": "#abadaf",
              "surface-container-low": "#eef1f3",
              "surface-bright": "#f5f7f9",
              "error-dim": "#9f0519",
              "secondary-fixed": "#dac9ff",
              "on-surface": "#2c2f31",
              "on-error-container": "#570008",
              "surface-container-high": "#dfe3e6",
              "on-error": "#ffefee",
              "primary-container": "#6e9fff",
              "secondary-fixed-dim": "#ceb9ff",
              "primary": "#0057bd",
              "on-secondary-fixed-variant": "#5f28c8",
              "secondary-dim": "#5e26c7",
              "on-tertiary": "#ffeefb",
              "on-secondary-fixed": "#40009b",
              "surface-container-highest": "#d9dde0",
              "primary-dim": "#004ca6",
              "on-secondary": "#f8f0ff",
              "inverse-primary": "#4d8eff",
              "on-primary": "#f0f2ff",
              "surface-container": "#e5e9eb",
              "on-secondary-container": "#5517bf",
              "outline": "#747779",
              "secondary": "#6a37d4",
              "primary-fixed": "#6e9fff",
              "tertiary-fixed": "#f199f7",
              "on-tertiary-fixed": "#3e0047",
              "background": "#f5f7f9",
              "tertiary": "#893c92",
              "on-primary-container": "#002150",
              "secondary-container": "#dac9ff",
              "tertiary-fixed-dim": "#e28ce9",
              "on-primary-fixed": "#000000",
              "inverse-surface": "#0b0f10"
            },
            fontFamily: {
              "headline": ["Plus Jakarta Sans"],
              "body": ["Inter"],
              "label": ["Inter"]
            },
            borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
          },
        },
      }
    </script>
    <style>
      .material-symbols-outlined { font-variation-settings: 'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24; }
      body { font-family: 'Inter', sans-serif; }
      h1,h2,h3,.font-headline { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-background text-on-surface antialiased">

<aside class="fixed left-0 top-0 h-screen w-64 border-r-0 bg-slate-50/70 backdrop-blur-xl shadow-[0px_20px_40px_rgba(44,47,49,0.06)] flex flex-col p-6 z-50 hidden lg:flex" aria-label="Thanh bên">
    <div class="mb-10 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-primary to-secondary flex items-center justify-center text-white">
            <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;">auto_stories</span>
        </div>
        <div>
            <h1 class="text-xl font-bold bg-gradient-to-r from-blue-600 to-purple-500 bg-clip-text text-transparent">Thư viện số</h1>
            <p class="text-[10px] uppercase tracking-widest text-on-surface-variant font-bold">Hệ thống quản lý</p>
        </div>
    </div>

    <nav class="flex-1 space-y-2">
        <?php $__currentLoopData = $adminNavItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a class="<?php echo e($it['class']); ?>" href="<?php echo e($it['href']); ?>">
                <span class="material-symbols-outlined" <?php echo $it['iconFill']; ?>><?php echo e($it['icon']); ?></span>
                <span class="font-headline font-semibold tracking-tight"><?php echo e($it['label']); ?></span>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>

    <a class="mt-auto flex items-center justify-center gap-2 bg-gradient-to-r from-primary to-primary-dim text-on-primary py-3 px-4 rounded-full font-bold shadow-lg hover:scale-105 active:scale-95 transition-all" href="<?php echo e(route('borrowings.create')); ?>">
        <span class="material-symbols-outlined">add</span>
        Tạo phiếu mượn
    </a>
</aside>

<!-- Mobile sidebar -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black/30 z-[60] hidden lg:hidden"></div>
<aside id="sidebarMobile" class="fixed left-0 top-0 h-screen w-80 max-w-[85vw] border-r-0 bg-slate-50/90 backdrop-blur-xl shadow-[0px_20px_60px_rgba(44,47,49,0.18)] flex flex-col p-6 z-[70] -translate-x-full transition-transform duration-200 lg:hidden" aria-label="Thanh bên (màn hình nhỏ)">
    <div class="mb-8 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-primary to-secondary flex items-center justify-center text-white">
                <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;">auto_stories</span>
            </div>
            <div>
                <h1 class="text-xl font-bold bg-gradient-to-r from-blue-600 to-purple-500 bg-clip-text text-transparent">Thư viện số</h1>
                <p class="text-[10px] uppercase tracking-widest text-on-surface-variant font-bold">Hệ thống quản lý</p>
            </div>
        </div>
        <button type="button" id="sidebarClose" class="w-10 h-10 rounded-xl bg-white/70 hover:bg-white transition-colors flex items-center justify-center text-slate-600" aria-label="Đóng menu">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>
    <nav class="flex-1 space-y-2">
        <?php $__currentLoopData = $adminNavItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a class="<?php echo e($it['class']); ?>" href="<?php echo e($it['href']); ?>">
                <span class="material-symbols-outlined" <?php echo $it['iconFill']; ?>><?php echo e($it['icon']); ?></span>
                <span class="font-headline font-semibold tracking-tight"><?php echo e($it['label']); ?></span>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>
    <a class="mt-auto flex items-center justify-center gap-2 bg-gradient-to-r from-primary to-primary-dim text-on-primary py-3 px-4 rounded-full font-bold shadow-lg hover:scale-105 active:scale-95 transition-all" href="<?php echo e(route('borrowings.create')); ?>">
        <span class="material-symbols-outlined">add</span>
        Tạo phiếu mượn
    </a>
</aside>

<header class="sticky top-0 z-40 w-full bg-white/70 backdrop-blur-xl flex justify-between items-center h-20 px-4 sm:px-8 lg:ml-64 lg:max-w-[calc(100%-16rem)]">
    <div class="flex items-center flex-1 max-w-xl">
        <button type="button" id="sidebarOpen" class="mr-3 w-10 h-10 rounded-xl bg-surface-container-highest/60 hover:bg-surface-container-highest transition-colors flex items-center justify-center text-slate-600 lg:hidden" aria-label="Mở menu">
            <span class="material-symbols-outlined">menu</span>
        </button>
        <?php if (! empty(trim($__env->yieldContent('topbar_search')))): ?>
            <?php echo $__env->yieldContent('topbar_search'); ?>
        <?php else: ?>
            <div class="relative w-full group">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline">search</span>
                <input class="w-full bg-surface-container-highest border-none rounded-xl pl-12 py-2.5 focus:ring-2 focus:ring-primary/20 font-body text-sm transition-all" placeholder="<?php echo e($searchPlaceholder); ?>" type="text" onkeydown="return false;"/>
            </div>
        <?php endif; ?>
    </div>

    <div class="flex items-center gap-3 sm:gap-6">
        <div class="flex items-center gap-4">
            <a class="w-10 h-10 flex items-center justify-center text-slate-500 hover:text-blue-500 transition-colors" href="<?php echo e(route('admin.notifications.index')); ?>">
                <span class="material-symbols-outlined">notifications</span>
            </a>
            <a class="w-10 h-10 flex items-center justify-center text-slate-500 hover:text-blue-500 transition-colors" href="<?php echo e(route('admin.help.index')); ?>">
                <span class="material-symbols-outlined">help_outline</span>
            </a>
        </div>
        <div class="hidden sm:block h-10 w-[1px] bg-outline-variant/20"></div>
        <a class="flex items-center gap-3 hover:opacity-90 transition-opacity" href="<?php echo e(route('admin.profile.show')); ?>">
            <div class="hidden sm:block text-right">
                <p class="text-xs font-bold text-on-surface"><?php echo e(auth()->user()->name); ?></p>
                <p class="text-[10px] text-on-surface-variant font-medium">Quản trị thư viện</p>
            </div>
            <div class="w-10 h-10 rounded-full overflow-hidden ring-2 ring-primary/10 bg-surface-container-high flex items-center justify-center">
                <?php if(auth()->user()->avatar_path): ?>
                    <img class="w-full h-full object-cover" alt="Avatar" src="<?php echo e(asset('storage/'.auth()->user()->avatar_path)); ?>"/>
                <?php else: ?>
                    <span class="material-symbols-outlined text-outline">person</span>
                <?php endif; ?>
            </div>
        </a>
        <form method="post" action="<?php echo e(route('logout')); ?>" class="hidden sm:block">
            <?php echo csrf_field(); ?>
            <button class="text-slate-500 hover:text-blue-500 text-sm font-bold">Đăng xuất</button>
        </form>
    </div>
</header>

<main class="p-6 sm:p-10 min-h-screen lg:ml-64">
    <?php if(session('success')): ?>
        <div class="mb-8 bg-primary/10 text-primary px-6 py-4 rounded-2xl font-bold flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>
    <?php if(session('status')): ?>
        <div class="mb-8 bg-primary/10 text-primary px-6 py-4 rounded-2xl font-bold flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            <?php echo e(session('status')); ?>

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

    <?php echo $__env->yieldContent('content'); ?>
</main>

<!-- Confirm modal (dùng chung cho xóa/ thao tác nguy hiểm) -->
<div id="confirmModal" class="fixed inset-0 z-[90] hidden">
    <div id="confirmModalOverlay" class="absolute inset-0 bg-black/30 backdrop-blur-[2px]"></div>
    <div class="absolute inset-0 flex items-center justify-center p-5 sm:p-6">
        <div class="w-full max-w-md bg-surface-container-lowest rounded-3xl shadow-[0px_24px_80px_rgba(0,0,0,0.20)] overflow-hidden border border-outline-variant/20">
            <div class="p-6 sm:p-7">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <div id="confirmModalIconWrap" class="w-12 h-12 rounded-2xl bg-error-container/20 text-error flex items-center justify-center shrink-0">
                            <span id="confirmModalIcon" class="material-symbols-outlined">delete</span>
                        </div>
                        <div>
                            <h3 id="confirmModalTitle" class="text-lg font-extrabold font-headline">Xác nhận</h3>
                            <p id="confirmModalMessage" class="text-sm text-on-surface-variant mt-1 leading-relaxed">
                                Bạn có chắc muốn thực hiện thao tác này?
                            </p>
                        </div>
                    </div>
                    <button type="button" id="confirmModalClose" class="w-10 h-10 rounded-xl hover:bg-surface-container-low transition-colors text-on-surface-variant" aria-label="Đóng">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <div class="mt-6 flex flex-col sm:flex-row gap-3 sm:justify-end">
                    <button type="button" id="confirmModalCancel" class="w-full sm:w-auto px-6 py-3 rounded-full bg-surface-container-low text-on-surface-variant font-bold hover:bg-surface-container-high transition-colors">
                        Hủy
                    </button>
                    <button type="button" id="confirmModalConfirm" class="w-full sm:w-auto px-6 py-3 rounded-full bg-error text-on-error font-extrabold shadow-lg hover:opacity-95 active:scale-[0.99] transition-all">
                        Xóa
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
  (function () {
    const modal = document.getElementById('confirmModal');
    if (!modal) return;

    const overlay = document.getElementById('confirmModalOverlay');
    const closeBtn = document.getElementById('confirmModalClose');
    const cancelBtn = document.getElementById('confirmModalCancel');
    const confirmBtn = document.getElementById('confirmModalConfirm');
    const titleEl = document.getElementById('confirmModalTitle');
    const msgEl = document.getElementById('confirmModalMessage');
    const iconEl = document.getElementById('confirmModalIcon');
    const iconWrap = document.getElementById('confirmModalIconWrap');

    /** @type {HTMLFormElement|null} */
    let pendingForm = null;
    /** @type {HTMLElement|null} */
    let lastActive = null;

    function openModal(opts) {
      lastActive = document.activeElement instanceof HTMLElement ? document.activeElement : null;
      pendingForm = opts.form || null;

      titleEl.textContent = opts.title || 'Xác nhận';
      msgEl.textContent = opts.message || 'Bạn có chắc muốn thực hiện thao tác này?';

      iconEl.textContent = opts.icon || 'delete';

      const variant = opts.variant || 'danger'; // danger | neutral
      if (variant === 'neutral') {
        iconWrap.className = 'w-12 h-12 rounded-2xl bg-primary-container/30 text-primary flex items-center justify-center shrink-0';
        confirmBtn.className = 'w-full sm:w-auto px-6 py-3 rounded-full bg-primary text-on-primary font-extrabold shadow-lg hover:opacity-95 active:scale-[0.99] transition-all';
        confirmBtn.textContent = opts.confirmText || 'Xác nhận';
      } else {
        iconWrap.className = 'w-12 h-12 rounded-2xl bg-error-container/20 text-error flex items-center justify-center shrink-0';
        confirmBtn.className = 'w-full sm:w-auto px-6 py-3 rounded-full bg-error text-on-error font-extrabold shadow-lg hover:opacity-95 active:scale-[0.99] transition-all';
        confirmBtn.textContent = opts.confirmText || 'Xóa';
      }

      modal.classList.remove('hidden');
      document.documentElement.classList.add('overflow-hidden');
      confirmBtn.focus();
    }

    function closeModal() {
      modal.classList.add('hidden');
      document.documentElement.classList.remove('overflow-hidden');
      pendingForm = null;
      if (lastActive) lastActive.focus();
    }

    overlay?.addEventListener('click', closeModal);
    closeBtn?.addEventListener('click', closeModal);
    cancelBtn?.addEventListener('click', closeModal);
    document.addEventListener('keydown', (e) => {
      if (!modal.classList.contains('hidden') && e.key === 'Escape') closeModal();
    });

    confirmBtn?.addEventListener('click', () => {
      if (pendingForm) pendingForm.submit();
      closeModal();
    });

    // Auto-bind cho mọi form có class js-confirm
    document.addEventListener('submit', function (e) {
      const form = e.target;
      if (!(form instanceof HTMLFormElement)) return;
      if (!form.classList.contains('js-confirm')) return;

      e.preventDefault();

      openModal({
        form,
        title: form.dataset.confirmTitle || 'Xác nhận xóa',
        message: form.dataset.confirmMessage || 'Thao tác này không thể hoàn tác.',
        icon: form.dataset.confirmIcon || 'delete',
        variant: form.dataset.confirmVariant || 'danger',
        confirmText: form.dataset.confirmText || 'Xóa',
      });
    });
  })();
</script>

<script>
  (function () {
    const overlay = document.getElementById('sidebarOverlay');
    const mobile = document.getElementById('sidebarMobile');
    const openBtn = document.getElementById('sidebarOpen');
    const closeBtn = document.getElementById('sidebarClose');

    function open() {
      if (!overlay || !mobile) return;
      overlay.classList.remove('hidden');
      mobile.classList.remove('-translate-x-full');
      document.documentElement.classList.add('overflow-hidden');
    }
    function close() {
      if (!overlay || !mobile) return;
      overlay.classList.add('hidden');
      mobile.classList.add('-translate-x-full');
      document.documentElement.classList.remove('overflow-hidden');
    }

    openBtn && openBtn.addEventListener('click', open);
    closeBtn && closeBtn.addEventListener('click', close);
    overlay && overlay.addEventListener('click', close);
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
  })();
</script>
</body>
</html>

<?php /**PATH D:\13.10.5 DCCNTT\TruongHoc\cntt DA\DoAnChuyenNganh\LARAVEL\ThuVien\resources\views/layouts/admin.blade.php ENDPATH**/ ?>