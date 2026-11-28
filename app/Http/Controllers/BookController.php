<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function getAvailableBooks(){
        //الحصول على جميع الكتب المتوفرة
       $avilablebooks=Book::where('quantity','>',0)->get();
       return response()->json($avilablebooks,200);

    }
    public function availableBooks(Request $request){
        $request->validate([
            'category'=>'required|in:religion,lifestyle,IT,horror,adventure'
        ]);
        $books=Book::where('category',$request->category)->where('quantity','>',0)->get();
        return response()->json($books,200);
    }
    
use App\Http\Requests\StoreBookRequest;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function store(StoreBookRequest $request)
    {
        Book::create($request->validated());
        return response()->json(["message" => "succsesfully creating"], 201);
    }
}
