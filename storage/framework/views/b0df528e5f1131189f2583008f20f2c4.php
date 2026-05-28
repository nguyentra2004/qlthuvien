<?php $__env->startSection('title', 'Site Map'); ?>

<?php $__env->startSection('content'); ?>
<div class="card mb-3" data-aos="fade-up">
    <div class="card-body p-4 p-lg-5" style="background: radial-gradient(1000px 260px at 0% 0%, rgba(13,110,253,0.14), transparent 60%), radial-gradient(900px 240px at 90% 10%, rgba(111,66,193,0.12), transparent 55%), #fff; border-radius: 18px;">
        <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap">
            <div>
                <div class="text-muted small">Sơ đồ điều hướng</div>
                <div class="u-page-title h4 mb-0">Site Map – Thư viện số</div>
                <div class="text-muted small mt-1">Trang tổng hợp các đường dẫn chính của hệ thống (User/Admin) theo cấu trúc route hiện có.</div>
            </div>
            <div class="d-flex gap-2">
                <a class="btn btn-primary" href="<?php echo e(asset('sitemap.xml')); ?>" target="_blank" rel="noopener">
                    <span class="material-symbols-outlined align-middle" style="font-size:18px">description</span>
                    sitemap.xml
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-4" data-aos="fade-up">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="material-symbols-outlined text-primary">lock_open</span>
                    <div class="fw-semibold">Guest (Chưa đăng nhập)</div>
                </div>
                <div class="text-muted small mb-3">Các trang truy cập công khai.</div>
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>/</span>
                        <span class="text-muted small">Tự điều hướng</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>/login</span>
                        <span class="text-muted small">Đăng nhập</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>/register</span>
                        <span class="text-muted small">Đăng ký</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>/site-map</span>
                        <span class="text-muted small">Site map</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4" data-aos="fade-up" data-aos-delay="40">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="material-symbols-outlined text-primary">person</span>
                    <div class="fw-semibold">User</div>
                </div>
                <div class="text-muted small mb-3">Các trang yêu cầu đăng nhập người dùng.</div>
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>/home</span>
                        <span class="text-muted small">Trang chủ</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>/my-borrowings</span>
                        <span class="text-muted small">Mượn của tôi</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>/books/{book}</span>
                        <span class="text-muted small">Chi tiết sách</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>POST /books/{book}/request-borrow</span>
                        <span class="text-muted small">Gửi yêu cầu mượn</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>POST /logout</span>
                        <span class="text-muted small">Đăng xuất</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4" data-aos="fade-up" data-aos-delay="80">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="material-symbols-outlined text-primary">admin_panel_settings</span>
                    <div class="fw-semibold">Admin</div>
                </div>
                <div class="text-muted small mb-3">Khu vực quản trị (auth + role:admin).</div>
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>/dashboard</span>
                        <span class="text-muted small">Dashboard</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>/books</span>
                        <span class="text-muted small">Sách</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>/categories</span>
                        <span class="text-muted small">Thể loại</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>/borrowings</span>
                        <span class="text-muted small">Mượn/Trả</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>/users</span>
                        <span class="text-muted small">Người dùng</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>/settings</span>
                        <span class="text-muted small">Cài đặt</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>/notifications</span>
                        <span class="text-muted small">Thông báo</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>/help</span>
                        <span class="text-muted small">Trợ giúp</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>/profile</span>
                        <span class="text-muted small">Hồ sơ</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3" data-aos="fade-up">
    <div class="card-body">
        <div class="fw-semibold mb-1">Ghi chú</div>
        <ul class="text-muted small mb-0">
            <li>Một số đường dẫn chỉ hoạt động khi bạn đã đăng nhập đúng vai trò (User/Admin).</li>
            <li><code>sitemap.xml</code> là file XML kỹ thuật (đã đặt tại <code>public/sitemap.xml</code>), còn trang này là site map dạng giao diện để xem nhanh.</li>
        </ul>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.sitemap', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\13.10.5 DCCNTT\4Nam4\2_2 Nam_4\LARAVEL\ThuVien\resources\views/site-map.blade.php ENDPATH**/ ?>