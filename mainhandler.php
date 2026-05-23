<?php


function fillChosenProducts($chosenCategoryId){
global $productsSelected;

}


function gettheproductschosen(){
    //based on querystring params list get the products chosen.
    //querystring param type productsselctedCOLNUM. COLNUM>=3
    global $productsSelected;
    $colnum = 3;

    $total_products_count =  $_COOKIE['woo_products_count'];
    if($total_products_count==null){
    $total_products_count = 3;
    setcookie("woo_products_count", 3, time() + (86400 * 30)); // 86400 = 1 day
    }   

    for ($i = $colnum, $num_columns = $total_products_count+$colnum; $i < $num_columns; $i++) {
        $productsselectedvariable = 'productsselected'.$i;
        if($productsselectedvariable!=null){
            if($_GET[$productsselectedvariable]!=null){
                $productsSelected[] = $_GET[$productsselectedvariable];

            }
        }
        

    }    

}


/****
 * based on querystring, indication is given to manipulate the workspace.
 * 
 * 
 * 
 */
function updateworkspace($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists){
    //based on querystring params list update the workspace.
//        $colnum=1;
//        $idstring='inputtextcolnum'.$colnum.'rownum'.$orderui;

global $productsSelected;
global $sqlconnec;
$colnumrowtemplate = 1;
//$sqlconnec = dbconnection();
$updateworkspacestmt = $sqlconnec->prepare('SELECT `nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`  where `wp_woo_compareprint_rowtemplate_temp`.`templateid`=:workspaceID  and orderui >0 order by orderui ');
$updateworkspacestmt->bindParam(':workspaceID',$workspaceID,PDO::PARAM_INT);
$updateworkspacestmt->execute();

while($updateworkspacecursor = $updateworkspacestmt->fetch(PDO::FETCH_ASSOC)) { 
    //$chosenCategoryIdRowsCount++; 
    $templateNameOfRow=$updateworkspacecursor['nameofrow'];
    $templateid=$updateworkspacecursor['templateid'];
    $templateOrderUI=$updateworkspacecursor['orderui'];
    $templateType=$updateworkspacecursor['templatetype'];
    $templateParent=$updateworkspacecursor['parent'];
    $templateTypeExpanded=$updateworkspacecursor['templatetypeexpanded'];
    $templateProductType=$updateworkspacecursor['producttype'];
    $templateProductTypeExpanded=$updateworkspacecursor['producttypeexpanded'];
    //build_a_row(templatenameofrow,templateid,orderui,templatetype,parentui,templatetypeexpanded,templateproducttype,templateproducttypeexpanded,productidarray,$chosenCategoryIdExists)
    $stringNameOfRow='inputtextcolnum'.$colnumrowtemplate.'rownum'.$templateOrderUI;
    $updatedNameOfRow = $_GET[$stringNameOfRow];

    //Issue the SQL Update Statement to rowtemplate_temp here with $updatedNameOfRow
    //If $updatedNameOfRow == 'enter value' || $updatedNameOfRow =='' || $updatedNameOfRow == null
    // do not update
    if (($updatedNameOfRow == 'enter value') || ($updatedNameOfRow =='') || ($updatedNameOfRow == null)) {
        ;
    } else {
        $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `nameofrow`=? WHERE `templateid`=? and `orderui`=?';
        $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$updatedNameOfRow,$templateid,$templateOrderUI]);
    }

    //build_a_row_params($templateNameOfRow,$templateid,$templateOrderUI,$templateType,$templateParent,$templateTypeExpanded,$templateProductType,$templateProductTypeExpanded,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists);
    $colnum=3;
    $templateid=$workspaceID;

    if($productsSelected!=null) {
        foreach($productsSelected as $productidarrayelement){
            $stringNameOfRow='inputtextcolnum'.$colnum.'rownum'.$templateOrderUI;
            $updatedNameOfRow = $_GET[$stringNameOfRow];
    


            if (($updatedNameOfRow == 'enter value') || ($updatedNameOfRow =='') || ($updatedNameOfRow == null)) {
                ;
            } else {
                //insert into wp_woo_compareprint_products_temp (templateid,productid,orderui,ordervalue) values(?,?,?,?) on duplicate key update ordervalue=?
                //$sqlupdateproductworkspace='UPDATE `wp_woo_compareprint_products_temp` SET `ordervalue`=? WHERE `templateid`=? and `productid`=? and `orderui`=?';
                $sqlupdateproductworkspace = $sqlconnec->prepare('insert into wp_woo_compareprint_products_temp (templateid,productid,orderui,ordervalue) values (:templateid,:productid,:orderui,:ordervalue) on duplicate key update ordervalue=:newordervalue');
                $sqlupdateproductworkspace->bindParam(':templateid',$templateid,PDO::PARAM_INT);
                $sqlupdateproductworkspace->bindParam(':productid',$productidarrayelement,PDO::PARAM_INT);
                $sqlupdateproductworkspace->bindParam(':orderui',$templateOrderUI,PDO::PARAM_INT);
                $sqlupdateproductworkspace->bindParam(':ordervalue',$updatedNameOfRow,PDO::PARAM_STR);
                $sqlupdateproductworkspace->bindParam(':newordervalue',$updatedNameOfRow,PDO::PARAM_STR);
                $sqlupdateproductworkspace->execute();

                //$sqlconnec->prepare($sqlupdateproductworkspace)->execute([$templateid,$productidarrayelement,$templateOrderUI,$updatedNameOfRow,$updatedNameOfRow]);
            }
        
            $colnum++;
        }
    
    
    }
    
//$colnumrowtemplate++;
}

// $colnum=3 to 8.
//$idstring='inputtextcolnum'.$colnum.'rownum'.$orderui;


}

 /*****
  *  Delete Current Node event
  *
  */
