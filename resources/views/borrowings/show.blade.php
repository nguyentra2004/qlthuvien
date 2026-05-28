@extends('layouts.admin', ['active' => 'borrowings'])

@section('title', 'Chi tiết phiếu mượn - Thư viện số')

@section('content')
    <div class="max-w-5xl mx-auto space-y-8">
        <section class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5">
            <div>
                <h1 class="text-4xl font-extrabold tracking-tight text-on-surface mb-2">Chi tiết phiếu mượn</h1>
                <p class="text-on-surface-variant font-medium">Mã phiếu: <span class="font-bold text-on-surface">#{{ $borrowing->id }}</span></p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a class="px-6 py-3 rounded-full bg-surface-container-low text-on-surface-variant font-bold hover:bg-surface-container-high transition-colors text-center" href="{{ route('borrowings.index') }}">
                    Quay lại
                </a>
                @if (!$borrowing->is_returned)
                    <form method="post" action="{{ route('borrowings.return', $borrowing->id) }}" class="js-confirm"
                          data-confirm-variant="neutral"
                          data-confirm-icon="assignment_return"
                          data-confirm-title="Xác nhận trả sách"
                          data-confirm-text="Xác nhận"
                          data-confirm-message="Bạn có chắc muốn đánh dấu phiếu mượn này là đã trả?">
                        @csrf
                        <button type="submit" class="px-6 py-3 rounded-full bg-gradient-to-r from-primary to-primary-dim text-on-primary font-extrabold shadow-lg shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all w-full sm:w-auto">
                            Trả sách
                        </button>
                    </form>
                @endif
            </div>
        </section>

        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-5 bg-surface-container-lowest rounded-3xl p-6 sm:p-8 shadow-[0px_20px_40px_rgba(44,47,49,0.06)]">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-extrabold font-headline">Người mượn</h2>
                    <span class="text-[10px] uppercase tracking-[0.2em] font-extrabold text-on-surface-variant">User</span>
                </div>

                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-surface-container-high flex items-center justify-center text-on-surface-variant font-extrabold">
                        {{ strtoupper(mb_substr((string)($borrowing->user?->name ?? 'U'), 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <div class="font-bold text-on-surface truncate">{{ $borrowing->user?->name }}</div>
                        <div class="text-xs text-on-surface-variant truncate">{{ $borrowing->user?->email }}</div>
                        <div class="text-[10px] text-outline mt-1 uppercase font-bold">#U-{{ $borrowing->user_id }}</div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 bg-surface-container-lowest rounded-3xl p-6 sm:p-8 shadow-[0px_20px_40px_rgba(44,47,49,0.06)]">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-extrabold font-headline">Sách</h2>
                    <span class="text-[10px] uppercase tracking-[0.2em] font-extrabold text-on-surface-variant">Book</span>
                </div>

                <div class="flex items-center gap-4">
                    <div class="h-16 w-12 rounded-lg bg-surface-container shadow-sm overflow-hidden flex-shrink-0">
                            <img alt="Ảnh bìa" class="w-full h-full object-cover" src="{{ $borrowing->first_detail?->book?->cover_url ?? asset('images/MacDinh.png') }}"/>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="font-bold text-on-surface truncate">{{ $borrowing->first_detail?->book?->title }}</div>
                        <div class="text-sm text-on-surface-variant truncate">{{ $borrowing->first_detail?->book?->author }}</div>
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <span class="px-3 py-1 rounded-full bg-surface-container-low text-on-surface-variant text-[10px] font-extrabold uppercase">
                                ISBN: {{ $borrowing->first_detail?->book?->isbn ?? '—' }}
                            </span>
                            <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container text-[10px] font-extrabold uppercase">
                                SL: {{ $borrowing->first_detail?->quantity ?? 0 }}
                            </span>
                        </div>
                    </div>
                    <a class="p-2 rounded-xl hover:bg-primary/5 text-on-surface-variant hover:text-primary transition-colors" href="{{ $borrowing->first_detail?->book ? route('books.edit', $borrowing->first_detail?->book) : '#' }}" aria-label="Sửa sách">
                        <span class="material-symbols-outlined">edit</span>
                    </a>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-8 bg-surface-container-lowest rounded-3xl p-6 sm:p-8 shadow-[0px_20px_40px_rgba(44,47,49,0.06)]">
                <h2 class="text-lg font-extrabold font-headline mb-6">Thời gian</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-surface-container-low rounded-2xl p-4">
                        <div class="text-[10px] uppercase tracking-[0.2em] font-extrabold text-on-surface-variant">Ngày mượn</div>
                        <div class="mt-2 text-sm font-extrabold text-on-surface">{{ $borrowing->borrow_date?->format('d/m/Y') ?? '—' }}</div>
                    </div>
                    <div class="bg-surface-container-low rounded-2xl p-4">
                        <div class="text-[10px] uppercase tracking-[0.2em] font-extrabold text-on-surface-variant">Hạn trả</div>
                        <div class="mt-2 text-sm font-extrabold {{ $borrowing->is_overdue ? 'text-error' : 'text-on-surface' }}">{{ $borrowing->due_date?->format('d/m/Y') ?? '—' }}</div>
                    </div>
                    <div class="bg-surface-container-low rounded-2xl p-4">
                        <div class="text-[10px] uppercase tracking-[0.2em] font-extrabold text-on-surface-variant">Ngày trả</div>
                        <div class="mt-2 text-sm font-extrabold text-on-surface">{{ $borrowing->return_date?->format('d/m/Y') ?? '—' }}</div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 bg-surface-container-lowest rounded-3xl p-6 sm:p-8 shadow-[0px_20px_40px_rgba(44,47,49,0.06)]">
                <h2 class="text-lg font-extrabold font-headline mb-6">Trạng thái</h2>

                <div class="space-y-3">
                    <div class="flex items-center justify-between bg-surface-container-low rounded-2xl p-4">
                        <span class="text-xs font-bold text-on-surface-variant">Tình trạng</span>
                        @if ($borrowing->is_overdue)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-error-container text-on-error-container text-[10px] font-extrabold uppercase">
                                <span class="w-1.5 h-1.5 rounded-full bg-error animate-pulse"></span>
                                Quá hạn
                            </span>
                        @elseif ($borrowing->is_returned)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary/10 text-primary text-[10px] font-extrabold uppercase">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                Đã trả
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container text-[10px] font-extrabold uppercase">
                                <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                                Đang mượn
                            </span>
                        @endif
                    </div>

                    <div class="flex items-center justify-between bg-surface-container-low rounded-2xl p-4">
                        <span class="text-xs font-bold text-on-surface-variant">Phạt</span>
                        @if (($borrowing->fine_amount ?? 0) > 0)
                            <span class="text-sm font-extrabold text-error">{{ number_format($borrowing->fine_amount) }}đ</span>
                        @else
                            <span class="text-sm font-extrabold text-on-surface">0đ</span>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

