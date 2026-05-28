<?php

namespace App\View\Composers;

use Illuminate\View\View;

class AdminLayoutComposer
{
    public function compose(View $view): void
    {
        $data = $view->getData();

        $active = (string) ($data['active'] ?? '');
        $searchPlaceholder = (string) ($data['searchPlaceholder'] ?? 'Tìm kiếm...');

        $navItem = function (string $key, string $href, string $icon, string $label) use ($active) {
            $isActive = $active === $key;

            return [
                'href' => $href,
                'icon' => $icon,
                'label' => $label,
                'class' => $isActive
                    ? 'flex items-center gap-3 px-4 py-3 bg-white text-blue-600 rounded-xl shadow-sm font-bold scale-[1.02] transition-transform'
                    : 'flex items-center gap-3 px-4 py-3 text-slate-500 hover:text-blue-500 hover:bg-white/50 transition-all duration-200 rounded-xl',
                'iconFill' => $isActive ? "style=\"font-variation-settings:'FILL' 1;\"" : '',
            ];
        };

        $items = [
            $navItem('dashboard', route('dashboard'), 'dashboard', 'Bảng điều khiển'),
            $navItem('books', route('books.index'), 'menu_book', 'Sách'),
            $navItem('categories', route('categories.index'), 'category', 'Thể loại'),
            $navItem('borrowings', route('borrowings.index'), 'swap_horiz', 'Mượn/Trả'),
            $navItem('users', route('users.index'), 'group', 'Người dùng'),
            $navItem('settings', route('settings.index'), 'settings', 'Cài đặt'),
        ];

        $view->with([
            'active' => $active,
            'searchPlaceholder' => $searchPlaceholder,
            'adminNavItems' => $items,
        ]);
    }
}

