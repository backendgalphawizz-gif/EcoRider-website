<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sos_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('email');
    }

    /**
     * Main SOS trigger function (used by both passenger and driver)
     */
    public function trigger_sos($user_id, $user_type = 'passenger', $trip_id = null, $location_data = null)
    {
        $user_data = $this->get_user_data($user_id, $user_type);
        if (!$user_data) {
            throw new Exception("User not found");
        }

        $trip_data = $this->get_trip_data($trip_id, $user_type, $user_id);

        $current_location = $location_data ?: $this->get_live_location($user_id, $user_type);

        $alert_message = $this->compile_alert_message($user_data, $user_type, $trip_data, $current_location);

        // $sms_sent = $this->send_sms_alerts($user_data, $alert_message);
        // $email_sent = $this->send_email_alerts($user_data, $user_type, $alert_message);

        $alert_data = $this->prepare_alert_data($user_data, $user_type, $trip_data);

        $log_id = $this->log_sos_event($user_id, $user_type, $trip_id, $current_location, $alert_data);

        // $this->notify_admin($log_id, $user_data, $user_type);

        return [
            'log_id' => $log_id,
            // 'sms_sent' => $sms_sent,
            // 'email_sent' => $email_sent,
            'user_type' => $user_type
        ];
    }

    /* --------------------------------------------------------------------------
       USER DATA
    -------------------------------------------------------------------------- */
    private function get_user_data($user_id, $user_type)
    {
        if (empty($user_id) || empty($user_type)) return null;

        if ($user_type === 'passenger') {
            $this->db->select('
                u.id,
                u.username as name,
                u.mobile as phone,
                u.email,
                u.emergency_contact1,
                u.emergency_contact2,
                u.emergency_contact1_email,
                u.emergency_contact2_email,
                u.user_image
            ');
            $this->db->from('userdetails as u');
            $this->db->where('u.id', $user_id);
        } else { // driver
            $this->db->select('
                d.id,
                d.user_name as name,
                d.phone,
                d.email,
                d.emergency_contact1,
                d.emergency_contact2,
                d.emergency_contact1_email,
                d.emergency_contact2_email,
                d.user_image
            ');
            $this->db->from('driver_details as d');
            $this->db->where('d.id', $user_id);
        }

        return $this->db->get()->row_array();
    }

    /* --------------------------------------------------------------------------
       TRIP DATA
    -------------------------------------------------------------------------- */
    private function get_trip_data($trip_id, $user_type, $user_id)
    {
        if (!$trip_id) return null;

        $this->db->select('
            b.uneaque_id as booking_id,
            b.pickup_address,
            b.drop_address,
            b.pickup_date,
            b.pickup_time,
            b.amount,
            b.driver_id,
            b.user_id,
            t.type as trip_type,
            car.car_model,
            car.car_image
        ');
        $this->db->from('bookingdetails as b');
        $this->db->join('trip_types as t', 't.id = b.trip_id', 'left');
        $this->db->join('car_model as car', 'car.id = b.vehicle_id', 'left');

        if ($user_type === 'passenger') {
            $this->db->select('
                d.user_name as driver_name,
                d.phone as driver_phone,
                d.user_image as driver_image,
                d.latitude as driver_lat,
                d.longitude as driver_long
            ');
            $this->db->join('driver_details as d', 'd.id = b.driver_id', 'left');
            $this->db->where('b.user_id', $user_id);
        } else { // driver
            $this->db->select('
                u.username as passenger_name,
                u.mobile as passenger_phone,
                u.user_image as passenger_image,
                dr.rating as passenger_rating
            ');
            $this->db->join('userdetails as u', 'u.id = b.user_id', 'left');
            $this->db->join('driver_review as dr', 'dr.booking_id = b.uneaque_id AND dr.driver_id = b.driver_id', 'left');
            $this->db->where('b.driver_id', $user_id);
        }

        $this->db->where('b.uneaque_id', $trip_id);
        return $this->db->get()->row_array();
    }

    /* --------------------------------------------------------------------------
       MESSAGE COMPILATION
    -------------------------------------------------------------------------- */
    private function compile_alert_message($user_data, $user_type, $trip_data, $location)
    {
        $message = "🚨 " . strtoupper($user_type) . " SOS ALERT 🚨\n\n";
        $message .= ucfirst($user_type) . ": {$user_data['name']} ({$user_data['phone']})\n";

        if ($user_type === 'passenger' && $trip_data) {
            $message .= "Driver: {$trip_data['driver_name']} ({$trip_data['driver_phone']})\n";
        } elseif ($user_type === 'driver' && $trip_data) {
            $message .= "Passenger: {$trip_data['passenger_name']} ({$trip_data['passenger_phone']})\n";
            if (!empty($trip_data['passenger_rating'])) {
                $message .= "Passenger Rating: {$trip_data['passenger_rating']}⭐\n";
            }
        }

        $message .= "\n📍 Location: {$location['address']}\n";
        $message .= "🗺️ Map: https://maps.google.com/?q={$location['lat']},{$location['lng']}\n";

        if ($trip_data) {
            $message .= "\n🚗 Trip: {$trip_data['pickup_address']} → {$trip_data['drop_address']}\n";
            $message .= "💰 Fare: ₹{$trip_data['amount']}\n";
        }

        $message .= "\n⏰ Time: " . date('Y-m-d H:i:s');
        return $message;
    }

    /* --------------------------------------------------------------------------
       SMS & EMAIL ALERTS
    -------------------------------------------------------------------------- */
    private function send_sms_alerts($user_data, $message)
    {
        $contacts = array_filter([$user_data['emergency_contact1'], $user_data['emergency_contact2']]);
        $success = true;

        foreach ($contacts as $contact) {
            $result = send_sms($contact, $message); // Your custom helper
            if (!$result) {
                $success = false;
                log_message('error', "SOS SMS failed for contact: $contact");
            }
        }

        return $success;
    }

    private function send_email_alerts($user_data, $user_type, $message)
    {
        $contacts = ['admin@yourcompany.com'];
        if (!empty($user_data['emergency_contact1_email'])) $contacts[] = $user_data['emergency_contact1_email'];
        if (!empty($user_data['emergency_contact2_email'])) $contacts[] = $user_data['emergency_contact2_email'];

        $this->email->from('noreply@yourcabapp.com', 'Cab App SOS');
        $this->email->to($contacts);
        $this->email->subject("URGENT: {$user_type} SOS Alert from {$user_data['name']}");
        $this->email->message($message);

        return $this->email->send();
    }

    /* --------------------------------------------------------------------------
       ALERT DATA LOGGING
    -------------------------------------------------------------------------- */
    private function prepare_alert_data($user_data, $user_type, $trip_data)
    {
        $alert_data = [
            'emergency_contacts' => array_filter([
                $user_data['emergency_contact1'],
                $user_data['emergency_contact2']
            ])
        ];

        if ($user_type === 'passenger' && $trip_data) {
            $alert_data['driver_id'] = $trip_data['driver_id'];
        } elseif ($user_type === 'driver' && $trip_data) {
            $alert_data['passenger_id'] = $trip_data['user_id'];
            $alert_data['passenger_rating'] = $trip_data['passenger_rating'] ?? null;
            $alert_data['risk_factors'] = $this->assess_risk_factors($trip_data);
        }

        return json_encode($alert_data);
    }

    public function get_emergency_numbers()
    {
        $this->db->select('*');
        $this->db->from('sos_emergency_numbers');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        return $this->db->get()->row_array();
    }

    private function log_sos_event($user_id, $user_type, $trip_id, $location, $alert_data)
    {
        $data = [
            'user_id' => $user_id,
            'user_type' => $user_type,
            'trip_id' => $trip_id,
            'latitude' => $location['lat'],
            'longitude' => $location['lng'],
            'location_address' => $location['address'],
            'alert_data' => $alert_data,
            'triggered_at' => date('Y-m-d H:i:s'),
            'status' => 'triggered'
        ];

        $this->db->insert('sos_alerts', $data);
        return $this->db->insert_id();
    }

    private function notify_admin($log_id, $user_data, $user_type)
    {
        $data = [
            'type' => 'sos',
            'subtype' => $user_type,
            'reference_id' => $log_id,
            'title' => "New {$user_type} SOS Alert",
            'message' => ucfirst($user_type) . " {$user_data['name']} has triggered an SOS alert.",
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('admin_notifications', $data);
    }

    /* --------------------------------------------------------------------------
       ADDITIONAL UTILITIES
    -------------------------------------------------------------------------- */
    private function assess_risk_factors($trip_data)
    {
        $risk_factors = [];
        $hour = date('H');

        if ($hour >= 22 || $hour <= 5) {
            $risk_factors[] = 'late_night';
        }

        if (!empty($trip_data['passenger_rating']) && $trip_data['passenger_rating'] < 3.5) {
            $risk_factors[] = 'low_passenger_rating';
        }

        return $risk_factors;
    }

    private function get_live_location($user_id, $user_type)
    {
        return [
            'lat' => 12.971598,
            'lng' => 77.594566,
            'address' => 'Unknown Location'
        ];
    }
}
