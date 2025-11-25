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
 * gift card Widget .
 *
 */
class Rasm_Pricing_Tab extends Widget_Base {

	public function get_name() {
		return 'rasmpricingtab';
	}
	public function get_title() {
		return __( 'Pricing Tab', 'rasm' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'rasm' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'women_section',
			[
				'label'     => __( 'Pricing Tab For Women', 'rasm' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
			]
        );
         $this->add_control(
			'title_label_w',
            [
				'label'         => __( 'Label', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Women Price' , 'rasm' ),
				'label_block'   => true,
				'rows' 			=> '2'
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
			'desc',
            [
				'label'         => __( 'Descrition', 'rasm' ),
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
				'default'       => __( '$25' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
        $repeater->add_control(
			'button_link',
			[
				'label' 		=> __( 'Details Page', 'rasm' ),
				'type' 			=> Controls_Manager::URL,
				'placeholder' 	=> __( 'https://your-link.com', 'rasm' ),
				'show_external' => true,
				'default' 		=> [
					'url' 			=> '#',
					'is_external' 	=> false,
					'nofollow' 		=> false,
				],
			]
		);

		$this->add_control(
			'women_list',
			[
				'label' 		=> __( 'Price List', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title' 		=> __( 'Creative Team', 'rasm' ),
					],
				],
			]
		);
        $this->end_controls_section();


		$this->start_controls_section(
			'men_section',
			[
				'label'     => __( 'Pricing Tab For Men', 'rasm' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
			]
        );
         $this->add_control(
			'title_label_m',
            [
				'label'         => __( 'Label', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Men Price' , 'rasm' ),
				'label_block'   => true,
				'rows' 			=> '2'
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
			'desc',
            [
				'label'         => __( 'Descrition', 'rasm' ),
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
				'default'       => __( '$25' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
        $repeater->add_control(
			'button_link',
			[
				'label' 		=> __( 'Details Page', 'rasm' ),
				'type' 			=> Controls_Manager::URL,
				'placeholder' 	=> __( 'https://your-link.com', 'rasm' ),
				'show_external' => true,
				'default' 		=> [
					'url' 			=> '#',
					'is_external' 	=> false,
					'nofollow' 		=> false,
				],
			]
		);

		$this->add_control(
			'men_list',
			[
				'label' 		=> __( 'Price List', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title' 		=> __( 'Creative Team', 'rasm' ),
					],
				],
			]
		);
        $this->end_controls_section();

        $this->start_controls_section(
			'kids_section',
			[
				'label'     => __( 'Pricing Tab For Kids', 'rasm' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
			]
        );
         $this->add_control(
			'title_label_k',
            [
				'label'         => __( 'Label', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Kids Price' , 'rasm' ),
				'label_block'   => true,
				'rows' 			=> '2'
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
			'desc',
            [
				'label'         => __( 'Descrition', 'rasm' ),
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
				'default'       => __( '$25' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
        $repeater->add_control(
			'button_link',
			[
				'label' 		=> __( 'Details Page', 'rasm' ),
				'type' 			=> Controls_Manager::URL,
				'placeholder' 	=> __( 'https://your-link.com', 'rasm' ),
				'show_external' => true,
				'default' 		=> [
					'url' 			=> '#',
					'is_external' 	=> false,
					'nofollow' 		=> false,
				],
			]
		);

		$this->add_control(
			'kids_list',
			[
				'label' 		=> __( 'Price List', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title' 		=> __( 'Creative Team', 'rasm' ),
					],
				],
			]
		);
        $this->end_controls_section();

        //---------------------------------------
			//Style Section Start
		//---------------------------------------	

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

		//-------------------------Description Style-----------------------//
		$this->start_controls_section(
			'desc_style',
			[
				'label' 	=> __( 'Description Style', 'rasm' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,	
			]
		);

		$this->add_control(
			'desc_color',
			[
				'label' 		=> __( 'Color', 'rasm' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .th-desc' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'desc_typography',
				'label' 	=> __( 'Typography', 'rasm' ),
				'selector' 	=> '{{WRAPPER}} .th-desc',
			]
		);

		$this->add_responsive_control(
			'desc_margin',
			[
				'label' 		=> __( 'Margin', 'rasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .th-desc' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);

		$this->add_responsive_control(
			'desc_padding',
			[
				'label' 		=> __( 'Padding', 'rasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .th-desc' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);

		$this->end_controls_section();
		$this->start_controls_section(
			'button_style_section',
			[
				'label' 	=> __( 'Button Style', 'rasm' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );

        $this->add_control(
			'button_color',
			[
				'label' 		=> __( 'Button Color', 'rasm' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .th-btn' => 'color: {{VALUE}}',
                ],
			]
        );

        $this->add_control(
			'button_color_hover',
			[
				'label' 		=> __( 'Button Color Hover', 'rasm' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .th-btn:hover' => 'color: {{VALUE}}',
                ],
			]
        );

        $this->add_control(
			'button_bg_color',
			[
				'label' 		=> __( 'Button Background Color', 'rasm' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .th-btn' => 'background-color:{{VALUE}}',
                ],
			]
        );

        $this->add_control(
			'button_bg_hover_color',
			[
				'label' 		=> __( 'Button Background Hover Color', 'rasm' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .th-btn.style2:hover::after' => 'background-color:{{VALUE}}',
                ],
			]
        );

        $this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'border',
				'label' 	=> __( 'Border', 'rasm' ),
                'selector' 	=> '{{WRAPPER}} .th-btn',
			]
		);

        $this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'border_hover',
				'label' 	=> __( 'Border Hover', 'rasm' ),
                'selector' 	=> '{{WRAPPER}} .th-btn:hover',
			]
		);

        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'button_typography',
				'label' 	=> __( 'Button Typography', 'rasm' ),
                'selector' 	=> '{{WRAPPER}} .th-btn',
			]
        );

        $this->add_responsive_control(
			'button_margin',
			[
				'label' 		=> __( 'Button Margin', 'rasm' ),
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
				'label' 		=> __( 'Button Padding', 'rasm' ),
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
				'label' 		=> __( 'Button Border Radius', 'rasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .th-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'box_shadow',
				'label' => esc_html__( 'Button Shadow', 'rasm' ),
				'selector' => '{{WRAPPER}} .th-btn',
			]
		);
        $this->end_controls_section();

	}

	protected function render() {

	    $settings = $this->get_settings_for_display();

	    echo '<div class="nav nav-tabs pricing-tabs" id="nav-tab" role="tablist">';
	    	if( ! empty( $settings['title_label_w'] ) ){
	            echo '<button class="nav-link price-list active" id="nav-step1-tab" data-bs-toggle="tab" data-bs-target="#nav-step1" type="button">'.esc_html( $settings['title_label_w'] ).'</button>';
	        }
	        if( ! empty( $settings['title_label_m'] ) ){
	            echo '<button class="nav-link price-list" id="nav-step2-tab" data-bs-toggle="tab" data-bs-target="#nav-step2" type="button">'.esc_html( $settings['title_label_m'] ).'</button>';
	        }
	        if( ! empty( $settings['title_label_k'] ) ){
	            echo '<button class="nav-link price-list" id="nav-step3-tab" data-bs-toggle="tab" data-bs-target="#nav-step3" type="button">'.esc_html( $settings['title_label_k'] ).'</button>';
	        }
        echo '</div>';
        echo '<div class="price-list-area">';
            echo '<div class="tab-content" id="nav-tabContent">';
                echo '<div class="tab-pane fade active show" id="nav-step1" role="tabpanel">';
                    echo '<div class="price-box-wrapper style2">';

                    	foreach( $settings['women_list'] as $data ){ 
	                        echo '<div class="price-box">';
	                            echo '<div class="price-box_wrapp">';
	                                echo '<div class="price-box_content">';
	                                	if( ! empty( $data['title'] ) ){
		                                    echo '<h4 class="box-title th-title"><a href="'.esc_url($data['button_link']['url']).'">'.esc_html( $data['title'] ).'</a></h4>';
		                                }
		                                if( ! empty( $data['desc'] ) ){
		                                    echo '<p class="price-box_desc th-desc">'.esc_html( $data['desc'] ).'</p>';
		                                }
	                                echo '</div>';
	                                if( ! empty( $data['price'] ) ){
		                                echo '<span class="price-box_price">'.esc_html( $data['price'] ).'</span>';
		                            }
	                            echo '</div>';
	                        echo '</div>';
	                    }
                        
                    echo '</div>';
                echo '</div>';

                echo '<div class="tab-pane fade" id="nav-step2" role="tabpanel">';
                    echo '<div class="price-box-wrapper style2">';
                    	foreach( $settings['men_list'] as $data ){ 
	                        echo '<div class="price-box">';
	                            echo '<div class="price-box_wrapp">';
	                                echo '<div class="price-box_content">';
	                                	if( ! empty( $data['title'] ) ){
		                                    echo '<h4 class="box-title th-title"><a href="'.esc_url($data['button_link']['url']).'">'.esc_html( $data['title'] ).'</a></h4>';
		                                }
		                                if( ! empty( $data['desc'] ) ){
		                                    echo '<p class="price-box_desc th-desc">'.esc_html( $data['desc'] ).'</p>';
		                                }
	                                echo '</div>';
	                                if( ! empty( $data['price'] ) ){
		                                echo '<span class="price-box_price">'.esc_html( $data['price'] ).'</span>';
		                            }
	                            echo '</div>';
	                        echo '</div>';
	                    } 
                    echo '</div>';
                echo '</div>';
                echo '<div class="tab-pane fade" id="nav-step3" role="tabpanel">';
                    echo '<div class="price-box-wrapper style2">';
                    	foreach( $settings['kids_list'] as $data ){ 
	                        echo '<div class="price-box">';
	                            echo '<div class="price-box_wrapp">';
	                                echo '<div class="price-box_content">';
	                                	if( ! empty( $data['title'] ) ){
		                                    echo '<h4 class="box-title th-title"><a href="'.esc_url($data['button_link']['url']).'">'.esc_html( $data['title'] ).'</a></h4>';
		                                }
		                                if( ! empty( $data['desc'] ) ){
		                                    echo '<p class="price-box_desc th-desc">'.esc_html( $data['desc'] ).'</p>';
		                                }
	                                echo '</div>';
	                                if( ! empty( $data['price'] ) ){
		                                echo '<span class="price-box_price">'.esc_html( $data['price'] ).'</span>';
		                            }
	                            echo '</div>';
	                        echo '</div>';
	                    } 
                    echo '</div>';
                echo '</div>';

            echo '</div>';
        echo '</div>';
	}
}