<?php

use Illuminate\Support\Facades\Route;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\Author;

Route::get('/', function () {
    $books = Book::with(['category', 'publisher', 'author'])->get();
    return view('books.index', compact('books'));
})->name('books.index');

Route::get('/books/create', function () {
    $categories = Category::all();
    $publishers = Publisher::all();
    $authors = Author::all();
    return view('books.create', compact('categories', 'publishers', 'authors'));
})->name('books.create');

Route::post('/books', function () {
    $validated = request()->validate([
        'title' => 'required|string|max:255',
        'year' => 'required|integer|min:1900|max:' . date('Y'),
        'category_id' => 'required|exists:categories,id',
        'publisher_id' => 'required|exists:publishers,id',
        'author_id' => 'required|exists:authors,id',
    ]);
    
    Book::create($validated);
    return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan');
})->name('books.store');

Route::get('/books/{book}/edit', function (Book $book) {
    $categories = Category::all();
    $publishers = Publisher::all();
    $authors = Author::all();
    return view('books.edit', compact('book', 'categories', 'publishers', 'authors'));
})->name('books.edit');

Route::put('/books/{book}', function (Book $book) {
    $validated = request()->validate([
        'title' => 'required|string|max:255',
        'year' => 'required|integer|min:1900|max:' . date('Y'),
        'category_id' => 'required|exists:categories,id',
        'publisher_id' => 'required|exists:publishers,id',
        'author_id' => 'required|exists:authors,id',
    ]);
    
    $book->update($validated);
    return redirect()->route('books.index')->with('success', 'Buku berhasil diubah');
})->name('books.update');

Route::delete('/books/{book}', function (Book $book) {
    $book->delete();
    return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus');
})->name('books.destroy');

Route::get('/dashboard', function () {
    return '<h1>Dashboard</h1>';
})->middleware(['auth', 'verified'])->name('dashboard');