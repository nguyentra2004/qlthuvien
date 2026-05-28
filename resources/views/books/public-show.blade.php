@extends('layouts.app')

@section('title', 'Chi tiết sách')

@section('content')
<nav class="mb-3" aria-label="breadcrumb" data-aos="fade-up">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a class="text-decoration-none" href="{{ route('home') }}">Trang chủ</a></li>
        <li class="breadcrumb-item active" aria-current="page">Chi tiết sách</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-12 col-lg-4">
        <div class="book-card u-sticky" data-aos="fade-up">
            <img class="book-cover" src="{{ $book->cover_url }}" alt="Ảnh bìa">
            <div class="p-3 p-md-4">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <span class="badge-soft gray">{{ $book->category?->name ?? '—' }}</span>
                    <span class="badge-soft {{ (int)$book->quantity_available > 0 ? 'success' : 'danger' }}">
                        {{ (int)$book->quantity_available > 0 ? 'Còn sách' : 'Hết sách' }}
                    </span>
                </div>
                <h1 class="h4 mt-3 mb-1 book-title">{{ $book->title }}</h1>
                <div class="book-meta">Tác giả: <span class="text-dark fw-semibold">{{ $book->author }}</span></div>

                <div class="d-grid gap-2 mt-3">
                    <a class="btn btn-outline-primary" href="{{ route('my-borrowings.index') }}">
                        <span class="material-symbols-outlined align-middle" style="font-size:18px">receipt_long</span>
                        Xem mượn của tôi
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card" data-aos="fade-up" data-aos-delay="60">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap">
                    <div>
                        <div class="text-muted small">Yêu cầu mượn</div>
                        <div class="u-page-title h5 mb-0">Xin mượn sách</div>
                        <div class="text-muted small mt-1">Admin sẽ duyệt trước khi tính mượn và trừ kho.</div>
                    </div>
                    <a class="btn btn-outline-primary" href="{{ route('home') }}">
                        <span class="material-symbols-outlined align-middle" style="font-size:18px">arrow_back</span>
                        Quay lại
                    </a>
                </div>

                <hr>

                <form method="post" action="{{ route('books.public.request-borrow', $book) }}" class="row g-3 align-items-end">
                    @csrf
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-semibold">Số lượng</label>
                        <input name="quantity" type="number" min="1" value="{{ old('quantity', 1) }}" class="form-control">
                        <div class="form-text">Mặc định hạn trả là 7 ngày (sau khi admin duyệt).</div>
                    </div>
                    <div class="col-12 col-md-8">
                        <button class="btn btn-primary w-100" {{ (int)$book->quantity_available <= 0 ? 'disabled' : '' }}>
                            <span class="material-symbols-outlined align-middle" style="font-size:20px">handshake</span>
                            Gửi yêu cầu mượn
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-3 mt-0">
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="90">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="fw-semibold mb-2">Thông tin sách</div>
                        <div class="d-grid gap-2">
                            <div class="d-flex justify-content-between gap-3">
                                <div class="text-muted">ISBN</div>
                                <div class="fw-semibold text-end">{{ $book->isbn }}</div>
                            </div>
                            <div class="d-flex justify-content-between gap-3">
                                <div class="text-muted">Thể loại</div>
                                <div class="fw-semibold text-end">{{ $book->category?->name ?? '—' }}</div>
                            </div>
                            <div class="d-flex justify-content-between gap-3">
                                <div class="text-muted">Tồn kho</div>
                                <div class="fw-semibold text-end">{{ $book->quantity_available }} / {{ $book->quantity_total }}</div>
                            </div>
                        </div>
                        <div class="text-muted small mt-3">Bạn có thể gửi yêu cầu mượn ngay khi còn sách.</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="120">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="fw-semibold mb-2">Lưu ý</div>
                        <ul class="mb-0 text-muted">
                            <li>Nếu sách hết, bạn vẫn có thể theo dõi và quay lại sau.</li>
                            <li>Trạng thái “Chờ duyệt” sẽ hiển thị trong trang mượn của bạn.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-3 d-none" data-aos="fade-up" data-aos-delay="120">
            <div class="card-body">
                <div class="fw-semibold mb-2">Lưu ý</div>
                <ul class="mb-0 text-muted">
                    <li>Nếu sách hết, bạn vẫn có thể theo dõi và quay lại sau.</li>
                    <li>Trạng thái “Chờ duyệt” sẽ hiển thị trong trang mượn của bạn.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

