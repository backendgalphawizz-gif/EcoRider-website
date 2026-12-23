<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

// Load the Rest Controller library

require APPPATH . 'libraries/REST_Controller.php';

class Products extends REST_Controller
{

    public function __construct()
    {

        parent::__construct();

        // Load the user model
        date_default_timezone_set("Asia/Calcutta");

        $this->load->model('Products_Model');

        $this->load->model('dynamic_model');

        $this->load->model('CategoryModel');

    }

    public function products_get($id)
    {

        // Validate the post data

        if (!empty($id)) {

            $product = $this->Products_Model->SingleProduct($id);

            if (!empty($product)) {

                $array = explode(",", $product['thumbnails_image']);

                $product['images'] = $array;

            }

            if ($product) {

                // Set the response and exit

                $this->response([

                    'status' => true,

                    'message' => 'Single Products',

                    'data' => $product,

                ], REST_Controller::HTTP_OK);

            } else {

                // Set the response and exit

                //BAD_REQUEST (400) being the HTTP response code

                $this->response([

                    'status' => false,

                    'message' => 'Invalid Product Id.',

                ], REST_Controller::HTTP_BAD_REQUEST);

            }

        } else {

            // Set the response and exit

            $this->response("Provide an id", REST_Controller::HTTP_BAD_REQUEST);

        }

    }

    public function SubCategory_post()
    {

        $cat_id = $this->input->post('cat_id');

        if (!empty($cat_id)) {

            $product = $this->Products_Model->GetSubCategory($cat_id);

            //print_r($this->db->last_query());die;

            if ($product) {

                // Set the response and exit

                $this->response([

                    'status' => true,

                    'message' => 'SubCategory list.',

                    'data' => $product,

                ], REST_Controller::HTTP_OK);

            } else {

                // Set the response and exit

                //BAD_REQUEST (400) being the HTTP response code

                $this->response([

                    'status' => false,

                    'message' => 'Invalid product id.',

                ], REST_Controller::HTTP_BAD_REQUEST);

            }

        } else {

            // Set the response and exit

            $this->response("Provide an id", REST_Controller::HTTP_BAD_REQUEST);

        }

    }

    public function Reviews_post()
    {

        $id = $this->post('product_id');

        if (!empty($id)) {

            $product = $this->Products_Model->Get_User_Reviews($id);

            for ($i = 0; $i < count($product); $i++) {

                //$DateFormat = $product[$i]['time'];

                $product[$i]['rating'] = (int) $product[$i]['rating'];

                $product[$i]['time'] = date('d-m-Y', strtotime($product[$i]['time']));

                if ($product[$i]['user_fullname'] == null) {

                    $product[$i]['user_fullname'] = '';

                }

            }

            if ($product) {

                // Set the response and exit

                $this->response([

                    'status' => true,

                    'message' => 'Single Products',

                    'Products' => $product,

                ], REST_Controller::HTTP_OK);

            } else {

                // Set the response and exit

                //BAD_REQUEST (400) being the HTTP response code

                $this->response([

                    'status' => false,

                    'message' => 'Review not available.',

                ], REST_Controller::HTTP_OK);

            }

        } else {

            // Set the response and exit

            $this->response([

                'status' => false,

                'message' => 'Provide an id',

            ], REST_Controller::HTTP_BAD_REQUEST);

        }

    }

    public function AddReviews_post()
    {

        // if(!empty($this->session->userdata('user_id'))){

        $product_id = $this->post('product_id');

        $user_id = $this->post('user_id');

        $rating = $this->post('rating');

        $comment = $this->post('comments');

        print_r($_POST);
        die;
        $review_data = array('product_id' => $product_id, 'user_id' => $user_id, 'rating' => $rating, 'comment' => $comment);

        if ($product_id != '' && $user_id != '' && $rating != '' && $comment != '') {

            //print_r($review_data);die;
            if ($this->Products_Model->Post_User_Reviews($review_data) == 1) {

                $this->response([

                    'status' => true,

                    'message' => 'Review Inserted.',

                ], REST_Controller::HTTP_OK);

            } else if ($this->Products_Model->Post_User_Reviews($review_data) == 2) {

                $this->response([

                    'status' => true,

                    'message' => 'Review Updated.',

                ], REST_Controller::HTTP_OK);

            } else {

                $this->response([

                    'status' => false,

                    'message' => 'Unable To Add Reviews',

                ], REST_Controller::HTTP_BAD_REQUEST);

            }

        } else {

            $this->response([

                'status' => false,

                'message' => 'Provide Proper information',

            ], REST_Controller::HTTP_OK);

        }

    }

    public function Banner_get()
    {

        $data = $this->Products_Model->Banner();

        if ($data) {

            $this->response([

                'status' => true,

                'message' => 'Banner images',

                'data' => $data,

            ], REST_Controller::HTTP_OK);

        } else {

            $this->response([

                'status' => false,

                'message' => 'Banner images',

            ], REST_Controller::HTTP_OK);

        }

    }

    public function HomeProducts_get()
    {

        $data = $this->Products_Model->HomeProducts();

        if ($data) {

            $this->response([

                'status' => true,

                'message' => 'Home products',

                'data' => $data,

            ], REST_Controller::HTTP_OK);

        } else {

            $this->response([

                'status' => false,

                'message' => 'Product not found',

            ], REST_Controller::HTTP_OK);

        }

    }

    public function review_cou($pro_id)
    {

        $query = $this->db->query("select count(`products_id`) as pro_count from product_rating ");

        $cou = $query->row();

        return $cou->pro_count;
    }

    public function GetOffers_get()
    {

        $today_date = date("Y-m-d");
        $this->db->select('products.*,offers.*,unit.unit_name');

        $this->db->from('offers');

        $this->db->join('products', 'products.product_id=offers.product_id', 'left');

        $this->db->join('unit', 'unit.id=products.unit', 'left');

        $this->db->join('registers', 'registers.user_id=offers.user_id');

        $this->db->where("offers.to >=", $today_date);
        $data = $this->db->get()->result_array();

        //print_r($this->db->last_query());die;

        for ($i = 0; $i < count($data); $i++) {

            /*if($data[$i]['rating'] == NULL){

            $data[$i]['rating'] = 0;

            }*/

            if ($data[$i]['unit_name'] == null) {

                $data[$i]['unit_name'] = 0;

            }

            $product_price = !empty($data[$i]['price']) ? $data[$i]['price'] : '0';

            $discount_price = !empty($data[$i]['discount_price']) ? $data[$i]['discount_price'] : '0';

            $discount_type = $data[$i]['discount_type'];

            if (empty($discount_price)) {
                $new_price = $product_price;
            } else {

                if ($discount_type == 'percent') {

                    $f_save_price = $product_price * $discount_price / 100;
                    // print_r($f_save_price);die;

                    //$f_save_price=  number_format((float)$f_save_price, 2, '.', '');

                    $new_price = $product_price - $f_save_price;

                    //$data[$i]['new_price']=  number_format((float)$new_price, 2, '.', '');
                } else {

                    $new_price = $product_price - $discount_price;
                    //$data[$i]['new_price']=  number_format((float)$new_price, 2, '.', '');

                }
            }

            $data[$i]['new_price'] = $new_price;
            /*
            $data[$i]['product_description'] = str_replace("\r\n","", strip_tags( $data[$i]['product_description']));*/
            $data[$i]['rating'] = $this->review_cou($data[$i]['product_id']);

        }

        $this->response([

            'status' => true,

            'message' => 'Home products',

            'Product' => $data,

        ], REST_Controller::HTTP_OK);

    }

    public function Category_get()
    {

        $data = $this->Products_Model->GetAllCategory();

        if ($data) {

            $this->response([

                'status' => true,

                'message' => 'Categories list',

                'data' => $data,

                'base_url' => '/uploads/category/',
            ], REST_Controller::HTTP_OK);

        } else {

            $this->response([

                'status' => false,

                'message' => 'Categories not found',

            ], REST_Controller::HTTP_OK);

        }

    }

    public function search_post()
    {

        $content = $this->post('content');

        $product_data = $this->Products_Model->search($content);
        if (!empty($product_data)) {

            foreach ($product_data as $key) {

                $product_price = !empty($key['price']) ? $key['price'] : '0';

                $discount_price = !empty($key['discount_price']) ? $key['discount_price'] : '0';

                $discount_type = $key['discount_type'];

                if (empty($discount_price)) {
                    $new_price = $product_price;
                } else {

                    if ($discount_type == 'percent') {

                        $f_save_price = $product_price * $discount_price / 100;
                        // print_r($f_save_price);die;

                        //$f_save_price=  number_format((float)$f_save_price, 2, '.', '');

                        $new_price = $product_price - $f_save_price;

                        //$data[$i]['new_price']=  number_format((float)$new_price, 2, '.', '');
                    } else {

                        $new_price = $product_price - $discount_price;
                        //$data[$i]['new_price']=  number_format((float)$new_price, 2, '.', '');

                    }
                }

                $product_id = $key['product_id'];

                //  print_r($rating);die;
                $data[] = array(

                    'product_id' => $key['product_id'],

                    'product_name' => $key['product_name'],

                    'product_description' => $key['product_description'],

                    'product_image' => $key['product_image'],

                    'in_stock' => $key['in_stock'],

                    'price' => $key['price'],

                    'discount_price' => $key['discount_price'],

                    'discount_type' => $key['discount_type'],

                    'off_percentage' => $key['off_percentage'],

                    'quantity' => $key['quantity'],

                    'volume' => $key['volume'],

                    'net_weight' => $key['net_weight'],

                    'unit_name' => $key['unit_name'],

                    'unit_size' => $key['unit_size'],

                    'new_price' => $new_price,

                    'rating' => $this->review_cou($key['product_id']),

                );

            }

            $this->response([

                'status' => true,

                'message' => 'Search products',

                'data' => $data,

            ], REST_Controller::HTTP_OK);

        } else {

            $this->response([

                'status' => false,

                'message' => 'Product not found',

            ], REST_Controller::HTTP_OK);

        }

    }

    public function ProductByState_post()
    {

        $id = $this->post('state_id');

        $data = $this->Products_Model->GetProductByCategoryId($id);

        for ($i = 0; $i < count($data); $i++) {

            $array = explode(",", $data[$i]['thumbnails_image']);

            $data[$i]['images'] = $array;

        }

        if ($data) {

            $this->response([

                'status' => true,

                'message' => 'Products',

                'data' => $data,

            ], REST_Controller::HTTP_OK);

        } else {

            $this->response([

                'status' => false,

                'message' => 'Products not found',

            ], REST_Controller::HTTP_BAD_REQUEST);

        }

    }

    public function State_get()
    {

        $data = $this->Products_Model->GetAllState();

        if ($data) {

            $this->response([

                'status' => true,

                'message' => 'State list',

                'data' => $data,

            ], REST_Controller::HTTP_OK);

        }

    }

    public function ProductByCategory_post()
    {

        $id = $this->post('id');

        $user_id = $this->post('user_id');

        $data = $this->Products_Model->GetProductById($id, $user_id);

        for ($i = 0; $i < count($data); $i++) {

            if ($data[$i]['comment'] == null) {

                $data[$i]['comment'] = '';

            }

            if ($data[$i]['rating'] == null) {

                $data[$i]['rating'] = 0;

            }

        }

        for ($i = 0; $i < count($data); $i++) {

            $array = explode(",", $data[$i]['thumbnails_image']);

            $data[$i]['images'] = $array;

        }

        if (!empty($data)) {

            for ($i = 0; $i < count($data); $i++) {

                if (empty($data[$i]['wishlist_status'])) {

                    $data[$i]['wishlist_status'] = false;

                } else {

                    $data[$i]['wishlist_status'] = true;

                }

            }

        }

        if ($data) {

            $this->response([

                'status' => true,

                'message' => 'Products',

                "base_url" => 'https://ganguram.com/uploads/thum_image',

                'data' => $data,

            ], REST_Controller::HTTP_OK);

        } else {

            $this->response([

                'status' => false,

                'message' => 'Product not available in this category',

            ], REST_Controller::HTTP_BAD_REQUEST);

        }

    }

    public function getAllProduct_post()
    {

        $id = $this->post('location_id');

        $user_id = $this->post('user_id');

        $data = $this->Products_Model->GetAllProductById($id, $user_id);

        if (!empty($data)) {

            for ($i = 0; $i < count($data); $i++) {

                $array = explode(",", $data[$i]['thumbnails_image']);

                $data[$i]['images'] = $array;

                $data[$i]['rating'] = (int) $data[$i]['rating'];

            }

        }

        if (!empty($data)) {

            for ($i = 0; $i < count($data); $i++) {

                $data[$i]['product_description'] = str_replace(array("\n", "\r"), '', $data[$i]['product_description']);

            }

        }

        if (!empty($data)) {

            for ($i = 0; $i < count($data); $i++) {

                if (empty($data[$i]['wishlist_status'])) {

                    $data[$i]['wishlist_status'] = false;

                } else {

                    $data[$i]['wishlist_status'] = true;

                }

            }

        }

        for ($i = 0; $i < count($data); $i++) {

            if ($data[$i]['comment'] == null) {

                $data[$i]['comment'] = '';

            }

            if ($data[$i]['rating'] == null) {

                $data[$i]['rating'] = 0;

            }

        }

        if ($data) {

            $this->response([

                'status' => true,

                'message' => 'Products',

                'data' => $data,

            ], REST_Controller::HTTP_OK);

        } else {

            $this->response([

                'status' => false,

                'message' => 'Products not found',

            ], REST_Controller::HTTP_BAD_REQUEST);

        }

    }

    public function Filters_Post()
    {

        $filter_id = $this->post('filter_id');

        $user_id = $this->post('user_id');

        $data = $this->Products_Model->ProductSorting($filter_id, $user_id);

        for ($i = 0; $i < count($data); $i++) {

            if ($data[$i]['comment'] == null) {

                $data[$i]['comment'] = '';

            }

            if ($data[$i]['rating'] == null) {

                $data[$i]['rating'] = 0;

            }

        }

        if (!empty($data)) {

            for ($i = 0; $i < count($data); $i++) {

                if (empty($data[$i]['wishlist_status'])) {

                    $data[$i]['wishlist_status'] = false;

                } else {

                    $data[$i]['wishlist_status'] = true;

                }

            }

        }

        if ($data) {

            for ($i = 0; $i < count($data); $i++) {

                $array = explode(",", $data[$i]['thumbnails_image']);

                $data[$i]['images'] = $array;

            }

            $this->response([

                'status' => true,

                'message' => 'Products Filter',

                'data' => $data,

            ], REST_Controller::HTTP_OK);

        } else {

            $this->response([

                'status' => false,

                'message' => 'Invalid argument',

            ], REST_Controller::HTTP_OK);

        }

    }

