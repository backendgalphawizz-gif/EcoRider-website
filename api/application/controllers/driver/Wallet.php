<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . 'libraries/REST_Controller.php';

/**
 * Driver Wallet API Controller
 * 
 * Handles wallet topup, balance retrieval, and transaction history
 * Supports multiple payment gateways (Paytm, PayPal)
 */
class Wallet extends REST_Controller
{
    private $min_topup_amount = 100;
    private $max_topup_amount = 50000;

    public function __construct()
    {
        parent::__construct();
        
        $this->load->database();
        $this->load->library('session');
        $this->load->model('dynamic_model');
        $this->load->model('WalletModel');
        $this->load->model('user');
        
        ini_set('upload_max_filesize', '10M');
        ini_set('post_max_size', '10M');
        ini_set('max_input_time', 300);
        ini_set('max_execution_time', 300);
    }

    /**
     * GET: Retrieve driver's current wallet balance
     * 
     * @param int $driver_id - Driver ID (from POST)
     * @return json - Wallet balance and transaction history
     */
    public function balance_get()
    {
        $driver_id = $this->get('driver_id');

        if (empty($driver_id)) {
            return $this->response(
                [
                    'status' => false,
                    'message' => 'Driver ID is required',
                    'error_code' => 'INVALID_REQUEST'
                ],
                REST_Controller::HTTP_BAD_REQUEST
            );
        }

        // Validate driver exists
        $driver = $this->WalletModel->getDriver($driver_id);
        if (!$driver) {
            return $this->response(
                [
                    'status' => false,
                    'message' => 'Driver not found',
                    'error_code' => 'DRIVER_NOT_FOUND'
                ],
                REST_Controller::HTTP_NOT_FOUND
            );
        }

        // Get wallet balance
        $wallet_data = $this->WalletModel->getWalletBalance($driver_id);

        $this->response(
            [
                'status' => true,
                'message' => 'Wallet balance retrieved successfully',
                'data' => [
                    'driver_id' => $driver_id,
                    'balance' => floatval($wallet_data['balance']),
                    'currency' => 'INR',
                    'last_updated' => $wallet_data['last_updated']
                ]
            ],
            REST_Controller::HTTP_OK
        );
    }

    /**
     * POST: Initiate wallet topup
     * 
     * @param int $driver_id - Driver ID
     * @param float $amount - Topup amount
     * @param string $payment_method - Payment method (paytm, paypal, bank_transfer)
     * @return json - Transaction details and payment gateway redirect info
     */
    public function topup_post()
    {
        $driver_id = strip_tags($this->post('driver_id'));
        $amount = floatval(strip_tags($this->post('amount')));
        $payment_method = strip_tags($this->post('payment_method') ?? 'paytm');
        $description = strip_tags($this->post('description') ?? 'Wallet Topup');

        // Validation
        $validation = $this->validateTopupRequest($driver_id, $amount);
        if ($validation['status'] === false) {
            return $this->response($validation, REST_Controller::HTTP_BAD_REQUEST);
        }

        // Check driver exists and is active
        $driver = $this->WalletModel->getDriver($driver_id);
        // print_r($driver);die;
        // if (!$driver || $driver['profile_status'] !== 'Approved') {
        //     return $this->response(
        //         [
        //             'status' => false,
        //             'message' => 'Driver not found or not approved',
        //             'error_code' => 'INVALID_DRIVER'
        //         ],
        //         REST_Controller::HTTP_NOT_FOUND
        //     );
        // }

        // Create transaction record
        $transaction = $this->WalletModel->createTransaction(
            $driver_id,
            $amount,
            'pending',
            $payment_method,
            $description
        );

        if (!$transaction) {
            return $this->response(
                [
                    'status' => false,
                    'message' => 'Failed to create transaction',
                    'error_code' => 'TRANSACTION_ERROR'
                ],
                REST_Controller::HTTP_INTERNAL_SERVER_ERROR
            );
        }

        // Generate payment gateway data based on method
        $payment_data = $this->generatePaymentData($driver_id, $amount, $transaction['payment_id'], $payment_method, $driver);
        
        if (!$payment_data) {
            return $this->response(
                [
                    'status' => false,
                    'message' => 'Invalid payment method',
                    'error_code' => 'INVALID_PAYMENT_METHOD'
                ],
                REST_Controller::HTTP_BAD_REQUEST
            );
        }

        $this->response(
            [
                'status' => true,
                'message' => 'Transaction initiated successfully',
                'data' => [
                    'payment_id' => $transaction['payment_id'],
                    'driver_id' => $driver_id,
                    'amount' => $amount,
                    'payment_method' => $payment_method,
                    'status' => 'pending',
                    'created_at' => date('Y-m-d H:i:s')
                ],
                'payment_gateway' => $payment_data
            ],
            REST_Controller::HTTP_OK
        );
    }

