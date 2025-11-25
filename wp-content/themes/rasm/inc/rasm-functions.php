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
    exit;
}

 // theme option callback
function rasm_opt( $id = null, $url = null ){
    global $rasm_opt;

    if( $id && $url ){

        if( isset( $rasm_opt[$id][$url] ) && $rasm_opt[$id][$url] ){
            return $rasm_opt[$id][$url];
        }
    }else{
        if( isset( $rasm_opt[$id] )  && $rasm_opt[$id] ){
            return $rasm_opt[$id];
        }
    }
}


// theme logo
function rasm_theme_logo() {
    // escaping allow html
    $allowhtml = array(
        'a'    => array(
            'href' => array()
        ),
        'span' => array(),
        'i'    => array(
            'class' => array()
        )
    );
    $siteUrl = home_url('/');
    if( has_custom_logo() ) {
        $custom_logo_id = get_theme_mod( 'custom_logo' );
        $siteLogo = '';
        $siteLogo .= '<a class="logo" href="'.esc_url( $siteUrl ).'">';
        $siteLogo .= rasm_img_tag( array(
            "class" => "img-fluid",
            "url"   => esc_url( wp_get_attachment_image_url( $custom_logo_id, 'full') )
        ) );
        $siteLogo .= '</a>';

        return $siteLogo;
    } elseif( !rasm_opt('rasm_text_title') && rasm_opt('rasm_site_logo', 'url' )  ){

        $siteLogo = '<img class="img-fluid" src="'.esc_url( rasm_opt('rasm_site_logo', 'url' ) ).'" alt="'.esc_attr__( 'logo', 'rasm' ).'" />';
        return '<a class="logo" href="'.esc_url( $siteUrl ).'">'.$siteLogo.'</a>';


    }elseif( rasm_opt('rasm_text_title') ){
        return '<h2 class="mb-0"><a class="logo" href="'.esc_url( $siteUrl ).'">'.wp_kses( rasm_opt('rasm_text_title'), $allowhtml ).'</a></h2>';
    }else{
        return '<h2 class="mb-0"><a class="logo" href="'.esc_url( $siteUrl ).'">'.esc_html( get_bloginfo('name') ).'</a></h2>';
    }
}

// custom meta id callback
function rasm_meta( $id = '' ){
    $value = get_post_meta( get_the_ID(), '_rasm_'.$id, true );
    return $value;
}


// Blog Date Permalink
function rasm_blog_date_permalink() {
    $year  = get_the_time('Y');
    $month_link = get_the_time('m');
    $day   = get_the_time('d');
    $link = get_day_link( $year, $month_link, $day);
    return $link;
}

//audio format iframe match
function rasm_iframe_match() {
    $audio_content = rasm_embedded_media( array('audio', 'iframe') );
    $iframe_match = preg_match("/\iframe\b/i",$audio_content, $match);
    return $iframe_match;
}


//Post embedded media
function rasm_embedded_media( $type = array() ){
    $content = do_shortcode( apply_filters( 'the_content', get_the_content() ) );
    $embed   = get_media_embedded_in_content( $content, $type );


    if( in_array( 'audio' , $type) ){
        if( count( $embed ) > 0 ){
            $output = str_replace( '?visual=true', '?visual=false', $embed[0] );
        }else{
           $output = '';
        }

    }else{
        if( count( $embed ) > 0 ){
            $output = $embed[0];
        }else{
           $output = '';
        }
    }
    return $output;
}


// WP post link pages
function rasm_link_pages(){
    wp_link_pages( array(
        'before'      => '<div class="page-links"><span class="page-links-title">' . esc_html__( 'Pages:', 'rasm' ) . '</span>',
        'after'       => '</div>',
        'link_before' => '<span>',
        'link_after'  => '</span>',
        'pagelink'    => '<span class="screen-reader-text">' . esc_html__( 'Page', 'rasm' ) . ' </span>%',
        'separator'   => '<span class="screen-reader-text">, </span>',
    ) );
}


