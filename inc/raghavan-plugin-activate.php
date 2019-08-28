<?php
/**
 * @package raghavanplugin
 * 
 * 
 */


 class RaghavanPluginActivate
 {
        public static function activate() {
            flush_rewrite_rules();
        }
 }