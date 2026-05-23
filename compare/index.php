<?php

setcookie("test_cookie", 'test cookie', time() + (86400 * 30), "/"); // 86400 = 1 day
setcookie("test1_cookie", 'test cookie', time() + (86400 * 30)); // 86400 = 1 day

$woocommfunctions_inc_loc ="./../includes/woocommfunctions.php";
require($woocommfunctions_inc_loc);

//ob_start();
//setcookie("woo_selected_category", '', time() + (86400 * 30), "/"); // 86400 = 1 day
//setcookie("woo_compare_list", '', time() + (86400 * 30), "/"); // 86400 = 1 day

if (isset($_COOKIE['woo_compare_list_temp'])){
    $product_add_array = (array) unserialize($_COOKIE['woo_compare_list_temp']);
    $product_add=$product_add_array[0];
    setcookie("woo_compare_list_temp", '', time()+86400); // 86400 = 1 day
    setcookie("woo_compare_list_temp", '', time()+86400, '/'); // 86400 = 1 day

}
else
$product_add = $_GET['add-to-compare'];



if (isset($_COOKIE['woo_compare_list'])){
$current_compare_list = (array) unserialize($_COOKIE['woo_compare_list']);

}
else
$current_compare_list = array();

if (!(isset($_COOKIE['woo_compare_list']))&&(isset($_COOKIE['woo_compare_list_temp'])))
$current_compare_list = (array) unserialize($_COOKIE['woo_compare_list_temp']);


$notfromcategory='n';

if (!in_array($product_add, $current_compare_list)) {

    //check if product_add category is the same as category cookie
    if(isset($_COOKIE['woo_selected_category'])){
       $temp_selected_category =  $_COOKIE['woo_selected_category'];
       $product_add_category=getcategoryofproduct($product_add);
       if($temp_selected_category==$product_add_category){
        $current_compare_list[] = (int)$product_add;
       } else{
        $notfromcategory='y';
        echo 'The product you are adding is not from already selected category to compare ';           

        if( $term = get_term_by( 'id', $temp_selected_category, 'product_cat' ) ){
            echo $term->name;
        }
        echo '</br>';
       }

    } else{
        $current_compare_list[] = (int)$product_add;

    }
//setcookie( "woo_compare_list", serialize($current_compare_list), 0, COOKIEPATH, COOKIE_DOMAIN, false, true );

}

setcookie("woo_compare_list",serialize($current_compare_list),time() + (86400 * 30)); // 86400 = 1 day

/****** 
$current_compare_list = (array) unserialize($_COOKIE['woo_compare_list']);
foreach ($current_compare_list as $current_compare_list_element){
    print "Current COOKIE compare list element is $current_compare_list_element <br/>";
   }
****/

$return_compare_list = array();

/** 
$current_compare_list = array();
setcookie("woo_compare_list", serialize($current_compare_list), time() + (86400 * 30), "/"); // 86400 = 1 day
**/

//$wp_load_loc = "./../wp-load.php";
$wp_load_loc = "./../../../../wp-load.php";


//            require($plugin_inc_loc);
require($wp_load_loc);

if (count($current_compare_list) == 1 && (isset($_COOKIE['woo_selected_category']))){
            //call dbbuildcomparerow();
            if(!($notfromcategory=='y')){
            echo 'the product has been added to compare from selected category ';
            $current_selected_category = (array) unserialize($_COOKIE['woo_selected_category']);
            $current_selected_category = $_COOKIE['woo_selected_category'];
            $current_selected_category_name=$current_selected_category;
            //echo $current_selected_category;
            echo '<br>';
            echo 'please select products from the above category for compare';
            }    
}   

$if_multiple_categories='n';


if (is_array($current_compare_list) && count($current_compare_list) == 1 && !(isset($_COOKIE['woo_selected_category']))) {
    foreach ($current_compare_list as $product_id) {
        
        $args = array( 'taxonomy' => 'product_cat',);
        $terms = wp_get_post_terms($product_id,'product_cat', $args);
        $count = count($terms);
        
        if($count == 1){
            //find out product belongs to which category.
            //get the selected category
            //set the cookie for selected category

            setcookie("woo_selected_category", $terms[0]->term_id, time() + (86400 * 30)); // 86400 = 1 day
            $current_selected_category=$terms[0]->term_id;
            $current_selected_category_name =$terms[0]->name;
            echo 'the product has been added to compare from selected category as ';
            echo $terms[0]->name;
            echo '<br>'.'please select products from the above category for compare';

        }

        if($count>1){
            echo '<div class="form-popup" id="myForm">';
            echo '<form action="/clear_page.php" class="form-container">';
            echo 'Please select category to compare';
            echo '<select name="terms" id="termscategories" onchange="setcategory()">';
            
            echo '<option value='.' '.'>'.' '.'</option>';
              foreach ($terms as $term) {
                  echo '<div class="woocommerce-get-product-category">';
                  echo $term->name;
                  echo '</div>';
            
                  echo '<option value='.$term->term_id.'>'.$term->name.'</option>';
            
             
              }
            // echo '</html>';
            echo '</select>';
            echo '<br><br>';
            //echo '<button type="submit" class="btn">clear products and category</button>';
            echo '<a href="./clear_page.php" target="_blank" class="preview button" id="preview" button alt">Click to clear category and products</a>';

            echo '</form>';
            echo '</div>';
            setcookie("woo_compare_list","",time() + (86400 * 30)); // 86400 = 1 day
            setcookie("woo_compare_list_temp",serialize($current_compare_list),time() + (86400 * 30)); // 86400 = 1 day
            $if_multiple_categories='y';
        }

    }


}



