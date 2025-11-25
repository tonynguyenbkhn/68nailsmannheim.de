<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Border;
use \Elementor\Repeater;
/**
 *
 * Menu Select Widget .
 *
 */
class Rasm_Menu extends Widget_Base {

	public function get_name() {
		return 'rasmmenuselect';
	}
	public function get_title() {
		return __( 'Menu Select', 'rasm' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'rasm' ];
	}

	protected function register_controls() {

		 $this->start_controls_section(
			'section_title_section',
			[
				'label'		 	=> __( 'Navigation Menu', 'rasm' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
			]
        );
		$this->add_control(
			'title',
            [
				'label'         => __( 'Menu Title', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Title' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2',
				
			]
		);

		$menus = $this->rasm_menu_select();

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

        $this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------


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

	protected function render() {

	$settings = $this->get_settings_for_display();

        //Menu by menu select
        $rasm_avaiable_menu   = $this->rasm_menu_select();

        if( ! $rasm_avaiable_menu ){
            return;
        }
        $args = [
            'menu' 		=> $settings['rasm_menu_select'],
            'menu_class' 	=> 'rasm-menu',
            'container' 	=> '',
        ];

        echo '<div class="widget widget_nav_menu  footer-widget">';
            echo '<h3 class="widget_title">'.esc_html( $settings['title'] ).'</h3>';
            echo '<div class="menu-all-pages-container">';
                
            	if( ! empty( $settings['rasm_menu_select'] ) ){
		            wp_nav_menu( $args );
		        } 
            echo '</div>';
        echo '</div>';
	}

}