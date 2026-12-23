<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Paytm extends CI_Controller
{

	public function __construct()
	{ 
        require_once("paytm/lib/config_paytm.php");
        require_once("paytm/lib/encdec_paytm.php");
		parent::__construct();
		// Allow from any origin
	if (isset($_SERVER['HTTP_ORIGIN'])) {
        header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
        header('Access-Control-Allow-Credentials: true');
        header('Access-Control-Max-Age: 86400');    // cache for 1 day
    }

	// Access-Control headers are received during OPTIONS requests
	if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {

		if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD']))
			header("Access-Control-Allow-Methods: GET, POST, OPTIONS");         

		if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']))
			header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");

		exit(0);
	}
	}
	
	public function getChecksum(){
	    
	   	$postdata = file_get_contents("php://input");
		$request = json_decode($postdata); 
	 
		$result = array();
		$result['success'] = false;
		$result['message'] = 'Something went wrong.'; 
		 
	    $paramList = array(); 

	    
	    $paramList["MID"] = $request->MID;
        $paramList["ORDER_ID"] =$request->ORDER_ID;
        $paramList["CHANNEL_ID"] = $request->CHANNEL_ID;
        $paramList["CUST_ID"] = $request->CUST_ID;
        $paramList["MOBILE_NO"]=$request->MOBILE_NO;
        $paramList["EMAIL"]=$request->EMAIL;
        $paramList["TXN_AMOUNT"] = $request->TXN_AMOUNT;
        $paramList["WEBSITE"] = $request->WEBSITE;
        $paramList["INDUSTRY_TYPE_ID"] = $request->INDUSTRY_TYPE_ID;
        $paramList["CALLBACK_URL"] =$request->CALLBACK_URL;
	    $result['checkSum'] = getChecksumFromArray($paramList,PAYTM_MERCHANT_KEY); 
	    /*$isValidChecksum = verifychecksum_e($paramList, PAYTM_MERCHANT_KEY, $result['checkSum']); //will return TRUE or FALSE string.
        if ($isValidChecksum===TRUE){
            $result['success'] = true;
            $result["IS_CHECKSUM_VALID"] = "Y";
        } else{
            $result["IS_CHECKSUM_VALID"] = "N";
            $result['success'] = false;
        }*/
            $result['success'] = true;

		 $result['paramList'] = $paramList;
	    $result['message'] = 'Success';
		
	    header('Content-Type: application/json');
		echo json_encode($result);
	    
	} 
	
	
}