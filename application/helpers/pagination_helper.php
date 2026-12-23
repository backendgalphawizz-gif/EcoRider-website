
<?php

// Do NOT call get_instance() and load model globally in a helper.
// Always do this inside functions to avoid unexpected behavior.

// Get settings from the model
if (!function_exists('getsettingsdetails')) {
    function getsettingsdetails() {
        $ci =& get_instance();
        if (!isset($ci->model_admin)) {
            $ci->load->model('model_admin');
        }
        return $ci->model_admin->get_settings_details();
    }
}


// Check if a user is logged in and return their details
if (!function_exists('is_logged')) {
    function is_logged() {
        $ci =& get_instance();

        $type = $ci->session->userdata('type');
        $sessionData = $ci->session->userdata('username');

        if (!$sessionData) {
            return false;
        }

        $ci->db->select('*');

        if ($type === 'user') {
            $ci->db->where('username', $sessionData);
            $query = $ci->db->get('userdetails');
            $result = $query->row();
            if ($result) {
                $result->username = $result->username;
            }
        } else {
            $ci->db->where('user_name', $sessionData);
            $query = $ci->db->get('driver_details');
            $result = $query->row();
            if ($result) {
                $result->username = $result->user_name;
            }
        }

        if (!empty($result)) {
            $result->status = 'success';
            return $result;
        } else {
            return false;
        }
    }
}

