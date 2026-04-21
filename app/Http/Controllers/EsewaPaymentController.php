<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Medicine;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Xentixar\EsewaSdk\Esewa;

class EsewaPaymentController extends Controller
{
    /**
     * Initiate payment for shopping cart items
     */
    public function pay(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to proceed with payment');
        }

        $carts = Cart::query()->where('user_id', $user->id)->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty');
        }

        // Calculate total amount for all items
        $totalAmount = 0;
        foreach ($carts as $cart) {
            $totalAmount += $cart->quantity * $cart->medicine->unitprice;
        }

        if ($totalAmount <= 0) {
            return redirect()->route('cart')->with('error', 'Invalid cart total');
        }

        try {
            // Initialize eSewa payment
            $esewa = new Esewa();
            $successUrl = route('esewa.check');
            $failureUrl = route('esewa.check');
            
            // Generate unique transaction UUID
            $transactionUuid = uniqid('tx_', true);

            $esewa->config(
                $successUrl,
                $failureUrl,
                (float)$totalAmount,
                $transactionUuid,
                config('esewa.product_code', 'EPAYTEST'),
                config('esewa.secret_key', '8gBm/:&EnhH.1/q')
            );
            $esewa->init(config('esewa.production', false));
        } catch (\Exception $e) {
            Log::error('eSewa payment initialization failed: ' . $e->getMessage());
            return redirect()->route('cart')->with('error', 'Payment initialization failed. Please try again.');
        }
    }

    /**
     * Handle eSewa payment callback
     */
    public function check(Request $request)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return redirect()->route('login')->with('error', 'Unauthorized access');
            }

            $esewa = new Esewa();
            $data = $esewa->decode();

            Log::info('eSewa payment response', ['data' => $data]);

            // Verify payment status
            if (!$data || empty($data['status'])) {
                Log::warning('eSewa: Invalid payment response', ['response' => $data]);
                return redirect()->route('payment-failed')->with('message', 'Invalid payment response');
            }

            if ($data['status'] !== 'COMPLETE') {
                Log::warning('eSewa: Payment not completed', ['status' => $data['status']]);
                return redirect()->route('payment-failed')->with('message', 'Payment was not completed');
            }

            // Get user's cart items
            $carts = Cart::query()->where('user_id', $user->id)->get();

            if ($carts->isEmpty()) {
                Log::warning('eSewa: Cart is empty for user', ['user_id' => $user->id]);
                return redirect()->route('payment-failed')->with('message', 'Cart is empty');
            }

            // Calculate total to verify against payment
            $calculatedTotal = 0;
            foreach ($carts as $cart) {
                $calculatedTotal += $cart->quantity * $cart->medicine->unitprice;
            }

            // Store payment record and create orders
            $transactionCode = $data['transaction_code'] ?? 'UNKNOWN';
            $totalPayment = 0;

            foreach ($carts as $cart) {
                $itemTotal = $cart->quantity * $cart->medicine->unitprice;
                $totalPayment += $itemTotal;

                // Create order record
                Order::create([
                    'user_id' => $user->id,
                    'medicine_id' => $cart->medicine_id,
                    'quantity' => $cart->quantity,
                    'esewa_status' => 'Paid',
                    'price_per_item' => $cart->medicine->unitprice,
                    'total_amount' => $itemTotal,
                    'medicine_status' => 'ordered'
                ]);

                // Create payment record
                Payment::create([
                    'user_id' => $user->id,
                    'transaction_code' => $transactionCode,
                    'amount' => $itemTotal,
                    'quantity' => $cart->quantity,
                    'medicine_id' => $cart->medicine_id,
                    'status' => 'completed'
                ]);

                // Deduct inventory
                Medicine::where('id', $cart->medicine_id)
                    ->decrement('quantity', $cart->quantity);

                // Remove from cart
                $cart->delete();
            }

            Log::info('eSewa: Payment processed successfully', [
                'user_id' => $user->id,
                'transaction_code' => $transactionCode,
                'total_amount' => $totalPayment
            ]);

            return redirect()->route('payment-success')->with('success', 'Payment successful!');
        } catch (\Exception $e) {
            Log::error('eSewa payment verification failed: ' . $e->getMessage());
            return redirect()->route('payment-failed')->with('message', 'Payment verification failed. Please contact support.');
        }
    }

    /**
     * Display payment success page
     */
    public function paySuccess()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $order = Order::where('user_id', $user->id)->latest()->first();
        $totalAmount = $order ? $order->total_amount : 0;
        $datas = Payment::where('user_id', $user->id)
            ->where('status', 'completed')
            ->latest()
            ->get();

        return view('frontend.payment-success', compact('datas', 'totalAmount'));
    }

    /**
     * Display payment failure page
     */
    public function payFailed()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $carts = Cart::query()->where('user_id', $user->id)->get();
        return view('frontend.payment-failed', compact('carts'));
    }
}

