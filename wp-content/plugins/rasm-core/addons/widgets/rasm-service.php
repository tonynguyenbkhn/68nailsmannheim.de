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
 * Service Widget .
 *
 */
class rasm_Service extends Widget_Base {

	public function get_name() {
		return 'rasmservice';
	}
	public function get_title() {
		return __( 'Services', 'rasm' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'rasm' ];
	}

	protected function register_controls() {

		 $this->start_controls_section(
			'service_section',
			[
				'label'     => __( 'Services', 'rasm' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
			]
        );

		$this->add_control(
			'service_style',
			[
				'label' 	=> __( 'Services Style', 'rasm' ),
				'type' 		=> Controls_Manager::SELECT,
				'default' 	=> '1',
				'options' 	=> [
					'1'  		=> __( 'Style One', 'rasm' ),
					'2'  		=> __( 'Style Two', 'rasm' ),
					'3'  		=> __( 'Style Three', 'rasm' ),
					'4'  		=> __( 'Style Four', 'rasm' ),
					'5'  		=> __( 'Style Five', 'rasm' ),
					'6'  		=> __( 'Style Six', 'rasm' ),
					'7'  		=> __( 'Style Seven', 'rasm' ),
					'8'  		=> __( 'Style Eignt', 'rasm' ),
					'9'  		=> __( 'Style Nine', 'rasm' ),
					'10'  		=> __( 'Style Ten', 'rasm' ),
				],
			]
		);

		// $this->add_control(
		// 	'arrow_id', [
		// 		'label' 		=> __( 'Arrow ID', 'rasm' ),
		// 		'description' 		=> __( 'If arrow widget connect this slider', 'rasm' ),
		// 		'type' 			=> Controls_Manager::TEXTAREA,
		// 		'default' 		=> __( 'serviceSlide' , 'rasm' ),
		// 		'rows' 			=> 2,
		// 		'condition'	=> [
		// 			'layout_style' => ['1', '2']
		// 		]
		// 	]
  //       );

		// $this->add_control(
		// 	'shape',
		// 	[
		// 		'label'     => __( 'Background Shape', 'rasm' ),
		// 		'type'      => Controls_Manager::MEDIA,
		// 		'dynamic'   => [
		// 			'active' => true,
		// 		],
		// 		// 'condition'	=> [
		// 		// 	'layout_style' => ['1', '2']
		// 		// ]
		// 	]
		// );

		$repeater = new Repeater();

		$repeater->add_control(
			'service_img',
			[
				'label'     => __( 'icon', 'rasm' ),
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
			'service_thumb',
			[
				'label'     => __( 'Image', 'rasm' ),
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
			'service_title',
            [
				'label'         => __( 'Title', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Title' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);

        $repeater->add_control(
			'service_desc',
            [
				'label'         => __( 'Description', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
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
			'service_list',
			[
				'label' 		=> __( 'Service Lists', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'service_title' 		=> __( 'Personalized Learning', 'rasm' ),
					],
				],
			]
		);
		$this->add_control(
			'shape_img',
			[
				'label'     => __( 'Shape Image', 'rasm' ),
				'type'      => Controls_Manager::MEDIA,
				'dynamic'   => [
					'active' => true,
				],
				'default' 		=> [
					'url' 		=> Utils::get_placeholder_image_src(),
				],
				'condition'		=> [ 'service_style' => ['3','4','7','9']  ],
			]
		);
		$this->add_control(
			'shape_img2',
			[
				'label'     => __( 'Shape Image 2', 'rasm' ),
				'type'      => Controls_Manager::MEDIA,
				'dynamic'   => [
					'active' => true,
				],
				'default' 		=> [
					'url' 		=> Utils::get_placeholder_image_src(),
				],
				'condition'		=> [ 'service_style' => ['4','9']  ],
			]
		);

		// $this->add_control(
		// 	'use_slider',
		// 	[
		// 		'label' 		=> __( 'Use it as slider?', 'rasm' ),
		// 		'type' 			=> Controls_Manager::SWITCHER,
		// 		'label_on' 		=> __( 'Show', 'rasm' ),
		// 		'label_off' 	=> __( 'Hide', 'rasm' ),
		// 		'return_value' 	=> 'yes',
		// 		'default' 		=> 'yes',
		// 		'condition'		=> [ 'service_style' => ['5']  ],
		// 	]
		// );

		

        $this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------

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
					'label' => esc_html__( 'Title', 'rasm' ),
				]
			);

			$this->add_control(
				'first_tab_color',
				[
					'label' 		=> __( 'Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th-title a'	=> 'color: {{VALUE}}!important;',
						'{{WRAPPER}} .th-title'	=> 'color: {{VALUE}}!important;',
						'{{WRAPPER}} .text-white'	=> '--white-color: {{VALUE}}!important;',
					],
				]
			);
			
			$this->add_control(
				'first_tab_color2',
				[
					'label' 		=> __( 'Hover Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th-bg:hover .th-title a'	=> 'color: {{VALUE}}!important;',
						'{{WRAPPER}} .th-title a'	=> 'color: {{VALUE}}!important;',
						'{{WRAPPER}} .text-white a'	=> '--theme-color: {{VALUE}}!important;',
					],
				]
			);

			$this->add_group_control(
			Group_Control_Typography::get_type(),
					[
					'name' 			=> 'first_tab_typography',
						'label' 		=> __( 'Typography', 'rasm' ),
						'selector' 	=> '{{WRAPPER}} .th-title',
				]
			);

			$this->add_responsive_control(
				'first_tab_margin',
				[
					'label' 		=> __( 'Margin', 'rasm' ),
					'type' 			=> Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em' ],
					'selectors' 	=> [
						'{{WRAPPER}} .th-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
						'{{WRAPPER}} .th-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->end_controls_tab();

			//--------------------secound--------------------//
			$this->start_controls_tab(
				'sec_style_tab',
				[
					'label' => esc_html__( 'Content', 'rasm' ),
				]
			);

			$this->add_control(
				'sec_tab_color',
				[
					'label' 		=> __( 'Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th-desc'	=> 'color: {{VALUE}}!important;',
					],
				]
			);

			$this->add_group_control(
			Group_Control_Typography::get_type(),
					[
					'name' 			=> 'sec_tab_typography',
						'label' 		=> __( 'Typography', 'rasm' ),
						'selector' 	=> '{{WRAPPER}} .th-desc',
				]
			);

			$this->add_responsive_control(
				'sec_tab_margin',
				[
					'label' 		=> __( 'Margin', 'rasm' ),
					'type' 			=> Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em' ],
					'selectors' 	=> [
						'{{WRAPPER}} .th-desc' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
						'{{WRAPPER}} .th-desc' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->end_controls_tab();

		

		$this->end_controls_tabs();
		$this->end_controls_section();

	}

	protected function render() {

        $settings = $this->get_settings_for_display();
        if( $settings['service_style'] == '1' ){

		    	echo '<div class="row slider-shadow th-carousel number-dots" id="serviceSlide" data-slide-show="4" data-lg-slide-show="3" data-md-slide-show="2" data-sm-slide-show="2" data-dots="true" data-xl-dots="true" data-ml-dots="true" data-lg-dots="true" data-md-dots="true">';
		    
	        	foreach( $settings['service_list'] as $data ) {
		            echo '<div class="col-md-6 col-lg-6 col-xl-4">';
		                echo '<div class="service-box">';
		                    echo '<div class="service-box_icon">';
		                    	if( !empty( $data['service_img']['url'] ) ){
			                        echo '<div class="global-icon">';
			                            echo rasm_img_tag( array(
											'url'   => esc_url( $data['service_img']['url']  ),
										));
			                        echo '</div>';
			                    }

		                    echo '</div>';
		                    if( ! empty( $data['service_title'] ) ){
			                    echo '<h3 class="th-title box-title"><a href="'.esc_url( $data['button_link'] ).'">'.esc_html( $data['service_title'] ).'</a></h3>';
			                }
			                if( ! empty( $data['service_desc'] ) ){
			                    echo '<p class="service-box_text th-desc">'.esc_html( $data['service_desc'] ).'</p>';
			                }
		                echo '</div>';

		            echo '</div>';
		        }
	        echo '</div>';
	    }elseif( $settings['service_style'] == '2' ){
	    	foreach( $settings['service_list'] as $data ) {
		    	echo '<div class="service-item wow fadeInLeft">';
		    		if( !empty( $data['service_img']['url'] ) ){
                        echo '<div class="service-item_img global-img">';
                            echo rasm_img_tag( array(
								'url'   => esc_url( $data['service_img']['url']  ),
							));
                        echo '</div>';
                    }
	                echo '<div class="service-item_wrapper">';
	                	if( ! empty( $data['service_title'] ) ){
		                    echo '<h3 class="box-title th-title"><a href="'.esc_url( $data['button_link'] ).'">'.esc_html( $data['service_title'] ).'</a></h3>';
		                }
	                    echo '<div class="service-item_icon"><i class="fa-regular fa-arrow-right"></i></div>';
	                echo '</div>';
	            echo '</div>';
	        }
	    }elseif( $settings['service_style'] == '3' ){
	    	echo '<div class="row gy-4">';
	    		$i = 0;
	    		foreach( $settings['service_list'] as $data ) {
	    			$i++;
		        	$k = str_pad($i, 2, '0', STR_PAD_LEFT);

	                echo '<div class="col-md-6 col-lg-6 col-xl-4">';
	                    echo '<div class="service-grid">';
	                        if( !empty( $settings['shape_img']['url'] ) ){
		                    	echo '<div class="service-grid_overlay" data-bg-src="'.esc_url( $settings['shape_img']['url']  ).'"></div>';
		                    }
	                        echo '<h3 class="service-grid_number">'.esc_html($k).'</h3>';
	                        if( !empty( $data['service_img']['url'] ) ){
		                        echo '<div class="service-grid_icon">';
		                            echo rasm_img_tag( array(
										'url'   => esc_url( $data['service_img']['url']  ),
									));
		                        echo '</div>';
		                    }
	                        echo '<div class="service-grid-content">';
	                        	if( ! empty( $data['service_title'] ) ){
				                    echo '<h3 class="box-title th-title"><a href="'.esc_url( $data['button_link'] ).'">'.esc_html( $data['service_title'] ).'</a></h3>';
				                }
				                if( ! empty( $data['service_desc'] ) ){
				                    echo '<p class="service-grid_text th-desc">'.esc_html( $data['service_desc'] ).'</p>';
				                }
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
	    }elseif( $settings['service_style'] == '4' ){
	    	echo '<div class="row slider-shadow th-carousel" id="serviceSlide1" data-slide-show="3" data-lg-slide-show="2" data-md-slide-show="2" data-sm-slide-show="1" data-arrows="true">';
	    		foreach( $settings['service_list'] as $data ) {
	                echo '<div class="col-md-6 col-lg-6 col-xl-4">';
	                    echo '<div class="service-card">';
	                    	if( !empty( $settings['shape_img']['url'] ) ){
		                        echo '<div class="service-card_overlay" data-bg-src="'.esc_url( $settings['shape_img']['url']  ).'"></div>';
		                    }
		                    if( !empty( $data['service_img']['url'] ) ){
		                        echo '<div class="service-card_img"><img src="'.esc_url( $data['service_img']['url']  ).'" alt="">';
		                            echo '<div class="service-card_overlay2" data-bg-src="'.esc_url( $settings['shape_img2']['url']  ).'"></div>';
		                        echo '</div>';
		                    }

	                        echo '<div class="service-card_icon"> <i class="fa-light fa-arrow-up-right"></i></div>';
	                        echo '<div class="service-card-content">';

	                            if( ! empty( $data['service_title'] ) ){
				                    echo '<h3 class="box-title th-title"><a href="'.esc_url( $data['button_link'] ).'">'.esc_html( $data['service_title'] ).'</a></h3>';
				                }

	                            if( ! empty( $data['service_desc'] ) ){
				                    echo '<p class="service-card_text th-desc">'.esc_html( $data['service_desc'] ).'</p>';
				                }
				                if( ! empty( $data['button_text'] ) ){
		                            echo '<a href="'.esc_url( $data['button_link'] ).'" class="th-btn style2">'.esc_html( $data['button_text'] ).'<i class="fa-solid fa-arrow-right ms-2"></i></a>';
		                        }
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
	    }elseif( $settings['service_style'] == '5' ){
	    	
		    echo '<div class="row gy-5">';
		    
	        	foreach( $settings['service_list'] as $data ) {
		            echo '<div class="col-md-6 col-lg-4 col-xl-3">';
		                echo '<div class="service-box">';
		                    echo '<div class="service-box_icon">';
		                    	if( !empty( $data['service_img']['url'] ) ){
			                        echo '<div class="global-icon">';
			                            echo rasm_img_tag( array(
											'url'   => esc_url( $data['service_img']['url']  ),
										));
			                        echo '</div>';
			                    }

		                    echo '</div>';
		                    if( ! empty( $data['service_title'] ) ){
			                    echo '<h3 class="th-title box-title"><a href="'.esc_url( $data['button_link'] ).'">'.esc_html( $data['service_title'] ).'</a></h3>';
			                }
			                if( ! empty( $data['service_desc'] ) ){
			                    echo '<p class="service-box_text th-desc">'.esc_html( $data['service_desc'] ).'</p>';
			                }
		                echo '</div>';
		                if( !empty( $data['service_thumb']['url'] ) ){
			                echo '<div class="service-img">';
						        echo rasm_img_tag( array(
									'url'   => esc_url( $data['service_thumb']['url']  ),
								));
						    echo '</div>';
						}

		            echo '</div>';
		        }
	        echo '</div>';
	    }elseif( $settings['service_style'] == '6' ){
	    	echo '<div class="row slider-shadow th-carousel" id="serviceSlide1" data-slide-show="4" data-lg-slide-show="3" data-md-slide-show="2" data-sm-slide-show="1" data-arrows="true">';
	    		foreach( $settings['service_list'] as $data ) {
	                echo '<div class="col-xl-4 col-md-6">';
	                    echo '<div class="service-box style2">';
	                    	if( !empty( $data['service_img']['url'] ) ){
		                        echo '<div class="service-box_icon"> <img src="'.esc_url( $data['service_img']['url']  ).'" alt=""></div>';
		                    }
	                        echo '<div class="service-box-content">';
	                        	if( ! empty( $data['service_title'] ) ){
				                    echo '<h3 class="th-title box-title"><a href="'.esc_url( $data['button_link'] ).'">'.esc_html( $data['service_title'] ).'</a></h3>';
				                }
	                            if( ! empty( $data['service_desc'] ) ){
				                    echo '<p class="service-box_text th-desc">'.esc_html( $data['service_desc'] ).'</p>';
				                }
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }

            echo '</div>';
	    }elseif( $settings['service_style'] == '7' ){
	    	echo '<div class="row slider-shadow th-carousel number-dots" id="serviceSlide" data-slide-show="4" data-lg-slide-show="3" data-md-slide-show="2" data-sm-slide-show="2" data-dots="true" data-xl-dots="true" data-ml-dots="true" data-lg-dots="true" data-md-dots="true">';
	    		foreach( $settings['service_list'] as $data ) {
	                echo '<div class="col-xl-4 col-md-6">';
	                    echo '<div class="service-box style3">';
	                    	if( !empty( $settings['shape_img']['url'] ) ){
		                        echo '<div class="service-box_overlay" data-bg-src="'.esc_url( $settings['shape_img']['url']  ).'"></div>';
		                    }
		                    if( !empty( $data['service_img']['url'] ) ){
		                        echo '<div class="service-box_icon">';
		                        	echo rasm_img_tag( array(
										'url'   => esc_url( $data['service_img']['url']  ),
									));
		                        echo '</div>';
		                    }
	                        echo '<div class="service-box-content">';
	                        	if( ! empty( $data['service_title'] ) ){
				                    echo '<h3 class="th-title box-title"><a href="'.esc_url( $data['button_link'] ).'">'.esc_html( $data['service_title'] ).'</a></h3>';
				                }
	                            if( ! empty( $data['service_desc'] ) ){
				                    echo '<p class="service-box_text th-desc">'.esc_html( $data['service_desc'] ).'</p>';
				                }
	                        echo '</div>';
	                        echo '<div class="dots"> <span></span> <span></span> <span></span><span></span> </div>';
	                    echo '</div>';
	                echo '</div>';
	            }

            echo '</div>';
	    }elseif( $settings['service_style'] == '8' ){
	    	echo '<div class="row gy-4 justify-content-center">';
	    		foreach( $settings['service_list'] as $data ) {
	                echo '<div class="col-md-6 col-lg-4">';
	                    echo '<div class="service-item style4 wow fadeInUp">';
	                    	if( !empty( $data['service_img']['url'] ) ){
		                        echo '<div class="service-item_img global-img">';
		                        	echo rasm_img_tag( array(
										'url'   => esc_url( $data['service_img']['url']  ),
									));
		                        echo '</div>';
		                    }
	                        echo '<div class="service-item_content">';
	                            if( ! empty( $data['service_title'] ) ){
				                    echo '<h3 class="th-title box-title"><a href="'.esc_url( $data['button_link'] ).'">'.esc_html( $data['service_title'] ).'</a></h3>';
				                }
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }

            echo '</div>';
	    }elseif( $settings['service_style'] == '9' ){
	    	echo '<div class="row slider-shadow th-carousel" id="serviceSlide7" data-slide-show="3" data-lg-slide-show="3" data-md-slide-show="2" data-sm-slide-show="1" data-arrows="true">';
	    		foreach( $settings['service_list'] as $data ) {
	                echo '<div class="col-md-6 col-lg-4">';
	                    echo '<div class="service-item style3 wow fadeInUp">';
	                    	if( !empty( $data['service_thumb']['url'] ) ){
		                        echo '<div class="service-item_img global-img">';
		                            echo rasm_img_tag( array(
										'url'   => esc_url( $data['service_thumb']['url']  ),
									));
		                        echo '</div>';
		                    }
	                        echo '<div class="service-item_content">';
	                        	if( !empty( $data['service_img']['url'] ) ){
		                            echo '<div class="service-item_icon"><img src="'.esc_url( $data['service_img']['url']  ).'" alt=""></div>';
		                        }
		                        if( ! empty( $data['service_title'] ) ){
		                            echo '<h3 class="box-title th-title">'.esc_html( $data['service_title'] ).'</h3>';
		                        }
		                        if( ! empty( $data['service_desc'] ) ){
		                            echo '<p class="service-item_text th-desc">'.esc_html( $data['service_desc'] ).'</p>';
		                        }
		                        if( ! empty( $data['button_text'] ) ){
		                            echo '<a href="'.esc_url( $data['button_link'] ).'" class="line-btn">'.esc_html( $data['button_text'] ).'<i class="fa-solid fa-arrow-right ms-2"></i></a>';
		                        }
	                        echo '</div>';
	                        if( !empty( $settings['shape_img']['url'] ) ){
		                        echo '<div class="service-shape style1"><img src="'.esc_url( $settings['shape_img']['url']  ).'" alt=""></div>';
		                    }
		                    if( !empty( $settings['shape_img2']['url'] ) ){
		                        echo '<div class="service-shape style2"><img src="'.esc_url( $settings['shape_img2']['url']  ).'" alt=""></div>';
		                    }
	                    echo '</div>';
	                echo '</div>';
	            }

            echo '</div>';
	    }else{
	    	echo '<div class="row gy-4 justify-content-center">';
	    		foreach( $settings['service_list'] as $data ) {
	                echo '<div class="col-md-6 col-lg-4">';

	                    echo '<div class="service-item style5 wow fadeInUp" data-bg-src="'.esc_url( $data['service_thumb']['url']  ).'">';
	                    	if( !empty( $data['service_img']['url'] ) ){
		                        echo '<div class="service-icon">';
		                            echo rasm_img_tag( array(
										'url'   => esc_url( $data['service_img']['url']  ),
									));
		                        echo '</div>';
		                    }
		                    if( ! empty( $data['service_title'] ) ){
		                        echo '<h3 class="box-title text-white th-title"><a href="'.esc_url( $data['button_link'] ).'">'.esc_html( $data['service_title'] ).'</a></h3>';
		                    }
	                    echo '</div>';
	                echo '</div>';
	            }

            echo '</div>';
	    }
	}

}