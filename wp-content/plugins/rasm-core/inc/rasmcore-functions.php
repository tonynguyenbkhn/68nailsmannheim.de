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

/**

 * Admin Custom Login Logo

 */

function rasm_custom_login_logo() {

    $logo = ! empty( rasm_opt( 'rasm_admin_login_logo', 'url' ) ) ? rasm_opt( 'rasm_admin_login_logo', 'url' ) : '' ;

    if( isset( $logo ) && ! empty( $logo ) ){

        echo '<style type="text/css">body.login div#login h1 a { background-image:url('.esc_url( $logo ).'); }</style>';
    }
}

add_action( 'login_enqueue_scripts', 'rasm_custom_login_logo' );

/**
* Admin Custom css
*/

add_action( 'admin_enqueue_scripts', 'rasm_admin_styles' );

function rasm_admin_styles() {

  if ( ! empty( $rasm_admin_custom_css ) ) {
        $rasm_admin_custom_css = str_replace(array("\r\n", "\r", "\n", "\t", '    '), '', $rasm_admin_custom_css);
        echo '<style rel="stylesheet" id="rasm-admin-custom-css" >';
            echo esc_html( $rasm_admin_custom_css );
        echo '</style>';
    }
}

// share button code

 function rasm_social_sharing_buttons( ) {

    // Get page URL

    $URL        = get_permalink();
    $Sitetitle  = get_bloginfo('name');
    // Get page title

    $Title  = str_replace( ' ', '%20', get_the_title());

    // Construct sharing URL without using any script

    $twitterURL     = 'https://twitter.com/share?text='.esc_html( $Title ).'&url='.esc_url( $URL );
    $facebookURL    = 'https://www.facebook.com/sharer/sharer.php?u='.esc_url( $URL );
    $pinterest   = 'http://pinterest.com/pin/create/link/?url='.esc_url( $URL ).'&media='.esc_url(get_the_post_thumbnail_url()).'&description='.wp_kses_post(get_the_title());
    $linkedin       = 'https://www.linkedin.com/shareArticle?mini=true&url='.esc_url( $URL ).'&title='.esc_html( $Title );
    // Add sharing button at the end of page/page content

    $content = '';

    $content .= '<li><a href="'.esc_url( $facebookURL ).'" target="_blank"><i class="fab fa-facebook-f"></i></a></li>';
    $content .= '<li><a href="'. esc_url( $twitterURL ) .'" target="_blank"><i class="fab fa-twitter"></i></a></li>';
    $content .= '<li><a href="'.esc_url( $linkedin ).'" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>';
    $content .= '<li><a href="'.esc_url( $pinterest ).'" target="_blank"><i class="fa-brands fa-pinterest-p"></i></a></li>';


    return $content;

};


//Post Reading Time Count

function rasm_estimated_reading_time() {
    global $post;
    // get the content
    $the_content = $post->post_content;
    // count the number of words
    $words = str_word_count( strip_tags( $the_content ) );
    // rounding off and deviding per 100 words per minute
    $minute = floor( $words / 100 );
    // rounding off to get the seconds
    $second = floor( $words % 100 / ( 100 / 60 ) );
    // calculate the amount of time needed to read
    $estimate = $minute . esc_html__(' Min', 'rasm') . ( $minute == 1 ? '' : 's' ) . esc_html__(' Read', 'rasm');
    // create output
    $output = $estimate;
    // return the estimate
    return $output;
}



//add SVG to allowed file uploads

function rasm_mime_types( $mimes ) {

    $mimes['svg'] = 'image/svg+xml';
    $mimes['svgz'] = 'image/svgz+xml';
    $mimes['exe'] = 'program/exe';
    $mimes['dwg'] = 'image/vnd.dwg';
    return $mimes;
}

add_filter('upload_mimes', 'rasm_mime_types');



