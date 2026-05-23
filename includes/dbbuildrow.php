<?php

$wp_load_loc = "./../wp-load.php";
$plugin_inc_loc ="./../wp-content/plugins/trial1-plugin/includes/dbfunctions.php";

function build_categories_box($chosenCategoryId){
            // store all the values of category in an array
            global $sqlconnec;
            //$connec=dbconnection();
            $connec=$sqlconnec;
            $productcategory="product_cat";
            $productCategories = array();
            $productCategoriesCount = 0;
            $sthcategoriesprod = $connec->prepare('SELECT wp_term_taxonomy.term_id as termid,name FROM `wp_term_taxonomy`,`wp_terms` where wp_terms.term_id=wp_term_taxonomy.term_id and wp_term_taxonomy.taxonomy=:product_cat
            ');
            $sthcategoriesprod->bindParam(':product_cat',$productcategory,PDO::PARAM_STR);
            $sthcategoriesprod->execute();
            while($categoriesrow = $sthcategoriesprod->fetch(PDO::FETCH_ASSOC)) 
            {
                //add all the termids and name in an array
                //echo "<option value=".$row['wp_term_taxonomy.termid'].">".$row['name']."</option>";     
                $termIdTemp = $categoriesrow['termid'];             
                $productCategories[$termIdTemp]=$categoriesrow['name'];
            }         
    
            //choose a random category
            $productCategoriesCounttemp=1;
            $randomlyChosenCategoryId=0;
            $randomlyChosenCategoryName="random";
            foreach($productCategories as $productCategoriesArrayIndex => $productCategoriesArrayIndex_value) {
                $productCategoriesCount++;
            }

            /***** 
            $randomlyChosenCategoryArrayIndex=rand(1,$productCategoriesCount);


            foreach($productCategories as $productCategoriesArrayIndex => $productCategoriesArrayIndex_value) {
                if($productCategoriesCounttemp==$randomlyChosenCategoryArrayIndex){
                    $randomlyChosenCategoryId=$productCategoriesArrayIndex;
                    $randomlyChosenCategoryName=$productCategoriesArrayIndex_value;
    
                }
                $productCategoriesCounttemp++;
            }   
    
            if($randomlyChosenCategoryId==0){
                die("randomly chosen category id should not be 0");
            }
            *****/


            echo '<select name="categories" id="categories" onchange="displayvaluestosave()">';
    
    
            foreach($productCategories as $productCategoriesArrayIndex => $productCategoriesArrayIndex_value) {
                $productCategoriesCount++;
                //    <option value="1">Save template</option>
                $categoriesboxindexvalue = $productCategoriesArrayIndex_value;
                $categoriesboxindexid=$productCategoriesArrayIndex;
                if($categoriesboxindexid == $chosenCategoryId){
                    echo '<option value='.$productCategoriesArrayIndex.' selected>'.$categoriesboxindexvalue.'</option>';
    
                } else{
                    echo '<option value='.$productCategoriesArrayIndex.'>'.$categoriesboxindexvalue.'</option>';
    
                }
    
            }
            echo '</select>';
            echo '<button name="buttonsaveallvaluesname" id="buttonsavevalues" onclick="displayvaluestosave()">save values</button>';
            echo '<button name="buttonpreviewvaluesname" id="buttonpreviewvalues" onclick="displayvaluestosave()">preview values</button>';
        
            // use hidden element to display randomly chosen category id.
    

}


function build_a_row($workspaceID,$productsChosen,$chosenCategoryId,$chosenCategoryIdExists) {
    global $sqlconnec;

    if (sizeof($productschosen)== 0){
        $productsChosen=null;
    }
    $productsQualified = array();
    $productsSelected = array();
    
    //load more products
    load_more_products($workspaceID,$productsChosen,$chosenCategoryId,$chosenCategoryIdExists);

   // $sqlconnec = dbconnection();

   // $buildrowstmt = $sqlconnec->prepare('SELECT `categoryid`,`templatename`,`iftemplatesaved`,`nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`,`wp_woo_compareprint_template_names_temp`  where `wp_woo_compareprint_rowtemplate_temp`.templateid=:workspaceID and `wp_woo_compareprint_rowtemplate_temp`.templateid=`wp_woo_compareprint_template_names_temp`.id and orderui >0 order by orderui  ');
   $buildrowstmt = $sqlconnec->prepare('SELECT `nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`  where `wp_woo_compareprint_rowtemplate_temp`.templateid=:workspaceID and orderui >0 order by orderui'); 
    $buildrowstmt->bindParam(':workspaceID',$workspaceID,PDO::PARAM_INT);
    $buildrowstmt->execute();
    
    while($buildrowcursor = $buildrowstmt->fetch(PDO::FETCH_ASSOC)) { 
        //$chosenCategoryIdRowsCount++; 
        $templateNameOfRow=$buildrowcursor['nameofrow'];
        $templateid=$buildrowcursor['templateid'];
        $templateOrderUI=$buildrowcursor['orderui'];
        $templateType=$buildrowcursor['templatetype'];
        $templateParent=$buildrowcursor['parent'];
        $templateTypeExpanded=$buildrowcursor['templatetypeexpanded'];
        $templateProductType=$buildrowcursor['producttype'];
        $templateProductTypeExpanded=$buildrowcursor['producttypeexpanded'];
        //build_a_row(templatenameofrow,templateid,orderui,templatetype,parentui,templatetypeexpanded,templateproducttype,templateproducttypeexpanded,productidarray,$chosenCategoryIdExists)
        build_a_row_params($templateNameOfRow,$templateid,$templateOrderUI,$templateType,$templateParent,$templateTypeExpanded,$templateProductType,$templateProductTypeExpanded,$productsChosen,$chosenCategoryId,$chosenCategoryIdExists);
        
    }
    echo '<input id="workspaceid" name="workspaceid" type="hidden" value='.$workspaceID.'>';

    echo '</table>';            

    //echo "<script type=\"text/javascript\"> window.alert(\"hello im an alert box from dbbuildrow.php\")</script>";
    /**** 
    $script1=file_get_contents('./../wp-content/plugins/trial1-plugin/js/jquery-3.4.1.min.js');
echo "<script>".$script1."</script>";
$script2=file_get_contents('./../wp-content/plugins/trial1-plugin/js/jquery.treegrid.min.js');
echo "<script>".$script2."</script>";
$script3=file_get_contents('./../wp-content/plugins/trial1-plugin/js/treegridscript.js');
echo "<script>".$script3."</script>";
***/

$script4=file_get_contents('./js/jquery-3.4.1.min.js');
echo "<script>".$script4."</script>";
$script5=file_get_contents('./js/jquery.treegrid.min.js');
echo "<script>".$script5."</script>";
$script6=file_get_contents('./js/treegridscript.js');
echo "<script>".$script6."</script>";

    echo '<script type="text/javascript">
    $(\'.tree\').treegrid();
    </script>';

}

function load_more_products($workspaceID,$productsChosen,$chosenCategoryId,$chosenCategoryIdExists){

    $plugins_url = plugins_url();
    /***** 
    $woocommfunctions_inc_loc=$plugins_url."/productstreeconfigure-plugin/includes/woocommfunctions.php";
    //$woocommfunctions_inc_loc ="./woocommfunctions.php";
        require($woocommfunctions_inc_loc);
    ***/
        require_once dirname( __FILE__ ) . '/woocommfunctions.php';

        $current_selected_category=$chosenCategoryId;
        //get the list of products belonging to category and call it B
        $categoryproducts=getProductsofcategory($current_selected_category);
        foreach ($categoryproducts as $key => $val){  
            //echo $key."==>".$val."\n";  
            $valuesofcategoriesproduct[]=$key;
        }   
        
    
        //subtract the list of B from list of A and call it C
        //$newArray = array_diff($valuesofcategoriesproduct,$productsChosen);
        $newArray=$valuesofcategoriesproduct;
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
    
    
    //$form_load_loc = "./action_page2.php";
    echo '<br><label for=\"categoriesotherproducts\">Please add other products from the category for compare</label>';
    echo '<br>';
    echo '<select name="categoriesotherproductsconfigure[]" id="categoriesotherproductsconfigure" multiple>';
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
    
    echo '</select>';
    
    if(!($newArray==null))
    echo '<br><button id="submitmoreproducts" onclick="displayvaluestosave()">Add more products</button><br>';
    else
    {
    //echo '<input type="submit" name="categoriesotherproductsconfigureformsubmit" value="All products of category added">';
    }
    
    
    }
    

    function add_more_products($productidarray,$chosenCategoryId){
    
        $plugins_url = plugins_url();
        /***** 
        $woocommfunctions_inc_loc=$plugins_url."/productstreeconfigure-plugin/includes/woocommfunctions.php";
        //$woocommfunctions_inc_loc ="./woocommfunctions.php";
            require($woocommfunctions_inc_loc);
        ***/
            require dirname( __FILE__ ) . '/woocommfunctions.php';
    
            $current_selected_category=$chosenCategoryId;
            //get the list of products belonging to category and call it B
            $categoryproducts=getProductsofcategory($current_selected_category);
            foreach ($categoryproducts as $key => $val){  
                //echo $key."==>".$val."\n";  
                $valuesofcategoriesproduct[]=$key;
            }   
            
        
            //subtract the list of B from list of A and call it C
            //$newArray = array_diff($valuesofcategoriesproduct,$productsChosen);
            $newArray=$valuesofcategoriesproduct;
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
        
        
        //$form_load_loc = "./action_page2.php";
        $add_more_products .= '<label for=\"categoriesotherproducts\">Please add other products from the category for compare</label>';
        $add_more_products .= '<br>';
        $add_more_products .= '<select name="categoriesotherproductsconfigure[]" id="categoriesotherproductsconfigure" multiple>';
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
            $add_more_products .= '<option value='.$key.'>'.$val.'</option>';
         
            //$valuesofcategoriesproduct[]=$key;
        }   
        
        $add_more_products .= '</select>';
        
        if(!($newArray==null))
        $add_more_products .= '<button id="submitmoreproducts" onclick="displayvaluestosave()>Add more products</button><br>';
        else
        {
        //echo '<input type="submit" name="categoriesotherproductsconfigureformsubmit" value="All products of category added">';
        }
        
        return $add_more_products;

        }
    




function build_a_row_params($templatenameofrow,$templateid,$orderui,$templatetype,$parentui,$templatetypeexpanded,$templateproducttype,$templateproducttypeexpanded,$productidarray,$chosenCategoryId,$chosenCategoryIdExists){

    global $productsSelected;
    if($parentui==0){
        $colnum=1;
        $rowstringdiv= '';
        $rowstringtable= "";    
        $rowstring0='';
        $rowstring01='';        

        
        $idstring='inputtextcolnum'.$colnum.'rownum'.$orderui;
        if($orderui==1) {
            $rowstringtable= "<table class=\"tree\" id=\"maintree\">";    
            $rowstring0=add_the_selected_products($productidarray,$chosenCategoryId);
            $rowstring01=add_the_thumbnails($productsSelected,$chosenCategoryId);        
    
        }
        $rowstring1=    '    <tr class="treegrid-'.$orderui.'">
    <td><input type="text" class="offset" value="'.$templatenameofrow.'" id="'.$idstring.'" >
    <input id="tablechosencategoryidExists" name="tablechosencategoryidExists" type="hidden" value="'.$chosenCategoryIdExists.'" >
    <input id="tablechosencategoryid" name="tablechosencategoryid" type="hidden" value="'.$chosenCategoryId.'" >';

    $productidlength=count($productsSelected);
    $productloopcount=1;
    if($productsSelected!=null){
        foreach($productsSelected as $productidarrayelement){
            $rowstring1 .= '<input id="tablechosenCategoryProduct'.$productloopcount.'id" name="tablechosenCategoryProduct'.$productloopcount.'id" type="hidden" value="'.$productidarrayelement.'">';
            $productloopcount++;
    
        }
    
    }


  
    $rowstring1 .= ' </td>';

    //$idstring='inputtextcolnum'.$colnum.'rownum'.$orderui;
    //return '<td><input type="text" class="offset3" value='.$value.' id='.$idstring.' ></td>';

    //$dropdownstring='';    
    $dropdownstring=add_the_dropdown($orderui,$templatetype);    
    if($templatetype=="text"||$templatetype=="image"){
        $rowstring2=build_product_values($templateid,$productsSelected,$orderui,$chosenCategoryIdExists);
        
    }
    else if($templatetype=="heading"){
        $rowstring2='<td></td><td></td><td></td><td></td><td></td>';
        $rowstringendofrow ='</tr>';
        
    }
    

    $rowstring=$rowstringdiv.$rowstringtable.$rowstring0.$rowstring01.$rowstring1.$dropdownstring.$rowstring2.$rowstringendofrow;
        echo $rowstring;

    } else{

    if($templatetype=="text"||$templatetype=="image"){
        $colnum=1;
        $idstring='inputtextcolnum'.$colnum.'rownum'.$orderui;
        $rowstring1='    <tr class="treegrid-'.$orderui.' treegrid-parent-'.$parentui.' ">
    <td><input type="text" class="offset2" value="'.$templatenameofrow.'" id="'.$idstring.'" ></td></div>';
    //$dropdownstring='';
    $dropdownstring=add_the_dropdown($orderui,$templatetype);    
    $rowstring2=build_product_values($templateid,$productsSelected,$orderui,$chosenCategoryIdExists);

    $rowstringendofrow ='</tr>';
        $rowstring=$rowstring1.$dropdownstring.$rowstring2.$rowstringendofrow;
        echo $rowstring;
    }
    else if($templatetype=="heading"){
        $colnum=1;
        $idstring='inputtextcolnum'.$colnum.'rownum'.$orderui;
        $rowstring1='    <tr class="treegrid-'.$orderui.' treegrid-parent-'.$parentui.'">
        <td><input type="text" class="offset" value="'.$templatenameofrow.'" id="'.$idstring.'" ></td>';
        //$dropdownstring='';
        $dropdownstring=add_the_dropdown($orderui,$templatetype);    

        $rowstring2='<td></td><td></td><td></td><td></td><td></td>
    </tr>';
        $rowstring=$rowstring1.$dropdownstring.$rowstring2;
    echo $rowstring;
    }else{
        ;
    }
   }

}
function add_the_dropdown($orderui,$templatetype){

   if($templatetype=="heading"){
   $dropdownstring='<td> <select name="Perform actions" id="performactions'.$orderui.'" onchange="displayvaluestosave()">
    <option value="">Perform actions:</option>
    <option value="1">Delete Current Node</option>
    <option value="2">Add Text below</option> 
    <option value="3">Add Heading below</option> 
    <option value="4">Add Heading at same level</option>
    </select> </td>';
   }

   if($templatetype=="text"){
    $dropdownstring='<td> <select name="Perform actions" id="performactions'.$orderui.'" onchange="displayvaluestosave()">
     <option value="">Perform actions:</option>
     <option value="1">Delete Current Node</option>
     <option value="2">Add Text below</option>  
     </select> </td>';
    }
 
    return $dropdownstring;

}

function build_product_values($templateid,$productidarray,$orderui,$chosenCategoryIdExists){
    //if chosencategoryId exists is false,add input text boxes with Enter Value filled.
    global $productsSelected;
    global $sqlconnec;
    //$sqlconnec=dbconnection();
    $product_values_string = '';
    /****
    if($chosenCategoryIdExists=='false'){
        $productidlength=count($productsSelected);
        $colnum=2;
        if($productsSelected!=null){
            foreach($productsSelected as $productidarrayelement){
                $colnum++;
                $value='enter value';
                $product_values_string .= inputtextboxforproductvalue($productidarrayelement,$orderui,$colnum,$value);   
            }        
    
        }
        for ($i = 0, $num_vacant_rows = (5-count($productsSelected)); $i < $num_vacant_rows; $i++) {    
            $product_values_string .= '<td></td>';
        } 
    }
    *******/
    //if chosencategoryId exists is true,add input text boxes with value for product.
    //else if($chosenCategoryIdExists=='true'){
        $productidlength=count($productsSelected);
        $colnum=2;

        if($productsSelected!=null) {
            foreach($productsSelected as $productidarrayelement){
            
                $sthprodbuildprodvalues = $sqlconnec->prepare('SELECT `wp_woo_compareprint_products_temp`.`id` as id, `templateid`, `productid`, `orderui`, `ordervalue` FROM `wp_woo_compareprint_products_temp`  where `wp_woo_compareprint_products_temp`.templateid=:templateid  and `wp_woo_compareprint_products_temp`.productid=:productschosenindividual and `wp_woo_compareprint_products_temp`.orderui=:orderui'); 
            $sthprodbuildprodvalues->bindParam(':templateid',$templateid,PDO::PARAM_INT);
            $sthprodbuildprodvalues->bindParam(':productschosenindividual',$productidarrayelement,PDO::PARAM_INT);
            $sthprodbuildprodvalues->bindParam(':orderui',$orderui,PDO::PARAM_INT);
        
            $sthprodbuildprodvalues->execute();
            $colpresent = 'false';    
            while($rowtemp3 = $sthprodbuildprodvalues->fetch(PDO::FETCH_ASSOC)) {
                $colnum++;
                $colpresent = 'true';
                $templateidtemp3=$templateid;
                $productidtemp3=$productidarrayelement;
                $templateOrderUItemp3=$rowtemp3['orderui'];
                $templateordervaluetemp3=$rowtemp3['ordervalue'];
                if($templateordervaluetemp3==null){
                    $templateordervaluetemp3='enter value';
                }
                $product_values_string .= inputtextboxforproductvalue($productidarrayelement,$templateOrderUItemp3,$colnum,$templateordervaluetemp3);   

            }
            if(($rowtemp3==null)&&($colpresent=='false')){
                $colnum++;
                $templateordervaluetemp3='enter value';
                $product_values_string .= inputtextboxforproductvalue($productidarrayelement,$orderui,$colnum,$templateordervaluetemp3);   

            }
        }
                    
    
    }
    /****** 
        for ($i = 0, $num_vacant_rows = (5-count($productsSelected)); $i < $num_vacant_rows; $i++) {    
            $product_values_string .= '<td></td>';
        } 
        ****/

    /******
    }
    else {
        ;
    }
    ******/
return    $product_values_string; 
}

function inputtextboxforproductvalue($productid,$orderui,$colnum,$value){
    //id is inputtextcolnum$colnumrownum$orderui
    $idstring='inputtextcolnum'.$colnum.'rownum'.$orderui;
    return '<td><input type="text" class="offset3" value="'.$value.'" id="'.$idstring.'" ></td>';
}

function getRandomProducts($productidarray,$chosenCategoryId){
global $productsSelected;
//global $chosenCategoryId;

$args = array( 'posts_per_page' => -1,'post_type' => 'product', 'tax_query' => array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $chosenCategoryId,  'operator' => 'IN', 'include_children' => false )) ;
$allproducts=get_posts($args); 
if ( ! defined('ABSPATH') ) {
    /** Set up WordPress environment */
    require_once( dirname( __FILE__ ) . '/wp-load.php' );
}
//$allproducts = new WP_Query($args);
$querycategory = new WP_Query(array( 'cat' => $chosenCategoryId ) );


$totalProductsQualifiedCount=0;    

foreach($allproducts as $currentproduct){
    $tempID = $currentproduct->ID;
    $terms = wp_get_post_terms( $tempID, 'product_cat' );
    //$terms1 = wp_get_post_terms( 1045, 'product_cat' );
    //$terms2 = wp_get_post_terms( 1120, 'product_cat' );

    foreach ($terms as $categoriesid){
        if($categoriesid->term_id == $chosenCategoryId){
            $productsQualified[] = $tempID;
            $totalProductsQualifiedCount++;
        }
    
    }
}
if(($productidarray==null) && ($totalProductsQualifiedCount>=3)){
    $number1=0;
    $number2=0;
    $number3=0;

    while(($number1==$number2)||($number2==$number3)||($number1==$number3)){
        $number1=rand(1,$totalProductsQualifiedCount);
        $number2=rand(1,$totalProductsQualifiedCount);
        $number3=rand(1,$totalProductsQualifiedCount);

    }
    $productsSelected[]=$productsQualified[$number1-1];
    $productsSelected[]=$productsQualified[$number2-1];
    $productsSelected[]=$productsQualified[$number3-1];

    echo '<input id="chosenCategoryProduct1" name="chosenCategoryProduct1id" type="hidden" value='.$productsQualified[$number1-1].'>';
    echo '<input id="chosenCategoryProduct2" name="chosenCategoryProduct2id" type="hidden" value='.$productsQualified[$number2-1].'>';
    echo '<input id="chosenCategoryProduct3" name="chosenCategoryProduct3id" type="hidden" value='.$productsQualified[$number3-1].'>';


    $thumbnail1 = wp_get_attachment_image_src( get_post_thumbnail_id($productsQualified[$number1-1]  ) );
    $thumbnail2 = wp_get_attachment_image_src( get_post_thumbnail_id($productsQualified[$number2-1] ) );
    $thumbnail3 = wp_get_attachment_image_src( get_post_thumbnail_id($productsQualified[$number3-1] ) );

} else if($productidarray!=null){
    $productsSelected=$productidarray;
}
else {
    $productsSelected=$productsQualified;
}

return $productsSelected;
}


