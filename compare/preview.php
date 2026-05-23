
<?php

//echo 'preview';

$wp_load_loc = "./../../../../wp-load.php";
$plugin_inc_loc ="./../includes/dbfunctions.php";
$plugin_buildrow_inc_loc ="./../includes/dbbuildpreview.php";
$plugin_mainhandler_loc ="./../mainhandler.php";

    
require($wp_load_loc);
require($plugin_inc_loc);
require($plugin_buildrow_inc_loc);
require_once($plugin_mainhandler_loc);

$workspaceID = $_GET['workspaceid'];
    
//var strbeginning = 'inputtextcolnum';
//var idvaluetoexamine = strbeginning.concat(colnumstr,'rownum',rownumstr);
$productsSelected = array ();

$chosenCategoryId =$_GET['chosencategoryid'];
$chosenCategoryIdExists =$_GET['chosencategoryidexists'];

$sqlconnec=dbconnection();
gettheproductschosen();
updateworkspace($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists);

build_a_row($workspaceID,$productsSelected,$chosenCategoryId,$chosenCategoryIdExists);

//phpinfo();

?>
<html>
<head>
<link rel="stylesheet" href="./../styles.css">
<link rel="stylesheet" href="./../css/jquery.treegrid.css">
<script src="./../js/jquery-3.4.1.min.js"></script>
<script src="./../js/jquery.treegrid.min.js"></script>
<script src="./../js/treegridscript.js"></script>

<script type="text/javascript">
        $('.tree').treegrid();
        </script>
</head>


</html>