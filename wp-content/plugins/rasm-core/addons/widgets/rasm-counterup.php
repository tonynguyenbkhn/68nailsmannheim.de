<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Repeater;
use \Elementor\Utils;
use \Elementor\Group_Control_Border;
/**
 *
 * Counter Up Widget .
 *
 */
class rasm_Counterup extends Widget_Base {

	public function get_name() {
		return 'rasmcounterup';
	}
	public function get_title() {
		return __( 'Counter Up', 'rasm' );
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
				'label' 	=> __( 'Counter Up', 'rasm' ),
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
					'2' 		=> __( 'Style Two', 'rasm' ),
					'3' 		=> __( 'Style Three', 'rasm' ),
					'4' 		=> __( 'Style Four', 'rasm' ),
					'5' 		=> __( 'Style Five', 'rasm' ),
					'6' 		=> __( 'Style Six', 'rasm' ),
					'7' 		=> __( 'Style Seven', 'rasm' ),
				],
			]
		);   

		$repeater = new Repeater();

		$repeater->add_control(
            'counter_icon',
            [
                'label'     => __( 'Counter Icon', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
            ]
        );

		$repeater->add_control(
			'counter_number',
			[
				'label'     => __( 'Counter Number', 'rasm' ),
				'type'      => Controls_Manager::TEXTAREA,
				'rows' 		=> 2,
				'default' 	=> __( '25', 'rasm' ),
			]
		);	
		
		$repeater->add_control(
			'counter_number_after',
			[
				'label'     => __( 'Counter Number After', 'rasm' ),
				'type'      => Controls_Manager::TEXTAREA,
				'rows' 		=> 2,
				'default' 	=> __( '', 'rasm' ),
			]
		);	

		$repeater->add_control(
			'counter_text',
			[
				'label'     => __( 'Counter Text', 'rasm' ),
				'type'      => Controls_Manager::TEXTAREA,
				'rows' 		=> 2,
				'default' 	=> __( 'Project Completed', 'rasm' ),
			]
		);

		$this->add_control(
			'counter_list',
			[
				'label' 		=> __( 'Counter', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'counter_text' 		=> __( 'Counter One', 'rasm' ),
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
					'label' => esc_html__( 'Number', 'rasm' ),
				]
			);

			$this->add_control(
				'first_tab_color',
				[
					'label' 		=> __( 'Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th-counterup .content .counter'	=> '--title-color: {{VALUE}}!important;',
						'{{WRAPPER}} .counter'	=> '--theme-color: {{VALUE}}!important;',
					],
				]
			);

			$this->add_group_control(
			Group_Control_Typography::get_type(),
					[
					'name' 			=> 'first_tab_typography',
						'label' 		=> __( 'Typography', 'rasm' ),
						'selector' 	=> '{{WRAPPER}} .counter',
				]
			);

			$this->add_responsive_control(
				'first_tab_margin',
				[
					'label' 		=> __( 'Margin', 'rasm' ),
					'type' 			=> Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em' ],
					'selectors' 	=> [
						'{{WRAPPER}} .counter' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
						'{{WRAPPER}} .counter' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->end_controls_tab();

			//--------------------secound--------------------//
			$this->start_controls_tab(
				'sec_style_tab',
				[
					'label' => esc_html__( 'Title', 'rasm' ),
				]
			);

			$this->add_control(
				'sec_tab_color',
				[
					'label' 		=> __( 'Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th-counterup .content .counter-card_text'	=> '--body-color: {{VALUE}}!important;',
						'{{WRAPPER}} .about-counter .th-counterup .content .counter-card_text'	=> '--title-color: {{VALUE}}!important;',
						'{{WRAPPER}} .offer-box_title'	=> '--title-color: {{VALUE}}!important;',
					],
				]
			);

			$this->add_group_control(
			Group_Control_Typography::get_type(),
					[
					'name' 			=> 'sec_tab_typography',
						'label' 		=> __( 'Typography', 'rasm' ),
						'selector' 	=> '{{WRAPPER}} .th-counterup .content .counter-card_text,{{WRAPPER}} .about-counter .th-counterup .content .counter-card_text,{{WRAPPER}} .offer-box_title',
				]
			);

			$this->add_responsive_control(
				'sec_tab_margin',
				[
					'label' 		=> __( 'Margin', 'rasm' ),
					'type' 			=> Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em' ],
					'selectors' 	=> [
						'{{WRAPPER}} .th-counterup .content .counter-card_text, {{WRAPPER}} .about-counter .th-counterup .content .counter-card_text,{{WRAPPER}} .offer-box_title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
						'{{WRAPPER}} .th-counterup .content .counter-card_text, {{WRAPPER}} .th-counterup .content .counter-card_text,{{WRAPPER}} .offer-box_title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->end_controls_tab();

			//--------------------secound--------------------//
			$this->start_controls_tab(
				'thr_style_tab',
				[
					'label' => esc_html__( 'General', 'rasm' ),
					'condition'		=> [ 'layout_style' => ['4'] ],
				]
			);

			$this->add_control(
				'bg_color',
				[
					'label' 		=> __( 'Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .counter-sec.style4'	=> '--smoke-color: {{VALUE}}!important;',
					],
				]
			);
			$this->end_controls_tab();

		

		$this->end_controls_tabs();

		$this->end_controls_section();

	}

	protected function render() {

	$settings = $this->get_settings_for_display();
		if( $settings['layout_style'] == '1' ){
			echo '<div class="overflow-hidden">';
		        echo '<div class="container">';
		            echo '<div class="counter-sec space-top">';
		            	foreach( $settings['counter_list'] as $data ) {
			                echo '<div class="th-counterup">';
			                    echo '<div class="inner">';
			                    	if( !empty( $data['counter_icon']['url'] ) ){
				                        echo '<div class="icon">';
				                           	echo rasm_img_tag( array(
												'url'   => esc_url( $data['counter_icon']['url']  ),
											));
				                        echo '</div>';
				                    }

			                        echo '<div class="content">';
			                            echo '<h3 class="counter"><span class="odometer" data-count="'.esc_attr( esc_html( $data['counter_number'] )).'">00</span>';
			                                echo '<span class="counter-number">'.esc_attr( $data['counter_number_after'] ).'</span>';
			                            echo '</h3>';
			                            if( !empty( $data['counter_text'] ) ){
				                            echo '<p class="counter-card_text">'. esc_html( $data['counter_text'] ).'</p>';
				                        }
			                        echo '</div>';
			                    echo '</div>';
			                echo '</div>';
			            }
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
		}elseif( $settings['layout_style'] == '2' ){
			echo '<div class="counter-content">';
                foreach( $settings['counter_list'] as $data ) {        
		            echo '<div class="th-counterup style2">';
		                echo '<div class="inner">';
		                    if( !empty( $data['counter_icon']['url'] ) ){
		                        echo '<div class="icon">';
		                           	echo rasm_img_tag( array(
										'url'   => esc_url( $data['counter_icon']['url']  ),
									));
		                        echo '</div>';
		                    }
		                    echo '<div class="content">';
		                        echo '<h3 class="counter"><span class="odometer" data-count="'.esc_attr(  $data['counter_number'] ).'"></span>';
		                            echo '<span class="counter-number">'.esc_html( $data['counter_number_after'] ).'</span>';
		                        echo '</h3>';
		                        if( !empty( $data['counter_text'] ) ){
		                            echo '<p class="counter-card_text">'. esc_html( $data['counter_text'] ).'</p>';
		                        }
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		        }
	            
	        echo '</div>';
		}elseif( $settings['layout_style'] == '3' ){
			echo '<div class="about-counter">';
                foreach( $settings['counter_list'] as $data ) {               
	                echo '<div class="th-counterup">';
	                    echo '<div class="inner">';
	                        if( !empty( $data['counter_icon']['url'] ) ){
		                        echo '<div class="icon">';
		                           	echo rasm_img_tag( array(
										'url'   => esc_url( $data['counter_icon']['url']  ),
									));
		                        echo '</div>';
		                    }
	                        echo '<div class="content">';
	                            echo '<h3 class="counter"><span class="odometer" data-count="'.esc_attr( $data['counter_number'] ).'">00</span></h3>';
	                            if( !empty( $data['counter_text'] ) ){
		                            echo '<p class="counter-card_text">'. esc_html( $data['counter_text'] ).'</p>';
		                        }
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
		}elseif( $settings['layout_style'] == '4' ){
			echo '<div class="overflow-hidden">';
		        echo '<div class="container">';
		            echo '<div class="counter-sec style4 space-top">';
		            	foreach( $settings['counter_list'] as $data ) {   
			                echo '<div class="th-counterup wow fadeInLeft">';
			                    echo '<div class="inner">';
			                        if( !empty( $data['counter_icon']['url'] ) ){
				                        echo '<div class="icon">';
				                           	echo rasm_img_tag( array(
												'url'   => esc_url( $data['counter_icon']['url']  ),
											));
				                        echo '</div>';
				                    }
			                        echo '<div class="content">';
			                            echo '<h3 class="counter"><span class="odometer" data-count="'.esc_attr( $data['counter_number'] ).'">00</span>';
			                                echo '<span class="counter-number">'.esc_attr( $data['counter_number_after'] ).'</span>';
			                            echo '</h3>';
			                            if( !empty( $data['counter_text'] ) ){
				                            echo '<p class="counter-card_text">'. esc_html( $data['counter_text'] ).'</p>';
				                        }
			                        echo '</div>';
			                    echo '</div>';
			                echo '</div>';
			            }
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
		}elseif( $settings['layout_style'] == '5' ){
			echo '<div class="counter-content style3">';

                foreach( $settings['counter_list'] as $data ) {               
	                echo '<div class="th-counterup wow fadeInUp">';
	                    echo '<div class="inner">';
	                    	if( !empty( $data['counter_icon']['url'] ) ){
		                        echo '<div class="th-icon">';
		                            echo rasm_img_tag( array(
										'url'   => esc_url( $data['counter_icon']['url']  ),
									));
		                        echo '</div>';
		                    }
	                        echo '<div class="content">';
	                            echo '<h3 class="counter"><span class="odometer" data-count="'.esc_attr( $data['counter_number'] ).'">00</span>';
	                                echo '<span class="counter-number">'.esc_attr( $data['counter_number_after'] ).'</span>';
	                            echo '</h3>';
	                            if( !empty( $data['counter_text'] ) ){
		                            echo '<p class="counter-card_text">'. esc_html( $data['counter_text'] ).'</p>';
		                        }
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }
                
            echo '</div>';
		}elseif( $settings['layout_style'] == '6' ){
			echo '<div class="counter-area2 overflow-hidden">';
		        echo '<div class="container">';
		            echo '<div class="counter-sec style3">';
		            	foreach( $settings['counter_list'] as $data ) {  
			                echo '<div class="th-counterup style4 wow fadeInLeft">';
			                    echo '<div class="inner">';
			                        echo '<div class="content">';
			                            echo '<h3 class="counter"><span class="odometer" data-count="'.esc_attr( $data['counter_number'] ).'">00</span>';
			                                echo '<span class="counter-number">'.esc_attr( $data['counter_number_after'] ).'</span>';
			                            echo '</h3>';
			                            if( !empty( $data['counter_icon']['url'] ) ){
				                            echo '<div class="counter-shape">';
				                                echo rasm_img_tag( array(
													'url'   => esc_url( $data['counter_icon']['url']  ),
												));
				                            echo '</div>';
				                        }
				                        if( !empty( $data['counter_text'] ) ){
				                            echo '<p class="counter-card_text">'. esc_html( $data['counter_text'] ).'</p>';
				                        }
			                        echo '</div>';
			                    echo '</div>';
			                echo '</div>';
			            }
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
		}else{
			echo '<div class="row gy-4">';
                
				foreach( $settings['counter_list'] as $data ) {  
	                echo '<div class="col-md-6 col-lg-6 col-xl-3">';
	                    echo '<div class="offer-box wow fadeInUp">';
	                        echo '<div class="content">';
	                        	if( !empty( $data['counter_text'] ) ){
		                            echo '<h4 class="offer-box_title">'. wp_kses_post( $data['counter_text'] ).'</h4>';
		                        }
	                            echo '<h3 class="counter"><span class="odometer" data-count="'.esc_attr( $data['counter_number'] ).'">00</span>';
	                                echo '<span class="counter-number">'.esc_attr( $data['counter_number_after'] ).'</span>';
	                            echo '</h3>';
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
		}
	}
}