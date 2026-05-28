<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $totalBooks = Book::query()->count(); // số đầu sách

        $borrowed = Borrowing::query()
            ->whereNull('return_date')
            ->whereDate('borrow_date', '<=', $today->toDateString())
            ->whereDate('due_date', '>=', $today->toDateString())
            ->count();

        $dueToday = Borrowing::query()
            ->whereNull('return_date')
            ->whereDate('due_date', '=', $today->toDateString())
            ->count();

        $totalUsers = User::query()->count();

        $newUsersThisWeek = User::query()
            ->whereDate('created_at', '>=', $today->copy()->subDays(7)->toDateString())
            ->count();

        $overdue = Borrowing::query()
            ->whereNull('return_date')
            ->whereDate('due_date', '<', $today->toDateString())
            ->count();

        $quantityTotal = (int) Book::query()->sum('quantity_total');
        $quantityAvailable = (int) Book::query()->sum('quantity_available');

        $newBooks = Book::query()
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        $recentBorrowings = Borrowing::query()
            ->with(['user', 'details.book'])
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        $recentBorrowings->transform(function ($b) {
            $b->first_detail = $b->details->first();
            return $b;
        });

        // ===== Chart data: real borrowings per month (based on borrow_date) =====
        // 1 year: last 12 months (including current)
        $end = $today->copy()->startOfMonth();
        $start12 = $end->copy()->subMonths(11);

        $counts12 = Borrowing::query()
            ->selectRaw('DATE_FORMAT(borrow_date, "%Y-%m") as ym, COUNT(*) as c')
            ->whereDate('borrow_date', '>=', $start12->toDateString())
            ->whereDate('borrow_date', '<=', $end->copy()->endOfMonth()->toDateString())
            ->groupBy('ym')
            ->pluck('c', 'ym')
            ->all();

        $monthShortVi = ['', 'Thg 1', 'Thg 2', 'Thg 3', 'Thg 4', 'Thg 5', 'Thg 6', 'Thg 7', 'Thg 8', 'Thg 9', 'Thg 10', 'Thg 11', 'Thg 12'];

        $chart1y = [];
        for ($i = 0; $i < 12; $i++) {
            $m = $start12->copy()->addMonths($i);
            $ym = $m->format('Y-m');
            $chart1y[] = [
                'label' => $monthShortVi[$m->month],
                'value' => (int) ($counts12[$ym] ?? 0),
                'month' => $m->month,
            ];
        }

        // 6 months: last 6 months (including current)
        $start6 = $end->copy()->subMonths(5);
        $counts6 = Borrowing::query()
            ->selectRaw('DATE_FORMAT(borrow_date, "%Y-%m") as ym, COUNT(*) as c')
            ->whereDate('borrow_date', '>=', $start6->toDateString())
            ->whereDate('borrow_date', '<=', $end->copy()->endOfMonth()->toDateString())
            ->groupBy('ym')
            ->pluck('c', 'ym')
            ->all();

        $chart6m = [];
        for ($i = 0; $i < 6; $i++) {
            $m = $start6->copy()->addMonths($i);
            $ym = $m->format('Y-m');
            $chart6m[] = [
                'label' => $monthShortVi[$m->month],
                'value' => (int) ($counts6[$ym] ?? 0),
                'month' => $m->month,
            ];
        }

        $currentMonth = (int) $today->month;

        return view('dashboard', compact(
            'totalBooks',
            'borrowed',
            'dueToday',
            'totalUsers',
            'newUsersThisWeek',
            'overdue',
            'quantityTotal',
            'quantityAvailable',
            'newBooks',
            'recentBorrowings',
            'chart6m',
            'chart1y',
            'currentMonth'
        ));
    }
}
