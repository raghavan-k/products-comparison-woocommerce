<?php
        // Report simple running errors
        error_reporting(E_ERROR | E_WARNING | E_PARSE);

        #location of wp-load.php so we have access to database and $wpdb object
        $fallbackCategoryId=0;

        $comingfromcompareadmin = $_GET['compareadminpage'];
        if($comingfromcompareadmin!='true'){

            $wp_load_loc = "./../wp-load.php";


            require( ABSPATH . '/wp-load.php' );
            require dirname( __FILE__ ) . '/includes/dbbuildrow.php';
            require dirname( __FILE__ ) . '/mainhandler.php';

            echo '<input id="comingfromcompareadmin" name="comingfromcompareadmin" type="hidden" value="comingfromcompareadminfalse">';

            global $sqlconnec;
            $sqlconnec=dbconnection();



        } 

  if($comingfromcompareadmin=='true'){
    $wp_load_loc = "./../../../wp-load.php";
    $plugin_inc_loc ="./includes/dbfunctions.php";
    $plugin_buildrow_inc_loc ="./includes/dbbuildrow.php";
    $plugin_mainhandler_loc ="./mainhandler.php";

    require($wp_load_loc);
    //require( ABSPATH . '/wp-load.php' );
    require($plugin_inc_loc);
    require($plugin_buildrow_inc_loc);
    require_once($plugin_mainhandler_loc);

    global $sqlconnec;
    $sqlconnec=dbconnection();
    echo '<input id="comingfromcompareadmin" name="comingfromcompareadmin" type="hidden" value="comingfromcompareadmin">';
    
  }


  if($comingfromcompareadmin!='true'){
   
        //$connec=dbconnection();
        $sqlconnec->prepare("start transaction");

        
        // store all the values of category in an array
        $productcategory="product_cat";
        $productCategories = array();
        $productCategoriesCount = 0;
        $sthprod = $sqlconnec->prepare('SELECT wp_term_taxonomy.term_id as termid,name FROM `wp_term_taxonomy`,`wp_terms` where wp_terms.term_id=wp_term_taxonomy.term_id and wp_term_taxonomy.taxonomy=:product_cat
        ');
        $sthprod->bindParam(':product_cat',$productcategory,PDO::PARAM_STR);
        $sthprod->execute();
        while($categoriesrow = $sthprod->fetch(PDO::FETCH_ASSOC)) 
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

        echo '<select name="categories" id="categories" onchange="displayvaluestosave()">';

        foreach($productCategories as $productCategoriesArrayIndex => $productCategoriesArrayIndex_value) {
            $productCategoriesCount++;
            //    <option value="1">Save template</option>
            $categoriesboxindexvalue = $productCategoriesArrayIndex_value;
            $categoriesboxindexid=$productCategoriesArrayIndex;
            if($categoriesboxindexid == $randomlyChosenCategoryId){
                echo '<option value='.$productCategoriesArrayIndex.' selected>'.$categoriesboxindexvalue.'</option>';

            } else{
                echo '<option value='.$productCategoriesArrayIndex.'>'.$categoriesboxindexvalue.'</option>';

            }

        }
        echo '</select>';
        //Make an ajax request to save values and prompt back saying values saved.
        //$checkout_url = WC()->cart->get_checkout_url();
        //$preview_url=$checkout_url."../wp-content/plugins/productstreeconfigure-plugin/compare/preview.php";


        
        echo '<button name="buttonsaveallvaluesname" id="buttonsavevalues" onclick="displayvaluestosave()">save values</button>';
        //give a link to target blank with preview values which is a modification of dbbuildrow 
        echo '<button name="buttonpreviewvaluesname" id="buttonpreviewvalues" onclick="displayvaluestosave()">preview values</button>';
        //echo '<a href="'.$preview_url.'?add-to-compare='.$current_product_id.'" target="_blank" class="preview button" id="preview" button alt">Click to preview</a>';
        echo '<p>';


        // use hidden element to display randomly chosen category id.
        echo '<input id="randomlychosencategoryid" name="randomlychosencategoryid" type="hidden" value='.$randomlyChosenCategoryId.'>';
        echo '<input id="randomlychosencategoryname" name="randomlychosencategoryname" type="hidden" value='.$randomlyChosenCategoryName.'>';




        //store all the values of products for chosen category in an array
        //choose upto random 3 products if >= 3 products
        //
    
        //does randomcategory template exist
        //if randomcategory template does not exist get the template from template 0
        //build_a_row(templateid,orderui,parentui,typeofrow,productidarray)

        $randomlyChosenCategoryIdRowsCount=0;
        $randomlyChosenCategoryIdExists="false";
        $templateNameOfRow="";
        $templateID=0;
        $templateOrderUI=0;
        $templateType="";
        $templateParent=0;
        $templateTypeExpanded="";
        $templateProductType="";
        $templateProductTypeExpanded="";

        //for testing
        //$randomlyChosenCategoryId=30;

        $sthprod = $sqlconnec->prepare('SELECT `categoryid`,`templatename`,`iftemplatesaved`,`nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate`,`wp_woo_compareprint_template_names`  where categoryid=:categoryId and `wp_woo_compareprint_rowtemplate`.templateid=`wp_woo_compareprint_template_names`.id
        ');
        $sthprod->bindParam(':categoryId',$randomlyChosenCategoryId,PDO::PARAM_INT);
        $sthprod->execute();
        
        while($rowifexists = $sthprod->fetch(PDO::FETCH_ASSOC)) { 
            $randomlyChosenCategoryIdRowsCount++; 
            $randomlyChosenCategoryIdExists="true";
        }
            //echo '<input id="randomlychosencategoryidExists" name="randomlychosencategoryidExists" type="hidden" value='.$randomlyChosenCategoryIdExists.'>';
             
                //create a temporary table here for `wp_woo_compareprint_template_names_temp
                //insert value into temporary table and get maximum value of templateid from temporary table where categoryid = categoryid.
                
                // $connectemp=dbconnection();
                if($randomlyChosenCategoryIdExists=="true") {
                    $sthprodtemp1=$sqlconnec->prepare('SELECT `id`, `categoryid`, `templatename`, `iftemplatesaved` FROM `wp_woo_compareprint_template_names` where categoryid=:categoryIdtemp');
                    $sthprodtemp1->bindParam(':categoryIdtemp',$randomlyChosenCategoryId,PDO::PARAM_INT);
                }
                if($randomlyChosenCategoryIdExists=="false") {
                    $sthprodtemp1=$sqlconnec->prepare('SELECT `id`, `categoryid`, `templatename`, `iftemplatesaved` FROM `wp_woo_compareprint_template_names` where id=:categoryIdtemp');
                    $sthprodtemp1->bindParam(':categoryIdtemp',$fallbackCategoryId,PDO::PARAM_INT);
                }

                
                $sthprodtemp1->execute();
                while($rowtemp1 = $sthprodtemp1->fetch(PDO::FETCH_ASSOC))  {
                    $categoryidtemp1=$randomlyChosenCategoryId;
                    $templatenametemp1=$rowtemp1['templatename'];
                    $iftemplatesavedtemp1=$rowtemp1['iftemplatesaved'];

                    $data = [
                        'id' => $categoryidtemp1,
                        'categoryidtemp1' => $categoryidtemp1,
                        'templatenametemp1' => $templatenametemp1,
                        'iftemplatesavedtemp1' => $iftemplatesavedtemp1,
                    ];
                    $sql = " INSERT INTO `wp_woo_compareprint_template_names_temp`( `id`, `categoryid`, `templatename`, `iftemplatesaved`) VALUES (:id,:categoryidtemp1,:templatenametemp1,:iftemplatesavedtemp1)";
                    $stmt = $sqlconnec->prepare($sql);
                    $stmt->execute($data);
                }
    
                
                $sthprodmax = $sqlconnec->prepare('SELECT max(`templateid`) as max_ID FROM `wp_woo_compareprint_rowtemplate_temp`
                ');
            //$sthprodmax->bindParam(':categoryIdmax',$randomlyChosenCategoryId,PDO::PARAM_INT);
            $sthprodmax->execute();
    
            while($rowmax = $sthprodmax->fetch(PDO::FETCH_ASSOC))  {
                $maxID=$rowmax['max_ID'];
                $workspaceID=$maxID+1;
                if($workspaceID != null)
                echo '<input id="workspaceid" name="workspaceid" type="hidden" value='.$workspaceID.'>';

            }
            
            if($workspaceID == null){
                $sthprodmax = $sqlconnec->prepare('SELECT max(`templateid`) as max_ID FROM `wp_woo_compareprint_rowtemplate_temp` 
                ');
            //$sthprodmax->bindParam(':categoryIdmax',$randomlyChosenCategoryId,PDO::PARAM_INT);
            $sthprodmax->execute();

            while($rowmax = $sthprodmax->fetch(PDO::FETCH_ASSOC))  {
                $maxID=$rowmax['max_ID'];
                if($maxID==null){
                    $maxID=0;
                }
                $workspaceID=$maxID+1;
                if($workspaceID != null)
                echo '<input id="workspaceid" name="workspaceid" type="hidden" value='.$workspaceID.'>';

            }



            }




            
                //create a temporary table here for `wp_woo_compareprint_rowtemplate_temp
             
             
                $sthprodtemp2 = $sqlconnec->prepare('SELECT `nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate`,`wp_woo_compareprint_template_names`  where templateid=:categoryIdtemp2 and `wp_woo_compareprint_rowtemplate`.templateid=`wp_woo_compareprint_template_names`.categoryid  and orderui >0 order by orderui 
                ');

                if($randomlyChosenCategoryIdExists=="true") {
                    $sthprodtemp2->bindParam(':categoryIdtemp2',$randomlyChosenCategoryId,PDO::PARAM_INT);
                }
                if($randomlyChosenCategoryIdExists=="false") {
                    $categoryIdDoesnotExist=0;
                    $sthprodtemp2->bindParam(':categoryIdtemp2',$categoryIdDoesnotExist,PDO::PARAM_INT);
                }


                $sthprodtemp2->execute();
                while($rowtemp2 = $sthprodtemp2->fetch(PDO::FETCH_ASSOC))  {
                    //add all the termids and name in an array
                    //echo "<option value=".$row['wp_term_taxonomy.termid'].">".$row['name']."</option>";         
                    $categoryidtemp2=$randomlyChosenCategoryId;
                    $templateNameOfRowtemp2=$rowtemp2['nameofrow'];
                    //$templateIDtemp2=$maxID;
                    $templateIDtemp2=$workspaceID;
                    $templateOrderUItemp2=$rowtemp2['orderui'];
                    $templateTypetemp2=$rowtemp2['templatetype'];
                    $templateParenttemp2=$rowtemp2['parent'];
                    $templateTypeExpandedtemp2=$rowtemp2['templatetypeexpanded'];
                    $templateProductTypetemp2=$rowtemp2['producttype'];
                    $templateProductTypeExpandedtemp2=$rowtemp2['producttypeexpanded'];
                    //build_a_row(templatenameofrow,templateid,orderui,templatetype,parentui,templatetypeexpanded,templateproducttype,templateproducttypeexpanded,productidarray,$randomlyChosenCategoryIdExists)
                   // build_a_row($templateNameOfRow,$templateID,$templateOrderUI,$templateType,$templateParent,$templateTypeExpanded,$templateProductType,$templateProductTypeExpanded,$productsChosen,$randomlyChosenCategoryId,$randomlyChosenCategoryIdExists);
                   //INSERT INTO `wp_woo_compareprint_rowtemplate_temp`(`id`, `nameofrow`, `templateid`, `orderui`, `templatetype`, `parent`, `templatetypeexpanded`, `producttype`, `producttypeexpanded`) VALUES ([value-1],[value-2],[value-3],[value-4],[value-5],[value-6],[value-7],[value-8],[value-9])

                   //pdo insert query
                   $data = [
                    'nameofrowtemp2' => $templateNameOfRowtemp2,
                    'templateidtemp2' => $templateIDtemp2,
                    'orderuitemp2' => $templateOrderUItemp2,
                    'orderuisavedtemp2' => $templateOrderUItemp2,
                    'templatetypetemp2' => $templateTypetemp2,
                    'templateparenttemp2' => $templateParenttemp2,
                    'templatetypeexpandedtemp2' => $templateTypeExpandedtemp2,
                    'templateproducttypetemp2' => $templateProductTypetemp2,
                    'templateproducttypeexpandedtemp2' => $templateProductTypeExpandedtemp2,

                ];
                $sql = "INSERT INTO `wp_woo_compareprint_rowtemplate_temp`(`nameofrow`, `templateid`, `orderui`,`orderuisaved`, `templatetype`, `parent`, `templatetypeexpanded`, `producttype`, `producttypeexpanded`) VALUES (:nameofrowtemp2,:templateidtemp2,:orderuitemp2,:orderuisavedtemp2,:templatetypetemp2,:templateparenttemp2,:templatetypeexpandedtemp2,:templateproducttypetemp2,:templateproducttypeexpandedtemp2) ";
                $stmt = $sqlconnec->prepare($sql);
                $stmt->execute($data);
       

                }             
                    

                $chosenCategoryId=$randomlyChosenCategoryId;
                //create a temporary table here for `wp_woo_compareprint_products_temp
                //getrandomproducts here
                $productsSelected=getRandomProducts($productsChosen,$randomlyChosenCategoryId);
                $productsChosen=$productsSelected;

                if($productsChosen!=null){
                    foreach($productsChosen as $productschosenindividual){
                        $sthprodtemp3 = $sqlconnec->prepare('SELECT  `templateid`, `productid`, `orderui`, `ordervalue` FROM `wp_woo_compareprint_products`,`wp_woo_compareprint_template_names`  where categoryid=:categoryId and `wp_woo_compareprint_products`.templateid=`wp_woo_compareprint_template_names`.id and
                        `wp_woo_compareprint_products`.productid=:productschosenindividual order by orderui'); 
                    $sthprodtemp3->bindParam(':categoryId',$randomlyChosenCategoryId,PDO::PARAM_INT);
                    $sthprodtemp3->bindParam(':productschosenindividual',$productschosenindividual,PDO::PARAM_INT);
                    //$sthprodtemp3->bindParam(':orderuiproducts',$templateOrderUItemp2,PDO::PARAM_INT);
                        
                    $sthprodtemp3->execute();
                    while($rowtemp3 = $sthprodtemp3->fetch(PDO::FETCH_ASSOC)) {
    
                        //$templateIDtemp3=$maxID;
                        $templateIDtemp3=$workspaceID;
                        $productidtemp3=$productschosenindividual;
                        $templateOrderUItemp3=$rowtemp3['orderui'];
                        $templateordervaluetemp3=$rowtemp3['ordervalue'];
    
                        /********* 
                        $data = [
                            'templateidtemp3' => $templateIDtemp3,
                            'productidtemp3' => $productidtemp3,
                            'orderuitemp3' => $templateOrderUItemp3,
                            'orderuisavedtemp3' => $templateOrderUItemp3,
                            'ordervaluetemp3' => $templateordervaluetemp3,    
                        ];
                        //INSERT INTO `wp_woo_compareprint_products_temp`(`id`, `templateid`, `productid`, `orderui`, `ordervalue`) VALUES ([value-1],[value-2],[value-3],[value-4],[value-5])
    
                        $sql = "INSERT INTO `wp_woo_compareprint_products_temp`(`templateid`, `productid`, `orderui`,`orderuisaved`, `ordervalue`) VALUES (:templateIDtemp3,:productidtemp3,:orderuitemp3,:orderuisavedtemp3,:ordervaluetemp3)
                        ";
                        $stmt = $connectemp->prepare($sql);
                        $stmt->execute($data);
                        *********/

                        //$sqlconnectemp3 = dbconnection();
                        $sqlinsertproducttemp3='INSERT INTO `wp_woo_compareprint_products_temp`( `templateid`, `productid`, `orderui`,`orderuisaved`, `ordervalue`) VALUES (?,?,?,?,?)';
                        $sqlconnec->prepare($sqlinsertproducttemp3)->execute([$templateIDtemp3,$productidtemp3,$templateOrderUItemp3,$templateOrderUItemp3,$templateordervaluetemp3]);
            


                        //echo "<bold><h3>There is a bug on this page. the data does not load. please change category and data gets loaded</h3></bold>";
    
                    }
        
                    }
                
    
                }

            
            

        if($randomlyChosenCategoryIdExists=="true"){
            echo '<div id=maindiv>';

            build_a_row($workspaceID,$productsChosen,$randomlyChosenCategoryId,$randomlyChosenCategoryIdExists);

        }
       

    if($randomlyChosenCategoryIdExists=="false"){
        echo '<div id=maindiv>';

        build_a_row($workspaceID,$productsChosen,$randomlyChosenCategoryId,$randomlyChosenCategoryIdExists);

    }


        echo '</div>';
        setcookie("woo_template_changed","no",time() + (86400 * 30)); // 86400 = 1 day

        $sqlconnec->prepare("commit");
}

else {
    //$connec=dbconnection();

    
    $targetvariable = 'target';
    $targetvaluevariable = 'targetvalue';
    
    $targetevent = $_GET[$targetvariable];
    $targeteventvalue = $_GET[$targetvaluevariable];
    
    $workspaceID = $_GET['workspaceid'];
    
    //var strbeginning = 'inputtextcolnum';
    //var idvaluetoexamine = strbeginning.concat(colnumstr,'rownum',rownumstr);
    $productsSelected = array ();
    
    $chosenCategoryId =$_GET['chosencategoryid'];
    $chosenCategoryIdExists =$_GET['chosencategoryidexists'];
    $productsadded=$_GET['newproductsadded'];


    if($targetevent=='categories'){
        $chosenCategoryId=$targeteventvalue;
    }    
    
    //$connec=dbconnection();
        
    // store all the values of category in an array
    $productcategory="product_cat";
    $productCategories = array();
    $productCategoriesCount = 0;
    $sthprodcategories = $sqlconnec->prepare('SELECT wp_term_taxonomy.term_id as termid,name FROM `wp_term_taxonomy`,`wp_terms` where wp_terms.term_id=wp_term_taxonomy.term_id and wp_term_taxonomy.taxonomy=:product_cat
    ');
    $sthprodcategories->bindParam(':product_cat',$productcategory,PDO::PARAM_STR);
    $sthprodcategories->execute();

    echo '<select name="categories" id="categories" onchange="displayvaluestosave()">';

    while($allcategoriesvalues = $sthprodcategories->fetch(PDO::FETCH_ASSOC)) 
    {
        //add all the termids and name in an array
        //echo "<option value=".$row['wp_term_taxonomy.termid'].">".$row['name']."</option>";     
        $termIdTemp = $allcategoriesvalues['termid'];             
        $productCategoriesname=$allcategoriesvalues['name'];
        if($termIdTemp==$chosenCategoryId)
        echo '<option value='.$termIdTemp.' selected>'.$productCategoriesname.'</option>';
        else
        echo '<option value='.$termIdTemp.'>'.$productCategoriesname.'</option>';

    }         
    
    echo '</select>';
    //Make an ajax request to save values and prompt back saying values saved.
    //$checkout_url = WC()->cart->get_checkout_url();
    //$preview_url=$checkout_url."../wp-content/plugins/productstreeconfigure-plugin/compare/preview.php";


    
    echo '<button name="buttonsaveallvaluesname" id="buttonsavevalues" onclick="displayvaluestosave()">save values</button>';
    //give a link to target blank with preview values which is a modification of dbbuildrow 
    echo '<button name="buttonpreviewvaluesname" id="buttonpreviewvalues" onclick="displayvaluestosave()">preview values</button>';
    //echo '<a href="'.$preview_url.'?add-to-compare='.$current_product_id.'" target="_blank" class="preview button" id="preview" button alt">Click to preview</a>';
    echo '<p>';

    //echo '<input id="workspaceid" name="workspaceid" type="hidden" value='.$workspaceID.'>';
    echo '<input id="tablechosencategoryid" name="tablechosencategoryid" type="hidden" value='.$chosenCategoryId.'>';
    echo '<input id="tablechosencategoryidexists" name="tablechosencategoryidexists" type="hidden" value='.$chosenCategoryIdExists.'>';
    //querystringparam = querystringparam +'chosencategoryid=' + document.getElementById("tablechosencategoryid").value + '&';
    //querystringparam = querystringparam +'chosencategoryidexists=' + document.getElementById("tablechosencategoryidExists").value + '&';
    
    
    /***
    $iftesting=$_GET['iftesting'];
    if($iftesting==true){
        gettheproductschosen();
        build_a_row($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists);
    
    } 
     *****/
    
    //target is a.categories select
    //prepare a new workspace.
    //build_a_row($workspaceID,null,$chosenCategoryId,$chosenCategoryIdExists)
    
    if($targetevent=='categories'){
        setcookie("woo_template_changed","no",time() + (86400 * 30)); // 86400 = 1 day

        $chosenCategoryId=$targeteventvalue;
        $chosenCategoryIdExists='false';
        $sqlconnec->prepare("start transaction");
        clear_stored_workspace_values();
        //get 3 random products for category and call db_build_row
        get_fresh_workspace();
        //build_categories_box($chosenCategoryId);
        $sthcategoriesexists=$sqlconnec->prepare('SELECT `id`, `categoryid`, `templatename`, `iftemplatesaved` FROM `wp_woo_compareprint_template_names` where categoryid=:categoryIdtemp');
        $sthcategoriesexists->bindParam(':categoryIdtemp',$chosenCategoryId,PDO::PARAM_INT);
        while($sthcategoriesexistscursor = $sthcategoriesexists->fetch(PDO::FETCH_ASSOC)) {
            $chosenCategoryIdExists='true';
        } 
        $sqlconnec->prepare("commit");
        build_a_row($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists);
    }


    //target is b.perform actions
    //get the products chosen
    //update workspace
    //find the colnum of event
    //find the value of event
    //call perform actions
    //build_a_row($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists)
    
    $posPerformactions=strpos($targetevent,'performactions');
    if($posPerformactions==0){
        $strlenPerformactions=strlen('performactions');
        $strlentargetevent=strlen($targetevent);
        $colnumperformactions=(int)substr($targetevent,$strlenPerformactions,$strlentargetevent-$strlenPerformactions);
    if($targeteventvalue==1){
            
        gettheproductschosen();
        $sqlconnec->prepare("start transaction");
        $productsSelected=$productsSelected;
        updateworkspace($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists);
    deletecurrentnode($colnumperformactions);
    setcookie("woo_template_changed","yes",time() + (86400 * 30)); // 86400 = 1 day
    $is_woo_template_changed="yes";
    $sqlconnec->prepare("commit");
    echo '<br>'.'node has been deleted'.'<br>';

    build_a_row($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists);

    }
    if($targeteventvalue==2){
        gettheproductschosen();
        $sqlconnec->prepare("start transaction");
        updateworkspace($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists);
    
    addtextbelow($colnumperformactions);
    setcookie("woo_template_changed","yes",time() + (86400 * 30)); // 86400 = 1 day
    $is_woo_template_changed="yes";
    $sqlconnec->prepare("commit");
    echo '<br>'.'text has been added below'.'<br>';

    build_a_row($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists);


    }
    if($targeteventvalue==3){

        gettheproductschosen();
        $sqlconnec->prepare("start transaction");
        updateworkspace($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists);
    
    addheadingbelow($colnumperformactions);
    setcookie("woo_template_changed","yes",time() + (86400 * 30)); // 86400 = 1 day
    $is_woo_template_changed="yes";

    $sqlconnec->prepare("commit");
    echo '<br>'.'heading has been added below'.'<br>';

    build_a_row($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists);
    }
    if($targeteventvalue==4){

        $sqlconnec->prepare("start transaction");
        gettheproductschosen();
        updateworkspace($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists);
    
    addheadingatsamelevel($colnumperformactions);
    setcookie("woo_template_changed","yes",time() + (86400 * 30)); // 86400 = 1 day
    $is_woo_template_changed="yes";

    $sqlconnec->prepare("commit");
    echo '<br>'.'heading has been added at the same level'.'<br>';

    build_a_row($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists);

}

    /******* 
    if($targeteventvalue==5){
        setcookie("woo_template_changed","yes",time() + (86400 * 30)); // 86400 = 1 day
        $is_woo_template_changed="yes";

        gettheproductschosen();
        updateworkspace($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists);
    
        testingtreefunctions($colnumperformactions);
    build_a_row($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists);
        
    }
    ******/
    }
    
    //target is c.products selected
    //find the colnum of event
    //copy querystring params to workspace
    //find the value of event
    //get the products chosen
    //update workspace
    //delete removed product from workspace
    //add newly added product to workspace
    //build_a_row($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists)
    $posProductsselected=strpos($targetevent,'productsselected');
    if($posProductsselected==0){
        $strlenProductsSelected=strlen('productsselected');
        $strlentargetevent=strlen($targetevent);
        $colnumProductsSelected=(int)substr($targetevent,$strlenProductsSelected,$strlentargetevent-$strlenProductsSelected);
         if($colnumProductsSelected>=1){

        gettheproductschosen();
        //set cookie in addheadingbelow, addtextbelow, deletecurrentnode
        //reset cookie in savevalues.
        //if template is changed, announced through a cookie show a dialog box asking user to save template first.

        //find product to be deleted and product to be added from products_temp
        //delete from products_temp old value of product
        //loop through products in product temp and delete entries which are not in $productsSelected
        //get unique list of products in product temp. compare with $productsSelected.
    

        //delete from products_temp all values of templateid=workspaceid
        //cursor through products of all the selected products of chosen category. insert into products_temp with workspaceid
        $templateid=$workspaceID;
        //$sqlconnec = $connec;
        //$connec=dbconnection();
        $sqlconnec->prepare("start transaction");
            $sqldeleteallproductsfromworkspace='DELETE FROM `wp_woo_compareprint_products_temp` WHERE  `templateid`=?';
            $sqlconnec->prepare($sqldeleteallproductsfromworkspace)->execute([$templateid]);
    
        $randomlyChosenCategoryId=$chosenCategoryId;
    


        $productsChosen=$productsSelected;
        if($productsChosen!=null){
            foreach($productsChosen as $productschosenindividual){
                $sthprodtemp3 = $sqlconnec->prepare('SELECT  `templateid`, `productid`, `orderui`, `ordervalue` FROM `wp_woo_compareprint_products`,`wp_woo_compareprint_template_names`  where categoryid=:categoryId and `wp_woo_compareprint_products`.templateid=`wp_woo_compareprint_template_names`.id and
                `wp_woo_compareprint_products`.productid=:productschosenindividual  order by orderui'); 
            $sthprodtemp3->bindParam(':categoryId',$randomlyChosenCategoryId,PDO::PARAM_INT);
            $sthprodtemp3->bindParam(':productschosenindividual',$productschosenindividual,PDO::PARAM_INT);
            //$sthprodtemp3->bindParam(':orderuiproducts',$templateOrderUItemp2,PDO::PARAM_INT);
                
            $sthprodtemp3->execute();
            while($rowtemp3 = $sthprodtemp3->fetch(PDO::FETCH_ASSOC)) {

                $templateIDtemp3=$workspaceID;
                $productidtemp3=$productschosenindividual;
                $templateOrderUItemp3=$rowtemp3['orderui'];
                $templateordervaluetemp3=$rowtemp3['ordervalue'];

                $data = [
                    'templateidtemp3' => $templateIDtemp3,
                    'productidtemp3' => $productidtemp3,
                    'orderuitemp3' => $templateOrderUItemp3,
                    'orderuisavedtemp3' => $templateOrderUItemp3,
                    'ordervaluetemp3' => $templateordervaluetemp3,    
                ];
                //INSERT INTO `wp_woo_compareprint_products_temp`(`id`, `templateid`, `productid`, `orderui`, `ordervalue`) VALUES ([value-1],[value-2],[value-3],[value-4],[value-5])

                $sql = "INSERT INTO `wp_woo_compareprint_products_temp`(`templateid`, `productid`, `orderui`,`orderuisaved`, `ordervalue`) VALUES (:templateidtemp3,:productidtemp3,:orderuitemp3,:orderuisavedtemp3,:ordervaluetemp3)
                ";
                $stmt = $sqlconnec->prepare($sql);
                $stmt->execute($data);

                

            }

            }
        

        }

        echo '<div id=maindiv>';
        $sqlconnec->prepare("commit");

        build_a_row($workspaceID,$productsChosen,$chosenCategoryId,$chosenCategoryIdExists);
        echo '</div>';
    }
        //load into products_temp new value of product
    }
 
 
    //target is d.save values
    //get the products chosen
    //update workspace
    //transfer temp tables to permanent tables.
    if($targetevent=='buttonsavevalues'){

                
        $sqlconnec->prepare("start transaction");
        gettheproductschosen();
        updateworkspace($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists);

//build_a_row($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists);
        save_values();
        setcookie("woo_template_changed","no",time() + (86400 * 30)); // 86400 = 1 day
        $is_woo_template_changed="no";
        $sqlconnec->prepare("commit");
        echo '<br>'.'values have been saved'.'<br>';

        build_a_row($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists);
        
        ;
    }

    //target is e.multi products selected
    //find the colnum of event
    //copy querystring params to workspace
    //find the value of event
    //get the products chosen
    //update workspace
    //delete removed product from workspace
    //add newly added product to workspace
    //build_a_row($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists)
    if($targetevent=='submitmoreproducts'){
        gettheproductschosen();
        //set cookie in addheadingbelow, addtextbelow, deletecurrentnode
        //reset cookie in savevalues.
        //if template is changed, announced through a cookie show a dialog box asking user to save template first.

        //find product to be deleted and product to be added from products_temp
        //delete from products_temp old value of product
        //loop through products in product temp and delete entries which are not in $productsSelected
        //get unique list of products in product temp. compare with $productsSelected.
    
        $productsadded=$_GET['newproductsadded'];
        
        $productsaddedarray=explode(",",$productsadded);
        setcookie("woo_products_count",count($productsaddedarray),time() + (86400 * 30)); // 86400 = 1 day
        //delete from products_temp all values of templateid=workspaceid
        //cursor through products of all the selected products of chosen category. insert into products_temp with workspaceid
        $templateid=$workspaceID;
        //$sqlconnec = $connec;
        //$connec=dbconnection();
        $sqlconnec->prepare("start transaction");
            $sqldeleteallproductsfromworkspace='DELETE FROM `wp_woo_compareprint_products_temp` WHERE  `templateid`=?';
            $sqlconnec->prepare($sqldeleteallproductsfromworkspace)->execute([$templateid]);
    
        $randomlyChosenCategoryId=$chosenCategoryId;
    

        $productsSelected=$productsaddedarray;
        $productsChosen=$productsaddedarray;
        if($productsChosen!=null){
            foreach($productsChosen as $productschosenindividual){
                $sthprodtemp3 = $sqlconnec->prepare('SELECT  `templateid`, `productid`, `orderui`, `ordervalue` FROM `wp_woo_compareprint_products`,`wp_woo_compareprint_template_names`  where categoryid=:categoryId and `wp_woo_compareprint_products`.templateid=`wp_woo_compareprint_template_names`.id and
                `wp_woo_compareprint_products`.productid=:productschosenindividual  order by orderui'); 
            $sthprodtemp3->bindParam(':categoryId',$randomlyChosenCategoryId,PDO::PARAM_INT);
            $sthprodtemp3->bindParam(':productschosenindividual',$productschosenindividual,PDO::PARAM_INT);
            //$sthprodtemp3->bindParam(':orderuiproducts',$templateOrderUItemp2,PDO::PARAM_INT);
                
            $sthprodtemp3->execute();
            while($rowtemp3 = $sthprodtemp3->fetch(PDO::FETCH_ASSOC)) {

                $templateIDtemp3=$workspaceID;
                $productidtemp3=$productschosenindividual;
                $templateOrderUItemp3=$rowtemp3['orderui'];
                $templateordervaluetemp3=$rowtemp3['ordervalue'];

                $data = [
                    'templateidtemp3' => $templateIDtemp3,
                    'productidtemp3' => $productidtemp3,
                    'orderuitemp3' => $templateOrderUItemp3,
                    'orderuisavedtemp3' => $templateOrderUItemp3,
                    'ordervaluetemp3' => $templateordervaluetemp3,    
                ];
                //INSERT INTO `wp_woo_compareprint_products_temp`(`id`, `templateid`, `productid`, `orderui`, `ordervalue`) VALUES ([value-1],[value-2],[value-3],[value-4],[value-5])

                $sql = "INSERT INTO `wp_woo_compareprint_products_temp`(`templateid`, `productid`, `orderui`,`orderuisaved`, `ordervalue`) VALUES (:templateidtemp3,:productidtemp3,:orderuitemp3,:orderuisavedtemp3,:ordervaluetemp3)
                ";
                $stmt = $sqlconnec->prepare($sql);
                $stmt->execute($data);

                

        

        }

    }
        //load into products_temp new value of product
    }
    echo '<div id=maindiv>';
    $sqlconnec->prepare("commit");

    build_a_row($workspaceID,$productsChosen,$chosenCategoryId,$chosenCategoryIdExists);
    echo '</div>';


    }

    //target is e.preview values
    //get the products chosen
    //open preview in a new window
    if($targetevent=='buttonpreviewvalues'){
        ;
    }



}
    
    


?>
<html>
<head>
                <title>products tree configure, description and compare plugin</title>
        
                <link rel="stylesheet" href="styles.css">
                <link rel="stylesheet" href="http://yandex.st/highlightjs/7.3/styles/default.min.css">
                <link rel="stylesheet" href="./css/jquery.treegrid.css">
                <link rel="stylesheet" href="./../wp-content/plugins/productstreeconfigure-plugin/css/jquery.treegrid.css">
                <link rel="stylesheet" href="./../wp-content/plugins/productstreeconfigure-plugin/css/positionstylesheet.css">
                <link rel="stylesheet" href="./css/positionstylesheet.css">

                <script src="http://yandex.st/highlightjs/7.3/highlight.min.js"></script>
        
<script>





/**** function retrieves all values and has a query string of the format
 *      query string=row1tr=value1,value2,value3 & row2tr=valuerow21,valuerow22,valuerow23     
 * 
 */ 


function displayvaluestosave() {
    var querystringparam = '';
var eventelement = event.target.id;
var eventelementvalue = document.getElementById(eventelement).value;
//var workspaceidvalue = document.getworkspaceid.value;
        //alert("displayvaluestosave() is starting");
        //alert("event element is "+eventelement);

querystringparam = querystringparam +'iftesting='+'true'+ '&';       
querystringparam = querystringparam +'compareadminpage='+'true'+ '&';       

querystringparam = querystringparam + 'target=' + eventelement + '&';

querystringparam = querystringparam +'targetvalue=' + eventelementvalue + '&';

querystringparam = querystringparam +'workspaceid=' + document.getElementById("workspaceid").value + '&';


var tbl = document.getElementById("maintree");
var numRows = tbl.rows.length;
for (var i = 1; i < numRows; i++) {
    var ID = tbl.rows[i].id;
    var cells = tbl.rows[i].getElementsByTagName('td');
    //alert("the row num is"+i+"the td cells length is"+cells.length);
    for (var ic=0,it=cells.length;ic<it;ic++) {
        // alert the table cell contents
        // you probably do not want to do this, but let's just make
        // it SUPER-obvious  that it works :)
        
        var rownumstr=i.toString();
        var colnumint = ic+1;
        var colnumstr=colnumint.toString();
        var strbeginning = 'inputtextcolnum';
        var idvaluetoexamine = strbeginning.concat(colnumstr,'rownum',rownumstr);
        var idofelement=document.getElementById(idvaluetoexamine);
        if(idofelement != null){
            querystringparam = querystringparam + idvaluetoexamine.concat('=',idofelement.value) + '&';
            
            //alert(querystringparam);
            //query string consists of a.workspace id b.values of inputtextrow$col$
            //based on event.target of a.add/delete product b.add heading etc etc. c.save values calls ajax
        }
        
}        


    }

//    alert("debug position 2");

 
    if(eventelement == 'submitmoreproducts'){
    var countofproducts=0;    
    var select1 = document.getElementById("categoriesotherproductsconfigure");
    var selected1 = [];
    for (var i = 0; i < select1.length; i++) {
        if (select1.options[i].selected){
            selected1.push(select1.options[i].value);
            countofproducts++;
        } 

    }
//    alert(selected1);
    document.cookie = "woo_products_count="+countofproducts+"";

    querystringparam = querystringparam +'newproductsadded='+selected1;
}




$startingProductsColumn=3;
$totalProductsColumns=getCookie("woo_products_count");
//alert ("total products column is"+$totalProductsColumns);
if($totalProductsColumns==null)
$totalProductsColumns=3;
if($totalProductsColumns=="")
$totalProductsColumns=3;
//alert ("total products column is"+$totalProductsColumns);

    for (var i = $startingProductsColumn; i <($startingProductsColumn+$totalProductsColumns)  ; i++) {
        var strbeginning = 'productsselected';
        var idvaluetoexamine= strbeginning.concat(i);
        var idofelement=document.getElementById(idvaluetoexamine);
        if(idofelement != null){
            querystringparam = querystringparam + idvaluetoexamine.concat('=',idofelement.value) + '&';
            
            //alert(querystringparam);
            //query string consists of a.workspace id b.values of inputtextrow$col$
            //based on event.target of a.add/delete product b.add heading etc etc. c.save values calls ajax
        }

    }

//    alert("debug position 3");

/***** 
    $chosenCategoryId =$_GET['chosencategoryid'];
$chosenCategoryIdExists =$_GET['chosencategoryidexists'];
<input id="tablechosencategoryidExists" name="tablechosencategoryidExists" type="hidden" value="'.$chosenCategoryIdExists.'" >
    <input id="tablechosencategoryid" name="tablechosencategoryid" type="hidden" value="'.$chosenCategoryId.'" >';
***/

querystringparam = querystringparam +'chosencategoryid=' + document.getElementById("tablechosencategoryid").value + '&';
querystringparam = querystringparam +'chosencategoryidexists=' + document.getElementById("tablechosencategoryidExists").value + '&';

var comingfromcompareadmin = document.getElementById('comingfromcompareadmin').value;
//alert('the value of comingfromcompareadmin is'+comingfromcompareadmin);
//alert("debug position 3.1");


/*** 
echo '<button name="buttonsaveallvaluesname" id="buttonsavevalues" onclick="displayvaluestosave()">save values</button>';
        //give a link to target blank with preview values which is a modification of dbbuildrow 
        echo '<button name="buttonpreviewvaluesname" id="buttonpreviewvalues" onclick="displayvaluestosave()">preview values</button>';
        //echo '<a href="'.$preview_url.'?add-to-compare='.$current_product_id.'" target="_blank" class="preview button" id="preview" button alt">Click to preview</a>';
***/



if(eventelement!='buttonpreviewvalues'){
    if(comingfromcompareadmin == 'comingfromcompareadmin'){
    window.location.href="./compareadminpage.php?"+querystringparam;

}else {
    window.location.href="./../wp-content/plugins/productstreeconfigure-plugin/compareadminpage.php?"+querystringparam;

}



}

//alert("debug position 4");

if(eventelement=='buttonpreviewvalues'){
    if(comingfromcompareadmin == 'comingfromcompareadmin'){
    window.open("./compare/preview.php?"+querystringparam,'_blank');
    //alert("preview values comingfromcompareadmin");

}else {
    window.open("./../wp-content/plugins/productstreeconfigure-plugin/compare/preview.php?"+querystringparam,'_blank');
    //alert("preview values not coming from compareadmin");

}


}

/******* 
if(eventelement=='buttonsavevalues'){
    if(comingfromcompareadmin == 'comingfromcompareadmin'){
    window.open("./compare/save.php?"+querystringparam,'_blank');
    //alert("save values from compareadmin");


}else {
    window.open("./../wp-content/plugins/productstreeconfigure-plugin/compare/save.php?"+querystringparam,'_blank');
    //alert("save values not from compareadmin");

}
****/



//alert("the final querystringparam is"+querystringparam);

    
}

function getCookie(cname) {
  var name = cname + "=";
  var ca = document.cookie.split(';');
  for(var i = 0; i < ca.length; i++) {
    var c = ca[i];
    while (c.charAt(0) == ' ') {
      c = c.substring(1);
    }
    if (c.indexOf(name) == 0) {
      return c.substring(name.length, c.length);
    }
  }
  return "";
}


 
</script>
</head>
<body >

        <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
        <script type="text/javascript" src="./../wp-content/plugins/productstreeconfigure-plugin/js/jquery.treegrid.min.js"></script>

<script type="text/javascript">
        $('.tree').treegrid();
        </script>

<script src="./../wp-content/plugins/productstreeconfigure-plugin/js/jquery-3.4.1.min.js "></script> 
<script src="./js/jquery-3.4.1.min.js "></script> 

<link rel="stylesheet" href="./../wp-content/plugins/productstreeconfigure-plugin/css/stylesdropdown.css">



</body>
</html>