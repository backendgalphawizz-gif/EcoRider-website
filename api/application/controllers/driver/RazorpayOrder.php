<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . 'libraries/REST_Controller.php';

/**
 * Razorpay Order Controller
 * 
 * Creates Razorpay payment orders before opening the payment form
 * Call this endpoint BEFORE initiating Razorpay payment
 */
class RazorpayOrder extends REST_Controller
{
    public function __construct()
    {
        parent::__construct();
        
        $this->load->database();
        $this->load->model('WalletModel');
    }

    /**
     * POST: Create a Razorpay order
     * 
     * Call this BEFORE opening Razorpay checkout
     * Returns order_id to be used in Razorpay.open()
     * 
     * @param int $driver_id - Driver ID (required)
     * @param float $amount - Amount in INR (required)
     * @return json - Order details with order_id
     */
    public function create_post()
    {
        $driver_id = intval(strip_tags($this->post('driver_id')));
        $amount = floatval(strip_tags($this->post('amount')));

        // 1. Validate input
        if (empty($driver_id) || empty($amount)) {
            return $this->response(
                [
                    'status' => false,
                    'message' => 'Driver ID and amount are required',
                    'error_code' => 'INVALID_REQUEST'
                ],
                REST_Controller::HTTP_BAD_REQUEST
            );
        }

        // 2. Validate amount
        if ($amount < 100 || $amount > 50000) {
            return $this->response(
                [
                    'status' => false,
                    'message' => 'Amount must be between ₹100 and ₹50,000',
                    'error_code' => 'INVALID_AMOUNT'
                ],
                REST_Controller::HTTP_BAD_REQUEST
            );
        }

        // 3. Check driver exists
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

        if ($driver['profile_status'] !== 'Approved') {
            return $this->response(
                [
                    'status' => false,
                    'message' => 'Driver account is not approved',
                    'error_code' => 'DRIVER_NOT_APPROVED'
                ],
                REST_Controller::HTTP_FORBIDDEN
            );
        }

        // 4. Initialize Razorpay API
        try {
            // Load Razorpay SDK
            $razorpay_key_id = getenv('RAZORPAY_KEY_ID');
            $razorpay_key_secret = getenv('RAZORPAY_KEY_SECRET');

            if (empty($razorpay_key_id) || empty($razorpay_key_secret)) {
                log_message('error', 'Razorpay credentials not configured');
                throw new Exception('Payment gateway not configured');
            }

            require_once APPPATH . '../vendor/razorpay/razorpay-php/autoload.php';

            $api = new \Razorpay\Api\Api($razorpay_key_id, $razorpay_key_secret);

            // 5. Create order
            $order = $api->order->create([
                'amount' => intval($amount * 100), // Convert to paise
                'currency' => 'INR',
                'receipt' => 'topup_' . $driver_id . '_' . time(),
                'notes' => [
                    'driver_id' => $driver_id,
                    'topup_amount' => $amount,
                    'driver_name' => $driver['user_name'],
                    'driver_phone' => $driver['phone']
                ]
            ]);

            // 6. Save order in database for reference
            $order_data = [
                'driver_id' => $driver_id,
                'order_id' => $order['id'],
                'amount' => $amount,
                'status' => 'created',
                'created_at' => date('Y-m-d H:i:s')
            ];

            // Check if razorpay_orders table exists, if not create it
            if (!$this->db->table_exists('razorpay_orders')) {
                $this->db->query("
                    CREATE TABLE `razorpay_orders` (
                        `id` INT AUTO_INCREMENT PRIMARY KEY,
                        `driver_id` INT NOT NULL,
                        `order_id` VARCHAR(100) UNIQUE NOT NULL,
                        `amount` DECIMAL(10,2) NOT NULL,
                        `status` VARCHAR(50) DEFAULT 'created',
                        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                        KEY `order_id_idx` (`order_id`),
                        KEY `driver_id_idx` (`driver_id`)
                    )
                ");
            }

            $this->db->insert('razorpay_orders', $order_data);

            // 7. Return order details
            return $this->response(
                [
                    'status' => true,
                    'message' => 'Order created successfully',
                    'data' => [
                        'order_id' => $order['id'],
                        'amount' => floatval($amount),
                        'currency' => 'INR',
                        'driver_id' => $driver_id,
                        'driver_name' => $driver['user_name'],
                        'created_at' => date('Y-m-d H:i:s')
                    ]
                ],
                REST_Controller::HTTP_OK
            );

        } catch (Exception $e) {
            log_message('error', 'Razorpay order creation failed: ' . $e->getMessage());

            return $this->response(
                [
                    'status' => false,
                    'message' => 'Failed to create payment order: ' . $e->getMessage(),
                    'error_code' => 'ORDER_CREATION_FAILED'
                ],
                REST_Controller::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * GET: Verify order status
     * 
     * @param string $order_id - Razorpay order ID
     * @return json - Order status and details
     */
    public function verify_get()
    {
        $order_id = strip_tags($this->get('order_id'));

        if (empty($order_id)) {
            return $this->response(
                [
                    'status' => false,
                    'message' => 'Order ID is required',
                    'error_code' => 'INVALID_REQUEST'
                ],
                REST_Controller::HTTP_BAD_REQUEST
            );
        }

        try {
            $razorpay_key_id = getenv('RAZORPAY_KEY_ID');
            $razorpay_key_secret = getenv('RAZORPAY_KEY_SECRET');

            require_once APPPATH . '../vendor/razorpay/razorpay-php/autoload.php';

            $api = new \Razorpay\Api\Api($razorpay_key_id, $razorpay_key_secret);
            $order = $api->order->fetch($order_id);

            return $this->response(
                [
                    'status' => true,
                    'message' => 'Order retrieved',
                    'data' => [
                        'order_id' => $order['id'],
                        'status' => $order['status'],
                        'amount' => $order['amount'] / 100, // Convert from paise
                        'currency' => $order['currency']
                    ]
                ],
                REST_Controller::HTTP_OK
            );

        } catch (Exception $e) {
            return $this->response(
                [
                    'status' => false,
                    'message' => 'Failed to verify order: ' . $e->getMessage(),
                    'error_code' => 'VERIFY_FAILED'
                ],
                REST_Controller::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }
}
