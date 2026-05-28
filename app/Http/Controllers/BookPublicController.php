<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookPublicController extends Controller
{
    public function show(Book $book)
    {
        $book->load('category');

        return view('books.public-show', compact('book'));
    }
}

