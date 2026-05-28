<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::query()
            ->orderBy('name')
            ->paginate(10);

        $from = $categories->total() ? (($categories->currentPage() - 1) * $categories->perPage() + 1) : 0;
        $to = $categories->total() ? min($categories->total(), $categories->currentPage() * $categories->perPage()) : 0;

        return view('categories.index', compact('categories', 'from', 'to'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
        ], [
            'name.required' => 'Vui lòng nhập tên thể loại.',
            'name.max' => 'Tên thể loại không được vượt quá 255 ký tự.',
            'name.unique' => 'Tên thể loại đã tồn tại.',
        ]);

        Category::create($data);

        return redirect()->route('categories.index')->with('status', 'Đã thêm thể loại.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('categories.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name,'.$category->id],
        ], [
            'name.required' => 'Vui lòng nhập tên thể loại.',
            'name.max' => 'Tên thể loại không được vượt quá 255 ký tự.',
            'name.unique' => 'Tên thể loại đã tồn tại.',
        ]);

        $category->update($data);

        return redirect()->route('categories.index')->with('status', 'Đã cập nhật thể loại.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        try {
            $category->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('categories.index')
                ->withErrors(['delete' => 'Không thể xóa thể loại vì đang có sách thuộc thể loại này.']);
        }

        return redirect()->route('categories.index')->with('status', 'Đã xóa thể loại.');
    }
}
