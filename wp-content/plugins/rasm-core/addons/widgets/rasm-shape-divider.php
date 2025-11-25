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
 * CTA Widget .
 *
 */
class rasm_Shape_Divider extends Widget_Base {

	public function get_name() {
		return 'rasmcta';
	}
	public function get_title() {
		return __( 'Shape Divider', 'rasm' );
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
				'label'		 	=> __( 'Shape Divider', 'rasm' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
				
			]
        );
		$this->add_control(
			'icon',
			[
				'label' 		=> __( 'Choose Image', 'rasm' ),
				'type' 			=> Controls_Manager::MEDIA,
				'dynamic' 		=> [
					'active' 		=> true,
				],
				'default' 		=> [
					'url' 			=> Utils::get_placeholder_image_src(),
				],
			]
		); 


		
        $this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------

		//-------------------------general  Style-----------------------//
		$this->start_controls_section(
			'gen_style',
			[
				'label' 	=> __( 'General  Style', 'rasm' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'sec_bg',
			[
				'label' 		=> __( 'Color', 'rasm' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .sec-shape::before' => 'background:linear-gradient(270deg, {{VALUE}} 0%, rgba(194, 133, 101, 0) 100%);',
				],
			]
		);
		$this->end_controls_section();
	}

	protected function render() {

	$settings = $this->get_settings_for_display();
		if( !empty( $settings['icon']['url'] ) ){
			echo '<div class="sec-shape">';
				echo '<span class="sec-shape_img">';
					echo rasm_img_tag( array(
						'url'   => esc_url( $settings['icon']['url']  ),
					));
		        echo '</span>';
	        echo '</div>';
	    }

	}

}