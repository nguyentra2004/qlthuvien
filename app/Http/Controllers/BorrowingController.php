<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Book;
use App\Models\Fine;
use App\Models\User;

class BorrowingController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $status = request()->query('status', 'all'); // all|active|overdue|pending
        $q = trim((string) request()->query('q', ''));

        // ===== Weekly flow: real borrowings in current week (Mon..Sun) =====
        $weekStart = $today->copy()->startOfWeek(Carbon::MONDAY);
        $weekEnd = $today->copy()->endOfWeek(Carbon::SUNDAY);

        $countsByDate = Borrowing::query()
            ->selectRaw('DATE(borrow_date) as d, COUNT(*) as c')
            ->where('status', '!=', 'pending')
            ->whereDate('borrow_date', '>=', $weekStart->toDateString())
            ->whereDate('borrow_date', '<=', $weekEnd->toDateString())
            ->groupBy('d')
            ->pluck('c', 'd')
            ->all();

        $weekShortVi = ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'];

        $weekFlow = [];
        $weekMax = 0;
        for ($i = 0; $i < 7; $i++) {
            $day = $weekStart->copy()->addDays($i);
            $d = $day->toDateString();
            $value = (int) ($countsByDate[$d] ?? 0);
            $weekMax = max($weekMax, $value);
            $weekFlow[] = [
                'label' => $weekShortVi[$i],
                'value' => $value,
                'isToday' => $day->isSameDay($today),
            ];
        }

        $weekFlow = collect($weekFlow)->map(function (array $row) use ($weekMax) {
            $pct = $weekMax > 0 ? max(8, (int) round(($row['value'] / $weekMax) * 100)) : 8;
            $isToday = (bool) $row['isToday'];

            return [
                ...$row,
                'heightPct' => $pct,
                'barClass' => $isToday ? 'bg-primary/30 border-t-4 border-primary' : 'bg-primary/10',
                'hoverClass' => $isToday ? 'hover:bg-primary/40' : 'hover:bg-primary/20',
                'labelClass' => $isToday ? 'text-primary' : '',
            ];
        })->all();

        $baseQuery = Borrowing::query()
            ->with(['user', 'details.book', 'fine'])
            ->when($q !== '', function ($query) use ($q) {
                $query->whereHas('user', function ($u) use ($q) {
                    $u->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                })->orWhereHas('details.book', function ($b) use ($q) {
                    $b->where('title', 'like', "%{$q}%")
                        ->orWhere('author', 'like', "%{$q}%")
                        ->orWhere('isbn', 'like', "%{$q}%");
                });
            })
            ->when($status === 'pending', fn ($query) => $query->where('status', 'pending'))
            ->when($status === 'active', fn ($query) => $query->whereIn('status', ['borrowed', 'overdue'])->whereNull('return_date'))
            ->when($status === 'overdue', fn ($query) => $query->whereIn('status', ['borrowed', 'overdue'])->whereNull('return_date')->whereDate('due_date', '<', $today->toDateString()))
            ->orderByDesc('id');

        $borrowings = $baseQuery->paginate(4)->withQueryString();

        $totalActive = Borrowing::query()->whereIn('status', ['borrowed', 'overdue'])->whereNull('return_date')->count();
        $overdueCount = Borrowing::query()->whereIn('status', ['borrowed', 'overdue'])->whereNull('return_date')->whereDate('due_date', '<', $today->toDateString())->count();
        $pendingCount = Borrowing::query()->where('status', 'pending')->count();

        $borrowings->getCollection()->transform(function ($b) use ($today) {
            $b->first_detail = $b->details->first();
            $b->is_pending = $b->status === 'pending';
            $b->is_returned = $b->status === 'returned' || (bool) $b->return_date;
            $b->is_overdue = !$b->is_returned && $b->due_date && $today->greaterThan($b->due_date);
            return $b;
        });

        $showing = $borrowings->total() ? min($borrowings->total(), $borrowings->perPage()) : 0;

        return view('borrowings.index', compact(
            'borrowings',
            'totalActive',
            'overdueCount',
            'pendingCount',
            'status',
            'q',
            'showing',
            'weekFlow',
            'weekMax'
        ));
    }

    public function show(string $id)
    {
        $today = Carbon::today();

        $borrowing = Borrowing::query()
            ->with(['user', 'details.book', 'fine'])
            ->findOrFail($id);

        $borrowing->first_detail = $borrowing->details->first();
        $borrowing->is_returned = $borrowing->status === 'returned' || (bool) $borrowing->return_date;
        $borrowing->is_overdue = !$borrowing->is_returned && $borrowing->due_date && $today->greaterThan($borrowing->due_date);
        $borrowing->fine_amount = (int) ($borrowing->fine?->amount ?? 0);

        return view('borrowings.show', compact('borrowing'));
    }

    public function create()
    {
        $users = User::query()->orderBy('name')->get();
        $books = Book::query()->with('category')->orderBy('title')->get();

        $booksForJs = $books->map(fn ($b) => [
            'id' => $b->id,
            'title' => $b->title,
            'author' => $b->author,
            'isbn' => $b->isbn,
            'available' => (int) $b->quantity_available,
        ])->values();

        $bookLabelById = $books
            ->mapWithKeys(fn ($b) => [$b->id => "{$b->title} — {$b->author} ({$b->isbn})"])
            ->all();

        $usersForJs = $users->map(fn ($u) => [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
        ])->values();

        return view('borrowings.create', compact('users', 'books', 'booksForJs', 'bookLabelById', 'usersForJs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'book_id' => ['required', 'exists:books,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'borrow_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:borrow_date'],
        ]);

        return DB::transaction(function () use ($data) {
            /** @var Book $book */
            $book = Book::query()->lockForUpdate()->findOrFail($data['book_id']);

            if ($book->quantity_available < $data['quantity']) {
                return back()->withInput()->withErrors([
                    'quantity' => 'Số lượng sách không đủ để mượn.',
                ]);
            }

            $borrowing = Borrowing::create([
                'user_id' => $data['user_id'],
                'borrow_date' => $data['borrow_date'],
                'due_date' => $data['due_date'],
                'return_date' => null,
                'status' => 'borrowed',
            ]);

            BorrowingDetail::create([
                'borrowing_id' => $borrowing->id,
                'book_id' => $book->id,
                'quantity' => $data['quantity'],
            ]);

            $book->update([
                'quantity_available' => $book->quantity_available - $data['quantity'],
            ]);

            return redirect()->route('borrowings.index')->with('status', 'Đã tạo phiếu mượn.');
        });
    }

    public function markReturned(Request $request, string $id)
    {
        $borrowing = Borrowing::query()
            ->with(['details.book', 'fine'])
            ->findOrFail($id);

        if ($borrowing->status === 'returned') {
            return redirect()->route('borrowings.index')->with('status', 'Phiếu mượn đã được trả trước đó.');
        }

        if ($borrowing->status === 'pending') {
            return redirect()->route('borrowings.index')->withErrors([
                'return' => 'Phiếu đang ở trạng thái chờ duyệt, chưa thể trả.',
            ]);
        }

        return DB::transaction(function () use ($borrowing) {
            $returnDate = Carbon::today();

            foreach ($borrowing->details as $detail) {
                $book = Book::query()->lockForUpdate()->findOrFail($detail->book_id);
                $book->update([
                    'quantity_available' => $book->quantity_available + $detail->quantity,
                ]);
            }

            $borrowing->update([
                'return_date' => $returnDate->toDateString(),
                'status' => 'returned',
            ]);

            $daysLate = 0;
            if ($borrowing->due_date && $returnDate->greaterThan($borrowing->due_date)) {
                $daysLate = $borrowing->due_date->diffInDays($returnDate);
            }

            $fineAmount = $daysLate * 1000;
            if ($fineAmount > 0) {
                Fine::query()->updateOrCreate(
                    ['borrowing_id' => $borrowing->id],
                    ['amount' => $fineAmount, 'status' => 'unpaid']
                );
            }

            return redirect()->route('borrowings.index')->with('status', 'Đã trả sách.');
        });
    }

    public function approve(Request $request, string $id)
    {
        $borrowing = Borrowing::query()
            ->with(['details.book'])
            ->findOrFail($id);

        if ($borrowing->status !== 'pending') {
            return redirect()->route('borrowings.index')->with('status', 'Phiếu này không ở trạng thái chờ duyệt.');
        }

        return DB::transaction(function () use ($borrowing) {
            foreach ($borrowing->details as $detail) {
                $book = Book::query()->lockForUpdate()->findOrFail($detail->book_id);

                if ($book->quantity_available < $detail->quantity) {
                    return redirect()
                        ->route('borrowings.index')
                        ->withErrors(['approve' => 'Số lượng sách trong kho không đủ để duyệt yêu cầu.']);
                }

                $book->update([
                    'quantity_available' => $book->quantity_available - $detail->quantity,
                ]);
            }

            $borrowing->update([
                'status' => 'borrowed',
            ]);

            return redirect()->route('borrowings.index', ['status' => 'pending'])->with('status', 'Đã duyệt yêu cầu mượn.');
        });
    }
}
