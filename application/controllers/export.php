<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Export extends CI_Controller
{

	public function __construct()
	{
    	parent::__construct();
    	$this->load->helper(array('form', 'url'));
    	$this->load->helper('date');
    	$this->load->helper('file');
    	$this->load->library('form_validation');
    	$this->load->model('Model_admin','home');
    	$this->load->database();
    	$this->load->library('session');
    	$this->load->library('image_lib');
    	$this->load->helper('cookie');
    	$this->load->helper('url');
    	$this->load->library('email');
    	session_start();
	}

	// public function index()
	// {
	//     $driver = $this->db->query("Select * from driver_details")->result();
	//    		$export = array();
	// 	$export[] =array( 
	// 	    'Id',
	// 	    'Name',
	// 	    'Username' ,
	// 	    'Password',
	// 		'MobileNo',
	// 		'Email' ,
	// 		'Vehicle Number',
	// 		'License Number',
	// 		'Vehicle Rc Number',
	// 		'Vehicle Insurance Number',
	// 		'Car Type',
	//     );
	// 	header("Pragma: public");
	// 	header("Expires: 0");
	// 	header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
	// 	header("Content-Type: application/force-download");
	// 	header("Content-Type: application/octet-stream");
	// 	header("Content-Type: application/download");
	// 	header("Content-Disposition: attachment;filename=cabservices".time().".csv");
	// 	header("Content-Transfer-Encoding: binary");
		
	// 	$df = fopen("php://output", 'w');
	// 	/*	array_walk($driver, function($row) use ($df) {
	// 		fputcsv($df, $row);
	// 	});*/
	
	// 	$i=1;
	// 	foreach($driver as $row){
		    
		    
	// 	    $export[] = array(
	// 	        'id'        =>$i, 
	// 	        'name'      =>  $row->name,
	// 	        'username'  =>  $row->username,
	// 	        'password'  =>  $row->password,
	// 	        'phone'         =>  $row->phone,
	// 	        'email'         =>  $row->email,
	// 	        'car_no'        =>  $row->car_no,
	// 	        'license_no'    =>  $row->license_no,
	// 	        'rc_no'         =>  $row->rc_no,
	// 	        'insurance_no'  =>  $row->insurance_no,
	// 	        'cartype'       =>  $row->car_type,
	// 	    );
	// 	    $i++;
	// 	}
	// 	array_walk($export, function($rows) use ($df) {
	// 		fputcsv($df, $rows);
	// 	});
	// 	fclose($df);
	// }

	public function index()
	{
		$this->load->library('export_handler');
		
		$headers = array(
			'Id',
			'Name',
			'Username',
			'Password',
			'Mobile No',
			'Email',
			'Vehicle Number',
			'License Number',
			'Vehicle RC Number',
			'Vehicle Insurance Number',
			'Car Type',
		);

		$query = "SELECT id, name, username, password, phone, email, car_no, license_no, rc_no, insurance_no, car_type FROM driver_details ORDER BY id DESC";
		
		$this->export_handler->stream_csv($query, 'cabservices', $headers);
	}

	public function import(){
	      $this->load->view('import_excel',array('error'=>''));
	}
	public function importdata(){
	    $filename=$_FILES["import_file"]["tmp_name"];
		if($_FILES["import_file"]["size"] > 0)
		  {
		     
			//echo "<pre>";
			$file = fopen($filename, "r");
			  $count = 0 ;
			   
			 while (($csvData = fgetcsv($file, 10000, ",")) !== FALSE)
			 {
			    $export = array();
			    $update = array();
				if($count != 0 ){
				   
				    $c = $this->db->query("select * from driver_details where phone='".$csvData[4]."'")->result_array();
				    $car = $this->db->query("SELECT * FROM `car_categories` where car_type like '%".$csvData[10]."%'")->row();
				    if(count($c) > 0){	
						
				    $export = array(
        		        "name"      =>  $csvData[1],
                            "user_name"  =>  $csvData[2],
                            //"password"  =>  $csvData[3],
                            "phone"         =>  $csvData[4],
                            "email"         =>  $csvData[5],
                            "car_no"        =>  $csvData[6],
                            "license_no"    =>  $csvData[7],
                            "rc_no"         =>  $csvData[8],
                            "car_type_id"   =>  $car->id,
                            "insurance_no"  =>  $csvData[9],
                            "address"=>'',
                            "gender"=>'',
                            "dob"=>'',
                            "anniversary_date"=>'',
                            "wallet_amount"=>'',
                            "user_status"=>'',
                            "type"=>'',
                            "rating"=>0,
                            "device_id"=>'1',
                            "car_type"       =>  $csvData[10],
        		    );
        		       $this->db->where('phone',$csvData[4]);
				      $this->db->update("driver_details",$export); 
				    }else{
				        $update= array(
            		        "name"      =>  $csvData[1],
                            "user_name"  =>  $csvData[2],
                            "password"  =>  $csvData[3],
                            "phone"         =>  $csvData[4],
                            "email"         =>  $csvData[5],
                            "car_no"        =>  $csvData[6],
                            "license_no"    => $csvData[7],
                            "rc_no"         =>  $csvData[8],
                            "car_type_id"=>        $car->id,
                            "insurance_no"  => $csvData[9],
                            "address"=>'',
                            "gender"=>'',
                            "dob"=>'',
                            "anniversary_date"=>'',
                            "wallet_amount"=>'',
                            "user_status"=>'',
                            "type"=>'',
                            "rating"=>0,
                            "device_id"=>'1',
                            "car_type"       =>  $csvData[10],
            		    );
            		  
            		    $this->db->insert("driver_details",$update);
            		       
            		   
				    }
				}
				$this->session->set_flashdata('item','done');
			    $count++;
			 }
			fclose($file);
		} 
		redirect("admin/import");
	}

}


/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
?>