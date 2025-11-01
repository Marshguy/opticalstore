<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EsewaService
{
    private $productCode;
    private $secretKey;
    private $baseUrl;

    public function __construct()
    {
        // eSewa Test API credentials (new v2 API)
        $this->productCode = 'EPAYTEST';
        $this->secretKey = '8gBm/:&EnhH.1/q';
        $this->baseUrl = 'https://rc-epay.esewa.com.np/api/epay/main/v2/form';
    }

    /**
     * Generate HMAC SHA256 signature
     */
    private function generateSignature($data)
    {
        return base64_encode(hash_hmac('sha256', $data, $this->secretKey, true));
    }

    /**
     * Generate eSewa payment parameters
     */
    public function generatePaymentParams(Order $order)
    {
        $amount = $order->total_amount - $order->shipping_amount - $order->tax_amount;
        $taxAmount = $order->tax_amount;
        $productServiceCharge = 0;
        $productDeliveryCharge = $order->shipping_amount;
        $totalAmount = $order->total_amount;
        
        // Generate unique transaction UUID
        $transactionUuid = $order->order_number . '-' . time();

        // Parameters for signature generation (must be in exact order)
        $signedFieldNames = 'total_amount,transaction_uuid,product_code';
        $signatureData = "total_amount={$totalAmount},transaction_uuid={$transactionUuid},product_code={$this->productCode}";
        
        // Generate signature
        $signature = $this->generateSignature($signatureData);

        $params = [
            'amount' => $amount,
            'tax_amount' => $taxAmount,
            'total_amount' => $totalAmount,
            'transaction_uuid' => $transactionUuid,
            'product_code' => $this->productCode,
            'product_service_charge' => $productServiceCharge,
            'product_delivery_charge' => $productDeliveryCharge,
            'success_url' => route('esewa.success'),
            'failure_url' => route('esewa.failure'),
            'signed_field_names' => $signedFieldNames,
            'signature' => $signature,
        ];

        return $params;
    }

    /**
     * Verify eSewa payment response
     */
    public function verifyPayment($responseData)
    {
        try {
            Log::info('eSewa verification started', ['responseData' => $responseData]);
            
            // Handle different response formats
            $decodedData = null;
            
            if (isset($responseData['data'])) {
                // Base64 encoded response
                $decodedData = json_decode(base64_decode($responseData['data']), true);
                Log::info('eSewa decoded base64 data', ['decodedData' => $decodedData]);
            } elseif (isset($responseData['oid'])) {
                // Direct URL parameters (eSewa success callback format)
                $decodedData = $responseData;
                Log::info('eSewa direct URL parameters', ['decodedData' => $decodedData]);
            } else {
                Log::error('eSewa verification: No valid response data format found');
                return ['success' => false, 'message' => 'Invalid response data format'];
            }
            
            if (!$decodedData) {
                Log::error('eSewa verification: Failed to decode response data');
                return ['success' => false, 'message' => 'Invalid response data'];
            }

            // For direct URL parameters, we need to verify using transaction status API
            if (isset($decodedData['oid'])) {
                // Extract transaction details
                $transactionUuid = $decodedData['oid'] ?? '';
                $totalAmount = $decodedData['amt'] ?? '';
                
                Log::info('eSewa verification: Using transaction status API', [
                    'transaction_uuid' => $transactionUuid,
                    'total_amount' => $totalAmount
                ]);
                
                // Verify using transaction status API
                $statusResult = $this->checkTransactionStatus($transactionUuid, $totalAmount);
                
                if ($statusResult && isset($statusResult['status']) && $statusResult['status'] === 'COMPLETE') {
                    Log::info('eSewa verification: Transaction verified successfully', $statusResult);
                    
                    return [
                        'success' => true,
                        'transaction_code' => $statusResult['transaction_code'] ?? $decodedData['refId'] ?? '',
                        'transaction_uuid' => $transactionUuid,
                        'total_amount' => $totalAmount,
                        'status' => 'COMPLETE'
                    ];
                } else {
                    Log::error('eSewa verification: Transaction status check failed', $statusResult);
                    return ['success' => false, 'message' => 'Transaction verification failed'];
                }
            }

            // For base64 encoded response, verify signature
            $receivedSignature = $decodedData['signature'] ?? '';
            $signedFieldNames = $decodedData['signed_field_names'] ?? '';
            
            if ($receivedSignature && $signedFieldNames) {
                // Generate verification signature
                $verificationData = '';
                $fields = explode(',', $signedFieldNames);
                foreach ($fields as $field) {
                    if (isset($decodedData[$field])) {
                        $verificationData .= $field . '=' . $decodedData[$field] . ',';
                    }
                }
                $verificationData = rtrim($verificationData, ',');
                
                $expectedSignature = $this->generateSignature($verificationData);

                if ($receivedSignature !== $expectedSignature) {
                    Log::error('eSewa verification: Signature mismatch', [
                        'received' => $receivedSignature,
                        'expected' => $expectedSignature,
                        'data' => $verificationData
                    ]);
                    return ['success' => false, 'message' => 'Invalid signature'];
                }
            }

            // Check if transaction is complete
            if ($decodedData['status'] === 'COMPLETE') {
                Log::info('eSewa verification: Payment completed successfully', $decodedData);
                
                return [
                    'success' => true,
                    'transaction_code' => $decodedData['transaction_code'],
                    'transaction_uuid' => $decodedData['transaction_uuid'],
                    'total_amount' => $decodedData['total_amount'],
                    'status' => $decodedData['status']
                ];
            }

            Log::error('eSewa verification: Payment not completed', ['status' => $decodedData['status'] ?? 'unknown']);
            return ['success' => false, 'message' => 'Payment not completed'];
            
        } catch (\Exception $e) {
            Log::error('eSewa verification error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return ['success' => false, 'message' => 'Payment verification error'];
        }
    }

    /**
     * Get eSewa payment form HTML
     */
    public function getPaymentForm(Order $order)
    {
        $params = $this->generatePaymentParams($order);

        $form = '<form id="esewa-form" action="' . $this->baseUrl . '" method="POST">';
        
        foreach ($params as $key => $value) {
            $form .= '<input type="hidden" name="' . $key . '" value="' . $value . '">';
        }
        
        $form .= '</form>';

        return $form;
    }

    /**
     * Check transaction status
     */
    public function checkTransactionStatus($transactionUuid, $totalAmount)
    {
        $url = 'https://rc-epay.esewa.com.np/api/epay/transaction/status/';
        
        $params = [
            'product_code' => $this->productCode,
            'total_amount' => $totalAmount,
            'transaction_uuid' => $transactionUuid,
        ];

        try {
            Log::info('eSewa transaction status check', ['url' => $url, 'params' => $params]);
            
            $response = Http::get($url, $params);
            
            Log::info('eSewa transaction status response', [
                'status' => $response->status(),
                'body' => $response->body(),
                'json' => $response->json()
            ]);
            
            if ($response->successful()) {
                $result = $response->json();
                
                // Handle different response formats
                if (isset($result['status'])) {
                    return $result;
                } elseif (isset($result['transaction_details'])) {
                    return $result['transaction_details'];
                } else {
                    return $result;
                }
            }
            
            Log::error('eSewa transaction status check failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);
            
            return ['success' => false, 'message' => 'Status check failed'];
            
        } catch (\Exception $e) {
            Log::error('eSewa status check error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return ['success' => false, 'message' => 'Status check error'];
        }
    }
}
