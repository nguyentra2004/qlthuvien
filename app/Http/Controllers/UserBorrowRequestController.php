<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class UserBorrowRequestController extends Controller
{
    public function store(Request $request, Book $book)
    {
        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $qty = (int) ($data['quantity'] ?? 1);

        if ($book->quantity_available < 1) {
            return back()->withErrors([
                'quantity' => 'Sách hiện đã hết. Bạn vui lòng chọn sách khác.',
            ]);
        }

        $today = Carbon::today();

        return DB::transaction(function () use ($book, $qty, $today) {
            $borrowing = Borrowing::create([
                'user_id' => auth()->id(),
                'borrow_date' => $today->toDateString(),
                'due_date' => $today->copy()->addDays(7)->toDateString(),
                'return_date' => null,
                'status' => 'pending',
            ]);

            BorrowingDetail::create([
                'borrowing_id' => $borrowing->id,
                'book_id' => $book->id,
                'quantity' => $qty,
            ]);

            return redirect()
                ->route('my-borrowings.index')
                ->with('status', 'Đã gửi yêu cầu mượn sách. Vui lòng chờ admin duyệt.');
        });
    }
}

