<?php $__env->startSection('title', 'Đăng nhập'); ?>

<?php $__env->startSection('content'); ?>
<main class="auth-shell">
    <section class="auth-illustration">
        <div class="auth-blob"></div>

        <div style="position:relative; z-index:1">
            <div class="auth-brand">
                <span class="material-symbols-outlined">auto_stories</span>
                <span>Thư viện số</span>
            </div>

            <h1 class="auth-hero">
                Cổng tri thức số của bạn — <br>
                <span>không giới hạn nguồn học liệu.</span>
            </h1>
        </div>

        <div class="auth-illus-card" style="position:relative; z-index:1">
            <img
                alt="Minh họa trừu tượng"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDHhLtRfkQCnHdvb1TA7uHbaal818hb1aL5gvTLicTRMLSvI9Db3dDZ3d7OKBJMp26UvfmW3IqrNgUEJxSrCX5untuksdy8xEVZvrkfa38m4jSlAn5V2c94gPxP5ePl50rOJ94Kw9IXzDHjiPZNEgizaHRHcJ5wY2Jz-Ni74ou0DERznF06pf5Z6A3rGA15sYLnbw0rzf76ReZo0LeMOoPhFlU_F4BNFAIfmEyhd2gDDz8pPlexokJdgmfvYP2Dt67OxjHGc-q1FPE"
            >
            <p class="auth-illus-text">
                Tra cứu tài liệu, quản lý mượn trả và khám phá kho sách được tuyển chọn phục vụ học tập.
            </p>
        </div>
    </section>

    <section class="auth-form">
        <div class="auth-form-inner">
            <header>
                <h2 class="auth-title">Chào mừng trở lại</h2>
                <p class="auth-subtitle">Nhập email và mật khẩu để vào hệ thống thư viện.</p>
            </header>

            <?php if($errors->any()): ?>
                <div class="auth-err">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div><?php echo e($error); ?></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?php echo e(route('login.post')); ?>" style="display:grid; gap:1.25rem">
                <?php echo csrf_field(); ?>

                <div>
                    <div class="auth-label">Địa chỉ email</div>
                    <div class="auth-field">
                        <span class="material-symbols-outlined">mail</span>
                        <input
                            class="auth-input"
                            id="email"
                            name="email"
                            type="email"
                            required
                            autofocus
                            value="<?php echo e(old('email')); ?>"
                            placeholder="ten@truong.edu.vn"
                        >
                    </div>
                </div>

                <div>
                    <div class="auth-row" style="margin-bottom:.4rem">
                        <div class="auth-label" style="margin:0">Mật khẩu</div>
                        <a class="auth-link" href="#" onclick="return false;">Quên mật khẩu?</a>
                    </div>
                    <div class="auth-field">
                        <span class="material-symbols-outlined">lock</span>
                        <input
                            class="auth-input"
                            id="password"
                            name="password"
                            type="password"
                            required
                            placeholder="••••••••"
                        >
                    </div>
                </div>

                <label style="display:flex; align-items:center; gap:.5rem; color: var(--muted); font-size:.85rem; font-weight:600">
                    <input type="checkbox" name="remember" value="1" <?php echo e(old('remember') ? 'checked' : ''); ?>>
                    Ghi nhớ đăng nhập
                </label>

                <div style="padding-top:.25rem">
                    <button class="auth-btn" type="submit">
                        Đăng nhập
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </div>

                <div style="text-align:center; color: var(--muted); font-size:.9rem; font-weight:600">
                    Chưa có tài khoản?
                    <a class="auth-link" href="<?php echo e(route('register')); ?>">Tạo tài khoản</a>
                </div>
            </form>

            <div class="auth-divider"><span>hoặc đăng nhập bằng</span></div>

            <div class="auth-alt">
                <button type="button" onclick="return false;">
                    <img alt="Google" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBF-YXOPg2-hIHSJ2CKK-PSL2XuwIwC1wxf-2q0zs4bMTw6w-3iQMmsbkW3wYDQOt59Io61hmsJqQq4IE-V9_xfv8jhVfjGKbVtD7zysUZwAiRqLyjPKxJGK9HvCSYa8JQooyh6MQOSx_ZPD-5frkq7vGZaAEb_RmZI_e9mt6YKK8iwLbqOqE_RE4Oxk-6ngsYkZUZ9n_JMH2pMif4PnRzWaCB6mNkJbMbyRNBv4aJgg5PO_6Gm-G4bLczNd-vzU63K-cSTr6b2kRM">
                    SSO trường
                </button>
                <button type="button" onclick="return false;">
                    <span class="material-symbols-outlined" style="color:#2563eb">fingerprint</span>
                    Sinh trắc học
                </button>
            </div>

            <footer class="auth-footer" style="text-align:center; margin-top: 2.25rem">
                Hệ thống quản lý thư viện © 2026
            </footer>
        </div>
    </section>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\13.10.5 DCCNTT\4Nam4\2_2 Nam_4\LARAVEL\ThuVien\resources\views/auth/login.blade.php ENDPATH**/ ?>