function rasm_wp_check_filetype_and_ext( $data, $file, $filename, $mimes ) {

    $wp_filetype = wp_check_filetype( $filename, $mimes );
    $ext         = $wp_filetype['ext'];
    $type        = $wp_filetype['type'];
    $proper_filename = $data['proper_filename'];

    return compact( 'ext', 'type', 'proper_filename' );

}

add_filter( 'wp_check_filetype_and_ext', 'rasm_wp_check_filetype_and_ext', 10, 4 );


// if ( ! function_exists( 'etlms_course_categories' ) ) {
//     function etlms_course_categories() {
//         $course_categories      = array();
//         $course_categories_term = tutils()->get_course_categories_term();
//         foreach ( $course_categories_term as $term ) {
//             $course_categories[ $term->term_id ] = $term->name;
//         }

//         return $course_categories;
//     }
// }

// if ( ! function_exists( 'etlms_course_authors' ) ) {
//     function etlms_course_authors() {
//         $course_authors = array();
//         $authors        = get_users( array( 'role__in' => array( 'author', tutor()->instructor_role ) ) );
//         foreach ( $authors as $author ) {
//             $course_authors[ $author->ID ] = $author->display_name;
//         }

//         return $course_authors;
//     }
// }


// Event Post Type

// add_action( 'init','rasm_event', 0 );

function rasm_event(){

    $labels = array(

        'name'               => esc_html__( 'Events', 'post Category general name', 'rasm' ),
        'singular_name'      => esc_html__( 'Event', 'post Category singular name', 'rasm' ),
        'menu_name'          => esc_html__( 'Events', 'admin menu', 'rasm' ),
        'name_admin_bar'     => esc_html__( 'Event', 'add new on admin bar', 'rasm' ),
        'add_new'            => esc_html__( 'Add New', 'Event', 'rasm' ),
        'add_new_item'       => esc_html__( 'Add New Event', 'rasm' ),
        'new_item'           => esc_html__( 'New Event', 'rasm' ),
        'edit_item'          => esc_html__( 'Edit Event', 'rasm' ),
        'view_item'          => esc_html__( 'View Event', 'rasm' ),
        'all_items'          => esc_html__( 'All Events', 'rasm' ),
        'search_items'       => esc_html__( 'Search Events', 'rasm' ),
        'parent_item_colon'  => esc_html__( 'Parent Events:', 'rasm' ),
        'not_found'          => esc_html__( 'No Events found.', 'rasm' ),
        'not_found_in_trash' => esc_html__( 'No Events found in Trash.', 'rasm' ),
    );

    $args = array(

        'labels'             => $labels,
        'description'        => esc_html__( 'Description.', 'rasm' ),
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => null,
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-list-view',
        'supports'           => array( 'title', 'thumbnail', 'editor', 'elementor' ),
        'rewrite'            => array( 'slug' => 'events' ),
        'menu_position' => 10,
    );

    register_post_type( 'rasm_event', $args );


    $labels = array(

        'name'                       => esc_html__( 'Categories', 'taxonomy general name', 'rasm' ),
        'singular_name'              => esc_html__( 'Category', 'taxonomy singular name', 'rasm' ),
        'search_items'               => esc_html__( 'Search Categorys', 'rasm' ),
        'popular_items'              => esc_html__( 'Popular Categorys', 'rasm' ),
        'all_items'                  => esc_html__( 'All Categorys', 'rasm' ),
        'parent_item'                => null,
        'parent_item_colon'          => null,
        'edit_item'                  => esc_html__( 'Edit Category', 'rasm' ),
        'update_item'                => esc_html__( 'Update Category', 'rasm' ),
        'add_new_item'               => esc_html__( 'Add New Category', 'rasm' ),
        'new_item_name'              => esc_html__( 'New Category Name', 'rasm' ),
        'separate_items_with_commas' => esc_html__( 'Separate Categorys with commas', 'rasm' ),
        'add_or_remove_items'        => esc_html__( 'Add or remove Categorys', 'rasm' ),
        'choose_from_most_used'      => esc_html__( 'Choose from the most used Categorys', 'rasm' ),
        'not_found'                  => esc_html__( 'No Categorys found.', 'rasm' ),
        'menu_name'                  => esc_html__( 'Categories', 'rasm' ),
    );



    $args = array(

        'hierarchical'          => true,
        'labels'                => $labels,
        'show_ui'               => true,
        'show_admin_column'     => true,
        'update_count_callback' => '_update_post_term_count',
        'query_var'             => true,
        'show_in_rest'          => true,
        'rewrite'               => array( 'slug' => 'event-category' ),
    );

    register_taxonomy( 'event_category', 'rasm_event', $args );



    // Add new taxonomy, NOT hierarchical (like tags)

    $labels = array(

        'name'                       => esc_html__( 'Tags', 'taxonomy general name', 'rasm' ),
        'singular_name'              => esc_html__( 'Tag', 'taxonomy singular name', 'rasm' ),
        'search_items'               => esc_html__( 'Search Tags', 'rasm' ),
        'popular_items'              => esc_html__( 'Popular Tags', 'rasm' ),
        'all_items'                  => esc_html__( 'All Tags', 'rasm' ),
        'parent_item'                => null,
        'parent_item_colon'          => null,
        'edit_item'                  => esc_html__( 'Edit Tag', 'rasm' ),
        'update_item'                => esc_html__( 'Update Tag', 'rasm' ),
        'add_new_item'               => esc_html__( 'Add New Tag', 'rasm' ),
        'new_item_name'              => esc_html__( 'New Tag Name', 'rasm' ),
        'separate_items_with_commas' => esc_html__( 'Separate Tags with commas', 'rasm' ),
        'add_or_remove_items'        => esc_html__( 'Add or remove Tags', 'rasm' ),
        'choose_from_most_used'      => esc_html__( 'Choose from the most used Tags', 'rasm' ),
        'not_found'                  => esc_html__( 'No Tags found.', 'rasm' ),
        'menu_name'                  => esc_html__( 'Tags', 'rasm' ),

    );

    $args = array(

        'hierarchical'          => false,
        'labels'                => $labels,
        'show_ui'               => true,
        'show_admin_column'     => true,
        'update_count_callback' => '_update_post_term_count',
        'query_var'             => true,
        'show_in_rest'          => true,
        'rewrite'               => array( 'slug' => 'event-tag' ),
    );

    register_taxonomy( 'event_tag', 'rasm_event', $args );
}

