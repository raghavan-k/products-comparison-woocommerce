<?php

//echo 'preview';

$wp_load_loc = "./../../../../wp-load.php";
$plugin_inc_loc ="./../includes/dbfunctions.php";
$plugin_buildrow_inc_loc ="./../includes/dbbuildrow.php";
$plugin_mainhandler_loc ="./../mainhandler.php";

    
require($wp_load_loc);
require($plugin_inc_loc);
require($plugin_buildrow_inc_loc);
require_once($plugin_mainhandler_loc);

global $sqlconnec;
$sqlconnec=dbconnection();

$workspaceID = $_GET['workspaceid'];
    
//var strbeginning = 'inputtextcolnum';
//var idvaluetoexamine = strbeginning.concat(colnumstr,'rownum',rownumstr);
$productsSelected = array ();

$chosenCategoryId =$_GET['chosencategoryid'];
$chosenCategoryIdExists =$_GET['chosencategoryidexists'];


gettheproductschosen();
updateworkspace($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists);

save_values();

build_a_row($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists);
//phpinfo();

?>