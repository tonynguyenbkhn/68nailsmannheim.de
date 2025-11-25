<?php

/**
 * @Packge     : Rasm
 * @Version    : 1.0
 * @Author     : Themeholy
 * @Author URI : https://themeforest.net/user/themeholy
 *
 */


// Block direct access
if( !defined( 'ABSPATH' ) ){
    exit;
}

if ( ! is_active_sidebar( 'rasm-blog-sidebar' ) ) {
    return;
}
?>

<div class="col-lg-4 ps-lg-2">
    <aside class="sidebar-area">
	    <?php dynamic_sidebar( 'rasm-blog-sidebar' ); ?>
	</aside>
</div>