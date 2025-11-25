<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Repeater;
use \Elementor\Utils;
use \Elementor\Group_Control_Border;
/**
 *
 * Gallery Widget .
 *
 */
class Rasm_Gallery extends Widget_Base {

	public function get_name() {
		return 'rasmgallery';
	}
	public function get_title() {
		return __( 'Gallery', 'rasm' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'rasm' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'counter_section',
			[
				'label' 	=> __( 'Gallery', 'rasm' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        ); 

        $this->add_control(
			'layout_style',
			[
				'label' 		=> __( 'Layout Style', 'rasm' ),
				'type' 			=> Controls_Manager::SELECT,
				'default' 		=> '1',
				'options' 		=> [
					'1'  		=> __( 'Style One', 'rasm' ),
					'2'  		=> __( 'Style Two', 'rasm' ),
					'3'  		=> __( 'Style Three', 'rasm' ),
					'4'  		=> __( 'Style Four', 'rasm' ),
					'5'  		=> __( 'Style Five', 'rasm' ),
					'6'  		=> __( 'Style Six', 'rasm' ),
				],
			]
		);

		$this->add_control(
			'title',
            [
				'label'         => __( 'Title', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Title' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2',
				'condition'	=> [
					'layout_style' => ['2']
				]
			]
		);

		$this->add_control(
			'gallery',
			[
				'label' => esc_html__( 'Add Gallery Slider', 'rasm' ),
				'type' => \Elementor\Controls_Manager::GALLERY,
				'default' => [],
				'condition'	=> [
					'layout_style' => ['1','2','3','5','6']
				]
			]
		);

        $this->add_control(
			'gallery_icon',
            [
				'label'         => __( 'Gallery Icon', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( '<i class="fab fa-instagram"></i>' , 'rasm' ),
				'label_block'   => true,
				'rows' => '4',
				'condition'	=> [
					'layout_style' => ['1','2','3']
				]
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'portfolio_img',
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

		$repeater->add_control(
			'portfolio_cate',
            [
				'label'         => __( 'Category', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'truck Freight' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);

        $repeater->add_control(
			'portfolio_title',
            [
				'label'         => __( 'Title', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Health Insurance' , 'rasm' ),
				'label_block'   => true,
				'rows' => '3'
			]
		);

        $repeater->add_control(
			'portfolio_link',
			[
				'label' 		=> __( 'Link', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( '#' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);

		$this->add_control(
			'portfolio_list',
			[
				'label' 		=> __( 'portfolio List', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'portfolio_cate'	=> __( 'Health Insurance', 'rasm' ),
					],
				],
				'condition'	=> [
					'layout_style' => ['4']
				]	
			]
		);

		$this->end_controls_section();

		//---------------------------------------
			//Style Section Start
		//---------------------------------------

		//-------------------------General Style-----------------------//
        $this->start_controls_section(
            'gallery_style_section',
            [
                'label' => __( 'Gallery Style', 'rasm' ),
                'tab' 	=> Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'gallery_overlay_color',
            [
                'label' 	=> __( 'Overlay Color', 'rasm' ),
                'type' 		=> Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .gallery-card .gallery-img:before' => 'background-color: {{VALUE}}!important;',
                ],
            ]
        );

        $this->end_controls_section();	

	}

	protected function render() {

	$settings = $this->get_settings_for_display();

		if( $settings['layout_style'] == '1' ){
			echo '<div class="sidebar-gallery-area">';
		        echo '<div class="container-fluid">';
		            echo '<div class="row th-carousel" id="gallerySlide1" data-slide-show="9" data-xl-slide-show="6" data-lg-slide-show="4" data-md-slide-show="3" data-sm-slide-show="3" data-xs-slide-show="2" data-autoplay="false">';
		                
		                foreach ( $settings['gallery'] as $single_data ) {
			                echo '<div class="gallery-thumb">';
			                    echo rasm_img_tag( array(
		                            'url'   => esc_url( $single_data['url'] ),
		                        ) );
			                    echo '<a href="'.esc_url( $single_data['url'] ).'" class="gallery-btn popup-image">'.wp_kses_post($settings['gallery_icon']).'</a>';
			                echo '</div>';
			            }
		                
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
		}elseif( $settings['layout_style'] == '2' ){
			echo '<div class="widget footer-widget">';
	            echo '<h3 class="widget_title">'.esc_html( $settings['title'] ).'</h3>';
	            echo '<div class="sidebar-gallery">';
	                foreach ( $settings['gallery'] as $single_data ) {
		                echo '<div class="gallery-thumb">';
		                    echo rasm_img_tag( array(
	                            'url'   => esc_url( $single_data['url'] ),
	                        ) );
		                    echo '<a href="'.esc_url( $single_data['url'] ).'" class="gallery-btn popup-image">'.wp_kses_post($settings['gallery_icon']).'</a>';
		                echo '</div>';
		            }
	            echo '</div>';
	        echo '</div>';
		}elseif( $settings['layout_style'] == '3' ){
			echo '<div class="row th-carousel gallery-slider-1" id="gallerySlider1" data-slide-show="1" data-xl-slide-show="1" data-lg-slide-show="1" data-md-slide-show="1" data-sm-slide-show="1" data-xs-slide-show="1" data-center-mode="true" data-xl-center-mode="true">';
            	foreach ( $settings['gallery'] as $single_data ) {
		            echo '<div class="col-lg-4 col-xl-3">';
		                echo '<div class="gallery-card style2">';
		                    echo '<div class="gallery-img">';
		                        echo rasm_img_tag( array(
		                            'url'   => esc_url( $single_data['url'] ),
		                        ) );
		                    echo '</div>';
		                    echo '<div class="gallery-content">';
		                        echo '<a href="'.esc_url( $single_data['url'] ).'" class="icon-btn popup-image">';
		                            echo wp_kses_post($settings['gallery_icon']).'</a>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
	        	}
	            

	        echo '</div>';
		}elseif( $settings['layout_style'] == '4' ){
			echo '<div class="row th-carousel gallery-slider-3" id="gallerySlide2" data-slide-show="4" data-lg-slide-show="3" data-md-slide-show="2" data-sm-slide-show="1" data-arrows="true">';
            	foreach( $settings['portfolio_list'] as $data ){
		            echo '<div class="col-xl-4 col-xxl-3">';
		                echo '<div class="gallery-item">';
		                    echo '<div class="gallery-img">';
		                        echo rasm_img_tag( array(
		                            'url'   => esc_url( $data['portfolio_img']['url'] ),
		                        ) );
		                    echo '</div>';
		                    echo '<div class="gallery-content">';
		                        echo '<div class="media-left">';
		                            echo '<h6 class="gallery-subtitle">'.esc_html( $data['portfolio_cate'] ).'</h6>';
		                            echo '<h4 class="box-title"><a href="'.esc_url( $data['portfolio_link'] ).'">'.esc_html( $data['portfolio_title'] ).'</a></h4>';
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		        }
	            
	        echo '</div>';
		}elseif( $settings['layout_style'] == '5' ){
			echo '<div class="sidebar-gallery-area style2" id="gallery-sec">';
		        echo '<div class="container-fluid">';
		            echo '<div class="row th-carousel" id="gallerySlide1" data-slide-show="8" data-xl-slide-show="6" data-lg-slide-show="4" data-md-slide-show="3" data-sm-slide-show="3" data-xs-slide-show="2" data-autoplay="false">';
		                foreach( $settings['gallery'] as $single_data ){
			                echo '<div class="gallery-thumb">';
			                    echo '<img src="'.esc_url( $single_data['url'] ).'" alt="Gallery Image">';
			                    echo '<a href="'.esc_url( $single_data['url'] ).'" class="gallery-btn popup-image"><i class="fab fa-instagram"></i></a>';
			                echo '</div>';
			            }
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
		}else{
			echo '<div class="flip-gallery-area">';
                echo '<div class="flip-gallery">';
                    echo '<ul class="flip-items">';
                    	foreach( $settings['gallery'] as $single_data ){
	                        echo '<li>';
	                            echo '<div class="gallery-box gallery-flip">';
	                                echo '<div class="gallery-img">';
	                                    echo '<img src="'.esc_url( $single_data['url'] ).'" alt="gallery image">';
	                                echo '</div>';
	                            echo '</div>';
	                        echo '</li>';
	                    }
                    echo '</ul>';
                echo '</div>';
            echo '</div>';
		}
	}
}