function add_the_selected_products($productidarray,$chosenCategoryId){

    global $productsSelected;
    global $is_woo_template_changed;
    $selectedProductsString='';

   // $productsSelected=$productidarray;

    $selectedProductsString .= "<tr class=\"treegrid-0\">";
    $selectedProductsString .=     "<td></td>";
    $selectedProductsString .=     "<td></td>";

    $args = array( 'posts_per_page' => -1,'post_type' => 'product', 'tax_query' => array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $chosenCategoryId,  'operator' => 'IN', 'include_children' => false )) ;
    $allproducts=get_posts($args); 
    if ( ! defined('ABSPATH') ) {
        /** Set up WordPress environment */
        require_once( dirname( __FILE__ ) . '/wp-load.php' );
    }
   // $allproducts = new WP_Query($args);
    $querycategory = new WP_Query(array( 'cat' => $chosenCategoryId ) );


    

$querycategory = new WP_Query(array( 'cat' => $chosenCategoryId ) );


$totalProductsQualifiedCount=0;    

foreach($allproducts as $currentproduct){
    $tempID = $currentproduct->ID;
    $terms = wp_get_post_terms( $tempID, 'product_cat' );
    //$terms1 = wp_get_post_terms( 1045, 'product_cat' );
    //$terms2 = wp_get_post_terms( 1120, 'product_cat' );

    foreach ($terms as $categoriesid){
        if($categoriesid->term_id == $chosenCategoryId){
            $productsQualifiedforcategories[] = $currentproduct;
            $totalProductsQualifiedCount++;
        }
    
    }
}

