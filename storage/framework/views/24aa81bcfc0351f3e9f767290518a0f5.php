<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Thư viện'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/user.css')); ?>" rel="stylesheet">
</head>
<body>
    <div class="app-shell">
        <div class="container-fluid">
            <div class="row g-0">
                <aside class="col-12 col-lg-2 p-3 app-sidebar">
                    <div class="app-sidebar-header mb-3">
                        <a class="app-brand" href="<?php echo e(route('home')); ?>">
                            <span class="material-symbols-outlined">auto_stories</span>
                            <span>
                                Thư viện số
                                <small>Library Portal</small>
                            </span>
                        </a>
                    </div>

                    <?php if(auth()->guard()->check()): ?>
                        <nav class="app-nav d-grid gap-1">
                            <a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">
                                <span class="material-symbols-outlined">home</span>
                                Trang chủ
                            </a>
                            <a href="<?php echo e(route('my-borrowings.index')); ?>" class="<?php echo e(request()->routeIs('my-borrowings.*') ? 'active' : ''); ?>">
                                <span class="material-symbols-outlined">receipt_long</span>
                                Mượn của tôi
                            </a>

                            <?php if((auth()->user()->role ?? null) === 'admin'): ?>
                                <div class="app-nav-section-title">Quản trị</div>
                                <a href="<?php echo e(route('books.index')); ?>" class="<?php echo e(request()->routeIs('books.*') ? 'active' : ''); ?>">
                                    <span class="material-symbols-outlined">menu_book</span>
                                    Sách
                                </a>
                                <a href="<?php echo e(route('categories.index')); ?>" class="<?php echo e(request()->routeIs('categories.*') ? 'active' : ''); ?>">
                                    <span class="material-symbols-outlined">category</span>
                                    Thể loại
                                </a>
                                <a href="<?php echo e(route('borrowings.index')); ?>" class="<?php echo e(request()->routeIs('borrowings.*') ? 'active' : ''); ?>">
                                    <span class="material-symbols-outlined">fact_check</span>
                                    Mượn/Trả
                                </a>
                            <?php endif; ?>
                        </nav>
                    <?php endif; ?>
                </aside>

                <div class="col-12 col-lg-10">
                    <div class="app-topbar px-3 py-2 d-flex align-items-center justify-content-between">
                        <div class="u-page-title"><?php echo $__env->yieldContent('title', 'Thư viện'); ?></div>
                        <div class="u-topbar-actions">
                            <?php if(auth()->guard()->guest()): ?>
                                <a class="btn btn-sm btn-outline-primary" href="<?php echo e(route('login')); ?>">Đăng nhập</a>
                                <a class="btn btn-sm btn-primary" href="<?php echo e(route('register')); ?>">Đăng ký</a>
                            <?php else: ?>
                                <div class="u-user-chip d-none d-md-flex">
                                    <div class="u-user-avatar"><?php echo e(strtoupper(mb_substr((string)auth()->user()->name, 0, 1))); ?></div>
                                    <div class="d-flex flex-column" style="line-height: 1.05;">
                                        <div class="u-user-name"><?php echo e(auth()->user()->name); ?></div>
                                        <div class="u-user-role"><?php echo e((auth()->user()->role ?? '') === 'admin' ? 'Quản trị' : 'Người dùng'); ?></div>
                                    </div>
                                </div>
                                <form method="post" action="<?php echo e(route('logout')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button class="btn btn-sm btn-outline-primary" title="Đăng xuất">
                                        <span class="material-symbols-outlined align-middle" style="font-size:18px">logout</span>
                                        <span class="d-none d-lg-inline">Đăng xuất</span>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>

                    <main class="p-3 p-lg-4">
        <?php if(session('status')): ?>
            <div class="alert alert-success lib-fade-up"><?php echo e(session('status')); ?></div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger lib-fade-up">
                <div class="fw-semibold mb-1">Có lỗi xảy ra:</div>
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
                    </main>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 550, easing: 'ease-out', once: true, offset: 10 });
    </script>
</body>
</html>

<?php /**PATH D:\13.10.5 DCCNTT\4Nam4\2_2 Nam_4\LARAVEL\ThuVien\resources\views/layouts/app.blade.php ENDPATH**/ ?>