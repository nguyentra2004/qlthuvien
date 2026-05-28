<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;
use App\Models\Book;
use App\Models\Category;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categoryId = request()->query('category_id');

        $categories = Category::query()->orderBy('name')->get();

        $booksQuery = Book::query()
            ->with('category')
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->orderByDesc('id');

        $books = $booksQuery->paginate(4)->withQueryString();

        $inventoryHealth = (int) Book::query()->sum('quantity_total');
        $availableCount = (int) Book::query()->sum('quantity_available');
        $onLoanCount = max(0, $inventoryHealth - $availableCount);

        $books->getCollection()->transform(function ($book) {
            $stock = (int) $book->quantity_available;
            $book->stock_count = $stock;
            $book->stock_dot_class = $stock <= 0 ? 'bg-error' : ($stock <= 2 ? 'bg-amber-500' : 'bg-green-500');
            $book->stock_pulse_class = $stock > 2 ? 'animate-pulse' : '';
            $book->stock_badge_class = $stock <= 0
                ? 'bg-error-container text-on-error-container'
                : ($stock <= 2 ? 'bg-amber-100 text-amber-900' : 'bg-emerald-50 text-emerald-700');
            $book->stock_label = $stock <= 0 ? 'Hết' : ($stock <= 2 ? 'Sắp hết' : 'Ổn định');
            $book->category_badge_class = ($book->category?->name === 'Fiction')
                ? 'bg-tertiary-container text-on-tertiary-container'
                : 'bg-secondary-container text-on-secondary-container';
            return $book;
        });

        $from = $books->total() ? (($books->currentPage() - 1) * $books->perPage() + 1) : 0;
        $to = $books->total() ? min($books->total(), $books->currentPage() * $books->perPage()) : 0;

        return view('books.index', compact(
            'books',
            'categories',
            'categoryId',
            'inventoryHealth',
            'availableCount',
            'onLoanCount',
            'from',
            'to'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::query()->orderBy('name')->get();
        return view('books.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'max:255', 'unique:books,isbn'],
            'quantity_total' => ['required', 'integer', 'min:0'],
            'quantity_available' => ['required', 'integer', 'min:0', 'lte:quantity_total'],
            'category_id' => ['required', 'exists:categories,id'],
            'cover' => ['nullable', 'image', 'max:10240'],
        ], [
            'title.required' => 'Vui lòng nhập tên sách.',
            'title.max' => 'Tên sách không được vượt quá 255 ký tự.',
            'author.required' => 'Vui lòng nhập tên tác giả.',
            'author.max' => 'Tên tác giả không được vượt quá 255 ký tự.',
            'isbn.required' => 'Vui lòng nhập ISBN.',
            'isbn.unique' => 'ISBN đã tồn tại trong hệ thống.',
            'isbn.max' => 'ISBN không được vượt quá 255 ký tự.',
            'quantity_total.required' => 'Vui lòng nhập tổng số lượng sách.',
            'quantity_total.integer' => 'Tổng số lượng phải là số nguyên.',
            'quantity_total.min' => 'Tổng số lượng không được nhỏ hơn 0.',
            'quantity_available.required' => 'Vui lòng nhập số lượng còn lại.',
            'quantity_available.integer' => 'Số lượng còn lại phải là số nguyên.',
            'quantity_available.min' => 'Số lượng còn lại không được nhỏ hơn 0.',
            'quantity_available.lte' => 'Số lượng còn lại không được vượt quá tổng số lượng.',
            'category_id.required' => 'Vui lòng chọn thể loại.',
            'category_id.exists' => 'Thể loại không hợp lệ.',
            'cover.image' => 'Ảnh bìa phải là tệp hình ảnh hợp lệ (jpg/png/webp...).',
            'cover.max' => 'Ảnh bìa không được vượt quá 10MB.',
        ]);

        if (!array_key_exists('quantity_total', $data) || $data['quantity_total'] === null) {
            return back()->withInput()->withErrors([
                'quantity_total' => 'Vui lòng nhập tổng số lượng sách trước.',
            ]);
        }

        if ((int) $data['quantity_total'] <= 0 && (int) $data['quantity_available'] > 0) {
            return back()->withInput()->withErrors([
                'quantity_available' => 'Không thể nhập số lượng còn lại khi tổng số lượng đang là 0.',
            ]);
        }

        if ($request->hasFile('cover')) {
            $data['cover_image_path'] = $request->file('cover')->store('book-covers', 'public');
        }

        Book::create($data);

        return redirect()->route('books.index')->with('status', 'Đã thêm sách.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('books.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::query()->orderBy('name')->get();
        return view('books.edit', compact('book', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $book = Book::findOrFail($id);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'max:255', 'unique:books,isbn,'.$book->id],
            'quantity_total' => ['required', 'integer', 'min:0'],
            'quantity_available' => ['required', 'integer', 'min:0', 'lte:quantity_total'],
            'category_id' => ['required', 'exists:categories,id'],
            'cover' => ['nullable', 'image', 'max:10240'],
        ], [
            'title.required' => 'Vui lòng nhập tên sách.',
            'title.max' => 'Tên sách không được vượt quá 255 ký tự.',
            'author.required' => 'Vui lòng nhập tên tác giả.',
            'author.max' => 'Tên tác giả không được vượt quá 255 ký tự.',
            'isbn.required' => 'Vui lòng nhập ISBN.',
            'isbn.unique' => 'ISBN đã tồn tại trong hệ thống.',
            'isbn.max' => 'ISBN không được vượt quá 255 ký tự.',
            'quantity_total.required' => 'Vui lòng nhập tổng số lượng sách.',
            'quantity_total.integer' => 'Tổng số lượng phải là số nguyên.',
            'quantity_total.min' => 'Tổng số lượng không được nhỏ hơn 0.',
            'quantity_available.required' => 'Vui lòng nhập số lượng còn lại.',
            'quantity_available.integer' => 'Số lượng còn lại phải là số nguyên.',
            'quantity_available.min' => 'Số lượng còn lại không được nhỏ hơn 0.',
            'quantity_available.lte' => 'Số lượng còn lại không được vượt quá tổng số lượng.',
            'category_id.required' => 'Vui lòng chọn thể loại.',
            'category_id.exists' => 'Thể loại không hợp lệ.',
            'cover.image' => 'Ảnh bìa phải là tệp hình ảnh hợp lệ (jpg/png/webp...).',
            'cover.max' => 'Ảnh bìa không được vượt quá 10MB.',
        ]);

        if (!array_key_exists('quantity_total', $data) || $data['quantity_total'] === null) {
            return back()->withInput()->withErrors([
                'quantity_total' => 'Vui lòng nhập tổng số lượng sách trước.',
            ]);
        }

        if ((int) $data['quantity_total'] <= 0 && (int) $data['quantity_available'] > 0) {
            return back()->withInput()->withErrors([
                'quantity_available' => 'Không thể nhập số lượng còn lại khi tổng số lượng đang là 0.',
            ]);
        }

        if ($request->hasFile('cover')) {
            if ($book->cover_image_path) {
                Storage::disk('public')->delete($book->cover_image_path);
            }
            $data['cover_image_path'] = $request->file('cover')->store('book-covers', 'public');
        }

        $book->update($data);

        return redirect()->route('books.index')->with('status', 'Đã cập nhật sách.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);

        if ($book->cover_image_path) {
            Storage::disk('public')->delete($book->cover_image_path);
        }

        try {
            $book->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('books.index')
                ->withErrors(['delete' => 'Không thể xóa sách vì đang nằm trong phiếu mượn.']);
        }

        return redirect()->route('books.index')->with('status', 'Đã xóa sách.');
    }
}
