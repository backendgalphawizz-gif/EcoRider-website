<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class WalletModel extends CI_Model {
    private $driver_table = 'driver_details';
    private $wallet_transaction_table = 'wallet_transaction';
    private $payment_table = 'wallet_payments';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get driver information
     * 
     * @param int $driver_id
     * @return array|false
     */
    public function getDriver($driver_id)
    {

        $query = $this->db->select('id, user_name, email, phone, wallet_amount, profile_status, is_active')->from($this->driver_table)->where('id', $driver_id);


        $query = $this->db->get();

        return $query->row_array() ?: false;
    }

    /**
     * Get wallet balance for a driver
     * 
     * @param int $driver_id
     * @return array - Contains balance and last_updated
     */
    public function getWalletBalance($driver_id)
    {
        $driver = $this->getDriver($driver_id);
        
        if (!$driver) {
            return [
                'balance' => 0,
                'last_updated' => date('Y-m-d H:i:s')
            ];
        }

        return [
            'balance' => floatval($driver['wallet_amount']),
            'last_updated' => date('Y-m-d H:i:s')
        ];
    }

    /**
     * Create a new wallet transaction
     * 
     * @param int $driver_id
     * @param float $amount
     * @param string $status
     * @param string $payment_method
     * @param string $description
     * @return array|false
     */
    public function createTransaction($driver_id, $amount, $status, $payment_method, $description)
    {
        $payment_id = 'WALLET_' . date('YmdHis') . '_' . $driver_id . '_' . rand(1000, 9999);

        $transaction_data = [
            'driver_id' => $driver_id,
            'txn_id' => $payment_id,
            'txn_amount' => floatval($amount),
            'balance' => floatval($amount),
            'status' => $status,
            'payment_mode' => 'Online',
            'payment_method' => $payment_method,
            'Note' => $description,
            'cr_dr' => '+1', 
            'sign' => '+',
            'date_added' => date('Y-m-d H:i:s'),
            'date_modified' => date('Y-m-d H:i:s'),
            'gateway_name' => 'WALLET',
            'currency' => 'INR',
            'txn_date' => date('Y-m-d H:i:s'),
            'mid' => '',
            'respcode' => '000',
            'respmsg' => 'Transaction Created',
            'bank_txn_id' => $payment_id,
            'bank_name' => 'WALLET',
            'checksumhash' => md5($payment_id . $driver_id . $amount)
        ];

        if ($this->db->insert($this->wallet_transaction_table, $transaction_data)) {
            return [
                'payment_id' => $payment_id,
                'transaction_id' => $this->db->insert_id(),
                'status' => 'created'
            ];
        }

        return false;
    }

    /**
     * Get transaction details
     * 
     * @param string $payment_id
     * @return array|false
     */
    public function getTransaction($payment_id)
    {
        $this->db->select('*');
        $this->db->from($this->wallet_transaction_table);
        $this->db->where('txn_id', $payment_id);
        $query = $this->db->get();

        return $query->row_array() ?: false;
    }

    /**
     * Update transaction status
     * 
     * @param string $payment_id
     * @param array $data
     * @return bool
     */
    public function updateTransaction($payment_id, $data)
    {
        $this->db->where('txn_id', $payment_id);
        return $this->db->update($this->wallet_transaction_table, $data);
    }

    /**
     * Credit wallet with topup amount
     * 
     * @param int $driver_id
     * @param float $amount
     * @param string $payment_id
     * @param string $txn_id
     * @param string $gateway_name
     * @return float|false - New wallet balance
     */
    // public function creditWallet($driver_id, $amount, $payment_id, $txn_id, $gateway_name)
    // {
    //     // Get current wallet balance
    //     $driver = $this->getDriver($driver_id);
    //     if (!$driver) {
    //         return false;
    //     }

    //     $new_balance = $driver['wallet_amount'] + $amount;

    //     // Update driver wallet
    //     $update_data = [
    //         'wallet_amount' => $new_balance
    //     ];

    //     $this->db->where('id', $driver_id);
    //     if (!$this->db->update($this->driver_table, $update_data)) {
    //         return false;
    //     }

    //     // Update transaction to completed
    //     $transaction_update = [
    //         'txn_id' => $txn_id,
    //         'status' => 'completed',
    //         'gateway_name' => $gateway_name,
    //     ];

    //     $this->db->where('txn_id', $payment_id);
    //     $this->db->update($this->wallet_transaction_table, $transaction_update);

    //     return $new_balance;
    // }

    /**
     * Get transaction history for a driver
     * 
     * @param int $driver_id
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getTransactionHistory($driver_id, $limit = 20, $offset = 0)
    {
        $this->db->select('*');
        $this->db->from($this->wallet_transaction_table);
        $this->db->where('driver_id', $driver_id);
        $this->db->order_by('date_modified', 'DESC');
        $this->db->limit($limit, $offset);
        
        $query = $this->db->get();
        
        $transactions = $query->result_array();

        // Format transaction data
        foreach ($transactions as &$txn) {
            $txn['amount'] = floatval($txn['amount']);
            $txn['created_at'] = isset($txn['created_at']) ? $txn['created_at'] : date('Y-m-d H:i:s');
        }

        return $transactions;
    }

    /**
     * Get total transaction count for a driver
     * 
     * @param int $driver_id
     * @return int
     */
    public function getTransactionCount($driver_id)
    {
        $this->db->from($this->wallet_transaction_table);
        $this->db->where('driver_id', $driver_id);
        return $this->db->count_all_results();
    }

    /**
     * Get wallet summary for a driver
     * 
     * @param int $driver_id
     * @return array - Contains total credited, debited, balance
     */
    public function getWalletSummary($driver_id)
    {
        // Get total credits
        $this->db->select('SUM(amount) as total_credit');
        $this->db->from($this->wallet_transaction_table);
        $this->db->where('driver_id', $driver_id);
        $this->db->where('type', 'credit');
        $this->db->where('status', 'completed');
        $credit_query = $this->db->get();
        $credit_result = $credit_query->row_array();
        $total_credit = floatval($credit_result['total_credit'] ?? 0);

        // Get total debits
        $this->db->select('SUM(amount) as total_debit');
        $this->db->from($this->wallet_transaction_table);
        $this->db->where('driver_id', $driver_id);
        $this->db->where('type', 'debit');
        $this->db->where('status', 'completed');
        $debit_query = $this->db->get();
        $debit_result = $debit_query->row_array();
        $total_debit = floatval($debit_result['total_debit'] ?? 0);

        $driver = $this->getDriver($driver_id);
        $current_balance = $driver ? floatval($driver['wallet_amount']) : 0;

        return [
            'total_credited' => $total_credit,
            'total_debited' => $total_debit,
            'current_balance' => $current_balance
        ];
    }

    /**
     * Check if wallet has sufficient balance
     * 
     * @param int $driver_id
     * @param float $amount
     * @return bool
     */
    public function hasSufficientBalance($driver_id, $amount)
    {
        $driver = $this->getDriver($driver_id);
        return $driver && floatval($driver['wallet_amount']) >= $amount;
    }

    /**
     * Debit wallet (for payment, commission deduction, etc.)
     * 
     * @param int $driver_id
     * @param float $amount
     * @param string $reason
     * @param string $reference_id
     * @return float|false - New wallet balance
     */
    public function debitWallet($driver_id, $amount, $reason = 'Payment', $reference_id = null)
    {
        $driver = $this->getDriver($driver_id);
        if (!$driver || floatval($driver['wallet_amount']) < $amount) {
            return false;
        }

        $new_balance = floatval($driver['wallet_amount']) - $amount;

        // Update driver wallet
        $this->db->where('id', $driver_id);
        if (!$this->db->update($this->driver_table, ['wallet_amount' => $new_balance])) {
            return false;
        }

        // Create debit transaction record
        $transaction_data = [
            'driver_id' => $driver_id,
            'txn_id' => ($reference_id ?: 'DEBIT_' . date('YmdHis') . '_' . $driver_id),
            'txn_amount' => $amount,
            'status' => 'completed',
            'payment_mode' => 'wallet',
            'payment_method' => 'wallet',
            'Note' => $reason,
            'cr_dr' => '-1',
            'sign' => '-',
            'date_added' => date('Y-m-d H:i:s'),
            'date_modified' => date('Y-m-d H:i:s'),
            'balance' => $amount,
            'gateway_name' => 'WALLET',
            'currency' => 'INR',
            'txn_date' => date('Y-m-d H:i:s'),
            'mid' => '',
            'respcode' => '000',
            'respmsg' => 'Debit Successful',
            'bank_txn_id' => ($reference_id ?: 'DEBIT_' . date('YmdHis') . '_' . $driver_id),
            'bank_name' => 'WALLET',
            'checksumhash' => md5($driver_id . $amount . date('s'))
        ];

        $this->db->insert($this->wallet_transaction_table, $transaction_data);

        return $new_balance;
    }

    /**
     * Get failed transactions requiring retry
     * 
     * @param int $limit
     * @return array
     */
    public function getFailedTransactions($limit = 10)
    {
        $this->db->select('*');
        $this->db->from($this->wallet_transaction_table);
        $this->db->where('status', 'failed');
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Get pending transactions
     * 
     * @param int $limit
     * @return array
     */
    public function getPendingTransactions($limit = 10)
    {
        $this->db->select('*');
        $this->db->from($this->wallet_transaction_table);
        $this->db->where('status', 'pending');
        $this->db->order_by('created_at', 'ASC');
        $this->db->limit($limit);
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Record transaction after payment completion (Razorpay/Payment Gateway)
     * Simplified method for WalletV2 API
     * 
     * @param int $driver_id
     * @param float $amount
     * @param string $payment_status - 'success' or 'failed'
     * @param string $razorpay_payment_id
     * @param string $razorpay_order_id
     * @param string $error_message
     * @param string $signature
     * @return array - success flag and transaction ID
     */
    public function recordTransaction($driver_id, $amount, $payment_status, $razorpay_payment_id, $error_message = '')
    {
        $transaction_type = strtolower($payment_status) === 'success' ? '+1' : '-1';
        
        $transaction_data = [
            'driver_id' => $driver_id,
            'txn_id' => $razorpay_payment_id,
            'txn_amount' => floatval($amount),
            'status' => strtolower($payment_status),
            'payment_mode' => 'Online',
            'payment_method' => 'razorpay',
            'gateway_name' => 'RAZORPAY',
            'currency' => 'INR',
            'cr_dr' => $transaction_type,
            'sign' => ($transaction_type === '+1') ? '+' : '-',
            'Note' => $error_message ?: 'Wallet Topup via Razorpay',
            'txn_date' => date('Y-m-d H:i:s'),
            'date_added' => date('Y-m-d H:i:s'),
            'date_modified' => date('Y-m-d H:i:s'),
            'balance' => floatval($amount),
            'mid' => '',
            'respcode' => (strtolower($payment_status) === 'success') ? '000' : '999',
            'respmsg' => $error_message ?: 'Transaction Successful',
            'bank_txn_id' => $razorpay_payment_id,
            'bank_name' => 'RAZORPAY',
            'checksumhash' => md5($razorpay_payment_id . $driver_id . $amount)
        ];

        if ($this->db->insert($this->wallet_transaction_table, $transaction_data)) {
            return [
                'success' => true,
                'transaction_id' => $this->db->insert_id(),
                'payment_id' => $razorpay_payment_id
            ];
        }

        return ['success' => false];
    }

    /**
     * Credit wallet after successful payment (Simplified for WalletV2)
     * 
     * @param int $driver_id
     * @param float $amount
     * @param string $razorpay_payment_id
     * @param string $razorpay_order_id
     * @return array - success flag and new balance
     */
    public function creditWallet($driver_id, $amount, $razorpay_payment_id)
    {
        $driver = $this->getDriver($driver_id);
        if (!$driver) {
            return ['success' => false];
        }

        $new_balance = floatval($driver['wallet_amount']) + floatval($amount);

        // Update driver wallet
        $this->db->where('id', $driver_id);
        if ($this->db->update($this->driver_table, ['wallet_amount' => $new_balance])) {
            $this->db->where('txn_id', $razorpay_payment_id);
            $this->db->update($this->wallet_transaction_table, [
                'status' => 'completed',
                'date_modified' => date('Y-m-d H:i:s'),
                'balance' => $new_balance
            ]);

            return [
                'success' => true,
                'new_balance' => $new_balance
            ];
        }

        return ['success' => false];
    }
}
