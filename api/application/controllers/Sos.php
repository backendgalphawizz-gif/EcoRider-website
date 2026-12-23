<?php
require APPPATH . 'libraries/REST_Controller.php';


class Sos extends REST_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Sos_model');
    }


    public function trigger_post()
    {
        $user_id   = $this->input->post('user_id');
        $user_type = $this->input->post('user_type') ?: 'passenger';
        $trip_id   = $this->input->post('trip_id');
        $latitude  = $this->input->post('latitude');
        $longitude = $this->input->post('longitude');
        $address   = $this->input->post('address');

        $location_data = [
            'lat'     => $latitude,
            'lng'     => $longitude,
            'address' => $address
        ];

        if (empty($user_id)) {
            return $this->response([
                'status'  => 'error',
                'message' => 'Missing user ID'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }

        if (!in_array($user_type, ['passenger', 'driver'])) {
            return $this->response([
                'status'  => 'error',
                'message' => 'Invalid user type'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }

        try {
            $result = $this->Sos_model->trigger_sos($user_id, $user_type, $trip_id, $location_data);

            return $this->response([
                'status'    => 'success',
                'message'   => 'SOS alert has been sent to your emergency contacts.',
                'alert_id'  => $result['log_id'] ?? null,
                'user_type' => $result['user_type'] ?? $user_type
            ], REST_Controller::HTTP_OK);
        } catch (Exception $e) {
            return $this->response([
                'status'  => 'error',
                'message' => 'Failed to trigger SOS: ' . $e->getMessage()
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function getEmergency_numbers_post()
    {
        $numbers = $this->Sos_model->get_emergency_numbers();

        return $this->response([
            'status' => 'success',
            'data'   => $numbers
        ], REST_Controller::HTTP_OK); 
    }


    public function trigger_passenger_post()
    {
        $_POST['user_type'] = 'passenger';
        $this->trigger_post();
    }


    public function trigger_driver_post()
    {
        $_POST['user_type'] = 'driver';
        $this->trigger_post();
    }
}
