<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

// Load the Rest Controller library
require APPPATH . 'libraries/REST_Controller.php';

class Contact extends REST_Controller
{

	public function __construct()
	{
		parent::__construct();

		$this->load->Model('ContactModel');
	}

	public function contact_email_post(){
		$user_id = strip_tags($this->post('user_id'));
		$name = strip_tags($this->post('name'));
		$email = strip_tags($this->post('email'));
		$description = strip_tags($this->post('description'));
		$userData = array(
			'user_id' => $user_id,
			'name' => $name,
			'email' => $email,
			'description' => $description,
		);
		$insert = $this->db->insert("contact_details", $userData);
		if ($insert) {
			$this->response([

				'status' => TRUE,

				'message' => 'Save Succesfully',

			], REST_Controller::HTTP_OK);

		} else {

			$this->response([

				'status' => FALSE,

				'message' => 'No results found'

			], REST_Controller::HTTP_OK);
		}
	}

	public function get_support_lists_post() {
		$user_id = strip_tags($this->post('user_id'));

		$data = $this->db->where('user_id', $user_id)->get("contact_details")->result_array();
		if ($data) {
			$this->response([

				'status' => TRUE,

				'message' => 'Support Succesfully',

				'data' => $data

			], REST_Controller::HTTP_OK);

		} else {

			$this->response([

				'status' => FALSE,

				'message' => 'No results found',

				'data' => []

			], REST_Controller::HTTP_OK);
		}
	}

}






// $message = '<h2>Contact Email</h2>';
// $message .= '<div class="container">
// <label>Email Address:</label>
// <p>'.$send_data['email'].'</p>
// </div>';