// Data Background image attr
function rasm_data_bg_attr( $imgUrl = '' ){
    return 'data-bg-img="'.esc_url( $imgUrl ).'"';
}

// image alt tag
function rasm_image_alt( $url = '' ){
    if( $url != '' ){
        // attachment id by url
        $attachmentid = attachment_url_to_postid( esc_url( $url ) );
       // attachment alt tag
        $image_alt = get_post_meta( esc_html( $attachmentid ) , '_wp_attachment_image_alt', true );
        if( $image_alt ){
            return $image_alt ;
        }else{
            $filename = pathinfo( esc_url( $url ) );
            $alt = str_replace( '-', ' ', $filename['filename'] );
            return $alt;
        }
    }else{
       return;
    }
}


// Flat Content wysiwyg output with meta key and post id

function rasm_get_textareahtml_output( $content ) {
    global $wp_embed;

    $content = $wp_embed->autoembed( $content );
    $content = $wp_embed->run_shortcode( $content );
    $content = wpautop( $content );
    $content = do_shortcode( $content );

    return $content;
}

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */

function rasm_pingback_header() {
    if ( is_singular() && pings_open() ) {
        echo '<link rel="pingback" href="', esc_url( get_bloginfo( 'pingback_url' ) ), '">';
    }
}
add_action( 'wp_head', 'rasm_pingback_header' );


// Excerpt More
function rasm_excerpt_more( $more ) {
    return '...';
}

add_filter( 'excerpt_more', 'rasm_excerpt_more' );


// rasm comment template callback
function rasm_comment_callback( $comment, $args, $depth ) {
        $add_below = 'comment';
    ?>
    <li <?php comment_class( array('th-comment-item') ); ?>>
        <div id="comment-<?php comment_ID() ?>" class="th-post-comment">
            <?php
                if( get_avatar( $comment, 100 )  ) :
            ?>
            <!-- Author Image -->
            <div class="comment-avater">
                <?php
                    if ( $args['avatar_size'] != 0 ) {
                        echo get_avatar( $comment, 110 );
                    }
                ?>
            </div>
            <!-- Author Image -->
            <?php endif; ?>
            <!-- Comment Content -->
            <div class="comment-content">
                <div class="">
                    <h3 class="name"><?php echo esc_html( ucwords( get_comment_author() ) ); ?></h3>
                    <span class="commented-on"><?php printf( esc_html__('%1$s %2$s', 'rasm'), get_comment_date(), get_the_time() ); ?></span>
                </div>
                <p class="text"><?php echo get_comment_text(); ?></p>
                <div class="reply_and_edit">
                    <?php
                        $reply_text = wp_kses_post( '<i class="fas fa-reply"></i> Reply', 'rasm' );

                        $edit_reply_text = wp_kses_post( '<i class="fas fa-pencil-alt"></i> Edit', 'rasm' );

                        comment_reply_link(array_merge( $args, array( 'add_below' => $add_below, 'depth' => 3, 'max_depth' => 5, 'reply_text' => $reply_text ) ) );
                    ?>  
                </div>
                <?php if ( $comment->comment_approved == '0' ) : ?>
                <p class="comment-awaiting-moderation"><?php esc_html_e( 'Your comment is awaiting moderation.', 'rasm' ); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <!-- Comment Content -->
<?php
}

//body class
add_filter( 'body_class', 'rasm_body_class' );
function rasm_body_class( $classes ) {
    if( class_exists('ReduxFramework') ) {
        $rasm_blog_single_sidebar = rasm_opt('rasm_blog_single_sidebar');
        if( ($rasm_blog_single_sidebar != '2' && $rasm_blog_single_sidebar != '3' ) || ! is_active_sidebar('rasm-blog-sidebar') ) {
            $classes[] = 'no-sidebar';
        }
        $new_class = is_page() ? rasm_meta('custom_body_class') : null;

        if ( $new_class ) {
            $classes[] = $new_class;
        }
    } else {
        if( !is_active_sidebar('rasm-blog-sidebar') ) {
            $classes[] = 'no-sidebar';
        }
    }
    $classes[] = 'dark-theme';
    return $classes;
}

