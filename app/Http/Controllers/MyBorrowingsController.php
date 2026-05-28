<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;

class MyBorrowingsController extends Controller
{
    public function index()
    {
        $activeBorrowings = Borrowing::query()
            ->with(['details.book', 'fine'])
            ->where('user_id', auth()->id())
            ->whereIn('status', ['borrowed', 'overdue'])
            ->orderByDesc('id')
            ->paginate(10);

        $pendingBorrowings = Borrowing::query()
            ->with(['details.book'])
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->orderByDesc('id')
            ->get();

        $pendingBorrowings->transform(function ($b) {
            $b->first_detail = $b->details->first();
            return $b;
        });

        $historyBorrowings = Borrowing::query()
            ->with(['details.book', 'fine'])
            ->where('user_id', auth()->id())
            ->where('status', 'returned')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'history_page');

        $activeBorrowings->getCollection()->transform(function ($b) {
            $b->first_detail = $b->details->first();
            $b->fine_amount = (int) ($b->fine?->amount ?? 0);
            return $b;
        });

        $historyBorrowings->getCollection()->transform(function ($b) {
            $b->first_detail = $b->details->first();
            $b->fine_amount = (int) ($b->fine?->amount ?? 0);
            return $b;
        });

        return view('my-borrowings.index', compact('pendingBorrowings', 'activeBorrowings', 'historyBorrowings'));
    }
}
