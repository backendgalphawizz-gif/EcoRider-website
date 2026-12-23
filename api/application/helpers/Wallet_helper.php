<?php
/**
 * Wallet Management Helper Functions
 * 
 * Purpose: Centralized wallet balance tracking and management
 * Includes: Full payment, Partial payment, and refund functionality
 * Date: May 4, 2026
 */

/**
 * Get user wallet balance
 * 
 * @param int $user_id - User ID
 * @param object $db - CodeIgniter Database instance
 * @return float - Wallet balance
 */
function get_user_wallet_balance($user_id, $db) {
    if (empty($user_id)) {
        return 0;
    }
    
    $user = $db->from("userdetails")->where("id", $user_id)->get()->row_array();
    return isset($user['wallet_amount']) ? (float)$user['wallet_amount'] : 0;
}

/**
 * Deduct wallet balance (with transaction tracking)
 * 
 * @param int $user_id - User ID
 * @param float $amount - Amount to deduct
 * @param object $db - CodeIgniter Database instance
 * @param string $description - Transaction description (optional)
 * @return array - ['success' => bool, 'message' => string, 'new_balance' => float, 'previous_balance' => float]
 */
function deduct_wallet_balance($user_id, $amount, $db, $description = 'Booking Payment') {
    if (empty($user_id) || $amount <= 0) {
        return [
            'success' => false,
            'message' => 'Invalid user ID or amount',
            'new_balance' => 0,
            'previous_balance' => 0
        ];
    }
    
    try {
        $current_balance = get_user_wallet_balance($user_id, $db);
        
        if ($current_balance < $amount) {
            return [
                'success' => false,
                'message' => 'Insufficient wallet balance',
                'current_balance' => $current_balance,
                'required_amount' => $amount,
                'shortage' => $amount - $current_balance
            ];
        }
        
        $new_balance = $current_balance - $amount;
        $db->where('id', $user_id)->update('userdetails', ['wallet_amount' => $new_balance]);
        
        // Log the transaction
        $transaction_data = [
            'user_id' => $user_id,
            'transaction_type' => 'debit',
            'amount' => $amount,
            'description' => $description,
            'wallet_balance_before' => $current_balance,
            'wallet_balance_after' => $new_balance,
            'created_at' => date('Y-m-d H:i:s')
        ];
        $db->insert('wallet_transactions_log', $transaction_data);
        
        return [
            'success' => true,
            'message' => 'Wallet balance deducted successfully',
            'previous_balance' => $current_balance,
            'new_balance' => $new_balance,
            'amount_deducted' => $amount
        ];
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Error deducting wallet balance: ' . $e->getMessage(),
            'new_balance' => 0,
            'previous_balance' => 0
        ];
    }
}

/**
 * Deduct partial wallet balance (use available wallet, rest from other payment method)
 * 
 * @param int $user_id - User ID
 * @param float $total_amount - Total booking amount
 * @param object $db - CodeIgniter Database instance
 * @param string $description - Transaction description (optional)
 * @return array - ['success' => bool, 'wallet_used' => float, 'remaining_amount' => float, ...]
 */
function deduct_partial_wallet_balance($user_id, $total_amount, $db, $description = 'Partial Booking Payment') {
    if (empty($user_id) || $total_amount <= 0) {
        return [
            'success' => false,
            'message' => 'Invalid user ID or amount',
            'wallet_used' => 0,
            'remaining_amount' => $total_amount
        ];
    }
    
    try {
        $current_balance = get_user_wallet_balance($user_id, $db);
        
        // Use minimum of wallet balance and total amount
        $wallet_to_use = min($current_balance, $total_amount);
        $remaining_amount = $total_amount - $wallet_to_use;
        
        // Deduct from wallet
        if ($wallet_to_use > 0) {
            $new_balance = $current_balance - $wallet_to_use;
            $db->where('id', $user_id)->update('userdetails', ['wallet_amount' => $new_balance]);
            
            // Log the transaction
            $transaction_data = [
                'user_id' => $user_id,
                'transaction_type' => 'debit',
                'amount' => $wallet_to_use,
                'description' => $description,
                'wallet_balance_before' => $current_balance,
                'wallet_balance_after' => $new_balance,
                'created_at' => date('Y-m-d H:i:s')
            ];
            $db->insert('wallet_transactions_log', $transaction_data);
        } else {
            $new_balance = $current_balance;
        }
        
        return [
            'success' => true,
            'message' => 'Partial wallet payment processed',
            'wallet_balance_before' => $current_balance,
            'wallet_balance_after' => $new_balance,
            'wallet_used' => $wallet_to_use,
            'remaining_amount' => $remaining_amount,
            'is_partial' => $remaining_amount > 0 ? true : false,
            'is_full_wallet' => $wallet_to_use === $total_amount ? true : false
        ];
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Error processing partial wallet payment: ' . $e->getMessage(),
            'wallet_used' => 0,
            'remaining_amount' => $total_amount
        ];
    }
}

