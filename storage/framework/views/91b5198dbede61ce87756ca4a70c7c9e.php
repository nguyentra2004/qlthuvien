<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Tạo phiếu mượn - Thư viện số</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <style>
        .material-symbols-outlined{ font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24; }
        .glass-effect{ backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); }
        body{ font-family: 'Inter', sans-serif; }
        h1,h2,h3,.font-headline{ font-family: 'Plus Jakarta Sans', sans-serif; }
        .hide-scrollbar::-webkit-scrollbar{ width: 0; height: 0; }
        .hide-scrollbar{ -ms-overflow-style: none; scrollbar-width: none; }
        .dropdown-shell{ backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); }
        .soft-ring{ box-shadow: inset 0 0 0 1px rgba(171,173,175,0.18); }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              colors: {
                "error": "#b31b25",
                "surface-variant": "#d9dde0",
                "secondary-fixed": "#dac9ff",
                "on-secondary-fixed": "#40009b",
                "surface-container-highest": "#d9dde0",
                "on-secondary-fixed-variant": "#5f28c8",
                "tertiary": "#893c92",
                "outline": "#747779",
                "surface-container-low": "#eef1f3",
                "primary-fixed": "#6e9fff",
                "on-tertiary-fixed": "#3e0047",
                "outline-variant": "#abadaf",
                "on-error-container": "#570008",
                "on-secondary-container": "#5517bf",
                "on-primary-container": "#002150",
                "secondary-container": "#dac9ff",
                "on-background": "#2c2f31",
                "inverse-surface": "#0b0f10",
                "on-secondary": "#f8f0ff",
                "secondary-dim": "#5e26c7",
                "primary-dim": "#004ca6",
                "surface": "#f5f7f9",
                "surface-tint": "#0057bd",
                "on-tertiary-fixed-variant": "#681c73",
                "on-primary-fixed": "#000000",
                "surface-container-high": "#dfe3e6",
                "on-surface": "#2c2f31",
                "primary-container": "#6e9fff",
                "on-primary-fixed-variant": "#002a62",
                "tertiary-fixed": "#f199f7",
                "primary": "#0057bd",
                "secondary": "#6a37d4",
                "secondary-fixed-dim": "#ceb9ff",
                "primary-fixed-dim": "#5391ff",
                "on-surface-variant": "#595c5e",
                "tertiary-container": "#f199f7",
                "on-error": "#ffefee",
                "background": "#f5f7f9",
                "on-tertiary-container": "#5e106a",
                "surface-container": "#e5e9eb",
                "tertiary-fixed-dim": "#e28ce9",
                "error-dim": "#9f0519",
                "surface-bright": "#f5f7f9",
                "tertiary-dim": "#7b2f85",
                "error-container": "#fb5151",
                "on-tertiary": "#ffeefb",
                "inverse-on-surface": "#9a9d9f",
                "surface-dim": "#d0d5d8",
                "inverse-primary": "#4d8eff",
                "surface-container-lowest": "#ffffff",
                "on-primary": "#f0f2ff"
              },
              fontFamily: { "headline": ["Plus Jakarta Sans"], "body": ["Inter"], "label": ["Inter"] },
              borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
            },
          },
        }
    </script>
