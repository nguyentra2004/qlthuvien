@extends('layouts.auth')

@section('title', 'Đăng ký')

@section('content')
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

            @if ($errors->any())
                <div class="auth-err">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="post" action="{{ route('register.post') }}" style="display:grid; gap:1.25rem">
                @csrf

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
                            value="{{ old('name') }}"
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
                            value="{{ old('email') }}"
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
                    <a class="auth-link" href="{{ route('login') }}">Đăng nhập</a>
                </div>
            </form>

            <footer class="auth-footer" style="text-align:center; margin-top: 2.25rem">
                Hệ thống quản lý thư viện © 2026
            </footer>
        </div>
    </section>
</main>
@endsection

