<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Book;
use App\Models\OrderItem;
use App\Models\User;

class OrderController extends Controller
{
    private function ensureCustomer()
    {
        if (!Auth::check() || Auth::user()->role !== 'customer') {
            return redirect()->route('home')->with('error', 'Only customers can purchase books.');
        }

        return null;
    }

    // Show Checkout Page
    public function checkoutForm() {
        if ($response = $this->ensureCustomer()) {
            return $response;
        }

        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);

        return view('checkout', compact('cart', 'total'));
    }

    // Step 1: Send OTP
    public function sendOtp(Request $request) {
        if ($response = $this->ensureCustomer()) {
            return $response;
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'postal_code' => 'required|string|max:20'
        ]);

        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        foreach ($cart as $bookId => $item) {
            $book = Book::find($bookId);
            if (!$book || $book->stock_count < $item['quantity']) {
                return redirect()->route('cart.index')->with('error', 'One or more books are out of stock. Please update cart.');
            }
        }

        // Save form data to session temporarily
        Session::put('checkout_data', $request->only(['name', 'address', 'postal_code']));

        // Generate OTP
        $otp = (string) random_int(100000, 999999);
        
        /** @var User $user */
        $user = Auth::user(); // <--- CHANGED THIS
        $user->otp_code = $otp;
        $user->save();

        try {
            Mail::raw("Your verification code is: $otp", function($message) use ($user) {
                 $message->to($user->email)->subject('Purchase Verification Code');
            });
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Unable to send OTP email. Please verify mail settings and try again.');
        }

        return back()->with('success', 'OTP sent to your email. Please verify to complete payment.')->with('otp_sent', true);
    }

    // Step 2: Verify OTP and Create Order
    public function verifyOtpAndOrder(Request $request) {
        if ($response = $this->ensureCustomer()) {
            return $response;
        }

        $request->validate(['otp' => 'required|digits:6']);
        
        /** @var User $user */
        $user = Auth::user();

        if ($request->otp == $user->otp_code) {
            $cart = Session::get('cart', []);
            $data = Session::get('checkout_data', []);

            if (empty($cart) || empty($data)) {
                return redirect()->back()->with('error', 'Cart is empty');
            }

            try {
                DB::transaction(function () use ($cart, $data, $user) {
                    $total = 0;
                    foreach ($cart as $id => $details) {
                        $book = Book::lockForUpdate()->find($id);
                        if (!$book || $book->stock_count < $details['quantity']) {
                            throw new \RuntimeException('Stock not available for one or more books.');
                        }
                        $total += $details['price'] * $details['quantity'];
                    }

                    $order = Order::create([
                        'user_id' => $user->id,
                        'recipient_name' => $data['name'],
                        'address' => $data['address'],
                        'postal_code' => $data['postal_code'],
                        'total_price' => $total,
                        'status' => 'completed'
                    ]);

                    foreach ($cart as $id => $details) {
                        $book = Book::lockForUpdate()->find($id);

                        OrderItem::create([
                            'order_id' => $order->id,
                            'book_id' => $id,
                            'quantity' => $details['quantity'],
                            'price' => $details['price']
                        ]);

                        $book->decrement('stock_count', $details['quantity']);
                    }
                });
            } catch (\Throwable $exception) {
                return redirect()->route('cart.index')->with('error', $exception->getMessage());
            }

            // Clear Session Data
            Session::forget('cart');
            Session::forget('checkout_data');
            
            // Clear OTP
            $user->otp_code = null;
            $user->save();

            return redirect()->route('home')->with('success', 'Order Confirmed Successfully!');
        }

        return back()->with('error', 'Invalid OTP Code')->with('otp_sent', true);
    }

    // Admin: View Order History
    public function history() {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'You do not have admin access.');
        }

        $orders = Order::with(['user', 'items.book'])->latest()->paginate(10);
        return view('admin.orders', compact('orders'));
    }
}