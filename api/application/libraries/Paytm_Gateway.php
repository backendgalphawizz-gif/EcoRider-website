<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

/**
 * Paytm Payment Gateway Integration
 * 
 * Handles Paytm payment processing, checksum generation, and transaction verification
 */
class Paytm_Gateway
{
    private $merchant_key;
    private $merchant_id;
    private $industry_type = 'Goods';
    private $channel_id = 'WEB';
    private $website;
    private $transaction_url = 'https://securegw.paytm.in/order/process';
    private $verify_url = 'https://securegw.paytm.in/order/status';

    public function __construct($merchant_id = '', $merchant_key = '', $website = '')
    {
        $this->merchant_id = $merchant_id ?: getenv('PAYTM_MERCHANT_ID');
        $this->merchant_key = $merchant_key ?: getenv('PAYTM_MERCHANT_KEY');
        $this->website = $website ?: getenv('PAYTM_WEBSITE');
    }

    /**
     * Generate Paytm form data
     * 
     * @param array $params - Transaction parameters
     * @return array
     */
    public function generatePaymentForm($params)
    {
        $param_array = [
            'MERC_UNQ_REF' => $params['reference_id'] ?? '',
            'ORDER_ID' => $params['order_id'] ?? '',
            'CUST_ID' => $params['customer_id'] ?? '',
            'TXN_AMOUNT' => $params['amount'] ?? '0',
            'CALLBACK_URL' => $params['callback_url'] ?? '',
            'INDUSTRY_TYPE_ID' => $this->industry_type,
            'CHANNEL_ID' => $this->channel_id,
            'WEBSITE' => $this->website
        ];

        $checksum = $this->generateChecksum($param_array);

        return [
            'url' => $this->transaction_url,
            'params' => $param_array,
            'checksum' => $checksum
        ];
    }

    /**
     * Generate checksum for Paytm security
     * 
     * @param array $params - Parameters to checksum
     * @return string
     */
    public function generateChecksum($params)
    {
        ksort($params);

        $str = '';
        foreach ($params as $key => $value) {
            $str .= $value . '|';
        }

        return hash_hmac('sha256', $str, $this->merchant_key, false);
    }

    /**
     * Verify checksum from Paytm response
     * 
     * @param array $params - Response parameters from Paytm
     * @return bool
     */
    public function verifyChecksum($params)
    {
        $received_checksum = $params['CHECKSUMHASH'] ?? '';
        unset($params['CHECKSUMHASH']);

        $calculated_checksum = $this->generateChecksum($params);

        return $received_checksum === $calculated_checksum;
    }

    /**
     * Verify transaction with Paytm server
     * 
     * @param string $merchant_id
     * @param string $order_id
     * @return array|false
     */
    public function verifyTransaction($order_id)
    {
        $params = [
            'MID' => $this->merchant_id,
            'ORDER_ID' => $order_id
        ];

        $checksum = $this->generateChecksum($params);
        $params['CHECKSUMHASH'] = $checksum;

        $response = $this->sendVerificationRequest($this->verify_url, $params);

        if ($response && isset($response['STATUS'])) {
            return $response;
        }

        return false;
    }

    /**
     * Send HTTPS request to Paytm server
     * 
     * @param string $url
     * @param array $params
     * @return array|false
     */
    private function sendVerificationRequest($url, $params)
    {
        $param_string = json_encode($params);

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_REQUEST_TARGET => true,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $param_string,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Content-Length: ' . strlen($param_string)
            ],
            CURLOPT_TIMEOUT => 30
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        if ($response) {
            return json_decode($response, true);
        }

        return false;
    }

    /**
     * Parse Paytm callback response
     * 
     * @param array $post_data - POST data from Paytm callback
     * @return array
     */
    public function parseCallbackResponse($post_data)
    {
        return [
            'order_id' => $post_data['ORDERID'] ?? '',
            'transaction_id' => $post_data['TXNID'] ?? '',
            'amount' => $post_data['TXNAMOUNT'] ?? '0',
            'status' => $post_data['STATUS'] ?? '',
            'response_code' => $post_data['RESPCODE'] ?? '',
            'response_message' => $post_data['RESPMSG'] ?? '',
            'bank_name' => $post_data['BANKNAME'] ?? '',
            'bank_transaction_id' => $post_data['BANKTXNID'] ?? '',
            'payment_mode' => $post_data['PAYMENTMODE'] ?? '',
            'merchant_id' => $post_data['MID'] ?? '',
            'checksumhash' => $post_data['CHECKSUMHASH'] ?? ''
        ];
    }

    /**
     * Generate order ID for transaction
     * 
     * @param int $driver_id
     * @return string
     */
    public static function generateOrderId($driver_id)
    {
        return 'WALLET_' . date('YmdHis') . '_' . $driver_id;
    }

    /**
     * Check if transaction is successful
     * 
     * @param array $response
     * @return bool
     */
    public function isSuccessful($response)
    {
        $success_statuses = ['TXN_SUCCESS', 'SUCCESS'];
        return in_array($response['status'] ?? '', $success_statuses);
    }

    /**
     * Get merchant details
     * 
     * @return array
     */
    public function getMerchantDetails()
    {
        return [
            'merchant_id' => $this->merchant_id,
            'website' => $this->website,
            'industry_type' => $this->industry_type,
            'channel_id' => $this->channel_id
        ];
    }
}