//Global Footer
function rasm_footer_global_option(){
    // Rasm Widget Enable Disable
    if( class_exists( 'ReduxFramework' ) ){
        $rasm_footer_widget_enable = rasm_opt( 'rasm_footerwidget_enable' );
        $rasm_footer_bottom_active = rasm_opt( 'rasm_disable_footer_bottom' );
    }else{
        $rasm_footer_widget_enable = '';
        $rasm_footer_bottom_active = '1';
    }
    $allowhtml = array(
        'p'         => array(
            'class'     => array()
        ),
        'i'         => array(
            'class'     => array()
        ),
        'span'      => array(
            'class'     => array(),
        ),
        'a'         => array(
            'href'      => array(),
            'title'     => array(),
            'class'     => array(),
        ),
        'br'        => array(),
        'em'        => array(),
        'strong'    => array(),
        'b'         => array(),
    );
    if( $rasm_footer_widget_enable == '1' || $rasm_footer_bottom_active == '1' ){
        echo '<!---footer-wrapper start-->';
        echo '<footer class="footer-wrapper footer-layout1 prebuilt-footer">';
            if( $rasm_footer_widget_enable == '1' ){
                if( ( is_active_sidebar( 'rasm-footer-1' ) || is_active_sidebar( 'rasm-footer-2' ) || is_active_sidebar( 'rasm-footer-3' ) )) {
                    echo '<div class="widget-area">';
                        echo '<div class="container">';
                                echo '<div class="row justify-content-between">';
                                    if( is_active_sidebar( 'rasm-footer-1' )){
                                    dynamic_sidebar( 'rasm-footer-1' ); 
                                    }
                                    if( is_active_sidebar( 'rasm-footer-2' )){
                                    dynamic_sidebar( 'rasm-footer-2' ); 
                                    }
                                    if( is_active_sidebar( 'rasm-footer-3' )){
                                    dynamic_sidebar( 'rasm-footer-3' ); 
                                    } 
                                    if( is_active_sidebar( 'rasm-footer-4' )){
                                    dynamic_sidebar( 'rasm-footer-4' ); 
                                    }  
                                echo '</div>';
                        echo '</div>';
                    echo '</div>';
                }
            }

            if( $rasm_footer_bottom_active == '1' ){
                echo '<div class="copyright-wrap">';
                    echo '<div class="container">';
                        echo '<div class="row align-items-center">';
                            echo '<div class="col-lg-6">';
                                echo '<p class="copyright-text">'.wp_kses( rasm_opt( 'rasm_copyright_text' ), $allowhtml ).'</p>';
                            echo '</div>';
                            echo '<div class="col-lg-6">';
                                echo '<div class="footer-links">';
                                    wp_nav_menu( array(
                                        "theme_location"    => 'footer-menu',
                                        "container"         => '',
                                        "menu_class"        => ''
                                    ) ); 
                                echo '</div>';
                            echo '</div>';
                        echo '</div>';
                            
                    echo '</div>';
                echo '</div>';
            }

            echo '<div class="shape-mockup" data-top="0%" data-left="0%">';
                echo rasm_img_tag( array(
                    "url"   => rasm_opt('rasm_footer_shape', 'url'),
                ) );
            echo '</div>';
            echo '<div class="shape-mockup" data-bottom="12%" data-right="0%">';
                echo rasm_img_tag( array(
                    "url"   => rasm_opt('rasm_footer_shape2', 'url'),
                ) );
            echo '</div>';

        echo '</footer>';
        echo '<!---footer-wrapper end-->';
    }
}

