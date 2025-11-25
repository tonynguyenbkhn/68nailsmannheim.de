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
 * Price Widget .
 *
 */
class Rasm_Price extends Widget_Base {

	public function get_name() {
		return 'rasmprice';
	}
	public function get_title() {
		return __( 'Price Box', 'rasm' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'rasm' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'price_section',
			[
				'label' 	=> __( 'Price Box', 'rasm' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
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
					'2'  		=> __( 'Style Two', 'rasm' ),
					'3'  		=> __( 'Style Three', 'rasm' ),
					'4'  		=> __( 'Style Four', 'rasm' ),
					'5'  		=> __( 'Style Five', 'rasm' ),
				],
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
				'condition'	=> [
					'layout_style' => ['1','4']
				]	
			]
		); 

        $this->add_control(
			'title',
			[
				'label'     => __( 'Title', 'rasm' ),
                'type'      => Controls_Manager::TEXTAREA,
                'rows' 		=> 2,
                 'default'  	=> esc_html__( 'Basic Plan', 'rasm' ),
                 'condition'	=> [
					'layout_style' => ['1','4']
				]	
			]
        );

        $this->add_control(
			'price',
			[
				'label'     => __( 'Price/Content', 'rasm' ),
                'type'      => Controls_Manager::TEXTAREA,
                'rows' 		=> 3,
                 'default'  	=> esc_html__( '$55/Per Month', 'rasm' ),
                 'condition'	=> [
					'layout_style' => ['1']
				]	
			]
        );	

        $this->add_control(
			'button_text',
			[
				'label' 	=> esc_html__( 'Button Text', 'rasm' ),
                'type'      => Controls_Manager::TEXTAREA,
                'rows' 		=> 2,
                'default'  	=> esc_html__( 'Choose Plan', 'rasm' ),
                'condition'	=> [
					'layout_style' => ['1','4']
				]	
			]
        );

        $this->add_control(
			'button_link',
			[
				'label' 		=> esc_html__( 'Link', 'rasm' ),
				'type' 			=> Controls_Manager::URL,
				'placeholder' 	=> esc_html__( 'https://your-link.com', 'rasm' ),
				'show_external' => true,
				'default' 		=> [
					'url' 			=> '#',
					'is_external' 	=> false,
					'nofollow' 		=> false,
				],
				'condition'	=> [
					'layout_style' => ['1','4']
				]	
			]
		);
		$this->add_control(
			'is_badge',
			[
				'label' 		=> __( 'Badge Available ?', 'rasm' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Show', 'rasm' ),
				'label_off' 	=> __( 'Hide', 'rasm' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
				'condition'	=> [
					'layout_style' => ['4']
				]	
			]
		);

		$repeater = new Repeater();
		$repeater->add_control(
            'f_title',
                [
                'label'         => __( 'Title', 'rasm' ),
                'type'          => Controls_Manager::TEXT,
                'default'       => __( 'Skill' , 'rasm' ),
                'label_block'   => true,
                ]
        );
        $repeater->add_control(
			'f_image',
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
			'is_available',
			[
				'label' 		=> __( 'Available ?', 'rasm' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Show', 'rasm' ),
				'label_off' 	=> __( 'Hide', 'rasm' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
			]
		);
		$this->add_control(
			'features_list',
			[
				'label' 		=> __( 'Features List', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'f_title'	=> __( 'Health Insurance', 'rasm' ),
					],
				],
				'condition'	=> [
					'layout_style' => ['1']
				]		
			]
		);


		$repeater = new Repeater();
		$repeater->add_control(
			'title',
            [
				'label'         => __( 'Title', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Title' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
		$repeater->add_control(
			'subtitle',
            [
				'label'         => __( 'Subtitle', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Title' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
		$repeater->add_control(
			'url',
            [
				'label'         => __( 'Details Page', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( '#' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
		$repeater->add_control(
			'price',
            [
				'label'         => __( 'Price', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( '$28' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
		$this->add_control(
			'pricing',
			[
				'label' 		=> __( 'Price List', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title'	=> __( 'Health Insurance', 'rasm' ),
					],
				],

				'condition'	=> [
					'layout_style' => ['2']
				]	
			]
		);

		//------------------------------style 3 ------------------------------//

		$repeater = new Repeater();
		$repeater->add_control(
			'title',
            [
				'label'         => __( 'Title', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Title' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
		$repeater->add_control(
			'subtitle',
            [
				'label'         => __( 'Subtitle', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Title' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
		$repeater->add_control(
			'url',
            [
				'label'         => __( 'Details Page', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( '#' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
		$repeater->add_control(
			'btn',
            [
				'label'         => __( 'Button', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Read' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
		$repeater->add_control(
			'price',
            [
				'label'         => __( 'Price', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( '$28' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
		$this->add_control(
			'pricing_2',
			[
				'label' 		=> __( 'Price List', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title'	=> __( 'Health Insurance', 'rasm' ),
					],
				],

				'condition'	=> [
					'layout_style' => ['3']
				]	
			]
		);

		//------------------------------style 4 ------------------------------//

		$repeater = new Repeater();
		$repeater->add_control(
			'f_title',
            [
				'label'         => __( 'Title', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Title' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
		$repeater->add_control(
			'price',
            [
				'label'         => __( 'Price', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( '$28' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
		$repeater->add_control(
			'f_image',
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
			'pricing_3',
			[
				'label' 		=> __( 'Price List', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title'	=> __( 'Health Insurance', 'rasm' ),
					],
				],

				'condition'	=> [
					'layout_style' => ['4']
				]	
			]
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'title',
            [
				'label'         => __( 'Title', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Title' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
		$repeater->add_control(
			'content',
            [
				'label'         => __( 'Content', 'rasm' ),
				'type'          => Controls_Manager::WYSIWYG,
				'default'       => __( 'Title' , 'rasm' ),
				'label_block'   => true,
			]
		);
		$repeater->add_control(
			'url',
            [
				'label'         => __( 'Details Page', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( '#' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
		$repeater->add_control(
			'btn',
            [
				'label'         => __( 'Button', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Read' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
		$repeater->add_control(
			'price',
            [
				'label'         => __( 'Price', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( '$28' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
		$repeater->add_control(
			'f_image',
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
			'pricing_5',
			[
				'label' 		=> __( 'Price List', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title'	=> __( 'Health Insurance', 'rasm' ),
					],
				],

				'condition'	=> [
					'layout_style' => ['5']
				]	
			]
		);


		$this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------

		//-------------------------General Style-----------------------//
        $this->start_controls_section(
			'style',
			[
				'label' => __( 'General', 'rasm' ),
				'tab' 	=> Controls_Manager::TAB_STYLE,
				'condition'	=> [
					'layout_style' => ['1']
				]	
			]
		);

		$this->add_control(
			'general_bg',
			[
				'label' 		=> __( 'Background Color', 'rasm' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .price-card' => 'background-color: {{VALUE}}!important',
                ],
			]
        );

		$this->add_responsive_control(
			'general_padding',
			[
				'label' 		=> __( 'Padding', 'rasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .price-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
		);

        $this->end_controls_section();


		//-------------------------Package Name Style-----------------------//
        $this->start_controls_section(
			'price_title_style',
			[
				'label' => __( 'Package Name Style', 'rasm' ),
				'tab' 	=> Controls_Manager::TAB_STYLE,
			]
		);

        $this->add_control(
			'price_title_color',
			[
				'label' 	=> __( 'Color', 'rasm' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .box-title' => 'color: {{VALUE}}!important;',
                ],
			]
        );

        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'price_title_typography',
				'label' 	=> __( '  Typography', 'rasm' ),
                'selector' 	=> '{{WRAPPER}} .box-title',
			]
		);

        $this->add_responsive_control(
			'price_title_margin',
			[
				'label' 		=> __( '  Margin', 'rasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .box-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );

        $this->add_responsive_control(
			'price_title_padding',
			[
				'label' 		=> __( '  Padding', 'rasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .box-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
		);

        $this->end_controls_section();

		//-------------------------Price Style-----------------------//
        $this->start_controls_section(
			'price_style_section',
			[
				'label' => __( 'Price/Content Style', 'rasm' ),
				'tab' 	=> Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'price_subtitle_color',
			[
				'label' 		=> __( ' Color', 'rasm' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .available-list li' => '--body-color: {{VALUE}}!important',
					'{{WRAPPER}} .price-box_price' => '--title-color: {{VALUE}}!important',
					'{{WRAPPER}} .price-item_text' => '--body-color: {{VALUE}}!important',
                ],
			]
        );

        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'price_subtitle_typography',
				'label' 	=> __( '  Typography', 'rasm' ),
                'selector' 	=> '{{WRAPPER}} .available-list li, {{WRAPPER}} .price-box_price, {{WRAPPER}} .price-item_text',
			]
        );

        $this->add_responsive_control(
			'price_subtitle_margin',
			[
				'label' 		=> __( '  Margin', 'rasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .available-list li' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .price-box_price' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .price-item_text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],

			]
        );

        $this->add_responsive_control(
			'price_subtitle_padding',
			[
				'label' 		=> __( '  Padding', 'rasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .available-list li' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .price-box_price' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .price-item_text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );

        $this->end_controls_section();

		//-------------------------Button Style-----------------------//
		$this->start_controls_section(
			'button_style_section',
			[
				'label' 	=> __( 'Button Style', 'rasm' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
				'condition'	=> [
					'layout_style' => ['1', '3']
				]	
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

	protected function render() {

	$settings = $this->get_settings_for_display();
		if( $settings['layout_style'] == '1' ){
			echo '<div class="price-card">';
				if(!empty($settings['image']['url'])){
		            echo '<div class="price-card_img">';
		                echo rasm_img_tag( array(
		                    'url'   => esc_url( $settings['image']['url']  ),
		                ));
		                if(!empty($settings['price'])){
			                echo '<h4 class="price-card_price">'.wp_kses_post( $settings['price'] ).'</h4>';
			            }
		            echo '</div>';
		        }
	            echo '<div class="price-card_content">';
	            	if(!empty($settings['title'])){
		                echo '<h3 class="box-title">'.esc_html( $settings['title'] ).'</h3>';
		            }
	                echo '<hr class="style1">';
	                echo '<div class="available-list">';
	                    echo '<ul>';
	                    	foreach( $settings['features_list'] as $data ){

	                    		$class = $data['is_available'] == 'yes' ? '' : 'unavailable';


		                        echo '<li class="'.esc_attr( $class ).'">';
		                        	echo rasm_img_tag( array(
					                    'url'   => esc_url( $data['f_image']['url']  ),
					                ));
					                echo $data['f_title'];
					            echo '</li>';
		                    }
	                    echo '</ul>';
	                    if( !empty( $settings['button_text'] ) ){
		                    echo '<div class="price-btn">';
		                        echo '<a href="'.esc_url( $settings['button_link']['url']).'" class="th-btn">'.esc_html( $settings['button_text'] ).'<i class="fa-solid fa-arrow-right ms-2"></i></a>';
		                    echo '</div>';
		                }
	                echo '</div>';
	            echo '</div>';
	        echo '</div>';

	    }elseif( $settings['layout_style'] == '2' ){
	    	foreach( $settings['pricing'] as $data ){
				echo '<div class="price-box wow fadeInUp">';
		            echo '<div class="price-box_wrapp">';
		                echo '<div class="price-box_content">';
		                	if( ! empty( $data['title'] ) ){
			                    echo '<h4 class="box-title"><a href="'.esc_url( $data['url'] ).'">'.esc_html( $data['title'] ).'</a> </h4>';
			                }
			                if( ! empty( $data['subtitle'] ) ){
			                    echo '<p class="price-box_desc">'.esc_html( $data['subtitle'] ).'</p>';
			                }
		                echo '</div>';
		                if( ! empty( $data['price'] ) ){
			                echo '<span class="price-box_price">'.esc_html( $data['price'] ).'</span>';
			            }
		            echo '</div>';
		        echo '</div>';
		    }
	    }elseif( $settings['layout_style'] == '3' ){
	    	echo '<div class="row price-slide" id="priceSlide">';
	    		foreach( $settings['pricing_2'] as $data ){
	                echo '<div class="col-lg-12">';
	                    echo '<div class="price-slide">';
	                        echo '<div class="price-item">';
	                            echo '<div class="price-item-content">';
	                            	if( ! empty( $data['title'] ) ){
		                                echo '<h3 class="box-title">'.esc_html( $data['title'] ).'</h3>';
		                            }
		                            if( ! empty( $data['subtitle'] ) ){
		                                echo '<p class="price-item_text">'.esc_html( $data['subtitle'] ).'</p>';
		                            }
	                            echo '</div>';
	                            echo '<div class="price">';
	                                echo '<span class="price-item_price">'.esc_html( $data['price'] ).' <a href="'.esc_url( $data['url'] ).'" class="th-btn style2">'.esc_html( $data['btn'] ).'</a></span>';
	                            echo '</div>';
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }

            echo '</div>';
            echo '<div class="icon-item"><button data-slick-prev="#priceSlide" class="price-icon default"><i class="fa-solid fa-angle-down"></i></button></div>';
	    }elseif( $settings['layout_style'] == '4' ){
	    	echo '<div class="price-grid ">';
	    		if(!empty($settings['image']['url'])){
	                echo '<div class="price-grid_icon"><img src="'.esc_url( $settings['image']['url']  ).'" alt=""> </div>';
	            }

	            if($settings['is_badge'] == 'yes'){
	            	echo '<span class="offer-tag">Best SELL</span>';
	            }
                if( !empty( $settings['title'] ) ){
	                echo '<h3 class="box-title"><a href="'.esc_url( $settings['button_link']['url']).'">'.esc_html( $settings['title'] ).'</a></h3>';
	            }
                echo '<div class="price-grid_wrapp">';
                    echo '<div class="price-grid_content">';
                        echo '<div class="available-list">';
                            echo '<ul>';
                                foreach( $settings['pricing_3'] as $data ){
	                                echo '<li>';
	                                    echo '<span>';
		                                    if(!empty( $data['f_image']['url'] )){
		                                        echo rasm_img_tag( array(
								                    'url'   => esc_url( $data['f_image']['url']  ),
								                ));
		                                    }
	                                        echo '<span class="price-grid_text">'.$data['f_title'].'</span>';
	                                    echo '</span>';
	                                    echo '<span class="price-grid_price">'.$data['price'].'</span>';
	                               echo ' </li>';
	                           }

                                
                            echo '</ul>';
                        echo '</div>';
                    echo '</div>';
                echo '</div>';
                echo '<div class="price-btn">';
                if( !empty( $settings['button_text'] ) ){
                    echo '<a href="'.esc_url( $settings['button_link']['url']).'" class="th-btn">'.esc_html( $settings['button_text'] ).'</a>';
                }
                echo '</div>';
            echo '</div>';
	    }else{
	    	echo '<div class="row gy-4 justify-content-center">';

	    		$i = 0;
	    		foreach( $settings['pricing_5'] as $data ){
	    			$i++;

	    			$active_class = $i == 1 ? 'active' : '';
	                echo '<div class="col-xl-4 col-md-6">';
	                    echo '<div class="price-block '.esc_attr( $active_class ).'">';
	                        echo '<h3 class="price-block_title">'.esc_html($data['title']).'</h3>';
	                        echo '<div class="price-block_content">';
	                            echo '<h4 class="price-block_price">'.wp_kses_post($data['price']).'</h4>';
	                            if( !empty( $data['content'] ) ){
		                            echo '<div class="available-list">';
		                            	echo wp_kses_post($data['content']);
		                            echo '</div>';
		                        }
	                            echo '<a href="'.esc_url( $data['url']).'" class="th-btn mt-50">'.esc_html( $data['btn'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
	                        echo '</div>';
	                        if(!empty($data['f_image']['url'])){
		                        echo '<div class="price-block_shape">';
		                            echo rasm_img_tag( array(
					                    'url'   => esc_url( $data['f_image']['url']  ),
					                ));
		                        echo '</div>';
		                    }
	                    echo '</div>';
	               	echo ' </div>';
               }

                
            echo '</div>';
	    }
	}

}