    public function RangeFilter_post()
    {

        $starting = $this->post('starting');

        $ending = $this->post('ending');

        $data = $this->Products_Model->RangeFilter($starting, $ending);
        // print_r($this->db->last_query());die;

        if ($data) {

            $this->response([

                'status' => true,

                'message' => 'Products',

                'data' => $data,

            ], REST_Controller::HTTP_OK);

        } else {

            $this->response([

                'status' => false,

                'message' => 'Not Found',

            ], REST_Controller::HTTP_BAD_REQUEST);

        }

    }

    public function low_to_high_post()
    {

        $starting = $this->post('starting');

        $ending = $this->post('ending');

        $data = $this->Products_Model->low_to_high($starting, $ending);
        // print_r($this->db->last_query());die;

        if ($data) {

            $this->response([

                'status' => true,

                'message' => 'Products',

                'data' => $data,

            ], REST_Controller::HTTP_OK);

        } else {

            $this->response([

                'status' => false,

                'message' => 'Not Found',

            ], REST_Controller::HTTP_BAD_REQUEST);

        }

    }

    public function RatingFilter_get($id)
    {

        $data = $this->Products_Model->rating_filter($id);

        if ($data) {

            $this->response([

                'status' => true,

                'message' => 'Rating Products',

                'data' => $data,

            ], REST_Controller::HTTP_OK);

        } else {

            $this->response([

                'status' => false,

                'message' => 'Product Not Found',

            ], REST_Controller::HTTP_BAD_REQUEST);

        }

    }

    public function PincodeFilter_get($pincode)
    {

        $data = $this->Products_Model->pincode_filter($pincode);

        if ($data) {

            $this->response([

                'status' => true,

                'message' => 'Rating Products',

                'data' => $data,

            ], REST_Controller::HTTP_OK);

        } else {

            $this->response([

                'status' => false,

                'message' => 'Product Not Found',

            ], REST_Controller::HTTP_BAD_REQUEST);

        }

    }

    public function addWishList_post()
    {

        $product_id = $this->post('product_id');

        $user_id = $this->post('user_id');

        $wishlist_data = array('product_id' => $product_id, 'user_id' => $user_id);

        $data = $this->Products_Model->addWishList($wishlist_data);

        if ($data) {

            $this->response([

                'status' => true,

                'message' => $data,

            ], REST_Controller::HTTP_OK);

        } else {

            $this->response([

                'status' => false,

                'message' => $data,

            ], REST_Controller::HTTP_BAD_REQUEST);

        }

    }

    public function removeWishlist_post()
    {

        $product_id = $this->post('product_id');

        $user_id = $this->post('user_id');

        $condition = array('product_id' => $product_id, 'user_id' => $user_id);

        $this->db->where($condition);

        $this->db->delete('product_wishlist');

        if ($this->db->affected_rows() == 1) {

            $this->response([

                'status' => true,

                'message' => 'Wishlist removed successfully',

            ], REST_Controller::HTTP_OK);

        } else {

            $this->response([

                'status' => false,

                'message' => 'Wishlist not found',

            ], REST_Controller::HTTP_OK);

        }

    }

    public function getWishList_post()
    {

        $user_id = $this->post('user_id');

        $wishlist_data = array('user_id' => $user_id);

        $data = $this->Products_Model->getWishList($wishlist_data);

        for ($i = 0; $i < count($data); $i++) {

            if ($data[$i]['unit_name'] == null) {

                $data[$i]['unit_name'] = 0;

            }

            $product_price = !empty($data[$i]['price']) ? $data[$i]['price'] : '0';

            $discount_price = !empty($data[$i]['discount_price']) ? $data[$i]['discount_price'] : '0';

            $discount_type = $data[$i]['discount_type'];

            if (empty($discount_price)) {
                $new_price = $product_price;
            } else {

                if ($discount_type == 'percent') {

                    $f_save_price = $product_price * $discount_price / 100;
                    // print_r($f_save_price);die;

                    //$f_save_price=  number_format((float)$f_save_price, 2, '.', '');

                    $new_price = $product_price - $f_save_price;

                    //$data[$i]['new_price']=  number_format((float)$new_price, 2, '.', '');
                } else {

                    $new_price = $product_price - $discount_price;
                    //$data[$i]['new_price']=  number_format((float)$new_price, 2, '.', '');

                }
            }

            $data[$i]['new_price'] = $new_price;
            /*
            $data[$i]['product_description'] = str_replace("\r\n","", strip_tags( $data[$i]['product_description']));*/
            $data[$i]['rating'] = $this->review_cou($data[$i]['product_id']);

        }

        $this->response([

            'status' => true,

            'message' => 'Your wishlist',

            'data' => $data,

        ], REST_Controller::HTTP_OK);

    }

    public function GetAllRestaurant_get()
    {

        $data = $this->Products_Model->GetAllRestaurant();

        if ($data) {

            $this->response([

                'status' => true,

                'message' => 'All Restaurant',

                'data' => $data,

            ], REST_Controller::HTTP_OK);

        } else {

            $this->response([

                'status' => true,

                'message' => 'All Restaurant',

            ], REST_Controller::HTTP_OK);

        }

    }

    public function GetAllRestaurantNew_post()
    {

        $arg = array();
        $_POST = json_decode(file_get_contents("php://input"), true);
        if ($_POST) {
            $response = array();
            $page_no = (!empty($this->input->post('pageNumber'))) ? $this->input->post('pageNumber') : "1";
            $pageNumber = $page_no - 1;
            $limit = !empty($this->input->post('pageSize')) ? $this->input->post('pageSize') : 10;
            $offset = $limit * $pageNumber;
            $lat = $this->input->post('lat');
            $lang = $this->input->post('lang');
            $type = $this->input->post('type');
            $i = 0;
            if ($type == 'all') {

                $restaurant_data = $this->dynamic_model->getdatafromtable('users', array("user_type_id !=" => 1, 'user_status !=' => 0), '*', $limit, $offset);

                if (!empty($restaurant_data)) {

                    foreach ($restaurant_data as $p) {

                        //get rating data

                        $ave_rating = get_avg_rating('', '3', $p['user_id']);
                        //$ave_rating=  get_avg_rating($p['user_id'],'1','');
                        $restaurant_data[$i]['rating'] = "$ave_rating";

                        $subcat = get_restro_subcategories($p['user_id']);

                        if (!empty($subcat)) {

                            $restaurant_data[$i]['subcat'] = $subcat;

                        } else {

                            $restaurant_data[$i]['subcat'] = "0";

                        }

                        //check table and amount for new restaurant

                        $table_per_amount = $p['table_per_amount'];

                        $restro_tables = $this->dynamic_model->getdatafromtable('restro_tables', array('restro_id' => $p['user_id']));

                        if (!empty($restro_tables && $table_per_amount != '0.00')) {

                            $restaurant_data[$i]['is_table'] = "1";

                        } else {
                            $restaurant_data[$i]['is_table'] = "0";
                            //unset($restaurant_data[$i]);
                            //$restaurant_data[$i]['is_table'] = "0";

                        }

                        $i++;

                    }

                    if (!empty($restaurant_data)) {
                        $res = [];
                        foreach ($restaurant_data as $rv) {
                            if ($rv['is_table'] == '1') {
                                $res[] = $rv;
                            }
                        }
                        $arg['status'] = true;

                        $arg['message'] = 'Record found';

                        $arg['data'] = $res;
                    } else {
                        $arg['status'] = false;

                        $arg['message'] = 'Record not found';

                        $arg['data'] = [];
                    }

                } else {

                    $arg['status'] = false;

                    $arg['message'] = 'Record found';

                    $arg['data'] = $response;

                }

            } elseif ($type == 'recent') {

                $restaurant_data = $this->dynamic_model->getdatafromtable('users', array("user_type_id !=" => 1, 'user_status !=' => 0), '*', $limit, $offset, 'user_id', 'DESC');

                if (!empty($restaurant_data)) {

                    foreach ($restaurant_data as $k => $p) {

                        //get rating data

                        $ave_rating = get_avg_rating('', '3', $p['user_id']);
                        //$ave_rating=  get_avg_rating($p['user_id'],'1','');
                        $restaurant_data[$i]['rating'] = "$ave_rating";

                        $subcat = get_restro_subcategories($p['user_id']);

                        if (!empty($subcat)) {

                            $restaurant_data[$i]['subcat'] = $subcat;

                        } else {

                            $restaurant_data[$i]['subcat'] = "0";

                        }

                        //check table and amount for new restaurant

                        $table_per_amount = $p['table_per_amount'];

                        $restro_tables = $this->dynamic_model->getdatafromtable('restro_tables', array('restro_id' => $p['user_id']));

                        if (!empty($restro_tables && $table_per_amount != '0.00')) {

                            $restaurant_data[$i]['is_table'] = "1";

                        } else {
                            // unset($restaurant_data[$k]);
                            $restaurant_data[$i]['is_table'] = "0";
                            // $restaurant_data[$i] = json_decode('{}');
                        }

                        $i++;

                    }

                    if (!empty($restaurant_data)) {
                        $res = [];
                        foreach ($restaurant_data as $rv) {
                            if ($rv['is_table'] == '1') {
                                $res[] = $rv;
                            }
                        }
                        $arg['status'] = true;

                        $arg['message'] = 'Record found';

                        $arg['data'] = $res;
                    } else {
                        $arg['status'] = false;

                        $arg['message'] = 'Record not found';

                        $arg['data'] = [];
                    }

                } else {

                    $arg['status'] = false;

                    $arg['message'] = 'Record found';

                    $arg['data'] = $response;

                }

            } elseif ($type == 'popular') {

                $restaurant_id = [];

                $popular_data = $this->Products_Model->get_rastaurant_popular_rating();

                if (!empty($popular_data)) {

                    $restaurant_id = array_column($popular_data, 'restaurant_id');

                }

                // print_r($restaurant_id);die;

                $restaurant_data = $this->dynamic_model->getWhereInData('users', 'user_id', $restaurant_id, array("user_type_id !=" => 1), '*', $limit, $offset, 'user_id', 'DESC');

                if (!empty($restaurant_data && $restaurant_id)) {

                    foreach ($restaurant_data as $p) {

                        //get rating data

                        $ave_rating = get_avg_rating('', '3', $p['user_id']);
                        //$ave_rating=  get_avg_rating($p['user_id'],'1','');
                        $restaurant_data[$i]['rating'] = "$ave_rating";

                        $subcat = get_restro_subcategories($p['user_id']);

                        if (!empty($subcat)) {

                            $restaurant_data[$i]['subcat'] = $subcat;

                        } else {

                            $restaurant_data[$i]['subcat'] = "0";

                        }

                        //check table and amount for new restaurant

                        $table_per_amount = $p['table_per_amount'];

                        $restro_tables = $this->dynamic_model->getdatafromtable('restro_tables', array('restro_id' => $p['user_id']));

                        if (!empty($restro_tables && $table_per_amount != '0.00')) {

                            $restaurant_data[$i]['is_table'] = "1";

                        } else {
                            unset($restaurant_data[$i]);
                            //$restaurant_data[$i]['is_table'] = "0";

                        }
                        $i++;
                    }
                    if (!empty($restaurant_data)) {
                        $arg['status'] = true;

                        $arg['message'] = 'Record found';

                        $arg['data'] = $restaurant_data;
                    } else {
                        $arg['status'] = false;

                        $arg['message'] = 'Record not found';

                        $arg['data'] = [];
                    }

                } else {

                    $arg['status'] = false;

                    $arg['message'] = 'Record found';

                    $arg['data'] = $response;

                }

            } elseif ($type == 'nearby') {

                $restaurant_data = $this->Products_Model->get_near_restaurant($lat, $lang, $limit, $offset);

                //print_r($restaurant_data);die;

                if (!empty($restaurant_data)) {

                    foreach ($restaurant_data as $key => $p) {

                        //get rating data

                        $ave_rating = get_avg_rating('', '3', $p->user_id);
                        //$ave_rating=  get_avg_rating($p->user_id,'1','');
                        $ave_rating1 = get_avg_rating($p->user_id);

                        $restaurant_data[$i]->rating = "$ave_rating";
                        $rating[$key] = "$ave_rating1";

                        $subcat = get_restro_subcategories($p->user_id);

                        if (!empty($subcat)) {

                            $restaurant_data[$i]->subcat = $subcat;

                        } else {

                            $restaurant_data[$i]->subcat = "0";

                        }

                        $restaurant_data[$i]->amount = "0";

                        //check table and amount for new restaurant

                        $table_per_amount = $p->table_per_amount;

                        $restro_tables = $this->dynamic_model->getdatafromtable('restro_tables', array('restro_id' => $p->user_id));

                        if (!empty($restro_tables && $table_per_amount != '0.00')) {

                            $restaurant_data[$i]->is_table = "1";

                        } else {
                            // unset($restaurant_data[$i]);
                            $restaurant_data[$i]->is_table = "0";

                        }

                        $i++;
                    }
                    if (!empty($restaurant_data)) {
                        @array_multisort($rating, SORT_DESC, $restaurant_data);
                        $res = [];
                        foreach ($restaurant_data as $rv) {
                            if (@$rv->is_table == '1') {
                                $res[] = $rv;
                            }
                        }

                        $arg['status'] = true;

                        $arg['message'] = 'Record found';

                        $arg['data'] = $res;
                    } else {
                        $arg['status'] = false;

                        $arg['message'] = 'Record not found';

                        $arg['data'] = [];
                    }

                } else {

                    $arg['status'] = false;

                    $arg['message'] = 'Record not found';

                    $arg['data'] = $response;

                }

            } else {

                $arg['status'] = false;

                $arg['message'] = 'Record not found ';

                $arg['data'] = $response;

            }

        }

        $this->response($arg, REST_Controller::HTTP_OK);

    }

