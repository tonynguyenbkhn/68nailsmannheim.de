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
class Rasm_Gift_Card extends Widget_Base {

	public function get_name() {
		return 'rasmgiftcard';
	}
	public function get_title() {
		return __( 'gift card', 'rasm' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'rasm' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'arrow_section',
			[
				'label'     => __( 'gift card', 'rasm' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
			]
        );

  //       $this->add_control(
		// 	'layout_style',
		// 	[
		// 		'label' 	=> __( 'Layout Style', 'rasm' ),
		// 		'type' 		=> Controls_Manager::SELECT,
		// 		'default' 	=> '1',
		// 		'options' 	=> [
		// 			'1'  		=> __( 'Style One', 'rasm' ),
		// 			'2' 		=> __( 'Style Two', 'rasm' ),
		// 			'3' 		=> __( 'Style Three', 'rasm' ),
		// 			// '4' 		=> __( 'Style Four', 'rasm' ),
		// 		],
		// 	]
		// );
	
		$repeater = new Repeater();

		$repeater->add_control(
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
				'label'         => __( 'Description', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Description' , 'rasm' ),
				'label_block'   => true,
				'rows' => '4'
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
			'button_text',
            [
				'label'         => __( 'Button Text', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Show' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);

        $repeater->add_control(
			'button_link',
			[
				'label' 		=> __( 'Details Page', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'placeholder' 	=> __( 'https://your-link.com', 'rasm' ),
				'rows' => '2'
			]
		);

		$this->add_control(
			'features_list',
			[
				'label' 		=> __( 'Gift Card List', 'rasm' ),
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

	    echo '<div class="row gy-4 justify-content-center align-items-center">';
	    	foreach( $settings['features_list'] as $data ){ 
		        echo '<div class="col-md-6 col-lg-6 col-xl-4">';
		            echo '<div class="card-item wow fadeInUp">';
		            	if( !empty( $data['icon']['url'] ) ){
		                    echo '<div class="card-item_img">';
		                        echo rasm_img_tag( array(
									'url'   => esc_url( $data['icon']['url']  ),
								));
		                    echo '</div>';
		                }
		                echo '<div class="content">';
		                	if( ! empty( $data['title'] ) ){
			                    echo '<h3 class="box-title th-title"><a href="'.esc_url( $data['button_link'] ).'">'.esc_html( $data['title'] ).'</a></h3>';
			                }
			                if( ! empty( $data['desc'] ) ){
			                    echo '<p class="card-item_text th-desc">'.esc_html( $data['desc'] ).'</p>';
			                }
			                if( ! empty( $data['button_text'] ) ){
			                    echo '<a href="'.esc_url( $data['button_link'] ).'" class="th-btn style5">'.esc_html( $data['button_text'] ).'<i class="fa-solid fa-arrow-right ms-2"></i></a>';
			                }
		                echo '</div>';
		                if( ! empty( $data['price'] ) ){
			                echo '<span class="card-item_price">'.esc_html( $data['price'] ).'</span>';
			            }
		            echo '</div>';
		        echo '</div>';
		    }
	    echo '</div>';
	}
}