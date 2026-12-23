<?php

class LoginApiModel extends CI_Model {
    public function __construct(){
     
        $this->table_name = '';
        $this->logged_in_with='';
        $this->response=array();
    }

    public function getRows($data,$login_type,$firebase_token){
     if($login_type == 1){
         $this->table_name = 'Doctors';
         $this->logged_in_with ='Doctor';
     }
     else {
       $this->table_name = 'Patients';
       $this->logged_in_with ='Patient';
     }
     //print_r($data); //die();
     if($data['email']){
        $this->db->select("*");
        $this->db->from($this->table_name);
        $this->db->where('email',$data['email']);
        $data1 = $this->db->get()->row();
     }
     
     //(empty($data1))?$count=0:$count = count($data1);


     if($data1)
     {
      if($data['password'] == $data1->password)
      {

      $notification = array('Firebase_token'=>$firebase_token);

      $this->db->where('id',$data1->id);
      $this->db->update($this->table_name,$notification);

      $this->db->select("*");
      $this->db->from($this->table_name);
      $this->db->where('email',$data['email']);
      $data2 = $this->db->get()->row();

      $this->response['status'] = 1;
      $this->response['message'] = 'Login successfully';
      $this->response['data'] = $data2;
      $this->response['logged_as'] =$this->logged_in_with;   
      }
      else
      {
      $this->response['status'] = 0;
      $this->response['message'] = 'Invid credentials';
      }
      
     }

     else 
     {
        $this->response['status'] = 1;
        $this->response['message'] = 'Email Not Registered';
     }
     return $this->response;
    }

    public function getPhoneRows($data,$login_type,$firebase_token){
     if($login_type == 1){
         $this->table_name = 'Doctors';
         $this->logged_in_with ='Doctor';
     }
     else {
       $this->table_name = 'Patients';
       $this->logged_in_with ='Patient';
     }
     //print_r($data); //die();
     if($data['phone_number']){
        $this->db->select("*");
        $this->db->from($this->table_name);
        $this->db->where('phone_number',$data['phone_number']);
        $data1 = $this->db->get()->row();
     }
     
     //(empty($data1))?$count=0:$count = count($data1);


     if($data1)
     {
      if($data['password'] == $data1->password)
      {

      $notification = array('Firebase_token'=>$firebase_token);

      $this->db->where('id',$data1->id);
      $this->db->update($this->table_name,$notification);

      $this->db->select("*");
      $this->db->from($this->table_name);
      $this->db->where('phone_number',$data['phone_number']);
      $data2 = $this->db->get()->row();


      $this->response['status'] = 1;
      $this->response['message'] = 'Login successfully';
      $this->response['data'] = $data2;
      $this->response['logged_as'] =$this->logged_in_with;   
      }
      else
      {
      $this->response['status'] = 0;
      $this->response['message'] = 'Invid credentials';
      }
      
     }

     else 
     {
        $this->response['status'] = 1;
        $this->response['message'] = 'Phone number Not Registered';
     }
     return $this->response;
    }

    public function insert_patient($data){
       $this->db->insert('Patients',$data);
       $insert_id = $this->db->insert_id();
       $this->db->select("*");
       $this->db->from('Patients');
       $this->db->where('id',$insert_id);
       $data = $this->db->get()->row();
       if($this->db->affected_rows() >0) {
         return $data;
       }
       else {
        return false;
       }
       
    }


    public function insert_doctor($data){
       $this->db->insert('Doctors',$data);
       $insert_id = $this->db->insert_id();
       $this->db->select("*");
       $this->db->from('Doctors');
       $this->db->where('id',$insert_id);
       $data = $this->db->get()->row();
       if($this->db->affected_rows() >0) {
          return $data;
       }
       else {
          return false;
       }
    }


    public function checkEmail($email,$slug){
        if($slug == 1){
            $table = 'Patients';
        }
        else {
            $table = 'Doctors';
        }
        
        $this->db->select("*");
        $this->db->from($table);
        $this->db->where('email',$email);
        $data = $this->db->get()->result();
        
        if(!empty($data)){
         if(count($data)>0){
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


    public function checkPhoneNumber($phone_number)
    {

      $this->db->select("*");
      $this->db->from('registers');
      $this->db->where('user_phone',$phone_number);
      $count = $this->db->get()->num_rows();

      if($count > 0){
        return true;
      }
      else {
        return false;
      }
    }

    // public function changePassword($phone_number,$password,$user_type)
    // {
    //   if($user_type == 1){
    //     $table = 'Doctors';
    //   }
    //   else {
    //     $table = 'Patients';
    //   }
    //   $this->db->select("*");
    //   $this->db->from($table);
    //   $this->db->where('phone_number',$phone_number);
    //   $count = $this->db->get()->num_rows();
      
    //   if($count <= 0){
    //   return false;
    //   }
    //   else {
    //   $this->db->where('phone_number',$phone_number);
    //   $this->db->update($table, array('password'=>$password));
      
    //   return true;
    //   }
    // }
    
    public function UpdateOtp($data){
        $this->db->where('user_phone',$data['user_phone']);
        $this->db->update('registers', array('otp'=>$data['otp']));
        return true;
    }

    public function checkContact($contact,$slug){
        if($slug == 1){
            $table = 'Patients';
        }
        else {
            $table = 'Doctors';
        }
        $this->db->select("*");
        $this->db->from($table);
        $this->db->where('phone_number',$contact);
        $data = $this->db->get()->result();
        if(!empty($data)){
         if(count($data)>0){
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

    public function get_department(){
        $this->db->select("*");
        $this->db->from('Department');
        $data = $this->db->get()->result();
        if(!empty($data)){
          return $data;
        }
        else{
          return false;
        }
    }

    public function checkEmailAvailable($email,$login_type){

        if($login_type == 1){
         $table = 'Doctors' ;
        }
        else{
          $table = 'Patients' ;
        }
        $this->db->select('*');
        $this->db->from($table);
        $this->db->where('email',$email);
        $data = $this->db->get()->result();
        $count = count($data);

        if($count>0) {
            return true;
        }
        else{
            return false;
        }
        
    }

    public function drSittingSlot($id){
        $this->db->select('allow_to_book');
        $this->db->from('Doctors');
        $this->db->where('id',$id);
        $data = $this->db->get()->row();
        //print_r($data); die();
        return $data;
    }
    
}