<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'password' => 'required|string'
        ]);
        if (!Auth::attempt($request->only('phone', 'password')))
            return response()->json([
                'message' => 'invalid password or email',
            ], 401);

        $user = User::where('phone', $request->phone)->FirstOrFail();
        $token = $user->createToken('user_token')->plainTextToken;
        return response()->json([
            'user' => $user,
            'token' => $token
        ], 200);
    }
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'done'
        ], 204);
    }
    public function register(Request $request)
    {

        $request->validate([
            "name" => "string|required|max:255|min:3",
            "phone" => "required|string|size:10|unique:users,phone",
            "password" => "required|string|max:255|min:8|confirmed",
        ]);
        $user = User::create([
            "name" => $request->name,
            "phone" => $request->phone,
            "password" => $request->password,
        ]);
        $token = $user->createToken('user_token')->plainTextToken;

        return response()->json([
            "message" => "create succsessfully user",
            "user" => $user,
            "token" => $token,

        ], 201);
    }

    //     public function loans(Request $request)
    //     {
    //         $request->validate([
    //             'books' => "required|array|min:1",
    //             'books.*.book_id' => "required|integer|exists:books,id|distinct",
    //             'books.*.quantity' => "required|integer|min:1",
    //             'books.*.return_date' => "required|date|after:today"
    //         ]);
    //         foreach ($request->books as $item) {
    //             $book = Book::findOrFail($item['book_id']);
    //             if (!$book) {
    //                 return response()->json(["message" => "sorry the book is not founded in library"], 404);
    //             }
    //             if ($book->quantity < $item['quantity']) {
    //                 return response()->json(["message" => "sorry the ammount is not available"], 400);
    //             }

    //             Loan::create([
    //                 'user_id'       => Auth::user()->id,
    //                 'book_id'       => $book->id,
    //                 'quantity'       => $item['quantity'],
    //                 'loan_date'      => now()->toDateString(),
    //                 'return_date'    => $item['return_date'],
    //                 'status'         => 'preparing',
    //                 'payment_status' => 'unpaid',
    //                 'price'          => $book->price,
    //             ]);
    //         }
    //         return response()->json([
    //             'message' => 'تم إرسال طلب الاستعارة بنجاح',
    //         ], 201);
    //     }
    public function myOrders(Request $request)
    {
        $userId = $request->user()->id;

        $orders = Order::with('order_Items')
            ->where('user_id', $userId)
            ->get();

        return response()->json([
            'orders' => $orders
        ]);
    }
    public function allOrders(Request $request)
    {
        $order = Order::with('order_Items')->get();

        return response()->json([
            'orders' => $order,
            200
        ]);
    }
    public function Addtofavoriets(Request $request, $id)
    {
        $book = Book::findOrFail($id);
        Auth::user()->favoriets()->syncWithOutDetaching($book);
        return response()->json([
            'message' => "success Added book to favoriets",
            200
        ]);
    }
    public function removefromfavoriets(Request $request, $id)
    {
        $book = Book::findOrFail($id);
        Auth::user()->favoriets()->detach($book);
        return response()->json([
            'message' => "success removed book to favoriets",
            203
        ]);
    }
    public function getfavorietbook(Request $request)
    {
        $books = Auth::user()->favoriets;
        return response()->json([
            'books' => $books,
            200
        ]);
    }
}
