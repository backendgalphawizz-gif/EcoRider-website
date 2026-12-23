<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

// Load the Rest Controller library
require APPPATH . 'libraries/REST_Controller.php';

class Booking extends REST_Controller {

    public function __construct() {

        parent::__construct();

        $this->load->database();

        $this->load->library(['form_validation', 'session']);

        $this->load->model(['dynamic_model', 'Products_Model', 'CategoryModel']);

    }

    public function get_ride_post() {

        $this->form_validation->set_rules('booking_type', 'Booking Type', 'required|trim');
        $this->form_validation->set_rules('pickup_date_time', 'Pickup Date Time', 'required|trim');
        $this->form_validation->set_rules('pickup_lat_long', 'Pickup latitude longitude', 'required|trim');

        if($this->form_validation->run() == FALSE) {
            $response = ['status' => false, 'message' => strip_tags(validation_errors()), 'data' => []];
        } else {
            $user_id = $this->input->post('user_id');
            $order_type = $this->input->post('order_type');
            // $booking_type = $this->input->post('booking_type');
            $pickup_date_time = $this->input->post('pickup_date_time');
            // $pickup_location = $this->input->post('pickup_location');
            // $drop_location = $this->input->post('drop_location');
            $pickup_lat_long = $this->input->post('pickup_lat_long');
            $drop_lat_long = $this->input->post('drop_lat_long');
            $distance = $this->input->post('distance');
            $return_date = $this->input->post('return_date')!='' && $this->input->post('return_date')!='null' ? $this->input->post('return_date') : '';
            $time1 = trim($this->post('time'));
            // $discount = 0;
            $total_days = 1;

            // $charges_type = $this->db->where('name', $order_type)->get('booking_types')->row_array();

            $toll_tax = 'Included'; // $charges_type['toll_tax'] == 0 ? 'Included' : 'Excluded';
            $parking = 'Included'; // $charges_type['parking'] == 0 ? 'Included' : 'Excluded';
            $night_charge = 'Included'; // $charges_type['night_charge'] == 0 ? 'Included' : 'Excluded';
            $state_tax = 'Included'; // $charges_type['state_tax'] == 0 ? 'Included' : 'Excluded';

            list($pickup_lat, $pickup_long) = explode(',', $pickup_lat_long);
            list($drop_lat, $drop_lng) = explode(',', $drop_lat_long);

            $distance = calculateDistance($pickup_lat, $pickup_long, $drop_lat, $drop_lng);
            $round_distance = $distance;
            if($return_date !='' && $return_date !='null' && $return_date !='false') {
                // Define two dates as strings
                $date1 = date('Y-m-d H:i:s', strtotime($pickup_date_time));
                $date2 = date('Y-m-d H:i:s', strtotime($return_date));

                // Convert the dates to timestamps
                $timestamp1 = strtotime($date1);
                $timestamp2 = strtotime($date2);

                // Calculate the difference in seconds
                $diff_in_seconds = $timestamp2 - $timestamp1;

                // Convert seconds to days
                $diff_in_days = ceil($diff_in_seconds / (60 * 60 * 24));

                // $total_days = $diff_in_days;

                $total_days = ($diff_in_days <= 1) ? 2 : ($diff_in_days+1);
                $round_distance = $distance * $total_days;

                // echo $diff_in_days;
                // echo "<br>";
                // echo $distance;
                // echo "<br>";
                // echo $total_days;
                // echo "<br>";
                // echo $round_distance;exit;

            }

            list($pickup_lat, $pickup_long) = explode(',', $pickup_lat_long);

            // Define a radius for nearby sellers (in kilometers)
            $radius = 500; // Example: 10 km

            // SQL query using Haversine formula to get sellers within the radius
            $query = "SELECT id, 
                (
                    6371 * acos(
                        cos(radians($pickup_lat)) * cos(radians(latitude)) * 
                        cos(radians(longitude) - radians($pickup_long)) + 
                        sin(radians($pickup_lat)) * sin(radians(latitude))
                    )
                ) AS distance 
                FROM sellers 
                WHERE status = 1
                HAVING distance < $radius 
                ORDER BY distance ASC";

            $results = $this->db->query($query)->result_array();

            $seller_ids = [];
            if(!empty($results)) {
                foreach($results as $result) {
                    $seller_ids[] = $result['id'];
                }
            }
            if(true) {
                $this->db->join('car_categories', 'car_categories.id = schedules.car_categories', 'RIGHT');
                $this->db->join('fuel_types', 'schedules.fuel_type = fuel_types.name')->where('fuel_types.status' , 1);
                $schedules = $this->db->select('schedules.*, car_categories.id as car_category_type, car_categories.car_type as car_category_name, car_categories.luggage_capacity, car_categories.car_image as car_image, car_categories.priority as car_category_id, car_categories.luggage_capacity as luggage_capacity, car_categories.seating_capacity as seating_capacity')
                    ->order_by('car_categories.id', 'ASC')->get('schedules')->result_array();

                $festival_price = false;
                
                if(!empty($schedules)) {
                    foreach($schedules as $data) {
                        $basic_fare = 0.00;
                        $tax_amount = 0.00;
                        $main_rate_per_km = 0.00;
                        $tax_percent = 0.00;

                        $service_charge = $data['service_charge'];

                        $cancellation_charge = $this->db->where('id', $user_id)->get('userdetails')->row()->cancel_charge ?? 0;
                        if ($distance > 0) {
    
                            $unit_price = (float)$data['rate_per_km'];
    
                            $main_rate_per_km = $data['rate_per_km'] * $distance; //  + $data['base_fare'] + $ride_min_amo;
    
                            $tax_percent = $data['taxes'];
    
                            $basic_fare = (float)($unit_price * $distance);

                            $extra_time_rate = 0;

                            if($data['start_date'] <= date('H:i:s') && $data['end_date']  >= date('H:i:s')) {
                                $extra_time_rate = $basic_fare*$data['festival_price']/100;
                            }
                            $basic_fare += $extra_time_rate;

                            $tax_amount = ((($basic_fare) * $tax_percent) / 100);
    
                            $rate_per_km = ($basic_fare) + $tax_amount; //  + $data['base_fare'] + $ride_min_amo;

                            $rate_per_km += $cancellation_charge;
        
                        }

                        $service_ch = ($rate_per_km * $service_charge) / 100;;

                        $rate_per_km += $service_ch;

                        if(isset($data['car_category_name'])) {
                            if($rate_per_km > 0) {
                                $lists[] = [
                                    "unit_price" => $unit_price,
                                    'distance' => round($round_distance, 2),
                                    "basic_fare" => $basic_fare,
                                    "extra_time_rate" => round($extra_time_rate,2),
                                    "tax_amount" => round($tax_amount,2),
                                    "rate_per_km" => round($rate_per_km,2),
                                    "service_charge_percent" => round($service_charge,2),
                                    "service_charge" => round($service_ch,2),
                                    
                                    "cancellation_charges" => round($cancellation_charge,2), // Last Cancellation Charge
                                    "cancellation_charge" => strval($data['cancellation_charges'] ?? 0),
                                    
                                    'car_category_id' => $data['car_category_id'],
                                    'vendor_id' => "0",
                                    'car_image' => base_url($data['car_image']),
                                    'cartype' => $data['car_category_name'] ?? '',
                                    'carmodel' => $data['car_model_name'] ?? '',
                                    "amount" => round($rate_per_km,2),
                                    "tax_percent" => $tax_percent,
                                    "main_amount" => round($rate_per_km,2),
                                    "taxi_id" => strval($vehicle['id'] ?? ($data['car_category_type']??0)),
                                    
                                    "main_rate_per_km" => round(0,2),
                                    "base_fare" => strval($data['base_fare'] ?? 0),
                                    "min_fare" => strval($data['min_fare'] ?? 0),
                                    "time_cahrge" => $data['ride_min_amo'],
                                    "time_in_min" => $time1,
                                    "car_categories" => $data['car_model_name'] ?? $data['car_category_name'],
                                    "admin_commission" => strval(($rate_per_km*$data['admin_commission']/100)),
                                    "gst" => strval($data['taxes'] ?? 0),
                                    "serge" => "Not Available",
                                    "surge_charge" => [],
                                    "festival_price" => $festival_price,
                                    "toll_tax" => $toll_tax,
                                    "parking" => $parking,
                                    "night_charge" => $night_charge,
                                    "state_tax" => $state_tax,
                                    'fuel_type' => $data['fuel_type'],
                                    'seating_capacity' => strval($data['seating_capacity']),
                                    'insurance_expiry' => "",
                                    'pollution_expiry' => "",
                                    'vehicle_no' => "",
                                    'luggage_carrier' => "",
                                    
                                    'extra_price' => strval($unit_price),
                                    "luggage_capacity" => $data['luggage_capacity'] ?? ""
                                ];
                            }
                        }
                    }
                }
                if(!empty($lists)) {
                    usort($lists, function ($a, $b) {
                        return $a['car_category_id'] <=> $b['car_category_id'];
                    });
                }
                // }
                $response = ['status' => true, 'nessage' => 'Get Rides', 'data' => $lists, 'sellers' => $results];
            } else {
                $response = ['status' => false, 'nessage' => 'No Rides Available', 'data' => [], 'sellers' => []];
            }


        }
        
        $this->response($response, REST_Controller::HTTP_OK);

    }