    /**
     * POST: Confirm wallet topup after payment
     * Called by payment gateway callback or client after payment
     * 
     * @param string $payment_id - Payment transaction ID
     * @param string $txn_id - Payment gateway transaction ID
     * @param string $status - Payment status (success, failed, pending)
     * @param string $gateway_name - Payment gateway name
     * @return json - Updated wallet balance
     */
    public function confirm_topup_post()
    {
        $payment_id = strip_tags($this->post('payment_id'));
        $txn_id = strip_tags($this->post('txn_id'));
        $status = strip_tags($this->post('status'));
        $gateway_name = strip_tags($this->post('gateway_name'));

        // Validate required fields
        if (empty($payment_id) || empty($txn_id) || empty($status) || empty($gateway_name)) {
            return $this->response(
                [
                    'status' => false,
                    'message' => 'Missing required fields: payment_id, txn_id, status, gateway_name',
                    'error_code' => 'INVALID_REQUEST'
                ],
                REST_Controller::HTTP_BAD_REQUEST
            );
        }

        // Get transaction details
        $transaction = $this->WalletModel->getTransaction($payment_id);
        if (!$transaction) {
            return $this->response(
                [
                    'status' => false,
                    'message' => 'Transaction not found',
                    'error_code' => 'TRANSACTION_NOT_FOUND'
                ],
                REST_Controller::HTTP_NOT_FOUND
            );
        }

        // Update transaction status
        $update_data = [
            'txn_id' => $txn_id,
            'status' => $status,
            'gateway_name' => $gateway_name,
            'txn_date' => date('Y-m-d H:i:s'),
        ];

        if (!$this->WalletModel->updateTransaction($payment_id, $update_data)) {
            return $this->response(
                [
                    'status' => false,
                    'message' => 'Failed to update transaction',
                    'error_code' => 'UPDATE_ERROR'
                ],
                REST_Controller::HTTP_INTERNAL_SERVER_ERROR
            );
        }

        // If payment successful, update wallet balance
        if (strtoupper($status) === 'SUCCESS' || strtoupper($status) === 'TXN_SUCCESS') {
            $updated_balance = $this->WalletModel->creditWallet(
                $transaction['driver_id'],
                $transaction['amount'],
                $txn_id,
                $payment_id,
                $gateway_name
            );

            if (!$updated_balance) {
                return $this->response(
                    [
                        'status' => false,
                        'message' => 'Failed to credit wallet',
                        'error_code' => 'CREDIT_ERROR'
                    ],
                    REST_Controller::HTTP_INTERNAL_SERVER_ERROR
                );
            }

            return $this->response(
                [
                    'status' => true,
                    'message' => 'Wallet topup successful',
                    'data' => [
                        'txn_id' => $txn_id,
                        'driver_id' => $transaction['driver_id'],
                        'amount' => $transaction['amount'],
                        'new_balance' => floatval($updated_balance),
                        'status' => 'success',
                        'gateway_name' => $gateway_name,
                        'txn_id' => $txn_id
                    ]
                ],
                REST_Controller::HTTP_OK
            );
        }

        // Payment failed
        $this->response(
            [
                'status' => false,
                'message' => 'Payment failed or pending',
                'data' => [
                    'payment_id' => $payment_id,
                    'status' => $status,
                    'gateway_name' => $gateway_name
                ]
            ],
            REST_Controller::HTTP_BAD_REQUEST
        );
    }

    /**
     * GET: Retrieve wallet transaction history
     * 
     * @param int $driver_id - Driver ID
     * @param int $limit - Records per page (default: 20)
     * @param int $offset - Pagination offset (default: 0)
     * @return json - List of transactions
     */
    public function transactions_get()
    {
        $driver_id = $this->get('driver_id');
        $limit = intval($this->get('limit') ?? 20);
        $offset = intval($this->get('offset') ?? 0);

        if (empty($driver_id)) {
            return $this->response(
                [
                    'status' => false,
                    'message' => 'Driver ID is required',
                    'error_code' => 'INVALID_REQUEST'
                ],
                REST_Controller::HTTP_BAD_REQUEST
            );
        }

        // Validate driver exists
        $driver = $this->WalletModel->getDriver($driver_id);
        if (!$driver) {
            return $this->response(
                [
                    'status' => false,
                    'message' => 'Driver not found',
                    'error_code' => 'DRIVER_NOT_FOUND'
                ],
                REST_Controller::HTTP_NOT_FOUND
            );
        }

        // Get transactions
        $transactions = $this->WalletModel->getTransactionHistory($driver_id, $limit, $offset);
        $total = $this->WalletModel->getTransactionCount($driver_id);

        if (empty($transactions)) {
            return $this->response(
                [
                    'status' => true,
                    'message' => 'No transactions found',
                    'data' => [],
                    'pagination' => [
                        'total' => 0,
                        'limit' => $limit,
                        'offset' => $offset
                    ]
                ],
                REST_Controller::HTTP_OK
            );
        }

        $this->response(
            [
                'status' => true,
                'message' => 'Transaction history retrieved successfully',
                'data' => $transactions,
                'pagination' => [
                    'total' => $total,
                    'limit' => $limit,
                    'offset' => $offset
                ]
            ],
            REST_Controller::HTTP_OK
        );
    }

