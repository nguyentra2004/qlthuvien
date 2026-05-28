@extends('layouts.app')

@section('title', 'Mượn sách của tôi')

@section('content')
<div class="card mb-3" data-aos="fade-up">
    <div class="card-body d-flex align-items-start justify-content-between flex-wrap gap-3">
        <div>
            <div class="text-muted small">Theo dõi yêu cầu & lịch sử</div>
            <div class="u-page-title h4 mb-0">Mượn sách của tôi</div>
        </div>
        <a class="btn btn-primary" href="{{ route('home') }}">
            <span class="material-symbols-outlined align-middle" style="font-size:20px">add</span>
            Xin mượn sách
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-4" data-aos="fade-up" data-aos-delay="30">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="fw-semibold">Yêu cầu chờ duyệt</div>
                    <span class="badge-soft warning">{{ count($pendingBorrowings ?? []) }}</span>
                </div>
                <div class="text-muted small mt-1">Admin cần duyệt trước khi tính mượn & trừ kho.</div>

                <div class="mt-3 d-grid gap-2">
                    @forelse (($pendingBorrowings ?? []) as $b)
                        <a class="text-decoration-none" href="{{ route('books.public.show', $b->first_detail?->book ?? 0) }}">
                            <div class="d-flex align-items-center gap-3 p-2 rounded-3" style="background: rgba(0,87,189,.06); border: 1px solid rgba(0,87,189,.14);">
                                <img src="{{ $b->first_detail?->book?->cover_url ?? asset('images/MacDinh.png') }}" alt="" class="rounded" style="width:44px;height:44px;object-fit:cover;">
                                <div class="min-w-0">
                                    <div class="fw-semibold text-dark text-truncate">{{ $b->first_detail?->book?->title ?? '—' }}</div>
                                    <div class="small text-muted text-truncate">SL: {{ $b->first_detail?->quantity ?? 0 }} • Trạng thái: Chờ duyệt • Mã: #{{ $b->id }}</div>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="text-muted small">Chưa có yêu cầu nào.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8" data-aos="fade-up" data-aos-delay="60">
        <div class="card">
            <div class="card-body">
                <div class="fw-semibold mb-2">Đang mượn</div>
                <div class="table-responsive">
                    <table class="table table-striped mb-0 align-middle">
                        <thead>
                            <tr>
                                <th style="width: 80px">#</th>
                                <th>Sách</th>
                                <th class="text-end">SL</th>
                                <th>Ngày mượn</th>
                                <th>Hạn trả</th>
                                <th class="text-end">Phạt</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($activeBorrowings as $b)
                                <tr>
                                    <td>{{ $b->id }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $b->first_detail?->book?->cover_url ?? asset('images/MacDinh.png') }}" alt="" class="rounded" style="width:38px;height:38px;object-fit:cover;">
                                            <div class="min-w-0">
                                                <div class="fw-semibold text-truncate">{{ $b->first_detail?->book?->title }}</div>
                                                <div class="small text-muted text-truncate">{{ $b->first_detail?->book?->author }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-end">{{ $b->first_detail?->quantity }}</td>
                                    <td>{{ $b->borrow_date?->format('d/m/Y') }}</td>
                                    <td>{{ $b->due_date?->format('d/m/Y') }}</td>
                                    <td class="text-end">
                                        @if (($b->fine_amount ?? 0) > 0)
                                            <span class="badge text-bg-danger">{{ number_format($b->fine_amount) }}</span>
                                        @else
                                            <span class="text-muted">0</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($b->status === 'overdue')
                                            <span class="badge text-bg-danger">Quá hạn</span>
                                        @else
                                            <span class="badge text-bg-warning">Đang mượn</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Bạn chưa có sách đang mượn.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $activeBorrowings->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3" data-aos="fade-up" data-aos-delay="90">
    <div class="card-body">
        <div class="fw-semibold mb-2">Lịch sử mượn (đã trả)</div>
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th style="width: 80px">#</th>
                        <th>Sách</th>
                        <th class="text-end">SL</th>
                        <th>Ngày mượn</th>
                        <th>Hạn trả</th>
                        <th>Ngày trả</th>
                        <th class="text-end">Phạt</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($historyBorrowings as $b)
                        <tr>
                            <td>{{ $b->id }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $b->first_detail?->book?->cover_url ?? asset('images/MacDinh.png') }}" alt="" class="rounded" style="width:38px;height:38px;object-fit:cover;">
                                    <div class="min-w-0">
                                        <div class="fw-semibold text-truncate">{{ $b->first_detail?->book?->title }}</div>
                                        <div class="small text-muted text-truncate">{{ $b->first_detail?->book?->author }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-end">{{ $b->first_detail?->quantity }}</td>
                            <td>{{ $b->borrow_date?->format('d/m/Y') }}</td>
                            <td>{{ $b->due_date?->format('d/m/Y') }}</td>
                            <td>{{ $b->return_date?->format('d/m/Y') ?? '—' }}</td>
                            <td class="text-end">
                                @if (($b->fine_amount ?? 0) > 0)
                                    <span class="badge text-bg-danger">{{ number_format($b->fine_amount) }}</span>
                                @else
                                    <span class="text-muted">0</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Chưa có lịch sử.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $historyBorrowings->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection

