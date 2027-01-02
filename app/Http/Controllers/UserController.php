<?php

namespace App\Http\Controllers;

use App\Models\Book;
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
        $book = Book::find($id);
        if (!$book) {
            return response()->json([
                'message' => 'book not found',
            ], 404);
        }

        $user = Auth::user();
        $user->favoriets()->syncWithoutDetaching([$book->id]);

        return response()->json([
            'message' => 'success Added book to favoriets',
        ], 200);
    }

    public function removefromfavoriets(Request $request, $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json([
                'message' => 'book not found',
            ], 404);
        }

        $user = Auth::user();
        $detached = $user->favoriets()->detach($book->id);

        if ($detached === 0) {
            return response()->json([
                'message' => 'book is not in favoriets',
            ], 400);
        }

        return response()->json([
            'message' => 'success removed book from favoriets',
        ], 200);
    }

    public function getfavorietbook(Request $request)
    {
        $user = Auth::user();
        $books = $user->favoriets;

        return response()->json([
            'books' => $books,
        ], 200);
    }
}
