<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PaymobService
{
    private $apiKey;
    private $integrationId;
    private $iframeId;
    public $hmacSecret;

    public function __construct()
    {
        $this->apiKey = config('services.paymob.api_key', 'dummy_api_key');
        $this->integrationId = config('services.paymob.integration_id', 'dummy_integration_id');
        $this->iframeId = config('services.paymob.iframe_id', 'dummy_iframe_id');
        $this->hmacSecret = config('services.paymob.hmac_secret', 'dummy_hmac');
    }

    public function getAuthToken()
    {
        $response = Http::post('https://accept.paymob.com/api/auth/tokens', [
            'api_key' => $this->apiKey
        ]);

        return $response->json('token');
    }

    public function createOrder($authToken, $amountCents, $merchantOrderId, $currency = 'EGP')
    {
        $response = Http::post('https://accept.paymob.com/api/ecommerce/orders', [
            'auth_token' => $authToken,
            'delivery_needed' => 'false',
            'amount_cents' => $amountCents,
            'currency' => $currency,
            'merchant_order_id' => $merchantOrderId,
            'items' => []
        ]);

        return $response->json('id');
    }

    public function getPaymentKey($authToken, $orderId, $amountCents, $billingData, $currency = 'EGP')
    {
        $response = Http::post('https://accept.paymob.com/api/acceptance/payment_keys', [
            'auth_token' => $authToken,
            'amount_cents' => $amountCents,
            'expiration' => 3600,
            'order_id' => $orderId,
            'billing_data' => array_merge([
                'apartment' => 'NA',
                'email' => 'NA',
                'floor' => 'NA',
                'first_name' => 'NA',
                'street' => 'NA',
                'building' => 'NA',
                'phone_number' => 'NA',
                'shipping_method' => 'NA',
                'postal_code' => 'NA',
                'city' => 'NA',
                'country' => 'NA',
                'last_name' => 'NA',
                'state' => 'NA'
            ], $billingData),
            'currency' => $currency,
            'integration_id' => $this->integrationId
        ]);

        return $response->json('token');
    }

    public function getIframeUrl($paymentKey)
    {
        return "https://accept.paymob.com/api/acceptance/iframes/{$this->iframeId}?payment_token={$paymentKey}";
    }

    public function calculateHmac($data)
    {
        $string = ($data['amount_cents'] ?? '') . 
                  ($data['created_at'] ?? '') . 
                  ($data['currency'] ?? '') . 
                  ($data['error_occured'] ?? '') . 
                  ($data['has_parent_transaction'] ?? '') . 
                  ($data['id'] ?? '') . 
                  ($data['integration_id'] ?? '') . 
                  ($data['is_3d_secure'] ?? '') . 
                  ($data['is_auth'] ?? '') . 
                  ($data['is_capture'] ?? '') . 
                  ($data['is_refunded'] ?? '') . 
                  ($data['is_standalone_payment'] ?? '') . 
                  ($data['is_voided'] ?? '') . 
                  ($data['order']['id'] ?? '') . 
                  ($data['owner'] ?? '') . 
                  ($data['pending'] ?? '') . 
                  ($data['source_data']['pan'] ?? '') . 
                  ($data['source_data']['sub_type'] ?? '') . 
                  ($data['source_data']['type'] ?? '') . 
                  ($data['success'] ?? '');

        return hash_hmac('sha512', $string, $this->hmacSecret);
    }
}
