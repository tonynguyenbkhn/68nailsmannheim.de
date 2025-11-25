<?php

use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Repeater;
use \Elementor\Utils;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Text_Shadow;
use \Elementor\Group_Control_Border;
use \Elementor\Group_Control_Box_Shadow;
/**
 *
 * Header Widget .
 *
 */
class Rasm_Header extends Widget_Base {

	public function get_name() {
		return 'rasmheader';
	}
	public function get_title() {
		return __( 'Header', 'rasm' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'rasm_header_elements' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'layout_section',
			[
				'label' 	=> __( 'Header', 'rasm' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );

        $this->add_control(
			'layout_style',
			[
				'label' 	=> __( 'Layout Style', 'rasm' ),
				'type' 		=> Controls_Manager::SELECT,
				'options' 	=> [
					'1' => __( 'Style One', 'rasm' ),
					'2' => __( 'Style Two', 'rasm' ),
					'3' => __( 'Style Three', 'rasm' ),
					'4' => __( 'Style Four', 'rasm' ),
					'5' => __( 'Style Five', 'rasm' ),
					'6' => __( 'Style Six', 'rasm' ),
					'7' => __( 'Style Seven', 'rasm' ),
					'8' => __( 'Style Eight', 'rasm' ),
				],
				'default' => '1',
			]
        );

		$this->add_control(
			'show_top_bar',
			[
				'label' 		=> __( 'Show Top Bar?', 'rasm' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Show', 'rasm' ),
				'label_off' 	=> __( 'Hide', 'rasm' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
			]
		);

		$this->add_control(
			'topbar_email_icon',
			[
				'label' 		=> __( 'Email Icon', 'rasm' ),
				'type' 			=> Controls_Manager::TEXT,
				'label_block' 	=> true,
				'default' 		=> '<i class="fa-thin fa-envelope"></i>',
				'condition'		=> [ 
					'show_top_bar'  => ['yes'],
					'layout_style' => ['1','2','4','5','7','8']
				],
			]
		);
		$this->add_control(
			'topbar_email_label',
			[
				'label' 		=> __( 'Email Label', 'rasm' ),
				'type' 			=> Controls_Manager::TEXT,
				'label_block' 	=> true,
				'default' 		=> 'Email',
				'condition'		=> [ 
					'show_top_bar'  => ['yes'],
					'layout_style' => ['2']
				],
			]
		);

		$this->add_control(
			'topbar_email',
			[
				'label' 	=> __( 'Email Address', 'rasm' ),
				'type' 		=> Controls_Manager::TEXT,
				'default' 	=> __( 'info@rasm.com', 'rasm' ),
				'label_block' => true,
				'separator'		=> 'after',
				'condition'		=> [ 
					'show_top_bar'  => ['yes'],
					'layout_style' => ['1','2','4','5','7','8']
				],
			]
		);

		$this->add_control(
			'topbar_phone_icon',
			[
				'label' 		=> __( 'Phone Icon', 'rasm' ),
				'type' 			=> Controls_Manager::TEXT,
				'label_block' 	=> true,
				'default' 		=> '<i class="fa-thin fa-phone"></i>',
				'condition'		=> [ 
					'show_top_bar'  => ['yes'],
					'layout_style' => ['1','2','4','5','7','8']
				],
			]
		);
		$this->add_control(
			'topbar_phone_label',
			[
				'label' 		=> __( 'Phone Label', 'rasm' ),
				'type' 			=> Controls_Manager::TEXT,
				'label_block' 	=> true,
				'default' 		=> 'Phone',
				'condition'		=> [ 
					'show_top_bar'  => ['yes'],
					'layout_style' => ['2']
				],
			]
		);

		$this->add_control(
			'topbar_phone',
			[
				'label' 	=> __( 'Phone Number', 'rasm' ),
				'type' 		=> Controls_Manager::TEXT,
				'default' 	=> __( '(+468) 254 762 443', 'rasm' ),
				'label_block' => true,
				'separator'		=> 'after',
				'condition'		=> [ 
					'show_top_bar'  => ['yes'], 
					'layout_style' => ['1','2','4','5','7','8']
				],
			]
		);

		$this->add_control(
			'office_hours_icon',
			[
				'label' 		=> __( 'Office Hours Iocn', 'rasm' ),
				'type' 			=> Controls_Manager::TEXT,
				'label_block' 	=> true,
				'default' 		=> '<i class="fa-light fa-clock"></i>',
				'condition'		=> [ 
					'show_top_bar'  => ['yes'],
					'layout_style' => ['1','2','4','5','7','8']
					// 'layout_style' => ['2']
				],
			]
		);
		$this->add_control(
			'office_hours_label',
			[
				'label' 		=> __( 'Office Hours Label', 'rasm' ),
				'type' 			=> Controls_Manager::TEXT,
				'label_block' 	=> true,
				'default' 		=> 'Office Hours',
				'condition'		=> [ 
					'show_top_bar'  => ['yes'],
					'layout_style' => ['2']
				],
			]
		);
		
		$this->add_control(
			'office_hours',
			[
				'label' 	=> __( 'Office Hours', 'rasm' ),
				'type' 		=> Controls_Manager::TEXT,
				'default' 	=> __( 'Mon - Sat: 8am - 15pm Sunday Off', 'rasm' ),
				'label_block' => true,
				'separator'		=> 'after',
				'condition'		=> [ 
					'show_top_bar'  => ['yes'],
					'layout_style' => ['1','2','4','5','7','8']
					// 'layout_style' => ['2']
				],
			]
		);
		$this->add_control(
			'location',
			[
				'label' 	=> __( 'Location', 'rasm' ),
				'type' 		=> Controls_Manager::TEXT,
				'default' 	=> __( '25 Street, 145 City Town, USA', 'rasm' ),
				'label_block' => true,
				'separator'		=> 'after',
				'condition'		=> [ 
					'show_top_bar'  => ['yes'],
					'layout_style' => ['1']
				],
			]
		);
		$this->add_control(
			'location_icon',
			[
				'label' 		=> __( 'Location Iocn', 'rasm' ),
				'type' 			=> Controls_Manager::TEXT,
				'label_block' 	=> true,
				'default' 		=> '<i class="fal fa-location-dot"></i>',
				'condition'		=> [ 
					'show_top_bar'  => ['yes'],
					'layout_style' => ['1']
				],
			]
		);

		//Social 
		$this->add_control(
			'show_social',
			[
				'label' 		=> __( 'Show Social?', 'rasm' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Show', 'rasm' ),
				'label_off' 	=> __( 'Hide', 'rasm' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
				'separator'		=> 'before',
				'condition'		=> [ 
					'show_top_bar'  => ['yes'],
					'layout_style' => ['1','2','4','5','7','8']
				],
			]
		);

		$this->add_control(
			'social_text',
			[
				'label' 	=> __( 'Social Text', 'rasm' ),
				'type' 		=> Controls_Manager::TEXT,
				'default' 	=> __( 'Follow Us On:', 'rasm' ),
				'label_block' => true,
				'condition'		=> [ 
					'show_social'  => 'yes',
					'show_top_bar'  => ['yes'],
					'layout_style' => ['1','2','4','5','7','8']
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'social_icon',
			[
				'label' 	=> __( 'Social Icon', 'rasm' ),
				'type' 		=> Controls_Manager::ICONS,
				'default' 	=> [
					'value' 	=> 'fab fa-facebook-f',
					'library' 	=> 'solid',
				],
			]
		);

		$repeater->add_control(
			'icon_link',
			[
				'label' 		=> __( 'Link', 'rasm' ),
				'type' 			=> Controls_Manager::URL,
				'placeholder' 	=> __( 'https://your-link.com', 'rasm' ),
				'show_external' => true,
				'default' 		=> [
					'url' 			=> '#',
					'is_external' 	=> false,
					'nofollow' 		=> true,
				],
			]
		);

		$this->add_control(
			'social_icon_list',
			[
				'label' 		=> __( 'Social Icon', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'social_icon' => __( 'Add Social Icon','rasm' ),
					],
				],
				'condition'		=> [ 
					'show_social'  => 'yes',
					'show_top_bar'  => ['yes'],
					'layout_style' => ['1','2','4','5','7','8']
				],
			]
		);

		$this->add_control(
			'logo_image',

			[
				'label' 		=> __( 'Upload Logo', 'rasm' ),
				'type' 			=> Controls_Manager::MEDIA,
			]
		);		

		$menus = $this->rasm_menu_select();
		$menus2 = $this->rasm_menu_select2();

		if( !empty( $menus ) ){
	        $this->add_control(
				'rasm_menu_select',
				[
					'label'     	=> __( 'Select Rasm Menu', 'rasm' ),
					'type'      	=> Controls_Manager::SELECT,
					'options'   	=> $menus,
					'description' 	=> sprintf( __( 'Go to the <a href="%s" target="_blank">Menus screen</a> to manage your menus.', 'rasm' ), admin_url( 'nav-menus.php' ) ),
				]
			);	
		}else {
			$this->add_control(
				'no_menu',
				[
					'type' 				=> Controls_Manager::RAW_HTML,
					'raw' 				=> '<strong>' . __( 'There are no menus in your site.', 'rasm' ) . '</strong><br>' . sprintf( __( 'Go to the <a href="%s" target="_blank">Menus screen</a> to create one.', 'rasm' ), admin_url( 'nav-menus.php?action=edit&menu=0' ) ),
					'separator' 		=> 'after',
					'content_classes' 	=> 'elementor-panel-alert elementor-panel-alert-info',
				]
			);
		}

		if( !empty( $menus2 ) ){
	        $this->add_control(
				'rasm_menu_select2',
				[
					'label'     	=> __( 'Select Rasm Menu 2', 'rasm' ),
					'type'      	=> Controls_Manager::SELECT,
					'options'   	=> $menus2,
					'description' 	=> sprintf( __( 'Go to the <a href="%s" target="_blank">Menus screen</a> to manage your menus.', 'rasm' ), admin_url( 'nav-menus.php' ) ),
				]
			);	
		}else {
			$this->add_control(
				'no_menu',
				[
					'type' 				=> Controls_Manager::RAW_HTML,
					'raw' 				=> '<strong>' . __( 'There are no menus in your site.', 'rasm' ) . '</strong><br>' . sprintf( __( 'Go to the <a href="%s" target="_blank">Menus screen</a> to create one.', 'rasm' ), admin_url( 'nav-menus.php?action=edit&menu=0' ) ),
					'separator' 		=> 'after',
					'content_classes' 	=> 'elementor-panel-alert elementor-panel-alert-info',
				]
			);
		}

		$this->add_control(
			'show_search_btn',
			[
				'label' 		=> __( 'Show Search Button?', 'rasm' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Show', 'rasm' ),
				'label_off' 	=> __( 'Hide', 'rasm' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
			]
		);		

		$this->add_control(
			'show_cart_btn',
			[
				'label' 		=> __( 'Show Cart Button?', 'rasm' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Show', 'rasm' ),
				'label_off' 	=> __( 'Hide', 'rasm' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
				'separator'		=> 'before',
			]
		);

		$this->add_control(
			'show_offcanvas_btn',
			[
				'label' 		=> __( 'Show Offcanvas Button?', 'rasm' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Show', 'rasm' ),
				'label_off' 	=> __( 'Hide', 'rasm' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
				'separator'		=> 'before',
			]
		);

		$this->add_control(
			'show_btn',
			[
				'label' 		=> __( 'Show Button?', 'rasm' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Show', 'rasm' ),
				'label_off' 	=> __( 'Hide', 'rasm' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
			]
		);

		$this->add_control(
			'button_text',
			[
				'label' 		=> __( 'Button Text', 'rasm' ),
				'type' 			=> Controls_Manager::TEXT,
				'label_block' 	=> true,
				'default' 	=> __( 'REGISTER NOW', 'rasm' ),
				'condition'		=> [
					'show_btn' => [ 'yes' ],
				],
			]
		);

		$this->add_control(
			'button_url',
			[
				'label' 		=> esc_html__( 'Button Link', 'rasm' ),
				'type' 			=> Controls_Manager::URL,
				'placeholder' 	=> esc_html__( 'https://your-link.com', 'rasm' ),
				'show_external' => true,
				'default' 		=> [
					'url' 			=> '#',
					'is_external' 	=> false,
					'nofollow' 		=> false,
				],
				'condition'		=> [
					'show_btn' => [ 'yes' ],
				],
			]
		);

        $this->end_controls_section();

		//---------------------------------------
			//Style Section Start
		//---------------------------------------

		//-------------------------General Style-----------------------//
		 $this->start_controls_section(
			'general_styling',
			[
				'label'     => __( 'Background Styling', 'rasm' ),
				'tab'       => Controls_Manager::TAB_STYLE,
			]
        );

        $this->add_control(
			'header_top_bg',
			[
				'label' 		=> __( 'Topbar Background', 'rasm' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .header-top' => 'background-color: {{VALUE}} !important;',
                ],
			]
        );    
        $this->add_control(
			'header_menu_bg',
			[
				'label' 		=> __( 'Menu Background', 'rasm' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .sticky-wrapper' => 'background-color: {{VALUE}} !important;',
                ],
			]
        );    

		$this->end_controls_section();

		//-------------------------Menu Bar Style-----------------------//
        $this->start_controls_section(
			'menubar_styling3',
			[
				'label'     => __( 'Menu Styling', 'rasm' ),
				'tab'       => Controls_Manager::TAB_STYLE,
			]
        );

        $this->add_control(
			'menu_text_color',
			[
				'label' 			=> __( 'Menu Text Color', 'rasm' ),
				'type' 				=> Controls_Manager::COLOR,
				'selectors' 		=> [
					'{{WRAPPER}} .main-menu>ul>li>a' => 'color: {{VALUE}};',
                ]
			]
        );

        $this->add_control(
			'menu_text_hover_color',
			[
				'label' 			=> __( 'Menu Hover Color', 'rasm' ),
				'type' 				=> Controls_Manager::COLOR,
				'selectors' 		=> [
					'{{WRAPPER}} .main-menu>ul>li>a:hover' => 'color: {{VALUE}};',
                ]
			]
        );

        $this->add_control(
			'dropdown_text_color',
			[
				'label' 			=> __( 'Dropdown Text Color', 'rasm' ),
				'type' 				=> Controls_Manager::COLOR,
				'selectors' 		=> [
					'{{WRAPPER}} .main-menu ul.sub-menu li a' => 'color: {{VALUE}};',
                ]
			]
        );

        $this->add_control(
			'dropdown_text_hover_color',
			[
				'label' 			=> __( 'Dropdown Hover Color', 'rasm' ),
				'type' 				=> Controls_Manager::COLOR,
				'selectors' 		=> [
					'{{WRAPPER}} .main-menu ul.sub-menu li a:hover' => 'color: {{VALUE}};',
                ]
			]
        );

		$this->add_control(
			'dropdown_icon_color',
			[
				'label' 			=> __( 'Dropdown Icon Color', 'rasm' ),
				'type' 				=> Controls_Manager::COLOR,
				'selectors' 		=> [
					'{{WRAPPER}} .main-menu ul.sub-menu li a:before' => 'color: {{VALUE}} !important;',
                ]
			]
        );

        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 			=> 'menu_typography',
				'label' 		=> __( 'Menu Typography', 'rasm' ),
                'selector' 		=> '{{WRAPPER}} .main-menu>ul>li>a, {{WRAPPER}} .main-menu ul.sub-menu li a',
			]
		);

        $this->add_responsive_control(
			'menu_margin',
			[
				'label' 		=> __( 'Menu Margin', 'rasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .main-menu>ul>li>a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ]
			]
        );

        $this->add_responsive_control(
			'menu_padding',
			[
				'label' 		=> __( 'Menu Padding', 'rasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .main-menu>ul>li>a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ]
			]
		);

		$this->end_controls_section();

		//-------------------------Button Style-----------------------//
		$this->start_controls_section(
			'button_style_section',
			[
				'label' 	=> __( 'Button Style', 'rasm' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'button_typography',
				'label' 	=> __( 'Typography', 'rasm' ),
				'selector' 	=> '{{WRAPPER}} .th-btn',
			]
		);

		$this->start_controls_tabs(
			'style_tabs'
		);

			$this->start_controls_tab(
				'first_style_tab',
				[
					'label' => esc_html__( 'Normal', 'rasm' ),
				]
			);

			$this->add_control(
				'button_color',
				[
					'label' 		=> __( 'Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th-btn' => 'color: {{VALUE}}',
					],
				]
			);
	
			$this->add_control(
				'button_bg',
				[
					'label' 		=> __( 'Background Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th-btn' => 'background-color:{{VALUE}}',
					],
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Border::get_type(),
				[
					'name' => 'border',
					'selector' => '{{WRAPPER}} .th-btn',
				]
			);

			$this->end_controls_tab();

			//--------------------secound--------------------//
			$this->start_controls_tab(
				'sec_style_tab',
				[
					'label' => esc_html__( 'Hover', 'rasm' ),
				]
			);

			$this->add_control(
				'button_h_color',
				[
					'label' 		=> __( 'Hover Color ', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th-btn:hover' => 'color: {{VALUE}}',
					],
				]
			);

			$this->add_control(
				'button_h_bg',
				[
					'label' 		=> __( 'Background Hover Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th-btn:before, {{WRAPPER}} .th-btn:after' => 'background-color:{{VALUE}} !important',
					],
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Border::get_type(),
				[
					'name' => 'border2',
					'selector' => '{{WRAPPER}} .th-btn:hover',
				]
			);

			$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'hr',
			[
				'type' => \Elementor\Controls_Manager::DIVIDER,
			]
		);

		$this->add_responsive_control(
			'button_margin',
			[
				'label' 		=> __( 'Margin', 'rasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .th-btn' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);

		$this->add_responsive_control(
			'button_padding',
			[
				'label' 		=> __( 'Padding', 'rasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .th-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);
		
		$this->add_responsive_control(
			'button_border_radius',
			[
				'label' 		=> __( 'Border Radius', 'rasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .th-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);

		$this->end_controls_section();

    }

    public function rasm_menu_select(){
	    $rasm_menu = wp_get_nav_menus();
	    $menu_array  = array();
		$menu_array[''] = __( 'Select A Menu', 'rasm' );
	    foreach( $rasm_menu as $menu ){
	        $menu_array[ $menu->slug ] = $menu->name;
	    }
	    return $menu_array;
	}

	public function rasm_menu_select2(){
	    $rasm_menu = wp_get_nav_menus();
	    $menu_array  = array();
		$menu_array[''] = __( 'Select A Menu', 'rasm' );
	    foreach( $rasm_menu as $menu ){
	        $menu_array[ $menu->slug ] = $menu->name;
	    }
	    return $menu_array;
	}

	protected function render() {

        $settings = $this->get_settings_for_display();

		global $woocommerce;

        //Menu by menu select
        $rasm_avaiable_menu   = $this->rasm_menu_select();
		if( ! $rasm_avaiable_menu ){
			return;
		}
		$args = [
			'menu' 			=> $settings['rasm_menu_select'],
			'menu_class' 	=> 'rasm-menu',
			'container' 	=> '',
		];

		//Menu by menu select
        $rasm_avaiable_menu2   = $this->rasm_menu_select2();
		if( ! $rasm_avaiable_menu2 ){
			return;
		}
		$args2 = [
			'menu' 			=> $settings['rasm_menu_select2'],
			'menu_class' 	=> 'rasm-menu',
			'container' 	=> '',
		];
		
		//Sticky header on/off
		// if(rasm_opt( 'rasm_header_sticky_switcher' )){
  //           $sticky_class  = 'yes-sticky';
  //       }else{
  //           $sticky_class  = 'no-sticky';
  //       }

		

		//Mobile menu, Offcanvas, Search
        


		if( class_exists( 'woocommerce' ) ){
    		global $woocommerce;
            if( ! empty( $woocommerce->cart->cart_contents_count ) ){
              $count = $woocommerce->cart->cart_contents_count;
            }else{
              $count = "0";
            } 
    	}

    	echo rasm_mobile_menu();
    	if ( $count > 0 ){
			echo rasm_header_cart_offcanvas();
		}
		echo rasm_header_offcanvas();
		echo rasm_search_box();


		if( $settings['layout_style'] == '1' ){

			$email    	= $settings['topbar_email'];
			$phone    	= $settings['topbar_phone'];        

			$email          = is_email( $email );

			$replace        = array(' ','-',' - ');
			$replace_phone  = array(' ','-',' - ', '(', ')');
			$with           = array('','','');

			$emailurl       = str_replace( $replace, $with, $email );
			$phoneurl       = str_replace( $replace_phone, $with, $phone );	


			echo '<div class="th-header header-layout2 header-absolute">';
				if(!empty( $settings['show_top_bar'])) {
			        echo '<div class="header-top">';
			            echo '<div class="container th-container">';
			                echo '<div class="row justify-content-center justify-content-lg-between align-items-center gy-2">';
			                    echo '<div class="col-auto d-none d-lg-block">';
			                        echo '<div class="header-links">';
			                            echo '<ul>';
			                                echo '<li>'.wp_kses_post($settings['topbar_phone_icon']).'<a href="'.esc_attr('tel:' . $phoneurl).'">'.esc_html($phone).'</a></li>';
			                                echo '<li>'.wp_kses_post($settings['topbar_email_icon']).'<a href="'.esc_attr('mailto:' . $emailurl).'">'.esc_html($email).'</a></li>';
			                                echo '<li>'.wp_kses_post($settings['location_icon']).''.esc_html($settings['location']).'</li>';
			                                echo '<li>'.wp_kses_post($settings['office_hours_icon']).''.esc_html($settings['office_hours']).'</li>';
			                            echo '</ul>';
			                        echo '</div>';
			                    echo '</div>';
			                    if(!empty( $settings['show_social'])){
				                    echo '<div class="col-auto">';
				                        echo '<div class="social-links"><span class="social-title">'.esc_html($settings['social_text']).'</span>';

				                            foreach( $settings['social_icon_list'] as $social_icon ){
					                          	$social_target    = $social_icon['icon_link']['is_external'] ? ' target="_blank"' : '';
					                          	$social_nofollow  = $social_icon['icon_link']['nofollow'] ? ' rel="nofollow"' : '';

					                            echo '<a '.wp_kses_post( $social_target.$social_nofollow ).' href="'.esc_url( $social_icon['icon_link']['url'] ).'">';

					                            \Elementor\Icons_Manager::render_icon( $social_icon['social_icon'], [ 'aria-hidden' => 'true' ] );

					                          	echo '</a> ';
					                      	} 
				                            
				                        echo '</div>';
				                    echo '</div>';
				                }
			                echo '</div>';
			            echo '</div>';
			        echo '</div>';
			    }

		        echo '<div class="sticky-wrapper">';
		            echo '<!-- Main Menu Area -->';
		            echo '<div class="menu-area">';
		                echo '<div class="container th-container">';
		                    echo '<div class="row align-items-center justify-content-between">';
		                        echo '<div class="col-auto">';
		                            if( ! empty( $settings['logo_image']['url'] ) ){
			                            echo '<div class="header-logo">';
			                                echo '<a href="'.esc_url( home_url( '/' ) ).'"><img src="'.esc_url( $settings['logo_image']['url'] ).'" alt="Plumer"></a>';
			                            echo '</div>';
			                        }
		                        echo '</div>';
		                        echo '<div class="col-auto me-xl-auto">';
		                            echo '<nav class="main-menu d-none d-lg-inline-block">';
		                                if( ! empty( $settings['rasm_menu_select'] ) ){
											wp_nav_menu( $args );
										} 
		                            echo '</nav>';
		                            echo '<button class="th-menu-toggle d-inline-block d-lg-none"><i class="far fa-bars"></i></button>';
		                        echo '</div>';
		                        echo '<div class="col-auto d-none d-xl-block">';
		                            echo '<div class="header-button">';
		                            	if( $settings['show_search_btn'] == 'yes' ){
			                                echo '<button type="button" class="icon-btn searchBoxToggler"><i class="far fa-search"></i></button>';
			                            }
			                            if( $settings['show_cart_btn'] == 'yes' ){
			                                echo '<a href="#" class="icon-btn sideMenuToggler2"><i class="fa-light fa-cart-shopping"></i><span class="badge">'.esc_html($count).'</span></a>';
			                            }
			                            if( $settings['show_offcanvas_btn'] == 'yes' ){
			                                echo '<a href="#" class="icon-btn sideMenuToggler"><i class="fa-light fa-grid"></i></a>';
			                            }
			                            if(!empty($settings['button_text'])){
			                                echo '<a href="'.esc_url( $settings['button_url']['url'] ).'" class="th-btn style3">'.esc_html($settings['button_text']).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
			                            }
		                            echo '</div>';
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';

		            echo '</div>';
		            echo '<div class="logo-bg"></div>';
		        echo '</div>';
		    echo '</div>';

		}elseif( $settings['layout_style'] == '2' ){
			echo '<div class="th-header header-layout3">';
				if(!empty( $settings['show_top_bar'])) {
					$email    	= $settings['topbar_email'];
					$phone    	= $settings['topbar_phone'];        

					$email          = is_email( $email );

					$replace        = array(' ','-',' - ');
					$replace_phone  = array(' ','-',' - ', '(', ')');
					$with           = array('','','');

					$emailurl       = str_replace( $replace, $with, $email );
					$phoneurl       = str_replace( $replace_phone, $with, $phone );	
			        echo '<div class="header-top">';
			            echo '<div class="container th-container">';
			                echo '<div class="row justify-content-center justify-content-md-between align-items-center">';
			                    echo '<div class="col-auto d-none d-md-block">';
			                        echo '<div class="header-info-wrap">';

			                            echo '<div class="header-info">';
			                                echo '<div class="header-info_icon">'.wp_kses_post($settings['topbar_phone_icon']).'</div>';
			                                echo '<div class="media-body">';
			                                    echo '<span class="header-info_label">'.esc_html($settings['topbar_phone_label']).'</span>';
			                                    echo '<p class="header-info_link"><a href="'.esc_attr('tel:' . $phoneurl).'">'.esc_html($phone).'</a></p>';
			                                echo '</div>';
			                            echo '</div>';

			                            echo '<div class="header-info">';
			                                echo '<div class="header-info_icon">'.wp_kses_post($settings['topbar_email_icon']).'</div>';
			                                echo '<div class="media-body">';
			                                    echo '<span class="header-info_label">'.esc_html($settings['topbar_email_label']).'</span>';
			                                    echo '<p class="header-info_link"><a href="'.esc_attr('mailto:' . $emailurl).'">'.esc_html($email).'</a></p>';
			                                echo '</div>';
			                            echo '</div>';

			                            echo '<div class="header-info">';
			                                echo '<div class="header-info_icon">'.wp_kses_post($settings['office_hours_icon']).'</div>';
			                                echo '<div class="media-body">';
			                                    echo '<span class="header-info_label">'.esc_html($settings['office_hours_label']).'</span>';
			                                    echo '<p class="header-info_link">'.esc_html($settings['office_hours']).'</p>';
			                                echo '</div>';
			                            echo '</div>';

			                        echo '</div>';
			                    echo '</div>';
			                    echo '<div class="col-auto">';
			                        echo '<div class="social-links header-social">';
			                            foreach( $settings['social_icon_list'] as $social_icon ){
				                          	$social_target    = $social_icon['icon_link']['is_external'] ? ' target="_blank"' : '';
				                          	$social_nofollow  = $social_icon['icon_link']['nofollow'] ? ' rel="nofollow"' : '';

				                            echo '<a '.wp_kses_post( $social_target.$social_nofollow ).' href="'.esc_url( $social_icon['icon_link']['url'] ).'">';

				                            \Elementor\Icons_Manager::render_icon( $social_icon['social_icon'], [ 'aria-hidden' => 'true' ] );

				                          	echo '</a> ';
				                      	} 
			                            
			                        echo '</div>';
			                    echo '</div>';
			                echo '</div>';
			            echo '</div>';
			        echo '</div>';
			    }

		        echo '<div class="sticky-wrapper">';
		            echo '<!-- Main Menu Area -->';
		            echo '<div class="menu-area">';
		                echo '<div class="container th-container">';
		                    echo '<div class="row align-items-center justify-content-between">';
		                        echo '<div class="col-auto">';
		                            if( ! empty( $settings['logo_image']['url'] ) ){
			                            echo '<div class="header-logo">';
			                                echo '<a href="'.esc_url( home_url( '/' ) ).'"><img src="'.esc_url( $settings['logo_image']['url'] ).'" alt="Plumer"></a>';
			                            echo '</div>';
			                        }
		                        echo '</div>';
		                        echo '<div class="col-auto me-xl-auto">';
		                            echo '<nav class="main-menu d-none d-lg-inline-block">';
		                                if( ! empty( $settings['rasm_menu_select'] ) ){
											wp_nav_menu( $args );
										} 
		                            echo '</nav>';
		                            echo '<button class="th-menu-toggle d-inline-block d-lg-none"><i class="far fa-bars"></i></button>';
		                        echo '</div>';
		                        echo '<div class="col-auto d-none d-xl-block">';
		                            echo '<div class="header-button">';
			                            if( $settings['show_search_btn'] == 'yes' ){ ?>

			                            	<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				                            <input name="s"  type="search" class="form-control" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr__('Search here...', 'buscom'); ?>">
				                            <button type="submit"><i class="fa-light fa-magnifying-glass"></i></button> 
						                    </form>
                    					<?php 
			                                
			                            }
			                            if( $settings['show_cart_btn'] == 'yes' ){
			                                echo '<a href="#" class="icon-btn sideMenuToggler2"><i class="fa-light fa-cart-shopping"></i><span class="badge">'.esc_html($count).'</span></a>';
			                            }
		                                if( $settings['show_offcanvas_btn'] == 'yes' ){
			                                echo '<a href="#" class="icon-btn sideMenuToggler"><i class="fa-light fa-grid"></i></a>';
			                            }
			                            if(!empty($settings['button_text'])){
			                                echo '<a href="'.esc_url( $settings['button_url']['url'] ).'" class="th-btn style3">'.esc_html($settings['button_text']).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
			                            }
		                            echo '</div>';
		                       echo ' </div>';
		                    echo '</div>';
		                echo '</div>';
		                echo '<div class="logo-bg"></div>';
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
		}elseif( $settings['layout_style'] == '3' ){
			echo '<header class="th-header header-layout4 header-absolute">';
		        echo '<div class="sticky-wrapper">';
		            echo '<!-- Main Menu Area -->';
		            echo '<div class="menu-area">';
		                echo '<div class="container">';
		                    echo '<div class="row align-items-center justify-content-between">';
		                        echo '<div class="col-auto">';
		                            if( ! empty( $settings['logo_image']['url'] ) ){
			                            echo '<div class="header-logo">';
			                                echo '<a href="'.esc_url( home_url( '/' ) ).'"><img src="'.esc_url( $settings['logo_image']['url'] ).'" alt="Plumer"></a>';
			                            echo '</div>';
			                        }
		                        echo '</div>';
		                        echo '<div class="col-auto me-xl-auto">';
		                            echo '<nav class="main-menu d-none d-lg-inline-block">';
		                                if( ! empty( $settings['rasm_menu_select'] ) ){
											wp_nav_menu( $args );
										} 
		                            echo '</nav>';
		                            echo '<button class="th-menu-toggle d-inline-block d-lg-none"><i class="far fa-bars"></i></button>';
		                        echo '</div>';
		                        echo '<div class="col-auto d-none d-xl-block">';
		                            echo '<div class="header-button">';
		                                if( $settings['show_search_btn'] == 'yes' ){
			                                echo '<button type="button" class="icon-btn searchBoxToggler"><i class="far fa-search"></i></button>';
			                            }
			                            if( $settings['show_cart_btn'] == 'yes' ){
			                                echo '<a href="#" class="icon-btn sideMenuToggler2"><i class="fa-light fa-cart-shopping"></i><span class="badge">'.esc_html($count).'</span></a>';
			                            }
			                            if( $settings['show_offcanvas_btn'] == 'yes' ){
			                                echo '<a href="#" class="icon-btn sideMenuToggler"><i class="fa-light fa-grid"></i></a>';
			                            }
		                            echo '</div>';
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		            echo '<div class="menu-bg"></div>';
		            echo '<div class="menu-bg2"></div>';
		        echo '</div>';
		    echo '</header>';
		}elseif( $settings['layout_style'] == '4' ){
			$email    	= $settings['topbar_email'];
			$phone    	= $settings['topbar_phone'];        

			$email          = is_email( $email );

			$replace        = array(' ','-',' - ');
			$replace_phone  = array(' ','-',' - ', '(', ')');
			$with           = array('','','');

			$emailurl       = str_replace( $replace, $with, $email );
			$phoneurl       = str_replace( $replace_phone, $with, $phone );	


			echo '<div class="th-header header-layout5">';
				if(!empty( $settings['show_top_bar'])) {
			        echo '<div class="header-top">';
			            echo '<div class="container th-container">';
			                echo '<div class="row justify-content-center justify-content-md-end justify-content-lg-between align-items-center gy-2">';
			                    echo '<div class="col-auto d-none d-lg-block">';
			                        echo '<div class="header-links">';
			                            echo '<ul>';
			                                echo '<li>'.wp_kses_post($settings['topbar_phone_icon']).'<a href="'.esc_attr('tel:' . $phoneurl).'">'.esc_html($phone).'</a></li>';
			                                echo '<li>'.wp_kses_post($settings['topbar_email_icon']).'<a href="'.esc_attr('mailto:' . $emailurl).'">'.esc_html($email).'</a></li>';
			                                echo '<li>'.wp_kses_post($settings['office_hours_icon']).''.esc_html($settings['office_hours']).'</li>';
			                            echo '</ul>';
			                        echo '</div>';
			                    echo '</div>';
			                    if(!empty( $settings['show_social'])){
				                    echo '<div class="col-auto">';
				                        echo '<div class="social-links"><span class="social-title">'.esc_html($settings['social_text']).'</span>';

				                            foreach( $settings['social_icon_list'] as $social_icon ){
					                          	$social_target    = $social_icon['icon_link']['is_external'] ? ' target="_blank"' : '';
					                          	$social_nofollow  = $social_icon['icon_link']['nofollow'] ? ' rel="nofollow"' : '';

					                            echo '<a '.wp_kses_post( $social_target.$social_nofollow ).' href="'.esc_url( $social_icon['icon_link']['url'] ).'">';

					                            \Elementor\Icons_Manager::render_icon( $social_icon['social_icon'], [ 'aria-hidden' => 'true' ] );

					                          	echo '</a> ';
					                      	} 
				                            
				                        echo '</div>';
				                    echo '</div>';
				                }
			                echo '</div>';
			            echo '</div>';
			        echo '</div>';
			    }

		        echo '<div class="sticky-wrapper">';
		            echo '<!-- Main Menu Area -->';
		            echo '<div class="menu-area">';
		                echo '<div class="container th-container">';
		                    echo '<div class="row align-items-center justify-content-between">';
		                        echo '<div class="col-auto">';
		                            if( ! empty( $settings['logo_image']['url'] ) ){
			                            echo '<div class="header-logo">';
			                                echo '<a href="'.esc_url( home_url( '/' ) ).'"><img src="'.esc_url( $settings['logo_image']['url'] ).'" alt="Plumer"></a>';
			                            echo '</div>';
			                        }
		                        echo '</div>';
		                        echo '<div class="col-auto me-xl-auto">';
		                            echo '<nav class="main-menu d-none d-lg-inline-block">';
		                                if( ! empty( $settings['rasm_menu_select'] ) ){
											wp_nav_menu( $args );
										} 
		                            echo '</nav>';
		                            echo '<button class="th-menu-toggle d-inline-block d-lg-none"><i class="far fa-bars"></i></button>';
		                        echo '</div>';
		                        echo '<div class="col-auto d-none d-xl-block">';
		                            echo '<div class="header-button">';
		                            	if( $settings['show_search_btn'] == 'yes' ){
			                                echo '<button type="button" class="icon-btn searchBoxToggler"><i class="far fa-search"></i></button>';
			                            }
			                            if( $settings['show_cart_btn'] == 'yes' ){
			                                echo '<a href="#" class="icon-btn sideMenuToggler2"><i class="fa-light fa-cart-shopping"></i><span class="badge">'.esc_html($count).'</span></a>';
			                            }
			                            if( $settings['show_offcanvas_btn'] == 'yes' ){
			                                echo '<a href="#" class="icon-btn sideMenuToggler"><i class="fa-light fa-grid"></i></a>';
			                            }
			                            if(!empty($settings['button_text'])){
			                                echo '<a href="'.esc_url( $settings['button_url']['url'] ).'" class="th-btn style3">'.esc_html($settings['button_text']).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
			                            }
		                            echo '</div>';
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';

		            echo '</div>';
		            echo '<div class="logo-bg"></div>';
		        echo '</div>';
		    echo '</div>';
		}elseif( $settings['layout_style'] == '5' ){
			$email    	= $settings['topbar_email'];
			$phone    	= $settings['topbar_phone'];        

			$email          = is_email( $email );

			$replace        = array(' ','-',' - ');
			$replace_phone  = array(' ','-',' - ', '(', ')');
			$with           = array('','','');

			$emailurl       = str_replace( $replace, $with, $email );
			$phoneurl       = str_replace( $replace_phone, $with, $phone );	

			echo '<header class="th-header header-layout7 header-layout8">';
		        echo '<div class="header-top">';
		            echo '<div class="container th-container">';
		                echo '<div class="row justify-content-center justify-content-lg-end justify-content-lg-between align-items-center gy-2">';
		                    echo '<div class="col-auto d-none d-lg-block">';
		                        echo '<div class="header-links">';
		                            echo '<ul>';
		                                echo '<li>'.wp_kses_post($settings['topbar_phone_icon']).'<a href="'.esc_attr('tel:' . $phoneurl).'">'.esc_html($phone).'</a></li>';
		                                echo '<li>'.wp_kses_post($settings['topbar_email_icon']).'<a href="'.esc_attr('mailto:' . $emailurl).'">'.esc_html($email).'</a></li>';
		                                echo '<li>'.wp_kses_post($settings['office_hours_icon']).''.esc_html($settings['office_hours']).'</li>';
		                            echo '</ul>';
		                        echo '</div>';
		                    echo '</div>';
		                    if(!empty( $settings['show_social'])){
			                    echo '<div class="col-auto">';
			                        echo '<div class="social-links"><span class="social-title">'.esc_html($settings['social_text']).'</span>';
			                            foreach( $settings['social_icon_list'] as $social_icon ){
				                          	$social_target    = $social_icon['icon_link']['is_external'] ? ' target="_blank"' : '';
				                          	$social_nofollow  = $social_icon['icon_link']['nofollow'] ? ' rel="nofollow"' : '';

				                            echo '<a '.wp_kses_post( $social_target.$social_nofollow ).' href="'.esc_url( $social_icon['icon_link']['url'] ).'">';

				                            \Elementor\Icons_Manager::render_icon( $social_icon['social_icon'], [ 'aria-hidden' => 'true' ] );

				                          	echo '</a> ';
				                      	} 
			                        echo '</div>';
			                    echo '</div>';
			                }
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';
		        echo '<div class="sticky-wrapper">';
		            echo '<!-- Main Menu Area -->';
		            echo '<div class="menu-area">';
		                echo '<div class="container th-container">';
		                    echo '<div class="row align-items-center justify-content-between">';
		                        echo '<div class="col-auto">';
		                           if( ! empty( $settings['logo_image']['url'] ) ){
			                            echo '<div class="header-logo">';
			                                echo '<a href="'.esc_url( home_url( '/' ) ).'"><img src="'.esc_url( $settings['logo_image']['url'] ).'" alt="Plumer"></a>';
			                            echo '</div>';
			                        }
		                        echo '</div>';
		                        echo '<div class="col-auto">';
		                            echo '<nav class="main-menu d-none d-lg-inline-block">';
		                                if( ! empty( $settings['rasm_menu_select'] ) ){
											wp_nav_menu( $args );
										} 
		                            echo '</nav>';
		                            echo '<button class="th-menu-toggle d-inline-block d-lg-none"><i class="far fa-bars"></i></button>';
		                        echo '</div>';
		                        echo '<div class="col-auto d-none d-xl-block">';
		                            echo '<div class="header-button">';
		                            	if( $settings['show_search_btn'] == 'yes' ){
			                                echo '<button type="button" class="icon-btn searchBoxToggler"><i class="far fa-search"></i></button>';
			                            }
			                            if( $settings['show_cart_btn'] == 'yes' ){
			                                echo '<a href="#" class="icon-btn sideMenuToggler2"><i class="fa-light fa-cart-shopping"></i><span class="badge">'.esc_html($count).'</span></a>';
			                            }
		                                if( $settings['show_offcanvas_btn'] == 'yes' ){
			                                echo '<a href="#" class="icon-btn sideMenuToggler"><i class="fa-light fa-grid"></i></a>';
			                            }
			                            if(!empty($settings['button_text'])){
			                                echo '<a href="'.esc_url( $settings['button_url']['url'] ).'" class="th-btn">'.esc_html($settings['button_text']).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
			                            }
		                            echo '</div>';
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';
		    echo '</header>';
		}elseif( $settings['layout_style'] == '6' ){
			echo '<header class="th-header header-layout7 header-absolute">';
		        echo '<div class="sticky-wrapper">';
		            echo '<!-- Main Menu Area -->';
		            echo '<div class="menu-area">';
		                echo '<div class="container">';
		                    echo '<div class="row align-items-center justify-content-between">';
		                        echo '<div class="col-auto">';
		                            if( ! empty( $settings['logo_image']['url'] ) ){
			                            echo '<div class="header-logo">';
			                                echo '<a href="'.esc_url( home_url( '/' ) ).'"><img src="'.esc_url( $settings['logo_image']['url'] ).'" alt="Plumer"></a>';
			                            echo '</div>';
			                        }
		                        echo '</div>';
		                        echo '<div class="col-auto">';
		                            echo '<nav class="main-menu d-none d-lg-inline-block">';
		                                if( ! empty( $settings['rasm_menu_select'] ) ){
											wp_nav_menu( $args );
										} 
		                            echo '</nav>';
		                            echo '<button class="th-menu-toggle d-inline-block d-lg-none"><i class="far fa-bars"></i></button>';
		                        echo '</div>';
		                        echo '<div class="col-auto d-none d-xl-block">';
		                            echo '<div class="header-button">';
		                                if( $settings['show_search_btn'] == 'yes' ){
			                                echo '<button type="button" class="icon-btn searchBoxToggler"><i class="far fa-search"></i></button>';
			                            }
			                            if( $settings['show_cart_btn'] == 'yes' ){
			                                echo '<a href="#" class="icon-btn sideMenuToggler2"><i class="fa-light fa-cart-shopping"></i><span class="badge">'.esc_html($count).'</span></a>';
			                            }
		                                if( $settings['show_offcanvas_btn'] == 'yes' ){
			                                echo '<a href="#" class="icon-btn sideMenuToggler"><i class="fa-light fa-grid"></i></a>';
			                            }
			                            if(!empty($settings['button_text'])){
			                                echo '<a href="'.esc_url( $settings['button_url']['url'] ).'" class="th-btn">'.esc_html($settings['button_text']).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
			                            }
		                            echo '</div>';
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';
		   echo ' </header>';
		}elseif( $settings['layout_style'] == '7' ){
			$email    	= $settings['topbar_email'];
			$phone    	= $settings['topbar_phone'];        

			$email          = is_email( $email );

			$replace        = array(' ','-',' - ');
			$replace_phone  = array(' ','-',' - ', '(', ')');
			$with           = array('','','');

			$emailurl       = str_replace( $replace, $with, $email );
			$phoneurl       = str_replace( $replace_phone, $with, $phone );	
			echo '<header class="th-header header-layout6">';
		        echo '<div class="header-top">';
		            echo '<div class="container th-container">';
		                echo '<div class="row justify-content-center justify-content-lg-end justify-content-lg-between align-items-center gy-2">';
		                    echo '<div class="col-auto d-none d-lg-block">';
		                        echo '<div class="header-links">';
		                            echo '<ul>';
		                                echo '<li>'.wp_kses_post($settings['topbar_phone_icon']).'<a href="'.esc_attr('tel:' . $phoneurl).'">'.esc_html($phone).'</a></li>';
		                                echo '<li>'.wp_kses_post($settings['topbar_email_icon']).'<a href="'.esc_attr('mailto:' . $emailurl).'">'.esc_html($email).'</a></li>';
		                                echo '<li>'.wp_kses_post($settings['office_hours_icon']).''.esc_html($settings['office_hours']).'</li>';
		                            echo '</ul>';
		                        echo '</div>';
		                    echo '</div>';
		                    if(!empty( $settings['show_social'])){
			                    echo '<div class="col-auto">';
			                        echo '<div class="social-links"><span class="social-title">'.esc_html($settings['social_text']).'</span>';
			                            foreach( $settings['social_icon_list'] as $social_icon ){
				                          	$social_target    = $social_icon['icon_link']['is_external'] ? ' target="_blank"' : '';
				                          	$social_nofollow  = $social_icon['icon_link']['nofollow'] ? ' rel="nofollow"' : '';

				                            echo '<a '.wp_kses_post( $social_target.$social_nofollow ).' href="'.esc_url( $social_icon['icon_link']['url'] ).'">';

				                            \Elementor\Icons_Manager::render_icon( $social_icon['social_icon'], [ 'aria-hidden' => 'true' ] );

				                          	echo '</a> ';
				                      	} 
			                        echo '</div>';
			                    echo '</div>';
			                }
		                echo '</div>';
		            echo '</div>';
		       echo ' </div>';
		        echo '<div class="sticky-wrapper">';
		            echo '<!-- Main Menu Area -->';
		            echo '<div class="menu-area">';
		                echo '<div class="container th-container">';
		                    echo '<div class="row align-items-center justify-content-between">';
		                        echo '<div class="col-auto">';
		                            echo '<div class="header-wrapper">';
		                                echo '<div class="header-button">';
		                                	if( $settings['show_search_btn'] == 'yes' ){
				                                echo '<button type="button" class="icon-btn searchBoxToggler"><i class="far fa-search"></i></button>';
				                            }
				                            if( $settings['show_cart_btn'] == 'yes' ){
				                                echo '<a href="#" class="icon-btn sideMenuToggler2"><i class="fa-light fa-cart-shopping"></i><span class="badge">'.esc_html($count).'</span></a>';
				                            }
			                                if( $settings['show_offcanvas_btn'] == 'yes' ){
				                                echo '<a href="#" class="icon-btn sideMenuToggler"><i class="fa-light fa-grid"></i></a>';
				                            }
				                            
		                                    
		                                    echo '<button class="th-menu-toggle d-inline-block d-xl-none"><i class="far fa-bars"></i></button>';
		                                echo '</div>';
		                                echo '<nav class="main-menu d-none d-xl-block">';
		                                    if( ! empty( $settings['rasm_menu_select'] ) ){
												wp_nav_menu( $args );
											} 
		                                echo '</nav>';
		                            echo '</div>';
		                        echo '</div>';
		                        echo '<div class="col-auto">';
		                            if( ! empty( $settings['logo_image']['url'] ) ){
			                            echo '<div class="header-logo">';
			                                echo '<a href="'.esc_url( home_url( '/' ) ).'"><img src="'.esc_url( $settings['logo_image']['url'] ).'" alt="Plumer"></a>';
			                            echo '</div>';
			                        }
		                        echo '</div>';
		                       echo ' <div class="col-auto d-none d-xl-block">';
		                            echo '<div class="header-wrapper">';
		                                echo '<nav class="main-menu d-none d-lg-inline-block">';
		                                    if( ! empty( $settings['rasm_menu_select2'] ) ){
												wp_nav_menu( $args2 );
											} 
		                                echo '</nav>';
		                                echo '<div class="header-button">';
		                                	if(!empty($settings['button_text'])){
				                                echo '<a href="'.esc_url( $settings['button_url']['url'] ).'" class="th-btn">'.esc_html($settings['button_text']).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
				                            }
		                                    echo '<button class="th-menu-toggle d-inline-block d-lg-none"><i class="far fa-bars"></i></button>';
		                                echo '</div>';
		                            echo '</div>';
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';
		    echo '</header>';
		}else{
			$email    	= $settings['topbar_email'];
			$phone    	= $settings['topbar_phone'];        

			$email          = is_email( $email );

			$replace        = array(' ','-',' - ');
			$replace_phone  = array(' ','-',' - ', '(', ')');
			$with           = array('','','');

			$emailurl       = str_replace( $replace, $with, $email );
			$phoneurl       = str_replace( $replace_phone, $with, $phone );	
			echo '<header class="th-header header-layout10">';
				if(!empty( $settings['show_top_bar'])) {
			        echo '<div class="header-top">';
			            echo '<div class="container th-container">';
			                echo '<div class="row justify-content-end justify-content-xl-between align-items-center gy-2">';
			                    echo '<div class="col-auto d-none d-xl-block">';
			                        echo '<div class="header-links">';
			                            echo '<ul>';
			                                echo '<li>'.wp_kses_post($settings['topbar_phone_icon']).'<a href="'.esc_attr('tel:' . $phoneurl).'">'.esc_html($phone).'</a></li>';
			                                echo '<li>'.wp_kses_post($settings['topbar_email_icon']).'<a href="'.esc_attr('mailto:' . $emailurl).'">'.esc_html($email).'</a></li>';
			                                echo '<li>'.wp_kses_post($settings['office_hours_icon']).''.esc_html($settings['office_hours']).'</li>';
			                                
			                            echo '</ul>';
			                        echo '</div>';
			                    echo '</div>';
			                    if(!empty( $settings['show_social'])){
				                    echo '<div class="col-auto">';
				                        echo '<div class="social-links"><span class="social-title">'.esc_html($settings['social_text']).'</span>';

				                            foreach( $settings['social_icon_list'] as $social_icon ){
					                          	$social_target    = $social_icon['icon_link']['is_external'] ? ' target="_blank"' : '';
					                          	$social_nofollow  = $social_icon['icon_link']['nofollow'] ? ' rel="nofollow"' : '';

					                            echo '<a '.wp_kses_post( $social_target.$social_nofollow ).' href="'.esc_url( $social_icon['icon_link']['url'] ).'">';

					                            \Elementor\Icons_Manager::render_icon( $social_icon['social_icon'], [ 'aria-hidden' => 'true' ] );

					                          	echo '</a> ';
					                      	} 
				                            
				                        echo '</div>';
				                    echo '</div>';
				                }
			                echo '</div>';
			            echo '</div>';
			        echo '</div>';
			    }
		        echo '<div class="sticky-wrapper">';
		            echo '<!-- Main Menu Area -->';
		           echo ' <div class="menu-area">';
		                echo '<div class="container th-container">';
		                    echo '<div class="row align-items-center justify-content-between">';
		                        echo '<div class="col-auto">';
		                            if( ! empty( $settings['logo_image']['url'] ) ){
			                            echo '<div class="header-logo">';
			                                echo '<a href="'.esc_url( home_url( '/' ) ).'"><img src="'.esc_url( $settings['logo_image']['url'] ).'" alt="Plumer"></a>';
			                            echo '</div>';
			                        };
		                        echo '</div>';
		                        echo '<div class="col-auto me-xl-auto">';
		                            echo '<nav class="main-menu d-none d-lg-inline-block">';
		                                if( ! empty( $settings['rasm_menu_select'] ) ){
											wp_nav_menu( $args );
										} 
		                            echo '</nav>';
		                            echo '<button class="th-menu-toggle d-inline-block d-lg-none"><i class="far fa-bars"></i></button>';
		                        echo '</div>';
		                        echo '<div class="col-auto d-none d-xl-block">';
		                            echo '<div class="header-button">';
		                            	if( $settings['show_search_btn'] == 'yes' ){
		                            		echo '<form role="search" method="get" action="'.esc_url( home_url( '/' ) ).'" class="search-form"><input value="'.esc_html( get_search_query() ).'" name="s" required type="search" placeholder="'.esc_attr__('What are you looking for?', 'rasm').'">';
			                                    echo '<button type="submit"><i class="fa-light fa-magnifying-glass"></i></button>';
			                                echo '</form>';
			                            }
			                            if( $settings['show_cart_btn'] == 'yes' ){
			                               	echo ' <a href="#" class="icon-btn sideMenuToggler2"><i class="fa-light fa-cart-shopping"></i><span class="badge">'.esc_html($count).'</span></a>';
			                            }
			                            if( $settings['show_offcanvas_btn'] == 'yes' ){
			                                echo '<a href="#" class="icon-btn sideMenuToggler"><i class="fa-light fa-grid"></i></a>';
			                            }
			                            if(!empty($settings['button_text'])){
			                                echo '<a href="'.esc_url( $settings['button_url']['url'] ).'" class="th-btn">'.esc_html($settings['button_text']).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
			                            }
		                            echo '</div>';
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		                echo '<div class="logo-bg"></div>';
		            echo '</div>';
		        echo '</div>';
		    echo '</header>';
		}
	}
}