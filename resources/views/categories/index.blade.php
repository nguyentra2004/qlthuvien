@extends('layouts.admin', ['active' => 'categories', 'searchPlaceholder' => 'Tìm thể loại...' ])

@section('title', 'Thư viện số | Thể loại')

@section('content')
        <section class="flex flex-col lg:flex-row lg:justify-between lg:items-end gap-6 mb-12">
            <div>
                <h1 class="text-5xl font-extrabold font-headline tracking-tighter text-on-surface">Thể loại</h1>
                <p class="text-on-surface-variant mt-3 max-w-md font-body leading-relaxed">Quản lý và tổ chức thể loại để phân loại sách trong thư viện.</p>
            </div>
            <div class="flex gap-4 w-full lg:w-auto">
                <a class="w-full sm:w-auto justify-center bg-primary text-on-primary px-6 py-2.5 rounded-full font-bold shadow-lg hover:scale-105 active:scale-95 transition-all flex items-center gap-2" href="{{ route('categories.create') }}">
                    <span class="material-symbols-outlined">add</span>
                    Thêm thể loại
                </a>
            </div>
        </section>

        <section class="bg-surface-container-lowest rounded-[2rem] shadow-[0px_20px_40px_rgba(44,47,49,0.06)] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[640px]">
                <thead>
                    <tr class="bg-surface-container-low/50">
                        <th class="px-4 sm:px-8 py-5 text-[11px] uppercase tracking-[0.2em] font-extrabold text-on-surface-variant">Mã</th>
                        <th class="px-4 sm:px-8 py-5 text-[11px] uppercase tracking-[0.2em] font-extrabold text-on-surface-variant">Tên</th>
                        <th class="px-4 sm:px-8 py-5 text-[11px] uppercase tracking-[0.2em] font-extrabold text-on-surface-variant text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-container-low">
                    @forelse ($categories as $category)
                        <tr class="group hover:bg-surface-container-low/30 transition-all">
                            <td class="px-4 sm:px-8 py-6 font-headline font-bold text-on-surface">{{ $category->id }}</td>
                            <td class="px-4 sm:px-8 py-6">
                                <span class="font-bold text-on-surface font-headline">{{ $category->name }}</span>
                            </td>
                            <td class="px-4 sm:px-8 py-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <a class="p-2 text-on-surface-variant hover:text-primary transition-colors hover:bg-primary/5 rounded-lg" href="{{ route('categories.edit', $category) }}">
                                        <span class="material-symbols-outlined">edit</span>
                                    </a>
                                    <form method="post" action="{{ route('categories.destroy', $category) }}" class="js-confirm" data-confirm-title="Xác nhận xóa thể loại" data-confirm-message="Bạn có chắc muốn xóa thể loại này? Nếu thể loại đang có sách, hệ thống sẽ báo lỗi và không xóa được.">
                                        @csrf
                                        @method('DELETE')
                                        <button class="p-2 text-on-surface-variant hover:text-error transition-colors hover:bg-error/5 rounded-lg" type="submit">
                                            <span class="material-symbols-outlined">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-8 py-10 text-center text-on-surface-variant font-medium" colspan="3">Chưa có thể loại.</td>
                        </tr>
                    @endforelse
                </tbody>
                </table>
            </div>

            <div class="px-4 sm:px-8 py-6 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 bg-surface-container-low/20">
                <p class="text-sm text-on-surface-variant font-medium">Hiển thị <span class="font-bold text-on-surface">{{ $categories->total() ? $from : 0 }} - {{ $categories->total() ? $to : 0 }}</span> / {{ number_format($categories->total()) }} thể loại</p>
                <div class="flex gap-2">
                    <a class="w-10 h-10 flex items-center justify-center rounded-xl border border-outline-variant text-on-surface-variant hover:bg-white hover:text-primary transition-all {{ $categories->onFirstPage() ? 'pointer-events-none opacity-50' : '' }}" href="{{ $categories->previousPageUrl() ?? '#' }}">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </a>
                    <a class="w-10 h-10 flex items-center justify-center rounded-xl bg-primary text-on-primary font-bold shadow-md" href="{{ $categories->url($categories->currentPage()) }}">{{ $categories->currentPage() }}</a>
                    @if ($categories->currentPage() + 1 <= $categories->lastPage())
                        <a class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-outline-variant text-on-surface-variant font-bold hover:border-primary hover:text-primary transition-all" href="{{ $categories->url($categories->currentPage()+1) }}">{{ $categories->currentPage()+1 }}</a>
                    @endif
                    <a class="w-10 h-10 flex items-center justify-center rounded-xl border border-outline-variant text-on-surface-variant hover:bg-white hover:text-primary transition-all {{ $categories->hasMorePages() ? '' : 'pointer-events-none opacity-50' }}" href="{{ $categories->nextPageUrl() ?? '#' }}">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </a>
                </div>
            </div>
        </section>
@endsection

