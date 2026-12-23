<?php

class AdminLoginModel extends CI_Model {

    public function __construct() 
     {
           parent::__construct(); 
           $this->load->database();
     }
    public function CheckAdmin($data){
        $data['Password'] = md5($data['Password']);   
        $this->db->select('*');
        $this->db->from('admin');
        $this->db->where($data);

        $data = $this->db->get()->result();
       //echo $this->db->last_query();die;


        $this->session->set_userdata('admin',$data);
        if(count($data) > 0){
            return true;
        }
        else {
            return false;
        } 
    }

    public function checkEmailAvailable($user_email){
        $this->db->select("*");
        $this->db->from('registers');
        $this->db->where('user_email',$user_email);
        $data = $this->db->get()->row();
        $response = array();
        $response['user_fullname'] = $data->user_fullname;
        $response['firstname'] = $data->firstname;
        //$var = count($data);
        // if($data > 0){
        //     $response['status']=true;
        // }
        // else {
        //     $response['status']=false;
        // }

        return $response;
    }


    public function changePassword($password,$email){
      
        $update_data = array('user_password'=>md5($password));
        $this->db->where('user_email',$email);
        $this->db->update('registers',$update_data);
        
        // echo $this->db->last_query();exit;
        return true;
    }

    public function getAdminProfile($id){

        $this->db->select('*');
        $this->db->from('admin');
        $this->db->where('id',$id);
        $data = $this->db->get()->row();
        
        return $data;
    }

    public function updateAdmin($data,$id)
    {
       $this->db->where('id',$id);
       $this->db->update('admin',$data);
      
       return true;
    }

    public function updatePassword($data,$id){
     $array = array('Password'=>md5($data));
     $this->db->where('id',$id);
     $this->db->update('admin',$array);
    
    
     return true;
    }

    public function checkOldPassword($old_password,$id){
      $this->db->select("*");
      $this->db->from('admin');
      $this->db->where('Password',md5($old_password));
      $data = $this->db->get()->result();
      
      if(!empty($data)){
      if(count($data) > 0){
          return true;
      }
      else {
          return false;
      }
    }
    else {
        return false;
    }
    }



    // public function isLoggedIn(){
    //     if(!empty())
    // }
}