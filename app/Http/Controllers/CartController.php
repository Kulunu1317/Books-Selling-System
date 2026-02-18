<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    private function ensureCustomer()
    {
        if (!Auth::check() || Auth::user()->role !== 'customer') {
            return redirect()->route('home')->with('error', 'Only customers can use cart and checkout.');
        }

        return null;
    }

    // Show Cart
    public function index()
    {
        if ($response = $this->ensureCustomer()) {
            return $response;
        }

        return view('cart');
    }

    // Add to Cart
    public function addToCart($id)
    {
        if ($response = $this->ensureCustomer()) {
            return $response;
        }

        $book = Book::findOrFail($id);

        if ($book->stock_count < 1) {
            return redirect()->back()->with('error', 'This book is currently out of stock.');
        }

        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            if ($cart[$id]['quantity'] >= $book->stock_count) {
                return redirect()->back()->with('error', 'Selected quantity exceeds available stock.');
            }
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $book->name,
                "quantity" => 1,
                "price" => $book->price,
                "image" => $book->image_path
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Book added to cart successfully!');
    }

    // Update Cart
    public function update(Request $request)
    {
        if ($response = $this->ensureCustomer()) {
            return $response;
        }

        $request->validate([
            'id' => 'required|integer|exists:books,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);
        if (isset($cart[$request->id])) {
            $book = Book::findOrFail($request->id);
            if ($request->quantity > $book->stock_count) {
                return response()->json(['message' => 'Quantity exceeds available stock.'], 422);
            }

            $cart[$request->id]['quantity'] = (int) $request->quantity;
            session()->put('cart', $cart);
            return response()->json(['message' => 'Cart updated successfully']);
        }

        return response()->json(['message' => 'Book not found in cart.'], 404);
    }

    // Remove from Cart
    public function remove(Request $request)
    {
        if ($response = $this->ensureCustomer()) {
            return $response;
        }

        $request->validate([
            'id' => 'required|integer',
        ]);

        $cart = session()->get('cart', []);
        if(isset($cart[$request->id])) {
            unset($cart[$request->id]);
            session()->put('cart', $cart);
        }

        return response()->json(['message' => 'Book removed successfully']);
    }
}