function deletecurrentnode($orderui){
/*****
 * Delete current node --> if heading delete till parent is same level or higher level.

if heading node + count (selected nodes on new order ui) = max ( new order ui), new order ui for all selected nodes = 0. 
make new order ui is 0 for the selected nodes.
new order ui of all nodes > heading node + count(selected nodes)= new order ui -count(selected nodes). parent of all nodes is whatever the new order ui of 
the parent is.

if text node, make new order ui of text node = 0
new order ui of all nodes > selected text node + count(selected text nodes which is 1)= new order ui - count(selected nodes which is 1). parent of all 
nodes is whatever the new order ui of the parent is. which means new order ui of elements that are greater than selected text node = new order ui - 1.


 * 
 */


global $workspaceID;
global $productsSelected;
global $sqlconnec;
//setcookie("woo_template_changed","yes",time() + (86400 * 30)); // 86400 = 1 day

$templateTypeToBeDeleted = get_type_curr_element($orderui);
$parentTypeToBeDeleted = get_parent_curr_element($orderui);
$numElementsToBeDeleted = 0;
$ifFoundStopElement = 'false';

//$sqlconnec = dbconnection();
//$deleteElementstmt = $sqlconnec->prepare('SELECT `categoryid`,`templatename`,`iftemplatesaved`,`nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`,`wp_woo_compareprint_template_names_temp`  where `wp_woo_compareprint_template_names_temp`.id=:workspaceID and `wp_woo_compareprint_rowtemplate_temp`.templateid=`wp_woo_compareprint_template_names_temp`.id and orderui >= :orderui and orderui > 0 order by orderui');
$deleteElementstmt = $sqlconnec->prepare('SELECT `nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`  where `wp_woo_compareprint_rowtemplate_temp`.templateid=:workspaceID and orderui >= :orderui and orderui > 0 order by orderui');

$deleteElementstmt->bindParam(':workspaceID',$workspaceID,PDO::PARAM_INT);
$deleteElementstmt->bindParam(':orderui',$orderui,PDO::PARAM_INT);

$deleteElementstmt->execute();

while($deleteElementcursor = $deleteElementstmt->fetch(PDO::FETCH_ASSOC)) { 
    //$chosenCategoryIdRowsCount++; 
    $templateNameOfRow=$deleteElementcursor['nameofrow'];
    $templateid=$deleteElementcursor['templateid'];
    $templateOrderUI=$deleteElementcursor['orderui'];
    $templateType=$deleteElementcursor['templatetype'];
    $templateParent=$deleteElementcursor['parent'];
    $templateTypeExpanded=$deleteElementcursor['templatetypeexpanded'];
    $templateProductType=$deleteElementcursor['producttype'];
    $templateProductTypeExpanded=$deleteElementcursor['producttypeexpanded'];
 

    if($templateTypeToBeDeleted=='text'){
        if($templateOrderUI == $orderui){
            $templateOrderUINew = 0;
            //Issue update for $templateOrderUI and set as $templateOrderUINew
            $sqlupdaterowtemplateworkspace='delete from `wp_woo_compareprint_rowtemplate_temp` WHERE `templateid`=? and `orderui`=?';
            $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateid,$templateOrderUI]);

            foreach($productsSelected as $productsindividual){
        $sqldeleteproductfromworkspace='DELETE FROM `wp_woo_compareprint_products_temp` WHERE  `templateid`=? and `productid`=? and `orderui`=?';
        $sqlconnec->prepare($sqldeleteproductfromworkspace)->execute([$templateid,$productsindividual,$templateOrderUI]);

    }

        }
    
        if(($templateParent > $orderui)&&($templateOrderUI != $orderui)){
            $templateParentNew =$templateParent - 1;
            $templateOrderUINew = $templateOrderUI - 1;
        //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
        $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=? and `orderui`=?';
        $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);

        foreach($productsSelected as $productsindividual){
    $sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=?';
    $sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);

}

        } else if (($templateParent < $orderui)&&($templateOrderUI != $orderui)){
            $templateParentNew =$templateParent;
            $templateOrderUINew = $templateOrderUI - 1;
       //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
       $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=? and `orderui`=?';
       $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);

       foreach($productsSelected as $productsindividual){
   $sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=?';
   $sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);

}

        } else if (($templateParent = $orderui)&&($templateOrderUI != $orderui)){
            $templateParentNew = -1;
            $templateOrderUINew = $templateOrderUI - 1;
       //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
       $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=? and `orderui`=?';
       $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);

       foreach($productsSelected as $productsindividual){
   $sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=?';
   $sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);

}


    } else {
            ;
        }
    }
    if($templateTypeToBeDeleted=='heading'){
        if($templateOrderUI == $orderui){
            $templateOrderUINew = 0;
            $numElementsToBeDeleted++;
            //Issue update for $templateOrderUI and set as $templateOrderUINew
            $sqlupdaterowtemplateworkspace='delete from `wp_woo_compareprint_rowtemplate_temp` where `orderui`=? and `templateid`=?';
            $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUI,$templateid]);

            foreach($productsSelected as $productsindividual){
        $sqldeleteproductfromworkspace='DELETE FROM `wp_woo_compareprint_products_temp` WHERE  `templateid`=? and `productid`=? and `orderui`=?';
        $sqlconnec->prepare($sqldeleteproductfromworkspace)->execute([$templateid,$productsindividual,$templateOrderUI]);

    }

        }

        if(($templateParent < $orderui) && ($templateOrderUI != $orderui)){
            $ifFoundStopElement='true';
        }


        if(($templateParent >= $orderui)&&($ifFoundStopElement=='false')&&($templateOrderUI != $orderui)){
            $templateParentNew =$templateParent - 1;
            $templateOrderUINew = 0;
            $numElementsToBeDeleted++;

            //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
            $sqlupdaterowtemplateworkspace='delete from `wp_woo_compareprint_rowtemplate_temp`  WHERE `templateid`=? and `orderui`=?';
            $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateid,$templateOrderUI]);

            foreach($productsSelected as $productsindividual){
        $sqldeleteproductfromworkspace='DELETE FROM `wp_woo_compareprint_products_temp` WHERE  `templateid`=? and `productid`=? and `orderui`=?';
        $sqlconnec->prepare($sqldeleteproductfromworkspace)->execute([$templateid,$productsindividual,$templateOrderUI]);

    }

        }


        if(($templateParent > $orderui)&&($ifFoundStopElement=='true')&&($templateOrderUI != $orderui)){
            $templateParentNew =$templateParent - $numElementsToBeDeleted;
            $templateOrderUINew = $templateOrderUI - $numElementsToBeDeleted;
        //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
        $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=? and `orderui`=?';
        $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);
 
        foreach($productsSelected as $productsindividual){
    $sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=?';
    $sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);
 
 }
 
        }  else if (($templateParent < $orderui)&&($ifFoundStopElement=='true')&&($templateOrderUI != $orderui)){
            $templateParentNew =$templateParent;
            $templateOrderUINew = $templateOrderUI - $numElementsToBeDeleted;
       //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
       $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=? and `orderui`=?';
       $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);

       foreach($productsSelected as $productsindividual){
   $sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=?';
   $sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);

}

        } else if (($templateParent = $orderui)&&($ifFoundStopElement=='true')&&($templateOrderUI != $orderui)){
            $templateParentNew = -1;
            $templateOrderUINew = $templateOrderUI - $numElementsToBeDeleted;
       //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
       $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=? and `orderui`=?';
       $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);

       foreach($productsSelected as $productsindividual){
   $sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=?';
   $sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);

}

    } else {
            ;
        }


    }


}    

}


 /*****
  *  Add text below event
  *
  *
  */
  function addtextbelow($orderui){
    global $workspaceID;
    global $productsSelected;
    global $sqlconnec;
    //setcookie("woo_template_changed","yes",time() + (86400 * 30)); // 86400 = 1 day

    $templateTypeCurrent = get_type_curr_element($orderui);
    $parentCurrent = get_parent_curr_element($orderui);
    $orderuibelow=$orderui;
    $numElementsToBeAdded = 0;
    $ifFoundStopElement = 'false';
    //$sqlconnec = dbconnection();
//    $addtextbelowstmt = $sqlconnec->prepare('SELECT `categoryid`,`templatename`,`iftemplatesaved`,`nameofrow`,`templateid`,`orderui`, `orderuisaved`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`,`wp_woo_compareprint_template_names_temp`  where `wp_woo_compareprint_template_names_temp`.id=:workspaceID and `wp_woo_compareprint_rowtemplate_temp`.templateid=`wp_woo_compareprint_template_names_temp`.id and orderui >= :orderui and orderui > 0 order by orderui desc');
    $addtextbelowstmt = $sqlconnec->prepare('SELECT `nameofrow`,`templateid`,`orderui`, `orderuisaved`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`  where `wp_woo_compareprint_rowtemplate_temp`.templateid=:workspaceID and orderui >= :orderui and orderui > 0 order by orderui desc');

    $addtextbelowstmt->bindParam(':workspaceID',$workspaceID,PDO::PARAM_INT);
    $addtextbelowstmt->bindParam(':orderui',$orderui,PDO::PARAM_INT);
    
    $addtextbelowstmt->execute();
    
    while($addtextbelowcursor = $addtextbelowstmt->fetch(PDO::FETCH_ASSOC)) { 
        //$chosenCategoryIdRowsCount++; 
        $templateNameOfRow=$addtextbelowcursor['nameofrow'];
        $templateid=$addtextbelowcursor['templateid'];
        $templateOrderUI=$addtextbelowcursor['orderui'];
        $templateOrderUIsaved=$addtextbelowcursor['orderuisaved'];
        $templateType=$addtextbelowcursor['templatetype'];
        $templateParent=$addtextbelowcursor['parent'];
        $templateTypeExpanded=$addtextbelowcursor['templatetypeexpanded'];
        $templateProductType=$addtextbelowcursor['producttype'];
        $templateProductTypeExpanded=$addtextbelowcursor['producttypeexpanded'];


        if($templateOrderUI == $orderui){
            $templateOrderUINew = $orderui+1;
            $nameofInsertedtext = 'new text row inserted';
            //Issue insert for new row $templateOrderUI and set parent as $templateParent

            if($templateTypeCurrent=='heading'){
                $templateParent=$orderui;
            }

               
            $sqlinsertrowtemplateworkspace='INSERT INTO `wp_woo_compareprint_rowtemplate_temp`( `nameofrow`, `templateid`, `orderui`, `orderuisaved`,`templatetype`, `parent`) VALUES (?,?,?,?,?,?)';
            $sqlconnec->prepare($sqlinsertrowtemplateworkspace)->execute([$nameofInsertedtext,$templateid,$templateOrderUINew,0,'text',$templateParent]);
/*** 
            foreach($productsSelected as $productsindividual){
        $sqlinsertproductfromworkspace='INSERT INTO `wp_woo_compareprint_products_temp`( `templateid`, `productid`, `orderui`,`orderuisaved`, `ordervalue`) VALUES (?,?,?,?,?)';
        $sqlconnec->prepare($sqlinsertproductfromworkspace)->execute([$templateid,$productsindividual,$templateOrderUINew,0,'']);

    }
    ***/
        }
    if($templateParent > $orderui){
        if(($templateOrderUI-$orderui)==1){

        
        $templateParentNew =$templateParent + 1;
        $templateOrderUINew = $templateOrderUI + 1;
    //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
    $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=? and `orderui`=? ';
    $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);

    foreach($productsSelected as $productsindividual){
$sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=?  ';
$sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);
    }
    }    else if(($templateOrderUI-$orderui)>1){
        $templateParentNew =$templateParent + 1;
        $templateOrderUINew = $templateOrderUI + 1;
    //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
    $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=? and `orderui`=?';
    $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);

    foreach($productsSelected as $productsindividual){
$sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=? ';
$sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);

    }
} else {
    ;
}

    } else if($templateParent <= $orderui){
        if(($templateOrderUI-$orderui)==1){

        
            $templateParentNew =$templateParent;
            $templateOrderUINew = $templateOrderUI + 1;
        //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
        $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=?  and  orderui=?';
        $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);
    
        foreach($productsSelected as $productsindividual){
    $sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=?  ';
    $sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);
        }
        }    else if(($templateOrderUI-$orderui)>1){
            $templateParentNew =$templateParent;
            $templateOrderUINew = $templateOrderUI + 1;
        //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
        $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=? and `orderui`=?';
        $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);
    
        foreach($productsSelected as $productsindividual){
    $sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=? ';
    $sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);
    
        }
    
    } else {
        ;
    }
        }

    }    

  }