    public function GetRestaurantMenuItem_get()
    {

        //$RestaurantID = $this->post('User_id');

        $data = $this->Products_Model->RestaurantMenuItem();

        if ($data) {

            $this->response([

                'status' => true,

                'message' => 'All Menu Item ',

                'data' => $data,

            ], REST_Controller::HTTP_OK);

        } else {

            $this->response([

                'status' => true,

                'message' => 'All Menu Item ',

            ], REST_Controller::HTTP_OK);

        }

    }

    public function GetCategories_old_get()
    {

        $arg = array();

        $response = array();

        $category_data = $this->dynamic_model->getdatafromtable('categories');

        if (!empty($category_data)) {

            foreach ($category_data as $value) {

                $cat_data["cat_id"] = $value['id'];

                $cat_data["cat_name"] = $value['title'];

                $cat_data["image"] = !empty($value['image']) ? $value['image'] : '';

                $response[] = $cat_data;

            }

            $arg['status'] = true;

            $arg['message'] = 'Record found';

            $arg['data'] = $response;

        } else {

            $arg['status'] = false;

            $arg['message'] = 'Record not found ';

            $arg['data'] = $response;

        }

        $this->response($arg, REST_Controller::HTTP_OK);

    }

    public function GetCategories_post()
    {

        $arg = array();
        $response = array();
        $_POST = json_decode(file_get_contents("php://input"), true);
        if ($_POST) {
            $restaurant_id = $this->input->post('restaurant_id');
            $category_data = $this->dynamic_model->getdatafromtable('categories');
            if (!empty($category_data)) {
                foreach ($category_data as $value) {
                    if (!empty($restaurant_id)) {
                        //$products_data = $this->dynamic_model->getdatafromtable('products',array("farmer_id"=>$restaurant_id,"category_id"=> $value['id'],"product_status"=>'1'));
                        $products_data = $this->Products_Model->product_status_check_by_cat($value['id'], $restaurant_id);

                        if (!empty($products_data)) {
                            $cat_data["cat_id"] = $value['id'];
                            $cat_data["cat_name"] = $value['title'];
                            $cat_data["image"] = !empty($value['image']) ? $value['image'] : '';
                            $response[] = $cat_data;
                        }

                    } else {

                        // $products_data = $this->dynamic_model->getdatafromtable('products',array("category_id"=> $value['id'],"product_status"=>'1'));
                        $products_data = $this->Products_Model->product_status_check_by_cat($value['id']);
                        if (!empty($products_data)) {
                            $cat_data["cat_id"] = $value['id'];
                            $cat_data["cat_name"] = $value['title'];
                            $cat_data["image"] = !empty($value['image']) ? $value['image'] : '';
                            $response[] = $cat_data;
                        }
                    }
                }
                if (!empty($response)) {
                    $arg['status'] = true;
                    $arg['message'] = 'Record found';
                    $arg['data'] = $response;

                } else {
                    $arg['status'] = false;
                    $arg['message'] = 'Record not found';
                    $arg['data'] = $response;

                }

            } else {
                $arg['status'] = false;
                $arg['message'] = 'Record not found ';
                $arg['data'] = $response;
            }
        }
        $this->response($arg, REST_Controller::HTTP_OK);
    }

    public function GetSubCategories_old_post()
    {

        $arg = array();

        $_POST = json_decode(file_get_contents("php://input"), true);

        if ($_POST) {

            $response = array();

            $cat_id = $this->input->post('cat_id');

            if (!empty($cat_id)) {

                $subcategory_data = $this->dynamic_model->getdatafromtable('subcategories', array("cat_id" => $cat_id));

            } else {

                $subcategory_data = $this->dynamic_model->getdatafromtable('subcategories');

            }

            if (!empty($subcategory_data)) {

                foreach ($subcategory_data as $value) {

                    $subcat_data["sub_cat_id"] = $value['sub_cat_id'];

                    $subcat_data["subcat_name"] = $value['subcat_name'];

                    $subcat_data["subcat_img"] = !empty($value['subcat_img']) ? $value['subcat_img'] : '';

                    $response[] = $subcat_data;

                }

                $arg['status'] = true;

                $arg['message'] = 'Record found';

                $arg['data'] = $response;

            } else {

                $arg['status'] = false;

                $arg['message'] = 'Record not found ';

                $arg['data'] = $response;

            }

        }

        $this->response($arg, REST_Controller::HTTP_OK);

    }

    public function GetSubCategories_post()
    {
        $arg = array();
        $_POST = json_decode(file_get_contents("php://input"), true);
        if ($_POST) {
            $response = array();
            $cat_id = $this->input->post('cat_id');
            $restaurant_id = $this->input->post('restaurant_id');
            if (!empty($cat_id)) {
                $subcategory_data = $this->dynamic_model->getdatafromtable('subcategories', array("cat_id" => $cat_id, "status" => 1));
            } else {
                $subcategory_data = $this->dynamic_model->getdatafromtable('subcategories', array("status" => 1));
            }
            if (!empty($subcategory_data)) {
                foreach ($subcategory_data as $value) {
                    $subcat_data = array();
                    if (empty($restaurant_id)) {
                        // $products_data = $this->dynamic_model->getdatafromtable('products',array("sub_cat_id"=> $value['sub_cat_id'],"product_status"=>'1'));
                        $products_data = $this->Products_Model->product_status_check($value['sub_cat_id']);
                        //print_r($products_data);die;
                        if (!empty($products_data)) {
                            $subcat_data["sub_cat_id"] = ($value['sub_cat_id']) ? $value['sub_cat_id'] : "";
                            $subcat_data["subcat_name"] = ($value['subcat_name']) ? $value['subcat_name'] : "";
                            $subcat_data["subcat_img"] = !empty($value['subcat_img']) ? $value['subcat_img'] : '';
                            $response[] = $subcat_data;
                        }
                    } else {
                        //die("adasd");
                        //$products_data = $this->dynamic_model->getdatafromtable('products',array("farmer_id"=>$restaurant_id,"sub_cat_id"=> $value['sub_cat_id'],"product_status"=>'1'));
                        $products_data = $this->Products_Model->product_status_check($value['sub_cat_id'], $restaurant_id);
                        if (!empty($products_data)) {
                            $subcat_data["sub_cat_id"] = $value['sub_cat_id'];
                            $subcat_data["subcat_name"] = $value['subcat_name'];
                            $subcat_data["subcat_img"] = !empty($value['subcat_img']) ? $value['subcat_img'] : '';
                            $response[] = $subcat_data;
                        }
                    }
                }
                if (!empty($response)) {
                    $arg['status'] = true;
                    $arg['message'] = 'Record found';
                    $arg['data'] = $response;

                } else {
                    $arg['status'] = false;
                    $arg['message'] = 'Record not found';
                    $arg['data'] = $response;

                }

            } else {
                $arg['status'] = false;
                $arg['message'] = 'Record not found ';
                $arg['data'] = $response;
            }
        }
        $this->response($arg, REST_Controller::HTTP_OK);
    }

    public function GetMenuItemsBySubcategoryId_post()
    {

        $arg = array();

        $_POST = json_decode(file_get_contents("php://input"), true);

        if ($_POST) {

            $this->form_validation->set_rules('sub_cat_id', 'Subcategory Id', 'required', array('required' => "Subcategory Id is required"));

            if ($this->form_validation->run() == false) {

                $arg['status'] = 0;

                $arg['message'] = get_form_error($this->form_validation->error_array());

            } else {

                $response = $product_data = array();

                $sub_cat_id = $this->input->post('sub_cat_id');
                $restaurant_id = $this->input->post('restaurant_id');
                $lat = $this->input->post('lat');
                $lang = $this->input->post('lang');
                $counts = array();
                $product_data = $this->Products_Model->product_nearby_res($sub_cat_id, $restaurant_id, $lat, $lang);
                //echo $this->db->last_query();die;

                //print_r($product_data);die;

                if (!empty($product_data)) {

                    $i = 0;

                    foreach ($product_data as $key => $p) {

                        //if($counts==1){

                        $ave_rating = get_avg_rating($p->restaurant_id);

                        $p_ave_rating = get_avg_rating($p->product_id, 2);

                        $product_data[$i]->rating = "$ave_rating";

                        $product_data[$i]->p_rating = "$p_ave_rating";
                        $rating[$key] = "$p_ave_rating";

                        //check table and amount for new restaurant

                        $table_per_amount = $p->table_per_amount;

                        $restro_tables = $this->dynamic_model->getdatafromtable('restro_tables', array('restro_id' => $p->restaurant_id));

                        if (!empty($restro_tables && $table_per_amount != '0.00')) {

                            $product_data[$i]->is_table = "1";

                        } else {

                            $product_data[$i]->is_table = "0";

                        }

                        $i++;
                    }

                    //}

                    if (!empty($restaurant_id)) {
                        array_multisort($rating, SORT_DESC, $product_data);
                    } else {
                        array_multisort($rating, SORT_DESC, $product_data);
                        $product_data = $this->unique_multidim_array($product_data, 'restaurant_id');
                        $i = 0;
                        $temp_array = array();
                        foreach ($product_data as $val) {

                            if (@$val->p_rating != '') {
                                $temp_array[$i] = $val;
                            } else {
                                $product_data = $product_data;
                            }
                            $i++;
                        }

                    }
                    $arg['status'] = true;

                    $arg['message'] = 'Record found';

                    $arg['data'] = $product_data;

                } else {

                    $arg['status'] = false;

                    $arg['message'] = 'Record not found';

                    $arg['data'] = $response;

                }

            }

        }

        $this->response($arg, REST_Controller::HTTP_OK);

    }

    public function product_best_rating_post()
    {

        $arg = array();
        $_POST = json_decode(file_get_contents("php://input"), true);
        if ($_POST) {
            $this->form_validation->set_rules('sub_cat_id', 'Subcategory Id', 'required', array('required' => "Subcategory Id is required"));

            if ($this->form_validation->run() == false) {

                $arg['status'] = 0;

                $arg['message'] = get_form_error($this->form_validation->error_array());

            } else {

                $response = array();

                $sub_cat_id = $this->input->post('sub_cat_id');
                $restaurant_id = $this->input->post('restaurant_id');
                $lat = $this->input->post('lat');
                $lang = $this->input->post('lang');
                $counts = array();
                $product_data = $this->Products_Model->product_nearby_res($sub_cat_id, $restaurant_id, $lat, $lang);
                //echo $this->db->last_query();die;

                // print_r($product_data);die;

                if (!empty($product_data)) {

                    $i = 0;

                    foreach ($product_data as $key => $p) {

                        //if($counts==1){

                        $ave_rating = get_avg_rating($p->restaurant_id);

                        $p_ave_rating = get_avg_rating($p->product_id, 2);

                        $product_data[$i]->rating = "$ave_rating";

                        $product_data[$i]->p_rating = "$p_ave_rating";
                        $rating[$key] = "$p_ave_rating";
                        if (isset($p_ave_rating) && $p_ave_rating !== '') {

                            //check table and amount for new restaurant

                            $table_per_amount = $p->table_per_amount;

                            $restro_tables = $this->dynamic_model->getdatafromtable('restro_tables', array('restro_id' => $p->restaurant_id));

                            if (!empty($restro_tables && $table_per_amount != '0.00')) {

                                $product_data[$i]->is_table = "1";

                            } else {

                                $product_data[$i]->is_table = "0";

                            }

                        }

                        $i++;

                    }

                    //}

                    if (!empty($restaurant_id)) {
                        array_multisort($rating, SORT_DESC, $product_data);
                    } else {
                        array_multisort($rating, SORT_DESC, $product_data);
                        $product_data = $this->unique_multidim_array($product_data, 'restaurant_id');
                        $i = 0;
                        $temp_array = array();
                        foreach ($product_data as $val) {
                            if ($val->p_rating != '') {
                                $temp_array[$i] = $val;
                            }
                            $i++;
                        }
                        $product_data = $temp_array;

                    }
                    $arg['status'] = true;

                    $arg['message'] = 'Record found';

                    $arg['data'] = $product_data;

                } else {

                    $arg['status'] = false;

                    $arg['message'] = 'Record not found';

                    $arg['data'] = $response;

                }

            }

        }

        $this->response($arg, REST_Controller::HTTP_OK);

    }
    public function unique_multidim_array($array, $key)
    {
        $temp_array = array();
        $i = 0;
        $key_array = array();

        foreach ($array as $val) {
            if (!in_array($val->$key, $key_array)) {
                $key_array[$i] = $val->$key;
                $temp_array[$i] = $val;
            }
            $i++;
        }
        return $temp_array;
    }

    public function GetRestaurantById_post()
    {

        $arg = array();

        $_POST = json_decode(file_get_contents("php://input"), true);

        if ($_POST) {

            $this->form_validation->set_rules('cat_id', 'Category Id', 'required', array('required' => "Category Id is required"));

            $this->form_validation->set_rules('restaurant_id', 'Restaurant Id', 'required', array('required' => "Restaurant Id is required"));

            if ($this->form_validation->run() == false) {

                $arg['status'] = 0;

                $arg['message'] = get_form_error($this->form_validation->error_array());

            } else {

                $response = array();

                $category_data = $this->dynamic_model->getdatafromtable('categories');

                $restaurant_id = $this->input->post('restaurant_id');

                $cat_id = $this->input->post('cat_id');

                $product_data = $this->Products_Model->GetMenuItemsBycategoryId($cat_id, $restaurant_id);

                if (!empty($product_data)) {

                    $response = $product_data;

                    $arg['status'] = true;

                    $arg['message'] = 'All Menu Item ';

                    $arg['data'] = $response;

                } else {

                    $arg['status'] = false;

                    $arg['message'] = 'All Menu Item ';

                    $arg['data'] = $response;

                }

            }

        }

        $this->response($arg, REST_Controller::HTTP_OK);

    }

