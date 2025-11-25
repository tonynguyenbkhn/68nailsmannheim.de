<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Repeater;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Box_Shadow;
/**
 *
 * Testimonial Slider Widget .
 *
 */
class rasm_Testimonial extends Widget_Base{

	public function get_name() {
		return 'rasmtestimonialslider';
	}
	public function get_title() {
		return __( 'Testimonial Slider', 'rasm' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'rasm' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'testimonial_slider_section',
			[
				'label' 	=> __( 'Testimonial Slider', 'rasm' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
		);

        $this->add_control(
			'layout',
			[
				'label' 	=> __( 'Layout Style', 'rasm' ),
				'type' 		=> Controls_Manager::SELECT,
				'default' 	=> '1',
				'options' 	=> [
					'1'  		=> __( 'Style One', 'rasm' ),
					'2' 		=> __( 'Style Two', 'rasm' ),
					'3' 		=> __( 'Style Three', 'rasm' ),
					'4' 		=> __( 'Style Four', 'rasm' ),
					'5' 		=> __( 'Style Five', 'rasm' ),
					'6' 		=> __( 'Style Six', 'rasm' ),
					'7' 		=> __( 'Style Seven', 'rasm' ),
					'8' 		=> __( 'Style Eight', 'rasm' ),
					'9' 		=> __( 'Style Nine', 'rasm' ),
					'10' 		=> __( 'Style Ten', 'rasm' ),
					'11' 		=> __( 'Style Eleven', 'rasm' ),
				],
			]
		);

		$this->add_control(
			'shape1',
			[
				'label' 		=> __( 'Shape Image 1', 'rasm' ),
				'type' 			=> Controls_Manager::MEDIA,
				'dynamic' 		=> [
					'active' 		=> true,
				],
			]
		);
		$this->add_control(
			'shape2',
			[
				'label' 		=> __( 'Shape Image 2', 'rasm' ),
				'type' 			=> Controls_Manager::MEDIA,
				'dynamic' 		=> [
					'active' 		=> true,
				],
				'condition'	=> [
					'layout' => ['1','2', '3','5','7']
				]
			]
		); 
		$this->add_control(
			'shape3',
			[
				'label' 		=> __( 'Shape Image 3', 'rasm' ),
				'type' 			=> Controls_Manager::MEDIA,
				'dynamic' 		=> [
					'active' 		=> true,
				],
				'condition'	=> [
					'layout' => ['1']
				]
			]
		); 
		$this->add_control(
			'quote',
			[
				'label' 		=> __( 'Quote Image', 'rasm' ),
				'type' 			=> Controls_Manager::MEDIA,
				'dynamic' 		=> [
					'active' 		=> true,
				],
				'condition'	=> [
					'layout' => ['1','2', '3','4','10','11']
				]
			]
		);   

		
		
        $this->add_control(
			'section_subtitle',
			[
				'label' 	=> __( 'Section Subtitle', 'rasm' ),
                'type' 		=> Controls_Manager::TEXTAREA,
                'default'  	=> __( 'Section Subtitle', 'rasm' ),
                'rows' => '2',
                'condition'	=> [
					'layout' => ['1', '4','5','9','11']
				]
			]
        );
		$this->add_control(
			'section_title',
			[
				'label' 	=> __( 'Section Title', 'rasm' ),
                'type' 		=> Controls_Manager::TEXTAREA,
                'default'  	=> __( 'Section Title', 'rasm' ),
                'condition'	=> [
					'layout' => ['1', '4','5','9','11']
				]
			]
        );
        $this->add_control(
			'title_image',
			[
				'label' 		=> __( 'Title Image', 'rasm' ),
				'type' 			=> Controls_Manager::MEDIA,
				'dynamic' 		=> [
					'active' 		=> true,
				],
				'condition'	=> [
					'layout' => ['1', '4','5','9','11']
				]
			]
		); 


		$repeater = new Repeater();

		$repeater->add_control(
			'client_image',
			[
				'label' 		=> __( 'Client Image', 'rasm' ),
				'type' 			=> Controls_Manager::MEDIA,
				'default' 		=> [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
		);

		$repeater->add_control(
			'client_name', [
				'label' 		=> __( 'Client Name', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 2,
				'default' 		=> __( 'Vlademir Hilto' , 'rasm' ),
				'label_block' 	=> true,
			]
        );

		$repeater->add_control(
			'client_designation', [
				'label' 		=> __( 'Client Designation', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 2,
				'default' 		=> __( 'IT Student' , 'rasm' ),
				'label_block' 	=> true,
			]
        );

        $repeater->add_control(
			'client_feedback', [
				'label' 		=> __( 'Client Feedback', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'default' 		=> __( '“Quickly maximize visionary solutions after mission critical action items productivate premium portals for impactful -services stinctively negotiate enabled niche markets via growth strategies”' , 'rasm' ),
				'label_block' 	=> true,
			]
		);
		$repeater->add_control(
			'client_rating',
			[
				'label' 	=> __( 'Client Rating', 'rasm' ),
				'type' 		=> Controls_Manager::SELECT,
				'default' 	=> '5',
				'options' 	=> [
					'one'  		=> __( 'One Star', 'rasm' ),
					'two' 		=> __( 'Two Star', 'rasm' ),
					'three' 	=> __( 'Three Star', 'rasm' ),
					'four' 		=> __( 'Four Star', 'rasm' ),
					'five' 	 	=> __( 'Five Star', 'rasm' ),
				],
			]
		);

		$this->add_control(
			'slides',
			[
				'label' 		=> __( 'Slides', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'client_image' 		=> Utils::get_placeholder_image_src(),
					],
				],
				'title_field' 	=> '{{{ client_name }}}',
			]
		);

		$this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------

		 //-------------------------Subtitle Style-----------------------//
		 $this->start_controls_section(
			'subtitle_style',
			[
				'label' 	=> __( 'Subtitle Style', 'rasm' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'subtitle_color',
			[
				'label' 		=> __( 'Color', 'rasm' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .th-sub' => 'color: {{VALUE}}',
                ],
			]
        );		

        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'subtitle_typography',
				'label' 	=> __( 'Typography', 'rasm' ),
                'selector' 	=> '{{WRAPPER}} .th-sub',
			]
        );

        $this->add_responsive_control(
			'subtitle_margin',
			[
				'label' 		=> __( 'Margin', 'rasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .th-sub' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
        );

        $this->add_responsive_control(
			'subtitle_padding',
			[
				'label' 		=> __( 'Padding', 'rasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .th-sub' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
		);

		$this->end_controls_section();

		//-------------------------Title Style-----------------------//
		$this->start_controls_section(
			'title_style',
			[
				'label' 	=> __( 'Title Style', 'rasm' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'title_color',
			[
				'label' 		=> __( 'Color', 'rasm' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .th-title' => 'color: {{VALUE}} !important',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'title_typography',
				'label' 	=> __( 'Typography', 'rasm' ),
				'selector' 	=> '{{WRAPPER}} .th-title',
			]
		);

		$this->add_responsive_control(
			'title_margin',
			[
				'label' 		=> __( 'Margin', 'rasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .th-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);

		$this->add_responsive_control(
			'title_padding',
			[
				'label' 		=> __( 'Padding', 'rasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .th-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);
		$this->end_controls_section();

		//-------------------------Content Style-----------------------//
		$this->start_controls_section(
			'tab_styling',
			[
				'label' 	=> __( 'Content Styling', 'rasm' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );

			$this->start_controls_tabs(
				'style_tabs'
			);

			$this->start_controls_tab(
				'first_style_tab',
				[
					'label' => esc_html__( 'Name', 'rasm' ),
				]
			);

			$this->add_control(
				'first_tab_color',
				[
					'label' 		=> __( 'Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th-name'	=> 'color: {{VALUE}}!important;',
					],
				]
			);

			$this->add_group_control(
			Group_Control_Typography::get_type(),
				[
					'name' 			=> 'first_tab_typography',
					'label' 		=> __( 'Typography', 'rasm' ),
					'selector' 	=> '{{WRAPPER}} .th-name',
				]
			);

			$this->add_responsive_control(
				'first_tab_margin',
				[
					'label' 		=> __( 'Margin', 'rasm' ),
					'type' 			=> Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em' ],
					'selectors' 	=> [
						'{{WRAPPER}} .th-name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->add_responsive_control(
				'first_tab_padding',
				[
					'label' 		=> __( 'Padding', 'rasm' ),
					'type' 			=> Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em' ],
					'selectors' 	=> [
						'{{WRAPPER}} .th-name' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);
			$this->end_controls_tab();

			//--------------------secound--------------------//
			$this->start_controls_tab(
				'sec_style_tab',
				[
					'label' => esc_html__( 'Designation', 'rasm' ),
				]
			);

			$this->add_control(
				'sec_tab_color',
				[
					'label' 		=> __( 'Color', 'rasm' ), 
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th-desig'	=> 'color: {{VALUE}}!important;',
					],
				]
			);

			$this->add_group_control(
			Group_Control_Typography::get_type(),
				[
					'name' 			=> 'sec_tab_typography',
					'label' 		=> __( 'Typography', 'rasm' ),
					'selector' 	=> '{{WRAPPER}} .th-desig',
				]
			);

			$this->add_responsive_control(
				'sec_tab_margin',
				[
					'label' 		=> __( 'Margin', 'rasm' ),
					'type' 			=> Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em' ],
					'selectors' 	=> [
						'{{WRAPPER}} .th-desig' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->add_responsive_control(
				'sec_tab_padding',
				[
					'label' 		=> __( 'Padding', 'rasm' ),
					'type' 			=> Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em' ],
					'selectors' 	=> [
						'{{WRAPPER}} .th-desig' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->end_controls_tab();

			//--------------------threth--------------------//
			$this->start_controls_tab(
				'third_style_tab',
				[
					'label' => esc_html__( 'Feedback', 'rasm' ),
				]
			);

			$this->add_control(
				'third_tab_color',
				[
					'label' 		=> __( 'Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th-text'	=> 'color: {{VALUE}}!important;',
					],
				]
			);
			$this->add_control(
				'bg_color',
				[
					'label' 		=> __( 'Background Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .testi-grid'	=> '--smoke-color: {{VALUE}}!important;',
					],
				]
			);

			$this->add_group_control(
			Group_Control_Typography::get_type(),
				[
					'name' 			=> 'third_tab_typography',
					'label' 		=> __( 'Typography', 'rasm' ),
					'selector' 	=> '{{WRAPPER}} .th-text',
				]
			);

			$this->add_responsive_control(
				'third_tab_margin',
				[
					'label' 		=> __( 'Margin', 'rasm' ),
					'type' 			=> Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em' ],
					'selectors' 	=> [
						'{{WRAPPER}} .th-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->add_responsive_control(
				'third_tab_padding',
				[
					'label' 		=> __( 'Padding', 'rasm' ),
					'type' 			=> Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em' ],
					'selectors' 	=> [
						'{{WRAPPER}} .th-text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->end_controls_tab();

			$this->end_controls_tabs();
		$this->end_controls_section();

	}

	protected function render() {

		$settings = $this->get_settings_for_display();

		if( $settings['layout'] == '1' ){
			echo '<div class="container">';
	            echo '<div class="row">';
	                echo '<div class="col-lg-6">';
	                    echo '<div class="testimonial-wrapper">';
	                        echo '<div class="th-carousel number-dots" data-asnavfor="#testiSlide" id="tesitslide-img" data-slide-show="1" data-dots="true" data-xl-dots="true" data-ml-dots="true" data-lg-dots="true" data-md-dots="true" data-fade="true">';

	                            foreach( $settings['slides'] as $singleslide ) {  
	                            	if( ! empty( $singleslide['client_image']['url'] ) ){
			                            echo '<div>';
			                                echo '<div class="testi-slide-img">';
			                                	echo rasm_img_tag( array(
													'url'	=> esc_url( $singleslide['client_image']['url'] ),
												) );
			                                echo '</div>';
			                            echo '</div>';
			                        }
		                        } 
	                        echo '</div>';
	                        if( ! empty( $settings['shape1']['url'] ) ){
		                        echo '<div class="testi-shape">';
		                        	echo rasm_img_tag( array(
										'url'	=> esc_url( $settings['shape1']['url'] ),
									) );
		                        echo '</div>';
		                    }
	                    echo '</div>';
	                echo '</div>';

	                echo '<div class="col-lg-6 wow fadeInRight">';
	                    echo '<div class="title-area text-center">';
	                    	if( ! empty( $settings['section_subtitle'] ) ) {
		                        echo '<span class="th-sub sub-title style2">'.esc_html( $settings['section_subtitle'] ).'</span>';
		                    }

	                        if( ! empty( $settings['title_image']['url'] ) ){
                            	echo rasm_img_tag( array(
									'url'	=> esc_url( $settings['title_image']['url'] ),
								) );
	                        }

	                        if( ! empty( $settings['section_title'] ) ) {
		                        echo '<h2 class="sec-title th-title">'.esc_html( $settings['section_title'] ).'</h2>';
		                    }

	                    echo '</div>';
	                    echo '<div class="testi-item-slide">';
	                        echo '<div class="th-carousel" id="testiSlide" data-slide-show="1" data-fade="true" data-asnavfor=" #tesitslide-img">';

	                        	foreach( $settings['slides'] as $singleslide ) {  
		                            echo '<div>';
		                                echo '<div class="testi-item">';
		                                	if( ! empty( $singleslide['client_image']['url'] ) ){
			                                    echo '<div class="testi-item_img">';
			                                    	echo rasm_img_tag( array(
													'url'	=> esc_url( $singleslide['client_image']['url'] ),
												) );
			                                    echo '</div>';
			                                }
			                                if( ! empty( $singleslide['client_feedback'] ) ) {
			                                    echo '<h3 class="box-title th-text">'.esc_html( $singleslide['client_feedback'] ).'</h3>';
			                                }
		                                    echo '<div class="testi-item_profile">';
		                                        echo '<div class="media-body">';
		                                        	if( ! empty( $singleslide['client_name'] ) ) {
			                                            echo '<h4 class="testi-item_name th-name">'.esc_html( $singleslide['client_name'] ).'</h4>';
			                                        }
			                                        if( ! empty( $singleslide['client_designation'] ) ) {
			                                            echo '<p class="testi-item_desig th-desig">'.esc_html( $singleslide['client_designation'] ).'</p>';
			                                        }
		                                        echo '</div>';
		                                    echo '</div>';
		                                echo '</div>';
		                            echo '</div>';
		                        }
	                        echo '</div>';
	                        if( ! empty( $settings['quote']['url'] ) ){
                                echo '<div class="testi-quote">';
                                	echo rasm_img_tag( array(
									'url'	=> esc_url( $settings['quote']['url'] ),
								) );
                                echo '</div>';
                            }
                            if( ! empty( $settings['shape2']['url'] ) ){
                                echo '<div class="testi-shape1">';
                                	echo rasm_img_tag( array(
									'url'	=> esc_url( $settings['shape2']['url'] ),
								) );
                                echo '</div>';
                            }
                            if( ! empty( $settings['shape3']['url'] ) ){
                                echo '<div class="testi-shape2">';
                                	echo rasm_img_tag( array(
									'url'	=> esc_url( $settings['shape3']['url'] ),
								) );
                                echo '</div>';
                            }
	                    echo '</div>';
	                echo '</div>';
	            echo '</div>';
	        echo '</div>';
	    }elseif( $settings['layout'] == '2' ){
	    	echo '<div class="row slider-shadow th-carousel" data-slide-show="3" data-lg-slide-show="2" data-sm-slide-show="1" data-xs-slide-show="1">';
                foreach( $settings['slides'] as $singleslide ) { 
	                echo '<div class="col-md-6 col-lg-4">';
	                    echo '<div class="testi-grid">';
	                    	if( ! empty( $singleslide['client_image']['url'] ) ){
                                echo '<div class="testi-grid_img">';
                                	echo rasm_img_tag( array(
									'url'	=> esc_url( $singleslide['client_image']['url'] ),
								) );
                                echo '</div>';
                            }
                            if( ! empty( $singleslide['client_feedback'] ) ) {
                                echo '<h3 class="box-title th-text">'.esc_html( $singleslide['client_feedback'] ).'</h3>';
                            }
	                        echo '<div class="testi-grid_profile">';
	                            echo '<div class="media-body">';
	                            	if( ! empty( $singleslide['client_name'] ) ) {
		                                echo '<h5 class="testi-grid_name th-name">'.esc_html( $singleslide['client_name'] ).'</h5>';
		                            }
		                            if( ! empty( $singleslide['client_designation'] ) ) {
		                                echo '<p class="testi-grid_desig th-desig">'.esc_html( $singleslide['client_designation'] ).'</p>';
		                            }
	                            echo '</div>';
	                        echo '</div>';
	                        if( ! empty( $settings['quote']['url'] ) ){
                                echo '<div class="testi-quote">';
                                	echo rasm_img_tag( array(
									'url'	=> esc_url( $settings['quote']['url'] ),
								) );
                                echo '</div>';
                            }
	                        if( ! empty( $settings['shape1']['url'] ) ){
                                echo '<div class="testi-shape1">';
                                	echo rasm_img_tag( array(
									'url'	=> esc_url( $settings['shape1']['url'] ),
								) );
                                echo '</div>';
                            }
                            if( ! empty( $settings['shape2']['url'] ) ){
                                echo '<div class="testi-shape2">';
                                	echo rasm_img_tag( array(
									'url'	=> esc_url( $settings['shape2']['url'] ),
								) );
                                echo '</div>';
                            }
	                    echo '</div>';
	                echo '</div>';
	            }
                
           	echo '</div>';
	    }elseif( $settings['layout'] == '3' ){
	    	echo '<div class="row slider-shadow th-carousel" data-slide-show="2" data-lg-slide-show="2" data-sm-slide-show="1" data-xs-slide-show="1">';
                
                foreach( $settings['slides'] as $singleslide ) { 
	                echo '<div class="col-md-6 col-lg-4">';
	                    echo '<div class="testi-grid style2">';
	                        if( ! empty( $singleslide['client_image']['url'] ) ){
                                echo '<div class="testi-grid_img">';
                                	echo rasm_img_tag( array(
									'url'	=> esc_url( $singleslide['client_image']['url'] ),
								) );
                                echo '</div>';
                            }
	                        echo '<div class="testi-grid_content">';
	                            echo '<div class="star-icon">';
	                            	if( $singleslide['client_rating'] == 'one' ){
                                        echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                        echo '<a href="#"><i class="fa fa-star"></i></a>';
                                        echo '<a href="#"><i class="fa fa-star"></i></a>';
                                        echo '<a href="#"><i class="fa fa-star"></i></a>';
                                        echo '<a href="#"><i class="fa fa-star"></i></a>';
                                    }elseif( $singleslide['client_rating'] == 'two' ){
                                        echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                        echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                        echo '<a href="#"><i class="fa fa-star"></i></a>';
                                        echo '<a href="#"><i class="fa fa-star"></i></a>';
                                        echo '<a href="#"><i class="fa fa-star"></i></a>';
                                    }elseif( $singleslide['client_rating'] == 'three' ){
                                        echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                        echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                        echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                        echo '<a href="#"><i class="fa fa-star"></i></a>';
                                        echo '<a href="#"><i class="fa fa-star"></i></a>';
                                    }elseif( $singleslide['client_rating'] == 'four' ){
                                        echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                        echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                        echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                        echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                        echo '<a href="#"><i class="fa fa-star"></i></a>';
                                    }else{
                                        echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                        echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                        echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                        echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                        echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    }
	                           
	                            echo '</div>';
	                            if( ! empty( $singleslide['client_feedback'] ) ) {
		                            echo '<p class="testi-grid_text th-text">'.esc_html( $singleslide['client_feedback'] ).'</p>';
		                        }
	                            echo '<div class="testi-grid_profile">';
	                                echo '<div class="media-body">';
	                                    if( ! empty( $singleslide['client_name'] ) ) {
			                                echo '<h5 class="testi-grid_name th-name">'.esc_html( $singleslide['client_name'] ).'</h5>';
			                            }
			                            if( ! empty( $singleslide['client_designation'] ) ) {
			                                echo '<p class="testi-grid_desig th-desig">'.esc_html( $singleslide['client_designation'] ).'</p>';
			                            }
	                                echo '</div>';
	                            echo '</div>';
	                        echo '</div>';
	                        if( ! empty( $settings['quote']['url'] ) ){
                                echo '<div class="testi-quote">';
                                	echo rasm_img_tag( array(
									'url'	=> esc_url( $settings['quote']['url'] ),
								) );
                                echo '</div>';
                            }
	                        if( ! empty( $settings['shape1']['url'] ) ){
                                echo '<div class="testi-shape1">';
                                	echo rasm_img_tag( array(
									'url'	=> esc_url( $settings['shape1']['url'] ),
								) );
                                echo '</div>';
                            }
                            if( ! empty( $settings['shape2']['url'] ) ){
                                echo '<div class="testi-shape2">';
                                	echo rasm_img_tag( array(
									'url'	=> esc_url( $settings['shape2']['url'] ),
								) );
                                echo '</div>';
                            }
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
	    }elseif( $settings['layout'] == '4' ){
	    	echo '<div class="testimonial-sec overflow-hidden ">';
        	echo '<div class="container th-container">';
            echo '<div class="testi-area">';
            echo '<div class="row">';
            echo '<div class="col-12">';
		    	echo '<div class="testi-box-slide th-carousel" id="testiSlide4" data-fade="true" data-slide-show="1">';

		    		foreach( $settings['slides'] as $singleslide ) { 
		                echo '<div>';
		                    echo '<div class="testi-box">';
		                    	if( ! empty( $singleslide['client_image']['url'] ) ){
	                                echo '<div class="testi-box_img">';
	                                	echo rasm_img_tag( array(
											'url'	=> esc_url( $singleslide['client_image']['url'] ),
										) );
										if( ! empty( $settings['quote']['url'] ) ){
											echo '<div class="testi-quote_img"><img src="'.esc_url( $settings['quote']['url'] ).'" alt=""></div>';
										}

	                                echo '</div>';
	                            }
		                        echo '<div class="testi-box_content wow fadeInUp">';
		                            echo '<div class="title-area mb-25">';

		                            	if( ! empty( $settings['section_subtitle'] ) ) {
					                        echo '<span class="th-sub sub-title">'.esc_html( $settings['section_subtitle'] ).'';
					                    }

				                        if( ! empty( $settings['title_image']['url'] ) ){
			                            	echo rasm_img_tag( array(
												'url'	=> esc_url( $settings['title_image']['url'] ),
											) );
				                        }

				                        echo '</span>';

				                        if( ! empty( $settings['section_title'] ) ) {
					                        echo '<h2 class="sec-title th-title">'.esc_html( $settings['section_title'] ).'</h2>';
					                    }
		                            echo '</div>';
		                            if( ! empty( $singleslide['client_feedback'] ) ) {
	                                    echo '<p class="testi-box_text">'.esc_html( $singleslide['client_feedback'] ).'</p>';
	                                }
	                                if( ! empty( $singleslide['client_name'] ) ) {
	                                    echo '<h3 class="testi-box_name th-name">'.esc_html( $singleslide['client_name'] ).'</h3>';
	                                }
	                                if( ! empty( $singleslide['client_designation'] ) ) {
			                            echo '<span class="testi-box_desig">'.esc_html( $singleslide['client_designation'] ).'</span>';
			                        }

		                            echo '<div class="testi-quote"><img src="assets/img/shape/quote_3.png" alt=""></div>';

		                        echo '</div>';
		                        if( ! empty( $settings['shape1']['url'] ) ){
			                        echo '<div class="shape-mockup d-none d-xl-block" data-bottom="0%" data-right="0%"><img src="'.esc_url( $settings['shape1']['url'] ).'" alt="shape">';
			                        echo '</div>';
			                    }

		                    echo '</div>';
		                echo '</div>';
		            }
	            echo '</div>';
	            echo '<div class="testi-box-tab wow fadeInUp" data-asnavfor=".testi-box-slide">';

	            	$i = 0;
	            	foreach( $settings['slides'] as $singleslide ) {  
	            		$i++;
	            		$active_class = $i == 1 ? 'active' : '';

		                echo '<button class="tab-btn '.esc_attr( $active_class ).'" type="button"><img src="'.esc_url( $singleslide['client_image']['url'] ).'" alt="tab-btn image"></button>';
		            }

	                echo '<div class="icon-box">';
	                    echo '<button data-slick-next="#testiSlide4" class="slick-arrow default"><i class="far fa-arrow-right"></i></button>';
	                echo '</div>';

	            echo '</div>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
	    }elseif( $settings['layout'] == '5' ){
	    	echo '<div class="row">';
                echo '<div class="col-lg-7">';
                    echo '<div class="testimonial-wrapper style2 wow fadeInUp">';
                        echo '<div class="th-carousel number-dots" data-asnavfor="#testiSlide" id="tesitslide-img" data-slide-show="1" data-dots="true" data-xl-dots="true" data-ml-dots="true" data-lg-dots="true" data-md-dots="true" data-fade="true">';

                            foreach( $settings['slides'] as $singleslide ) { 
	                            echo '<div>';
	                                echo '<div class="testi-slide-img style2"><img src="'.esc_url( $singleslide['client_image']['url'] ).'" alt=""></div>';
	                            echo '</div>';
	                        }
                        echo '</div>';
                        if( ! empty( $settings['shape1']['url'] ) ){
	                        echo '<div class="testi-shape">';
	                        	echo rasm_img_tag( array(
									'url'	=> esc_url( $settings['shape1']['url'] ),
								) );
	                        echo '</div>';
	                    }
                    echo '</div>';
                echo '</div>';

                echo '<div class="col-lg-5 wow fadeInRight">';
                    echo '<div class="title-area">';
                    	if( ! empty( $settings['section_subtitle'] ) ) {
	                        echo '<span class="th-sub sub-title style2">'.esc_html( $settings['section_subtitle'] ).'</span>';
	                    }

                        if( ! empty( $settings['title_image']['url'] ) ){
                        	echo rasm_img_tag( array(
								'url'	=> esc_url( $settings['title_image']['url'] ),
							) );
                        }

                        if( ! empty( $settings['section_title'] ) ) {
	                        echo '<h2 class="sec-title th-title">'.esc_html( $settings['section_title'] ).'</h2>';
	                    }
                   echo ' </div>';
                    echo '<div class="testi-item-slide style2">';
                        echo '<div class="th-carousel" id="testiSlide" data-slide-show="1" data-fade="true" data-asnavfor=" #tesitslide-img">';

                        	foreach( $settings['slides'] as $singleslide ) {  
	                            echo '<div>';
	                                echo '<div class="testi-item style2">';
	                                	if( ! empty( $singleslide['client_feedback'] ) ) {
		                                    echo '<h3 class="box-title th-text"><i class="fa-solid fa-quote-left"></i>'.esc_html( $singleslide['client_feedback'] ).'<i class="fa-solid fa-quote-right"></i></h3>';
		                                }
	                                    echo '<div class="testi-item_profile">';
	                                    	if( ! empty( $singleslide['client_image']['url'] ) ){
			                                    echo '<div class="testi-item_img">';
			                                    	echo rasm_img_tag( array(
													'url'	=> esc_url( $singleslide['client_image']['url'] ),
												) );
			                                    echo '</div>';
			                                }
	                                        echo '<div class="media-body">';
	                                            if( ! empty( $singleslide['client_name'] ) ) {
		                                            echo '<h4 class="testi-item_name th-name">'.esc_html( $singleslide['client_name'] ).'</h4>';
		                                        }
		                                        if( ! empty( $singleslide['client_designation'] ) ) {
		                                            echo '<p class="testi-item_desig th-desig">'.esc_html( $singleslide['client_designation'] ).'</p>';
		                                        }
	                                        echo '</div>';
	                                    echo '</div>';
	                                echo '</div>';
	                            echo '</div>';
	                        }
                        echo '</div>';
                        if( ! empty( $settings['shape2']['url'] ) ){
                            echo '<div class="testi-shape2">';
                            	echo rasm_img_tag( array(
								'url'	=> esc_url( $settings['shape2']['url'] ),
							) );
                            echo '</div>';
                        }
                    echo '</div>';
                echo '</div>';
            echo '</div>';
	    }elseif( $settings['layout'] == '6' ){
	    	echo '<div class="th-carousel number-dots" data-slide-show="1" data-dots="true" data-xl-dots="true" data-ml-dots="true" data-lg-dots="true" data-md-dots="true" data-fade="true" data-arrows="true">';
                foreach( $settings['slides'] as $singleslide ) {         
	                echo '<div>';
	                    echo '<div class="testi-item style4">';
	                    	if( ! empty( $singleslide['client_image']['url'] ) ){
                                echo '<div class="testi-item_img">';
                                	echo rasm_img_tag( array(
									'url'	=> esc_url( $singleslide['client_image']['url'] ),
								) );
                                echo '</div>';
                            }
	                        echo '<div class="testi-item_profile">';
	                            echo '<div class="media-body">';
	                                if( ! empty( $singleslide['client_name'] ) ) {
                                        echo '<h4 class="testi-item_name th-name">'.esc_html( $singleslide['client_name'] ).'</h4>';
                                    }
	                            echo '</div>';
	                        echo '</div>';
	                        echo '<div class="star-icon">';
	                            if( $singleslide['client_rating'] == 'one' ){
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
                                }elseif( $singleslide['client_rating'] == 'two' ){
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
                                }elseif( $singleslide['client_rating'] == 'three' ){
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
                                }elseif( $singleslide['client_rating'] == 'four' ){
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
                                }else{
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                }
	                        echo '</div>';
	                        if( ! empty( $singleslide['client_feedback'] ) ) {
	                            echo '<p class="testi-item_text th-text">'.esc_html( $singleslide['client_feedback'] ).'</p>';
	                        }
	                    echo '</div>';
	                echo '</div>';
	            }
                
            echo '</div>';
            if( ! empty( $settings['shape1']['url'] ) ){
                echo '<div class="testi-quote">';
                	echo rasm_img_tag( array(
						'url'	=> esc_url( $settings['shape1']['url'] ),
					) );
                echo '</div>';
            }
	    }elseif( $settings['layout'] == '7' ){
	    	echo '<div class="th-carousel testi-area4 number-dots" id="testiSlide" data-slide-show="1" data-dots="true" data-xl-dots="true" data-ml-dots="true" data-lg-dots="true" data-md-dots="true" data-fade="true">';

	    		foreach( $settings['slides'] as $singleslide ) {  
	                echo '<div class="col-md-6 col-lg-4">';
	                    echo '<div class="testi-item style3">';
	                        echo '<div class="star-icon">';
	                            if( $singleslide['client_rating'] == 'one' ){
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
                                }elseif( $singleslide['client_rating'] == 'two' ){
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
                                }elseif( $singleslide['client_rating'] == 'three' ){
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
                                }elseif( $singleslide['client_rating'] == 'four' ){
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
                                }else{
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                }
	                        echo '</div>';
	                        if( ! empty( $singleslide['client_feedback'] ) ) {
		                        echo '<p class="testi-item_text th-text">'.esc_html( $singleslide['client_feedback'] ).'</p>';
		                    }
	                        echo '<div class="testi-item_profile">';
	                        	if( ! empty( $singleslide['client_image']['url'] ) ){
	                                echo '<div class="testi-item_img">';
	                                	echo rasm_img_tag( array(
										'url'	=> esc_url( $singleslide['client_image']['url'] ),
									) );
	                                echo '</div>';
	                            }

	                            echo '<div class="media-body">';
	                            	if( ! empty( $singleslide['client_name'] ) ) {
                                        echo '<h4 class="testi-item_name th-name">'.esc_html( $singleslide['client_name'] ).'</h4>';
                                    }
                                    if( ! empty( $singleslide['client_designation'] ) ) {
			                            echo '<p class="testi-item_desig th-text">'.esc_html( $singleslide['client_designation'] ).'</p>';
			                        }
	                            echo '</div>';
	                        echo '</div>';
	                        if( ! empty( $settings['shape1']['url'] ) ){
				                echo '<div class="testi-quote">';
				                	echo rasm_img_tag( array(
										'url'	=> esc_url( $settings['shape1']['url'] ),
									) );
				                echo '</div>';
				            }
				            if( ! empty( $settings['shape2']['url'] ) ){
				                echo '<div class="testi-shape2">';
				                	echo rasm_img_tag( array(
										'url'	=> esc_url( $settings['shape2']['url'] ),
									) );
				                echo '</div>';
				            }
	                    echo '</div>';
	                echo '</div>';
	            }
                
            echo '</div>';
	    }elseif( $settings['layout'] == '8' ){
	    	echo '<div class="testi-item-slide style3">';
		    	echo '<div class="th-carousel number-dots" id="testiSlide" data-slide-show="1" data-dots="true" data-xl-dots="true" data-ml-dots="true" data-lg-dots="true" data-md-dots="true" data-fade="true">';
	                foreach( $settings['slides'] as $singleslide ) {              
		                echo '<div>';
		                    echo '<div class="testi-item style2">';
		                        echo '<div class="star-icon">';
		                            
		                        echo '</div>';
		                        if( ! empty( $singleslide['client_feedback'] ) ) {
	                                echo '<h3 class="box-title th-text">'.esc_html( $singleslide['client_feedback'] ).'</h3>';
	                            }
		                        echo '<div class="testi-item_profile">';
		                        	if( ! empty( $singleslide['client_image']['url'] ) ){
		                                echo '<div class="testi-item_img">';
		                                	echo rasm_img_tag( array(
											'url'	=> esc_url( $singleslide['client_image']['url'] ),
										) );
		                                echo '</div>';
		                            }
		                            echo '<div class="media-body">';
		                            	if( ! empty( $singleslide['client_name'] ) ) {
			                                echo '<h4 class="testi-item_name th-name">'.esc_html( $singleslide['client_name'] ).'</h4>';
			                            }
			                            if( ! empty( $singleslide['client_designation'] ) ) {
			                                echo '<p class="testi-item_desig th-desig">'.esc_html( $singleslide['client_designation'] ).'</p>';
			                            }
		                            echo '</div>';
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            }
	                
	            echo '</div>';
	            if( ! empty( $settings['shape1']['url'] ) ){
		            echo '<div class="testi-shape3"><img src="'.esc_url( $settings['shape1']['url'] ).'" alt=""></div>';
		        }
	        echo '</div>';
	    }elseif( $settings['layout'] == '9' ){
	    	echo '<div class="testi-block-area">';
		    	echo '<div class="testi-block-slide th-carousel" id="testiSlide4" data-fade="true" data-slide-show="1">';

		    		foreach( $settings['slides'] as $singleslide ) { 
		                echo '<div>';
		                    echo '<div class="testi-block">';
		                        echo '<div class="testi-block_content wow fadeInUp">';
		                            echo '<div class="title-area mb-10">';
		                            	if( ! empty( $settings['section_subtitle'] ) ) {
			                                echo '<span class="sub-title">'.esc_html( $settings['section_subtitle'] ).'</span>';
			                            }
		                                if( ! empty( $settings['title_image']['url'] ) ){
			                            	echo rasm_img_tag( array(
												'url'	=> esc_url( $settings['title_image']['url'] ),
											) );
				                        }
				                        if( ! empty( $settings['section_title'] ) ) {
					                        echo '<h2 class="sec-title">'.esc_html( $settings['section_title'] ).'</h2>';
					                    }
		                            echo '</div>';
		                            if( ! empty( $settings['shape1']['url'] ) ){
			                            echo '<div class="testi-block_icon"><img src="'.esc_url( $settings['shape1']['url'] ).'" alt=""></div>';
			                        }
			                        if( ! empty( $singleslide['client_feedback'] ) ) {
	                                    echo '<p class="testi-block_text th-text">'.esc_html( $singleslide['client_feedback'] ).'</p>';
	                                }
	                                if( ! empty( $singleslide['client_name'] ) ) {
	                                    echo '<h3 class="testi-block_name th-name">'.esc_html( $singleslide['client_name'] ).'</h3>';
	                                }
	                                if( ! empty( $singleslide['client_designation'] ) ) {
			                            echo '<span class="testi-block_desig th-desig">'.esc_html( $singleslide['client_designation'] ).'</span>';
			                        }
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            }
	            echo '</div>';
	            echo '<div class="testi-block-tab wow fadeInUp" data-asnavfor=".testi-block-slide">';
	            	$i = 0;
	            	foreach( $settings['slides'] as $singleslide ) {  
	            		$i++;
	            		$active_class = $i == 1 ? 'active' : '';
		                echo '<button class="tab-btn '.esc_attr( $active_class ).'" type="button"><img src="'.esc_url( $singleslide['client_image']['url'] ).'" alt="tab-btn image"></button>';
		            }
	            echo '</div>';
            echo '</div>';
	    }elseif( $settings['layout'] == '10' ){
	    	echo '<div class="row slider-shadow th-carousel" data-slide-show="3" data-lg-slide-show="2" data-sm-slide-show="1" data-xs-slide-show="1">';

                foreach( $settings['slides'] as $singleslide ) { 
	                echo '<div class="col-md-6 col-lg-4">';
	                    echo '<div class="testi-grid style4 wow fadeInUp">';
	                    	if( ! empty( $singleslide['client_image']['url'] ) ){
		                        echo '<div class="testi-grid_img"><img src="'.esc_url( $singleslide['client_image']['url'] ).'" alt=""></div>';
		                    }
	                        echo '<div class="testi-grid_profile">';
	                            echo '<div class="media-body">';
	                            	if( ! empty( $singleslide['client_name'] ) ) {
		                                echo '<h5 class="testi-grid_name th-name">'.esc_html( $singleslide['client_name'] ).'</h5>';
		                            }
		                            if( ! empty( $singleslide['client_designation'] ) ) {
		                                echo '<p class="testi-grid_desig th-desig">'.esc_html( $singleslide['client_designation'] ).'</p>';
		                            }
	                            echo '</div>';
	                        echo '</div>';
	                        if( ! empty( $singleslide['client_feedback'] ) ) {
		                        echo '<p class="testi-grid_text th-text">'.esc_html( $singleslide['client_feedback'] ).'</p>';
		                    }
		                    if( ! empty( $settings['quote']['url'] ) ){
		                        echo '<div class="testi-quote"><img src="'.esc_url( $settings['quote']['url'] ).'" alt=""></div>';
		                    }
	                        echo '<div class="star-icon">';
	                            if( $singleslide['client_rating'] == 'one' ){
                                    echo '<a href="#"><i class="fa-regular fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                }elseif( $singleslide['client_rating'] == 'two' ){
                                    echo '<a href="#"><i class="fa-regular fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-regular fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                }elseif( $singleslide['client_rating'] == 'three' ){
                                    echo '<a href="#"><i class="fa-regular fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-regular fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-regular fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                }elseif( $singleslide['client_rating'] == 'four' ){
                                    echo '<a href="#"><i class="fa-regular fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-regular fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-regular fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-regular fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
                                }else{
                                    echo '<a href="#"><i class="fa-regular fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-regular fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-regular fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-regular fa-star"></i></a>';
                                    echo '<a href="#"><i class="fa-regular fa-star"></i></a>';
                                }
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
	    }else{
	    	echo '<div class="position-relative overflow-hidden">';
		        echo '<div class="container">';
		            echo '<div class="row align-items-center">';
		                echo '<div class="col-lg-5">';
		                    echo '<div class="testimonial-wrapper style4 wow fadeInLeft">';
		                        echo '<div class="th-carousel" data-asnavfor="#testiSlide" id="tesitslide-img" data-slide-show="1" data-fade="true">';
		                        	foreach( $settings['slides'] as $singleslide ) { 
		                            	echo '<div><div class="testi-slide-img style4"><img src="'.esc_url( $singleslide['client_image']['url'] ).'" alt=""></div></div>';
		                            }
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';

		                echo '<div class="col-lg-7 wow fadeInRight">';
		                    echo '<div class="testi-grid-slide style3">';
		                        echo '<div class="title-area">';
		                            echo '<span class="sub-title text-white"><img src="'.esc_url( $settings['title_image']['url'] ).'" alt="shape">'.esc_html( $settings['section_subtitle'] ).'</span>';
		                            echo '<h2 class="sec-title text-white">'.esc_html( $settings['section_title'] ).'</h2>';
		                        echo '</div>';
		                        echo '<div class="th-carousel number-dots" id="testiSlide" data-slide-show="1" data-dots="true" data-xl-dots="true" data-ml-dots="true" data-lg-dots="true" data-md-dots="true" data-fade="true" data-asnavfor=" #tesitslide-img">';

		                        	foreach( $settings['slides'] as $singleslide ) { 
			                            echo '<div class="testi-item style5">';
			                               	echo ' <div class="star-icon">';
				                                if( $singleslide['client_rating'] == 'one' ){
				                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
				                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
				                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
				                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
				                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
				                                }elseif( $singleslide['client_rating'] == 'two' ){
				                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
				                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
				                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
				                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
				                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
				                                }elseif( $singleslide['client_rating'] == 'three' ){
				                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
				                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
				                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
				                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
				                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
				                                }elseif( $singleslide['client_rating'] == 'four' ){
				                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
				                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
				                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
				                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
				                                    echo '<a href="#"><i class="fa fa-star"></i></a>';
				                                }else{
				                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
				                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
				                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
				                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
				                                    echo '<a href="#"><i class="fa-solid fa-star"></i></a>';
				                                } 

			                                echo '</div>';
			                                 if( ! empty( $singleslide['client_feedback'] ) ) {
				                                echo '<p class="testi-item_text th-text">'.esc_html( $singleslide['client_feedback'] ).'</p>';
				                            }
			                                echo '<div class="testi-item_profile">';
			                                    echo '<div class="media-body">';
			                                    	if( ! empty( $singleslide['client_name'] ) ) {
						                                echo '<h4 class="testi-item_name">'.esc_html( $singleslide['client_name'] ).'</h4>';
						                            }
						                            if( ! empty( $singleslide['client_designation'] ) ) {
						                                echo '<p class="testi-item_desig">'.esc_html( $singleslide['client_designation'] ).'</p>';
						                            }
			                                    echo '</div>';

			                                echo '</div>';
			                                if( ! empty( $settings['quote']['url'] ) ){
				                                echo '<div class="testi-quote"><img src="'.esc_url( $settings['quote']['url'] ).'" alt=""></div>';
				                            }
			                                if( ! empty( $settings['shape1']['url'] ) ){
				                                echo '<div class="testi-shape2"><img src="'.esc_url( $settings['shape1']['url'] ).'" alt=""></div>';
				                            }
			                            echo '</div>';
			                        }
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
	    }
	}

}