<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Repeater;
use \Elementor\Group_Control_Border;
use \Elementor\Group_Control_Background;
/**
 * 
 * Newsletter Widget .
 *
 */
class Rasm_Newsletter extends Widget_Base {

	public function get_name() {
		return 'rasmnewsletter';
	}
	public function get_title() {
		return __( 'Newsletter', 'rasm' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'rasm' ];
	}
	
	protected function register_controls() {

		$this->start_controls_section(
			'layout_section',
			[
				'label'     => __( 'Newsletter Style', 'rasm' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
			]
        );

		$this->add_control(
			'layout_style',
			[
				'label' 	=> __( 'Layout Style', 'rasm' ),
				'type' 		=> Controls_Manager::SELECT,
				'default' 	=> '1',
				'options' 	=> [
					'1'  		=> __( 'Style One', 'rasm' ),
					'2' 		=> __( 'Style Two', 'rasm' ),
				],
			]
		);

		// $this->add_control(
		// 	'image',
		// 	[
		// 		'label' 		=> __( 'Choose Image', 'rasm' ),
		// 		'type' 			=> Controls_Manager::MEDIA,
		// 		'dynamic' 		=> [
		// 			'active' 		=> true,
		// 		],
		// 		'condition' => [
		// 			'layout_style' => ['2']
		// 		]
		// 	]
		// );  

		// $this->add_control(
		// 	'button_link',
		// 	[
		// 		'label' 		=> esc_html__( 'Site Link', 'rasm' ),
		// 		'type' 			=> Controls_Manager::URL,
		// 		'placeholder' 	=> esc_html__( 'https://your-link.com', 'rasm' ),
		// 		'show_external' => true,
		// 		'default' 		=> [
		// 			'url' 			=> '#',
		// 			'is_external' 	=> false,
		// 			'nofollow' 		=> false,
		// 		],
		// 		'condition' => [
		// 			'layout_style' => ['2']
		// 		]
		// 	]
		// );

  //       $this->add_control(
		// 	'title',
  //           [
		// 		'label'         => __( 'Title', 'rasm' ),
		// 		'type'          => Controls_Manager::TEXTAREA,
		// 		'default'       => __( 'Title' , 'rasm' ),
		// 		'label_block'   => true,
		// 		'rows' 		=> 3,
		// 		'condition' => [
		// 			'layout_style' => ['2']
		// 		]
		// 	]
		// );

		// $this->add_control(
		// 	'desc',
  //           [
		// 		'label'         => __( 'Description', 'rasm' ),
		// 		'type'          => Controls_Manager::TEXTAREA,
		// 		'default'       => __( 'Description' , 'rasm' ),
		// 		'label_block'   => true,
		// 		'rows' 		=> 3,
		// 	]
		// );

		$this->add_control(
			'newsletter_placeholder',
			[
				'label' 		=> __( 'Newsletter Placeholder Text', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 		=> 2,
				'default' 		=> __( 'Enter Your Email', 'rasm' ),
			]
		);

		$this->add_control(
			'newsletter_button',
			[
				'label' 		=> __( 'Newsletter Button Text', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'default' 		=> __( 'Subscribe', 'rasm' ),
			]
		);

        $this->end_controls_section();

       
	}

	protected function render() {

        $settings = $this->get_settings_for_display();

        echo '<form class="newsletter-form">';
            echo '<input class="form-control " type="email" placeholder="'.esc_attr( $settings['newsletter_placeholder'] ).'" required="">';
            echo '<div class="icon"> <i class="fa-regular fa-envelope"></i></div>';
            echo '<button type="submit" class="th-btn style4">'.wp_kses_post( $settings['newsletter_button'] ).'<i class="fa-solid fa-right-long ms-2"></i></button>';
        echo '</form>';
	}
}
						