<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Support\Carbon;

class NotificationsController extends Controller
{
    public function index()
    {
        $overdue = Borrowing::query()
            ->whereNull('return_date')
            ->where('status', 'borrowed')
            ->whereDate('due_date', '<', Carbon::today())
            ->with(['user'])
            ->orderBy('due_date')
            ->limit(12)
            ->get();

        $lowStockBooks = Book::query()
            ->orderBy('quantity_available')
            ->limit(12)
            ->get();

        $lowStockBooks->transform(function ($book) {
            $stock = (int) $book->quantity_available;
            $book->stock_count = $stock;
            $book->stock_pill_class = $stock <= 0
                ? 'bg-error-container text-on-error-container'
                : ($stock <= 2 ? 'bg-amber-100 text-amber-900' : 'bg-surface-container-low text-on-surface-variant');
            return $book;
        });

        return view('admin.notifications.index', [
            'overdue' => $overdue,
            'lowStockBooks' => $lowStockBooks,
        ]);
    }
}
