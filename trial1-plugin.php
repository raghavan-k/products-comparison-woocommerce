<?php
/**
 * @package productstreeconfigureplugin
 * 
 * 
 */
/* 
Plugin Name: productstreeconfigure plugin
Plugin URI: http://producttreeconfigure.atwebpages.com/index.php/sample-page/
Description: This plugin is for configuring and viewing product description and product compare.
Version: 1.0.0
Author: retail software solutions
Author URI: http://producttreeconfigure.atwebpages.com/index.php/sample-page/
Text Domain: productstreeconfigure plugin
*/

/*
Copyright 2015-2020 Retail software solutions 
*/

if ( ! defined ('ABSPATH') ) {
    die;

}

/**
 * Required functions
 */
if ( ! function_exists( 'woothemes_queue_update' ) ) {
	require_once( 'woo-includes/woo-functions.php' );
}

/**
 * Check WooCommerce exists
 */
if ( ! is_woocommerce_active() ) {
	return;
}


class productstreeconfigurePlugin
{

    function __construct() {
		define( 'WC_productstreeconfigureplugin_FILE', __FILE__ );
        add_action( 'admin_menu', array($this, 'admin_menu'), 100 );
    }

    //methods
    function activate() {
        //flush rewrite rules
        flush_rewrite_rules();
    }

    

	public function admin_menu() {

        $page = add_submenu_page( 'woocommerce', __( 'ajaxmain' ), __( 'compare product values settings' ), apply_filters( 'woocommerce_csv_product_role', 'manage_woocommerce' ), 'ajaxmain-product', array( $this, 'output' ) );
	}


	/**
	 * Admin Scripts
	 */
    

    public function output() {
    //    require_once('ajax.php');
		include( 'compareadminpage.php' );
	}


    function register() {
        add_action('admin_enqueue_scripts',array($this, 'enqueue'));
        add_action( 'woocommerce_after_add_to_cart_button', array($this,'add_content_after_addtocart') );
        add_action('woocommerce_after_shop_loop_item',array($this,'add_content_after_addtocart'));
        add_action('woocommerce_before_shop_loop',array($this,'add_content_productcompare'));
        add_action('woocommerce_before_single_product_summary',array($this,'add_content_productcompare'));



    }

public function add_content_productcompare() {
  echo  'product compare Powered by Productstreeconfigure© <a href="mailto:kraghavan.info@gmail.com">Send email:kraghavan.info@gmail.com</a>';


}

    public function add_content_after_addtocart() {

        // get the current post/product ID
        $current_product_id = get_the_ID();
    
        // get the product based on the ID
        $product = wc_get_product( $current_product_id );
    
        // get the "Checkout Page" URL
        //http://localhost/wordpress/wp-content/plugins/productstreeconfigure-plugin/
        //http://localhost/wordpress/checkout/?add-to-cart=1106

        $checkout_url = WC()->cart->get_checkout_url();
        $shop_page_url = get_permalink( woocommerce_get_page_id( 'shop' ) );
        $plugins_url = plugins_url();

      $compare_add_url=$plugins_url."/productstreeconfigure-plugin/compare/index.php";
      $compare_view_url=$plugins_url."/productstreeconfigure-plugin/compare/compareview.php";


        // run only on simple products
        if(( $product->is_type( 'simple' ) ) || ( $product->is_type( 'variable' ) )){
            echo '<a href="'.$compare_add_url.'?add-to-compare='.$current_product_id.'" target="_blank" class="add_to_compare_button id="addtocompare" button alt">Add to compare</a>';
            echo '<br>';
            echo '<a href="'.$compare_view_url.'?add-to-compare='.$current_product_id.'" target="_blank" class="add_to_compare_button id="addtocompare" button alt">view compare</a>';
            echo '<br>';
          }
    }



    function deactivate() {
        //flush rewrite rules
        flush_rewrite_rules();
    }

    function uninstall() {
        // delete CPT or
        // delete all the plugin data from the db
    }

    

