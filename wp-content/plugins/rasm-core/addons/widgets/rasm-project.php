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
 * Project Box Widget .
 *
 */
class Rasm_Project extends Widget_Base {

	public function get_name() {
		return 'raasmprojects';
	}

	public function get_title() {
		return __( 'Rasm Project', 'raasm' );
	}


	public function get_icon() {
		return 'th-icon';
    }


	public function get_categories() {
		return [ 'raasm' ];
	}


	protected function register_controls() {

		$this->start_controls_section(
			'checklist_section',
			[
				'label' 	=> __( 'Project', 'raasm' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
        $this->add_control(
			'layout',
			[
				'label' 		=> __( 'Style', 'raasm' ),
				'type' 			=> Controls_Manager::SELECT,
				'default' 		=> '1',
				'options'		=> [
					'1'  			=> __( 'Style One', 'raasm' ),
					'2' 			=> __( 'Style Two', 'raasm' ),
				],
			]
		);
		$this->add_control(
			'section_subtitle',
			[
				'label' 	=> __( 'Section Subtitle', 'rasm' ),
                'type' 		=> Controls_Manager::TEXTAREA,
                'default'  	=> __( 'Section Subtitle', 'rasm' ),
                'rows' => '2',
			]
        );
		$this->add_control(
			'section_title',
			[
				'label' 	=> __( 'Section Title', 'rasm' ),
                'type' 		=> Controls_Manager::TEXTAREA,
                'default'  	=> __( 'Section Title', 'rasm' ),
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
			]
		); 
        $repeater = new Repeater();

		$repeater->add_control(
			'title',
			[
				'label'     => __( 'Title', 'raasm' ),
                'type'      => Controls_Manager::TEXTAREA,
                'rows' 		=> 2,
			]
        );
        $repeater->add_control(
			'cat',
			[
				'label'     => __( 'Category', 'raasm' ),
                'type'      => Controls_Manager::TEXTAREA,
                'rows' 		=> 2,
			]
        );
        $repeater->add_control(
			'tag',
			[
				'label'     => __( 'Tag', 'raasm' ),
                'type'      => Controls_Manager::TEXTAREA,
                'rows' 		=> 2,
			]
        );
        $repeater->add_control(
			'image',
			[
				'label' 		=> __( 'Image', 'raasm' ),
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
			'projects',
			[
				'label' 		=> __( 'Steps', 'raasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'title' 		=> __( 'title', 'raasm' ),
					],
				],
			]
		);
		$this->add_control(
			'all_text', [
				'label' 		=> __( 'All filter label', 'raasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'default' 		=> __( 'All' , 'raasm' ),
				'rows' 			=> 2,
				'label_block' 	=> true,
			]
		);	

        $this->end_controls_section();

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

		$this->add_control(
			'subtitle_bg',
			[
				'label' 		=> __( 'Background', 'rasm' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .th-sub' => 'background: {{VALUE}}',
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

        /*-----------------------------------------Feedback styling------------------------------------*/

		$this->start_controls_section(
			'overview_con_styling',
			[
				'label' 	=> __( 'Content Styling', 'raasm' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->start_controls_tabs(
			'style_tabs2'
		);
		//--------------------secound--------------------//

		$this->start_controls_tab(
			'style_hover_tab2',
			[
				'label' => esc_html__( 'Title', 'raasm' ),
			]
		);
		$this->add_control(
			'overview_content_color',
			[
				'label' 		=> __( 'Color', 'raasm' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} h3'	=> 'color: {{VALUE}}!important;',
				],
			]
        );
        $this->add_group_control(
		Group_Control_Typography::get_type(),
		 	[
				'name' 			=> 'overview_content_typography',
		 		'label' 		=> __( 'Typography', 'raasm' ),
		 		'selector' 	=> '{{WRAPPER}} h3',
			]
		);

        $this->add_responsive_control(
			'overview_content_margin',
			[
				'label' 		=> __( 'Margin', 'raasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} h3' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );

        $this->add_responsive_control(
			'overview_content_padding',
			[
				'label' 		=> __( 'Padding', 'raasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} h3' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );

		$this->end_controls_tab();


		//--------------------three--------------------//

		$this->start_controls_tab(
			'style_hover_tab3',
			[
				'label' => esc_html__( 'Description', 'raasm' ),
			]
		);
		$this->add_control(
			'counter_color',
			[
				'label' 		=> __( 'Color', 'raasm' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} p'	=> 'color: {{VALUE}}!important;',
				],
			]
        );
        $this->add_group_control(
		Group_Control_Typography::get_type(),
		 	[
				'name' 			=> 'counter_typography',
		 		'label' 		=> __( 'Typography', 'raasm' ),
		 		'selector' 	=> '{{WRAPPER}} p',
			]
		);

        $this->add_responsive_control(
			'counter_margin',
			[
				'label' 		=> __( 'Margin', 'raasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );

        $this->add_responsive_control(
			'counter_padding',
			[
				'label' 		=> __( 'Padding', 'raasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} p' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
	            echo '<div class="row align-items-center">';
	                echo '<div class="col-lg-5">';
	                    echo '<div class="title-area text-center text-lg-start">';
	                    	if( ! empty( $settings['section_subtitle'] ) ) {
		                        echo '<span class="sub-title th-sub">';
		                        echo esc_html( $settings['section_subtitle'] );
		                        if( ! empty( $settings['title_image']['url'] ) ){
	                            	echo rasm_img_tag( array(
										'url'	=> esc_url( $settings['title_image']['url'] ),
									) );
		                        }
		                        echo '</span>';
		                    }
	                        if( ! empty( $settings['section_title'] ) ) {
		                        echo '<h2 class="sec-title th-title">'.esc_html( $settings['section_title'] ).'</h2>';
		                    }

	                    echo '</div>';
	                echo '</div>';
	                echo '<div class="col-lg-7">';
	                    echo '<div class="filter-menu indicator-active filter-menu-active">';
	                    	$text = !empty( $settings['all_text'] ) ? $settings['all_text'] : esc_html__( 'All', 'raasm' );
		                	$filters = array();
			            	foreach( $settings['projects'] as $project ) {
			            		$temp_filters = explode (",", $project['cat']);
			            		foreach( $temp_filters as $temp_filter ) {
			            			$filters[strtolower(trim($temp_filter))] = $temp_filter;
			            		}
			            	}
	                        echo '<button data-filter="*" class="tab-btn active" type="button">' .esc_html( $text ). '</button>';
	                        foreach( $filters as $filter ) {
			                    echo '<button data-filter=".'.esc_attr( strtolower($filter) ).'" class="tab-btn" type="button">'.esc_html( $filter ).'</button>';
			                }
	                    echo '</div>';
	                echo '</div>';
	            echo '</div>';
	            echo '<div class="row gallery-row filter-active">';
	                foreach( $settings['projects'] as $project ) {
					    $filter_slug = strtolower(str_replace(',', ' ', $project['cat']));
		                echo '<div class="col-md-6 col-xl-auto filter-item '.esc_attr( $filter_slug ).'">';
		                    echo '<div class="gallery-card wow fadeInUp">';
		                    	if( ! empty( $project['image']['url'] ) ){
			                        echo '<div class="gallery-img">';
			                            echo rasm_img_tag( array(
											'url'	=> esc_url( $project['image']['url'] ),
										) );
			                        echo '</div>';
			                    }

		                        echo '<div class="gallery-content">';
		                        	if( ! empty( $project['image']['url'] ) ){
			                            echo '<a href="'.esc_url( $project['image']['url'] ).'" class="icon-btn popup-image"><i class="fa-solid fa-arrow-up-right"></i></a>';
			                        }
			                        if( ! empty( $project['title'] ) ){
			                            echo '<h2 class="gallery-title box-title">'.esc_html( $project['title'] ).'</h2>';
			                        }
			                        if( ! empty( $project['tag'] ) ){
			                            echo '<p class="gallery-text">'.esc_html( $project['tag'] ).'</p>';
			                        }
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            }
	            echo '</div>';
	        echo '</div>';
	    }else{
	    	echo '<div class="overflow-hidden">';
		        echo '<div class="container">';
		            echo '<div class="row align-items-center">';
		                echo '<div class="col-lg-5">';
		                    echo '<div class="title-area text-center text-lg-start">';
		                        if( ! empty( $settings['section_subtitle'] ) ) {
			                        echo '<span class="sub-title th-sub">';
			                        echo esc_html( $settings['section_subtitle'] );
			                        if( ! empty( $settings['title_image']['url'] ) ){
		                            	echo rasm_img_tag( array(
											'url'	=> esc_url( $settings['title_image']['url'] ),
										) );
			                        }
			                        echo '</span>';
			                    }
		                        if( ! empty( $settings['section_title'] ) ) {
			                        echo '<h2 class="sec-title text-white th-title">'.esc_html( $settings['section_title'] ).'</h2>';
			                    }

		                    echo '</div>';
		                echo '</div>';
		                echo '<div class="col-lg-7">';
		                    echo '<div class="filter-menu indicator-active filter-menu-active style3">';
		                    	$text = !empty( $settings['all_text'] ) ? $settings['all_text'] : esc_html__( 'All', 'raasm' );
			                	$filters = array();
				            	foreach( $settings['projects'] as $project ) {
				            		$temp_filters = explode (",", $project['cat']);
				            		foreach( $temp_filters as $temp_filter ) {
				            			$filters[strtolower(trim($temp_filter))] = $temp_filter;
				            		}
				            	}
		                        echo '<button data-filter="*" class="tab-btn active" type="button">' .esc_html( $text ). '</button>';
		                        foreach( $filters as $filter ) {
				                    echo '<button data-filter=".'.esc_attr( strtolower($filter) ).'" class="tab-btn" type="button">'.esc_html( $filter ).'</button>';
				                }
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';

		        echo '</div>';
		        echo '<div class="gallery-wrapper style2">';
		            echo '<div class="row gallery-row filter-active">';

		            	foreach( $settings['projects'] as $project ) {
					    $filter_slug = strtolower(str_replace(',', ' ', $project['cat']));
			                echo '<div class="col-xl-auto col-md-6 filter-item '.esc_attr( $filter_slug ).'">';
			                    echo '<div class="gallery-card wow fadeInUp">';
			                    	if( ! empty( $project['image']['url'] ) ){
				                        echo '<div class="gallery-img">';
				                            echo rasm_img_tag( array(
												'url'	=> esc_url( $project['image']['url'] ),
											) );
				                        echo '</div>';
				                    }
				                    if( ! empty( $project['image']['url'] ) ){
				                        echo '<div class="gallery-content">';
				                            echo '<a href="'.esc_url( $project['image']['url'] ).'" class="icon-btn popup-image">';
				                                echo '<i class="fa-light fa-arrow-up-right"></i></a>';
				                        echo '</div>';
				                    }
			                    echo '</div>';
			                echo '</div>';
			            }
		                
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
	    }
	}
}