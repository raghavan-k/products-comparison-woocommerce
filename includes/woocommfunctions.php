<?php

/****** 
$arr["xyz"] = 95;  
$arr[100] = "abc";  
$arr[11.25] = 100;  
$arr["abc"] = "pqr";  
*****/

/* Looping through an array using foreach */
/***** 
foreach ($arr as $key => $val){  
    echo $key."==>".$val."\n";  
}   
****/

function getProductsofcategory($categoryId){
    $args = array( 'posts_per_page' => -1,'post_type' => 'product', 'tax_query' => array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $categoryId,  'operator' => 'IN', 'include_children' => false )) ;
    $allproducts=get_posts($args); 
   // $allproducts = new WP_Query($args);

   $querycategory = new WP_Query(array( 'cat' => $categoryId ) );
   $querycategory = new WP_Query(array( 'cat' => $categoryId ) );


   $totalProductsQualifiedCount=0;    
   
   foreach($allproducts as $currentproduct){
       $tempID = $currentproduct->ID;
       $terms = wp_get_post_terms( $tempID, 'product_cat' );
       //$terms1 = wp_get_post_terms( 1045, 'product_cat' );
       //$terms2 = wp_get_post_terms( 1120, 'product_cat' );
   
       foreach ($terms as $categoriesid){
           if($categoriesid->term_id == $categoryId){
               $productsQualified[] = $tempID;
               //$arr["xyz"] = 95;  
               $categoryproductid = wc_get_product( $tempID );
               $categoryproductname=$categoryproductid->get_name();
            
               $categoryproducts[$tempID]=$categoryproductname;

                /*****       
                echo "came in <br>";
                echo "productid is".$tempID."<br>";
                echo "categoryproductname is".$categoryproductname."<br>";
                ****/
               $totalProductsQualifiedCount++;
           }
       
       }
   }
   /******* 
   foreach ($categoryproducts as $key => $val){  
    echo $key."==>".$val."\n";  
}   
    ****/
return $categoryproducts;

}


function getcategoryofproduct($productId){
    $wp_load_loc = "./../../../../wp-load.php";

    require($wp_load_loc);

    $terms = wp_get_post_terms( $productId, 'product_cat' );
    return $terms[0]->term_id;
   }
   /******* 
   foreach ($categoryproducts as $key => $val){  
    echo $key."==>".$val."\n";  
}   
    ****/






?>