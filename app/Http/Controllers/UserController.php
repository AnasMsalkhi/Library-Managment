<?php
namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);
        if (!Auth::attempt($request->only('email', 'password')))
            return response()->json([
                'message' => 'invalid password or email',
            ], 401);

        $user = User::where('email', $request->email)->FirstOrFail();
        $token = $user->createToken('user_token')->plainTextToken;
        return response()->json([
            'message' => 'login',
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
        if ($request->role !== "admin") {
            $request->validate([
                "name" => "string|required|max:255|min:3",
                "email" => "required|string|email|max:60|unique:users,email",
                "phone" => "required|string|size:10|unique:users,phone",
                "password" => "required|string|max:255|min:8|confirmed",
                "role" => "required|in:users,admin,user",
            ]);
            $user = User::create([
                "name" => $request->name,
                "email" => $request->email,
                "phone" => $request->phone,
                "password" => Hash::make($request->password),
                "role" => $request->role,
            ]);
            return response()->json([
                "message" => "create succsessfully user",
                "user" => $user,
            ], 201);
        } else {
            return response()->json([
                "message" => "sorry you cannt register try again",
            ], 422);
        }
    }
    public function loans(Request $request)
    {
        $request->validate([
            'books' => "required|array|min:1",
            'books.*.book_id' => "required|integer|exists:books,id|distinct",
            'books.*.quantity' => "required|integer|min:1",
            'books.*.return_date' => "required|date|after:today"
        ]);
        foreach ($request->books as $item) {
            $book = Book::findOrFail($item['book_id']);
            if (!$book) {
                return response()->json(["message" => "sorry the book is not founded in library"], 404);
            }
            if ($book->quantity < $item['quantity']) {
                return response()->json(["message" => "sorry the ammount is not available"], 400);
            }
            
            Loan::create([
                'user_id'       => Auth::user()->id,
                'book_id'       => $book->id,
                'quantity'       => $item['quantity'],
                'loan_date'      => now()->toDateString(),
                'return_date'    => $item['return_date'],
                'status'         => 'preparing',
                'payment_status' => 'unpaid',
                'price'          => $book->price,
            ]);
        }
        return response()->json([
            'message' => 'تم إرسال طلب الاستعارة بنجاح',
        ], 201);
    }
}