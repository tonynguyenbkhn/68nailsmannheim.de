<?php
/**
 * @Packge     : Rasm
 * @Version    : 1.0
 * @Author     : Themeholy
 * @Author URI : https://themeforest.net/user/themeholy
 *
 */

    // Block direct access
    if( ! defined( 'ABSPATH' ) ){
        exit();
    }

    rasm_setPostViews( get_the_ID() );

    ?>
    <div <?php post_class(); ?>>
    <?php
        if( class_exists('ReduxFramework') ) {
            $rasm_post_details_title_position = rasm_opt('rasm_post_details_title_position');
        } else {
            $rasm_post_details_title_position = 'header';
        }

        $allowhtml = array(
            'p'         => array(
                'class'     => array()
            ),
            'span'      => array(),
            'a'         => array(
                'href'      => array(),
                'title'     => array()
            ),
            'br'        => array(),
            'em'        => array(),
            'strong'    => array(),
            'b'         => array(),
        );
        // Blog Post Thumbnail
        do_action( 'rasm_blog_post_thumb' );
        
        echo '<div class="blog-content">';

            // Blog Post Meta
            do_action( 'rasm_blog_post_meta' );

            if( $rasm_post_details_title_position != 'header' ) {
                echo '<h2 class="blog-title">'.wp_kses( get_the_title(), $allowhtml ).'</h2>';
            }

            if( get_the_content() ){

                the_content();
                // Link Pages
                rasm_link_pages();
            }  

        echo '</div>';

        if( class_exists('ReduxFramework') ) {
            $rasm_post_details_share_options = rasm_opt('rasm_post_details_share_options');
            $rasm_display_post_tags = rasm_opt('rasm_display_post_tags');
            $rasm_author_options = rasm_opt('rasm_post_details_author_desc_trigger');
        } else {
            $rasm_post_details_share_options = false;
            $rasm_display_post_tags = false;
            $rasm_author_options = false;
        }
        
        $rasm_post_tag = get_the_tags();
        
        if( ! empty( $rasm_display_post_tags ) || ( ! empty($rasm_post_details_share_options )) ){
            echo '<div class="share-links clearfix">';
                echo '<div class="row justify-content-between">';
                    if( is_array( $rasm_post_tag ) && ! empty( $rasm_post_tag ) ){
                        if( count( $rasm_post_tag ) > 1 ){
                            $tag_text = __( 'Related Tags:', 'rasm' );
                        }else{
                            $tag_text = __( 'Related Tag:', 'rasm' );
                        }
                        if($rasm_display_post_tags){
                            echo '<div class="col-md-auto">';
                                echo '<div class="tagcloud">';
                                    foreach( $rasm_post_tag as $tags ){
                                        echo '<a href="'.esc_url( get_tag_link( $tags->term_id ) ).'">'.esc_html( $tags->name ).'</a>';
                                    }
                                echo '</div>';
                            echo '</div>';
                        }
                    }

                    /**
                    *
                    * Hook for Blog Details Share Options
                    *
                    * Hook rasm_blog_details_share_options
                    *
                    * @Hooked rasm_blog_details_share_options_cb 10
                    *
                    */
                    do_action( 'rasm_blog_details_share_options' );

                echo '</div>';

            echo '</div>';

                
        }  

       

    echo '</div>'; 

     /**
        *
        * Hook for Blog Navigation
        *
        * Hook rasm_blog_details_post_navigation
        *
        * @Hooked rasm_blog_details_post_navigation_cb 10
        *
        */
        do_action( 'rasm_blog_details_post_navigation' );

        /**
        *
        * Hook for Blog Details Comments
        *
        * Hook rasm_blog_details_comments
        *
        * @Hooked rasm_blog_details_comments_cb 10
        *
        */
        do_action( 'rasm_blog_details_comments' );
