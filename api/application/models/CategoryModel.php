<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');



class CategoryModel extends CI_Model {



    public function __construct() {

        parent::__construct();

        

        // Load the database library

        $this->load->database();

        

        // $this->userTbl = 'registers';

    }



    public function getAllCategory(){

        $this->db->select('id,title,description,image');

        $this->db->from('categories');

        $data = $this->db->get()->result();

        return $data;

    }

    public function allMenus(){

        $this->db->select('*');

        $this->db->from('shop_branch_menus');

        $data = $this->db->get()->result();

        if($data){
          return $data;
        }

        else{
          return false;
        }

    }



    public function menuProducts($shop_menu_id){

        $this->db->select('products.* ,(SUM(`product_rating`.`one_rating`)+SUM(`product_rating`.`two_rating`)+SUM(`product_rating`.`three_rating`)+SUM(`product_rating`.`four_rating`)+SUM(`product_rating`.`five_rating`))as rating');

        $this->db->from('products');
        $this->db->join('shop_branch_menus','shop_branch_menus.shop_menu_id = products.shop_menu_id');
        $this->db->join('product_rating','product_rating.product_id = products.product_id','LEFT');
        $this->db->where('find_in_set("'.$shop_menu_id.'",products.shop_menu_id) <> 0');        
        $this->db->group_by('products.product_id');
        $data = $this->db->get()->result_array();

        if($data){
          return $data;
        }

        else{
          return false;
        }

    }



     public function getCatByVendorId($v_id){

        $this->db->select('products.category_id as id,categories.title,categories.description,categories.image');
        $this->db->from('products');
        $this->db->where('farmer_id',$v_id);
        $this->db->distinct();
        $this->db->join('categories','categories.id = products.category_id');
        $data = $this->db->get()->result();

        return $data;

    }



    public function getAllProducts($data){

        if($data['farmer_id'])
        {

          $this->db->select('*');

          $this->db->from('products');

          $this->db->where('farmer_id',$data['farmer_id']);

          $data = $this->db->get()->result_array();


        }

        elseif($data['availability']){

         // echo "string";die;

        $currdate = $data['availability'];
        
        $data = $this->db->query('SELECT product_id,product_name,product_description,product_image,in_stock,price,discount_price,off_percentage,quantity,net_weight,wishlist_status,volume FROM products WHERE availability  Like "%'.$currdate.'%"' )->result_array();

        return $data;


          // $this->db->select('product_id,product_name,product_description,product_image,in_stock,price,discount_price,off_percentage,quantity,net_weight,wishlist_status');

          // $this->db->from('products');

          // $this->db->like('availability', $data['availability']);

          // $data = $this->db->get()->result_array(); 
        }

        elseif($data['product_name']){
          $this->db->select('product_id,product_name,product_description,product_image,in_stock,price,discount_price,off_percentage,quantity,net_weight,volume,wishlist_status');

          $this->db->from('products');

          $this->db->like('product_name',$data['product_name']);

          $data = $this->db->get()->result_array();
        }

        else{

          $this->db->select('*');

          $this->db->from('products');

          $data = $this->db->get()->result_array();
        }

        if($data){

          return $data;

        }

        else{
          return false;
        }


    }



    public function getProductByCategory($category_id){

        $this->db->select('categories.pro_cat_banner,product_id,product_name,product_description,product_image,category_id,categories.title,in_stock,price,discount_price,discount_type,off_percentage,quantity,net_weight,volume,wishlist_status,store_id,product_status,unit.unit_name,product_rating.rating,product_rating.comment,products.unit_size');

        $this->db->from('products');

        $this->db->where('category_id',$category_id);

        $this->db->where('product_status',1);
       

        $this->db->join('categories','categories.id = products.category_id');
        
        $this->db->join('unit','products.unit = unit.id');

         $this->db->join('product_rating','product_rating.products_id=products.product_id','left');

         $this->db->group_by('product_id');




        $data = $this->db->get()->result_array();

        return $data;

    }
     public function get_ReviewProduct($product_id){

        $this->db->select('rating');

        $this->db->from('products');

        $this->db->where('product_rating.products_id',$product_id);

        $this->db->join('product_rating','product_rating.products_id = products.product_id');
        
      


        $data = $this->db->get()->result_array();

        return $data;

    }

     public function get_reviewdata($product_id){

        $this->db->select('rating');

        $this->db->from('products');

        $this->db->where('product_rating.products_id',$product_id);

        $this->db->join('product_rating','product_rating.products_id = products.product_id');


        $data = $this->db->get()->result_array();

        return $data;

    }






