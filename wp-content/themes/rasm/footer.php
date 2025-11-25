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
    *
    * Hook for Footer Content
    *
    * Hook rasm_footer_content
    *
    * @Hooked rasm_footer_content_cb 10
    *
    */
    do_action( 'rasm_footer_content' );


    /**
    *
    * Hook for Back to Top Button
    *
    * Hook rasm_back_to_top
    *
    * @Hooked rasm_back_to_top_cb 10
    *
    */
    do_action( 'rasm_back_to_top' );

    /**
    *
    * rasm grid lines
    *
    * Hook rasm_grid_lines
    *
    * @Hooked rasm_grid_lines_cb 10
    *
    */
    do_action( 'rasm_grid_lines' );

    wp_footer();?>
    </body>
</html>