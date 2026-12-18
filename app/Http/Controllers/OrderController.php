<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\Order_items;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function storeOrder(Request $request)
    {
        $request->validate([
            'books' => "required|array|min:1",
            'books.*.book_id' => "required|integer|exists:books,id|distinct",
            'books.*.quantity' => "required|integer|min:1",
            'books.*.return_date' => "required|date|after:today"
        ]);
        $totlalprice = 0;
        foreach ($request->books as $item) {
            $book = Book::find($item["book_id"]);
            if (!$book) {
                return response()->json(["message" => "Sorry not found the book {$book->id}"], 404);
            }
            if ($book->quantity < $item["quantity"]) {
                return response()->json(["message" => "Soorry not found the book {$book}"], 404);
            }
            $totlalprice += $book->price * $item["quantity"];
        };
        $order = Order::create([
            "user_id" => Auth::user()->id,
            "status" => "preparing",
            "payment_status" => "unpaid",
            "totalprice" => $totlalprice,
        ]);
        foreach ($request->books as $item) {
            Order_items::create([
                "order_id" => $order->id,
                "return_date" => $item["return_date"],
                "borrow_date" => now(),
                "book_id" => $item["book_id"],
                "quantity" => $item["quantity"],
            ]);
        };

        return response()->json(["message" => "succssefully create ordre"], 201);
    }
    public function updateOrderStatus(Request $request){
        $request->validate([
            'id'=>'required|integer|exists:oreders,id',
            'status'=>'required|in:preparing","sent","recived'
        ]);
        $order=Order::find($request->id);
        $order->update($request->only('status'));
        return response()->json([
            'message'=>'update status suucessfuly'
        ],201);
    }
}
