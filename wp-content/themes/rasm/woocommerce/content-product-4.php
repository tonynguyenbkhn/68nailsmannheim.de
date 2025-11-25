<?php
/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;
$product_categories = wp_get_post_terms($product->get_id(), 'product_cat');

// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

echo '<div class="th-product product-grid style6">';
    echo '<div class="product-grid_wrapp">';
    	if( has_post_thumbnail() ){
	        echo '<div class="product-img">';
	            the_post_thumbnail( 'rasm_139X153' );
	        echo '</div>';
	    }
        echo '<div class="product-grid_wrapper">';
            echo '<div class="product-content">';
                echo '<h3 class="box-title"><a class="text-inherit" href="'.esc_url( get_permalink() ).'">'.esc_html( get_the_title() ).'</a></h3>';
                echo '<div class="product-category"><a href="'. esc_url( get_category_link( $product_categories[0]->term_id ) ) . '">'.esc_html( $product_categories[0]->name ).'</a>';
                echo '</div>';
                woocommerce_template_loop_rating();
                echo woocommerce_template_loop_price();
            echo '</div>';
        echo '</div>';
    echo '</div>';
echo '</div>';