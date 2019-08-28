<?php
/**
 * @package raghavanplugin
 * 
 * 
 */


 class RaghavanPluginDeactivate
 {
        public static function deactivate() {
            flush_rewrite_rules();
        }
 }