    /**
     * GET: Get minimum and maximum topup amounts
     * 
     * @return json - Amount limits
     */
    public function limits_get()
    {
        $settings = $this->dynamic_model->getdatafromtable('settings');

        $this->response(
            [
                'status' => true,
                'message' => 'Topup limits retrieved',
                'data' => [
                    'minimum_amount' => $this->min_topup_amount,
                    'maximum_amount' => $this->max_topup_amount,
                    'currency' => 'INR'
                ]
            ],
            REST_Controller::HTTP_OK
        );
    }

    /**
     * Private Methods
     */

    /**
     * Validate topup request
     */
    private function validateTopupRequest($driver_id, $amount)
    {
        if (empty($driver_id)) {
            return [
                'status' => false,
                'message' => 'Driver ID is required',
                'error_code' => 'MISSING_DRIVER_ID'
            ];
        }

        if (empty($amount) || !is_numeric($amount) || $amount <= 0) {
            return [
                'status' => false,
                'message' => 'Valid amount is required',
                'error_code' => 'INVALID_AMOUNT'
            ];
        }

        if ($amount < $this->min_topup_amount) {
            return [
                'status' => false,
                'message' => "Minimum topup amount is ₹{$this->min_topup_amount}",
                'error_code' => 'AMOUNT_TOO_LOW'
            ];
        }

        if ($amount > $this->max_topup_amount) {
            return [
                'status' => false,
                'message' => "Maximum topup amount is ₹{$this->max_topup_amount}",
                'error_code' => 'AMOUNT_TOO_HIGH'
            ];
        }

        return ['status' => true];
    }

    /**
     * Generate payment data for payment gateway
     */
    private function generatePaymentData($driver_id, $amount, $payment_id, $payment_method, $driver)
    {
        $payment_method = strtoupper($payment_method);

        switch ($payment_method) {
            case 'PAYTM':
                return $this->generatePaytmData($driver_id, $amount, $payment_id, $driver);
            
            case 'PAYPAL':
                return $this->generatePaypalData($driver_id, $amount, $payment_id);
            
            case 'BANK_TRANSFER':
            case 'MANUAL':
                return $this->generateBankTransferData($driver_id, $amount, $payment_id);
            
            default:
                return null;
        }
    }

    /**
     * Generate Paytm payment data
     */
    private function generatePaytmData($driver_id, $amount, $payment_id, $driver)
    {
        $paytm_config = [
            'merchant_key' => 'YOUR_PAYTM_MERCHANT_KEY',  // Set from environment
            'merchant_id' => 'YOUR_PAYTM_MERCHANT_ID',    // Set from environment
            'website' => 'YOUR_WEBSITE',
            'industry_type' => 'Goods',
            'transaction_url' => 'https://securegw.paytm.in/order/process'
        ];

        return [
            'method' => 'PAYTM',
            'merchant_id' => $paytm_config['merchant_id'],
            'transaction_id' => $payment_id,
            'amount' => $amount,
            'customer_id' => $driver_id,
            'customer_email' => $driver['email'],
            'customer_phone' => $driver['phone'],
            'description' => 'Wallet Topup',
            'redirect_url' => site_url('api/driver/wallet/paytm_callback')
        ];
    }

    /**
     * Generate PayPal payment data
     */
    private function generatePaypalData($driver_id, $amount, $payment_id)
    {
        return [
            'method' => 'PAYPAL',
            'transaction_id' => $payment_id,
            'amount' => $amount,
            'customer_id' => $driver_id,
            'description' => 'Wallet Topup',
            'redirect_url' => site_url('api/driver/wallet/paypal_callback')
        ];
    }

    /**
     * Generate Bank Transfer data
     */
    private function generateBankTransferData($driver_id, $amount, $payment_id)
    {
        $bank_settings = $this->dynamic_model->getdatafromtable('settings');
        
        return [
            'method' => 'BANK_TRANSFER',
            'transaction_id' => $payment_id,
            'amount' => $amount,
            'customer_id' => $driver_id,
            'bank_details' => [
                'account_holder' => $bank_settings[0]['account_holder'] ?? 'EcoRider',
                'account_number' => $bank_settings[0]['account_number'] ?? '',
                'ifsc_code' => $bank_settings[0]['ifsc_code'] ?? '',
                'bank_name' => $bank_settings[0]['bank_name'] ?? ''
            ],
            'reference_id' => $payment_id,
            'note' => "Please transfer ₹$amount with reference: $payment_id"
        ];
    }
}
