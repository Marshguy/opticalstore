<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    /**
     * Direct checkout for buy now functionality.
     */
    public function direct(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);
        
        // Check stock
        if ($product->stock_quantity < $request->quantity) {
            return back()->with('error', 'Insufficient stock available.');
        }

        // Store direct checkout data in session
        Session::put('direct_checkout', [
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'total' => $product->price * $request->quantity
        ]);

        return redirect()->route('checkout.index');
    }

    /**
     * Display the checkout page.
     */
    public function index()
    {
        $user = Auth::user();
        $checkoutItems = [];
        $total = 0;

        // Check if it's a direct checkout
        if (Session::has('direct_checkout')) {
            $directData = Session::get('direct_checkout');
            $product = Product::find($directData['product_id']);
            
            if ($product) {
                $checkoutItems[] = [
                    'product' => $product,
                    'quantity' => $directData['quantity'],
                    'subtotal' => $product->price * $directData['quantity']
                ];
                $total = $directData['total'];
            }
        } else {
            // Regular cart checkout
            $cart = Session::get('cart', []);
            
            foreach ($cart as $id => $details) {
                $product = Product::find($id);
                if ($product) {
                    $checkoutItems[] = [
                        'product' => $product,
                        'quantity' => $details['quantity'],
                        'subtotal' => $product->price * $details['quantity']
                    ];
                    $total += $product->price * $details['quantity'];
                }
            }
        }

        if (empty($checkoutItems)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('checkout', compact('checkoutItems', 'total', 'user'));
    }

    /**
     * Process the checkout and create order.
     */
    public function process(Request $request)
    {
        try {
            $request->validate([
                'billing_name' => 'required|string|max:255',
                'billing_email' => 'required|email',
                'billing_phone' => 'required|string|max:20',
                'billing_address' => 'required|string',
                'billing_city' => 'required|string|max:100',
                'billing_state' => 'required|string|max:100',
                'billing_zip' => 'required|string|max:10',
                'payment_method' => 'required|in:cod,esewa'
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('error', 'Please fix the form errors and try again.');
        }

        $checkoutItems = [];
        $total = 0;

        // Get checkout items
        if (Session::has('direct_checkout')) {
            $directData = Session::get('direct_checkout');
            $product = Product::find($directData['product_id']);
            
            if ($product) {
                $checkoutItems[] = [
                    'product' => $product,
                    'quantity' => $directData['quantity'],
                    'subtotal' => $product->price * $directData['quantity']
                ];
                $total = $directData['total'];
            }
        } else {
            $cart = Session::get('cart', []);
            
            foreach ($cart as $id => $details) {
                $product = Product::find($id);
                if ($product) {
                    $checkoutItems[] = [
                        'product' => $product,
                        'quantity' => $details['quantity'],
                        'subtotal' => $product->price * $details['quantity']
                    ];
                    $total += $product->price * $details['quantity'];
                }
            }
        }

        if (empty($checkoutItems)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Calculate shipping and taxes
        $shippingAmount = $total >= 5000 ? 0 : 99; // Free shipping over Rs. 5000, otherwise Rs. 99
        $taxAmount = 0; // No tax for now
        $finalTotal = $total + $shippingAmount + $taxAmount;

        try {
            DB::beginTransaction();

            // Create order
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => Auth::id(),
                'status' => 'pending',
                'total_amount' => $finalTotal,
                'shipping_amount' => $shippingAmount,
                'tax_amount' => $taxAmount,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'cod' ? 'pending' : 'pending',
                'billing_name' => $request->billing_name,
                'billing_email' => $request->billing_email,
                'billing_phone' => $request->billing_phone,
                'billing_address' => $request->billing_address,
                'billing_city' => $request->billing_city,
                'billing_state' => $request->billing_state,
                'billing_zip' => $request->billing_zip,
                'notes' => $request->notes ?? null,
            ]);

            // Create order items and update product stock
            foreach ($checkoutItems as $item) {
                $product = $item['product'];
                
                // Check stock again before creating order item
                if ($product->stock_quantity < $item['quantity']) {
                    DB::rollBack();
                    return redirect()->back()->with('error', "Insufficient stock for {$product->name}. Only {$product->stock_quantity} available.");
                }

                // Create order item
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'total' => $item['subtotal']
                ]);

                // Update product stock
                $product->decrement('stock_quantity', $item['quantity']);
            }

            DB::commit();

            // Clear cart/direct checkout session
            if (Session::has('direct_checkout')) {
                Session::forget('direct_checkout');
            } else {
                Session::forget('cart');
            }

            // Handle payment method
            if ($request->payment_method === 'esewa') {
                // Generate eSewa payment form and redirect directly
                $esewaService = new \App\Services\EsewaService();
                $paymentParams = $esewaService->generatePaymentParams($order);
                
                // Return view with auto-submit form
                return view('esewa.redirect', compact('paymentParams', 'order'));
                
            } else {
                // COD - Redirect to home page with success message
                return redirect()->route('home')
                    ->with('success', 'Your order has been placed successfully! Order Number: ' . $order->order_number . '. We will contact you soon for further details.');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Something went wrong. Please try again. Error: ' . $e->getMessage());
        }
    }
}