// Social link
function rasm_social_icon(){
    $rasm_social_icon = rasm_opt( 'rasm_social_links' );
    if( ! empty( $rasm_social_icon ) && isset( $rasm_social_icon ) ){
        foreach( $rasm_social_icon as $social_icon ){
                echo '<a href="'.esc_url( $social_icon['url'] ).'"><i class="'.esc_attr( $social_icon['title'] ).'"></i>'.esc_attr( $social_icon['description'] ).'</a>';
        }
    }
}


// global header
function rasm_global_header_option() {

    if( class_exists( 'ReduxFramework' ) ){ ?>
        <header class="th-header header-layout1 prebuilt">
        <?php
        if(rasm_opt( 'rasm_header_sticky_switcher' )){
            $sticky_class  = 'yes-sticky';
        }else{
            $sticky_class  = 'no-sticky';
        }
        echo rasm_header_cart_offcanvas();
        echo rasm_header_offcanvas();
        echo rasm_mobile_menu();
        echo rasm_search_box();

        echo rasm_header_menu_topbar();
        ?>
            <div class="sticky-wrapper <?php echo esc_attr( $sticky_class ); ?>">
                <!-- Main Menu Area -->
                <div class="menu-area">
                    <div class="container th-container">
                        <div class="row align-items-center justify-content-between">
                            <div class="col-auto">
                                <div class="header-logo">
                                    <?php echo rasm_theme_logo(); ?>
                                </div>
                            </div>
                            <div class="col-auto me-xl-auto">
                                <nav class="main-menu d-none d-lg-inline-block">
                                    <?php 
                                        wp_nav_menu( array(
                                            "theme_location"    => 'primary-menu',
                                            "container"         => '',
                                            "menu_class"        => ''
                                        ) ); 
                                    ?>
                                </nav>
                                <button class="th-menu-toggle d-inline-block d-lg-none"><i class="far fa-bars"></i></button>
                            </div>
                            <div class="col-auto d-none d-xl-block">
                                <div class="header-button">
                                    <?php if(!empty(rasm_opt( 'rasm_header_search_switcher' )) ): ?>
                                        <button type="button" class="icon-btn searchBoxToggler"><i class="far fa-search"></i></button>
                                    <?php endif; ?> 
                                    <?php if(!empty(rasm_opt( 'rasm_header_cart_switcher' )) ): 
                                            if( class_exists( 'woocommerce' ) ):
                                                global $woocommerce;
                                                if( ! empty( $woocommerce->cart->cart_contents_count ) ){
                                                    $count = $woocommerce->cart->cart_contents_count;
                                                }else{
                                                    $count = "0";
                                                }
                                        ?>
                                        <button type="button" class="icon-btn sideMenuToggler2">
                                            <i class="fa-light fa-cart-shopping"></i>
                                            <span class="badge"><?php echo esc_html( $count ) ?></span>
                                        </button>
                                    <?php endif; endif; ?>
                                    <?php if(!empty(rasm_opt( 'rasm_header_offcanvas_switcher' )) ): ?>
                                        <a href="#" class="icon-btn sideMenuToggler"><i class="far fa-bars"></i></a>
                                    <?php endif; ?> 
                                    <?php if(!empty(rasm_opt( 'rasm_btn_switcher' )) && !empty(rasm_opt( 'rasm_btn_text' )) ): ?>
                                        <a href="<?php echo esc_url(rasm_opt( 'rasm_btn_url' )) ?>" class="th-btn th_btn"><?php echo wp_kses_post(rasm_opt( 'rasm_btn_text' )) ?></a>
                                    <?php endif; ?> 
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="logo-bg"></div>
                </div>
            </div>

        </header>
    <?php
    }else{
        echo rasm_global_header();
    }
}

