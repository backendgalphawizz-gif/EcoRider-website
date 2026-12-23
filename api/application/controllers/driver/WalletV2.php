<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

// Load the Rest Controller library
require APPPATH . 'libraries/REST_Controller.php';

/**
 * Driver Wallet API Controller - Simplified
 * 
 * Single unified endpoint to process payment status after Razorpay/payment gateway completes
 * Captures payment success/failure and updates wallet accordingly
 */
class WalletV2 extends REST_Controller
{
    private $min_topup_amount = 100;
    private $max_topup_amount = 50000;

    public function __construct()
    {
        parent::__construct();
        
        $this->load->database();
        $this->load->model('WalletModel');
        
        ini_set('upload_max_filesize', '10M');
        ini_set('post_max_size', '10M');
        ini_set('max_input_time', 300);
        ini_set('max_execution_time', 300);
    }

    /**
     * POST: Single unified endpoint to process payment status
     * 
     * Call this after Razorpay/payment gateway completes payment
     * Handles both success and failure cases
     * 
     * Required Parameters:
     * @param int $driver_id - Driver ID (required)
     * @param float $amount - Payment amount (required)
     * @param string $payment_status - 'success' or 'failed' (required)
     * @param string $razorpay_payment_id - Razorpay payment ID (required)
     * 
     * Optional Parameters:
     * @param string $razorpay_order_id - Razorpay order ID
     * @param string $signature - Razorpay signature for verification
     * @param string $error_message - Error message if failed
     * @param string $error_code - Error code if failed
     * 
     * @return json - Wallet updated status and new balance
     */
    public function capture_payment_post()
    {
        // 1. Get and sanitize input
        $driver_id = intval(strip_tags($this->post('driver_id')));
        $amount = floatval(strip_tags($this->post('amount')));
        $payment_status = trim(strip_tags($this->post('payment_status')));
        $razorpay_payment_id = strip_tags($this->post('payment_id'));
        $error_message = strip_tags($this->post('error_message') ?? '');
        $error_code = strip_tags($this->post('error_code') ?? '');

        // 2. Validate required parameters
        // $validation = $this->validatePaymentRequest($driver_id, $amount, $payment_status, $razorpay_payment_id);
        // if (!$validation['valid']) {
        //     return $this->response(
        //         [
        //             'status' => false,
        //             'message' => $validation['message'],
        //             'error_code' => $validation['error_code']
        //         ],
        //         REST_Controller::HTTP_BAD_REQUEST
        //     );
        // }

        // 3. Verify driver exists and is approved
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

        // if ($driver['profile_status'] !== 'Approved') {
        //     return $this->response(
        //         [
        //             'status' => false,
        //             'message' => 'Driver account is not approved',
        //             'error_code' => 'DRIVER_NOT_APPROVED'
        //         ],
        //         REST_Controller::HTTP_FORBIDDEN
        //     );
        // }

        // Get current balance before transaction
        $previous_balance = round(floatval($driver['wallet_amount']), 2);

        // 4. If payment successful, FIRST record transaction, THEN credit wallet
        if (strtolower($payment_status) === 'success') {
            // Record transaction in database
            $transaction_result = $this->WalletModel->recordTransaction(
                $driver_id,
                $amount,
                strtolower($payment_status),
                $razorpay_payment_id,
                $error_message,
            );

            if (!$transaction_result['success']) {
                return $this->response(
                    [
                        'status' => false,
                        'message' => 'Failed to record transaction',
                        'error_code' => 'TRANSACTION_RECORD_FAILED'
                    ],
                    REST_Controller::HTTP_INTERNAL_SERVER_ERROR
                );
            }

            // Credit wallet
            $credit_result = $this->WalletModel->creditWallet(
                $driver_id,
                $amount,
                $razorpay_payment_id
            );

            if ($credit_result['success']) {
                $updated_driver = $this->WalletModel->getDriver($driver_id);
                $new_balance = round(floatval($updated_driver['wallet_amount']), 2);
                $was_negative = $previous_balance < 0;
                $now_positive = $new_balance >= 0;
                
                return $this->response(
                    [
                        'status' => true,
                        'message' => 'Payment successful - Wallet credited',
                        'data' => [
                            'driver_id' => $driver_id,
                            'payment_id' => $razorpay_payment_id,
                            'topup_amount' => round(floatval($amount), 2),
                            'previous_balance' => $previous_balance,
                            'new_balance' => $new_balance,
                            'balance_increase' => round($new_balance - $previous_balance, 2),
                            'payment_status' => 'success',
                            'currency' => 'INR',
                            'timestamp' => date('Y-m-d H:i:s'),
                            'balance_status' => [
                                'was_negative' => $was_negative,
                                'now_positive' => $now_positive,
                                'recovered_from_negative' => $was_negative && $now_positive
                            ]
                        ]
                    ],
                    REST_Controller::HTTP_OK
                );
            } else {
                log_message('error', "Wallet credit failed for driver $driver_id, payment $razorpay_payment_id");
                
                return $this->response(
                    [
                        'status' => false,
                        'message' => 'Payment successful but wallet credit failed. Support will process manually.',
                        'error_code' => 'WALLET_CREDIT_FAILED',
                        'data' => [
                            'driver_id' => $driver_id,
                            'payment_id' => $razorpay_payment_id,
                            'requested_amount' => round(floatval($amount), 2),
                            'previous_balance' => $previous_balance,
                            'payment_status' => 'success',
                            'transaction_recorded' => true,
                            'credit_failed' => true,
                            'note' => 'Transaction recorded but wallet credit failed. Contact support.',
                            'timestamp' => date('Y-m-d H:i:s')
                        ]
                    ],
                    REST_Controller::HTTP_INTERNAL_SERVER_ERROR
                );
            }
        } else {
            return $this->response(
                [
                    'status' => false,
                    'message' => 'Payment failed - Wallet not updated',
                    'data' => [
                        'driver_id' => $driver_id,
                        'payment_id' => $razorpay_payment_id,
                        'requested_amount' => round(floatval($amount), 2),
                        'current_balance' => $previous_balance,
                        'payment_status' => 'failed',
                        'error_message' => $error_message,
                        'error_code' => $error_code,
                        'timestamp' => date('Y-m-d H:i:s')
                    ]
                ],
                REST_Controller::HTTP_BAD_REQUEST
            );
        }
    }

