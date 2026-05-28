<?php $__env->startSection('title', 'Đăng ký'); ?>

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
                Tạo tài khoản để <br>
                <span>mượn sách dễ dàng hơn.</span>
            </h1>
        </div>

        <div class="auth-illus-card" style="position:relative; z-index:1">
            <img
                alt="Minh họa trừu tượng"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDHhLtRfkQCnHdvb1TA7uHbaal818hb1aL5gvTLicTRMLSvI9Db3dDZ3d7OKBJMp26UvfmW3IqrNgUEJxSrCX5untuksdy8xEVZvrkfa38m4jSlAn5V2c94gPxP5ePl50rOJ94Kw9IXzDHjiPZNEgizaHRHcJ5wY2Jz-Ni74ou0DERznF06pf5Z6A3rGA15sYLnbw0rzf76ReZo0LeMOoPhFlU_F4BNFAIfmEyhd2gDDz8pPlexokJdgmfvYP2Dt67OxjHGc-q1FPE"
            >
            <p class="auth-illus-text">
                Tạo tài khoản để theo dõi lịch sử mượn, gửi yêu cầu mượn và nhận thông báo từ thư viện.
            </p>
        </div>
    </section>

    <section class="auth-form">
        <div class="auth-form-inner">
            <header>
                <h2 class="auth-title">Tạo tài khoản</h2>
                <p class="auth-subtitle">Nhập thông tin để đăng ký tài khoản thư viện.</p>
            </header>

            <?php if($errors->any()): ?>
                <div class="auth-err">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div><?php echo e($error); ?></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?php echo e(route('register.post')); ?>" style="display:grid; gap:1.25rem">
                <?php echo csrf_field(); ?>

                <div>
                    <div class="auth-label">Họ tên</div>
                    <div class="auth-field">
                        <span class="material-symbols-outlined">badge</span>
                        <input
                            class="auth-input"
                            id="name"
                            name="name"
                            type="text"
                            required
                            autofocus
                            value="<?php echo e(old('name')); ?>"
                            placeholder="Nguyễn Văn A"
                        >
                    </div>
                </div>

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
                            value="<?php echo e(old('email')); ?>"
                            placeholder="ten@truong.edu.vn"
                        >
                    </div>
                </div>

                <div>
                    <div class="auth-label">Mật khẩu</div>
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

                <div>
                    <div class="auth-label">Nhập lại mật khẩu</div>
                    <div class="auth-field">
                        <span class="material-symbols-outlined">verified_user</span>
                        <input
                            class="auth-input"
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            placeholder="••••••••"
                        >
                    </div>
                </div>

                <div style="padding-top:.25rem">
                    <button class="auth-btn" type="submit">
                        Tạo tài khoản
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </div>

                <div style="text-align:center; color: var(--muted); font-size:.9rem; font-weight:600">
                    Đã có tài khoản?
                    <a class="auth-link" href="<?php echo e(route('login')); ?>">Đăng nhập</a>
                </div>
            </form>

            <footer class="auth-footer" style="text-align:center; margin-top: 2.25rem">
                Hệ thống quản lý thư viện © 2026
            </footer>
        </div>
    </section>
</main>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\13.10.5 DCCNTT\4Nam4\2_2 Nam_4\LARAVEL\ThuVien\resources\views/auth/register.blade.php ENDPATH**/ ?>