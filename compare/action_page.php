<?php


//get cookie for woo_compare_list
    //get the list of added products from cookie and call it A
    $current_compare_list = (array) unserialize($_COOKIE['woo_compare_list']);

//set cookie for woo_compare_list

/******* 
foreach ($_POST['categoriesotherproducts'] as $categoriesotherproductselement)  
print "You selected $categoriesotherproductselement <br/>";

$multiple_choices=$_POST['categoriesotherproducts'];
echo $multiple_choices;
****/

   // Check if form is submitted successfully 
   if(isset($_POST["categoriesotherproductsformsubmit"]))  
   { 
       // Check if any option is selected 
       if(isset($_POST["categoriesotherproducts"]))  
       { 
           // Retrieving each selected option 
           foreach ($_POST['categoriesotherproducts'] as $categoriesotherproductselement){
            //print "You selected $categoriesotherproductselement <br/>";
            $current_compare_list[]=$categoriesotherproductselement;
    

           }  
           foreach ($current_compare_list as $current_compare_list_element){
            //print "Current compare list element is $current_compare_list_element <br/>";
           }
           setcookie("woo_compare_list",serialize($current_compare_list),time() + (86400 * 30)); // 86400 = 1 day
            //redirect to view compare compareview.php
            header("location: ./compareview.php");

        }  
   else{
            //redirect to view compare compareview.php
            header("location: ./compareview.php");

   //echo "Select an option first !!"; 

   }
   } 


//redirect to view compare compareview.php


?>