//echo $productsQualifiedforcategories;


 
    $colnumProductsSelected=3;

    if($productsSelected!=null){
        foreach($productsSelected as $productsSelectedIndividual){
            //based on cookie select box for products is disabled 
            $selectedProductsString .= "<td>";  
            
            $is_template_changed = $_COOKIE['woo_template_changed'];      
            if($is_woo_template_changed == 'yes')
            $selectedProductsString .= '<select disabled name="productsselected'.$colnumProductsSelected.'"  id="productsselected'.$colnumProductsSelected.'" onchange="showUserSave(this.value)">';
            else
            $selectedProductsString .= '<select name="productsselected'.$colnumProductsSelected.'"  id="productsselected'.$colnumProductsSelected.'" onchange="displayvaluestosave()">';            
            foreach($productsQualifiedforcategories as $currentproduct) {
                $selectedcategoryproducts = wc_get_product( $currentproduct );
                $selectedcategoryproductName = $selectedcategoryproducts->get_name();
    
                if($productsSelectedIndividual==$currentproduct->ID){
                    $selectedProductsString .= '<option value='.$currentproduct->ID.' selected>'.$selectedcategoryproductName.'</option>';
    
                } else {
                    if (!(in_array($currentproduct->ID, $productsSelected)))
                    $selectedProductsString .= '<option value='.$currentproduct->ID.' >'.$selectedcategoryproductName.'</option>';
    
                }
            }
            $selectedProductsString .= '</select>';
            $selectedProductsString .= "</td>";        
            $colnumProductsSelected++;
        }
    
    }
    $totalProductsSelectedLoop=count($productsSelected)+1;
    /******** 
    if($productsSelected!=null){
        for ($i = 0, $num_vacant_rows = 5-count($productsSelected); $i < $num_vacant_rows; $i++) {    
            $selectedProductsString .= "<td>";        
            $tempvacantvalue=$totalProductsSelectedLoop+$i;
            $selectedProductsString .= '<select name="productsselectedvacant'.$tempvacantvalue.'"  id="productsselectedvacant'.$tempvacantvalue.'" onchange="showUserSave(this.value)">';

            foreach($allproducts as $currentproduct) {
                $selectedcategoryproducts = wc_get_product( $currentproduct );
                $selectedcategoryproductName = $selectedcategoryproducts->get_name();
    
                    $selectedProductsString .= '<option value='.$currentproduct->ID.' >'.$selectedcategoryproductName.'</option>';
    
            }
            $selectedProductsString .= '</select>';
            $selectedProductsString .= "</td>";        
            $totalProductsSelectedLoop++;
        }
    }
    ******/
    
    /********* 
    if($productsSelected==null){
        for ($i = 0, $num_vacant_rows = 5; $i < $num_vacant_rows; $i++){
            $tempLoopi=$i+1;
            $selectedProductsString .= "<td>";        
            $selectedProductsString .= '<select name="productsselectedvacant'.$tempLoopi.'"  id="productsselectedvacant'.$tempLoopi.'" onchange="showUserSave(this.value)">';
            $selectedProductsNotAvailable='Please change category for products';
            $selectedProductsString .= '<option value=0 >'.$selectedProductsNotAvailable.'</option>';
            $selectedProductsString .= '</select>';
            $selectedProductsString .= "</td>";        
    
        }    
    
    }
    *********/  
    if($productsSelected==null){
            $selectedProductsString .= "<td>";
            $selectedProductsString .= 'No Products available in this category';
            $selectedProductsString .= "</td>";        
    
        }    



    $selectedProductsString .= '</tr>';

    return $selectedProductsString;

}
function add_the_thumbnails($productidarray,$chosenCategoryId){
    global $productsSelected;

    $thumbnailsString='';

    $thumbnailsString .= "<tr class=\"treegrid-0\">";
    $thumbnailsString .=     "<td></td>";

    $thumbnailsString .=     "<td>";
    //$thumbnailsString .=    add_more_products($productidarray,$chosenCategoryId);
    $thumbnailsString .=    "</td>";
   
    if($productsSelected != null){
        foreach($productsSelected as $productindividual){
            $thumbnailImg = wp_get_attachment_image_src( get_post_thumbnail_id($productindividual  ) );
            $thumbnailImgString = $thumbnailImg[0];
            $thumbnailsString .=     '<td><img src='.$thumbnailImgString.' alt="pic_trulli" width=200 height=200></td>';
    
    
        }
    
    }
/**** 
    for ($i = 0, $num_vacant_rows = 5-count($productsSelected); $i < $num_vacant_rows; $i++) {    
        $thumbnailsString .= '<td></td>';
    }
***/


    $thumbnailsString .= '</tr>';

    return $thumbnailsString;


}     



?>