    public function NearByRestaurant_post()
    {

        $arg = array();
        $_POST = json_decode(file_get_contents("php://input"), true);
        if ($_POST) {
            $this->form_validation->set_rules('pageNumber', 'Page No', 'required|numeric', array('required' => "Page No is required", 'numeric' => "Page No should be numeric"));
            // $this->form_validation->set_rules('user_id','User Id','required',array('required' =>"User Id is required" ));
            $this->form_validation->set_rules('lat', 'Lat', 'required', array('required' => "Lat is required"));
            $this->form_validation->set_rules('lang', 'Lang', 'required', array('required' => "Lang Id is required"));
            if ($this->form_validation->run() == false) {
                $arg['status'] = 0;

                $arg['message'] = get_form_error($this->form_validation->error_array());
            } else {
                $response = array();
                $page_no = (!empty($this->input->post('pageNumber'))) ? $this->input->post('pageNumber') : "1";
                $pageNumber = $page_no - 1;
                $limit = !empty($this->input->post('pageSize')) ? $this->input->post('pageSize') : 10;

                $offset = $limit * $pageNumber;

                $lat = $this->input->post('lat');

                $lang = $this->input->post('lang');

                $restaurant_data = $this->Products_Model->get_near_by_restaurant($lat, $lang, $limit, $offset);

                //print_r($restaurant_data);die;

                $i = 0;

                if (!empty($restaurant_data)) {

                    foreach ($restaurant_data as $key => $p) {

                        //get rating data

                        //$ave_rating=  get_avg_rating($p->restaurant_id);
                        $ave_rating = get_avg_rating('', '3', $p->restaurant_id);
                        //$ave_rating=  get_avg_rating($p->restaurant_id,'1','');

                        $restaurant_data[$i]->rating = "$ave_rating";
                        $rating[$key] = "$ave_rating";

                        // $subcat=get_subcategories();

                        $subcat = get_restro_subcategories($p->restaurant_id);

                        if (!empty($subcat)) {

                            $restaurant_data[$i]->subcat = $subcat;

                        } else {

                            $restaurant_data[$i]->subcat = "0";

                        }

                        $restaurant_data[$i]->amount = "0";

                        //check table and amount for new restaurant

                        $table_per_amount = $p->table_per_amount;

                        $restro_tables = $this->dynamic_model->getdatafromtable('restro_tables', array('restro_id' => $p->restaurant_id));

                        if (!empty($restro_tables && $table_per_amount != '0.00')) {

                            $restaurant_data[$i]->is_table = "1";

                        } else {

                            $restaurant_data[$i]->is_table = "0";

                        }

                        $i++;
                    }
                    array_multisort($rating, SORT_DESC, $restaurant_data);

                    $arg['status'] = true;
                    $arg['message'] = 'Record found';
                    $arg['data'] = $restaurant_data;

                } else {

                    $arg['status'] = false;
                    $arg['message'] = 'Record not found';
                    $arg['data'] = $response;

                }

            }

        }

        $this->response($arg, REST_Controller::HTTP_OK);

    }

    // Restaurant TableNumber

    public function test12_get()
    {

        //echo "hi";

        echo $subcat = get_restro_subcategories(12);

        $this->response($subcat, REST_Controller::HTTP_OK);

    }

    public function RestaurantTableNumber_post()
    {

        $arg = array();

        $_POST = json_decode(file_get_contents("php://input"), true);

        if ($_POST) {

            $this->form_validation->set_rules('restaurant_id', 'Restaurant Id', 'required', array('required' => "Restaurant Id is required"));

            $this->form_validation->set_rules('reservation_date', 'reservation_date', 'required', array('required' => "reservation date is required"));

            if ($this->form_validation->run() == false) {

                $arg['status'] = 0;

                $arg['message'] = get_form_error($this->form_validation->error_array());

            } else {

                $response = $table_no = array();

                $currdate = date('Y-m-d');

                $restaurant_id = $this->input->post('restaurant_id');

                $reservation_date = $this->input->post('reservation_date');

                $where = array('restro_id' => $restaurant_id, "DATE_FORMAT(booking_date,'%Y-%m-%d')" => $reservation_date);

                $check_resvation = $this->dynamic_model->getdatafromtable('tbl_booking', $where);

                if (!empty($check_resvation)) {

                    $table_no = array_column($check_resvation, 'table_number');

                    $table_no = array_filter($table_no);

                }

                $restro_tables = $this->dynamic_model->getWhereNotInData('restro_tables', 'tb_number', $table_no, array("restro_id" => $restaurant_id));

                if (!empty($restro_tables)) {

                    $arg['status'] = true;

                    $arg['message'] = 'Record found';

                    $arg['data'] = $restro_tables;

                } else {

                    $arg['status'] = false;

                    $arg['message'] = 'Record not found';

                    $arg['data'] = $response;

                }

            }

        }

        $this->response($arg, REST_Controller::HTTP_OK);

    }

    // Restaurant TableNumber

    public function restaurant_slot_list_get()
    {

        $arg = $response = array();

        $retro_slot = $this->dynamic_model->getdatafromtable('retro_slot');

        if (!empty($retro_slot)) {

            $arg['status'] = true;

            $arg['message'] = 'Record found';

            $arg['data'] = $retro_slot;

        } else {

            $arg['status'] = false;

            $arg['message'] = 'Record not found';

            $arg['data'] = $response;

        }

        $this->response($arg, REST_Controller::HTTP_OK);

    }

    public function BookingRestaurant_old_post()
    {

        $arg = array();

        $_POST = json_decode(file_get_contents("php://input"), true);

        if ($_POST) {

            $this->form_validation->set_rules('user_id', 'User Id', 'required', array('required' => "User Id is required"));

            $this->form_validation->set_rules('restaurant_id', 'Restaurant Id', 'required', array('required' => "Restaurant Id is required"));

            $this->form_validation->set_rules('contact_no', 'Contact No', 'required', array('required' => "contact_no is required"));

            $this->form_validation->set_rules('occasion', 'occasion', 'required', array('required' => "occasion is required"));

            $this->form_validation->set_rules('slot', 'slot', 'required', array('required' => "slot is required"));

            $this->form_validation->set_rules('reservation_date', 'reservation_date', 'required', array('required' => "reservation date is required"));

            $this->form_validation->set_rules('member', 'member', 'required', array('required' => "member is required"));

            $this->form_validation->set_rules('table_no', 'table_ no', 'required', array('required' => "Table number is required"));

            if ($this->form_validation->run() == false) {

                $arg['status'] = 0;

                $arg['message'] = get_form_error($this->form_validation->error_array());

            } else {

                $response = array();

                $time = time();

                $currdate = date('Y-m-d');

                $user_id = $this->input->post('user_id');

                $restaurant_id = $this->input->post('restaurant_id');

                $contact_no = $this->input->post('contact_no');

                $occasion = $this->input->post('occasion');

                $slot = $this->input->post('slot');

                $reservation_date = $this->input->post('reservation_date');

                $member = $this->input->post('member');

                $offer_code = $this->input->post('offer_code');

                $amount = $this->input->post('amount');

                $table_no = $this->input->post('table_no');

                $where = array('restro_id' => $restaurant_id, "slot" => $slot, "table_number" => $table_no, "DATE_FORMAT(booking_date,'%Y-%m-%d')" => $reservation_date);

                //$where = array('store_id' => $restaurant_id,"number"=>$table_no);

                $check_resvation = $this->dynamic_model->getdatafromtable('tbl_booking', $where);

                // print_r($check_resvation);die;

                if (empty($check_resvation)) {

                    $inserData = array(

                        "restro_id" => $restaurant_id,

                        "user_id" => $user_id,

                        "table_number" => $table_no,

                        "contact_no" => $contact_no,

                        "occasion" => $occasion,

                        "slot" => $slot,

                        "booking_date" => date('Y-m-d', strtotime($reservation_date)),

                        "status" => 1,

                        "member" => $member,

                        "amount" => $amount,

                        "booking_ref" => $time,

                        //"offer_code"=>$offer_code

                    );

                    $bookingId = $this->dynamic_model->insertdata('tbl_booking', $inserData);

                    if ($bookingId) {

                        $reservationData = array(

                            "store_id" => $restaurant_id,

                            "number" => $table_no,

                            "slot_id" => $slot,

                            "member" => $member,

                            "amount" => $amount,

                            "table_booking_id" => $bookingId,

                            "status" => 1,

                        );

                        $this->dynamic_model->insertdata('restro_table_reservation', $reservationData);

                        $arg['status'] = true;

                        $arg['message'] = 'Booking successfully';

                        $arg['data'] = [];

                    } else {

                        $arg['status'] = false;

                        $arg['message'] = 'Some problem in our server';

                        $arg['data'] = [];

                    }

                } else {

                    $arg['status'] = false;

                    $arg['message'] = 'Table no already booking try another';

                    $arg['data'] = [];

                }

            }

        }

        $this->response($arg, REST_Controller::HTTP_OK);

    }

    public function BookingRestaurant_post()
    {

        $arg = array();

        $_POST = json_decode(file_get_contents("php://input"), true);

        if ($_POST) {

            $this->form_validation->set_rules('user_id', 'User Id', 'required', array('required' => "User Id is required"));

            $this->form_validation->set_rules('restaurant_id', 'Restaurant Id', 'required', array('required' => "Restaurant Id is required"));

            $this->form_validation->set_rules('contact_no', 'Contact No', 'required', array('required' => "contact_no is required"));

            $this->form_validation->set_rules('occasion', 'occasion', 'required', array('required' => "occasion is required"));

            $this->form_validation->set_rules('slot', 'slot', 'required', array('required' => "slot is required"));

            $this->form_validation->set_rules('reservation_date', 'reservation_date', 'required', array('required' => "reservation date is required"));

            $this->form_validation->set_rules('member', 'member', 'required', array('required' => "member is required"));

            $this->form_validation->set_rules('amount', 'amount', 'required', array('required' => "Amount is required"));

            if ($this->form_validation->run() == false) {

                $arg['status'] = 0;

                $arg['message'] = get_form_error($this->form_validation->error_array());

            } else {

                $response = array();

                $time = time();

                $currdate = date('Y-m-d');

                $user_id = $this->input->post('user_id');

                $check_user_status = $this->dynamic_model->getdatafromtable('registers', array("user_id" => $user_id, "status" => 1));

                if (empty($check_user_status)) {

                    $arg['status'] = false;

                    $arg['message'] = 'Your account has been deactivated.PLease contact to administrator';

                    echo json_encode($arg);
                    exit;

                }

                $restaurant_id = $this->input->post('restaurant_id');
                $coupon_discount = $this->input->post('coupon_discount');
                $coupon_type = $this->input->post('coupon_type');
                $coupon_id = $this->input->post('coupon_id');
                //$delivery_address=$this->input->post('address');

                $check_restro_status = $this->dynamic_model->getdatafromtable('users', array("user_id" => $restaurant_id, "user_status" => 1));

                if (empty($check_restro_status)) {

                    $arg['status'] = false;

                    $arg['message'] = 'Deactivated restaurant';

                    echo json_encode($arg);
                    exit;

                }

                $contact_no = $this->input->post('contact_no');

                $occasion = $this->input->post('occasion');

                $slot = $this->input->post('slot');

                $reservationdate = $this->input->post('reservation_date');

                $reservation_date = !empty($reservationdate) ? date('Y-m-d', strtotime($reservationdate)) : 0;

                $member = $this->input->post('member');

                $offer_code = $this->input->post('offer_code');

                $amount = $this->input->post('amount');

                $table_no = [];

                $where = array('restro_id' => $restaurant_id, 'slot' => $slot, "DATE_FORMAT(booking_date,'%Y-%m-%d')" => $reservation_date, 'status !=' => 3);

                $check_resvation = $this->dynamic_model->getdatafromtable('tbl_booking', $where);

                if (!empty($check_resvation)) {

                    $table_no = array_column($check_resvation, 'table_number');

                    $table_no = array_filter($table_no);

                }

                $check_restro_data = $this->dynamic_model->getdatafromtable('restro_tables', array("restro_id" => $restaurant_id));

                if (!empty($check_restro_data)) {

                    //print_r($table_no);die;

                    $restro_tables = $this->dynamic_model->getWhereNotInData('restro_tables', 'tb_number', $table_no, array("restro_id" => $restaurant_id));

                    if (!empty($restro_tables)) {

                        $tableNo = !empty($restro_tables[0]['tb_number']) ? $restro_tables[0]['tb_number'] : '0';

                        $inserData = array(

                            "restro_id" => $restaurant_id,

                            "user_id" => $user_id,

                            "table_number" => $tableNo,

                            "contact_no" => $contact_no,
                            "occasion" => $occasion,
                            //"occasion_id"=>$occasion,

                            "slot" => $slot,

                            "booking_date" => $reservation_date,

                            "status" => 1,

                            "member" => $member,

                            "amount" => $amount,

                            "booking_ref" => $time,
                            "coupon_discount" => !empty($coupon_discount) ? $coupon_discount : '',
                            "coupon_type" => !empty($coupon_type) ? $coupon_type : '',
                            "coupon_id" => !empty($coupon_id) ? $coupon_id : '',

                        );

                        $bookingId = $this->dynamic_model->insertdata('tbl_booking', $inserData);

                        if ($bookingId) {
                            $updateData = array("is_type" => 2);
                            $wh = array("coupon_id" => $coupon_id);

                            $this->dynamic_model->updateRowWhere('coupons', $wh, $updateData);
                            //check  coupon used

                            $coupondata = $this->dynamic_model->getdatafromtable('coupons', array("coupon_id" => $coupon_id));

                            $user_coupon_used = $this->dynamic_model->getdatafromtable('user_coupon_used', array("coupon_id" => $coupon_id, "user_id" => $user_id));

                            if (empty($user_coupon_used)) {

                                if (!empty($coupondata)) {

                                    $inserdata = array('user_id' => $user_id, 'coupon_id' => $coupon_id);

                                    $this->db->insert('user_coupon_used', $inserdata);

                                }

                            }

                            $arg['status'] = true;

                            $arg['message'] = 'Reservation request sent. Please check the History page of the App for confirmation';

                            $arg['data'] = [];

                        } else {

                            $arg['status'] = false;

                            $arg['message'] = 'Some problem in our server';

                            $arg['data'] = [];

                        }

                    } else {

                        $arg['status'] = false;

                        $arg['message'] = 'All table has been booked please try another date';

                        $arg['data'] = [];

                    }

                } else {

                    $arg['status'] = false;

                    $arg['message'] = 'Table are empty';

                    $arg['data'] = [];

                }

            }

        }

        $this->response($arg, REST_Controller::HTTP_OK);

    }