     public function myOrder($user_id){

       $this->db->select('*');

        $this->db->from('sale as s');

        $this->db->join('users','users.user_id = s.restaurant_id','left');

        $this->db->where('s.user_id',$user_id);

        $this->db->order_by('sale_id','desc');

        $data = $this->db->get()->result();

        return $data;

    }

    
 



     public function store_order($store_id){
$ignore = array(1, 4);

       $this->db->select('*');

        $this->db->from('sale as s');

         $this->db->where('s.restaurant_id',$store_id);

         $this->db->join('registers','registers.user_id = s.user_id');


$this->db->where_not_in('s.status', $ignore);
        $data = $this->db->get()->result();

        return $data;

    }


     public function store_all_data($store_id){

       $this->db->select('s.*,registers.user_fullname,registers.user_email,registers.user_phone');

        $this->db->from('sale as s');

        $this->db->where('s.restaurant_id',$store_id);

        $this->db->join('registers','registers.user_id = s.user_id');

        // $this->db->join('products as p ','p.product_id = sale.product_id');

        $data = $this->db->get()->result();

        return $data;

    }

    public function OrderDetails($order_id){

       $this->db->select('*');

        $this->db->from('sale as s');

        $this->db->where('s.sale_id',$order_id);

        //$this->db->join('sale_items','r.user_id = sale.user_id');

        // $this->db->join('products as p ','p.product_id = sale.product_id');

        $data = $this->db->get()->result();

        return $data;

    }



    public function singleProductDescription_old($product_id){

        $this->db->select('products.product_id,product_name,products.farmer_id,users.user_image,users.user_name,product_description,product_image,in_stock,price,discount_price,off_percentage,quantity,net_weight,wishlist_status,availability,users.user_email,users.user_phone,users.street_address,bankAcoountHolderName,bankName,rating.review,rating.rating,rating.date,rating.reviewer_name,rating.user_id as uid,accountNo,ifscCode,products.volume,ROUND(AVG(rating)),COUNT(review)');

        $this->db->from('products');

        $this->db->where('products.product_id',$product_id);

        $this->db->join('users','users.user_id = products.farmer_id');

        $this->db->join('rating','rating.product_id = products.product_id');

        $data = $this->db->get()->result_array();

        return $data;

    }
    public function singleProductDescription($product_id){

        $this->db->select('products.product_id,product_name,products.store_id,users.user_image,users.user_name,product_description,product_image,in_stock,price,discount_price,off_percentage,quantity,net_weight,wishlist_status,availability,users.user_email,users.user_phone,users.street_address,bankAcoountHolderName,bankName,accountNo,ifscCode,products.volume');

        $this->db->from('products');
        $this->db->join('users','users.user_id = products.store_id');
        $this->db->where('products.product_id',$product_id);
        $this->db->where('products.product_status',1);

        $data = $this->db->get()->result_array();
        return $data;
    }



    public function contactFormData($contactFormData){

        $this->db->insert('contacts',$contactFormData);

        return $this->db->insert_id();

    }



    public function addWishlist($wishlist){

        $this->db->insert('wishlists',$wishlist);

        return $this->db->insert_id();

    }



    public function getWishlist($user_id){

        $this->db->select('wishlists.product_id,products.product_name,products.product_description,products.product_image,products.in_stock,products.price,products.discount_price,products.off_percentage,products.quantity,products.net_weight,wishlists.wishlist_status,products.volume');

        $this->db->from('wishlists');

        $this->db->where('wishlists.user_id',$user_id);

        $this->db->join('products','products.product_id = wishlists.product_id');

        $data = $this->db->get()->result();

        return $data;

    }



    public function deleteWishlist($product_id,$user_id){

      $this->db->select("*");    

      $this->db->from('wishlists');

      $this->db->where('product_id',$product_id);

      $this->db->where('user_id',$user_id);

      $data = $this->db->get()->row();

      if($data)

      {

          $this->db->where('product_id', $product_id);

          $this->db->where('user_id',$user_id);

          $this->db->delete('wishlists');

          return true;

      }

      else

      {

        return false;

      }
  

    }


    public function mostView(){
      $this->db->select('most_view_products.product_id,products.product_name,products.product_description,products.product_image,products.in_stock,products.price,products.discount_price,products.off_percentage,products.quantity,products.net_weight,count_status');

      $this->db->from('products');

      $this->db->order_by('rand()');

      $this->db->join('most_view_products','products.product_id = most_view_products.product_id');

      $data = $this->db->get()->result_array();

      if($data){
        return $data;
      }

      else{
        return false;
      }
    }