    public function update_booking_payment_post() {
        $id = $this->input->post('id');
        $user_id = $this->input->post('user_id');
        $amount = $this->input->post('amount');
        $transaction_id = $this->input->post('transaction_id');
        $payment_mode = $this->input->post('payment_mode');
        $payment_type = $this->input->post('payment_type');



        $postArr = [
            'user_id' => $user_id,
            'booking_id' => $id,
            'amount' => $amount,
            'payment_mode' => $payment_mode,
            'payment_type' => $payment_type,
            'transaction_id' => $transaction_id,
        ];

        $this->db->where('id', $id)->update('bookingdetails', [
            'status' => 'pending',
            'is_paid_advance' => 1,
            'paid_amount' => $amount,
            'transaction' => $transaction_id,
        ]);

        $this->db->insert('user_transactions', $postArr);

        if(strtolower($payment_mode) == 'wallet') {

            $user = $this->db->where('id', $user_id)->get('userdetails')->row_array();
            if($user['wallet_amount'] >= $amount) {
                $this->db->set('wallet_amount', 'wallet_amount - ' . $amount, FALSE)->where('id', $user_id)->update('userdetails');
    
                $insert = [
                    'user_id' => $user_id,
                    'amount' => $amount,
                    'transaction_id' => time(),
                    'sign' => 'debit'
                ];
                $this->db->insert('user_wallet_transactions', $insert);
                $response = ['status' => true, 'message' => 'Booking payment updated success', 'data' => []];

                $this->response($response, REST_Controller::HTTP_OK);
            } else {
                $response = ['status' => false, 'message' => 'Insufficient wallet balance', 'data' => []];

                $this->response($response, REST_Controller::HTTP_OK);
            }

        } else {
            $response = ['status' => true, 'message' => 'Booking payment updated success', 'data' => []];

            $this->response($response, REST_Controller::HTTP_OK);
        }

    }

}