$current_added_list = array();

if (is_array($current_compare_list) && count($current_compare_list) >= 1 && (!($if_multiple_categories=='y'))) {
    $productIdcount =0;
    $current_selected_category = (array) unserialize($_COOKIE['woo_selected_category']);
    $current_selected_category = $_COOKIE['woo_selected_category'];
    $categoryterm = get_term_by('id',$current_selected_category,'product_cat');
    $current_selected_category_name=$categoryterm->name;

foreach ($current_compare_list as $product_id) {
//    if (WC_Compare_Functions::check_product_activate_compare($product_id)) {
//        $return_compare_list[] = (int)$product_id;

//for each product id see if the next product belongs to the same category.
//if it does not belong to same category, remove from compare.
//in a new window do a buildrow

//is C1,C2 a child category.
//product A belongs to C1,C2. does product A have data for C1 or for C2.
//product A belongs to C1,C2. does product B belong to C1,C2. if no remove product B from compare.
//display categories at the top. if category is changed, corresponding category will b loaded.
if($productIdcount==0){
    $current_added_list[] = $product_id;
    //echo '<br>'.'product id count is 0 and product_id to be added is'.$product_id.'<br>';

}

if($productIdcount>=1){


$args = array( 'taxonomy' => 'product_cat',);
$terms = wp_get_post_terms($product_id,'product_cat', $args);
 
$count = count($terms);

if ($count > 0) {
// echo '<html>';
$selectedCategory = $_COOKIE['woo_selected_category'];

/**** 
echo '<div class="form-popup" id="myForm">';
echo '<form action="/action_page.php" class="form-container">';
echo '<select name="terms" id="termscategories" onchange="setcategory()">';
****/
//get cookie value for selected category.
//$current_compare_list = (array) unserialize($_COOKIE['woo_compare_list']);

  foreach ($terms as $term) {
    if($term->term_id==$selectedCategory){
        //product B belongs to category of product A
        //call dbbuildcomparerow();
        $current_added_list[] = $product_id;
        //echo '<br>'.'product id count is greater than 1 and product_id to be added is'.$product_id.'<br>';

    }
    /***** 
    echo '<div class="woocommerce-get-product-category">';
    echo $term->name;
    echo '</div>';
    
    echo '<option value='.$term->name.'>'.$term->name.'</option>';
    *****/
 
  }
// echo '</html>';
/******* 
echo '</select>';
echo '</form>';
echo '</div>';
*****/


}
}
$productIdcount++;
    }
}

$new_compare_list = array();

if(!($if_multiple_categories=='y')){
foreach($current_compare_list as $current_compare_list_products){
    $flag_product_added = 'n';
    //echo '<br>'.'compare list products is'.$current_compare_list_products.'<br>';
    //echo 'current added list is'.$current_added_list[0].'<br>';

    foreach($current_added_list as $product_id_added){
        //echo 'product id added is'.$product_id_added.'<br>';

        if($product_id_added==$current_compare_list_products){
            $flag_product_added = 'y';
            $new_compare_list[] = $product_id_added;
        }
    }


}


if($flag_product_added=='n'){
        
    // Get $product object from product ID
    $product = wc_get_product( $product_add );

    // Now you have access to (see above)...
    echo '<br>';
    echo $product->get_name();
    //echo $product_id_added;
    echo ' Product was not added to compare because it is not from the current category.';
    //$selectedCategory = $_COOKIE['woo_selected_category'];
    echo $current_selected_category_name.'<br>';
    echo ' Please clear all products and category to begin again';
    echo '<br>';
    echo '<a href="./clear_page.php" target="_blank" class="preview button" id="preview" button alt">Click to clear category and products and start again</a>';

}
if($flag_product_added=='y'){
    
    // Get $product object from product ID
    $product = wc_get_product( $product_add );

    // Now you have access to (see above)...
    if(!($notfromcategory)){
        echo '<br>';
        echo $product->get_name();
        //echo $product_id_added;
        echo ' Product was added to compare from category.';
        //$selectedCategory = $_COOKIE['woo_selected_category'];
        echo $current_selected_category_name.'<br>';
        echo ' Please click on "view compare"';
    

    }


}

}