    public function BookingHistory_post()
    {
        $arg = array();
        $_POST = json_decode(file_get_contents("php://input"), true);
        if ($_POST) {
            $this->form_validation->set_rules('pageNumber', 'Page No', 'required|numeric', array('required' => "Page No is required", 'numeric' => "Page No should be numeric"));

            $this->form_validation->set_rules('user_id', 'User Id', 'required', array('required' => "User Id is required"));
            if ($this->form_validation->run() == false) {
                $arg['status'] = 0;
                $arg['message'] = get_form_error($this->form_validation->error_array());
            } else {
                $response = array();
                $page_no = (!empty($this->input->post('pageNumber'))) ? $this->input->post('pageNumber') : "1";

                $pageNumber = $page_no - 1;

                $limit = !empty($this->input->post('pageSize')) ? $this->input->post('pageSize') : 10;

                $offset = $limit * $pageNumber;

                $user_id = $this->input->post('user_id');

                $booking_type = $this->input->post('booking_type');

                $booking_data = $this->Products_Model->get_food_payment_history($user_id, '', $limit, $offset);

                // print_r($booking_data);die;

                $i = 0;

                if ($booking_type == 'Food') {

                    if (!empty($booking_data)) {

                        foreach ($booking_data as $p) {

                            if ($p['status'] == 0) {
                                $booking_data[$i]['payment_status'] = "Pending";
                            } else if ($p['status'] == 1) {
                                $booking_data[$i]['payment_status'] = "Opened";
                            } else if ($p['status'] == 3) {
                                $booking_data[$i]['payment_status'] = "Delivered";
                            } else if ($p['status'] == 4) {
                                $booking_data[$i]['payment_status'] = "Canceled";
                            }
                            //get rating data
                            //$ave_rating=  get_avg_rating($p['restaurant_id']);
                            $ave_rating = get_avg_rating('', '3', $p['restaurant_id']);

                            $p_ave_rating = get_avg_rating($p['product_id'], 2);

                            $booking_data[$i]['rating'] = "$ave_rating";

                            $booking_data[$i]['p_rating'] = "$p_ave_rating";
                            //get items details
                            $restaurant_items = $this->Products_Model->sale_items_by_product($p['sale_id'], $p['restaurant_id'], $p['user_id']);

                            if (!empty($restaurant_items)) {

                                $booking_data[$i]['item_info'] = $restaurant_items;

                                $total_items = count($restaurant_items);

                                $booking_data[$i]['total_items'] = "$total_items";

                            } else {

                                $booking_data[$i]['item_info'] = [];

                                $booking_data[$i]['total_items'] = '0';

                            }

                            $booking_data[$i]['date'] = !empty($p['date'] && $p['date'] !== '0000-00-00') ? date('d-m-Y', strtotime($p['date'])) : '';

                            //check table and amount for new restaurant

                            $table_per_amount = $p['table_per_amount'];

                            $restro_tables = $this->dynamic_model->getdatafromtable('restro_tables', array('restro_id' => $p['restaurant_id']));

                            if (!empty($restro_tables && $table_per_amount != '0.00')) {

                                $booking_data[$i]['is_table'] = "1";

                            } else {

                                $booking_data[$i]['is_table'] = "0";

                            }

                            $i++;

                        }

                        $arg['status'] = true;

                        $arg['message'] = 'Record found';

                        $arg['data'] = $booking_data;

                    } else {

                        $arg['status'] = true;

                        $arg['message'] = 'Record not found';

                        $arg['data'] = $response;

                    }

                } else {

                    $table_book_data = $this->Products_Model->get_table_book_payment_history($user_id, '', $limit, $offset);

                    if (!empty($table_book_data)) {

                        foreach ($table_book_data as $tp) {

                            if ($tp['status'] == 2) {

                                $payment_status = 'Complete';

                            } elseif ($tp['status'] == 1) {

                                $payment_status = 'Pending';

                            } else {

                                $payment_status = 'Cancel';

                            }

                            $table_book_data[$i]['payment_status'] = $payment_status;

                            //get rating data

                            //$ave_rating=  get_avg_rating($tp['restaurant_id']);
                            $ave_rating = get_avg_rating('', '3', $tp['restaurant_id']);

                            $table_book_data[$i]['rating'] = "$ave_rating";

                            $table_book_data[$i]['p_rating'] = "0";

                            $table_book_data[$i]['item_info'] = [];

                            $table_book_data[$i]['date'] = !empty($tp['date'] && $tp['date'] !== '0000-00-00') ? date('d-m-Y', strtotime($tp['date'])) : '';

                            //check table and amount for new restaurant

                            $table_per_amount = $tp['table_per_amount'];

                            $restro_tables = $this->dynamic_model->getdatafromtable('restro_tables', array('restro_id' => $tp['restaurant_id']));

                            if (!empty($restro_tables && $table_per_amount != '0')) {

                                $table_book_data[$i]['is_table'] = "1";

                            } else {

                                $table_book_data[$i]['is_table'] = "0";

                            }

                            $i++;

                        }

                        $arg['status'] = true;

                        $arg['message'] = 'Record found';

                        $arg['data'] = $table_book_data;

                    } else {

                        $arg['status'] = true;

                        $arg['message'] = 'Record not found';

                        $arg['data'] = $response;

                    }

                }

            }

        }

        $this->response($arg, REST_Controller::HTTP_OK);

    }

    public function BookingHistoryDetails_post()
    {

        $arg = array();

        $_POST = json_decode(file_get_contents("php://input"), true);

        if ($_POST) {

            $this->form_validation->set_rules('user_id', 'User Id', 'required', array('required' => "User Id is required"));

            $this->form_validation->set_rules('trx_id', 'Transaction Id', 'required', array('required' => "Transaction Id is required"));

            if ($this->form_validation->run() == false) {

                $arg['status'] = 0;

                $arg['message'] = get_form_error($this->form_validation->error_array());

            } else {

                $response = array();

                $trx_id = $this->input->post('trx_id');

                $user_id = $this->input->post('user_id');

                $booking_type = $this->input->post('booking_type');

                $booking_data = $this->Products_Model->get_food_payment_history($user_id, $trx_id);

                // print_r($booking_data);die;

                $i = 0;

                if ($booking_type == 'Food') {

                    if (!empty($booking_data)) {

                        foreach ($booking_data as $p) {
                            if ($p['status'] == 0) {
                                $booking_data[$i]['payment_status'] = "Pending";
                            } else if ($p['status'] == 1) {
                                $booking_data[$i]['payment_status'] = "Opened";
                            } else if ($p['status'] == 3) {
                                $booking_data[$i]['payment_status'] = "Delivered";
                            } else if ($p['status'] == 4) {
                                $booking_data[$i]['payment_status'] = "Canceled";
                            }
                            //get rating data
                            $ave_rating = get_avg_rating($p['restaurant_id']);
                            $p_ave_rating = get_avg_rating($p['product_id'], 2);
                            $booking_data[$i]['rating'] = "$ave_rating";
                            $booking_data[$i]['p_rating'] = "$p_ave_rating";
                            //get items details

                            $restaurant_items = $this->Products_Model->sale_items_by_product($p['sale_id'], $p['restaurant_id'], $p['user_id']);

                            if (!empty($restaurant_items)) {

                                $booking_data[$i]['item_info'] = $restaurant_items;

                                $total_items = count($restaurant_items);

                                $booking_data[$i]['total_items'] = "$total_items";

                            } else {

                                $booking_data[$i]['item_info'] = [];

                                $booking_data[$i]['total_items'] = '0';

                            }

                            $booking_data[$i]['date'] = !empty($p['date'] && $p['date'] !== '0000-00-00') ? date('d-m-Y', strtotime($p['date'])) : '';

                            //check table and amount for new restaurant

                            $table_per_amount = $p['table_per_amount'];

                            $restro_tables = $this->dynamic_model->getdatafromtable('restro_tables', array('restro_id' => $p['restaurant_id']));

                            if (!empty($restro_tables && $table_per_amount != '0')) {

                                $booking_data[$i]['is_table'] = "1";

                            } else {

                                $booking_data[$i]['is_table'] = "0";

                            }

                            $i++;

                        }

                        $arg['status'] = true;

                        $arg['message'] = 'Record found';

                        $arg['data'] = $booking_data;

                    } else {

                        $arg['status'] = false;

                        $arg['message'] = 'Record not found';

                        $arg['data'] = $response;

                    }

                } else {

                    $table_book_data = $this->Products_Model->get_table_book_payment_history($user_id, $trx_id);

                    if (!empty($table_book_data)) {

                        foreach ($table_book_data as $tp) {

                            if ($tp['status'] == 2) {

                                $payment_status = 'Complete';

                            } elseif ($tp['status'] == 1) {

                                $payment_status = 'Pending';

                            } else {

                                $payment_status = 'Cancel';

                            }

                            $table_book_data[$i]['payment_status'] = $payment_status;

                            //get rating data

                            $ave_rating = get_avg_rating($tp['restaurant_id']);

                            $table_book_data[$i]['rating'] = "$ave_rating";

                            $table_book_data[$i]['p_rating'] = "0";

                            // $restaurant_rating = $this->dynamic_model->getdatafromtable('restaurant_rating', array('restaurant_id' => $tp['restaurant_id']),'COUNT(*) as rating_count,SUM(rating) as rating');

                            //    if(!empty($restaurant_rating)){

                            //       $rating_count=!empty($restaurant_rating)? $restaurant_rating[0]['rating_count'] :"0";

                            //        $ave_rating=!empty($restaurant_rating[0]['rating'])? $restaurant_rating[0]['rating']/$rating_count :"0";

                            //        $table_book_data[$i]['rating'] ="$ave_rating";

                            //    }else{

                            //        $table_book_data[$i]['rating'] = "0";

                            //    }

                            $table_book_data[$i]['item_info'] = [];

                            $table_book_data[$i]['date'] = !empty($tp['date'] && $tp['date'] !== '0000-00-00') ? date('d-m-Y', strtotime($tp['date'])) : '';

                            //check table and amount for new restaurant

                            $table_per_amount = $tp['table_per_amount'];

                            $restro_tables = $this->dynamic_model->getdatafromtable('restro_tables', array('restro_id' => $tp['restaurant_id']));

                            if (!empty($restro_tables && $table_per_amount != '0.00')) {

                                $table_book_data[$i]['is_table'] = "1";

                            } else {

                                $table_book_data[$i]['is_table'] = "0";

                            }

                            $i++;

                        }

                        $arg['status'] = true;

                        $arg['message'] = 'Record found';

                        $arg['data'] = $table_book_data;

                    } else {

                        $arg['status'] = false;

                        $arg['message'] = 'Record not found';

                        $arg['data'] = $response;

                    }

                }

            }

        }

        $this->response($arg, REST_Controller::HTTP_OK);

    }

    //Restaurant Overview

    public function RestaurantOverview_post()
    {

        $arg = array();

        $_POST = json_decode(file_get_contents("php://input"), true);

        if ($_POST) {

            $this->form_validation->set_rules('restaurant_id', 'Restaurant Id', 'required', array('required' => "Restaurant Id is required"));

            if ($this->form_validation->run() == false) {

                $arg['status'] = 0;

                $arg['message'] = get_form_error($this->form_validation->error_array());

            } else {

                $response = array();

                $restaurant_id = $this->input->post('restaurant_id');

                $where = array("user_id" => $restaurant_id);

                $res_data = $this->dynamic_model->getdatafromtable('users', $where, 'users.user_id as restaurant_id,users.user_name as restaurantname,CONCAT(users.street_address, " ", users.user_city, " ", users.user_state) AS address,users.user_phone as restaurantphone,users.user_image as restaurant_image,overview,latitude,longnitute,table_per_amount');

                $i = 0;

                if (!empty($res_data)) {

                    foreach ($res_data as $p) {

                        //check table and amount for new restaurant

                        $table_per_amount = $p['table_per_amount'];

                        $restro_tables = $this->dynamic_model->getdatafromtable('restro_tables', array('restro_id' => $p['restaurant_id']));

                        if (!empty($restro_tables && $table_per_amount != '0.00')) {

                            $res_data[$i]['is_table'] = "1";

                        } else {

                            $res_data[$i]['is_table'] = "0";

                        }

                        $i++;

                    }

                    $arg['status'] = true;

                    $arg['message'] = 'Record found';

                    $arg['data'] = $res_data;

                } else {

                    $arg['status'] = false;

                    $arg['message'] = 'Record not found';

                    $arg['data'] = $response;

                }

            }

        }

        $this->response($arg, REST_Controller::HTTP_OK);

    }

    //Restaurant Review
    // public function RestaurantReview_post()
    // {

    //     $arg    = array();
    //     $_POST = json_decode(file_get_contents("php://input"), true);
    //     if($_POST)
    //     {
    //      $this->form_validation->set_rules('restaurant_id','Restaurant Id','required',array('required' =>"Restaurant Id is required" ));
    //         if ($this->form_validation->run() == FALSE)
    //         {
    //             $arg['status']  = 0;
    //             $arg['message'] = get_form_error($this->form_validation->error_array());
    //         }
    //         else
    //         {
    //         $response=array();

    //         $restaurant_id= $this->input->post('restaurant_id');

    //         $where=array("user_id"=>$restaurant_id);

    //         $rating_data = $this->Products_Model->get_rastaurant_review($restaurant_id);

    //         $i=0;

    //             if(!empty($rating_data)){

    //                  foreach($rating_data as  $p) {

    //                     //check table and amount for new restaurant

    //                  $restro_data = $this->dynamic_model->getdatafromtable('users',array('user_id' => $restaurant_id));

    //                  $table_per_amount= !empty($restro_data[0]['table_per_amount'])? $restro_data[0]['table_per_amount'] : '';

    //                  $restro_tables = $this->dynamic_model->getdatafromtable('restro_tables',array('restro_id' => $restaurant_id));

