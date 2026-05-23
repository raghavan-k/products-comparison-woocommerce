
<?php


//$plugin_buildrow_inc_loc ="./../wp-content/plugins/trial1-plugin/includes/dbbuildcompare.php";
//require($plugin_buildrow_inc_loc);

$plugin_buildrow_inc_loc ="./../includes/dbbuildcompare.php";
//$plugin_inc_loc ="./../includes/dbfunctions.php";

require($plugin_buildrow_inc_loc);
//require($plugin_inc_loc);

$current_selected_category = $_COOKIE['woo_selected_category'];
$current_compare_list = (array) unserialize($_COOKIE['woo_compare_list']);

//$current_compare_list = $_COOKIE['woo_compare_list'];

/******** 
echo 'the current selected category is ';
echo $current_selected_category;
echo '<br>';

echo 'the current compare list is ';
echo $current_compare_list;
echo '<br>';
********/

if($current_selected_category!=null){
    if($current_compare_list!=null){
        $products_selected = $current_compare_list;

        build_a_row(null,$products_selected,$current_selected_category,'true');

    }
}

if($current_selected_category==null){

echo 'No products have been added to compare. Please add products to compare.<br>';

}


$script4=file_get_contents('./../js/jquery-3.4.1.min.js');
echo "<script>".$script4."</script>";
$script5=file_get_contents('./../js/jquery.treegrid.min.js');
echo "<script>".$script5."</script>";
$script6=file_get_contents('./../js/treegridscript.js');
echo "<script>".$script6."</script>";

    echo '<script type="text/javascript">
    $(\'.tree\').treegrid();
    </script>';


/**************     
echo '    <table class="tree">
    <tr class="treegrid-1">
        <td>Root node</td><td>Additional info</td>
    </tr>
    <tr class="treegrid-2 treegrid-parent-1">
        <td>Node 1-1</td><td>Additional info</td>
    </tr>
    <tr class="treegrid-3 treegrid-parent-1">
        <td>Node 1-2</td><td>Additional info</td>
    </tr>
    <tr class="treegrid-4 treegrid-parent-3">
        <td>Node 1-2-1</td><td>Additional info</td>
    </tr>
</table> ';
********/

echo '<a href="./clear_page.php" target="_blank" class="preview button" id="preview" button alt">Click to clear category and products</a>';
echo  '<br>product compare Powered by Productstreeconfigure© <a href="mailto:kraghavan.info@gmail.com">Send email:kraghavan.info@gmail.com</a>';

//phpinfo();

?>
<html>
<head>
<link rel="stylesheet" href="./../styles.css">
<link rel="stylesheet" href="./../css/jquery.treegrid.css">
<script src="./../js/jquery-3.4.1.min.js"></script>
<script src="./../js/jquery.treegrid.min.js"></script>
<script src="./../js/treegridscript.js"></script>

<script>
function setcategory(){
    //get the selected category
    //set the cookie for selected category

    //call compareview.php again
    //window.location.href="./compareview.php;
    //window.location.href="./../wp-content/plugins/trial1-plugin/compareview.php;


}
</script>
<script type="text/javascript">
        $('.tree').treegrid();
        </script>
</head>

</html>