    function enqueue(){
        //enqueue all our scripts
        wp_enqueue_style('mypluginstyle',plugins_url('assets/mystyle.css',__FILE__));
 
        wp_enqueue_style('mypluginstyle1',plugins_url('styles.css',__FILE__));
        wp_enqueue_style('mypluginstyle2',plugins_url('css/jquery.treegrid.css',__FILE__));

        wp_enqueue_script('myenqueuescript1',plugins_url('js/jquery-3.4.1.min.js',__FILE__));
        wp_enqueue_script('myenqueuescript2',plugins_url('js/jquery.treegrid.min.js',__FILE__));
        wp_enqueue_script('myenqueuescript3',plugins_url('assets/myscript.js',__FILE__));

        require dirname( __FILE__ ) . '/includes/dbfunctions.php';

        //$this -> cf_shortcode();
        $sqlconnec = dbconnection();
        if($sqlconnec == null){
           return;}

        /********    
        //create table 
        // assuming you have already setup $pdo 
        $sh = $sqlconnec->prepare( "DESCRIBE `my_table`");
        if ( $sh->execute() ) {
          // my_table exists
          echo "table exists. skipping creation";
        } else {
      // my_table does not exist    
      }
        ******/

        //create table 
        // assuming you have already setup $pdo 
        $sh = $sqlconnec->prepare( "DESCRIBE `wp_woo_compareprint_template_names`");
        if ( $sh->execute() ) {
          // my_table exists
          echo "table exists. skipping creation<br>";
        } else {
      // my_table does not exist
          echo "creating table wp_woo_compareprint_template_names"; 
          $sqlconnec->prepare("START TRANSACTION");   
      $createtabletemplatenames = $sqlconnec->prepare('CREATE TABLE `wp_woo_compareprint_template_names` (
        `id` int(11) NOT NULL,
        `categoryid` int(11) NOT NULL,
        `templatename` varchar(100) NOT NULL,
        `iftemplatesaved` varchar(10) NOT NULL
      ) ');
      $createtabletemplatenames->execute();
      
      
      
      $createtabletemplatenames = $sqlconnec->prepare("INSERT INTO `wp_woo_compareprint_template_names` (`id`, `categoryid`, `templatename`, `iftemplatesaved`) VALUES
      (17, 0, 'temporary template', 'no'),
      (16, 30, 'name of template:electronic components', 'yes')");
      $createtabletemplatenames->execute();
      
      
      $currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_template_names`
        ADD PRIMARY KEY (`categoryid`),
        ADD UNIQUE KEY `id` (`id`)');
      $currentsqlstmt->execute();
      
      
      $currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_template_names`
        MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;');
      $currentsqlstmt->execute();
        $sqlconnec->prepare("commit");
      }


          
        //create table 
        // assuming you have already setup $pdo 
        $sh = $sqlconnec->prepare( "DESCRIBE `wp_woo_compareprint_template_names_temp`");
        if ( $sh->execute() ) {
          // my_table exists
          echo "table exists. skipping creation<br>";

        } else {
      // my_table does not exist
      $sqlconnec->prepare("start transaction");    
      echo "creating table wp_woo_compareprint_template_names_temp";    
          $currentsqlstmt = $sqlconnec->prepare('CREATE TABLE `wp_woo_compareprint_template_names_temp` (
            `id` int(11) NOT NULL,
            `categoryid` int(11) NOT NULL,
            `templatename` varchar(100) NOT NULL,
            `iftemplatesaved` varchar(10) NOT NULL
          ) ');
          $currentsqlstmt->execute();
          
          
          $currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_template_names_temp`
            ADD UNIQUE KEY `id` (`id`);');
          $currentsqlstmt->execute();
          
          $currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_template_names_temp`
            MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=161;');
          $currentsqlstmt->execute();
          $sqlconnec->prepare("commit");

      }
        

        //create table 
        // assuming you have already setup $pdo 
        $sh = $sqlconnec->prepare( "DESCRIBE `wp_woo_compareprint_rowtemplate`");
        if ( $sh->execute() ) {
          echo "table exists. skipping creation<br>";

          // my_table exists
        } else {
      // my_table does not exist    
      echo "creating table wp_woo_compareprint_rowtemplate";
      $sqlconnec->prepare("start transaction");    
      $currentsqlstmt = $sqlconnec->prepare('CREATE TABLE `wp_woo_compareprint_rowtemplate` (
        `id` int(11) NOT NULL,
        `nameofrow` varchar(100) NOT NULL,
        `templateid` int(11) NOT NULL,
        `orderui` int(11) NOT NULL,
        `templatetype` varchar(50) NOT NULL,
        `parent` int(11) DEFAULT NULL,
        `templatetypeexpanded` varchar(50) DEFAULT NULL,
        `producttype` varchar(50) DEFAULT NULL,
        `producttypeexpanded` varchar(50) DEFAULT NULL
      ) ');
      $currentsqlstmt->execute();
      
      
      $currentsqlstmt = $sqlconnec->prepare("INSERT INTO `wp_woo_compareprint_rowtemplate` (`id`, `nameofrow`, `templateid`, `orderui`, `templatetype`, `parent`, `templatetypeexpanded`, `producttype`, `producttypeexpanded`) VALUES
      (51, 'root node', 0, 1, 'heading', 0, NULL, NULL, NULL),
      (52, 'Text 1-1', 0, 2, 'text', 1, NULL, NULL, NULL),
      (53, 'Node 1-2', 0, 3, 'heading', 1, NULL, NULL, NULL),
      (54, 'Text 1-2-1', 0, 4, 'text', 3, NULL, NULL, NULL);");
      $currentsqlstmt->execute();
      
      $currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_rowtemplate`
        ADD PRIMARY KEY (`templateid`,`orderui`),
        ADD UNIQUE KEY `id` (`id`);');
      $currentsqlstmt->execute();
      
      $currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_rowtemplate`
        MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;');
      $currentsqlstmt->execute();
      $sqlconnec->prepare("commit");

    }

            
                  //create table 
        // assuming you have already setup $pdo 
        $sh = $sqlconnec->prepare( "DESCRIBE `wp_woo_compareprint_rowtemplate_temp`");
        if ( $sh->execute() ) {
          // my_table exists
          echo "table exists. skipping creation<br>";
        } else {
          // my_table does not exist    
          echo "creating table wp_woo_compareprint_rowtemplate_temp";
          $sqlconnec->prepare("start transaction");    
          $currentsqlstmt = $sqlconnec->prepare('CREATE TABLE `wp_woo_compareprint_rowtemplate_temp` (
            `id` int(11) NOT NULL,
            `nameofrow` varchar(100) NOT NULL,
            `templateid` int(11) NOT NULL,
            `orderui` int(11) NOT NULL,
            `orderuisaved` int(11) NOT NULL,
            `templatetype` varchar(50) NOT NULL,
            `parent` int(11) DEFAULT NULL,
            `templatetypeexpanded` varchar(50) DEFAULT NULL,
            `producttype` varchar(50) DEFAULT NULL,
            `producttypeexpanded` varchar(50) DEFAULT NULL
          ) ');
          $currentsqlstmt->execute();
          
          
          $currentsqlstmt = $sqlconnec->prepare("INSERT INTO `wp_woo_compareprint_rowtemplate_temp` (`id`, `nameofrow`, `templateid`, `orderui`, `orderuisaved`, `templatetype`, `parent`, `templatetypeexpanded`, `producttype`, `producttypeexpanded`) VALUES
          (51, 'root node', 17, 1, 0, 'heading', 0, NULL, NULL, NULL),
          (52, 'Text 1-1', 17, 2, 0, 'text', 1, NULL, NULL, NULL),
          (53, 'Node 1-2', 17, 3, 0, 'heading', 1, NULL, NULL, NULL),
          (54, 'Text 1-2-1', 17, 4, 0, 'text', 3, NULL, NULL, NULL);");
          $currentsqlstmt->execute();
          
          $currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_rowtemplate_temp`
            ADD PRIMARY KEY (`templateid`,`orderui`),
            ADD UNIQUE KEY `id` (`id`);');
          $currentsqlstmt->execute();
          
          
          $currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_rowtemplate_temp`
            MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;');
          $currentsqlstmt->execute();
          $sqlconnec->prepare("commit");


        }
                  //create table 
        // assuming you have already setup $pdo 
        $sh = $sqlconnec->prepare( "DESCRIBE `wp_woo_compareprint_products`");
        if ( $sh->execute() ) {
          // my_table exists
          echo "table exists. skipping creation<br>";
        } else {
      // my_table does not exist    
      echo "creating table wp_woo_compareprint_products";
      $sqlconnec->prepare("start transaction");    
      $currentsqlstmt = $sqlconnec->prepare('CREATE TABLE `wp_woo_compareprint_products` (
        `id` int(11) NOT NULL,
        `templateid` int(11) NOT NULL,
        `productid` int(11) NOT NULL,
        `orderui` int(11) NOT NULL,
        `ordervalue` varchar(1000) NOT NULL
      ) ');
      $currentsqlstmt->execute();
      
      $currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_products`
        ADD PRIMARY KEY (`id`);');
      $currentsqlstmt->execute();
      
      $currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_products`
        MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;');
      $currentsqlstmt->execute();
      $sqlconnec->prepare("commit");  
    }


                  //create table 
        // assuming you have already setup $pdo 
        $sh = $sqlconnec->prepare( "DESCRIBE `wp_woo_compareprint_products_temp`");
        if ( $sh->execute() ) {
          // my_table exists
          echo "table exists. skipping creation<br>";
        } else {
      // my_table does not exist    
      echo "creating table wp_woo_compareprint_products_temp";
      $sqlconnec->prepare("start transaction");    
      $currentsqlstmt = $sqlconnec->prepare('CREATE TABLE `wp_woo_compareprint_products_temp` (
        `id` int(11) NOT NULL,
        `templateid` int(11) NOT NULL,
        `productid` int(11) NOT NULL,
        `orderui` int(11) NOT NULL,
        `orderuisaved` int(11) NOT NULL,
        `ordervalue` varchar(1000) NOT NULL
      ) ');
      $currentsqlstmt->execute();
      
      $currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_products_temp`
        ADD PRIMARY KEY (`templateid`,`productid`,`orderui`),
        ADD UNIQUE KEY `id` (`id`);');
      $currentsqlstmt->execute();
      
      $currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_products_temp`
        MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;');
      $currentsqlstmt->execute();
        $sqlconnec->prepare("commit");

    }


          //create table 
        // assuming you have already setup $pdo 
        $sh = $sqlconnec->prepare( "DESCRIBE `wp_woo_compareprint_products_temp_bkup`");
        if ( $sh->execute() ) {
          // my_table exists
          echo "table exists. skipping creation<br>";
        } else {
      // my_table does not exist    
      echo "creating table wp_woo_compareprint_products_temp_bkup";
      $sqlconnec->prepare("start transaction");                    
      $createtableproductstempbkup = $sqlconnec->prepare('CREATE TABLE `wp_woo_compareprint_products_temp_bkup` (
        `id` int(11) NOT NULL,
        `templateid` int(11) NOT NULL,
        `productid` int(11) NOT NULL,
        `orderui` int(11) NOT NULL,
        `ordervalue` varchar(1000) NOT NULL
      )'); 
    $createtableproductstempbkup->execute();


    $createtableproductstempbkupkey = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_products_temp_bkup`
ADD PRIMARY KEY (`templateid`,`productid`,`orderui`),
ADD UNIQUE KEY `id` (`id`)
'); 
    $createtableproductstempbkupkey->execute();
    

    $createtableproductstempbkupautoincrement = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_products_temp_bkup`
    MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;
  '); 
    $createtableproductstempbkupautoincrement->execute();
    $sqlconnec->prepare("commit");

}

    }
          

}



if ( class_exists('productstreeconfigurePlugin')) {
$productstreeconfigurePlugin = new productstreeconfigurePlugin();
$productstreeconfigurePlugin->register();
}


//activation
    register_activation_hook(__FILE__,array($productstreeconfigurePlugin,'activate'));

//deactivation
    register_deactivation_hook(__FILE__,array($productstreeconfigurePlugin,'deactivate'));


//uninstall

