<?php
 
            setcookie("woo_selected_category", '', time()+86400); // 86400 = 1 day
            setcookie("woo_compare_list", '', time()+86400); // 86400 = 1 day
            setcookie("woo_compare_list_temp", '', time()+86400); // 86400 = 1 day
            setcookie("woo_selected_category", '', time()+86400, '/'); // 86400 = 1 day
            setcookie("woo_compare_list", '', time()+86400, '/'); // 86400 = 1 day
            setcookie("woo_compare_list_temp", '', time()+86400, '/'); // 86400 = 1 day


/********* 
            setcookie("woo_selected_category", '', time()+86400); // 86400 = 1 day
            setcookie("woo_compare_list", '', time()+86400); // 86400 = 1 day
            setcookie("woo_compare_list_temp", '', time()+86400); // 86400 = 1 day
*******/
            
            echo 'category and products are cleared';
            //echo $_COOKIE;


?>