    //                     if(!empty($restro_tables  && $table_per_amount !='0.00')){

    //                      $rating_data[$i]['is_table'] = "1";

    //                     }else{

    //                      $rating_data[$i]['is_table'] = "0";

    //                     }

    //                 $i++;

    //             }

    //                 $arg['status']     = TRUE;

    //                 $arg['message']    = 'Record found';

    //                 $arg['data']     = $rating_data;

    //             }else{

    //                 $arg['status']     = FALSE;

    //                 $arg['message']    = 'Record not found';

    //                 $arg['data']     = $response;

    //             }
    //      }
    //     }

    //      $this->response($arg,REST_Controller::HTTP_OK);
    // }
    //Item Review
    public function RestaurantReview_post()
    {

        $arg = array();
        $_POST = json_decode(file_get_contents("php://input"), true);
        if ($_POST) {
            $this->form_validation->set_rules('restaurant_id', 'Restaurant Id', 'required', array('required' => "Restaurant Id is required"));
            if ($this->form_validation->run() == false) {
                $arg['status'] = 0;
                $arg['message'] = get_form_error($this->form_validation->error_array());
            } else {
                $response = array();
                $restaurant_id = $this->input->post('restaurant_id');
                $rating_data = $this->Products_Model->get_item_review($restaurant_id);
                $i = 0;
                if (!empty($rating_data)) {
                    $arg['status'] = true;
                    $arg['message'] = 'Record found';
                    $arg['data'] = $rating_data;
                } else {
                    $arg['status'] = false;
                    $arg['message'] = 'Record not found';
                    $arg['data'] = $response;
                }
            }
        }

        $this->response($arg, REST_Controller::HTTP_OK);
    }

    //Restaurant tGalleries

    public function RestaurantGalleries_post()
    {

        $arg = array();

        $_POST = json_decode(file_get_contents("php://input"), true);

        if ($_POST) {

            $this->form_validation->set_rules('restaurant_id', 'Restaurant Id', 'required', array('required' => "Restaurant Id is required"));

            if ($this->form_validation->run() == false) {

                $arg['status'] = 0;

                $arg['message'] = get_form_error($this->form_validation->error_array());

            } else {

                $response = array();

                $restaurant_id = $this->input->post('restaurant_id');

                $where = array("user_id" => $restaurant_id);

                $galleries_data = $this->Products_Model->get_restaurant_galleries($restaurant_id);

                if (!empty($galleries_data)) {

                    $arg['status'] = true;

                    $arg['message'] = 'Record found';

                    $arg['data'] = $galleries_data;

                } else {

                    $arg['status'] = false;

                    $arg['message'] = 'Record not found';

                    $arg['data'] = $response;

                }

            }

        }

        $this->response($arg, REST_Controller::HTTP_OK);
    }

    //Restaurant Reviews

    public function AddReviewsRestaurant_post()
    {

        $arg = array();
        $_POST = json_decode(file_get_contents("php://input"), true);
        if ($_POST) {
            $this->form_validation->set_rules('rating_type_id', 'Restaurant Id', 'required', array('required' => "Rating type Id is required"));

            $this->form_validation->set_rules('user_id', 'User Id', 'required', array('required' => "User Id is required"));

            $this->form_validation->set_rules('rating', 'Rating', 'required', array('required' => "Rating is required"));

            $this->form_validation->set_rules('rating_type', 'Rating type', 'required', array('required' => "Rating type is required"));

            if ($this->form_validation->run() == false) {

                $arg['status'] = 0;

                $arg['message'] = get_form_error($this->form_validation->error_array());

            } else {

                $response = array();
                $rating_type_id = $this->input->post('rating_type_id');
                $user_id = $this->post('user_id');
                $rating = $this->post('rating');
                $comment = $this->post('comment');
                $restaurant_id = $this->post('restaurant_id');
                $rating_type = $this->post('rating_type');
                $sale_id = $this->post('sale_id');

                if ($rating_type == 1) {

                    $rating_data = $this->dynamic_model->getdatafromtable('restaurant_rating', array('user_id' => $user_id, 'restaurant_id' => $rating_type_id));

                    if (!empty($rating_data)) {

                        $arg['status'] = false;

                        $arg['message'] = 'You have already added rating';

                        $arg['data'] = [];

                    } else {

                        $inserData = array(

                            "restaurant_id" => $rating_type_id,

                            "user_id" => $user_id,

                            "rating" => $rating,

                            "comment" => $comment,

                        );

                        $restaurant_rating = $this->dynamic_model->insertdata('restaurant_rating', $inserData);

                        $arg['status'] = true;

                        $arg['message'] = 'Rating saved successfully';

                        $arg['data'] = [];

                    }

                } else {

                    $rating_data = $this->dynamic_model->getdatafromtable('product_rating', array('user_id' => $user_id, 'product_id' => $rating_type_id, 'sale_id' => $sale_id));

                    if (!empty($rating_data)) {

                        $arg['status'] = false;

                        $arg['message'] = 'You have already added rating';

                        $arg['data'] = [];

                    } else {

                        $inserData = array(

                            "product_id" => $rating_type_id,
                            "sale_id" => $sale_id,
                            "restaurant_id" => $restaurant_id,
                            "user_id" => $user_id,
                            "rating" => $rating,
                            "comment" => $comment,

                        );

                        $restaurant_rating = $this->dynamic_model->insertdata('product_rating', $inserData);

                        $arg['status'] = true;

                        $arg['message'] = 'Rating saved successfully';

                        $arg['data'] = [];

                    }

                }

            }

        }

        $this->response($arg, REST_Controller::HTTP_OK);

    }

    //best food

    public function best_food_near_by_post()
    {

        $arg = array();

        $_POST = json_decode(file_get_contents("php://input"), true);

        if ($_POST) {

            $this->form_validation->set_rules('pageNumber', 'Page No', 'required|numeric', array('required' => "Page No is required", 'numeric' => "Page No should be numeric"));

            $this->form_validation->set_rules('lat', 'Lat', 'required', array('required' => "Lat is required"));

            $this->form_validation->set_rules('lang', 'Lang', 'required', array('required' => "Lang Id is required"));

            if ($this->form_validation->run() == false) {

                $arg['status'] = 0;

                $arg['message'] = get_form_error($this->form_validation->error_array());

            } else {

                $response = array();

                $page_no = (!empty($this->input->post('pageNumber'))) ? $this->input->post('pageNumber') : "1";

                $pageNumber = $page_no - 1;

                $limit = !empty($this->input->post('pageSize')) ? $this->input->post('pageSize') : 10;

                $offset = $limit * $pageNumber;

                $lat = $this->input->post('lat');

                $lang = $this->input->post('lang');

                $food_data = $this->Products_Model->get_best_food_rating($lat, $lang, $limit, $offset);

                //  print_r($food_data);die;

                $i = 0;

                if (!empty($food_data)) {

                    foreach ($food_data as $key => $p) {

                        //get rating data

                        //$ave_rating=  get_avg_rating($p->restaurant_id);
                        $ave_rating = get_avg_rating($p->restaurant_id, '1', '');

                        $p_rating = get_avg_rating($p->product_id, 2);

                        $food_data[$i]->rating = "$ave_rating";

                        $food_data[$i]->p_rating = "$p_rating";
                        $rating[$key] = "$p_rating";

                        //check table and amount for new restaurant

                        $table_per_amount = $p->table_per_amount;

                        $restro_tables = $this->dynamic_model->getdatafromtable('restro_tables', array('restro_id' => $p->restaurant_id));

                        if (!empty($restro_tables && $table_per_amount != '0.00')) {

                            $food_data[$i]->is_table = "1";

                        } else {

                            $food_data[$i]->is_table = "0";

                        }

                        $i++;

                    }
                    array_multisort($rating, SORT_DESC, $food_data);

                    $arg['status'] = true;

                    $arg['message'] = 'Record found';

                    $arg['data'] = $food_data;

                } else {

                    $arg['status'] = false;

                    $arg['message'] = 'Record not found';

                    $arg['data'] = $response;

                }

            }

        }

        $this->response($arg, REST_Controller::HTTP_OK);

    }

    public function get_coupon_discount_post()
    {

        $user_id = $this->input->post('user_id');

        $user_data = $this->dynamic_model->getdatafromtable('user_coupon_used', array('user_id' => $user_id));

        if (!empty($user_data)) {
            $arg['status'] = false;

            $arg['message'] = 'Record not found';
        } else {
            $arg = array();

            $response = array();

            $coupon_code = $this->input->post('coupon_code');

            $start = date('Y-m-d');

            $condition = "end_date >='" . $start . "' AND is_applied =1";

            $coupon_data = $this->dynamic_model->getdatafromtable('coupons', $condition);

            if (!empty($coupon_data)) {

                $arg['status'] = true;

                $arg['message'] = 'Record found';

                $arg['data'] = $coupon_data;

            } else {

                $arg['status'] = false;

                $arg['message'] = 'Record not found';

            }
        }

        $this->response($arg, REST_Controller::HTTP_OK);

    }

    public function coupon_discount_post()
    {

        $arg = array();

        $_POST = json_decode(file_get_contents("php://input"), true);

        if ($_POST) {

            $user_id = !empty($this->input->post('user_id')) ? $this->input->post('user_id') : 0;

            $restaurant_id = !empty($this->input->post('restaurant_id')) ? $this->input->post('restaurant_id') : 0;

            $response = array();

            $coupon_code = $this->input->post('coupon_code');

            $start = date('Y-m-d');

            $condition = "end_date >='" . $start . "' AND is_applied =1 AND user_id =$restaurant_id  AND (customer_id =$user_id AND is_type=1 OR customer_id=0)";

            $coupon_data = $this->dynamic_model->getdatafromtable('coupons', $condition);

            if (!empty($coupon_data)) {

                foreach ($coupon_data as $value) {
                    // echo $value['customer_id'];
                    $user_coupon_used = $this->dynamic_model->getdatafromtable('user_coupon_used', array("user_id" => $user_id));

                    if (!empty($user_coupon_used)) {

                        if (!empty($user_coupon_used[0]['coupon_id'] != $value['coupon_id'])) {

                            $response[] = $value;

                        }

                    } else {

                        $response[] = $value;

                    }

                }

                if (!empty($response)) {

                    $arg['status'] = true;

                    $arg['message'] = 'Record found';

                    $arg['data'] = $response;

                } else {

                    $arg['status'] = false;

                    $arg['message'] = 'Record not found';

                    $arg['data'] = $response;

                }

            } else {

                $arg['status'] = false;

                $arg['message'] = 'Record not found';

                $arg['data'] = $response;

            }

        }

        $this->response($arg, REST_Controller::HTTP_OK);
    }
    public function ocasions_get()
    {
        $data = $this->dynamic_model->getdatafromtable('ocasions', array('status' => 1));
        if ($data) {
            $this->response([
                'status' => true,
                'message' => 'Record Found',
                'data' => $data,
            ], REST_Controller::HTTP_OK);

        } else {
            $this->response([
                'status' => false,
                'message' => 'Record Not Found',
            ], REST_Controller::HTTP_OK);

        }
    }
    public function payment_gateway_get()
    {
        $data = $this->dynamic_model->getdatafromtable('payment_gateway', array('status' => 1));
        if ($data) {
            $this->response([
                'status' => true,
                'message' => 'Record Found',
                'data' => $data,
            ], REST_Controller::HTTP_OK);

        } else {
            $this->response([
                'status' => false,
                'message' => 'Record Not Found',
            ], REST_Controller::HTTP_OK);

        }
    }
    public function get_restro_accounts_post()
    {
        $arg = array();
        $_POST = json_decode(file_get_contents("php://input"), true);
        if ($_POST) {

            $restaurant_id = !empty($this->input->post('restaurant_id')) ? $this->input->post('restaurant_id') : 0;
            $type = !empty($this->input->post('type')) ? $this->input->post('type') : 'gpay';
            $response = array();
            //$condition=array("user_id"=>$restaurant_id,"status"=>1,"account_type"=>$type);
            $condition = array("user_id" => $restaurant_id, "status" => 1);
            $restro_account = $this->dynamic_model->getdatafromtable('restro_account', $condition, 'id,upi_id,email,token,account_type');
            if (!empty($restro_account)) {
                $arg['status'] = true;
                $arg['message'] = 'Record found';
                $arg['data'] = $restro_account;

            } else {
                $arg['status'] = false;
                $arg['message'] = 'Record not found';
                $arg['data'] = $response;
            }
        }

        $this->response($arg, REST_Controller::HTTP_OK);
    }

    public function category_banner_get()
    {

        $data = $this->Products_Model->category_banner();

        if ($data) {

            $this->response([

                'status' => true,

                'message' => 'Category banner images',

                'data' => $data,

            ], REST_Controller::HTTP_OK);

        } else {

            $this->response([

                'status' => false,

                'message' => 'Banner images',

            ], REST_Controller::HTTP_OK);

        }

    }

    //Add To cart

    public function Add_cart_post()
    {

        $user_id = $this->post('user_id');

        $product_id = $this->post('product_id');

        $store_id = $this->post('store_id');

        $variant_id = $this->post('variant_id');

        $product_quantity = $this->post('product_quantity');

        $price = $this->post('price');

        $variant_type = $this->post('variant_type');

        $cart_status = $this->post('cart_status');

        if ($product_quantity == '0') {
            $condition = array('user_id' => $user_id, 'product_id' => $product_id);
            $this->db->where($condition);

            $this->db->delete('product_cart');

            $this->response([

                'status' => true,

                'message' => 'Item removed successfully',

            ], REST_Controller::HTTP_OK);

        } else {

            $cartdata = array('user_id' => $user_id, 'product_id' => $product_id, 'variant_id' => $variant_id, 'product_quantity' => $product_quantity, 'variant_price' => $price, 'variant_type' => $variant_type, 'rest_id' => $store_id);

            $cart_data = $this->Products_Model->get_cart_data(array('product_id' => $product_id, 'user_id' => $user_id, 'variant_id' => $variant_id));
            //print_r($this->db->last_query());die;

            //print_r($cart_data);die;
            if (!empty($cart_data)) {
                $data = array('product_quantity' => $product_quantity);
                $where_data = array('user_id' => $cart_data[0]['user_id'], 'product_id' => $cart_data[0]['product_id'], 'variant_id' => $cart_data[0]['variant_id']);
                $cart_update = $this->CategoryModel->update('product_cart', $data, $where_data);

                //print_r($this->db->last_query());die;

                if ($cart_status == 1) {
                    if ($cart_update) {

                        $this->response([

                            'status' => true,

                            'message' => 'Item added to cart',

                        ], REST_Controller::HTTP_OK);

                    }
                } else {
                    if ($cart_update) {

                        $this->response([

                            'status' => true,

                            'message' => 'Item removed successfully',

                        ], REST_Controller::HTTP_OK);

                    }
                }
            } else {

                $cartdata = array('user_id' => $user_id, 'product_id' => $product_id, 'variant_id' => $variant_id, 'product_quantity' => $product_quantity, 'variant_price' => $price, 'variant_type' => $variant_type, 'rest_id' => $store_id);

                $id = $this->Products_Model->addcart($cartdata);

                if (!empty($cartdata)) {

                    $this->response([

                        'status' => true,

                        'message' => 'Item added to cart',

                        'cart' => $cartdata,

                    ], REST_Controller::HTTP_OK);

                }
            }

        }

    }