/**
 * Single Template
 */

// add_filter( 'single_template', 'rasm_core_template_redirect' );

if( ! function_exists( 'rasm_core_template_redirect' ) ){

    function rasm_core_template_redirect( $single_template ){
        global $post;

        if( $post ){

            if( $post->post_type == 'rasm_event' ){

                $single_template = RASM_CORE_PLUGIN_TEMP . 'single-rasm_event.php';

            }
        }

        return $single_template;
    }

}


/**
 * Archive Template
 */

// add_filter( 'archive_template', 'rasm_core_template_archive' );

if( ! function_exists( 'rasm_core_template_archive' ) ){

    function rasm_core_template_archive( $archive_template ){

        global $post;


        if( $post ){

            if( $post->post_type == 'rasm_event' ){

                $archive_template = RASM_CORE_PLUGIN_TEMP . 'archive-rasm_event.php';
            }
        }

        return $archive_template;
    }

}



// Add Image Size
add_image_size( 'rasm_85X85', 85, 85, true );
add_image_size( 'rasm_90X90', 90, 90, true );
add_image_size( 'rasm_387X280', 387, 280, true );
add_image_size( 'rasm_595X300', 595, 300, true );
add_image_size( 'rasm_595X428', 595, 428, true );
add_image_size( 'rasm_245X200', 245, 200, true );
add_image_size( 'rasm_110X100', 110, 100, true );
add_image_size( 'rasm_139X153', 139, 153, true );


remove_filter( 'render_block', 'wp_render_layout_support_flag', 10, 2 );
remove_filter( 'render_block', 'gutenberg_render_layout_support_flag', 10, 2 );
