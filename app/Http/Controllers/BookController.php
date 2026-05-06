<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\Author;
class BookController extends Controller
{
    public function index()
{
    $books = Book::with(['category', 'publisher', 'author'])->get();
    return view('books.index', compact('books'));
}

public function create()
{
    $categories = Category::all();
    $publishers = Publisher::all();
    $authors = Author::all();
    return view('books.create', compact('categories', 'publishers', 'authors'));
}

public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'year' => 'required|digits:4',
        'category_id' => 'required',
        'publisher_id' => 'required',
        'author_id' => 'required',
    ]);

    Book::create($request->all());
    return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan');
}

public function edit(Book $book)
{
    $categories = Category::all();
    $publishers = Publisher::all();
    $authors = Author::all();
    return view('books.edit', compact('book', 'categories', 'publishers', 'authors'));
}

public function update(Request $request, Book $book)
{
    $request->validate([
        'title' => 'required',
        'year' => 'required|digits:4',
        'category_id' => 'required',
        'publisher_id' => 'required',
        'author_id' => 'required',
    ]);

    $book->update($request->all());
    return redirect()->route('books.index')->with('success', 'Buku berhasil diupdate');
}

public function destroy(Book $book)
{
    $book->delete();
    return redirect()->route('books.index')->with('success', 'Buku dihapus');
}
}