<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');



// Load the Rest Controller library

require APPPATH . '/libraries/REST_Controller.php';



class Page extends REST_Controller {



    public function __construct() {

        parent::__construct();

        $this->load->model('user');

        $this->load->model('CategoryModel');

        $this->load->model('AddressModel');

        $this->load->model('NotificationApiModel');

        $this->load->model('TermsApiModel');

        $this->load->model('dynamic_model');

        $this->load->library('email');

        $this->load->library('session');

    }

  
    public function About_get(){

      $data = $this->TermsApiModel->one_page('2');

      if($data){
         // $product_description= str_replace(array("\n", "\r"), '',$data->pg_descri);
         // $product_description=strip_tags($product_description);
         // $data->pg_descri= $product_description;
        $this->response([
            'status' => TRUE,
            'message' =>'About data',
            'data'=> $data
        ], REST_Controller::HTTP_OK); 
      }

      else{
        $this->response([
            'status' => False,
            'message' =>'Unable to find'
        ], REST_Controller::HTTP_OK); 
      }

    }


    public function terms_get(){

      $data = $this->TermsApiModel->one_page('3');
      /*$product_description= str_replace(array("\n", "\r"), '',$data->pg_descri);
         $product_description=strip_tags($product_description);
         $data->pg_descri= $product_description;
*/
      if($data){
        $this->response([
            'status' => TRUE,
            'message' =>'Terms Conditions data',
            'data'=> $data
        ], REST_Controller::HTTP_OK); 
      }

      else{
        $this->response([
            'status' => False,
            'message' =>'Unable to find'
        ], REST_Controller::HTTP_OK); 
      }

    }
        public function privacy_policy_get(){

      $data = $this->TermsApiModel->one_page('1');
     /* $product_description= str_replace(array("\n", "\r"), '',$data->pg_descri);
         $product_description=strip_tags($product_description);
         $data->pg_descri= $product_description;*/
      if($data){
        $this->response([
            'status' => TRUE,
            'message' =>'Privacy data',
            'data'=> $data
        ], REST_Controller::HTTP_OK); 
      }

      else{
        $this->response([
            'status' => False,
            'message' =>'Unable to find'
        ], REST_Controller::HTTP_OK); 
      }

    }

    public function return_policy_get(){

      $data = $this->TermsApiModel->one_page('5');
     /* $product_description= str_replace(array("\n", "\r"), '',$data->pg_descri);
         $product_description=strip_tags($product_description);
         $data->pg_descri= $product_description;*/
      if($data){
        $this->response([
            'status' => TRUE,
            'message' =>'Return Policy data',
            'data'=> $data
        ], REST_Controller::HTTP_OK); 
      }

      else{
        $this->response([
            'status' => False,
            'message' =>'Unable to find'
        ], REST_Controller::HTTP_OK); 
      }

    }

     public function GetBanner_get(){
        $data = $this->db->query("select * from banner where slider_status='1'")->result();
        if($data){
            $this->response([
            'status' => TRUE,
            'message' => 'Banner Successfully Show ',
            'data'=>$data,
            ], REST_Controller::HTTP_OK);
        }else{
            $this->response([
            'status' => FALSE,
            'message' => 'Not found',
            'data'=>"",
            ], REST_Controller::HTTP_OK);
        }
    }

        public function mega_sale_banner_get(){
        $data = $this->db->query("select * from slider")->result();
        if($data){
            $this->response([
            'status' => TRUE,
            'message' => 'Banner Successfully Show ',
            'data'=>$data,
            'image_path'=>'/uploads/sliders/',
            ], REST_Controller::HTTP_OK);
        }else{
            $this->response([
            'status' => FALSE,
            'message' => 'Not found',
            'data'=>"",
            ], REST_Controller::HTTP_OK);
        }
    }

      public function get_top_banner_get(){
        $data = $this->db->query("select * from top_banner")->result();
        if($data){
            $this->response([
            'status' => TRUE,
            'message' => 'Banner Successfully Show ',
            'data'=>$data,
            ], REST_Controller::HTTP_OK);
        }else{
            $this->response([
            'status' => FALSE,
            'message' => 'Not found',
            'data'=>"",
            ], REST_Controller::HTTP_OK);
        }
    }

  public function get_tow_banner_get(){
        $data = $this->db->query("select * from two_banner")->result();
        if($data){
            $this->response([
            'status' => TRUE,
            'message' => 'Banner Successfully Show ',
            'data'=>$data,
            ], REST_Controller::HTTP_OK);
        }else{
            $this->response([
            'status' => FALSE,
            'message' => 'Not found',
            'data'=>"",
            ], REST_Controller::HTTP_OK);
        }
    }

      public function offer_image_get(){
        $data = $this->db->query("select * from offer_banner")->result();
        if($data){
            $this->response([
            'status' => TRUE,
            'message' => 'Banner Successfully Show ',
            'data'=>$data,
            ], REST_Controller::HTTP_OK);
        }else{
            $this->response([
            'status' => FALSE,
            'message' => 'Not found',
            'data'=>"",
            ], REST_Controller::HTTP_OK);
        }
    }



    public function get_rules_regutlation_get(){
      $data = $this->db->query("select * from ruels")->result();
      if($data){
          $this->response([
          'status' => TRUE,
          'message' => 'Successfully Show ',
          'data'=>$data,
          ], REST_Controller::HTTP_OK);
      }else{
          $this->response([
          'status' => FALSE,
          'message' => 'Not found',
          'data'=>"",
          ], REST_Controller::HTTP_OK);
      }
  }



  public function faq_get(){
    $data = $this->db->query("select * from need_help")->result();
    if($data){
        $this->response([
        'status' => TRUE,
        'message' => 'Successfully Show ',
        'data'=>$data,
        ], REST_Controller::HTTP_OK);
    }else{
        $this->response([
        'status' => FALSE,
        'message' => 'Not found',
        'data'=>"",
        ], REST_Controller::HTTP_OK);
    }
}
  
  public function get_user_pages_get($slug) {
    $this->db->where('slug', $slug);
    $data = $this->db->select('*')->get('user_static_pages')->result_array();
    $this->response([
      'status' => TRUE,
      'message' =>'User static pages',
      'data'=> $data
    ], REST_Controller::HTTP_OK); 
  }

} 