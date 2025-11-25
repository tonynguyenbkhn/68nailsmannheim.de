<?php
/**
 * @Packge     : Rasm
 * @Version    : 1.0
 * @Author     : Themeholy
 * @Author URI : https://themeforest.net/user/themeholy
 *
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Include File
 *
 */

// Constants
require_once get_parent_theme_file_path() . '/inc/rasm-constants.php';

//theme setup
require_once RASM_DIR_PATH_INC . 'theme-setup.php';

//essential scripts
require_once RASM_DIR_PATH_INC . 'essential-scripts.php';

// Woo Hooks
require_once RASM_DIR_PATH_INC . 'woo-hooks/rasm-woo-hooks.php';

// Woo Hooks Functions
require_once RASM_DIR_PATH_INC . 'woo-hooks/rasm-woo-hooks-functions.php';

// plugin activation
require_once RASM_DIR_PATH_FRAM . 'plugins-activation/rasm-active-plugins.php';

// theme dynamic css
require_once RASM_DIR_PATH_INC . 'rasm-commoncss.php';

// meta options
require_once RASM_DIR_PATH_FRAM . 'rasm-meta/rasm-config.php';

// page breadcrumbs
require_once RASM_DIR_PATH_INC . 'rasm-breadcrumbs.php';

// sidebar register
require_once RASM_DIR_PATH_INC . 'rasm-widgets-reg.php';

//essential functions
require_once RASM_DIR_PATH_INC . 'rasm-functions.php';

// helper function
require_once RASM_DIR_PATH_INC . 'wp-html-helper.php';

// Demo Data
require_once RASM_DEMO_DIR_PATH . 'demo-import.php';

// pagination
require_once RASM_DIR_PATH_INC . 'wp_bootstrap_pagination.php';

// rasm options
require_once RASM_DIR_PATH_FRAM . 'rasm-options/rasm-options.php';

// hooks
require_once RASM_DIR_PATH_HOOKS . 'hooks.php';

// hooks funtion
require_once RASM_DIR_PATH_HOOKS . 'hooks-functions.php';



