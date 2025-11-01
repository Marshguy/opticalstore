<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\EsewaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class EsewaController extends Controller
{
    private $esewaService;

    public function __construct(EsewaService $esewaService)
    {
        $this->esewaService = $esewaService;
    }

    /**
     * Initiate eSewa payment
     */
    public function payment(Request $request, $order_number)
    {
        Log::info('eSewa payment initiated', ['order_number' => $order_number]);
        
        $order = Order::where('order_number', $order_number)
                     ->where('user_id', Auth::id())
                     ->first();

        if (!$order) {
            Log::error('Order not found for eSewa payment', ['order_number' => $order_number, 'user_id' => Auth::id()]);
            return redirect()->route('home')->with('error', 'Order not found.');
        }

        if ($order->payment_status !== 'pending') {
            Log::error('Order payment already processed', ['order_number' => $order_number, 'payment_status' => $order->payment_status]);
            return redirect()->route('home')->with('error', 'Order payment already processed.');
        }

        try {
            // Generate eSewa payment form
            $paymentForm = $this->esewaService->getPaymentForm($order);
            
            Log::info('eSewa payment form generated successfully', ['order_number' => $order_number]);
            
            return view('esewa.payment', compact('paymentForm', 'order'));
            
        } catch (\Exception $e) {
            Log::error('eSewa payment form generation failed', [
                'order_number' => $order_number,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('home')->with('error', 'Payment processing failed. Please try again.');
        }
    }

    /**
     * Handle successful payment response from eSewa
     */
    public function success(Request $request)
    {
        Log::info('eSewa success callback received', [
            'all_params' => $request->all(),
            'query_params' => $request->query(),
            'method' => $request->method()
        ]);

        try {
            // Verify payment
            $verificationResult = $this->esewaService->verifyPayment($request->all());
            
            Log::info('eSewa verification result', $verificationResult);
            
            if ($verificationResult['success']) {
                // Extract order number from transaction_uuid
                $transactionUuid = $verificationResult['transaction_uuid'];
                
                $orderNumber = $transactionUuid;
                if (strpos($transactionUuid, '-') !== false) {
                    $parts = explode('-', $transactionUuid);
                    if (count($parts) >= 4) {
                        $orderNumber = $parts[0] . '-' . $parts[1] . '-' . $parts[2];
                    } else {
                        $orderNumber = $transactionUuid;
                    }
                }
                
                Log::info('eSewa extracting order number', [
                    'transaction_uuid' => $transactionUuid,
                    'order_number' => $orderNumber,
                    'parts' => explode('-', $transactionUuid)
                ]);
                
                // Find and update order
                $order = Order::where('order_number', $orderNumber)->first();
                
                if ($order) {
                    $order->update([
                        'payment_status' => 'paid',
                        'status' => 'confirmed',
                        'notes' => ($order->notes ? $order->notes . ' | ' : '') . 
                                  'Payment completed via eSewa. Transaction Code: ' . $verificationResult['transaction_code']
                    ]);

                    Log::info('Order payment confirmed', [
                        'order_number' => $orderNumber,
                        'transaction_code' => $verificationResult['transaction_code'],
                        'order_id' => $order->id
                    ]);

                    return redirect()->route('home')->with('success', 
                        'Payment successful! Your order ' . $order->order_number . ' has been confirmed. Transaction Code: ' . $verificationResult['transaction_code']
                    );
                } else {
                    Log::error('Order not found for payment confirmation', [
                        'order_number' => $orderNumber,
                        'transaction_uuid' => $transactionUuid
                    ]);
                    
                    return redirect()->route('home')->with('error', 
                        'Payment was successful but order not found. Please contact support with Transaction Code: ' . $verificationResult['transaction_code']
                    );
                }
            }

            Log::error('eSewa payment verification failed', $verificationResult);
            
            return redirect()->route('home')->with('error', 
                'Payment verification failed. Please contact support if amount was deducted.'
            );
            
        } catch (\Exception $e) {
            Log::error('eSewa success callback error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('home')->with('error', 
                'Payment processing error. Please contact support.'
            );
        }
    }

    /**
     * Handle failed payment response from eSewa
     */
    public function failure(Request $request)
    {
        Log::info('eSewa failure callback received', $request->all());

        return redirect()->route('home')->with('error', 
            'Payment was cancelled or failed. You can try again or choose Cash on Delivery.'
        );
    }
}