/*************** 
foreach($current_added_list as $product_id_added){
    $flag_product_added = 'n';

    foreach($current_compare_list as $current_compare_list_products){
    if($product_id_added==$current_compare_list_products){
        $flag_product_added = 'y';
        $new_compare_list[] = $product_id_added;
    }
}
if($flag_product_added=='n'){
    echo $product_id_added;
    echo ' was not added to compare because it is not from the current category. Please clear all products and category to begin again';

}

}
*****/

if(!($if_multiple_categories=='y')){
    //get the category id from cookie
    if (isset($_COOKIE['woo_selected_category'])){
    $current_selected_category = $_COOKIE['woo_selected_category'];
    //echo "category is set in the cookie";
    }    
    else{
        //get the category of product_add
        $current_selected_category = getcategoryofproduct($product_add);
        //echo 'category is not set in the cookie. the category of product id is'.$current_selected_category;
    }

    //get the list of added products from cookie and call it A
    if (isset($_COOKIE['woo_compare_list'])){
        $current_compare_list = (array) unserialize($_COOKIE['woo_compare_list']);
        /***** 
        echo 'current compare list is set in the cookie';
        foreach ($current_compare_list as $current_compare_list_element){
            print "Current compare list element is $current_compare_list_element <br/>";
           }
        ****/
    }
    else{

    }
    //get the list of products belonging to category and call it B
    $categoryproducts=getProductsofcategory($current_selected_category);
    foreach ($categoryproducts as $key => $val){  
        //echo $key."==>".$val."\n";  
        $valuesofcategoriesproduct[]=$key;
    }   
    

    //subtract the list of B from list of A and call it C
    $newArray = array_diff($valuesofcategoriesproduct,$new_compare_list);

    //Display list of C as select element
    foreach($newArray as $newArrayElement){
    foreach ($categoryproducts as $key => $val){  

        if($key==$newArrayElement)  {
            //$arr["xyz"] = 95;
            $categoryproductsnotselected[$key]=$val;
        }
    
    }   
}

/********* 
     foreach ($newArray as $current_compare_list_element){
    print "Current newArray list element is $current_compare_list_element <br/>";
   }

   foreach ($current_compare_list as $current_compare_list_element){
    print "Current compare list element is $current_compare_list_element <br/>";
   }

   foreach ($current_added_list as $current_compare_list_element){
    print "Current added list element is $current_compare_list_element <br/>";
   }

   foreach ($new_compare_list as $current_compare_list_element){
    print "new compare list element is $current_compare_list_element <br/>";
   }
*****/


$form_load_loc = "./action_page.php";
echo '<form action="'.$form_load_loc.'" method="post" id="categoriesotherproductsform">';
echo '<br>';
echo '<label for=\"categoriesotherproducts\">Please add other products from the category for compare</label>';
echo '<br>';
echo '<select name="categoriesotherproducts[]" id="categoriesotherproducts" multiple>';
/***** 
<label for="cars">Choose a car:</label>

<select name="cars" id="cars" multiple>
  <option value="volvo">Volvo</option>
  <option value="saab">Saab</option>
  <option value="opel">Opel</option>
  <option value="audi">Audi</option>
</select>
***/

 
foreach ($categoryproductsnotselected as $key => $val){  
    //echo $key."==>".$val."\n"; 
    echo '<option value='.$key.'>'.$val.'</option>';
 
    //$valuesofcategoriesproduct[]=$key;
}   


if(!($newArray==null))
echo '<input type="submit" name="categoriesotherproductsformsubmit" value="Add other products to compare">';
else
echo '<input type="submit" name="categoriesotherproductsformsubmit" value="Click to View compare">';

echo '</form>';

echo '</select>';

}



echo '<br>';
echo '<a href="./clear_page.php" target="_blank" class="preview button" id="preview" button alt">Click to clear category and products and start again</a>';




//reset the cookie or current_compare_list to include only products of same category for compare
if (is_array($current_compare_list) && count($current_compare_list) > 1) {

setcookie("woo_compare_list", serialize($new_compare_list), time() + (86400 * 30)); // 86400 = 1 day
}


//find out product belongs to which category.
//call dbbuildcomparerow();


//echo $current_compare_list;


//phpinfo();

?>

<html>
<script>
function setcategory(){
    //get the selected category
    //set the cookie for selected category
    var eventelement = event.target.id;
    var eventelementvalue = document.getElementById(eventelement).value;

    document.cookie = "woo_selected_category="+eventelementvalue+"; path=/";

    //call compareview.php again
    window.location.href="./index.php";
    //window.location.href="./../wp-content/plugins/trial1-plugin/compareview.php;


}
</script>

</html>