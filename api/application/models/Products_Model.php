<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class Products_Model extends CI_Model {



    public function __construct() {

        parent::__construct();

        

        // Load the database library

        $this->load->database();

        

        $this->userTbl = 'products';

        $this->review_table = 'driver_review';

    }



    public function SingleProduct($id)

    {

        $this->db->select('*');

        $this->db->from($this->userTbl);

        $this->db->where('product_id',$id);

        $query = $this->db->get();

        $result = $query->row_array();

        

        return $result;

    }





    public function GetSubCategory($cat_id)

    {

        $this->db->select('*');

        $this->db->from('subcategories');

        $this->db->where('cat_id',$cat_id);

        $query = $this->db->get();

        $result = $query->result();

        

        return $result;

    }



    public function Get_User_Reviews($id)

    {

        $this->db->select('product_review.*,registers.user_fullname');

        $this->db->from($this->review_table);

        $this->db->join('registers','registers.user_id = product_review.user_id');

        $this->db->where('product_id',$id);

        $query = $this->db->get();

        $result = $query->result_array();

        

        return $result;

    }



    public function Post_User_Reviews($review_data){

       $this->status = 0;

       $this->db->select('*');

       $this->db->from($this->review_table);

       $this->db->where(array('driver_id'=>$review_data['driver_id'],'user_id'=>$review_data['user_id'],'booking_id'=>$review_data['booking_id']));

       $query = $this->db->get()->result();

       if(!empty($review_data)){

       if(count($query) == 0){

        if($this->db->insert($this->review_table,$review_data)){

            $this->status = 1;

            

        }

        else {

           $this->status = 0;

        }

    }

    else {

        $this->db->where(array('driver_id'=>$review_data['driver_id'],'user_id'=>$review_data['user_id'],'booking_id'=>$review_data['booking_id']));

        if($this->db->update($this->review_table,$review_data)){

            

            $this->status = 2;

        }

        else {

            $this->status = 0;

        }

    }

      } 

      else {

        $this->status = 0;

      }  

        

        return $this->status;

    }







    public function Banner(){

        $this->db->select('*');

        $this->db->from('banner');

        $this->db->where('slider_status','1');

        $this->db->order_by('id','desc');

        //$this->db->limit(4);

        $query = $this->db->get();

        $result = $query->result_array();

        

        return $result;

    }


    public function Category_banner(){

        $this->db->select('*');

        $this->db->from('category_banner');


        $query = $this->db->get();

        $result = $query->result_array();

        

        return $result;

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



    public function HomeProducts(){

        $this->db->select('*');

        $this->db->from('products');

        // $this->db->order_by('id','desc');

        $this->db->limit(5);

        $query = $this->db->get();

        $result = $query->result_array();



        return $result;



    }



    public function GetAllCategory(){

        $this->db->select('*');

        $this->db->from('categories');

        $this->db->where('status',1);

        $query = $this->db->get();

        $result = $query->result_array();



        return $result;





    }



   public function GetAllState(){

        $this->db->select('*');

        $this->db->from('States');

        $query = $this->db->get();

        $result = $query->result_array();



        return $result;





    }

    



    public function GetProductByCategoryId($id){



         



        $this->db->select('*');

        $this->db->from('products');

        if($id == 9){

            

        }

        else {

        $this->db->where('State_code',$id);

        }

        $query = $this->db->get();

        $result = $query->result_array();



        return $result;



    }



    public function addWishList($data){
      $this->db->select('*');
    $this->db->from('product_wishlist');
    $this->db->where($data);
    $query = $this->db->get();
    $result = $query->result_array();
    if(count($result)>0){
      $this->db->where($data);
      
    if($this->db->delete('product_wishlist')){
      return 'Removed from wishlist';
    }
    else {
      
    }
    }
    else {
    if($this->db->insert('product_wishlist',$data)){
      return 'added to wishlist';
    }
    else {
      
    }

  }
  }


     public function getWishList($data){
       
      $this->db->select('*');

      $this->db->from('product_wishlist');

      $this->db->join('products', 'products.product_id = product_wishlist.product_id','left');

      $this->db->join('product_rating','product_rating.products_id=products.product_id','left');

       $this->db->join('unit','products.unit=unit.id','left');

      $this->db->where('product_wishlist.user_id', $data['user_id']); 

      $this->db->group_by('product_wishlist.product_id');


      $query = $this->db->get();

      $result = $query->result_array();

      return $result;

    }





     public function search($search){

         $this->db->select('product_id,product_name,product_description,product_image,category_id,in_stock,price,discount_price,discount_type,off_percentage,quantity,net_weight,volume,wishlist_status,store_id,product_status,unit.unit_name,unit_size');

         $this->db->from('products');


          $this->db->join('unit','products.unit = unit.id');

          $this->db->group_by('product_id');


         if($search){

            $query = $this->db->like('product_name', $search);

            //$this->db->or_like('product_description', $search);

            //$this->db->or_like('product_pincode', $search);

            $query = $this->db->get();

            $result = $query->result_array();

        }

        return !empty($result)?$result:false;

   }





    





    public function GetProductById($id,$user_id){

         $this->db->select('products.*,product_review.comment,product_review.rating,product_wishlist.user_id as wishlist_status');

         $this->db->from('products');

         $this->db->join('product_review','product_review.product_id=products.product_id','left');

         $this->db->join('product_wishlist','product_wishlist.product_id=products.product_id AND product_wishlist.user_id='.$user_id,'left');

        

        $this->db->where('category_id',$id);

        $query = $this->db->get();

        $result = $query->result_array();

        return $result;

    }





    public function GetAllProductById($id,$user_id){

        

        $this->db->select('products.*,product_review.comment,product_review.rating,product_wishlist.user_id as wishlist_status');

        $this->db->from('products');

        $this->db->join('product_review','product_review.product_id=products.product_id','left');

        $this->db->join('product_wishlist','product_wishlist.product_id=products.product_id AND product_wishlist.user_id='.$user_id,'left');

        

        

        $this->db->group_by('products.product_id');

        if(!empty($id)){

            if($id == 8){

                $this->db->where('State_code',8);

            }

            else if($id == 2) {

                $this->db->where('State_code',2);

            }

            else {

                $this->db->where('State_code',$id);

            }

            

        }

        

        else {

           $this->db->where('State_code',2); 

        }

        $query = $this->db->get();

        $result = $query->result_array();

        return $result;

    }





    public function ProductSorting($id,$user_id){

        if($id == 1){

            $this->db->select('products.*,product_review.*');

            $this->db->distinct();

            $this->db->from('products');

            $this->db->join('sale_items', 'sale_items.product_id = products.product_id');

            $this->db->join('product_review','product_review.product_id=products.product_id','left');

             $this->db->join('product_wishlist','product_wishlist.product_id=products.product_id AND product_wishlist.user_id='.$user_id,'left');

        }

        else if($id == 2){

            $this->db->select('products.*,product_review.comment,product_review.rating');

            $this->db->from('products');

            $this->db->join('product_review','product_review.product_id=products.product_id','left');

             $this->db->join('product_wishlist','product_wishlist.product_id=products.product_id AND product_wishlist.user_id='.$user_id,'left');

            $this->db->order_by('products.product_id','desc');

            $this->db->limit(9);

        }

        else if($id == 3){

           $this->db->select('products.*,product_review.comment,product_review.rating');

            $this->db->from('products');

            $this->db->join('product_review','product_review.product_id=products.product_id','left');

             $this->db->join('product_wishlist','product_wishlist.product_id=products.product_id AND product_wishlist.user_id='.$user_id,'left');

            $this->db->order_by('price','asc');

        }

        else if($id == 4) {

            $this->db->select('products.*,product_review.comment,product_review.rating');

            $this->db->from('products');

            $this->db->join('product_review','product_review.product_id=products.product_id','left');

             $this->db->join('product_wishlist','product_wishlist.product_id=products.product_id AND product_wishlist.user_id='.$user_id,'left');

            $this->db->order_by('price','desc');

        }

        else if($id == 0)  { 

             $this->db->select('products.*,product_review.comment,product_review.rating');

            $this->db->from('products');

            $this->db->join('product_review','product_review.product_id=products.product_id','left');

             $this->db->join('product_wishlist','product_wishlist.product_id=products.product_id AND product_wishlist.user_id='.$user_id,'left');

             $this->db->group_by("products.product_id");

            }

            else {

                

            }

        $result = $this->db->get()->result_array();

        return $result;

    }





    public function RangeFilter($f,$l){

        $this->db->select("*");

        $this->db->from('products');

        $this->db->where('price >=', $f);

        $this->db->where('price <=',$l);

        $result = $this->db->get()->result_array();

        return $result;

    }

    public function low_to_high($f,$l){

        $this->db->select("*");

        $this->db->from('products');

        $this->db->where('price <=', $f);

        $this->db->where('price >=',$l);

        $result = $this->db->get()->result_array();

        return $result;

    }





    public function rating_filter($id){

       $this->db->select('*');

       $this->db->from('product_review');

       $this->db->where('rating',$id);

       $result = $this->db->get()->result_array();

        return $result;

    }



    public function pincode_filter($pincode){

        $this->db->select('*');

        $this->db->from('products');

        $this->db->where('product_pincode',$pincode);

        $result = $this->db->get()->result_array();

        return $result;

    }



    public function GetAllRestaurant(){

        $this->db->select('*');

        $this->db->from('users');

        $this->db->where('user_type_id!=',1);

        $result = $this->db->get()->result_array();

        return $result;

    }



    public function RestaurantMenuItem(){

        $this->db->select('*');

        $this->db->from('shop_branch_menus');

        //$this->db->where('store_id',$UserId);

        $result = $this->db->get()->result_array();

        return $result;

    }

    public function GetMenuItemsBySubcategoryId($sub_cat_id='',$restaurant_id='')
    {
         $this->db->select('products.*,users.user_name as restaurantname,users.street_address AS address,users.user_phone as restaurantphone,users.user_id as restaurant_id,users.table_per_amount,users.user_image as restaurant_image,latitude,longnitute');
        $this->db->from('products');
        $this->db->join('users','users.user_id = products.farmer_id','left');
        $this->db->join('shop_branch_menus','shop_branch_menus.shop_menu_id = products.shop_menu_id');
        // $this->db->join('product_rating','product_rating.product_id = products.product_id',"left");
        $this->db->where('products.sub_cat_id',$sub_cat_id);
        $this->db->where('products.product_id !=','');
        $this->db->where('products.product_status','1');
        $this->db->where('users.user_status','1');
         $this->db->where('shop_branch_menus.is_status','1');
        if(!empty($restaurant_id)){
          $this->db->where('users.user_id',$restaurant_id);
          // $this->db->order_by('product_rating.rating','DESC');
        }
        
        else{
           // $this->db->order_by('product_rating.rating','DESC');
            $this->db->group_by('products.farmer_id');
           
        }
        //  $this->db->order_by('product_rating.rating','DESC');
        //   $this->db->group_by('products.farmer_id');
        $query = $this->db->get();
        $result = $query->result(); 
        return !empty($result) ? $result:'';

    }
    public function GetMenuItemsBySubcategoryIdNew($sub_cat_id='',$restaurant_id='',$lat='',$lang='')
    {
      $distance=7;
      if(empty($lat && $lang)){

          $select="products.*,users.user_name as restaurantname,users.street_address AS address,users.user_phone as restaurantphone,users.user_id as restaurant_id,users.table_per_amount,users.user_image as restaurant_image,users.latitude,users.longnitute";
           $order_by='products.product_id DESC';
           $having='';

      }else{
          

         //3959 miles 6371 km

        $select="products.*,users.user_name as restaurantname,users.street_address AS address,users.user_phone as restaurantphone,users.user_id as restaurant_id,users.table_per_amount,users.user_image as restaurant_image,users.latitude,users.longnitute,(

                6371 * acos (

                  cos ( radians($lat) )

                  * cos( radians(users.latitude) )

                  * cos( radians(users.longnitute ) - radians($lang) )

                  + sin ( radians($lat) )

                  * sin( radians(users.latitude) )

                )

              ) AS distance";


          $order_by="distance ASC";

          $having=" HAVING distance < $distance";

      }
       if(!empty($restaurant_id)){
        $sql = "SELECT $select FROM products JOIN users
      ON users.user_id = products.farmer_id
      INNER JOIN shop_branch_menus
      ON shop_branch_menus.shop_menu_id = products.shop_menu_id
      WHERE products.sub_cat_id=$sub_cat_id AND products.product_status=1 AND  users.user_id=$restaurant_id AND users.user_status=1 AND shop_branch_menus.is_status =1 $having ORDER BY $order_by";
      } 
      else{
            if(empty($lat && $lang)){

          $select="products.*,users.user_name as restaurantname,users.street_address AS address,users.user_phone as restaurantphone,users.user_id as restaurant_id,users.table_per_amount,users.user_image as restaurant_image,users.latitude,users.longnitute,SUM(product_rating.rating)/COUNT(product_rating.id) as review";
           $order_by='products.product_id DESC';
           $having='';

      }else{
          

         //3959 miles 6371 km

        $select="products.*,users.user_name as restaurantname,users.street_address AS address,users.user_phone as restaurantphone,users.user_id as restaurant_id,users.table_per_amount,users.user_image as restaurant_image,users.latitude,users.longnitute,SUM(product_rating.rating)/COUNT(product_rating.id) as review,(

                6371 * acos (

                  cos ( radians($lat) )

                  * cos( radians(users.latitude) )

                  * cos( radians(users.longnitute ) - radians($lang) )

                  + sin ( radians($lat) )

                  * sin( radians(users.latitude) )

                )

              ) AS distance";


          $order_by="distance ASC";

          $having=" HAVING distance < $distance";

      }

      
        $sql = "SELECT $select FROM products JOIN users
      ON users.user_id = products.farmer_id
      INNER JOIN shop_branch_menus
      ON shop_branch_menus.shop_menu_id = products.shop_menu_id
      LEFT JOIN product_rating
      ON product_rating.product_id = products.product_id
      WHERE products.sub_cat_id=$sub_cat_id AND products.product_status=1 AND users.user_status=1 AND shop_branch_menus.is_status =1 group by products.farmer_id $having ORDER BY review ,$order_by ";
      
   
           
        }
         $data = $this->dynamic_model->get_query_result($sql);
      return $data;
    }
    
    public function GetMenuItemsBySubcategoryIdNew_old($sub_cat_id='',$restaurant_id='',$lat='',$lang='')
    {
      $distance=7;
      if(empty($lat && $lang)){

          $select="products.*,users.user_name as restaurantname,users.street_address AS address,users.user_phone as restaurantphone,users.user_id as restaurant_id,users.table_per_amount,users.user_image as restaurant_image,users.latitude,users.longnitute";
           $order_by='products.product_id DESC';
           $having='';

      }else{
          

         //3959 miles 6371 km

         $select="products.*,users.user_name as restaurantname,users.street_address AS address,users.user_phone as restaurantphone,users.user_id as restaurant_id,users.table_per_amount,users.user_image as restaurant_image,users.latitude,users.longnitute,(

                6371 * acos (

                  cos ( radians($lat) )

                  * cos( radians(users.latitude) )

                  * cos( radians(users.longnitute ) - radians($lang) )

                  + sin ( radians($lat) )

                  * sin( radians(users.latitude) )

                )

              ) AS distance";

          $order_by="distance ASC";

          $having=" HAVING distance < $distance";

      }
       if(!empty($restaurant_id)){
        $sql = "SELECT $select FROM products JOIN users
      ON users.user_id = products.farmer_id
      INNER JOIN shop_branch_menus
      ON shop_branch_menus.shop_menu_id = products.shop_menu_id
      WHERE products.sub_cat_id=$sub_cat_id AND products.product_status=1 AND  users.user_id=$restaurant_id AND users.user_status=1 AND shop_branch_menus.is_status =1 $having ORDER BY $order_by";
      } 
      else{
      $sql = "SELECT $select FROM products JOIN users
      ON users.user_id = products.farmer_id
      INNER JOIN shop_branch_menus
      ON shop_branch_menus.shop_menu_id = products.shop_menu_id
      WHERE products.sub_cat_id=$sub_cat_id AND products.product_status=1 AND users.user_status=1 AND shop_branch_menus.is_status =1 group by products.farmer_id $having ORDER BY $order_by ";
      
   
           
        }
         $data = $this->dynamic_model->get_query_result($sql);
      return $data;
    }
    
    
    
    public function GetMenuItemsBycategoryId($cat_id='',$restaurant_id='')

    {

          $response=array();

          $where = array('cat_id'=>$cat_id);

          $subcategory_data = $this->dynamic_model->getdatafromtable('subcategories',$where);

          if(!empty($subcategory_data)){

          foreach($subcategory_data as $value1){

          $subcat_data["subcat_id"] = $value1['sub_cat_id'];

          $subcat_data["subcat_name"] = $value1['subcat_name'];

          $product_info =$this->GetMenuItemsBySubcategoryId($value1['sub_cat_id'],$restaurant_id);

          $subcat_data["product_info"] =!empty($product_info) ? $product_info:[];

          $response[] = $subcat_data;

          } 

         }

        return $response;

    }



    public function get_near_by_restaurant($lat='',$lang='',$limit='',$offset='')
    {
      $distance=7;
      if(empty($lat && $lang)){

          // $select='users.user_id as restaurant_id,users.user_name as restaurantname,CONCAT(users.street_address, " ", users.user_city, " ", users.user_state) AS address,users.user_phone as restaurantphone,users.user_image as restaurant_image,users.table_per_amount';

          // $order_by='users.user_id DESC';

          // $having='';

           return false;

      }else{

         //3959 miles 6371 km

         $select="users.user_id as restaurant_id,users.user_name as restaurantname,users.user_phone as restaurantphone,users.user_image as restaurant_image,users.street_address AS address,users.table_per_amount,users.latitude,users.longnitute,(

                6371 * acos (

                  cos ( radians($lat) )

                  * cos( radians(users.latitude) )

                  * cos( radians(users.longnitute ) - radians($lang) )

                  + sin ( radians($lat) )

                  * sin( radians(users.latitude) )

                )

              ) AS distance";

          $order_by="distance ASC";

          $having=" HAVING distance < $distance";

      }

     // $sql = "SELECT $select FROM users LEFT JOIN products ON users.user_id= products.farmer_id WHERE users.user_status=1 $having ORDER BY $order_by LIMIT $limit OFFSET $offset";

       $sql = "SELECT $select FROM users WHERE users.user_status=1 AND user_type_id !=1 $having ORDER BY $order_by LIMIT $limit OFFSET $offset";
      $data = $this->dynamic_model->get_query_result($sql);
      return $data;
    }

    public function get_near_restaurant($lat='',$lang='',$limit='',$offset='')
    {
      $distance=7;
      if(empty($lat && $lang)){

          // $select='users.*';

          // $order_by='users.user_id DESC';

          // $having='';
           return false;
      }else{
       //3959 miles 6371 km
         $select="users.*,(

                6371 * acos (

                  cos ( radians($lat) )

                  * cos( radians(users.latitude) )

                  * cos( radians(users.longnitute ) - radians($lang) )

                  + sin ( radians($lat) )

                  * sin( radians(users.latitude) )

                )

              ) AS distance";

          $order_by="distance ASC";

          $having=" HAVING distance < $distance";
      }

     // $sql = "SELECT $select FROM users LEFT JOIN products ON users.user_id= products.farmer_id WHERE users.user_status=1 $having ORDER BY $order_by LIMIT $limit OFFSET $offset";

       $sql = "SELECT $select FROM users WHERE users.user_status=1 AND user_type_id !=1 $having ORDER BY $order_by LIMIT $limit OFFSET $offset";
      $data = $this->dynamic_model->get_query_result($sql);


      return $data;

    }

   public function get_food_payment_history($user_id='',$sale_id='',$limit='', $offset='')

    {

          

      $this->db->select('sale.*,sale.sale_id as trx_id,sale.coupon_discount as discount,sale.order_id as booking_ref,users.user_id as restaurant_id,users.user_name as restaurantname,CONCAT(users.street_address, " ", users.user_city, " ", users.user_state) AS address,users.user_phone as restaurantphone,users.user_image as restaurant_image,users.table_per_amount,products.product_id,products.product_name');

      $this->db->from('sale');

      $this->db->join('sale_items','sale_items.sale_id = sale.sale_id');

      $this->db->join('products','products.product_id = sale_items.product_id');

      $this->db->join('users','users.user_id = products.farmer_id');

      $this->db->where('sale.user_id',$user_id);

      //$this->db->where('sale.is_paid =',1);

      if(!empty($sale_id)){

       $this->db->where('sale.sale_id',$sale_id);  

      }

      $this->db->group_by('sale.sale_id');

      $this->db->order_by('sale.sale_id','DESC');

      if($limit != ''){

        $this->db->limit($limit, $offset);

      }



      $data = $this->db->get()->result_array();

     

        return $data;

    }

    public function sale_items_by_product($sale_id='',$restaurant_id='',$user_id='')
    {
      $restaurant_items=array();
      $this->db->select('sale_items.sale_id,sale_items.sale_item_id,sale_items.quantity as total_items,products.*');
      $this->db->from('sale_items');
      $this->db->join('products','products.product_id = sale_items.product_id');
      $this->db->where('sale_items.sale_id',$sale_id);  
      $restaurant_items = $this->db->get()->result_array();
       $j=0;

      if(!empty($restaurant_items)){

      foreach($restaurant_items as  $pr) { 

         $product_id=$pr['product_id'];
          //get rating data
           $ave_rating=  get_avg_rating($restaurant_id);
           $restaurant_items[$j]['rating'] ="$ave_rating";
            $sql = "SELECT * FROM product_rating WHERE user_id=$user_id AND sale_id =$sale_id AND product_id =$product_id";
               $rdata = $this->dynamic_model->get_query_result($sql);
               if(!empty($rdata)) {
                   $restaurant_items[$j]['is_rating'] ="1";
               }else{
                $restaurant_items[$j]['is_rating'] ="0";
               } 
               $p_ave_rating=  get_avg_rating($product_id,2);
               $restaurant_items[$j]['p_rating'] ="$p_ave_rating";

            $j++;

           } 

        }

     

        return $restaurant_items;

    }

    public function get_table_book_payment_history($user_id='',$book_id='',$limit='', $offset='')

    {

          

      $this->db->select('tbl_booking.*,tbl_booking.book_id as trx_id,tbl_booking.booking_date as date,tbl_booking.booking_ref as order_id,tbl_booking.amount as total_amount,users.user_id as restaurant_id,users.user_name as restaurantname,CONCAT(users.street_address, " ", users.user_city, " ", users.user_state) AS address,users.user_phone as restaurantphone,users.user_image as restaurant_image,users.table_per_amount');

      $this->db->from('tbl_booking');

      $this->db->join('users','users.user_id = tbl_booking.restro_id');

      $this->db->where('tbl_booking.user_id',$user_id);

      if(!empty($book_id)){

       $this->db->where('tbl_booking.book_id',$book_id);  

      }

      $this->db->order_by('tbl_booking.created','DESC');

        if($limit != ''){

        $this->db->limit($limit, $offset);

      }

      $data = $this->db->get()->result_array();

      return $data;

    }

    public function get_rastaurant_review($restaurant_id='')
    {     
      $this->db->select('registers.user_id,registers.firstname,registers.lastname,registers.user_fullname,registers.user_phone,registers.user_email,registers.user_image,registers.address,restaurant_rating.restaurant_id,restaurant_rating.rating,restaurant_rating.comment,restaurant_rating.created');

      $this->db->from('registers');
      $this->db->join('restaurant_rating','restaurant_rating.user_id = registers.user_id');
      $this->db->where('restaurant_rating.restaurant_id',$restaurant_id);
      $data = $this->db->get()->result_array();
      return $data;
    }
    public function get_item_review($restaurant_id='')
    {     
      $this->db->select('registers.user_id,registers.firstname,registers.lastname,registers.user_fullname,registers.user_phone,registers.user_email,registers.user_image,registers.address,product_rating.product_id,product_rating.rating,product_rating.comment,product_rating.created,products.product_image,products.product_name');
      $this->db->from('registers');
      $this->db->join('product_rating','product_rating.user_id = registers.user_id');
      $this->db->join('products','products.product_id = product_rating.product_id');
     // $this->db->where('product_rating.product_id',$product_id);
      $this->db->where('product_rating.restaurant_id',$restaurant_id);
      $data = $this->db->get()->result_array();
      return $data;
    }

    // public function get_rastaurant_popular_rating()

    // {

          

    //   $this->db->select('*');

    //   $this->db->from('restaurant_rating');

    //   $this->db->where('rating >=',3);

    //   $this->db->group_by('restaurant_id'); 

    //   $data = $this->db->get()->result_array();

    //   return $data;

    // }

    public function get_rastaurant_popular_rating()
    {
     $res_ids=[];
      $this->db->select('*');
     // $this->db->from('restaurant_rating');

      $this->db->from('product_rating');

      $this->db->group_by('restaurant_id'); 

      $restaurant_data = $this->db->get()->result_array();

      if(!empty($restaurant_data)){

         foreach($restaurant_data as  $p) {

           //get rating data

          // $restaurant_rating = $this->dynamic_model->getdatafromtable('restaurant_rating', array('restaurant_id' => $p['restaurant_id']),'COUNT(*) as rating_count,SUM(rating) as rating');   

           $restaurant_rating = $this->dynamic_model->getdatafromtable('product_rating', array('restaurant_id' => $p['restaurant_id']),'COUNT(*) as rating_count,SUM(rating) as rating');   

              if(!empty($restaurant_rating)){

                 $rating_count=!empty($restaurant_rating)? $restaurant_rating[0]['rating_count'] :"0";

                 $ave_rating=!empty($restaurant_rating[0]['rating'])? $restaurant_rating[0]['rating']/$rating_count :"0";

                 if($ave_rating >=3){

                  $res_data['restaurant_id']=$p['restaurant_id'];

                  $res_ids[]=$res_data;

                 }

                  

              }

         }

      }

      return $res_ids;

  }

    // public function get_best_food_rating()

    // {

    //      $this->db->select('products.*,users.user_name as restaurantname,CONCAT(users.street_address, " ", users.user_city, " ", users.user_state) AS address,users.user_phone as restaurantphone,users.user_id as restaurant_id,users.table_per_amount');

    //     $this->db->from('products');

    //     $this->db->join('users','users.user_id = products.farmer_id');

    //     $this->db->where('products.product_id !=','');

    //     $query = $this->db->get();

    //     $result = $query->result(); 

    //     return !empty($result) ? $result:'';

    // }



    public function get_best_food_rating($lat='',$lang='',$limit='',$offset='')

    {

      $distance=7;

      if(empty($lat && $lang)){

          // $select='users.*';

          // $order_by='users.user_id DESC';

          // $having='';

           return false;

      }else{

         //3959 miles 6371 km

         $select="products.*,users.user_name as restaurantname,CONCAT(users.street_address, '', users.user_city, '', users.user_state) AS address,users.user_phone as restaurantphone,users.user_id as restaurant_id,users.table_per_amount,users.user_image as restaurant_image,(

                6371 * acos (

                  cos ( radians($lat) )

                  * cos( radians(users.latitude) )

                  * cos( radians(users.longnitute ) - radians($lang) )

                  + sin ( radians($lat) )

                  * sin( radians(users.latitude) )

                )

              ) AS distance";

          $order_by="distance ASC";

          $having=" HAVING distance < $distance";  



       $sql = "SELECT $select FROM users LEFT JOIN products ON users.user_id= products.farmer_id WHERE users.user_status=1 AND products.product_status=1 $having ORDER BY $order_by LIMIT $limit OFFSET $offset";

      return $data = $this->dynamic_model->get_query_result($sql);

       } 

    }

    public function get_restaurant_galleries($restaurant_id='')
    {
      $this->db->select('restaurant_galleries.*');
      $this->db->from('restaurant_galleries');
      $this->db->join('users','users.user_id = restaurant_galleries.restaurant_id');
      $this->db->where('restaurant_galleries.restaurant_id',$restaurant_id);
      $data = $this->db->get()->result_array();
      return $data;
    }
    
    public function product_status_check($sub_cat_id='',$restaurant_id='')
    {
      if(!empty($restaurant_id) &&  !empty($sub_cat_id)){
        
      $sql = "SELECT * FROM products JOIN users
      ON users.user_id = products.farmer_id
      INNER JOIN shop_branch_menus
      ON shop_branch_menus.shop_menu_id = products.shop_menu_id
      WHERE products.sub_cat_id=$sub_cat_id AND products.product_status=1 AND users.user_status=1 AND shop_branch_menus.is_status =1 AND farmer_id=$restaurant_id ";
      
      }else{
       
      $sql = "SELECT * FROM products left JOIN users
      ON users.user_id = products.farmer_id
      left JOIN shop_branch_menus
      ON shop_branch_menus.shop_menu_id = products.shop_menu_id
      WHERE products.product_status=1 AND users.user_status=1 AND shop_branch_menus.is_status =1 ";
          
      }
        return $data = $this->dynamic_model->get_query_result($sql);
      
    }
     public function product_status_check_by_cat($cat_id='',$restaurant_id='')
    {
      if(!empty($restaurant_id)){
      $sql = "SELECT * FROM products JOIN users
      ON users.user_id = products.farmer_id
      INNER JOIN shop_branch_menus
      ON shop_branch_menus.shop_menu_id = products.shop_menu_id
      WHERE products.category_id=$cat_id AND products.product_status=1 AND users.user_status=1 AND shop_branch_menus.is_status =1 AND farmer_id=$restaurant_id ";
      
      }else{
      $sql = "SELECT * FROM products JOIN users
      ON users.user_id = products.farmer_id
      INNER JOIN shop_branch_menus
      ON shop_branch_menus.shop_menu_id = products.shop_menu_id
      WHERE products.category_id=$cat_id AND products.product_status=1 AND users.user_status=1 AND shop_branch_menus.is_status =1 ";
          
      }
        return $data = $this->dynamic_model->get_query_result($sql);
      
    }
    
     public function product_nearby_res($sub_cat_id='',$restaurant_id='',$lat='',$lang='')
    {
      $distance=7;
      if(empty($lat && $lang)){

          $select="products.*,users.user_name as restaurantname,users.street_address AS address,users.user_phone as restaurantphone,users.user_id as restaurant_id,users.table_per_amount,users.user_image as restaurant_image,users.latitude,users.longnitute";
           $order_by='products.product_id DESC';
           $having='';

      }else{
          

         //3959 miles 6371 km

        $select="products.*,users.user_name as restaurantname,users.street_address AS address,users.user_phone as restaurantphone,users.user_id as restaurant_id,users.table_per_amount,users.user_image as restaurant_image,users.latitude,users.longnitute,(

                6371 * acos (

                  cos ( radians($lat) )

                  * cos( radians(users.latitude) )

                  * cos( radians(users.longnitute ) - radians($lang) )

                  + sin ( radians($lat) )

                  * sin( radians(users.latitude) )

                )

              ) AS distance";


          $order_by="distance ASC";

          $having=" HAVING distance < $distance";

      }
      if(!empty($restaurant_id)){
        $sql = "SELECT $select FROM products JOIN users
      ON users.user_id = products.farmer_id
      INNER JOIN shop_branch_menus
      ON shop_branch_menus.shop_menu_id = products.shop_menu_id
      WHERE products.sub_cat_id=$sub_cat_id AND products.product_status=1 AND  users.user_id=$restaurant_id AND users.user_status=1 AND shop_branch_menus.is_status =1 $having ORDER BY $order_by";
      }else{
      
        $sql = "SELECT $select FROM products JOIN users
      ON users.user_id = products.farmer_id
      INNER JOIN shop_branch_menus
      ON shop_branch_menus.shop_menu_id = products.shop_menu_id
      WHERE products.sub_cat_id=$sub_cat_id AND products.product_status=1 AND users.user_status=1 AND shop_branch_menus.is_status =1 $having ORDER BY $order_by";
      }
      
      $data = $this->dynamic_model->get_query_result($sql);
		 //echo $this->db->last_query();die;
      return $data;
    }


    public function addcart($cartdata){

        $this->db->insert('product_cart',$cartdata);

        return $this->db->insert_id();

    }

    public function kk($user_id){

      $this->db->select('*');

      $this->db->from('product_cart');

      $this->db->join('products', 'products.product_id = product_cart.product_id','left');
      $this->db->join('product_rating', 'product_rating.products_id = product_cart.product_id','left');
      $this->db->join('unit', 'products.unit = unit.id','left');
      $this->db->join('users', 'users.user_id = product_cart.rest_id','left');
        $this->db->where('product_cart.user_id',$user_id);
      //$this->db->group_by('product_cart.product_id');
     // $this->db->join('products', 'products.product_id = product_cart.product_id','left');


      $query = $this->db->get();

      $result = $query->result_array();

      return $result;

    }
     

 public function add_store_user($cartdata){

        $this->db->insert('store_info',$cartdata);

        return $this->db->insert_id();

    }

    

    
      public function get_store_info($user_id){

      $this->db->select('*');

      $this->db->from('store_info');
      $this->db->join('registers', 'registers.user_id = store_info.user_id','left');
      $this->db->join('users', 'store_info.store_id = users.user_id','left');
      
        $this->db->where('registers.user_id',$user_id);
      
      $query = $this->db->get();

      $result = $query->result_array();

      return $result;

    }

    public function get_user_info(){

      $this->db->select('*');

      $this->db->from('sale_items');
      $this->db->join('sale','sale.sale_id = sale_items.sale_id','left');
      $this->db->order_by('sale_items.sale_item_id','desc');
      //$this->db->join('products', 'sale.store_id = users.user_id','left');
      //$this->db->where('registers.user_id',$user_id);
      
      $query = $this->db->get();

      $result = $query->result_array();

      return $result;

    }


    public function getcartlist($user_id){

      $this->db->select('*');

      $this->db->from('product_cart');

      $this->db->join('products', 'products.product_id = product_cart.product_id','left');
      $this->db->join('product_rating', 'product_rating.products_id = product_cart.product_id','left');
      $this->db->join('unit', 'products.unit = unit.id','left');
        $this->db->where('product_cart.user_id',$user_id);
      $this->db->group_by('product_cart.cart_id');
     // $this->db->join('products', 'products.product_id = product_cart.product_id','left');


      $query = $this->db->get();

      $result = $query->result_array();

      return $result;

    }

      public function get_cart_data($where= array())
   {

      $this->db->select('*');

      $this->db->from('product_cart');


      $this->db->where($where);
      $query = $this->db->get();

      $result = $query->result_array();

      return $result;

    }  
  

   public function get_cart(){

      $this->db->select('user_id',count('user_id'));

      $this->db->from('sale_items');

      //$this->db->order_by('sale_items.sale_item_id','desc');
      
      $query = $this->db->get();

      $result = $query->result_array();

      return $result;

    }

public function countRow($user_id){
$query = $this->db->query("SELECT 'cart_data',count(user_id) AS cart_data FROM product_cart  WHERE user_id=".$user_id." ");
    // print_r($query->result());
    return $query->result();
}

public function countdata($user_id){
$query = $this->db->query("SELECT 'notifactions',count(user_id) AS notifactions FROM notification_list WHERE user_id=".$user_id." and status=1");
    // print_r($query->result());
    return $query->result();
}


}

