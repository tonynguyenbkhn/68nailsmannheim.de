<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Border;
/**
 *
 * Image Widget .
 *
 */
class Rasm_Animated_Shape extends Widget_Base {

	public function get_name() {
		return 'rasmshapeimage';
	}

	public function get_title() {
		return __( 'Rasm Animated Image', 'rasm' );
	}


	public function get_icon() {
		return 'eicon-code';
    }


	public function get_categories() {
		return [ 'rasm' ];
	}


	protected function register_controls() {

		$this->start_controls_section(
			'image_section',
			[
				'label' 	=> __( 'Image', 'rasm' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );

        $this->add_control(
			'image',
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

		$this->add_control(
			'effect_style',
			[
				'label' 		=> esc_html__( 'Add Styling Attributes', 'rasm' ),
				'type' 			=> \Elementor\Controls_Manager::SELECT,
				'options' 		=> [
					'jump'  			=> esc_html__( 'Jumping Effect', 'rasm' ),
					'jump-reverse'  	=> esc_html__( 'Jumping Reverse Effect', 'rasm' ),
					'movingX'  			=> esc_html__( 'Moving Effect', 'rasm' ),
					'movingX-reverse'	=> esc_html__( 'Moving Reverse Effect', 'rasm' ),
					'spin'			=> esc_html__( 'Rotate Effect', 'rasm' ),
					''			=> esc_html__( 'No Effect', 'rasm' ),
				],
				'default' => [ 'jump'],
			]
		);
		$this->add_control(
			'custom_class', [
				'label' 		=> __( 'Custom 	Class', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 2,
				'default' 		=> __( 'Classical' , 'rasm' ),
				'label_block' 	=> true,
			]
        );
		$this->add_control(
			'from_top',
			[
				'label' 		=> __( 'Top', 'rasm' ),
				'type' 			=> \Elementor\Controls_Manager::SLIDER,
				'size_units' 	=> [ 'px', '%', 'em', 'rem', 'custom' ],
				'range' => [
					'%' => [
						'min' => 0,
						'max' => 100,
					],
					'px' => [
						'min' => 0,
						'max' => 600,
					],
				],
			]
		);
		$this->add_control(
			'from_left',
			[
				'label' 		=> __( 'Left', 'rasm' ),
				'type' 			=> Controls_Manager::SLIDER,
				'size_units' 	=> [ 'px', '%', 'em', 'rem', 'custom' ],
				'range' 		=> [
					'%' 			=> [
						'min' 			=> 0,
						'max' 			=> 100,
					],
					'px' => [
						'min' => 0,
						'max' => 600,
					],
				],
			]
		);
		$this->add_control(
			'from_right',
			[
				'label' 		=> __( 'Right', 'rasm' ),
				'type' 			=> Controls_Manager::SLIDER,
				'size_units' 	=> [ 'px', '%', 'em', 'rem', 'custom' ],
				'range' 		=> [
					'%' 			=> [
						'min' 			=> 0,
						'max' 			=> 100,
					],
					'px' => [
						'min' => 0,
						'max' => 600,
					],
				],
			]
		);
		$this->add_control(
			'from_bottom',
			[
				'label' 		=> __( 'Bottom', 'rasm' ),
				'type' 			=> Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'range' 		=> [
					'%' 			=> [
						'min' 			=> 0,
						'max' 			=> 100,
					],
					'px' => [
						'min' => 0,
						'max' => 600,
					],
				],
			]
		);

		$this->add_control(
			'responsive_style',
			[
				'label' 		=> esc_html__( 'Responsive Styling', 'rasm' ),
				'type' 			=> \Elementor\Controls_Manager::SELECT2,
				'multiple' 		=> true,
				'options' 		=> [
					'z-index-3'  => esc_html__( 'Z Index Nagative', 'rasm' ),
					'd-xxl-block'  		=> esc_html__( 'Hide From large Device', 'rasm' ),
					'd-lg-block'  		=> esc_html__( 'Hide From Tablet', 'rasm' ),
					'd-md-block'  		=> esc_html__( 'Hide From Mobile', 'rasm' ),
					'd-sm-block'  		=> esc_html__( 'D SM Block', 'rasm' ),
					'd-none'  			=> esc_html__( 'Display None', 'rasm' ),
					' '  				=> esc_html__( 'Default', 'rasm' ),
				],
			]
		);
        $this->end_controls_section();
	}

	protected function render() {

        $settings = $this->get_settings_for_display();

		$this->add_render_attribute('_wrapper','class','shape-mockup-area');
        $this->add_render_attribute('wrapper','class','shape-mockup');
        $this->add_render_attribute('wrapper','class', $settings['effect_style']);
        $this->add_render_attribute('wrapper','class', $settings['responsive_style']);

        if( !empty( $settings['custom_class'] ) ){
        	$this->add_render_attribute('wrapper','class', $settings['custom_class']);
        }
        
        if($settings['from_bottom']['size']){
	        $this->add_render_attribute( 'wrapper', 'data-bottom', $settings['from_bottom']['size'] . $settings['from_bottom']['unit'] );
	    }
	    if($settings['from_top']['size']){
	        $this->add_render_attribute( 'wrapper', 'data-top', $settings['from_top']['size'] . $settings['from_top']['unit'] );
	    }
	    if($settings['from_right']['size']){
	        $this->add_render_attribute( 'wrapper', 'data-right', $settings['from_right']['size'] . $settings['from_right']['unit'] );
	    }
	    if($settings['from_left']['size']){
	        $this->add_render_attribute( 'wrapper', 'data-left', $settings['from_left']['size'] . $settings['from_left']['unit'] );
	    }

		// print_r($settings['from_top']);

        if( !empty( $settings['image']['id'] ) ) {
            echo '<!-- Image -->';
                echo '<div '.$this->get_render_attribute_string('wrapper').'>';
					echo '<img src="'.esc_url( $settings['image']['url']).'" alt="'.esc_html( get_bloginfo('name') ).'" >';
                echo '</div>';
            echo '<!-- End Image -->';
        }
	}
}