if( ! function_exists( 'rasm_header_menu_topbar' ) ){
    function rasm_header_menu_topbar(){
        if( class_exists( 'ReduxFramework' ) ){
            $rasm_header_topbar_switcher  = rasm_opt( 'rasm_header_topbar_switcher' );
            $rasm_show_social_switcher    = rasm_opt( 'rasm_header_social_switcher' );
        }else{
            $rasm_header_topbar_switcher  = '';
            $rasm_show_social_switcher    = '';
        }

        if( $rasm_header_topbar_switcher ){

            $phone     = rasm_opt( 'rasm_topbar_phone' );
            $email     = rasm_opt( 'rasm_topbar_email' );

            $email          = is_email( $email );

            $replace        = array(' ','-',' - ');
            $replace_phoone = array(' ','-',' - ', '(', ')');
            $with           = array('','','');

            $phoneurl       = str_replace( $replace_phoone, $with, $phone );
            $emailurl       = str_replace( $replace, $with, $email );
            ?>
            <div class="header-top">
                <div class="container th-container">
                    <div class="row justify-content-end justify-content-lg-between align-items-center gy-2">
                        <div class="col-auto d-none d-lg-block">
                            <div class="header-links">
                                <ul>
                                    <?php if(!empty($phone) ): ?>
                                        <li><?php echo wp_kses_post(rasm_opt('rasm_topbar_phone_icon')); ?><a href="<?php echo esc_attr( 'tel:'.$phoneurl ) ?>"><?php echo esc_html( $phone ); ?></a></li>
                                    <?php endif; ?>
                                    <?php if(!empty($email) ): ?>
                                        <li><?php echo wp_kses_post(rasm_opt('rasm_topbar_email_icon')); ?><a href="<?php echo esc_attr('mailto:' . $emailurl); ?>"><?php echo esc_html( $email ); ?></a></li>
                                    <?php endif; ?>
                                    <?php if(!empty(rasm_opt( 'rasm_topbar_office' )) ): ?>
                                        <li><?php echo wp_kses_post(rasm_opt('rasm_topbar_office_icon') . rasm_opt( 'rasm_topbar_office' )); ?></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="social-links"><span class="social-title"><?php echo esc_html(rasm_opt( 'rasm_header_topbar_social_text' )); ?></span>
                                <?php if(!empty($rasm_show_social_switcher) ): ?>
                                    <?php echo rasm_social_icon(); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
         
        <?php
        }
    }
}

// rasm woocommerce breadcrumb
function rasm_woo_breadcrumb( $args ) {
    return array(
        'delimiter'   => '',
        'wrap_before' => '<ul class="breadcumb-menu">',
        'wrap_after'  => '</ul>',
        'before'      => '<li>',
        'after'       => '</li>',
        'home'        => _x( 'Home', 'breadcrumb', 'rasm' ),
    );
}

add_filter( 'woocommerce_breadcrumb_defaults', 'rasm_woo_breadcrumb' );

function rasm_custom_search_form( $class ) {
    echo '<!-- Search Form -->';

    echo '<form role="search" method="get" action="'.esc_url( home_url( '/' ) ).'" class="'.esc_attr( $class ).'">';
        echo '<label class="searchIcon">';
            echo rasm_img_tag( array(
                "url"   => esc_url( get_theme_file_uri( '/assets/img/search-2.svg' ) ),
                "class" => "svg"
            ) );
            echo '<input value="'.esc_html( get_search_query() ).'" name="s" required type="search" placeholder="'.esc_attr__('What are you looking for?', 'rasm').'">';
        echo '</label>';
    echo '</form>';
    echo '<!-- End Search Form -->';
}



//Fire the wp_body_open action.
if ( ! function_exists( 'wp_body_open' ) ) {
    function wp_body_open() {
        do_action( 'wp_body_open' );
    }
}

//Remove Tag-Clouds inline style
add_filter( 'wp_generate_tag_cloud', 'rasm_remove_tagcloud_inline_style',10,1 );
function rasm_remove_tagcloud_inline_style( $input ){
   return preg_replace('/ style=("|\')(.*?)("|\')/','',$input );
}

