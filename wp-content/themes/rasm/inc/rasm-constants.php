<?php
/**
 * @Packge     : Rasm
 * @Version    : 1.0
 * @Author     : Themeholy
 * @Author URI : https://themeforest.net/user/themeholy
 *
 */

// Block direct access
if ( !defined( 'ABSPATH' ) ) {
    exit;
}

/**
 *
 * Define constant 
 *
 */

// Base URI
if ( ! defined( 'RASM_DIR_URI' ) ) {
    define('RASM_DIR_URI', get_parent_theme_file_uri().'/' );
}

// Assist URI
if ( ! defined( 'RASM_DIR_ASSIST_URI' ) ) {
    define( 'RASM_DIR_ASSIST_URI', get_theme_file_uri('/assets/') );
}


// Css File URI
if ( ! defined( 'RASM_DIR_CSS_URI' ) ) {
    define( 'RASM_DIR_CSS_URI', get_theme_file_uri('/assets/css/') );
}

// Js File URI
if (!defined('RASM_DIR_JS_URI')) {
    define('RASM_DIR_JS_URI', get_theme_file_uri('/assets/js/'));
}


// Base Directory
if (!defined('RASM_DIR_PATH')) {
    define('RASM_DIR_PATH', get_parent_theme_file_path() . '/');
}

//Inc Folder Directory
if (!defined('RASM_DIR_PATH_INC')) {
    define('RASM_DIR_PATH_INC', RASM_DIR_PATH . 'inc/');
}

//RASM framework Folder Directory
if (!defined('RASM_DIR_PATH_FRAM')) {
    define('RASM_DIR_PATH_FRAM', RASM_DIR_PATH_INC . 'rasm-framework/');
}

//Hooks Folder Directory
if (!defined('RASM_DIR_PATH_HOOKS')) {
    define('RASM_DIR_PATH_HOOKS', RASM_DIR_PATH_INC . 'hooks/');
}

//Demo Data Folder Directory Path
if( !defined( 'RASM_DEMO_DIR_PATH' ) ){
    define( 'RASM_DEMO_DIR_PATH', RASM_DIR_PATH_INC.'demo-data/' );
}
    
//Demo Data Folder Directory URI
if( !defined( 'RASM_DEMO_DIR_URI' ) ){
    define( 'RASM_DEMO_DIR_URI', RASM_DIR_URI.'inc/demo-data/' );
}