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
 * Step Widget .
 *
 */
class rasm_Shop_Cart extends Widget_Base {

	public function get_name() {
		return 'rasmshopcart';
	}
	public function get_title() {
		return __( 'Shop Cart', 'rasm' );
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
				'label'		 	=> __( 'Shop Cart', 'rasm' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
			]
        );
		$this->add_control(
			'service_style',
			[
				'label' 	=> __( 'Cart Style', 'rasm' ),
				'type' 		=> Controls_Manager::SELECT,
				'default' 	=> '1',
				'options' 	=> [
					'1'  		=> __( 'Style One', 'rasm' ),
					'2'  		=> __( 'Style Two', 'rasm' ),
				],
			]
		);

		$this->add_control(
			'image',
			[
				'label'     => __( 'Image', 'rasm' ),
				'type'      => Controls_Manager::MEDIA,
				'dynamic'   => [
					'active' => true,
				],
				'condition'	=> [
					'service_style' => ['1']
				]
			]
		);
		$this->add_control(
			'shape',
			[
				'label'     => __( 'Shape', 'rasm' ),
				'type'      => Controls_Manager::MEDIA,
				'dynamic'   => [
					'active' => true,
				],
				'condition'	=> [
					'service_style' => ['1']
				]
			]
		);
		$this->add_control(
			'icon',
			[
				'label'     => __( 'Icon', 'rasm' ),
				'type'      => Controls_Manager::MEDIA,
				'dynamic'   => [
					'active' => true,
				],
				'condition'	=> [
					'service_style' => ['1']
				]
			]
		);
		$this->add_control(
			'content',
			[
				'label' 	=> __( 'Content', 'rasm' ),
                'type' 		=> Controls_Manager::WYSIWYG,
                'rows' 		=> 2,
                'default'  	=> __( 'STEP ONE', 'rasm' ),
                'condition'	=> [
					'service_style' => ['1']
				]
			]
        );
        $this->add_control(
			'button_text',
            [
				'label'         => __( 'Button Label', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Read More' , 'rasm' ),
				'label_block'   => true,
				'rows' 			=> '2',
				'condition'	=> [
					'service_style' => ['1']
				]
			]
		);

        $this->add_control(
			'button_link',
			[
				'label' 		=> __( 'Details Page', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'placeholder' 	=> __( 'https://your-link.com', 'rasm' ),
				'condition'	=> [
					'service_style' => ['1']
				]
			]
		);
        $repeater = new Repeater();

		$repeater->add_control(
			'cart_img',
			[
				'label'     => __( 'image', 'rasm' ),
				'type'      => Controls_Manager::MEDIA,
				'dynamic'   => [
					'active' => true,
				],
				'default' 		=> [
					'url' 		=> Utils::get_placeholder_image_src(),
				],
			]
		);
		$repeater->add_control(
			'title',
            [
				'label'         => __( 'Title', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Title' , 'rasm' ),
				'label_block'   => true,
				'rows' 			=> '2'
			]
		);
		

        $repeater->add_control(
			'cart_desc',
            [
				'label'         => __( 'Description', 'rasm' ),
				'type'          => Controls_Manager::WYSIWYG,
				'default'       => __( 'Description' , 'rasm' ),
				'label_block'   => true,
				'rows' => '4'
			]
		);

		$repeater->add_control(
			'button_text',
            [
				'label'         => __( 'Button Label', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Read More' , 'rasm' ),
				'label_block'   => true,
				'rows' 			=> '2'
			]
		);

        $repeater->add_control(
			'button_link',
			[
				'label' 		=> __( 'Details Page', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'placeholder' 	=> __( 'https://your-link.com', 'rasm' ),
			]
		);

		$this->add_control(
			'cart_list',
			[
				'label' 		=> __( 'Cart Lists', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'cart_title' 		=> __( 'Personalized Learning', 'rasm' ),
					],
				],
				'condition'	=> [
					'service_style' => ['2']
				]
			]
		);
        $this->end_controls_section();


	}

	protected function render() {

	$settings = $this->get_settings_for_display();

		if( $settings['service_style'] == '1' ){
			echo '<div class="offer-grid" data-bg-src="'.esc_url( $settings['image']['url'] ).'">';
	            echo '<img src="'.esc_url( $settings['icon']['url'] ).'" alt="shape">';
	            if( !empty( $settings['content'] ) ){
	            	echo wp_kses_post( $settings['content'] );
	            }
	            if( ! empty( $settings['button_text'] ) ){
		            echo '<a href="'.esc_url( $settings['button_link'] ).'" class="th-btn">'.esc_html( $settings['button_text'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
		        }
	            echo '<div class="offer-shape"><img src="'.esc_url( $settings['shape']['url'] ).'" alt="shape"> </div>';
	        echo '</div>';
	    }else{
	    	echo '<div class="row gy-30">';
                foreach( $settings['cart_list'] as $data ) {
	                echo '<div class="col-lg-6">';
	                    echo '<div class="offer-card" data-bg-src="'.esc_url( $data['cart_img']['url'] ).'">';
	                    	if( !empty( $data['title'] ) ){
		                        echo '<h3 class="box-title">'.esc_html( $data['title'] ).'</h3>';
		                    }
	                        echo '<div class="checklist">';
	                         if( !empty( $data['cart_desc'] ) ){
				            	echo wp_kses_post( $data['cart_desc'] );
				            }  

	                        echo '</div>';
	                        if( ! empty( $data['button_text'] ) ){
		                        echo '<a href="'.esc_url( $data['button_link'] ).'" class="th-btn mt-40">'.esc_html( $data['button_text'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
		                    }
	                    echo '</div>';
	                echo '</div>';
	            }
                
            echo '</div>';
	    }
	}
}