    private function formatBalance($value)
    {
        return round(floatval($value), 2);
    }

    /**
     * GET: Check current wallet balance
     * 
     * @param int $driver_id - Driver ID (query parameter)
     * @return json - Current balance
     */
    public function balance_get()
    {
        $driver_id = intval($this->get('driver_id'));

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

        $this->response(
            [
                'status' => true,
                'message' => 'Balance retrieved successfully',
                'data' => [
                    'driver_id' => $driver_id,
                    'balance' => floatval($driver['wallet_amount']),
                    'currency' => 'INR'
                ]
            ],
            REST_Controller::HTTP_OK
        );
    }

    /**
     * GET: Get transaction history
     * 
     * @param int $driver_id - Driver ID (query parameter)
     * @param int $limit - Records per page (default: 20)
     * @param int $offset - Pagination offset (default: 0)
     * @return json - List of transactions
     */
    public function history_get()
    {
        $driver_id = intval($this->get('driver_id'));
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

        $transactions = $this->WalletModel->getTransactionHistory($driver_id, $limit, $offset);
        $total = $this->WalletModel->getTransactionCount($driver_id);

        $this->response(
            [
                'status' => true,
                'message' => 'Transaction history retrieved',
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
     * GET: Get topup amount limits
     * 
     * @return json - Minimum and maximum topup amounts
     */
    public function limits_get()
    {
        $this->response(
            [
                'status' => true,
                'message' => 'Limits retrieved',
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
     * Private: Validate payment request
     */
    private function validatePaymentRequest($driver_id, $amount, $payment_status, $razorpay_payment_id)
    {
        if (empty($driver_id)) {
            return [
                'valid' => false,
                'message' => 'Driver ID is required',
                'error_code' => 'MISSING_DRIVER_ID'
            ];
        }

        if (empty($amount) || !is_numeric($amount) || $amount <= 0) {
            return [
                'valid' => false,
                'message' => 'Valid amount is required',
                'error_code' => 'INVALID_AMOUNT'
            ];
        }

        if ($amount < $this->min_topup_amount) {
            return [
                'valid' => false,
                'message' => "Minimum topup amount is ₹{$this->min_topup_amount}",
                'error_code' => 'AMOUNT_TOO_LOW'
            ];
        }

        if ($amount > $this->max_topup_amount) {
            return [
                'valid' => false,
                'message' => "Maximum topup amount is ₹{$this->max_topup_amount}",
                'error_code' => 'AMOUNT_TOO_HIGH'
            ];
        }

        if (empty($payment_status)) {
            return [
                'valid' => false,
                'message' => "Payment status is required ('success' or 'failed')",
                'error_code' => 'MISSING_STATUS'
            ];
        }

        if (!in_array(strtolower($payment_status), ['success', 'failed'])) {
            return [
                'valid' => false,
                'message' => "Invalid payment status. Use 'success' or 'failed'",
                'error_code' => 'INVALID_STATUS'
            ];
        }

        if (empty($razorpay_payment_id)) {
            return [
                'valid' => false,
                'message' => 'Razorpay payment ID is required',
                'error_code' => 'MISSING_PAYMENT_ID'
            ];
        }

        return ['valid' => true];
    }


    /**
     * Check balance status - detects if negative and recharge needed
     */
    public function balance_status_post()
    {
        $driver_id = intval($this->post("driver_id"));
        
        if (empty($driver_id)) {
            return $this->response([
                "status" => false,
                "message" => "driver_id required"
            ], REST_Controller::HTTP_OK);
        }
        
        $driver = $this->WalletModel->getDriver($driver_id);
        if (!$driver) {
            return $this->response(["status" => false, "message" => "Driver not found"], REST_Controller::HTTP_OK);
        }
        
        $stored = round(floatval($driver['wallet_amount']), 2);
        
        // Calculate from transactions
        $calc = $this->db->query("
            SELECT 
                COALESCE(SUM(CASE WHEN cr_dr='+1' THEN CAST(txn_amount AS DECIMAL(10,2)) ELSE 0 END), 0) as cr,
                COALESCE(SUM(CASE WHEN cr_dr='-1' THEN CAST(txn_amount AS DECIMAL(10,2)) ELSE 0 END), 0) as dr
            FROM wallet_transaction 
            WHERE driver_id=$driver_id AND status IN ('TXN_SUCCESS','completed','success')
        ")->row();
        
        $calculated = round(floatval($calc->cr ?? 0) - floatval($calc->dr ?? 0), 2);
        $is_negative = $calculated < 0;
        $recharge_needed = abs($calculated) > 0 && $is_negative;
        
        return $this->response([
            "status" => true,
            "driver_id" => $driver_id,
            "stored_balance" => $stored,
            "calculated_balance" => $calculated,
            "status_code" => $is_negative ? "NEGATIVE" : "POSITIVE",
            "recharge_needed" => $recharge_needed,
            "recharge_amount" => $recharge_needed ? round(abs($calculated) + 100, 2) : 0,
            "message" => $is_negative 
                ? "Balance is negative. Please recharge Rs. " . round(abs($calculated) + 100, 2)
                : "Balance is sufficient"
        ], REST_Controller::HTTP_OK);
    }

    /**
     * POST: Sync wallet balance - recalculates from transactions and updates stored balance
     * 
     * This is a ONE-TIME operation to fix mismatched stored vs calculated balances
     * After sync, both will always stay matched because they share the same transaction history
     * 
     * Required Parameters:
     * @param int $driver_id - Driver ID (required)
     * 
     * @return json - Shows before/after balances and sync details
     */
    public function sync_balance_post()
    {
        $driver_id = intval($this->post('driver_id'));
        
        if (empty($driver_id)) {
            return $this->response(
                [
                    'status' => false,
                    'message' => 'Driver ID is required',
                    'error_code' => 'MISSING_DRIVER_ID'
                ],
                REST_Controller::HTTP_BAD_REQUEST
            );
        }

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

        // Get current stored balance
        $stored_balance = round(floatval($driver['wallet_amount']), 2);

        // Calculate balance from ALL transactions (no filters - includes all credits and debits)
        $calc_result = $this->db->query("
            SELECT 
                COALESCE(SUM(CASE WHEN cr_dr='+1' THEN CAST(txn_amount AS DECIMAL(10,2)) ELSE 0 END), 0) as total_credits,
                COALESCE(SUM(CASE WHEN cr_dr='-1' THEN CAST(txn_amount AS DECIMAL(10,2)) ELSE 0 END), 0) as total_debits
            FROM wallet_transaction 
            WHERE driver_id = $driver_id AND status IN ('TXN_SUCCESS','completed','success')
        ")->row();

        $calculated_balance = round(
            floatval($calc_result->total_credits ?? 0) - floatval($calc_result->total_debits ?? 0),
            2
        );

        // Update stored balance to match calculated (sync operation)
        $this->db->where('id', $driver_id);
        $sync_success = $this->db->update('driver_details', ['wallet_amount' => $calculated_balance]);

        if ($sync_success) {
            // Format numbers to 2 decimals to avoid floating-point precision in JSON
            $difference_corrected = round($stored_balance - $calculated_balance, 2);
            $credits_total = floatval($calc_result->total_credits ?? 0);
            $debits_total = floatval($calc_result->total_debits ?? 0);
            
            return $this->response(
                [
                    'status' => true,
                    'message' => 'Balance synced successfully - stored now equals calculated',
                    'data' => [
                        'driver_id' => $driver_id,
                        'stored_balance_before_sync' => floatval(number_format($stored_balance, 2, '.', '')),
                        'calculated_balance_from_transactions' => floatval(number_format($calculated_balance, 2, '.', '')),
                        'stored_balance_after_sync' => floatval(number_format($calculated_balance, 2, '.', '')),
                        'difference_corrected' => floatval(number_format($difference_corrected, 2, '.', '')),
                        'transaction_credits_total' => floatval(number_format($credits_total, 2, '.', '')),
                        'transaction_debits_total' => floatval(number_format($debits_total, 2, '.', '')),
                        'synced_at' => date('Y-m-d H:i:s'),
                        'note' => 'Stored wallet_amount updated to match transaction history. Both will now stay synchronized.'
                    ]
                ],
                REST_Controller::HTTP_OK
            );
        } else {
            return $this->response(
                [
                    'status' => false,
                    'message' => 'Failed to sync balance',
                    'error_code' => 'SYNC_FAILED',
                    'data' => [
                        'driver_id' => $driver_id,
                        'stored_balance' => floatval(number_format($stored_balance, 2, '.', '')),
                        'calculated_balance' => floatval(number_format($calculated_balance, 2, '.', ''))
                    ]
                ],
                REST_Controller::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * Recharge wallet - handles negative balance recovery
     */
    public function recharge_post()
    {
        $driver_id = intval($this->post("driver_id"));
        $amount = floatval($this->post("amount"));
        
        if (empty($driver_id) || empty($amount) || $amount <= 0) {
            return $this->response([
                "status" => false,
                "message" => "Invalid driver_id or amount"
            ], REST_Controller::HTTP_OK);
        }
        
        $driver = $this->WalletModel->getDriver($driver_id);
        if (!$driver) {
            return $this->response(["status" => false, "message" => "Driver not found"], REST_Controller::HTTP_OK);
        }
        
        // Add to wallet
        $new_balance = round(floatval($driver['wallet_amount']) + $amount, 2);
        
        $this->db->where("id", $driver_id);
        if ($this->db->update("driver_details", ["wallet_amount" => $new_balance])) {
            
            // Record transaction
            $this->db->insert("wallet_transaction", [
                "driver_id" => $driver_id,
                "txn_amount" => round($amount, 2),
                "cr_dr" => "+1",
                "sign" => "+",
                "type" => "credit",
                "status" => "completed",
                "gateway_name" => "RECHARGE",
                "note" => "Manual recharge for negative balance recovery",
                "date_added" => date("Y-m-d H:i:s")
            ]);
            
            return $this->response([
                "status" => true,
                "message" => "Recharge successful",
                "data" => [
                    "driver_id" => $driver_id,
                    "recharge_amount" => round($amount, 2),
                    "previous_balance" => round(floatval($driver['wallet_amount']), 2),
                    "new_balance" => $new_balance,
                    "timestamp" => date('Y-m-d H:i:s')
                ]
            ], REST_Controller::HTTP_OK);
        }
        
        return $this->response(["status" => false, "message" => "Recharge failed"], REST_Controller::HTTP_OK);
    }
}
