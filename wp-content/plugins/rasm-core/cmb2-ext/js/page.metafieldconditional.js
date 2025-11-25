(function($){
    "use strict";
    
    let $rasm_page_breadcrumb_area      = $("#_rasm_page_breadcrumb_area");
    let $rasm_page_settings             = $("#_rasm_page_breadcrumb_settings");
    let $rasm_page_breadcrumb_image     = $("#_rasm_breadcumb_image");
    let $rasm_page_title                = $("#_rasm_page_title");
    let $rasm_page_title_settings       = $("#_rasm_page_title_settings");

    if( $rasm_page_breadcrumb_area.val() == '1' ) {
        $(".cmb2-id--rasm-page-breadcrumb-settings").show();
        if( $rasm_page_settings.val() == 'global' ) {
            $(".cmb2-id--rasm-breadcumb-image").hide();
            $(".cmb2-id--rasm-page-title").hide();
            $(".cmb2-id--rasm-page-title-settings").hide();
            $(".cmb2-id--rasm-custom-page-title").hide();
            $(".cmb2-id--rasm-page-breadcrumb-trigger").hide();
        } else {
            $(".cmb2-id--rasm-breadcumb-image").show();
            $(".cmb2-id--rasm-page-title").show();
            $(".cmb2-id--rasm-page-breadcrumb-trigger").show();
    
            if( $rasm_page_title.val() == '1' ) {
                $(".cmb2-id--rasm-page-title-settings").show();
                if( $rasm_page_title_settings.val() == 'default' ) {
                    $(".cmb2-id--rasm-custom-page-title").hide();
                } else {
                    $(".cmb2-id--rasm-custom-page-title").show();
                }
            } else {
                $(".cmb2-id--rasm-page-title-settings").hide();
                $(".cmb2-id--rasm-custom-page-title").hide();
    
            }
        }
    } else {
        $rasm_page_breadcrumb_area.parents('.cmb2-id--rasm-page-breadcrumb-area').siblings().hide();
    }


    // breadcrumb area
    $rasm_page_breadcrumb_area.on("change",function(){
        if( $(this).val() == '1' ) {
            $(".cmb2-id--rasm-page-breadcrumb-settings").show();
            if( $rasm_page_settings.val() == 'global' ) {
                $(".cmb2-id--rasm-breadcumb-image").hide();
                $(".cmb2-id--rasm-page-title").hide();
                $(".cmb2-id--rasm-page-title-settings").hide();
                $(".cmb2-id--rasm-custom-page-title").hide();
                $(".cmb2-id--rasm-page-breadcrumb-trigger").hide();
            } else {
                $(".cmb2-id--rasm-breadcumb-image").show();
                $(".cmb2-id--rasm-page-title").show();
                $(".cmb2-id--rasm-page-breadcrumb-trigger").show();
        
                if( $rasm_page_title.val() == '1' ) {
                    $(".cmb2-id--rasm-page-title-settings").show();
                    if( $rasm_page_title_settings.val() == 'default' ) {
                        $(".cmb2-id--rasm-custom-page-title").hide();
                    } else {
                        $(".cmb2-id--rasm-custom-page-title").show();
                    }
                } else {
                    $(".cmb2-id--rasm-page-title-settings").hide();
                    $(".cmb2-id--rasm-custom-page-title").hide();
        
                }
            }
        } else {
            $(this).parents('.cmb2-id--rasm-page-breadcrumb-area').siblings().hide();
        }
    });

    // page title
    $rasm_page_title.on("change",function(){
        if( $(this).val() == '1' ) {
            $(".cmb2-id--rasm-page-title-settings").show();
            if( $rasm_page_title_settings.val() == 'default' ) {
                $(".cmb2-id--rasm-custom-page-title").hide();
            } else {
                $(".cmb2-id--rasm-custom-page-title").show();
            }
        } else {
            $(".cmb2-id--rasm-page-title-settings").hide();
            $(".cmb2-id--rasm-custom-page-title").hide();

        }
    });

    //page settings
    $rasm_page_settings.on("change",function(){
        if( $(this).val() == 'global' ) {
            $(".cmb2-id--rasm-breadcumb-image").hide();
            $(".cmb2-id--rasm-page-title").hide();
            $(".cmb2-id--rasm-page-title-settings").hide();
            $(".cmb2-id--rasm-custom-page-title").hide();
            $(".cmb2-id--rasm-page-breadcrumb-trigger").hide();
        } else {
            $(".cmb2-id--rasm-breadcumb-image").show();
            $(".cmb2-id--rasm-page-title").show();
            $(".cmb2-id--rasm-page-breadcrumb-trigger").show();
    
            if( $rasm_page_title.val() == '1' ) {
                $(".cmb2-id--rasm-page-title-settings").show();
                if( $rasm_page_title_settings.val() == 'default' ) {
                    $(".cmb2-id--rasm-custom-page-title").hide();
                } else {
                    $(".cmb2-id--rasm-custom-page-title").show();
                }
            } else {
                $(".cmb2-id--rasm-page-title-settings").hide();
                $(".cmb2-id--rasm-custom-page-title").hide();
    
            }
        }
    });

    // page title settings
    $rasm_page_title_settings.on("change",function(){
        if( $(this).val() == 'default' ) {
            $(".cmb2-id--rasm-custom-page-title").hide();
        } else {
            $(".cmb2-id--rasm-custom-page-title").show();
        }
    });
    
})(jQuery);