    public function couponListing(){
      $this->db->select("*");    

      $this->db->from('coupons');

      $data = $this->db->get()->result();

      if($data)

      {

        return $data;

      }

      else

      {

        return false;

      }
  
    }


    public function settings($settings_data){

        $this->db->insert('settings',$settings_data);

        return $this->db->insert_id();

    }

     public function singleRowdata($where_data,$table){  
    $this->db->where($where_data);
    $query = $this->db->get($table);
    return $query->row();
  }

    public function update($table,$data,$where_data){
    $this->db->where($where_data);
    $insertData=$this->db->update($table,$data);
    if($insertData){
      return TRUE;
    }else{
      return FALSE;
    }
  }


    public function getstore_address(){

        $this->db->select('*');

        $this->db->from('users');

        $this->db->where('role_status','0');

        $data = $this->db->get()->result();

        return $data;

    }


    public function add_review($add_review){

        $this->db->insert('app_rating',$add_review);

        return $this->db->insert_id();

    }
    public function store_review($store_review){

        $this->db->insert('store_feedback',$store_review);

        return $this->db->insert_id();

    }

    public function get_profile($user_id){

        $this->db->select('*');

        $this->db->from('registers');

        $this->db->where('user_id',$user_id);

        $data = $this->db->get()->result_array();

        return $data;

    }

     public function get_store_profile($user_id){

        $this->db->select('*');

        $this->db->from('users');

        $this->db->where('user_id',$user_id);

        $data = $this->db->get()->result_array();

        return $data;

    }
     public function insert($data,$table){      
      $this->db->set($data);
      $insertData = $this->db->insert($table);
      if($insertData){
        return $this->db->insert_id();;
      }else{
        return FALSE;
      }
  }


      public function get_screen(){

        $this->db->select('*');

        $this->db->from('splash_screen');

        $data = $this->db->get()->result();

        return $data;

    }

    public function get_color(){

        $this->db->select('*');

        $this->db->from('colors');
        
        $data = $this->db->get()->result();

        return $data;

    }

      public function get_type(){

        $this->db->select('*');

        $this->db->from('shipping');

        $this->db->where('status',1);
        
        $data = $this->db->get()->result();

        return $data;

    }

     public function get_charge(){

        $this->db->select('*');

        $this->db->from('delivery_fee');

        
        $data = $this->db->get()->result();

        return $data;

    }

    public function get_country(){

        $this->db->select('*');

        $this->db->from('countries');

        $data = $this->db->get()->result();

        return $data;

    }
    public function get_states($country_id){

        $this->db->select('*');

        $this->db->from('countries_states');

        $this->db->where('country_id',$country_id);

        $data = $this->db->get()->result();

        return $data;

    }
     public function get_city($state_id){

        $this->db->select('*');

        $this->db->from('countries_cities');

        $this->db->where('state_id',$state_id);

        $data = $this->db->get()->result();

        return $data;

    }

    public function product_variant_group_by($product_id){

        $this->db->select('*');

        $this->db->from('product_variant');

        $this->db->where('product_variant.product_id',$product_id);
        $this->db->group_by('product_variant.attribute_id');

        $data = $this->db->get()->result();

        return $data;

    } public function product_variant($attribute_id,$product_id){

        $this->db->select('*');

        $this->db->from('product_variant');

        $this->db->where('product_variant.attribute_id',$attribute_id);

        $this->db->where('product_variant.product_id',$product_id);
       
        $data = $this->db->get()->result();

        return $data;

    }

       public function get_app_review(){

        $this->db->select('product_id,product_name,product_description,product_image,in_stock,price,discount_price,discount_type,off_percentage,quantity,net_weight,volume,wishlist_status,store_id,product_status,unit.unit_name,products.unit_size,registers.user_fullname,registers.user_image,product_rating.comment,product_rating.rating');

        $this->db->from('products');

        $this->db->join('unit','products.unit = unit.id');

        $this->db->join('product_rating','product_rating.	product_rating.products_id = products.product_id');


        $this->db->join('registers','registers.user_id = product_rating.user_id');


        $data = $this->db->get()->result();

        return $data;

    }

  public function get_cart_data($where)
   {
    $this->db->select('*');
    $this->db->from('product_cart');
    $this->db->where($where);
    $query = $this->db->get();
    return $query->row();

   }
 



}