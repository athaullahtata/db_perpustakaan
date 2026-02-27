<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('category');

        // 🔍 FITUR PENCARIAN BERDASARKAN JUDUL
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        // 🔽 FILTER BERDASARKAN CATEGORY
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $books = $query->get();

        $categories = Category::all();

        // 🔢 TOTAL SEMUA BOOK
        $totalBooks = Book::count();

        // 📊 TOTAL BOOK PER CATEGORY
        $bookPerCategory = Category::withCount('books')->get();

        return view('book.index', compact(
            'books',
            'categories',
            'totalBooks',
            'bookPerCategory'
        ));
    }

    public function create()
    {
        $categories = Category::all();
        return view('book.create', compact('categories'));
    }

    public function store(Request $request)
    {
        Book::create([
            'category_id'   => $request->category_id,
            'judul'         => $request->judul,
            'penulis'       => $request->penulis,
            'tahun_terbit'  => $request->tahun_terbit,
            'stok'          => $request->stok,
        ]);

        // ⚠ Sesuaikan dengan route kamu
        return redirect()->route('book.index');
    }

    public function show(string $id) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}