    public function remove_cart_post()
    {

        $user_id = $this->post('user_id');

        $product_id = $this->post('product_id');

        $variant_id = $this->post('variant_id');

        if ($variant_id) {
            $condition = array('user_id' => $user_id, 'product_id' => $product_id, 'variant_id' => $variant_id);
        } else {
            //print_r($variant_id);die;
            $condition = array('user_id' => $user_id, 'product_id' => $product_id);
        }
        $this->db->where($condition);

        $this->db->delete('product_cart');

        if ($this->db->affected_rows() == 1) {

            $this->response([

                'status' => true,

                'message' => 'All items are removed',

            ], REST_Controller::HTTP_OK);

        } else {

            $this->response([

                'status' => false,

                'message' => 'Cart not found',

            ], REST_Controller::HTTP_OK);

        }

    }

    public function get_cart_post()
    {

        $user_id = $this->post('user_id');

        $data = $this->Products_Model->getcartlist($user_id);

        if (!empty($data)) {
            $i = 0;

            foreach ($data as $key) {

                $product_price = $key['price'];

                $discount_price = !empty($key['discount_price']) ? $key['discount_price'] : '0';

                $discount_type = $key['discount_type'];

                if (empty($discount_price)) {
                    $new_price = $product_price;

                } else {

                    if ($discount_type == 'percent') {

                        $f_save_price = $product_price * $discount_price / 100;

                        $new_price = $product_price - $f_save_price;

                        $new_price = number_format((float) $f_save_price, 2, '.', '');
                    } else {

                        $new_price = $product_price - $discount_price;
                        $new_price = number_format((float) $new_price, 2, '.', '');

                    }
                }

                $data[$i]['new_price'] = $new_price;

                $product_description = str_replace(array("\n", "\r"), '', $data[0]['product_description']);
                $product_description = strip_tags($product_description);
                $data[0]['product_description'] = $product_description;

                $data[0]['product_description'] = $product_description;
                $i++;
            }

            $this->response([

                'status' => true,

                'message' => 'Your cart details',

                'data' => $data,
                'image_path' => ('/uploads'),

            ], REST_Controller::HTTP_OK);
        } else {

            $this->response([

                'status' => false,

                'message' => 'Cart not found',

            ], REST_Controller::HTTP_BAD_REQUEST);

        }

    }

    public function shipping_type_get()
    {
        $type = $this->CategoryModel->get_type();
        if ($type) {
            $this->response([
                'status' => true,
                'message' => 'Get type successfully',
                'data' => $type,
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Unable to find type ',
            ], REST_Controller::HTTP_OK);
        }
    }

    public function shipping_charge_get()
    {

        $type = $this->CategoryModel->get_type();

        if (@$type[1]->type == 'Shipping') {

            $fee_charge = $this->CategoryModel->get_charge();
            $this->response([
                'status' => true,
                'message' => 'Unable to find charge ',
                'data' => $fee_charge,
            ], REST_Controller::HTTP_OK);

        } else {
            //$fee_charge = $this->CategoryModel->get_charge();
            $fee_charge = $this->db->query("select * from delivery_fee where title='COD'");
            $var = $fee_charge->result_array();

            $this->response([
                'status' => true,
                'message' => 'Unable to find charge ',
                'data' => $var,
            ], REST_Controller::HTTP_OK);

        }
    }

    public function store_info_post()
    {

        $user_id = $this->post('user_id');

        $store_id = $this->post('store_id');

        $data = array('user_id' => $user_id, 'store_id' => $store_id);

        $id = $this->Products_Model->add_store_user($data);

        if (!empty($data)) {

            $this->response([

                'status' => true,

                'message' => 'Add  successfully',

                'cart' => $data,

            ], REST_Controller::HTTP_OK);

        } else {

            $this->response([

                'status' => false,

                'message' => 'Unable to add ',

            ], REST_Controller::HTTP_OK);

        }

    }