/* This code filters the Categories archive widget to include the post count inside the link */
add_filter( 'wp_list_categories', 'rasm_cat_count_span' );
function rasm_cat_count_span( $links ) {
    $links = str_replace('</a> (', '</a> <span class="category-number">', $links);
    $links = str_replace(')', '</span>', $links);
    return $links;
}

/* This code filters the Archive widget to include the post count inside the link */
add_filter( 'get_archives_link', 'rasm_archive_count_span' );
function rasm_archive_count_span( $links ) {
    $links = str_replace('</a>&nbsp;(', '</a> <span class="category-number">', $links);
    $links = str_replace(')', '</span>', $links);
    return $links;
}

//header search box
if(! function_exists('rasm_search_box')){
    function rasm_search_box(){
        echo '<div class="popup-search-box d-none d-lg-block">';
            echo '<button class="searchClose"><i class="fal fa-times"></i></button>';
            echo '<form role="search" method="get" action="'.esc_url( home_url( '/' ) ).'">';
                echo '<input value="'.esc_html( get_search_query() ).'" name="s" required type="search" placeholder="'.esc_attr__('What are you looking for?', 'rasm').'">';
                echo '<button type="submit"><i class="fal fa-search"></i></button>';
            echo '</form>';
        echo '</div>';
    }
}


// Rasm Default Header
if( ! function_exists( 'rasm_global_header' ) ){
    function rasm_global_header(){ ?>

        <!--Mobile menu & Search box-->
        <?php 
        echo rasm_search_box(); 
        echo rasm_mobile_menu(); 
        
        ?>

        <!--======== Header ========-->
        <header class="th-header header-layout1 unittest-header">
            <div class="sticky-wrapper">
                    <div class="menu-area">
                        <div class="container">
                            <div class="row gx-20 align-items-center justify-content-between">

                                <div class="col-auto">
                                    <div class="header-logo">
                                       <?php echo rasm_theme_logo(); ?>
                                    </div>
                                </div>

                                <div class="col-auto">
                                    <?php
                                    if( has_nav_menu( 'primary-menu' ) ) { ?>
                                        <nav class="main-menu d-none d-lg-inline-block">
                                            <?php
                                            wp_nav_menu( array(
                                                "theme_location"    => 'primary-menu',
                                                "container"         => '',
                                                "menu_class"        => ''
                                            ) ); ?>
                                        </nav>
                                    <?php } ?>                                   
                                    </nav>
                                    <button type="button" class="th-menu-toggle d-inline-block d-lg-none"><i class="far fa-bars"></i></button>
                                </div>
                                <div class="col-auto d-none d-xl-block">
                                    <div class="header-button">
                                        <button type="button" class="icon-btn searchBoxToggler"><i class="far fa-search"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="menu-bg"></div>
            </div>
        </header>
    <?php
    }
}


//header Offcanvas
if( ! function_exists( 'rasm_header_offcanvas' ) ){
    function rasm_header_offcanvas(){
    ?>
    <div class="sidemenu-wrapper d-none d-lg-block ">
        <div class="sidemenu-content bg-black2">
            <button class="closeButton sideMenuCls"><i class="far fa-times"></i></button>
            <?php 
                if(is_active_sidebar('rasm-offcanvas')){
                    dynamic_sidebar( 'rasm-offcanvas' );
                }else{
                    echo '<h4 class="widget_title text-white">No Widget Added </h4>';
                    echo '<p>Please add some widget in Offcanvs Sidebar</p>';
                }
            ?>
        </div>
    </div>
    
<?php
    }
}

//header Cart Offcanvas
if( ! function_exists( 'rasm_header_cart_offcanvas' ) ){
    function rasm_header_cart_offcanvas(){
        ?>
        <div class="sidemenu-wrapper shopping-cart d-none d-lg-block ">
            <div class="sidemenu-content">
                <button class="closeButton sideMenuCls"><i class="far fa-times"></i></button>
                <div class="widget woocommerce widget_shopping_cart">
                    <h3 class="widget_title"><?php echo esc_html__( 'Shopping cart', 'rasm' ); ?></h3>
                    <div class="widget_shopping_cart_content">
                    <?php woocommerce_mini_cart(); ?>
                    </div>
                </div>
            </div>
        </div>

    <?php
    }
}

