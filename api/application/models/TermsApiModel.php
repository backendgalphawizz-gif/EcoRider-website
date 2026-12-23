<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class TermsApiModel extends CI_Model {

  public function __construct() {
      parent::__construct();
        
        // Load the database library
        $this->load->database();
        
  }

  public function terms_conditions(){
        $this->db->select("*");
        $this->db->from('pageapp');
        $this->db->where('id','3');
        return $this->db->get()->row();
  }

  public function privacy_policy(){
        $this->db->select("*");
        $this->db->from('pageapp');
        $this->db->where('id','2');
        return $this->db->get()->row();
  }

  public function help_data(){
        $this->db->select("*");
        $this->db->from('pageapp');
        $this->db->where('id','1');
        return $this->db->get()->row();
  }


  public function privacy_policy_data(){
        $this->db->select("*");
        $this->db->from('privacy_policy');
        return $this->db->get()->row();
  }
    public function one_page($id)
        {
            $q = $this->db->query("select * from `pageapp` WHERE id = ".$id);
            return $q->row();
        }

    
}