    public function get_store_info_post()
    {

        $user_id = $this->post('user_id');
        //    print_r($user_id);die;
        // $product_id = $this->post('product_id');

        //$cart_data = array('user_id'=>$user_id,'product_id'=>$product_id);

        $data = $this->Products_Model->get_store_info($user_id);

        if (!empty($data)) {
            /*  $product_description= str_replace(array("\n", "\r"), '',$data[0]['product_description']);
            $product_description=strip_tags($product_description);
            $data[0]['product_description']= $product_description;*/
            $this->response([

                'status' => true,

                'message' => 'Your  details',

                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {

            $this->response([

                'status' => false,

                'message' => ' Mot found',

            ], REST_Controller::HTTP_BAD_REQUEST);

        }

    }
    public function Getbest_price_product_get()
    {

        $today_date = date("Y-m-d");
        $this->db->select('products.*,best_price.title,best_price.discount,unit.unit_name');

        $this->db->from('best_price');

        $this->db->join('products', 'products.product_id=best_price.product_id', 'left');

        $this->db->join('unit', 'unit.id=products.unit', 'left');

        // $this->db->join('product_rating','product_rating.products_id=products.product_id','left');
        $this->db->where("best_price.end_date >=", $today_date);

        $data = $this->db->get()->result_array();

        //print_r($this->db->last_query());die;

        for ($i = 0; $i < count($data); $i++) {

            if ($data[$i]['unit_name'] == null) {

                $data[$i]['unit_name'] = 0;

            }

            $product_price = !empty($data[$i]['price']) ? $data[$i]['price'] : '0';

            $discount_price = !empty($data[$i]['discount_price']) ? $data[$i]['discount_price'] : '0';

            $discount_type = $data[$i]['discount_type'];

            if (empty($discount_price)) {
                $new_price = $product_price;
            } else {

                if ($discount_type == 'percent') {

                    $f_save_price = $product_price * $discount_price / 100;
                    // print_r($f_save_price);die;

                    $f_save_price = number_format((float) $f_save_price, 2, '.', '');

                    $new_price = $product_price - $f_save_price;

                    $data[$i]['new_price'] = number_format((float) $f_save_price, 2, '.', '');
                } else {

                    $new_price = $product_price - $discount_price;
                    //$data[$i]['new_price']=  number_format((float)$f_save_price, 2, '.', '');

                }
            }

            $data[$i]['new_price'] = ($data[$i]['price'] - $data[$i]['discount'] > 0) ? $data[$i]['price'] - $data[$i]['discount'] : 0;

            $data[$i]['product_description'] = str_replace(array("\n", "\r"), '', $data[$i]['product_description']);

            $data[$i]['rating'] = $this->review_cou($data[$i]['product_id']);

        }

        $this->response([

            'status' => true,

            'message' => 'Home products',

            'Product' => $data,

        ], REST_Controller::HTTP_OK);

    }

    //Variant

    public function variant_post()
    {
        $product_id = $this->post('product_id');
        $pro_variants = $this->CategoryModel->product_variant_group_by($product_id);
        $i = 1;
        $data = array();
        foreach ($pro_variants as $pro_val) {

            $pro_variants1 = $this->CategoryModel->product_variant($pro_val->attribute_id, $product_id);

            $data1 = array();
            foreach ($pro_variants1 as $pro_variants_val) {

                if ($pro_variants_val->attribute_id != 0) {
                    $data1[] = array('id' => $pro_variants_val->id, "variant_name" => $pro_variants_val->variant, 'variant_value' => $pro_variants_val->variant_value, "variant_stock" => $pro_variants_val->variant_stock);
                }
            }
            $data[] = array("product_id" => $pro_val->product_id, "attribute_id" => $pro_val->attribute_id, "attribute_name" => $pro_val->attribute_name, "variant" => $data1);
            $i++;
        }

        if ($data) {
            $this->response([
                'status' => true,
                'message' => 'Get variants successfully',
                'data' => $data,
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Unable to find  ',
            ], REST_Controller::HTTP_OK);
        }
    }

    //Search Api

    public function count_get_cart_post()
    {

        $user_id = $this->post('user_id');

        $data = $this->Products_Model->countRow($user_id);

        //print_r($data);die;

        if (!empty($data)) {

            $this->response([

                'status' => true,

                'message' => 'Your  details',

                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {

            $this->response([

                'status' => false,

                'message' => ' Not found',

            ], REST_Controller::HTTP_BAD_REQUEST);

        }

    }

    public function coutn_get_notification_post()
    {

        $user_id = $this->post('user_id');

        $data = $this->Products_Model->countdata($user_id);

        //print_r($this->db->last_query());die;

        if (!empty($data)) {

            $this->response([

                'status' => true,

                'message' => 'Your  Notification',

                'data' => $data,

            ], REST_Controller::HTTP_OK);
        } else {

            $this->response([

                'status' => false,

                'message' => ' Not found',

            ], REST_Controller::HTTP_BAD_REQUEST);

        }

    }

    public function get_cab_charge_post()
    {

        $distance = $this->post('distance');
        $location = $this->post('location');
        $lat = $this->post('lat');
        $lang = $this->post('lang');
        $time1 = $this->post('time');
        $type = $this->post('type');

        if (empty($lat)) {

            $this->response([
                'status' => true,
                'message' => 'lat Required',
            ], REST_Controller::HTTP_OK);
        } else if (empty($lang)) {

            $this->response([
                'status' => true,
                'message' => 'lang Required',
            ], REST_Controller::HTTP_OK);
        } else {
            $user_id = $this->post('user_id');
            date_default_timezone_set("Asia/Calcutta"); //India time (GMT+5:30)
            $currantdate = date('Y-m-d');
            $discount = 0;
            $totaldiscount = 0;
            if ($user_id) {
                $userdata = $this->db->where('id', $user_id)->get('userdetails')->row_array();
                if (!empty($userdata['end_date']) && $userdata['end_date'] >= $currantdate) {
                    $plan_data = $this->db->where('id', $userdata['plan_id'])->get('plans')->row_array();
                    if ($plan_data) {
                        $discount = $plan_data['discount'];
                    }
                }
            }

            // echo $discount; die;

            if ($type == 'intercity') {
                $query = $this->db->query("SELECT city_setup.*,city_setup.taxes as tax_amount,city_setup.cancellation_charges as cancele_charge, city_setup.rate_per_km as city_rete,car_categories.car_type,car_model.car_model,car_model.car_image 
                FROM city_setup
                LEFT JOIN car_categories ON city_setup.car_categories = car_categories.id 
                -- LEFT JOIN city_setup ON city_setup.car_categories = car_categories.id 
                LEFT JOIN car_model ON city_setup.cartype=car_model.id  
                ORDER BY city_setup.id DESC");

                $data1 = $query->result_array();
                //   print_r($data1);die;

                if (!empty($data1)) {
                    foreach ($data1 as $data) {

                        if ($distance >= 1) {
                            $ride_min_amo = $time1 * $data['ride_min_amo'];

                            $rate_per_km = ($data['rate_per_km'] - $discount) * $distance + $data['base_fare'] + $ride_min_amo;

                            $main_rate_per_km = $data['rate_per_km'] * $distance + $data['base_fare'] + $ride_min_amo;

                            $vehicle_type = $data['car_categories'];

                            $rate_per_km1 = $data['city_rete'] - $discount;

                            $main_rate_per_km1 = $data['city_rete'];

                        } else {
                            $ride_min_amo = $time1 * $data['ride_min_amo'];
                            $rate_per_km = $data['min_fare'] + $ride_min_amo;
                            $vehicle_type = $data['car_categories'];

                            $rate_per_km1 = $data['city_rete'] - $discount;
                        }

                        $query = $this->db->query("SELECT * FROM settings");

                        $data3 = $query->row();

                        $radius = $data3->radius;


                        $currdate = date("Y-m-d");


                        $time = date('H:i:s');


                        $query = $this->db->query("SELECT *, (6371 * acos(cos(radians($lat)) *  cos(radians(lat)) * cos(radians(lang) - radians($lang)) +  sin(radians($lat)) *  sin(radians(lat)))) AS distance
                        FROM surge_charge
                        WHERE is_active = 1 AND vehicle_type = $vehicle_type AND date = '$currdate' AND start_time < '$time' AND end_time > '$time' ");
                        $data4 = $query->result_array();
                        $surge = "Not Available";
                        $surgeData = [];
                        foreach ($data4 as $key => $dt) {
                            if ($dt['distance'] <= $dt['radius']) {
                                $surge = "available";
                                $surgeData[] = $dt;
                            }
                        }

                        $gst = $data3->service_gst_charge;

                        $data2[] = array(
                            "cartype" => isset($data['car_model']) ? $data['car_model'] : 'Auto',
                            "amount" => $rate_per_km,
                            "rate_per_km" => $rate_per_km1 * $distance,
                            "base_fare" => $data['base_fare'],
                            "taxi_id" => $data['id'],
                            "cancellation_charges" => $data['cancele_charge'],
                            "min_fare" => $data['min_fare'],
                            "time_cahrge" => $ride_min_amo,
                            "car_categories" => $data['car_type'],
                            "admin_commission" => '0',//$data['admin_commission'],
                            "gst" => $data['tax_amount'],
                            "serge" => $surge,
                            "surge_charge" => $surgeData,
                            "car_image" => base_url('/upload/' . $data['car_image']),
                        );
                    }

                    $this->response([

                        'status' => true,

                        'message' => 'Cab Detail',

                        'data' => $data2,

                    ], REST_Controller::HTTP_OK);

                }


            } elseif ($type == 'schedule') {
                $query = $this->db->query("SELECT schedules.*,schedules.taxes as taxes_amount,schedules.cancellation_charges as cancele_charge, schedules.rate_per_km as city_rete,car_categories.car_type,car_model.car_model,car_model.car_image 
                FROM schedules
                LEFT JOIN car_categories ON schedules.car_categories = car_categories.id 
                -- LEFT JOIN schedules ON schedules.car_categories = car_categories.id 
                LEFT JOIN car_model ON schedules.cartype=car_model.id
                ORDER BY schedules.id DESC");

                $data1 = $query->result_array();

                // print_r($this->db->last_query());die;

                if (!empty($data1)) {
                    foreach ($data1 as $data) {


                        // print_r($data1);die;

                        if ($distance >= 1) {
                            $ride_min_amo = $time1 * $data['ride_min_amo'];

                            $rate_per_km = ($data['rate_per_km'] - $discount) * $distance + $data['base_fare'] + $ride_min_amo;

                            $main_rate_per_km = $data['rate_per_km'] * $distance + $data['base_fare'] + $ride_min_amo;

                            $vehicle_type = @$data['car_categories'];

                            $rate_per_km1 = $data['city_rete'] - $discount;
                            $main_rate_per_km1 = $data['city_rete'];

                        } else {
                            $ride_min_amo = $time1 * $data['ride_min_amo'];
                            $rate_per_km = $data['min_fare'] + $ride_min_amo;
                            $vehicle_type = $data['car_categories'];

                            $rate_per_km1 = $data['city_rete'] - $discount;
                        }

                        $query = $this->db->query("SELECT * FROM settings");

                        $data3 = $query->row();

                        $radius = $data3->radius;

                        $currdate = date("Y-m-d");


                        $time = date('H:i:s');


                        $query = $this->db->query("SELECT *, (6371 * acos(cos(radians($lat)) *  cos(radians(lat)) * cos(radians(lang) - radians($lang)) +  sin(radians($lat)) *  sin(radians(lat)))) AS distance
                        FROM surge_charge
                        WHERE is_active = 1 AND vehicle_type = $vehicle_type AND date = '$currdate' AND start_time < '$time' AND end_time > '$time' ");
                        $data4 = $query->result_array();

                        $surge = "Not Available";
                        $surgeData = [];
                        foreach ($data4 as $key => $dt) {
                            if ($dt['distance'] <= $dt['radius']) {
                                $surge = "available";
                                $surgeData[] = $dt;
                            }
                        }

                        $gst = $data3->service_gst_charge;

                        $data2[] = array(
                            "cartype" => isset($data['car_model']) ? $data['car_model'] : 'Auto',
                            "amount" => $rate_per_km,
                            "main_amount" => $main_rate_per_km,
                            "rate_per_km" => $rate_per_km1 * $distance,
                            "main_rate_per_km" => $main_rate_per_km1 * $distance,
                            "base_fare" => $data['base_fare'],
                            "taxi_id" => $data['id'],
                            "cancellation_charges" => $data['cancele_charge'],
                            "min_fare" => $data['min_fare'],
                            "time_cahrge" => $ride_min_amo,
                            "car_categories" => $data['car_type'],
                            "admin_commission" => '0',//$data['admin_commission'],
                            "gst" => $data['taxes_amount'],
                            "serge" => $surge,
                            "surge_charge" => $surgeData,
                            "car_image" => base_url('/upload/' . $data['car_image'])
                        );
                    }

                    $this->response([

                        'status' => true,

                        'message' => 'Cab Detail',

                        'data' => $data2,

                    ], REST_Controller::HTTP_OK);

                }


            } elseif ($type == 'rental') {
                $query = $this->db->query("SELECT houly_setup.*,houly_setup.taxes as taxes_amount,houly_setup.cancellation_charges as cancele_charge, houly_setup.rate_per_km as city_rete,car_categories.car_type,car_model.car_model,car_model.car_image 
                FROM houly_setup
                LEFT JOIN car_categories ON houly_setup.car_categories = car_categories.id 
                -- LEFT JOIN schedules ON schedules.car_categories = car_categories.id 
                LEFT JOIN car_model ON houly_setup.cartype=car_model.id  
                ORDER BY houly_setup.id DESC");

                $data1 = $query->result_array();


                if (!empty($data1)) {
                    foreach ($data1 as $data) {



                        if ($distance >= 1) {
                            $ride_min_amo = $time1 * $data['rate_per_hour'];

                            $rate_per_km = ($data['rate_per_km'] - $discount) * $distance + $data['fixed_rate'] + $ride_min_amo;

                            $vehicle_type = $data['car_categories'];

                            $rate_per_km1 = $data['city_rete'] - $discount;

                        } else {
                            $ride_min_amo = $time1 * $data['ride_min_amo'];
                            $rate_per_km = $ride_min_amo;
                            $vehicle_type = $data['car_categories'];

                            $rate_per_km1 = $data['city_rete'] - $discount;
                        }

                        $query = $this->db->query("SELECT * FROM settings");

                        $data3 = $query->row();

                        $radius = $data3->radius;

                        $currdate = date("Y-m-d");


                        $time = date('H:i:s');


                        $query = $this->db->query("SELECT *, (6371 * acos(cos(radians($lat)) *  cos(radians(lat)) * cos(radians(lang) - radians($lang)) +  sin(radians($lat)) *  sin(radians(lat)))) AS distance
                        FROM surge_charge
                        WHERE is_active = 1 AND vehicle_type = $vehicle_type AND date = '$currdate' AND start_time < '$time' AND end_time > '$time' ");
                        $data4 = $query->result_array();

                        $surge = "Not Available";
                        $surgeData = [];
                        foreach ($data4 as $key => $dt) {
                            if ($dt['distance'] <= $dt['radius']) {
                                $surge = "available";
                                $surgeData[] = $dt;
                            }
                        }

                        $gst = $data3->service_gst_charge;

                        $data2[] = array(
                            "cartype" => isset($data['car_model']) ? $data['car_model'] : 'Auto',
                            "amount" => $rate_per_km,
                            "rate_per_km" => $rate_per_km1 * $distance,
                            "base_fare" => $data['fixed_rate'],
                            "taxi_id" => $data['id'],
                            "cancellation_charges" => $data['cancele_charge'],
                            "min_fare" => @$data['min_fare'],
                            "time_cahrge" => $ride_min_amo,
                            "car_categories" => $data['car_type'],
                            "gst" => $data['taxes_amount'],
                            "admin_commission" => '0',//$data['admin_commission'],
                            "serge" => $surge,
                            "surge_charge" => $surgeData,
                            "car_image" => base_url('/upload/' . $data['car_image']),
                        );
                    }

                    $this->response([

                        'status' => true,

                        'message' => 'Cab Detail',

                        'data' => $data2,

                    ], REST_Controller::HTTP_OK);

                }


            } else {
                $query = $this->db->query("SELECT cabdetails.*,car_categories.car_type,car_model.car_model,car_model.car_image 
                FROM cabdetails
                LEFT JOIN car_categories ON cabdetails.car_categories = car_categories.id 
                LEFT JOIN car_model ON cabdetails.cartype=car_model.id  
                ORDER BY cabdetails.id DESC");

                $data1 = $query->result_array();


                if (!empty($data1)) {
                    foreach ($data1 as $data) {

                        if ($distance >= 1) {
                            $ride_min_amo = $time1 * $data['ride_min_amo'];

                            $rate_per_km = ($data['rate_per_km'] - $discount) * $distance + $data['base_fare'] + $ride_min_amo;

                            $main_rate_per_km = $data['rate_per_km'] * $distance + $data['base_fare'] + $ride_min_amo;

                            $vehicle_type = $data['car_categories'];
                        } else {
                            $ride_min_amo = $time1 * $data['ride_min_amo'];
                            $rate_per_km = $data['min_fare'] + $ride_min_amo;
                            $vehicle_type = $data['car_categories'];
                        }

                        $query = $this->db->query("SELECT * FROM settings");

                        $data3 = $query->row();

                        $radius = $data3->radius;


                        $currdate = date("Y-m-d");


                        $time = date('H:i:s');






                        $query = $this->db->query("SELECT *, (6371 * acos(cos(radians($lat)) *  cos(radians(lat)) * cos(radians(lang) - radians($lang)) +  sin(radians($lat)) *  sin(radians(lat)))) AS distance
                        FROM surge_charge
                        WHERE is_active = 1 AND vehicle_type = $vehicle_type AND date = '$currdate' AND start_time < '$time' AND end_time > '$time' ");
                        $data4 = $query->result_array();


                        $surge = "Not Available";
                        $surgeData = [];
                        foreach ($data4 as $key => $dt) {
                            if ($dt['distance'] <= $dt['radius']) {
                                $surge = "available";
                                $surgeData[] = $dt;
                            }
                        }

                        $gst = $data3->service_gst_charge;

                        $data2[] = array(
                            "cartype" => isset($data['car_model']) ? $data['car_model'] : 'Auto',
                            "amount" => $rate_per_km,
                            "main_amount" => $main_rate_per_km,
                            "rate_per_km" => ($data['rate_per_km'] - $discount) * $distance,
                            "main_rate_per_km" => $data['rate_per_km'] * $distance,
                            "base_fare" => $data['base_fare'],
                            "taxi_id" => $data['id'],
                            "cancellation_charges" => $data['cancellation_charges'],
                            "min_fare" => $data['min_fare'],
                            "time_cahrge" => $ride_min_amo,
                            "car_categories" => $data['car_type'],
                            "gst" => $data['taxes'],
                            "serge" => $surge,
                            "surge_charge" => $surgeData,
                            "admin_commission" => '0',//$data['admin_commission'],
                            "car_image" => base_url('/upload/' . $data['car_image'])
                        );
                    }

                    $this->response([

                        'status' => true,

                        'message' => 'Cab Detail',

                        'data' => $data2,

                    ], REST_Controller::HTTP_OK);

                }
            }
        }

    }

    public function checkTime1($time0, $time2)
    {
        /* $start = strtotime($time1);
        $end = strtotime($time2);
        //  $start-$end;die;
        if ($end-$start > 0)
        return 1;
        else
        return 0;*/

        $time = date("g:i A");

        $current_time = $time;
        $sunrise = date("g:i a", strtotime($time0));
        $sunset = date("g:i a", strtotime($time2));
        $date1 = DateTime::createFromFormat('h:i a', $current_time);

        $date2 = DateTime::createFromFormat('h:i a', $sunrise);
        $date3 = DateTime::createFromFormat('h:i a', $sunset);
        if ($date1 < $date2) {

            return 1;
        } elseif ($date1 < $date3) {
            return 0;
        } else {

            return 0;
        }

    }


    public function get_cab_intercity_post()
    {


        $pic_city = $this->post('pic_city');
        $drop_city = $this->post('drop_city');
        $lat = $this->post('lat');
        $lang = $this->post('lang');


        if (empty($pic_city)) {

            $this->response([
                'status' => true,
                'message' => 'Pic city Required',
            ], REST_Controller::HTTP_OK);
        } elseif (empty($drop_city)) {

            $this->response([
                'status' => true,
                'message' => 'Drop city Required',
            ], REST_Controller::HTTP_OK);
        } else {


            // $query = $this->db->query("SELECT city_setup.*
            //     FROM city_setup  like pic_location='$pic_city' and drop_location='$drop_city'
            //     ORDER BY city_setup.id DESC");
            // $data1 = $query->row_array();


            $query = $this->db
                ->select('*')
                ->from('city_setup')
                ->like('pic_location', $pic_city)
                ->like('drop_location', $drop_city)
                ->order_by('id', 'DESC')
                ->get();

            $data1 = $query->row_array();

            if (!empty($data1)) {
                foreach ($data1 as $data) {

                    $vehicle_type = $data['car_categories'];
                    $admin_commission = $data['admin_commission'];

                }

                $query = $this->db->query("SELECT * FROM settings");

                $data3 = $query->row();

                $radius = $data3->radius;
                date_default_timezone_set("Asia/Calcutta");


                $currdate = date("Y-m-d");


                $time = date('H:i:s');


                // $query = $this->db->query("SELECT *, (6371 * acos(cos(radians($lat)) *  cos(radians(lat)) * cos(radians(lang) - radians($lang)) +  sin(radians($lat)) *  sin(radians(lat)))) AS distance
                //     FROM surge_charge
                //     WHERE is_active = 1 AND vehicle_type = $vehicle_type AND date = '$currdate' AND start_time < '$time' AND end_time > '$time' ");
                // $data4 = $query->result_array();

                $surge = "Not Available";
                $surgeData = [];
                foreach ($data4 as $key => $dt) {
                    if ($dt['distance'] <= $dt['radius']) {
                        $surge = "available";
                        $surgeData[] = $dt;
                    }
                }

                $gst = $data3->service_gst_charge;


                $data2[] = array(
                    "cartype" => isset($data1['car_categories']) ? $data1['car_categories'] : '',
                    "amount" => $rate_per_km,
                    "rate_per_km" => $rate_per_km1 * $distance,
                    "fixed_amount" => $data1['fixed_amount'],
                    "taxi_id" => $data1['id'],
                    "pic_location" => $data1['pic_location'],
                    "drop_location" => $data1['drop_location'],
                    "cancellation_charges" => $data1['cancellation_charges'],
                    "min_fare" => $data1['min_fare'],
                    "time_cahrge" => $ride_min_amo,
                    "car_categories" => $data1['car_type'],
                    "admin_commission" => $data1['admin_commission'],
                    "gst" => $data1['taxes'],
                    "serge" => $surge,
                    "surge_charge" => $surgeData
                );
            }


            $this->response([

                'status' => true,

                'message' => 'Cab Detail',

                'data' => (isset($data2) && !empty($data2)) ? $data2 : [],

            ], REST_Controller::HTTP_OK);







        }
    }


}