// mobile logo
function rasm_mobile_logo() {
    $logo_url = rasm_opt('rasm_mobile_logo', 'url' );
    $mobile_menu = '';
    if( !empty($logo_url )){
        $mobile_menu = '<div class="mobile-logo"><a href="'.home_url('/').'"><img src="'.esc_url($logo_url).'" alt="'.esc_attr__( 'logo', 'rasm' ).'"></a></div>';
    }else{
        $mobile_menu .= '<div class="mobile-logo">';
        $mobile_menu .= rasm_theme_logo();
        $mobile_menu .= '</div>';
    }

    return $mobile_menu;
 }

//header Mobile Menu
if( ! function_exists( 'rasm_mobile_menu' ) ){
    function rasm_mobile_menu(){
    ?>
    <div class="th-menu-wrapper">
        <div class="th-menu-area text-center">
            <button class="th-menu-toggle"><i class="fal fa-times"></i></button>
            <?php  if( class_exists('ReduxFramework') ):?>
                <?php 
                    if(!empty(rasm_opt('rasm_menu_menu_show') )){
                        echo rasm_mobile_logo(); 
                    }
                ?>
            <?php else: ?>
                <div class="mobile-logo">
                    <?php echo rasm_theme_logo(); ?>
                </div>
            <?php endif; ?>
            <div class="th-mobile-menu">
                <?php 
                    if( has_nav_menu( 'primary-menu' ) ){
                        wp_nav_menu( array(
                            "theme_location"    => 'primary-menu',
                            "container"         => '',
                            "menu_class"        => ''
                        ) );
                    }
                ?>
            </div>
        </div>
    </div>

<?php
    }
}



// Blog post views function
function rasm_setPostViews( $postID ) {
    $count_key  = 'post_views_count';
    $count      = get_post_meta( $postID, $count_key, true );
    if( $count == '' ){
        $count = 0;
        delete_post_meta( $postID, $count_key );
        add_post_meta( $postID, $count_key, '0' );
    }else{
        $count++;
        update_post_meta( $postID, $count_key, $count );
    }
}

function rasm_getPostViews( $postID ){
    $count_key  = 'post_views_count';
    $count      = get_post_meta( $postID, $count_key, true );
    if( $count == '' ){
        delete_post_meta( $postID, $count_key );
        add_post_meta( $postID, $count_key, '0' );
        return __( '0', 'rasm' );
    }
    return $count;
}


// Add Extra Class On Comment Reply Button
function rasm_custom_comment_reply_link( $content ) {
    $extra_classes = 'reply-btn';
    return preg_replace( '/comment-reply-link/', 'comment-reply-link ' . $extra_classes, $content);
}

add_filter('comment_reply_link', 'rasm_custom_comment_reply_link', 99);

// Add Extra Class On Edit Comment Link
function rasm_custom_edit_comment_link( $content ) {
    $extra_classes = 'reply-btn';
    return preg_replace( '/comment-edit-link/', 'comment-edit-link ' . $extra_classes, $content);
}

add_filter('edit_comment_link', 'rasm_custom_edit_comment_link', 99);


function rasm_post_classes( $classes, $class, $post_id ) {
    if ( get_post_type() === 'post' ) {
        $classes[] = "th-blog blog-single has-post-thumbnail";
    }elseif( get_post_type() === 'product' ){
        // Return Class
    }elseif( get_post_type() === 'page' ){
        $classes[] = "page--item";
    }
    
    return $classes;
}
add_filter( 'post_class', 'rasm_post_classes', 10, 3 );

// Contact form 7
add_filter('wpcf7_autop_or_not', '__return_false');