</head>
<body class="bg-background font-body text-on-surface">
<main class="min-h-screen flex items-center justify-center p-6 md:p-12 relative overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-full -z-10 opacity-40">
        <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] rounded-full bg-primary/20 blur-[120px]"></div>
        <div class="absolute -bottom-[10%] -right-[10%] w-[40%] h-[40%] rounded-full bg-secondary/20 blur-[120px]"></div>
    </div>

    <div class="w-full max-w-2xl">
        <div class="text-center mb-10">
            <h1 class="font-headline text-4xl font-extrabold tracking-tight bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">
                Thư viện số
            </h1>
            <p class="text-on-surface-variant font-medium mt-2">Tạo phiếu mượn mới</p>
        </div>

        <div class="bg-surface-container-lowest rounded-[2rem] p-8 md:p-12 shadow-[0px_20px_40px_rgba(44,47,49,0.06)] border-none relative overflow-hidden">
            <form method="post" action="<?php echo e(route('borrowings.store')); ?>" class="space-y-8" novalidate>
                <?php echo csrf_field(); ?>

                <div class="space-y-6">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="material-symbols-outlined text-primary bg-primary-container/30 p-2 rounded-xl">person</span>
                        <h2 class="font-headline text-xl font-bold">Thông tin người mượn</h2>
                    </div>

                    <div class="grid grid-cols-1 gap-6">
                        <div class="flex flex-col gap-2">
                            <label class="text-on-surface-variant text-sm font-semibold ml-1" for="user_id">Chọn người dùng</label>
                            <input type="hidden" name="user_id" id="user_id" value="<?php echo e(old('user_id')); ?>" required>
                            <div class="relative group">
                                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant">person_search</span>
                                <input
                                    id="user_search"
                                    class="w-full h-14 pl-12 pr-12 bg-surface-container-low border-none rounded-xl text-on-surface placeholder:text-outline-variant focus:ring-2 focus:ring-primary/40 transition-all duration-200 shadow-[inset_0_0_0_1px_rgba(171,173,175,0.14)]"
                                    placeholder="Tìm hoặc chọn người dùng..."
                                    type="text"
                                    autocomplete="off"
                                />
                                <button class="absolute right-3 top-1/2 -translate-y-1/2 p-2 rounded-lg hover:bg-white/70 text-on-surface-variant hover:text-primary transition-colors active:scale-95" type="button" id="user_clear" aria-label="Clear">
                                    <span class="material-symbols-outlined text-[20px]">close</span>
                                </button>

                                <div id="user_dropdown" class="dropdown-shell absolute left-0 right-0 mt-2 bg-white/85 rounded-2xl shadow-[0px_24px_60px_rgba(44,47,49,0.14)] border border-outline-variant/20 overflow-hidden hidden z-[80]">
                                    <div class="max-h-60 overflow-auto">
                                        <div class="px-4 py-3 text-[11px] uppercase tracking-[0.2em] font-extrabold text-on-surface-variant bg-surface-container-low/40">
                                            Gợi ý
                                        </div>
                                        <div id="user_list" class="p-1"></div>
                                    </div>
                                </div>
                            </div>
                            <?php $__errorArgs = ['user_id'];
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
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="material-symbols-outlined text-secondary bg-secondary-container/30 p-2 rounded-xl">auto_stories</span>
                        <h2 class="font-headline text-xl font-bold">Chọn sách</h2>
                    </div>

                    <div class="grid grid-cols-1 gap-6">
                        <div class="flex flex-col gap-2">
                            <label class="text-on-surface-variant text-sm font-semibold ml-1" for="book_search">Tìm sách</label>

                            <input type="hidden" name="book_id" id="book_id" value="<?php echo e(old('book_id')); ?>"/>
                            <input type="hidden" name="quantity" value="<?php echo e(old('quantity', 1)); ?>"/>

                            <div class="relative group">
                                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                                <input
                                    id="book_search"
                                    class="w-full h-14 pl-12 pr-12 bg-surface-container-low border-none rounded-xl text-on-surface placeholder:text-outline-variant focus:ring-2 focus:ring-primary/40 transition-all duration-200 shadow-[inset_0_0_0_1px_rgba(171,173,175,0.14)]"
                                    placeholder="Nhập tên sách, tác giả hoặc ISBN..."
                                    type="text"
                                    autocomplete="off"
                                />
                                <button class="absolute right-3 top-1/2 -translate-y-1/2 p-2 rounded-lg hover:bg-white/70 text-on-surface-variant hover:text-primary transition-colors active:scale-95" type="button" id="book_clear" aria-label="Clear">
                                    <span class="material-symbols-outlined text-[20px]">close</span>
                                </button>

                                <div id="book_dropdown" class="dropdown-shell absolute left-0 right-0 mt-2 bg-white/85 rounded-2xl shadow-[0px_24px_60px_rgba(44,47,49,0.14)] border border-outline-variant/20 overflow-hidden hidden z-[80]">
                                    <div class="max-h-60 overflow-auto">
                                        <div class="px-4 py-3 text-[11px] uppercase tracking-[0.2em] font-extrabold text-on-surface-variant bg-surface-container-low/40">
                                            Gợi ý
                                        </div>
                                        <div id="book_list" class="p-1"></div>
                                    </div>
                                </div>
                            </div>

                            <?php $__errorArgs = ['book_id'];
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
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="material-symbols-outlined text-tertiary bg-tertiary-container/30 p-2 rounded-xl">calendar_today</span>
                        <h2 class="font-headline text-xl font-bold">Thời gian</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex flex-col gap-2">
                            <label class="text-on-surface-variant text-sm font-semibold ml-1" for="borrow_date">Ngày mượn</label>
                            <input name="borrow_date" id="borrow_date" class="w-full h-14 px-4 bg-surface-container-low border-none rounded-xl text-on-surface focus:ring-2 focus:ring-primary/40 transition-all duration-200 shadow-[inset_0_0_0_1px_rgba(171,173,175,0.14)]" type="date" value="<?php echo e(old('borrow_date', now()->toDateString())); ?>" required>
                            <?php $__errorArgs = ['borrow_date'];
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

                        <div class="flex flex-col gap-2">
                            <label class="text-on-surface-variant text-sm font-semibold ml-1" for="due_date">Hạn trả</label>
                            <input name="due_date" id="due_date" class="w-full h-14 px-4 bg-surface-container-low border-none rounded-xl text-on-surface focus:ring-2 focus:ring-primary/40 transition-all duration-200 shadow-[inset_0_0_0_1px_rgba(171,173,175,0.14)]" type="date" value="<?php echo e(old('due_date', now()->addDays(14)->toDateString())); ?>" required>
                            <?php $__errorArgs = ['due_date'];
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
                    </div>
                </div>

                <div class="pt-8 flex flex-col md:flex-row-reverse gap-4">
                    <button class="w-full md:w-auto px-10 py-4 bg-gradient-to-r from-primary to-primary-dim text-on-primary font-bold rounded-full hover:scale-[1.03] active:scale-95 transition-all duration-200 shadow-lg shadow-primary/20 flex items-center justify-center gap-2" type="submit">
                        Lưu phiếu mượn
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                    <a class="w-full md:w-auto px-10 py-4 bg-secondary-container text-on-secondary-container font-bold rounded-full hover:bg-secondary-fixed transition-all duration-200 flex items-center justify-center gap-2" href="<?php echo e(route('borrowings.index')); ?>">
                        Hủy
                    </a>
                </div>
            </form>

            <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-primary/5 rounded-full blur-2xl"></div>
        </div>

        <div class="mt-8 flex justify-center gap-8 text-on-surface-variant text-sm font-medium">
            <a class="hover:text-primary transition-colors flex items-center gap-1" href="<?php echo e(route('admin.help.index')); ?>">
                <span class="material-symbols-outlined text-[18px]">help_outline</span>
                Hướng dẫn
            </a>
            <a class="hover:text-primary transition-colors flex items-center gap-1" href="<?php echo e(route('borrowings.index')); ?>">
                <span class="material-symbols-outlined text-[18px]">history</span>
                Lịch sử gần đây
            </a>
        </div>
    </div>