/******
 * 
 * add heading below
 * 
 * next heading node parent.
 * if next heading node parent is greater than current heading node parent
 * add new heading node with current node as parent. increment all orderui by 1.
 * 
 * if next heading node parent is same as current heading node parent
 * add new heading node at next heading node with current heading node parent. increment all orderui by 1.
 * 
 * if next heading node parent is lesser than current heading node parent
 * add new heading node at next heading node with current heading node parent. increment all orderui by 1.
 * 
 *  
 ****/

 /***
 * function get_type_curr_element($orderui){ 
 * function get_parent_curr_element($orderui)
 * function get_parent_prev_heading($orderui){
 * function get_parent_next_heading($orderui){
 * function get_prev_heading($orderui){
 * function get_next_heading($orderui){
 ***/


  function addheadingbelow($orderui){


    global $workspaceID;
    global $productsSelected;
    global $sqlconnec;
    //setcookie("woo_template_changed","yes",time() + (86400 * 30)); // 86400 = 1 day
   
    $orderuiCurrent=$orderui;
    $orderuiCurrentParent=get_parent_curr_element($orderuiCurrent);
    $orderuiNextheading=get_next_heading($orderuiCurrent);
    $orderuiNextheadingParent=get_parent_curr_element($orderuiNextheading);


    $templateTypeOfSelected = get_type_curr_element($orderui);
    if($templateTypeOfSelected=='text'){
        $parentOfHeading = get_parent_curr_element($orderui);

    } else if($templateTypeOfSelected=='heading'){
        $parentOfHeading = $orderui;

    } else {
        ;
    }
    

        if(($orderuiNextheading != null)&&($orderuiNextheadingParent>$orderuiCurrentParent)){
            // if next heading node parent is greater than current heading node parent
            //add new heading node with current node as parent. increment all orderui by 1.
        //$sqlconnec = dbconnection();
//        $addheadingbelowloop1stmt = $sqlconnec->prepare('SELECT `categoryid`,`templatename`,`iftemplatesaved`,`nameofrow`,`templateid`,`orderui`, `orderuisaved`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`,`wp_woo_compareprint_template_names_temp`  where `wp_woo_compareprint_template_names_temp`.id=:workspaceID and `wp_woo_compareprint_rowtemplate_temp`.templateid=`wp_woo_compareprint_template_names_temp`.id and orderui >= :orderui and orderui > 0 order by orderui desc');
$addheadingbelowloop1stmt = $sqlconnec->prepare('SELECT `nameofrow`,`templateid`,`orderui`, `orderuisaved`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`  where `wp_woo_compareprint_rowtemplate_temp`.templateid=:workspaceID and orderui >= :orderui and orderui > 0 order by orderui desc');
        $addheadingbelowloop1stmt->bindParam(':workspaceID',$workspaceID,PDO::PARAM_INT);
        $addheadingbelowloop1stmt->bindParam(':orderui',$orderui,PDO::PARAM_INT);
    
        $addheadingbelowloop1stmt->execute();
        while($addheadingbelowcursorloop1 = $addheadingbelowloop1stmt->fetch(PDO::FETCH_ASSOC)) { 
            //$chosenCategoryIdRowsCount++; 
            $templateNameOfRow=$addheadingbelowcursorloop1['nameofrow'];
            $templateid=$addheadingbelowcursorloop1['templateid'];
            $templateOrderUI=$addheadingbelowcursorloop1['orderui'];
            $templateOrderUIsaved=$addheadingbelowcursorloop1['orderuisaved'];
            $templateType=$addheadingbelowcursorloop1['templatetype'];
            $templateParent=$addheadingbelowcursorloop1['parent'];
            $templateTypeExpanded=$addheadingbelowcursorloop1['templatetypeexpanded'];
            $templateProductType=$addheadingbelowcursorloop1['producttype'];
            $templateProductTypeExpanded=$addheadingbelowcursorloop1['producttypeexpanded'];
    
            if($templateOrderUI == $orderui){
                $templateOrderUINew = $orderui+1;
                $nameofInsertedtext = 'new heading inserted';
                $templateParentNew=$orderui;
                //Issue insert for new row $templateOrderUI and set parent as $templateParent
                $sqlinsertrowtemplateworkspace='INSERT INTO `wp_woo_compareprint_rowtemplate_temp`( `nameofrow`, `templateid`, `orderui`, `orderuisaved`,`templatetype`, `parent`) VALUES (?,?,?,?,?,?)';
                $sqlconnec->prepare($sqlinsertrowtemplateworkspace)->execute([$nameofInsertedtext,$templateid,$templateOrderUINew,0,'heading',$parentOfHeading]);

                $nameofInsertedtext = 'new text inserted';
                $sqlinsertrowtemplateworkspace='INSERT INTO `wp_woo_compareprint_rowtemplate_temp`( `nameofrow`, `templateid`, `orderui`, `orderuisaved`,`templatetype`, `parent`) VALUES (?,?,?,?,?,?)';
                $sqlconnec->prepare($sqlinsertrowtemplateworkspace)->execute([$nameofInsertedtext,$templateid,$templateOrderUINew+1,0,'text',$templateOrderUINew]);
    

                /*** 
                foreach($productsSelected as $productsindividual){
            $sqlinsertproductfromworkspace='INSERT INTO `wp_woo_compareprint_products_temp`( `templateid`, `productid`, `orderui`,`orderuisaved`, `ordervalue`) VALUES (?,?,?,?,?)';
            $sqlconnec->prepare($sqlinsertproductfromworkspace)->execute([$templateid,$productsindividual,$templateOrderUINew,0,'']);
    
        }
        ***/
            }
        if($templateParent > $orderui){
            if(($templateOrderUI-$orderui)>=1){
    
            
            $templateParentNew =$templateParent+2;
            $templateOrderUINew = $templateOrderUI + 2;
        //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
        $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=? and `orderui`=? ';
        $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);
    
        foreach($productsSelected as $productsindividual){
    $sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=?  ';
    $sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);
        }
        }           
    else {
        ;
    }
       
        
    } else if($templateParent <= $orderui){
        if(($templateOrderUI-$orderui)==1){

        
            $templateParentNew =$templateParent;
            $templateOrderUINew = $templateOrderUI + 2;
        //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
        $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=?  and orderui=?';
        $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);
    
        foreach($productsSelected as $productsindividual){
    $sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=?  ';
    $sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);
        }
        }    else if(($templateOrderUI-$orderui)>1){
            $templateParentNew =$templateParent;
            $templateOrderUINew = $templateOrderUI + 2;
        //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
        $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=? and `orderui`=?';
        $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);
    
        foreach($productsSelected as $productsindividual){
    $sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=? ';
    $sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);
    
        }
    
    }else {

    }
    
    }

    } 
    
    }else if(($orderuiNextheading == null)||($orderuiNextheadingParent<$orderuiCurrentParent) || ($orderuiNextheadingParent==$orderuiCurrentParent)){
            // if next heading node parent is same as current heading node parent
            // add new heading node at next heading node with current heading node parent as parent. increment all orderui by 1.
            //$sqlconnec = dbconnection();
//            $addheadingbelowloop2stmt = $sqlconnec->prepare('SELECT `categoryid`,`templatename`,`iftemplatesaved`,`nameofrow`,`templateid`,`orderui`, `orderuisaved`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`,`wp_woo_compareprint_template_names_temp`  where `wp_woo_compareprint_template_names_temp`.id=:workspaceID and `wp_woo_compareprint_rowtemplate_temp`.templateid=`wp_woo_compareprint_template_names_temp`.id and orderui >= :orderui and orderui > 0 order by orderui desc');
        $addheadingbelowloop2stmt = $sqlconnec->prepare('SELECT `nameofrow`,`templateid`,`orderui`, `orderuisaved`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`  where `wp_woo_compareprint_rowtemplate_temp`.templateid=:workspaceID and orderui >= :orderui and orderui > 0 order by orderui desc');

            $addheadingbelowloop2stmt->bindParam(':workspaceID',$workspaceID,PDO::PARAM_INT);
            $addheadingbelowloop2stmt->bindParam(':orderui',$orderui,PDO::PARAM_INT);
        
            $addheadingbelowloop2stmt->execute();
            while($addheadingbelowcursorloop2 = $addheadingbelowloop2stmt->fetch(PDO::FETCH_ASSOC)) { 
                //$chosenCategoryIdRowsCount++; 
                $templateNameOfRow=$addheadingbelowcursorloop2['nameofrow'];
                $templateid=$addheadingbelowcursorloop2['templateid'];
                $templateOrderUI=$addheadingbelowcursorloop2['orderui'];
                $templateOrderUIsaved=$addheadingbelowcursorloop2['orderuisaved'];
                $templateType=$addheadingbelowcursorloop2['templatetype'];
                $templateParent=$addheadingbelowcursorloop2['parent'];
                $templateTypeExpanded=$addheadingbelowcursorloop2['templatetypeexpanded'];
                $templateProductType=$addheadingbelowcursorloop2['producttype'];
                $templateProductTypeExpanded=$addheadingbelowcursorloop2['producttypeexpanded'];
        
            if($templateParent > $orderui){
                if(($templateOrderUI-$orderui)>=0){
        
                
                $templateParentNew =$templateParent + 2;
                $templateOrderUINew = $templateOrderUI + 2;
            //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
            $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=? and `orderui`=? ';
            $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);
        
            foreach($productsSelected as $productsindividual){
        $sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=? ';
        $sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);
            }
            }           
        else {
            ;
        }
           
            
        } else if($templateParent <= $orderui){
            if(($templateOrderUI-$orderui)==1){
    
            
                $templateParentNew =$templateParent;
                $templateOrderUINew = $templateOrderUI + 2;
            //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
            $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=?  and orderui=?';
            $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);
        
            foreach($productsSelected as $productsindividual){
        $sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=?  ';
        $sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);
            }
            }    else if(($templateOrderUI-$orderui)>0){
                $templateParentNew =$templateParent;
                $templateOrderUINew = $templateOrderUI + 2;
            //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
            $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=? and `orderui`=?';
            $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);
        
            foreach($productsSelected as $productsindividual){
        $sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=? ';
        $sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);
        
            }
        
        }else {
    
        }
        
        }
        if($templateOrderUI == $orderuiNextheading){
            $templateOrderUINew = $orderuiNextheading;
            $nameofInsertedtext = 'new heading inserted';
            //Issue insert for new row $templateOrderUI and set parent as $templateParent
            $sqlinsertrowtemplateworkspace='INSERT INTO `wp_woo_compareprint_rowtemplate_temp`( `nameofrow`, `templateid`, `orderui`, `orderuisaved`,`templatetype`, `parent`) VALUES (?,?,?,?,?,?)';
            $sqlconnec->prepare($sqlinsertrowtemplateworkspace)->execute([$nameofInsertedtext,$templateid,$templateOrderUINew+1,0,'heading',$parentOfHeading]);

            $nameofInsertedtext = 'new text inserted';
            $sqlinsertrowtemplateworkspace='INSERT INTO `wp_woo_compareprint_rowtemplate_temp`( `nameofrow`, `templateid`, `orderui`, `orderuisaved`,`templatetype`, `parent`) VALUES (?,?,?,?,?,?)';
            $sqlconnec->prepare($sqlinsertrowtemplateworkspace)->execute([$nameofInsertedtext,$templateid,$templateOrderUINew+2,0,'text',$templateOrderUINew+1]);

            /*** 
            foreach($productsSelected as $productsindividual){
        $sqlinsertproductfromworkspace='INSERT INTO `wp_woo_compareprint_products_temp`( `templateid`, `productid`, `orderui`,`orderuisaved`, `ordervalue`) VALUES (?,?,?,?,?)';
        $sqlconnec->prepare($sqlinsertproductfromworkspace)->execute([$templateid,$productsindividual,$templateOrderUINew,0,'']);

    }
    ***/
        }

        } 
                     
    
    
        }else {
            //wont come here
        }


    }

  /*****
  * Add heading at same level event
  *
  *
  */


  function addheadingatsamelevel($orderui){


    global $workspaceID;
    global $productsSelected;
    global $sqlconnec;

    //setcookie("woo_template_changed","yes",time() + (86400 * 30)); // 86400 = 1 day
    $orderuiCurrent=$orderui;
    $orderuiCurrentParent=get_parent_curr_elementnew($orderuiCurrent);
    $orderuiNextheading=get_next_headingnew($orderuiCurrent);
    $orderuiNextheadingParent=get_parent_curr_elementnew($orderuiNextheading);
    

    $templateTypeOfSelected = get_type_curr_element($orderui);
    if($templateTypeOfSelected=='text'){
        $parentOfHeading = get_parent_curr_element($orderui);

    } else if($templateTypeOfSelected=='heading'){
        $parentOfHeading = $orderuiCurrentParent;

    } else {
        ;
    }


    if($orderuiNextheading!=null){
        $orderui=$orderuiNextheading-1;
    }
    else{
        //get the last element order ui.
        //increment by 1
        //add two new nodes at the end
        $orderui_last=get_the_last_element_orderui($orderui);
        //$templateOrderUINew = $orderuiNextheading-1;
        $nameofInsertedtext = 'new heading inserted';
        //Issue insert for new row $templateOrderUI and set parent as $templateParent
        //$sqlconnec=dbconnection();
        $sqlinsertrowtemplateworkspace='INSERT INTO `wp_woo_compareprint_rowtemplate_temp`( `nameofrow`, `templateid`, `orderui`, `orderuisaved`,`templatetype`, `parent`) VALUES (?,?,?,?,?,?)';
        $sqlconnec->prepare($sqlinsertrowtemplateworkspace)->execute([$nameofInsertedtext,$workspaceID,$orderui_last+1,0,'heading',$parentOfHeading]);

        $nameofInsertedtext = 'new text inserted';
        $sqlinsertrowtemplateworkspace='INSERT INTO `wp_woo_compareprint_rowtemplate_temp`( `nameofrow`, `templateid`, `orderui`, `orderuisaved`,`templatetype`, `parent`) VALUES (?,?,?,?,?,?)';
        $sqlconnec->prepare($sqlinsertrowtemplateworkspace)->execute([$nameofInsertedtext,$workspaceID,$orderui_last+2,0,'text',$orderui_last+1]);

        return;
    }

    

        if(($orderuiNextheading != null)&&($orderuiNextheadingParent>$orderuiCurrentParent)){
            // if next heading node parent is greater than current heading node parent
            //add new heading node with current node as parent. increment all orderui by 1.
        //$sqlconnec = dbconnection();
//        $addheadingbelowloop1stmt = $sqlconnec->prepare('SELECT `categoryid`,`templatename`,`iftemplatesaved`,`nameofrow`,`templateid`,`orderui`, `orderuisaved`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`,`wp_woo_compareprint_template_names_temp`  where `wp_woo_compareprint_template_names_temp`.id=:workspaceID and `wp_woo_compareprint_rowtemplate_temp`.templateid=`wp_woo_compareprint_template_names_temp`.id and orderui >= :orderui and orderui > 0 order by orderui desc');
$addheadingbelowloop1stmt = $sqlconnec->prepare('SELECT `nameofrow`,`templateid`,`orderui`, `orderuisaved`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`  where `wp_woo_compareprint_rowtemplate_temp`.templateid=:workspaceID and orderui >= :orderui and orderui > 0 order by orderui desc');
        $addheadingbelowloop1stmt->bindParam(':workspaceID',$workspaceID,PDO::PARAM_INT);
        $addheadingbelowloop1stmt->bindParam(':orderui',$orderui,PDO::PARAM_INT);
    
        $addheadingbelowloop1stmt->execute();
        while($addheadingbelowcursorloop1 = $addheadingbelowloop1stmt->fetch(PDO::FETCH_ASSOC)) { 
            //$chosenCategoryIdRowsCount++; 
            $templateNameOfRow=$addheadingbelowcursorloop1['nameofrow'];
            $templateid=$addheadingbelowcursorloop1['templateid'];
            $templateOrderUI=$addheadingbelowcursorloop1['orderui'];
            $templateOrderUIsaved=$addheadingbelowcursorloop1['orderuisaved'];
            $templateType=$addheadingbelowcursorloop1['templatetype'];
            $templateParent=$addheadingbelowcursorloop1['parent'];
            $templateTypeExpanded=$addheadingbelowcursorloop1['templatetypeexpanded'];
            $templateProductType=$addheadingbelowcursorloop1['producttype'];
            $templateProductTypeExpanded=$addheadingbelowcursorloop1['producttypeexpanded'];
    
            if($templateOrderUI == $orderui){
                $templateOrderUINew = $orderui+1;
                $nameofInsertedtext = 'new heading inserted';
                $templateParentNew=$orderui;
                //Issue insert for new row $templateOrderUI and set parent as $templateParent
                $sqlinsertrowtemplateworkspace='INSERT INTO `wp_woo_compareprint_rowtemplate_temp`( `nameofrow`, `templateid`, `orderui`, `orderuisaved`,`templatetype`, `parent`) VALUES (?,?,?,?,?,?)';
                $sqlconnec->prepare($sqlinsertrowtemplateworkspace)->execute([$nameofInsertedtext,$templateid,$templateOrderUINew,0,'heading',$parentOfHeading]);

                $nameofInsertedtext = 'new text inserted';
                $sqlinsertrowtemplateworkspace='INSERT INTO `wp_woo_compareprint_rowtemplate_temp`( `nameofrow`, `templateid`, `orderui`, `orderuisaved`,`templatetype`, `parent`) VALUES (?,?,?,?,?,?)';
                $sqlconnec->prepare($sqlinsertrowtemplateworkspace)->execute([$nameofInsertedtext,$templateid,$templateOrderUINew+1,0,'text',$templateOrderUINew]);
    

                /*** 
                foreach($productsSelected as $productsindividual){
            $sqlinsertproductfromworkspace='INSERT INTO `wp_woo_compareprint_products_temp`( `templateid`, `productid`, `orderui`,`orderuisaved`, `ordervalue`) VALUES (?,?,?,?,?)';
            $sqlconnec->prepare($sqlinsertproductfromworkspace)->execute([$templateid,$productsindividual,$templateOrderUINew,0,'']);
    
        }
        ***/
            }
        if($templateParent > $orderui){
            if(($templateOrderUI-$orderui)>=1){
    
            
            $templateParentNew =$templateParent+2;
            $templateOrderUINew = $templateOrderUI + 2;
        //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
        $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=? and `orderui`=? ';
        $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);
    
        foreach($productsSelected as $productsindividual){
    $sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=?  ';
    $sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);
        }
        }           
    else {
        ;
    }
       
        
    } else if($templateParent <= $orderui){
        if(($templateOrderUI-$orderui)==1){

        
            $templateParentNew =$templateParent;
            $templateOrderUINew = $templateOrderUI + 2;
        //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
        $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=?  and orderui=?';
        $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);
    
        foreach($productsSelected as $productsindividual){
    $sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=?  ';
    $sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);
        }
        }    else if(($templateOrderUI-$orderui)>1){
            $templateParentNew =$templateParent;
            $templateOrderUINew = $templateOrderUI + 2;
        //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
        $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=? and `orderui`=?';
        $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);
    
        foreach($productsSelected as $productsindividual){
    $sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=? ';
    $sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);
    
        }
    
    }else {

    }
    
    }

    } 
    
    }else if(($orderuiNextheading == null)||($orderuiNextheadingParent<$orderuiCurrentParent) || ($orderuiNextheadingParent==$orderuiCurrentParent)){
            // if next heading node parent is same as current heading node parent
            // add new heading node at next heading node with current heading node parent as parent. increment all orderui by 1.
            //$sqlconnec = dbconnection();
//            $addheadingbelowloop2stmt = $sqlconnec->prepare('SELECT `categoryid`,`templatename`,`iftemplatesaved`,`nameofrow`,`templateid`,`orderui`, `orderuisaved`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`,`wp_woo_compareprint_template_names_temp`  where `wp_woo_compareprint_template_names_temp`.id=:workspaceID and `wp_woo_compareprint_rowtemplate_temp`.templateid=`wp_woo_compareprint_template_names_temp`.id and orderui >= :orderui and orderui > 0 order by orderui desc');
        $addheadingbelowloop2stmt = $sqlconnec->prepare('SELECT `nameofrow`,`templateid`,`orderui`, `orderuisaved`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`  where `wp_woo_compareprint_rowtemplate_temp`.templateid=:workspaceID and orderui >= :orderui and orderui > 0 order by orderui desc');

            $addheadingbelowloop2stmt->bindParam(':workspaceID',$workspaceID,PDO::PARAM_INT);
            $addheadingbelowloop2stmt->bindParam(':orderui',$orderui,PDO::PARAM_INT);
        
            $addheadingbelowloop2stmt->execute();
            while($addheadingbelowcursorloop2 = $addheadingbelowloop2stmt->fetch(PDO::FETCH_ASSOC)) { 
                //$chosenCategoryIdRowsCount++; 
                $templateNameOfRow=$addheadingbelowcursorloop2['nameofrow'];
                $templateid=$addheadingbelowcursorloop2['templateid'];
                $templateOrderUI=$addheadingbelowcursorloop2['orderui'];
                $templateOrderUIsaved=$addheadingbelowcursorloop2['orderuisaved'];
                $templateType=$addheadingbelowcursorloop2['templatetype'];
                $templateParent=$addheadingbelowcursorloop2['parent'];
                $templateTypeExpanded=$addheadingbelowcursorloop2['templatetypeexpanded'];
                $templateProductType=$addheadingbelowcursorloop2['producttype'];
                $templateProductTypeExpanded=$addheadingbelowcursorloop2['producttypeexpanded'];
        
            if($templateParent > $orderui){
                if(($templateOrderUI-$orderui)>=0){
        
                
                $templateParentNew =$templateParent + 2;
                $templateOrderUINew = $templateOrderUI + 2;
            //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
            $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=? and `orderui`=? ';
            $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);
        
            foreach($productsSelected as $productsindividual){
        $sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=? ';
        $sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);
            }
            }           
        else {
            ;
        }
           
            
        } else if($templateParent <= $orderui){
            if(($templateOrderUI-$orderui)==1){
    
            
                $templateParentNew =$templateParent;
                $templateOrderUINew = $templateOrderUI + 2;
            //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
            $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=?  and orderui=?';
            $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);
        
            foreach($productsSelected as $productsindividual){
        $sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=?  ';
        $sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);
            }
            }    else if(($templateOrderUI-$orderui)>0){
                $templateParentNew =$templateParent;
                $templateOrderUINew = $templateOrderUI + 2;
            //Issue update for $templateOrderUI and set as $templateOrderUINew and $templateParent = $templateParentNew
            $sqlupdaterowtemplateworkspace='UPDATE `wp_woo_compareprint_rowtemplate_temp` SET `orderui`=?,`parent`=? WHERE `templateid`=? and `orderui`=?';
            $sqlconnec->prepare($sqlupdaterowtemplateworkspace)->execute([$templateOrderUINew,$templateParentNew,$templateid,$templateOrderUI]);
        
            foreach($productsSelected as $productsindividual){
        $sqlupdateproductfromworkspace='update `wp_woo_compareprint_products_temp` set `orderui`=? WHERE  `templateid`=? and `productid`=? and `orderui`=? ';
        $sqlconnec->prepare($sqlupdateproductfromworkspace)->execute([$templateOrderUINew,$templateid,$productsindividual,$templateOrderUI]);
        
            }
        
        }else {
    
        }
        
        }
        if($templateOrderUI == $orderuiNextheading-1){
            $templateOrderUINew = $orderuiNextheading-1;
            $nameofInsertedtext = 'new heading inserted';
            //Issue insert for new row $templateOrderUI and set parent as $templateParent
            $sqlinsertrowtemplateworkspace='INSERT INTO `wp_woo_compareprint_rowtemplate_temp`( `nameofrow`, `templateid`, `orderui`, `orderuisaved`,`templatetype`, `parent`) VALUES (?,?,?,?,?,?)';
            $sqlconnec->prepare($sqlinsertrowtemplateworkspace)->execute([$nameofInsertedtext,$templateid,$templateOrderUINew+1,0,'heading',$parentOfHeading]);

            $nameofInsertedtext = 'new text inserted';
            $sqlinsertrowtemplateworkspace='INSERT INTO `wp_woo_compareprint_rowtemplate_temp`( `nameofrow`, `templateid`, `orderui`, `orderuisaved`,`templatetype`, `parent`) VALUES (?,?,?,?,?,?)';
            $sqlconnec->prepare($sqlinsertrowtemplateworkspace)->execute([$nameofInsertedtext,$templateid,$templateOrderUINew+2,0,'text',$templateOrderUINew+1]);

            /*** 
            foreach($productsSelected as $productsindividual){
        $sqlinsertproductfromworkspace='INSERT INTO `wp_woo_compareprint_products_temp`( `templateid`, `productid`, `orderui`,`orderuisaved`, `ordervalue`) VALUES (?,?,?,?,?)';
        $sqlconnec->prepare($sqlinsertproductfromworkspace)->execute([$templateid,$productsindividual,$templateOrderUINew,0,'']);

    }
    ***/
        }

        } 
                     
    
    
        }else {
            //wont come here
        }


    }


    function get_next_headingnew($orderui){
        //$colnum = 1;
        global $workspaceID;
        global $sqlconnec;

        $sqlconnecgetnextheading=$sqlconnec;
        //$sqlconnecgetnextheading = dbconnection();
        //$nextheadingstmt = $sqlconnec->prepare('SELECT `categoryid`,`templatename`,`iftemplatesaved`,`nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`,`wp_woo_compareprint_template_names_temp`  where `wp_woo_compareprint_template_names_temp`.id=:workspaceID and `wp_woo_compareprint_rowtemplate_temp`.templateid=`wp_woo_compareprint_template_names_temp`.id and orderui > :orderui and orderui > 0  order by orderui');
        $nextheadingstmt = $sqlconnecgetnextheading->prepare('SELECT `nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`  where `wp_woo_compareprint_rowtemplate_temp`.templateid=:workspaceID and orderui > :orderui and orderui > 0  order by orderui asc');
    
        $nextheadingstmt->bindParam(':workspaceID',$workspaceID,PDO::PARAM_INT);
        $nextheadingstmt->bindParam(':orderui',$orderui,PDO::PARAM_INT);
    
        $nextheadingstmt->execute();
        
        while($nextheadingcursor = $nextheadingstmt->fetch(PDO::FETCH_ASSOC)) { 
            //$chosenCategoryIdRowsCount++; 
            $templateNameOfRow=$nextheadingcursor['nameofrow'];
            $templateid=$nextheadingcursor['templateid'];
            $templateOrderUI=$nextheadingcursor['orderui'];
            $templateType=$nextheadingcursor['templatetype'];
            $templateParent=$nextheadingcursor['parent'];
            $templateTypeExpanded=$nextheadingcursor['templatetypeexpanded'];
            $templateProductType=$nextheadingcursor['producttype'];
            $templateProductTypeExpanded=$nextheadingcursor['producttypeexpanded'];
            if($templateParent<$orderui){
                if($templateType=='heading'){
                    return $templateOrderUI;
                }
        
            }
        }    
    return null;
    }
    
    

    function get_parent_curr_elementnew($orderui){
        //$colnum = 1;
        global $workspaceID;
        global $sqlconnec;
        $sqlconnecgetparent=$sqlconnec;
        //$sqlconnecgetparent = dbconnection();
        $currelementparentstmt = $sqlconnecgetparent->prepare('SELECT `categoryid`,`templatename`,`iftemplatesaved`,`nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`,`wp_woo_compareprint_template_names_temp`  where `wp_woo_compareprint_rowtemplate_temp`.templateid=:workspaceID and orderui = :orderui and orderui > 0  order by orderui desc
        ');
        $currelementparentstmt->bindParam(':workspaceID',$workspaceID,PDO::PARAM_INT);
        $currelementparentstmt->bindParam(':orderui',$orderui,PDO::PARAM_INT);
    
        $currelementparentstmt->execute();
        
        while($currelementparentcursor = $currelementparentstmt->fetch(PDO::FETCH_ASSOC)) { 
            //$chosenCategoryIdRowsCount++; 
            $templateNameOfRow=$currelementparentcursor['nameofrow'];
            $templateid=$currelementparentcursor['templateid'];
            $templateOrderUI=$currelementparentcursor['orderui'];
            $templateType=$currelementparentcursor['templatetype'];
            $templateParent=$currelementparentcursor['parent'];
            $templateTypeExpanded=$currelementparentcursor['templatetypeexpanded'];
            $templateProductType=$currelementparentcursor['producttype'];
            $templateProductTypeExpanded=$currelementparentcursor['producttypeexpanded'];
         
            return $templateParent;
        }    
        return null;
    
    }
    
    function get_the_last_element_orderui($orderui){
    
        global $workspaceID;
        global $sqlconnec;
        $sqlconnecgetorderuimax = $sqlconnec;
        //$sqlconnecgetorderuimax = dbconnection();
    
    
        $sthprodorderuimax = $sqlconnecgetorderuimax->prepare('SELECT max(`orderui`) as maxorderui  FROM `wp_woo_compareprint_rowtemplate_temp` where `wp_woo_compareprint_rowtemplate_temp`.templateid=:workspaceID   ');
    //$sthprodmax->bindParam(':categoryIdmax',$randomlyChosenCategoryId,PDO::PARAM_INT);
        $sthprodorderuimax->bindParam(':workspaceID',$workspaceID,PDO::PARAM_INT);
        $sthprodorderuimax->execute();
    
    while($rowmaxorderui = $sthprodorderuimax->fetch(PDO::FETCH_ASSOC))  {
        $maxorderui=$rowmaxorderui['maxorderui'];
        return $maxorderui;
    }
    
    }
    




  /*****
  * Add node below event
  *
  *
  */

   /*****
  * Add text above event
  *
  *
  */

   /*****
  * Add text below event
  *
  *
  */

   /*****
  * Add Node at same level event 
  * search for next node with same parent. if found add newnodename between the nodes with same parent.
  *if not found add node after parentui changes from current level parent.
  *if last node reached, add node at the end.
  */

   /*****
  * Add Heading at same level event
  *
  *
  */

   /*****
  * save values
  * based on query string update the workspace and finally push the workspace to main tables.
  *
  */
function save_values(){
    /****
     * inputs: workspaceid,categoryid,ifcategoryidexists
     */
    global $workspaceID;
    global $productsSelected;
    global $chosenCategoryId;
    global $chosenCategoryIdExists;
    global $sqlconnec;

    //setcookie("woo_template_changed","no",time() + (86400 * 30)); // 86400 = 1 day

    //$sqlconnec=dbconnection();
    $templatenamecategoryid='categoryid'.$chosenCategoryId.'template';
     //if category id does not exist
     //insert into template_names values for categoryid and ifcategoryidexists as true
     //get max(id) from template_names and store it as templateId.
    update_product_values();
    clear_stored_values();     
     //INSERT INTO `wp_woo_compareprint_template_names`(`id`, `categoryid`, `templatename`, `iftemplatesaved`) VALUES ([value-1],[value-2],[value-3],[value-4])
     $sqlinsertrowtemplatenamesdb='INSERT INTO `wp_woo_compareprint_template_names`(`id`, `categoryid`, `templatename`, `iftemplatesaved`) VALUES (?,?,?,?)';
     $sqlconnec->prepare($sqlinsertrowtemplatenamesdb)->execute([$chosenCategoryId,$chosenCategoryId,$templatenamecategoryid,'yes']);

     $insertedtemplatemax = $sqlconnec->prepare('SELECT max(`id`) as max_ID FROM `wp_woo_compareprint_template_names`  where categoryid=:categoryIdmax 
     ');
 $insertedtemplatemax->bindParam(':categoryIdmax',$chosenCategoryId,PDO::PARAM_INT);
 $insertedtemplatemax->execute();

 while($rowmax = $insertedtemplatemax->fetch(PDO::FETCH_ASSOC))  {
     $maxID=$rowmax['max_ID'];
     $insertedtemplatemaxid=$maxID;
     //echo '<input id="workspaceid" name="workspaceid" type="hidden" value='.$maxID.'>';

 }


     //copy rowtemplate_temp and products_temp table into rowtemplate and products table. 

    
    //delete from rowtemplate where templateid is obtained above.
    //cursor through rowtemplate_temp and replace workspaceid with templateid obtained above and insert.

    //$savevaluesnewstmt = $sqlconnec->prepare('SELECT `categoryid`,`templatename`,`iftemplatesaved`,`nameofrow`,`templateid`,`orderui`, `orderuisaved`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`,`wp_woo_compareprint_template_names_temp`  where `wp_woo_compareprint_template_names_temp`.id=:workspaceID and `wp_woo_compareprint_rowtemplate_temp`.templateid=`wp_woo_compareprint_template_names_temp`.id  and orderui > 0 order by orderui');

    $savevaluesnewstmt = $sqlconnec->prepare('SELECT `nameofrow`,`templateid`,`orderui`, `orderuisaved`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp` where `wp_woo_compareprint_rowtemplate_temp`.templateid=:workspaceID and orderui > 0 order by orderui');


    $savevaluesnewstmt->bindParam(':workspaceID',$workspaceID,PDO::PARAM_INT);
    
    $savevaluesnewstmt->execute();
    
    while($savevaluesnewcursor = $savevaluesnewstmt->fetch(PDO::FETCH_ASSOC)) { 
        //$chosenCategoryIdRowsCount++; 
        $templateNameOfRow=$savevaluesnewcursor['nameofrow'];
        $templateid=$savevaluesnewcursor['templateid'];
        //$templateid=$maxID;
        $templateOrderUI=$savevaluesnewcursor['orderui'];
        $templateOrderUIsaved=$savevaluesnewcursor['orderuisaved'];
        $templateType=$savevaluesnewcursor['templatetype'];
        $templateParent=$savevaluesnewcursor['parent'];
        $templateTypeExpanded=$savevaluesnewcursor['templatetypeexpanded'];
        $templateProductType=$savevaluesnewcursor['producttype'];
        $templateProductTypeExpanded=$savevaluesnewcursor['producttypeexpanded'];

            $sqlinsertrowtemplateworkspace='INSERT INTO `wp_woo_compareprint_rowtemplate`( `nameofrow`, `templateid`, `orderui`,`templatetype`, `parent`) VALUES (?,?,?,?,?)';
            $sqlconnec->prepare($sqlinsertrowtemplateworkspace)->execute([$templateNameOfRow,$insertedtemplatemaxid,$templateOrderUI,$templateType,$templateParent]);


    }
    //delete from producttemplate where templateid is obtained above.
    //cursor through producttemplate_temp and replace workspaceid with templateid obtained above and insert into producttemplate.

    if($productsSelected!=null) {
        foreach($productsSelected as $productidarrayelement){
        
            $savevaluesprodvalues = $sqlconnec->prepare('SELECT `wp_woo_compareprint_products_temp`.`id` as id, `templateid`, `productid`, `orderui`, `ordervalue` FROM `wp_woo_compareprint_products_temp`  where `wp_woo_compareprint_products_temp`.templateid=:templateid and `wp_woo_compareprint_products_temp`.productid=:productschosenindividual'); 
        $savevaluesprodvalues->bindParam(':templateid',$workspaceID,PDO::PARAM_INT);
        $savevaluesprodvalues->bindParam(':productschosenindividual',$productidarrayelement,PDO::PARAM_INT);
    
        $savevaluesprodvalues->execute();
    
        while($productvaluescolnum = $savevaluesprodvalues->fetch(PDO::FETCH_ASSOC)) {
            
            //$templateidtemp3=$templateid;
            $productidtemp3=$productidarrayelement;
            $templateOrderUItemp3=$productvaluescolnum['orderui'];
            $templateordervaluetemp3=$productvaluescolnum['ordervalue'];
            //$stringNameOfRow='inputtextcolnum'.$colnum.'rownum'.$templateOrderUItemp3;
            //$updatedNameOfRow = $_GET[$stringNameOfRow];
            $updatedNameOfRow=$templateOrderUItemp3;
            
            if($templateordervaluetemp3==null){
                $templateordervaluetemp3='enter value';
            }
        //Issue the SQL Update Statement to product_temp here with $updatedNameOfRow
        //If $updatedNameOfRow == 'enter value' || $updatedNameOfRow =='' || $updatedNameOfRow == null
        // do not update
        if (($updatedNameOfRow == 'enter value') || ($updatedNameOfRow =='') || ($updatedNameOfRow == null)) {
            ;
        } else {

            $sqlinsertproductfromworkspace='INSERT INTO `wp_woo_compareprint_products`( `templateid`, `productid`, `orderui`, `ordervalue`) VALUES (?,?,?,?)';
            $sqlconnec->prepare($sqlinsertproductfromworkspace)->execute([$insertedtemplatemaxid,$productidarrayelement,$templateOrderUItemp3,$templateordervaluetemp3]);
    
        /**** 
         * 
            $sqlupdateproductworkspace='UPDATE `wp_woo_compareprint_products_temp` SET `ordervalue`=? WHERE `templateid`=? and `productid`=? and `orderui`=?';
            $sqlconnec->prepare($sqlupdateproductworkspace)->execute([$updatedNameOfRow,$templateid,$productidarrayelement,$templateOrderUItemp3]);
         ***/   
        }
    
           // $product_values_string .= inputtextboxforproductvalue($productidarrayelement,$templateOrderUItemp3,$colnum,$templateordervaluetemp3);   
    
        }
    
    }
    clear_stored_workspace_values();            
    get_previous_workspace();
    }
    

    //ifcategoryidexists is true.

    //get templateid from templatenames for category id.


    //delete from rowtemplate where templateid is obtained above.
    //cursor through rowtemplate_temp and replace workspaceid with templateid obtained above and insert.

    //delete from producttemplate where templateid is obtained above.
    //cursor through producttemplate_temp and replace workspaceid with templateid obtained above and insert into producttemplate.


    }

function update_product_values(){

    //update all the product values in db

    //find all the products belonging to category and update based on new orderui

    global $productsSelected;
    global $chosenCategoryId;
    global $workspaceID;
    global $sqlconnec;

    $chosenCategoryIdarray[] = $chosenCategoryId;
    /***** 
    $terms = wp_get_post_terms( $post->ID, 'product_cat' );
foreach ( $terms as $term ) $cats_array[] = $term->term_id;
$query_args = array( 'post__not_in' => array( $post->ID ), 'posts_per_page' => 5, 'no_found_rows' => 1, 'post_status' => 'publish', 'post_type' => 'product', 'tax_query' => array(
array(
'taxonomy' => 'product_cat',
'field' => 'id',
'terms' => $cats_array
)));



*****/

    $args = array( 'posts_per_page' => -1,'post_type' => 'product', 'tax_query' => array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $chosenCategoryIdarray,  'operator' => 'IN', 'include_children' => false )) ;
    $allproducts=get_posts($args); 
    if ( ! defined('ABSPATH') ) {
        /** Set up WordPress environment */
        require_once( dirname( __FILE__ ) . '/wp-load.php' );
    }
   // $allproducts = new WP_Query($args);


    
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
    
    $productneedstobeupdated='true';
    foreach($productsQualified as $productofcategory){

        foreach($productsSelected as $productindividual){
            if($productofcategory == $productindividual){
                $productneedstobeupdated='false';
            }
        }
        if($productneedstobeupdated =='true'){
            $productsnotloadedfromproductstable[]=$productofcategory;
        }
        $productneedstobeupdated='true';
    }
    //$sqlconnec = dbconnection();
    $connec =$sqlconnec;

    //$tempproductstablecreation = $sqlconnec->prepare('creaTE TEMPORARY TABLE temp_products_tbl SELECT * FROM wp_woo_compareprint_products LIMIT 0');
    //$tempproductstablecreation->execute();
    
    //make a cursor to get orderui values from wp_woo_compareprint_rowtemplate. add to list of orderui

    $oldorderuivaluesrowtemplate = $sqlconnec->prepare('SELECT `nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate`,`wp_woo_compareprint_template_names`  where categoryid=:categoryIdtemp2 and `wp_woo_compareprint_rowtemplate`.templateid=`wp_woo_compareprint_template_names`.id  and orderui >0 order by orderui 
    ');

        $oldorderuivaluesrowtemplate->bindParam(':categoryIdtemp2',$chosenCategoryId,PDO::PARAM_INT);
        $oldorderuivaluesrowtemplate->execute();
        while($oldorderuivaluescursor = $oldorderuivaluesrowtemplate->fetch(PDO::FETCH_ASSOC))  {
            
            $oldorderuivalue=$oldorderuivaluescursor['orderui'];
            $oldorderuivalueslist[]=$oldorderuivalue;
        }

    // 1 2 3 4 5 6    
    // if cookie value is set in addtextbelow, addheadingbelow, deletecurrentnode.
    foreach($oldorderuivalueslist as $oldorderuivaluesindividual){
        
        foreach($productsnotloadedfromproductstable as $productsnotloadedfromproductstableindividual){
            $orderuiiteration=0;

            // 6 7 8 9 10 11 12 13 14 15
            $savevaluesprodvaluestemp = $sqlconnec->prepare('SELECT `wp_woo_compareprint_products`.`id` as id, `templateid`, `productid`, `orderui`, `ordervalue` FROM `wp_woo_compareprint_products`,`wp_woo_compareprint_template_names`  where  `wp_woo_compareprint_products`.templateid=`wp_woo_compareprint_template_names`.id and 
            `wp_woo_compareprint_template_names`.categoryid=:categoryIdtemp2 and
            `wp_woo_compareprint_products`.productid=:productschosenindividual and `wp_woo_compareprint_products`.orderui=:orderuivalueindividual'); 
            $savevaluesprodvaluestemp->bindParam(':categoryIdtemp2',$chosenCategoryId,PDO::PARAM_INT);
            //$savevaluesprodvaluestemp->bindParam(':templateid',$workspaceID,PDO::PARAM_INT);
            $savevaluesprodvaluestemp->bindParam(':productschosenindividual',$productsnotloadedfromproductstableindividual,PDO::PARAM_INT);
            $savevaluesprodvaluestemp->bindParam(':orderuivalueindividual',$oldorderuivaluesindividual,PDO::PARAM_INT);
            $savevaluesprodvaluestemp->execute();
            // 1 6 1 7 1 8 1 9 1 10 1 11
            // 2 6 2 7 2 8 2 9
            // 3 6 3 7 3 8 3 9
            if($productsnotloadedfromproductstableindividual=='1123'){
                if($oldorderuivaluesindividual=='11'){
                    $testvar1=1;
                }
            }

            if($productsnotloadedfromproductstableindividual=='1039'){
                if($oldorderuivaluesindividual=='11'){
                    $testvar1=1;
                }
            }


            while($productvaluesfortemp = $savevaluesprodvaluestemp->fetch(PDO::FETCH_ASSOC)) {
                
                //$templateidtemp3=$templateid;
                $productidvalueforproducttemp=$productvaluesfortemp['productid'];
                $orderuivalueforproducttemp=$productvaluesfortemp['orderui'];
                $ordervalueforproducttemp=$productvaluesfortemp['ordervalue'];
                $templateidforproducttemp=$productvaluesfortemp['templateid'];

                if($orderuiiteration==0){
                $neworderui= getcorrespondingneworderui($workspaceID,$chosenCategoryId,$orderuivalueforproducttemp);
                }
                $sqlinsertproductintempproductstbl='INSERT INTO `wp_woo_compareprint_products_temp_bkup`( `templateid`, `productid`, `orderui`, `ordervalue`) VALUES (?,?,?,?)';
                $sqlconnec->prepare($sqlinsertproductintempproductstbl)->execute([$templateidforproducttemp,$productidvalueforproducttemp,$neworderui,$ordervalueforproducttemp]);
    
                $orderuiiteration++;
    
            }
        }   
    
    }    

//delete values from products table for $chosenCategoryId,$productsnotloadedfromproductstable
//$sqlconnec = dbconnection();
$categorytemplateid = $sqlconnec->prepare('SELECT `id` FROM `wp_woo_compareprint_template_names`  where categoryid=:categoryId
');
$categorytemplateid->bindParam(':categoryId',$chosenCategoryId,PDO::PARAM_INT);
$categorytemplateid->execute();

while($rowcategorytemplateid = $categorytemplateid->fetch(PDO::FETCH_ASSOC))  {
$categorytemplateidtobedeleted=$rowcategorytemplateid['id'];
$templateIdtobedeleted=$categorytemplateidtobedeleted;
//echo '<input id="workspaceid" name="workspaceid" type="hidden" value='.$maxID.'>';

}

foreach($productsnotloadedfromproductstable as $productsnotloadedfromproductstableindividual){
    $sqldeleteproductdb='DELETE FROM `wp_woo_compareprint_products` WHERE `templateid`=? and `productid`=?';
    $sqlconnec->prepare($sqldeleteproductdb)->execute([$templateIdtobedeleted,$productsnotloadedfromproductstableindividual]);

}


//insert values from temp_products_tbl into products table.
//
$newinsertproductstable = $sqlconnec->prepare('SELECT `templateid`,`productid`,`orderui`,`ordervalue` FROM  wp_woo_compareprint_products_temp_bkup');
$newinsertproductstable->execute();

while($newinsertproductstablecursor = $newinsertproductstable->fetch(PDO::FETCH_ASSOC))  {
//get the values from temp_products_tbl
//remove id 
//templateid, productid, orderui, ordervalue
$newtemplateid=$newinsertproductstablecursor['templateid'];
$newproductid=$newinsertproductstablecursor['productid'];
$neworderui=$newinsertproductstablecursor['orderui'];
$neworderuivalue=$newinsertproductstablecursor['ordervalue'];

//insert into products table all the values obtained
$sqlinsertproductfromworkspace='INSERT INTO `wp_woo_compareprint_products`( `templateid`, `productid`, `orderui`, `ordervalue`) VALUES (?,?,?,?)';
$sqlconnec->prepare($sqlinsertproductfromworkspace)->execute([$newtemplateid,$newproductid,$neworderui,$neworderuivalue]);

}

$deletefromtemptable = $sqlconnec->prepare('delete FROM  wp_woo_compareprint_products_temp_bkup where 1');
$deletefromtemptable->execute();


}


function getcorrespondingneworderui($workspaceID,$chosenCategoryId,$orderuivalueforproducttemp){
    //cursor through wp_woo_compareprint_rowtemplate_temp
    //return orderui for orderuisaved
    global $workspaceID;
    global $sqlconnec;
    $neworderui=1;
    $connec=$sqlconnec;
    //$connec=dbconnection();
    $getcorrespondingneworderui = $connec->prepare('SELECT `nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`  where  templateid=:workspaceID  and orderui >0 and orderuisaved=:orderuivalueforproducttemp order by orderui 
    ');

        $getcorrespondingneworderui->bindParam(':workspaceID',$workspaceID,PDO::PARAM_INT);
        $getcorrespondingneworderui->bindParam(':orderuivalueforproducttemp',$orderuivalueforproducttemp,PDO::PARAM_INT);

        $getcorrespondingneworderui->execute();
        while($getcorrespondingneworderuicursor = $getcorrespondingneworderui->fetch(PDO::FETCH_ASSOC))  {
            //add all the termids and name in an array
            //echo "<option value=".$row['wp_term_taxonomy.termid'].">".$row['name']."</option>";         
            $templateneworderui=$getcorrespondingneworderuicursor['orderui'];
            return $templateneworderui;
        }
//    return $neworderui;

}

function clear_stored_values(){
    global $workspaceID;
    global $productsSelected;
    global $chosenCategoryId;
    global $chosenCategoryIdExists;
    global $sqlconnec;
    //$sqlconnec = dbconnection();
    $categorytemplateid = $sqlconnec->prepare('SELECT `id` FROM `wp_woo_compareprint_template_names`  where categoryid=:categoryId
    ');
$categorytemplateid->bindParam(':categoryId',$chosenCategoryId,PDO::PARAM_INT);
$categorytemplateid->execute();

while($rowcategorytemplateid = $categorytemplateid->fetch(PDO::FETCH_ASSOC))  {
    $categorytemplateidtobedeleted=$rowcategorytemplateid['id'];
    $templateIdtobedeleted=$categorytemplateidtobedeleted;
    //echo '<input id="workspaceid" name="workspaceid" type="hidden" value='.$maxID.'>';

}


    //DELETE FROM `wp_woo_compareprint_template_names` WHERE `categoryid`=?
    $sqldeletetemplatenamesdb='DELETE FROM `wp_woo_compareprint_template_names` WHERE `categoryid`=?';
    $sqlconnec->prepare($sqldeletetemplatenamesdb)->execute([$chosenCategoryId]);

    //DELETE FROM `wp_woo_compareprint_rowtemplate` WHERE `id`
    $sqldeleterowtemplatedb='DELETE FROM `wp_woo_compareprint_rowtemplate` WHERE `templateid`=?';
    $sqlconnec->prepare($sqldeleterowtemplatedb)->execute([$templateIdtobedeleted]);
    
    //DELETE FROM `wp_woo_compareprint_products` WHERE `templateid` and `productid
    if($productsSelected!=null) {
        foreach($productsSelected as $productidarrayelement){

    $sqldeleteproductdb='DELETE FROM `wp_woo_compareprint_products` WHERE `templateid`=? and `productid`=?';
    $sqlconnec->prepare($sqldeleteproductdb)->execute([$templateIdtobedeleted,$productidarrayelement]);

        }
    }
}

function clear_stored_workspace_values(){
    global $workspaceID;
    global $productsSelected;
    global $chosenCategoryId;
    global $chosenCategoryIdExists;
    global $sqlconnec;
    //$sqlconnec = dbconnection();

    //DELETE FROM `wp_woo_compareprint_template_names` WHERE `categoryid`=?
    $sqldeletetemplatenamesworkspace='DELETE FROM `wp_woo_compareprint_template_names_temp` WHERE `id`=?';
    $sqlconnec->prepare($sqldeletetemplatenamesworkspace)->execute([$workspaceID]);

    //DELETE FROM `wp_woo_compareprint_rowtemplate` WHERE `id`
    $sqldeleterowtemplateworkspace='DELETE FROM `wp_woo_compareprint_rowtemplate_temp` WHERE `templateid`=?';
    $sqlconnec->prepare($sqldeleterowtemplateworkspace)->execute([$workspaceID]);
    
    //DELETE FROM `wp_woo_compareprint_products` WHERE `templateid` and `productid
    
    $sqldeleteproductworkspace='DELETE FROM `wp_woo_compareprint_products_temp` WHERE `templateid`=?';
    $sqlconnec->prepare($sqldeleteproductworkspace)->execute([$workspaceID]);

    
}

function get_fresh_workspace(){
    global $workspaceID;
    global $productsSelected;
    global $chosenCategoryId;
    global $chosenCategoryIdExists;
    global $fallbackCategoryId;
    global $sqlconnec;

    /*** 
    $connectemp=dbconnection();
    $connec=$connectemp; 
    **/

    $connec=$sqlconnec;
            //for testing
        //$randomlyChosenCategoryId=30;

        $sthprod = $connec->prepare('SELECT `categoryid`,`templatename`,`iftemplatesaved`,`nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate`,`wp_woo_compareprint_template_names`  where categoryid=:categoryId and `wp_woo_compareprint_rowtemplate`.templateid=`wp_woo_compareprint_template_names`.id
        ');
        $sthprod->bindParam(':categoryId',$chosenCategoryId,PDO::PARAM_INT);
        $sthprod->execute();
        
        while($rowifexists = $sthprod->fetch(PDO::FETCH_ASSOC)) { 
            $chosenCategoryIdRowsCount++; 
            $chosenCategoryIdExists="true";
        }
            //echo '<input id="randomlychosencategoryidExists" name="randomlychosencategoryidExists" type="hidden" value='.$randomlyChosenCategoryIdExists.'>';
             
                //create a temporary table here for `wp_woo_compareprint_template_names_temp
                //insert value into temporary table and get maximum value of templateid from temporary table where categoryid = categoryid.
                
                 $connectemp=$connec;
                if($chosenCategoryIdExists=="true") {
                    $sthprodtemp1=$connectemp->prepare('SELECT `id`, `categoryid`, `templatename`, `iftemplatesaved` FROM `wp_woo_compareprint_template_names` where categoryid=:categoryIdtemp');
                    $sthprodtemp1->bindParam(':categoryIdtemp',$chosenCategoryId,PDO::PARAM_INT);
                }
                if($chosenCategoryIdExists=="false") {
                    $sthprodtemp1=$connectemp->prepare('SELECT `id`, `categoryid`, `templatename`, `iftemplatesaved` FROM `wp_woo_compareprint_template_names` where categoryid=:categoryIdtemp');
                    $sthprodtemp1->bindParam(':categoryIdtemp',$fallbackCategoryId,PDO::PARAM_INT);
                }



//    $sthprodtemp1=$connectemp->prepare('SELECT `id`, `categoryid`, `templatename`, `iftemplatesaved` FROM `wp_woo_compareprint_template_names` where categoryid=:categoryIdtemp');
//        $sthprodtemp1->bindParam(':categoryIdtemp',$chosenCategoryId,PDO::PARAM_INT);
    
        $sthprodtemp1->execute();
        while($rowtemp1 = $sthprodtemp1->fetch(PDO::FETCH_ASSOC))  {
            $categoryidtemp1=$chosenCategoryId;
            $templatenametemp1=$rowtemp1['templatename'];
            $iftemplatesavedtemp1=$rowtemp1['iftemplatesaved'];

            $data = [
                'id' => $categoryidtemp1,
                'categoryidtemp1' => $categoryidtemp1,
                'templatenametemp1' => $templatenametemp1,
                'iftemplatesavedtemp1' => $iftemplatesavedtemp1,
            ];
            $sql = " INSERT INTO `wp_woo_compareprint_template_names_temp`( `id`, `categoryid`, `templatename`, `iftemplatesaved`) VALUES (:id,:categoryidtemp1,:templatenametemp1,:iftemplatesavedtemp1)";
            $stmt = $connectemp->prepare($sql);
            $stmt->execute($data);
        }

        
        $sthprodmax = $connectemp->prepare('SELECT max(`templateid`) as max_ID FROM `wp_woo_compareprint_rowtemplate_temp` 
        ');
    //$sthprodmax->bindParam(':categoryIdmax',$chosenCategoryId,PDO::PARAM_INT);
    $sthprodmax->execute();

    while($rowmax = $sthprodmax->fetch(PDO::FETCH_ASSOC))  {
        $maxID=$rowmax['max_ID'];
        if($maxID==null){
            $workspaceID=1;
        }else 
        $workspaceID=$maxID+1;
        echo '<input id="workspaceid" name="workspaceid" type="hidden" value='.$workspaceID.'>';

    }

    $sthprodtemp2 = $connec->prepare('SELECT `nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate`,`wp_woo_compareprint_template_names`  where categoryid=:categoryIdtemp2 and `wp_woo_compareprint_rowtemplate`.templateid=`wp_woo_compareprint_template_names`.categoryid  and orderui >0 order by orderui 
    ');


if($chosenCategoryIdExists=="true") {
    $sthprodtemp2->bindParam(':categoryIdtemp2',$chosenCategoryId,PDO::PARAM_INT);
}
if($chosenCategoryIdExists=="false") {
    $categoryIdDoesnotExist=0;
    $sthprodtemp2->bindParam(':categoryIdtemp2',$categoryIdDoesnotExist,PDO::PARAM_INT);
}

        $sthprodtemp2->execute();

        while($rowtemp2 = $sthprodtemp2->fetch(PDO::FETCH_ASSOC))  {
            //add all the termids and name in an array
            //echo "<option value=".$row['wp_term_taxonomy.termid'].">".$row['name']."</option>";         
            //searchmodified
            //$categoryidtemp2=$randomlyChosenCategoryId;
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
        $stmt = $connectemp->prepare($sql);
        $stmt->execute($data);


        }             
            
        //create a temporary table here for `wp_woo_compareprint_products_temp
        //getrandomproducts here
        $productsSelected=getRandomProducts($productsChosen,$chosenCategoryId);
        $productsChosen=$productsSelected;

        if($productsChosen!=null){
            foreach($productsChosen as $productschosenindividual){
                $sthprodtemp3 = $connec->prepare('SELECT `templateid`, `productid`, `orderui`, `ordervalue` FROM `wp_woo_compareprint_products`,`wp_woo_compareprint_template_names`  where categoryid=:categoryId and `wp_woo_compareprint_products`.templateid=`wp_woo_compareprint_template_names`.id and
                `wp_woo_compareprint_products`.productid=:productschosenindividual order by orderui'); 
            $sthprodtemp3->bindParam(':categoryId',$chosenCategoryId,PDO::PARAM_INT);
            $sthprodtemp3->bindParam(':productschosenindividual',$productschosenindividual,PDO::PARAM_INT);
            //$sthprodtemp3->bindParam(':orderuiproducts',$templateOrderUItemp2,PDO::PARAM_INT);
                
            $sthprodtemp3->execute();
            while($rowtemp3 = $sthprodtemp3->fetch(PDO::FETCH_ASSOC)) {

                //$templateIDtemp3=$maxID;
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
                $stmt = $connectemp->prepare($sql);
                $stmt->execute($data);


            }

            }
        

        }

    



}

function get_previous_workspace(){
    global $workspaceID;
    global $productsSelected;
    global $chosenCategoryId;
    global $chosenCategoryIdExists;
    global $fallbackCategoryId;
    global $sqlconnec;

    /*** 
    $connectemp=dbconnection();
    $connec=$connectemp; 
    **/

    $connec=$sqlconnec;
            //for testing
        //$randomlyChosenCategoryId=30;

        $sthprod = $connec->prepare('SELECT `categoryid`,`templatename`,`iftemplatesaved`,`nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate`,`wp_woo_compareprint_template_names`  where categoryid=:categoryId and `wp_woo_compareprint_rowtemplate`.templateid=`wp_woo_compareprint_template_names`.id
        ');
        $sthprod->bindParam(':categoryId',$chosenCategoryId,PDO::PARAM_INT);
        $sthprod->execute();
        
        while($rowifexists = $sthprod->fetch(PDO::FETCH_ASSOC)) { 
            $chosenCategoryIdRowsCount++; 
            $chosenCategoryIdExists="true";
        }
            //echo '<input id="randomlychosencategoryidExists" name="randomlychosencategoryidExists" type="hidden" value='.$randomlyChosenCategoryIdExists.'>';
             
                //create a temporary table here for `wp_woo_compareprint_template_names_temp
                //insert value into temporary table and get maximum value of templateid from temporary table where categoryid = categoryid.
                
                 $connectemp=$connec;
                if($chosenCategoryIdExists=="true") {
                    $sthprodtemp1=$connectemp->prepare('SELECT `id`, `categoryid`, `templatename`, `iftemplatesaved` FROM `wp_woo_compareprint_template_names` where categoryid=:categoryIdtemp');
                    $sthprodtemp1->bindParam(':categoryIdtemp',$chosenCategoryId,PDO::PARAM_INT);
                }
                if($chosenCategoryIdExists=="false") {
                    $sthprodtemp1=$connectemp->prepare('SELECT `id`, `categoryid`, `templatename`, `iftemplatesaved` FROM `wp_woo_compareprint_template_names` where categoryid=:categoryIdtemp');
                    $sthprodtemp1->bindParam(':categoryIdtemp',$fallbackCategoryId,PDO::PARAM_INT);
                }



//    $sthprodtemp1=$connectemp->prepare('SELECT `id`, `categoryid`, `templatename`, `iftemplatesaved` FROM `wp_woo_compareprint_template_names` where categoryid=:categoryIdtemp');
//        $sthprodtemp1->bindParam(':categoryIdtemp',$chosenCategoryId,PDO::PARAM_INT);
    
        $sthprodtemp1->execute();
        while($rowtemp1 = $sthprodtemp1->fetch(PDO::FETCH_ASSOC))  {
            $categoryidtemp1=$chosenCategoryId;
            $templatenametemp1=$rowtemp1['templatename'];
            $iftemplatesavedtemp1=$rowtemp1['iftemplatesaved'];

            $data = [
                'id' => $categoryidtemp1,
                'categoryidtemp1' => $categoryidtemp1,
                'templatenametemp1' => $templatenametemp1,
                'iftemplatesavedtemp1' => $iftemplatesavedtemp1,
            ];
            $sql = " INSERT INTO `wp_woo_compareprint_template_names_temp`( `id`, `categoryid`, `templatename`, `iftemplatesaved`) VALUES (:id,:categoryidtemp1,:templatenametemp1,:iftemplatesavedtemp1)";
            $stmt = $connectemp->prepare($sql);
            $stmt->execute($data);
        }

        
        $sthprodmax = $connectemp->prepare('SELECT max(`templateid`) as max_ID FROM `wp_woo_compareprint_rowtemplate_temp` 
        ');
    //$sthprodmax->bindParam(':categoryIdmax',$chosenCategoryId,PDO::PARAM_INT);
    $sthprodmax->execute();

    while($rowmax = $sthprodmax->fetch(PDO::FETCH_ASSOC))  {
        $maxID=$rowmax['max_ID'];
        if($maxID==null){
            $workspaceID=1;
        }else 
        $workspaceID=$maxID+1;
        echo '<input id="workspaceid" name="workspaceid" type="hidden" value='.$workspaceID.'>';

    }

    $sthprodtemp2 = $connec->prepare('SELECT `nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate`,`wp_woo_compareprint_template_names`  where categoryid=:categoryIdtemp2 and `wp_woo_compareprint_rowtemplate`.templateid=`wp_woo_compareprint_template_names`.categoryid  and orderui >0 order by orderui 
    ');


if($chosenCategoryIdExists=="true") {
    $sthprodtemp2->bindParam(':categoryIdtemp2',$chosenCategoryId,PDO::PARAM_INT);
}
if($chosenCategoryIdExists=="false") {
    $categoryIdDoesnotExist=0;
    $sthprodtemp2->bindParam(':categoryIdtemp2',$categoryIdDoesnotExist,PDO::PARAM_INT);
}

        $sthprodtemp2->execute();

        while($rowtemp2 = $sthprodtemp2->fetch(PDO::FETCH_ASSOC))  {
            //add all the termids and name in an array
            //echo "<option value=".$row['wp_term_taxonomy.termid'].">".$row['name']."</option>";         
            //searchmodified
            //$categoryidtemp2=$randomlyChosenCategoryId;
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
        $stmt = $connectemp->prepare($sql);
        $stmt->execute($data);


        }             
            
        //create a temporary table here for `wp_woo_compareprint_products_temp
        //getrandomproducts here
        //$productsSelected=getRandomProducts($productsChosen,$chosenCategoryId);
        $productsChosen=$productsSelected;

        if($productsChosen!=null){
            foreach($productsChosen as $productschosenindividual){
                $sthprodtemp3 = $connec->prepare('SELECT `templateid`, `productid`, `orderui`, `ordervalue` FROM `wp_woo_compareprint_products`,`wp_woo_compareprint_template_names`  where categoryid=:categoryId and `wp_woo_compareprint_products`.templateid=`wp_woo_compareprint_template_names`.id and
                `wp_woo_compareprint_products`.productid=:productschosenindividual order by orderui'); 
            $sthprodtemp3->bindParam(':categoryId',$chosenCategoryId,PDO::PARAM_INT);
            $sthprodtemp3->bindParam(':productschosenindividual',$productschosenindividual,PDO::PARAM_INT);
            //$sthprodtemp3->bindParam(':orderuiproducts',$templateOrderUItemp2,PDO::PARAM_INT);
                
            $sthprodtemp3->execute();
            while($rowtemp3 = $sthprodtemp3->fetch(PDO::FETCH_ASSOC)) {

                //$templateIDtemp3=$maxID;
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
                $stmt = $connectemp->prepare($sql);
                $stmt->execute($data);


            }

            }
        

        }

    



}






function get_next_heading($orderui){
    //$colnum = 1;
    global $workspaceID;
    global $sqlconnec;
    //$sqlconnec = dbconnection();
    //$nextheadingstmt = $sqlconnec->prepare('SELECT `categoryid`,`templatename`,`iftemplatesaved`,`nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`,`wp_woo_compareprint_template_names_temp`  where `wp_woo_compareprint_template_names_temp`.id=:workspaceID and `wp_woo_compareprint_rowtemplate_temp`.templateid=`wp_woo_compareprint_template_names_temp`.id and orderui > :orderui and orderui > 0  order by orderui');
    $nextheadingstmt = $sqlconnec->prepare('SELECT `nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`  where `wp_woo_compareprint_rowtemplate_temp`.templateid=:workspaceID and orderui = :orderui and orderui > 0  order by orderui');

    $nextheadingstmt->bindParam(':workspaceID',$workspaceID,PDO::PARAM_INT);
    $nextheadingstmt->bindParam(':orderui',$orderui,PDO::PARAM_INT);

    $nextheadingstmt->execute();
    
    while($nextheadingcursor = $nextheadingstmt->fetch(PDO::FETCH_ASSOC)) { 
        //$chosenCategoryIdRowsCount++; 
        $templateNameOfRow=$nextheadingcursor['nameofrow'];
        $templateid=$nextheadingcursor['templateid'];
        $templateOrderUI=$nextheadingcursor['orderui'];
        $templateType=$nextheadingcursor['templatetype'];
        $templateParent=$nextheadingcursor['parent'];
        $templateTypeExpanded=$nextheadingcursor['templatetypeexpanded'];
        $templateProductType=$nextheadingcursor['producttype'];
        $templateProductTypeExpanded=$nextheadingcursor['producttypeexpanded'];
     
        if($templateType=='heading'){
            return $templateOrderUI;
        }
    }    
return null;
}


function get_prev_heading($orderui){
    //$colnum = 1;
    global $workspaceID;
    global $sqlconnec;
    //$sqlconnec = dbconnection();
    //$prevheadingstmt = $sqlconnec->prepare('SELECT `categoryid`,`templatename`,`iftemplatesaved`,`nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`,`wp_woo_compareprint_template_names_temp`  where `wp_woo_compareprint_template_names_temp`.id=:workspaceID and `wp_woo_compareprint_rowtemplate_temp`.templateid=`wp_woo_compareprint_template_names_temp`.id and orderui < :orderui and orderui >0   order by orderui desc');
    $prevheadingstmt = $sqlconnec->prepare('SELECT `nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`  where `wp_woo_compareprint_rowtemplate_temp`.templateid=:workspaceID and orderui = :orderui and orderui > 0  order by orderui desc');

    $prevheadingstmt->bindParam(':workspaceID',$workspaceID,PDO::PARAM_INT);
    $prevheadingstmt->bindParam(':orderui',$orderui,PDO::PARAM_INT);

    $prevheadingstmt->execute();
    
    while($prevheadingcursor = $prevheadingstmt->fetch(PDO::FETCH_ASSOC)) { 
        //$chosenCategoryIdRowsCount++; 
        $templateNameOfRow=$prevheadingcursor['nameofrow'];
        $templateid=$prevheadingcursor['templateid'];
        $templateOrderUI=$prevheadingcursor['orderui'];
        $templateType=$prevheadingcursor['templatetype'];
        $templateParent=$prevheadingcursor['parent'];
        $templateTypeExpanded=$prevheadingcursor['templatetypeexpanded'];
        $templateProductType=$prevheadingcursor['producttype'];
        $templateProductTypeExpanded=$prevheadingcursor['producttypeexpanded'];
     
        if($templateType=='heading'){
            return $templateOrderUI;
        }
    }    
    return null;
}

function get_parent_next_heading($orderui){
    global $workspaceID;
    global $sqlconnec;
    //$sqlconnec = dbconnection();
    //$nextheadingparentstmt = $sqlconnec->prepare('SELECT `categoryid`,`templatename`,`iftemplatesaved`,`nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`,`wp_woo_compareprint_template_names_temp`  where `wp_woo_compareprint_template_names_temp`.id=:workspaceID and `wp_woo_compareprint_rowtemplate_temp`.templateid=`wp_woo_compareprint_template_names_temp`.id and orderui > :orderui and orderui > 0  order by orderui');
    $nextheadingparentstmt = $sqlconnec->prepare('SELECT `nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`  where `wp_woo_compareprint_rowtemplate_temp`.templateid=:workspaceID and orderui = :orderui and orderui > 0  order by orderui');

    $nextheadingparentstmt->bindParam(':workspaceID',$workspaceID,PDO::PARAM_INT);
    $nextheadingparentstmt->bindParam(':orderui',$orderui,PDO::PARAM_INT);

    $nextheadingparentstmt->execute();
    
    while($nextheadingparentcursor = $nextheadingparentstmt->fetch(PDO::FETCH_ASSOC)) { 
        //$chosenCategoryIdRowsCount++; 
        $templateNameOfRow=$nextheadingparentcursor['nameofrow'];
        $templateid=$nextheadingparentcursor['templateid'];
        $templateOrderUI=$nextheadingparentcursor['orderui'];
        $templateType=$nextheadingparentcursor['templatetype'];
        $templateParent=$nextheadingparentcursor['parent'];
        $templateTypeExpanded=$nextheadingparentcursor['templatetypeexpanded'];
        $templateProductType=$nextheadingparentcursor['producttype'];
        $templateProductTypeExpanded=$nextheadingparentcursor['producttypeexpanded'];
     
        if($templateType=='heading'){
            return $templateParent;
        }
    }    
return null;

}

function get_parent_prev_heading($orderui){
    //$colnum = 1;
    global $workspaceID;
    global $sqlconnec;
    //$sqlconnec = dbconnection();
    //$prevheadingparentstmt = $sqlconnec->prepare('SELECT `categoryid`,`templatename`,`iftemplatesaved`,`nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`,`wp_woo_compareprint_template_names_temp`  where `wp_woo_compareprint_template_names_temp`.id=:workspaceID and `wp_woo_compareprint_rowtemplate_temp`.templateid=`wp_woo_compareprint_template_names_temp`.id and orderui < :orderui and orderui > 0  order by orderui desc');
    $prevheadingparentstmt = $sqlconnec->prepare('SELECT `nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`  where `wp_woo_compareprint_rowtemplate_temp`.templateid=:workspaceID and orderui = :orderui and orderui > 0  order by orderui desc');

    $prevheadingparentstmt->bindParam(':workspaceID',$workspaceID,PDO::PARAM_INT);
    $prevheadingparentstmt->bindParam(':orderui',$orderui,PDO::PARAM_INT);

    $prevheadingparentstmt->execute();
    
    while($prevheadingparentcursor = $prevheadingparentstmt->fetch(PDO::FETCH_ASSOC)) { 
        //$chosenCategoryIdRowsCount++; 
        $templateNameOfRow=$prevheadingparentcursor['nameofrow'];
        $templateid=$prevheadingparentcursor['templateid'];
        $templateOrderUI=$prevheadingparentcursor['orderui'];
        $templateType=$prevheadingparentcursor['templatetype'];
        $templateParent=$prevheadingparentcursor['parent'];
        $templateTypeExpanded=$prevheadingparentcursor['templatetypeexpanded'];
        $templateProductType=$prevheadingparentcursor['producttype'];
        $templateProductTypeExpanded=$prevheadingparentcursor['producttypeexpanded'];
     
        if($templateType=='heading'){
            return $templateParent;
        }
    }    
    return null;

}

function get_parent_curr_element($orderui){
    //$colnum = 1;
    global $workspaceID;
    global $sqlconnec;
    //$sqlconnec = dbconnection();
    $currelementparentstmt = $sqlconnec->prepare('SELECT `categoryid`,`templatename`,`iftemplatesaved`,`nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`,`wp_woo_compareprint_template_names_temp`  where `wp_woo_compareprint_template_names_temp`.id=:workspaceID and `wp_woo_compareprint_rowtemplate_temp`.templateid=`wp_woo_compareprint_template_names_temp`.id and orderui = :orderui and orderui > 0  order by orderui desc
    ');
    $currelementparentstmt->bindParam(':workspaceID',$workspaceID,PDO::PARAM_INT);
    $currelementparentstmt->bindParam(':orderui',$orderui,PDO::PARAM_INT);

    $currelementparentstmt->execute();
    
    while($currelementparentcursor = $currelementparentstmt->fetch(PDO::FETCH_ASSOC)) { 
        //$chosenCategoryIdRowsCount++; 
        $templateNameOfRow=$currelementparentcursor['nameofrow'];
        $templateid=$currelementparentcursor['templateid'];
        $templateOrderUI=$currelementparentcursor['orderui'];
        $templateType=$currelementparentcursor['templatetype'];
        $templateParent=$currelementparentcursor['parent'];
        $templateTypeExpanded=$currelementparentcursor['templatetypeexpanded'];
        $templateProductType=$currelementparentcursor['producttype'];
        $templateProductTypeExpanded=$currelementparentcursor['producttypeexpanded'];
     
        return $templateParent;
    }    
    return null;

}


function get_type_curr_element($orderui){
    //$colnum = 1;
    global $workspaceID;
    global $sqlconnec;
    //$sqlconnec = dbconnection();
//    $currelementtypestmt = $sqlconnec->prepare('SELECT `categoryid`,`templatename`,`iftemplatesaved`,`nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`,`wp_woo_compareprint_template_names_temp`  where `wp_woo_compareprint_template_names_temp`.id=:workspaceID and `wp_woo_compareprint_rowtemplate_temp`.templateid=`wp_woo_compareprint_template_names_temp`.id and orderui = :orderui and orderui > 0  order by orderui desc');
    $currelementtypestmt = $sqlconnec->prepare('SELECT `nameofrow`,`templateid`,`orderui`,`templatetype`,`parent`,`templatetypeexpanded`,`producttype`,`producttypeexpanded` FROM `wp_woo_compareprint_rowtemplate_temp`  where `wp_woo_compareprint_rowtemplate_temp`.templateid=:workspaceID and orderui = :orderui and orderui > 0  order by orderui desc');

    $currelementtypestmt->bindParam(':workspaceID',$workspaceID,PDO::PARAM_INT);
    $currelementtypestmt->bindParam(':orderui',$orderui,PDO::PARAM_INT);

    $currelementtypestmt->execute();
    
    while($currelementtypecursor = $currelementtypestmt->fetch(PDO::FETCH_ASSOC)) { 
        //$chosenCategoryIdRowsCount++; 
        $templateNameOfRow=$currelementtypecursor['nameofrow'];
        $templateid=$currelementtypecursor['templateid'];
        $templateOrderUI=$currelementtypecursor['orderui'];
        $templateType=$currelementtypecursor['templatetype'];
        $templateParent=$currelementtypecursor['parent'];
        $templateTypeExpanded=$currelementtypecursor['templatetypeexpanded'];
        $templateProductType=$currelementtypecursor['producttype'];
        $templateProductTypeExpanded=$currelementtypecursor['producttypeexpanded'];
     
        return $templateType;
    }    
    return null;

}




?>
<!DOCTYPE html>
<html>
<head>
</head>
<body>
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
        <script type="text/javascript" src="./../wp-content/plugins/trial1-plugin/js/jquery.treegrid.min.js"></script>
        <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
        <script type="text/javascript" src="./js/jquery.treegrid.min.js"></script>
        <script type="text/javascript" src="./../wp-content/plugins/trial1-plugin/js/jquery-3.4.1.min.js"></script>
        <script type="text/javascript" src="./js/jquery-3.4.1.min.js"></script>
        <script type="text/javascript">
        $('.tree').treegrid();
        </script>




<script type="text/javascript">
        $('.tree').treegrid();
        </script>

</body>
</html>