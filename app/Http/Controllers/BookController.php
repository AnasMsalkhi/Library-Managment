<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function getAvailableBooks()
    {
        //الحصول على جميع الكتب المتوفرة
        $avilablebooks = Book::where('quantity', '>', 0)->get();
        return response()->json($avilablebooks, 200);
    }
    public function availableBooks(Request $request)
    {
        $request->validate([
            'category' => 'required|in:religion,lifestyle,IT,horror,adventure'
        ]);
        $books = Book::where('category', $request->category)->where('quantity', '>', 0)->get();
        return response()->json($books, 200);
    }
    public function store(StoreBookRequest $request)
    {
        Book::create($request->validated());
        return response()->json(["message" => "succsesfully creating"], 201);
    }
    public function update(UpdateBookRequest $request, $id)
    {
        $book = Book::findOrFail($id);
        $book->update($request->validated());
        return response()->json(["message" => "succsesfully updating"], 200);
    }

    public function getBooksByCategories(Request $request)
    {
        $request->validate([
            'category' => 'required|in:religion,lifestyle,IT,horror,adventure'
        ]);
        $books = Book::where('category', $request->category)->get();
        return response()->json($books, 200);
    }
    public function getBookByName(Request $request)
    {
        $request->validate([
            'name' => 'required|string'
        ]);
        $book = Book::where('name', $request->name)->first();
        if (!$book) {
            return response()->json([
                'message' => 'book not found'
            ], 404);
        }
        return response()->json($book, 200);
    }
}
