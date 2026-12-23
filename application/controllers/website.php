<?php
    if (!defined('BASEPATH'))
        exit('No direct script access allowed');

    class Website extends CI_Controller
    {
        
        public function __construct()
        {
            
            parent::__construct();
            $this->load->helper(array(
                'form',
                'url'
            ));
            $this->load->helper('date');
            $this->load->helper('file');
            $this->load->helper('general_helper');
            $this->load->library('form_validation');
            $this->load->model('Model_admin', 'home');
            $this->load->database();
            $this->load->library('session');
            $this->load->library('image_lib');
            $this->load->helper('cookie');
            $this->load->helper('url');
            $this->load->library('email');
            session_start();
        }
        
           public function index()
        {
            $this->load->view('landing.php');
        }
        
        
}