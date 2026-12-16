<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Chapter;
use App\Models\SubChapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function index()
    {   $books = Book::with('chapters.subchapters')->get();
        return view('admin.books.index', compact('books'));
    }
    public function create()
    {
        return view('admin.books.create');
    }


    public function edit($id)
    {
        $book = Book::with('chapters.subchapters')->findOrFail($id);
        return view('admin.books.edit', compact('book'));
    }

    public function show($id)
    { 

        $book = Book::with('chapters.subchapters')->findOrFail($id);

        return view('admin.books.show', compact('book'));
    }


}

