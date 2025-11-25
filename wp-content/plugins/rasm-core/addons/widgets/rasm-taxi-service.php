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
 * Taxi Service Widget .
 *
 */
class Rasm_Taxi_Service extends Widget_Base {

	public function get_name() {
		return 'rasmtaxiservice';
	}
	public function get_title() {
		return __( 'Taxi Service', 'rasm' );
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
				'label'     => __( 'Taxi Service', 'rasm' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
			]
        );

		$this->add_control(
			'layout_style',
			[
				'label' 	=> __( 'Taxi Service Style', 'rasm' ),
				'type' 		=> Controls_Manager::SELECT,
				'default' 	=> '1',
				'options' 	=> [
					'1'  		=> __( 'Style One', 'rasm' ),
					'2'  		=> __( 'Style Two', 'rasm' ),
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'image',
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
				'rows' => '2'
			]
		);

        $repeater->add_control(
			'feature_icon',
			[
				'label'     => __( 'Feature Icon 1', 'rasm' ),
				'type'      => Controls_Manager::MEDIA,
				'dynamic'   => [
					'active' => true,
				],
			]
		);
        $repeater->add_control(
			'feature_label',
            [
				'label'         => __( 'Feature Label 1', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( '' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
        $repeater->add_control(
			'feature_content',
            [
				'label'         => __( 'Feature Value 1', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( '' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);

        $repeater->add_control(
			'feature_icon2',
			[
				'label'     => __( 'Feature Icon 2', 'rasm' ),
				'type'      => Controls_Manager::MEDIA,
				'dynamic'   => [
					'active' => true,
				],
			]
		);
        $repeater->add_control(
			'feature_label2',
            [
				'label'         => __( 'Feature Label 2', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( '' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
        $repeater->add_control(
			'feature_content2',
            [
				'label'         => __( 'Feature Value 2', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( '' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);

        $repeater->add_control(
			'feature_icon3',
			[
				'label'     => __( 'Feature Icon 3', 'rasm' ),
				'type'      => Controls_Manager::MEDIA,
				'dynamic'   => [
					'active' => true,
				],
			]
		);
        $repeater->add_control(
			'feature_label3',
            [
				'label'         => __( 'Feature Label 3', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( '' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
        $repeater->add_control(
			'feature_content3',
            [
				'label'         => __( 'Feature Value 3', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( '' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
        
        $repeater->add_control(
			'feature_icon4',
			[
				'label'     => __( 'Feature Icon 4', 'rasm' ),
				'type'      => Controls_Manager::MEDIA,
				'dynamic'   => [
					'active' => true,
				],
			]
		);
        $repeater->add_control(
			'feature_label4',
            [
				'label'         => __( 'Feature Label 4', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( '' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);
        $repeater->add_control(
			'feature_content4',
            [
				'label'         => __( 'Feature Value 4', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( '' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2'
			]
		);

		$repeater->add_control(
			'button_text',
			[
				'label' 	=> __( 'Button Text', 'rasm' ),
                'type' 		=> Controls_Manager::TEXT,
                'label_block' => true,
                'default'  	=> __( 'Read More', 'rasm' )
			]
        );

        $repeater->add_control(
			'button_link',
			[
				'label' 		=> __( 'Button Link', 'rasm' ),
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
			'taxi_service_lists',
			[
				'label' 		=> __( 'Taxi Service Lists', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title' 		=> __( 'BMW X6 2013', 'rasm' ),
					],
				],
			]
		);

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
					],
				]
			);
			
			$this->add_control(
				'first_tab_color2',
				[
					'label' 		=> __( 'Hover Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th-title a:hover'	=> 'color: {{VALUE}}!important;',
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

			//--------------------threth--------------------//
			$this->start_controls_tab(
				'third_style_tab',
				[
					'label' => esc_html__( 'Features', 'rasm' ),
				]
			);

			$this->add_control(
				'third_tab_color',
				[
					'label' 		=> __( 'Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .taxi-item_feature'	=> 'color: {{VALUE}}!important;',
					],
				]
			);

			$this->add_group_control(
			Group_Control_Typography::get_type(),
					[
					'name' 			=> 'third_tab_typography',
						'label' 		=> __( 'Typography', 'rasm' ),
						'selector' 	=> '{{WRAPPER}} .taxi-item_feature',
				]
			);

			$this->end_controls_tab();

		$this->end_controls_tabs();
		$this->end_controls_section();

        
        //-------------------------Button Style-----------------------//
        $this->start_controls_section(
            'button_style_section',
            [
                'label' 	=> __( 'Button Style', 'rasm' ),
                'tab' 		=> Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' 		=> 'button_typography',
                'label' 	=> __( 'Typography', 'rasm' ),
                'selector' 	=> '{{WRAPPER}} .th_btn',
            ]
        );

        $this->start_controls_tabs(
            'button_style_tabs'
        );

            $this->start_controls_tab(
                'normal_style_tab',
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
                        '{{WRAPPER}} .th_btn' => 'color: {{VALUE}}',
                    ],
                ]
            );

            $this->add_control(
                'button_bg',
                [
                    'label' 		=> __( 'Background Color', 'rasm' ),
                    'type' 			=> Controls_Manager::COLOR,
                    'selectors' 	=> [
                        '{{WRAPPER}} .th_btn' => 'background-color:{{VALUE}}',
                    ],
                ]
            );

            $this->add_group_control(
                \Elementor\Group_Control_Border::get_type(),
                [
                    'name' => 'border',
                    'selector' => '{{WRAPPER}} .th_btn',
                ]
            );

            $this->end_controls_tab();

            //--------------------secound--------------------//
            $this->start_controls_tab(
                'button_style_tab2',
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
                        '{{WRAPPER}} .th_btn:hover' => 'color: {{VALUE}}',
                    ],
                ]
            );

            $this->add_control(
                'button_h_bg',
                [
                    'label' 		=> __( 'Background Hover Color', 'rasm' ),
                    'type' 			=> Controls_Manager::COLOR,
                    'selectors' 	=> [
                        '{{WRAPPER}} .th_btn:before, {{WRAPPER}} .th_btn:after' => 'background-color:{{VALUE}} !important',
                    ],
                ]
            );

            $this->add_group_control(
                \Elementor\Group_Control_Border::get_type(),
                [
                    'name' => 'border2',
                    'selector' => '{{WRAPPER}} .th_btn:hover',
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
                    '{{WRAPPER}} .th_btn' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .th_btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .th_btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
            ]
        );

        $this->end_controls_section();

	}

	protected function render() {

        $settings = $this->get_settings_for_display();
    ?>

    <?php if( $settings['layout_style'] == '2' ): ?>
		<div class="row gy-5">
            <?php foreach( $settings['taxi_service_lists'] as $data ): ?>
			<div class="col-md-6 col-lg-6 col-xl-4">
                <div class="taxi-item style2">
                    <div class="taxi-item_img">
                        <?php echo rasm_img_tag( array(
								'url'   => esc_url( $data['image']['url']  ),
							)); ?>
                    </div>
                    <h3 class="taxi-item_title th-title"><a href="<?php echo esc_url( $data['button_link']['url'] ); ?>"><?php echo esc_html( $data['title'] ); ?></a></h3>
                    <p class="taxi-item_subtitle th-desc"><?php echo esc_html( $data['desc'] ); ?></p>
                    <div class="taxi-item_feature">
                        <span><?php 
                            echo rasm_img_tag( array(
								'url'   => esc_url( $data['feature_icon']['url']  ),
							)); 
                            echo esc_html( $data['feature_label'] );
                            ?>
                        </span>
                        <span class="taxi-item_price"><?php echo esc_html($data['feature_content']); ?></span>
					</div>
                    <div class="taxi-item_feature">
                        <span><?php 
                            echo rasm_img_tag( array(
								'url'   => esc_url( $data['feature_icon2']['url']  ),
							)); 
                            echo esc_html( $data['feature_label2'] );
                            ?>
                        </span>
                        <span class="taxi-item_price"><?php echo esc_html($data['feature_content2']); ?></span>
					</div>
                    <div class="taxi-item_feature">
                        <span><?php 
                            echo rasm_img_tag( array(
								'url'   => esc_url( $data['feature_icon3']['url']  ),
							)); 
                            echo esc_html( $data['feature_label3'] );
                            ?>
                        </span>
                        <span class="taxi-item_price"><?php echo esc_html($data['feature_content3']); ?></span>
					</div>
                    <div class="taxi-item_feature">
                        <span><?php 
                            echo rasm_img_tag( array(
								'url'   => esc_url( $data['feature_icon4']['url']  ),
							)); 
                            echo esc_html( $data['feature_label4'] );
                            ?>
                        </span>
                        <span class="taxi-item_price"><?php echo esc_html($data['feature_content4']); ?></span>
					</div>
                    <?php if(!empty($data['button_text'])): ?>
                        <a href="<?php echo esc_url( $data['button_link']['url'] ); ?>" class="th-btn fw-btn th_btn"><?php echo wp_kses_post( $data['button_text'] );  ?></a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    <?php else: ?>
        <div class="row slider-shadow th-carousel arrow-wrap" data-slide-show="3" data-lg-slide-show="2" data-md-slide-show="2" data-arrows="true">
            <?php foreach( $settings['taxi_service_lists'] as $data ): ?>
            <div class="col-auto">
                <div class="taxi-item">
                    <div class="taxi-item_img">
                        <?php echo rasm_img_tag( array(
								'url'   => esc_url( $data['image']['url']  ),
							)); ?>
                    </div>
                    <h3 class="taxi-item_title th-title"><a href="<?php echo esc_url( $data['button_link']['url'] ); ?>"><?php echo esc_html( $data['title'] ); ?></a></h3>
                    <p class="taxi-item_subtitle th-desc"><?php echo esc_html( $data['desc'] ); ?></p>
                    <div class="taxi-item_feature">
                        <span><?php 
                            echo rasm_img_tag( array(
								'url'   => esc_url( $data['feature_icon']['url']  ),
							)); 
                            echo esc_html( $data['feature_label'] );
                            ?>
                        </span>
                        <span class="taxi-item_price"><?php echo esc_html($data['feature_content']); ?></span>
					</div>
                    <div class="taxi-item_feature">
                        <span><?php 
                            echo rasm_img_tag( array(
								'url'   => esc_url( $data['feature_icon2']['url']  ),
							)); 
                            echo esc_html( $data['feature_label2'] );
                            ?>
                        </span>
                        <span class="taxi-item_price"><?php echo esc_html($data['feature_content2']); ?></span>
					</div>
                    <div class="taxi-item_feature">
                        <span><?php 
                            echo rasm_img_tag( array(
								'url'   => esc_url( $data['feature_icon3']['url']  ),
							)); 
                            echo esc_html( $data['feature_label3'] );
                            ?>
                        </span>
                        <span class="taxi-item_price"><?php echo esc_html($data['feature_content3']); ?></span>
					</div>
                    <div class="taxi-item_feature">
                        <span><?php 
                            echo rasm_img_tag( array(
								'url'   => esc_url( $data['feature_icon4']['url']  ),
							)); 
                            echo esc_html( $data['feature_label4'] );
                            ?>
                        </span>
                        <span class="taxi-item_price"><?php echo esc_html($data['feature_content4']); ?></span>
					</div>
                    <?php if(!empty($data['button_text'])): ?>
                        <a href="<?php echo esc_url( $data['button_link']['url'] ); ?>" class="th-btn fw-btn th_btn"><?php echo wp_kses_post( $data['button_text'] );  ?></a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    <?php endif; 

	}

}