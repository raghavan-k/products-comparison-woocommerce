<?php
/**
 * @package raghavanplugin
 * 
 * 
 */
/* 
Plugin Name: raghavan plugin
Plugin URI: http://raghavan.com/plugin
Description: This is my first attempt to write custom plugin for this amazing tutorial
Version: 1.0.0
Author: Raghavan "K"
Author URI: http://raghavan.com
License: GPLv2 or later
Text Domain: Raghavan plugin
*/

/*

This program is free software
please write the license

Copyright 2015-2020 Retail software solutions 
*/

if ( ! defined ('ABSPATH') ) {
    die;

}


class RaghavanPlugin
{

    function __construct() {
        //add_action('init',array($this, 'custom_post_type'));
        //$this -> print_stuff();
        $this->create_post_type();
    }

    //methods
    function activate() {
        //generate CPT
        $this->custom_post_type();
        //flush rewrite rules
        flush_rewrite_rules();
    }

    protected function create_post_type(){
        add_action('init',array($this,'custom_post_type'));
    }

    function register() {
        add_action('admin_enqueue_scripts',array($this, 'enqueue'));
    }

    function deactivate() {
        //flush rewrite rules
        flush_rewrite_rules();
    }

    function uninstall() {
        // delete CPT or
        // delete all the plugin data from the db
    }

    protected function print_stuff() {
        var_dump(['test']);
    }

    function custom_post_type () {
        register_post_type('book',['public' => true, 'label' => 'books'] );
    }

    function enqueue(){
        //enqueue all our scripts
        wp_enqueue_style('mypluginstyle',plugins_url('assets/mystyle.css',__FILE__));
        wp_enqueue_script('myenqueuescript',plugins_url('assets/myscript.js',__FILE__));
 
    }

/** 
    add_filter( 'woocommerce_loop_add_to_cart_link', 'quantity_inputs_for_woocommerce_loop_add_to_cart_link', 10, 2 );
function quantity_inputs_for_woocommerce_loop_add_to_cart_link( $html, $product ) {
	if ( $product && $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() && ! $product->is_sold_individually() ) {
		$html = '<form action="' . esc_url( $product->add_to_cart_url() ) . '" class="cart" method="post" enctype="multipart/form-data">';
		$html .= woocommerce_quantity_input( array(), $product, false );
		$html .= '<button type="submit" class="button alt">' . esc_html( $product->add_to_cart_text() ) . '</button>';
		$html .= '</form>';
	}
	return $html;
}
*/
}

class SecondClass extends RaghavanPlugin
{

    function register_post_type() {
        $this->create_post_type();
    }
}



if ( class_exists('RaghavanPlugin')) {
$raghavanPlugin = new RaghavanPlugin();
$raghavanPlugin->register();
}

$secondClass = new SecondClass();
$secondClass -> register_post_type();





//activation
    register_activation_hook(__FILE__,array($raghavanPlugin,'activate'));

//deactivation
    register_deactivation_hook(__FILE__,array($raghavanPlugin,'deactivate'));


//uninstall