</main>

<div id="toast" class="fixed bottom-8 right-8 z-50 transform translate-y-0 opacity-100 transition-all">
    <div class="bg-surface-container-high border-l-4 border-primary p-4 rounded-xl shadow-2xl glass-effect flex items-center gap-4 max-w-sm">
        <div class="bg-primary/10 p-2 rounded-lg">
            <span class="material-symbols-outlined text-primary">info</span>
        </div>
        <div>
            <p class="text-sm font-bold text-on-surface leading-tight">Thời hạn mượn chuẩn</p>
            <p class="text-xs text-on-surface-variant mt-1">Hạn trả mặc định là 14 ngày tính từ hôm nay.</p>
        </div>
        <button class="ml-auto text-on-surface-variant hover:text-on-surface" type="button" onclick="document.getElementById('toast').style.display='none'">
            <span class="material-symbols-outlined text-[18px]">close</span>
        </button>
    </div>
</div>

<script>
  (function () {
    const books = <?php echo json_encode($booksForJs, 15, 512) ?>;
    const bookLabelById = <?php echo json_encode($bookLabelById, 15, 512) ?>;
    const users = <?php echo json_encode($usersForJs, 15, 512) ?>;

    const input = document.getElementById('book_search');
    const hidden = document.getElementById('book_id');
    const dropdown = document.getElementById('book_dropdown');
    const list = document.getElementById('book_list');
    const clearBtn = document.getElementById('book_clear');
    const userInput = document.getElementById('user_search');
    const userHidden = document.getElementById('user_id');
    const userDropdown = document.getElementById('user_dropdown');
    const userList = document.getElementById('user_list');
    const userClearBtn = document.getElementById('user_clear');

    function escapeHtml(s) {
      return String(s).replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    function render(items) {
        list.innerHTML = '';
      if (!items.length) {
        list.innerHTML = '<div class="px-4 py-4 text-sm text-on-surface-variant">Không tìm thấy sách phù hợp.</div>';
        return;
      }

      items.slice(0, 8).forEach((b) => {
        const disabled = b.available <= 0;
        const badgeClass = disabled ? 'bg-error-container text-on-error-container' : (b.available <= 2 ? 'bg-amber-100 text-amber-900' : 'bg-surface-container-low text-on-surface-variant');
        const subtitle = `${b.author} · ISBN: ${b.isbn}`;
        const row = document.createElement('button');
        row.type = 'button';
        row.disabled = disabled;
        row.className = 'w-full text-left px-4 py-4 flex items-center justify-between gap-4 rounded-xl hover:bg-surface-container-low/60 focus:outline-none focus:ring-2 focus:ring-primary/25 focus:bg-surface-container-low/60 transition-colors disabled:opacity-50 disabled:cursor-not-allowed';
        row.innerHTML = `
          <div class="min-w-0">
            <div class="text-sm font-bold truncate">${escapeHtml(b.title)}</div>
            <div class="text-xs text-on-surface-variant truncate">${escapeHtml(subtitle)}</div>
          </div>
          <span class="shrink-0 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase ${badgeClass}">Còn: ${b.available}</span>
        `;
        row.addEventListener('click', () => {
          hidden.value = b.id;
          input.value = bookLabelById[b.id] || `${b.title} — ${b.author}`;
          dropdown.classList.add('hidden');
        });
        list.appendChild(row);
      });
    }

    function renderUsers(items) {
      userList.innerHTML = '';
      if (!items.length) {
        userList.innerHTML = '<div class="px-4 py-4 text-sm text-on-surface-variant">Không tìm thấy người dùng phù hợp.</div>';
        return;
      }
      items.slice(0, 8).forEach((u) => {
        const row = document.createElement('button');
        row.type = 'button';
        row.className = 'w-full text-left px-4 py-4 flex items-center justify-between gap-4 rounded-xl hover:bg-surface-container-low/60 focus:outline-none focus:ring-2 focus:ring-primary/25 focus:bg-surface-container-low/60 transition-colors';
        row.innerHTML = `
          <div class="min-w-0">
            <div class="text-sm font-bold truncate">${escapeHtml(u.name)}</div>
            <div class="text-xs text-on-surface-variant truncate">${escapeHtml(u.email)}</div>
          </div>
          <span class="shrink-0 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase bg-surface-container-low text-on-surface-variant">ID: ${escapeHtml(u.id)}</span>
        `;
        row.addEventListener('click', () => {
          userHidden.value = u.id;
          userInput.value = `${u.name} (${u.email})`;
          userDropdown.classList.add('hidden');
        });
        userList.appendChild(row);
      });
    }

    function open() { dropdown.classList.remove('hidden'); }
    function close() { dropdown.classList.add('hidden'); }
    function userOpen() { userDropdown.classList.remove('hidden'); }
    function userClose() { userDropdown.classList.add('hidden'); }

    function filter(q) {
      const needle = String(q || '').trim().toLowerCase();
      if (!needle) return books;
      return books.filter((b) =>
        (b.title || '').toLowerCase().includes(needle) ||
        (b.author || '').toLowerCase().includes(needle) ||
        (b.isbn || '').toLowerCase().includes(needle)
      );
    }

    input.addEventListener('focus', () => {
      render(filter(input.value));
      open();
    });
    input.addEventListener('input', () => {
      hidden.value = '';
      render(filter(input.value));
      open();
    });

    clearBtn.addEventListener('click', () => {
      input.value = '';
      hidden.value = '';
      render(filter(''));
      input.focus();
      open();
    });

    function filterUsers(q) {
      const needle = String(q || '').trim().toLowerCase();
      if (!needle) return users;
      return users.filter((u) =>
        (u.name || '').toLowerCase().includes(needle) ||
        (u.email || '').toLowerCase().includes(needle) ||
        String(u.id || '').toLowerCase().includes(needle)
      );
    }

    userInput.addEventListener('focus', () => {
      renderUsers(filterUsers(userInput.value));
      userOpen();
    });
    userInput.addEventListener('input', () => {
      userHidden.value = '';
      renderUsers(filterUsers(userInput.value));
      userOpen();
    });
    userClearBtn.addEventListener('click', () => {
      userInput.value = '';
      userHidden.value = '';
      renderUsers(filterUsers(''));
      userInput.focus();
      userOpen();
    });

    document.addEventListener('click', (e) => {
      if (!dropdown.contains(e.target) && e.target !== input && e.target !== clearBtn) close();
      if (userDropdown && !userDropdown.contains(e.target) && e.target !== userInput && e.target !== userClearBtn) userClose();
    });

    // hydrate from old('book_id')
    if (hidden.value && bookLabelById[hidden.value]) {
      input.value = bookLabelById[hidden.value];
    }

    // initial render
    render(filter(''));

    // hydrate from old('user_id')
    if (userHidden.value) {
      const u = users.find((x) => String(x.id) === String(userHidden.value));
      if (u) userInput.value = `${u.name} (${u.email})`;
    }
    renderUsers(filterUsers(''));
  })();
</script>
</body>
</html>

<?php /**PATH D:\13.10.5 DCCNTT\TruongHoc\cntt DA\DoAnChuyenNganh\LARAVEL\ThuVien\resources\views/borrowings/create.blade.php ENDPATH**/ ?>