/**
 * Add wallet balance (with transaction tracking)
 * 
 * @param int $user_id - User ID
 * @param float $amount - Amount to add
 * @param object $db - CodeIgniter Database instance
 * @param string $description - Transaction description (optional)
 * @return array - ['success' => bool, 'message' => string, 'new_balance' => float]
 */
function add_wallet_balance($user_id, $amount, $db, $description = 'Wallet Recharge') {
    if (empty($user_id) || $amount <= 0) {
        return [
            'success' => false,
            'message' => 'Invalid user ID or amount',
            'new_balance' => 0
        ];
    }
    
    try {
        $current_balance = get_user_wallet_balance($user_id, $db);
        $new_balance = $current_balance + $amount;
        
        $db->where('id', $user_id)->update('userdetails', ['wallet_amount' => $new_balance]);
        
        // Log the transaction
        $transaction_data = [
            'user_id' => $user_id,
            'transaction_type' => 'credit',
            'amount' => $amount,
            'description' => $description,
            'wallet_balance_before' => $current_balance,
            'wallet_balance_after' => $new_balance,
            'created_at' => date('Y-m-d H:i:s')
        ];
        $db->insert('wallet_transactions_log', $transaction_data);
        
        return [
            'success' => true,
            'message' => 'Wallet balance added successfully',
            'previous_balance' => $current_balance,
            'new_balance' => $new_balance,
            'amount_added' => $amount
        ];
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Error adding wallet balance: ' . $e->getMessage(),
            'new_balance' => 0
        ];
    }
}

/**
 * Get wallet transaction history
 * 
 * @param int $user_id - User ID
 * @param object $db - CodeIgniter Database instance
 * @param int $limit - Number of records to fetch (default: 50)
 * @return array - Array of transactions
 */
function get_wallet_transaction_history($user_id, $db, $limit = 50) {
    if (empty($user_id)) {
        return [];
    }
    
    $transactions = $db->from('wallet_transactions_log')
        ->where('user_id', $user_id)
        ->order_by('created_at', 'DESC')
        ->limit($limit)
        ->get()
        ->result_array();
    
    return $transactions;
}

/**
 * Validate wallet payment eligibility
 * 
 * @param int $user_id - User ID
 * @param float $required_amount - Amount needed
 * @param object $db - CodeIgniter Database instance
 * @return array - ['eligible' => bool, 'balance' => float, 'shortage' => float]
 */
function validate_wallet_payment($user_id, $required_amount, $db) {
    $balance = get_user_wallet_balance($user_id, $db);
    $eligible = $balance >= $required_amount;
    
    return [
        'eligible' => $eligible,
        'balance' => $balance,
        'required_amount' => $required_amount,
        'shortage' => max(0, $required_amount - $balance),
        'can_use_partial' => $balance > 0 ? true : false,
        'available_for_partial' => $balance
    ];
}

/**
 * Calculate partial payment breakdown
 * 
 * @param int $user_id - User ID
 * @param float $total_amount - Total booking amount
 * @param object $db - CodeIgniter Database instance
 * @return array - Payment breakdown details
 */
function calculate_partial_payment($user_id, $total_amount, $db) {
    if (empty($user_id) || $total_amount <= 0) {
        return [
            'wallet_to_use' => 0,
            'remaining_amount' => $total_amount,
            'is_partial' => false
        ];
    }
    
    $wallet_balance = get_user_wallet_balance($user_id, $db);
    $wallet_to_use = min($wallet_balance, $total_amount);
    $remaining_amount = $total_amount - $wallet_to_use;
    
    return [
        'current_wallet_balance' => $wallet_balance,
        'total_booking_amount' => $total_amount,
        'wallet_to_use' => $wallet_to_use,
        'remaining_amount' => $remaining_amount,
        'wallet_after_deduction' => $wallet_balance - $wallet_to_use,
        'is_partial' => $remaining_amount > 0 ? true : false,
        'is_full_wallet' => $wallet_to_use === $total_amount ? true : false,
        'is_no_wallet' => $wallet_to_use === 0 ? true : false
    ];
}

/**
 * Refund wallet for partial or full wallet payment
 * 
 * @param int $user_id - User ID
 * @param float $amount - Amount to refund
 * @param object $db - CodeIgniter Database instance
 * @param string $reason - Refund reason (optional)
 * @return array - Refund result
 */
function refund_wallet_balance($user_id, $amount, $db, $reason = 'Refund') {
    if (empty($user_id) || $amount <= 0) {
        return [
            'success' => false,
            'message' => 'Invalid user ID or amount'
        ];
    }
    
    $description = 'Wallet Refund - ' . $reason;
    return add_wallet_balance($user_id, $amount, $db, $description);
}
