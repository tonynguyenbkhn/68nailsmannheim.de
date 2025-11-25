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
 * Team Widget .
 *
 */
class rasm_Team extends Widget_Base {

	public function get_name() {
		return 'rasmteam';
	}
	public function get_title() {
		return __( 'Team', 'rasm' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'rasm' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'team_section',
			[
				'label'     => __( 'Team Content', 'rasm' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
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
					'6'  		=> __( 'Style SIX', 'rasm' ),
					'7'  		=> __( 'Style Seven', 'rasm' ),
				],
			]
		);

		$this->add_control(
			'make_it_slider',
			[
				'label' 		=> __( 'Make It Slider?', 'rasm' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Yes', 'rasm' ),
				'label_off' 	=> __( 'No', 'rasm' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
				'condition'	=> [
					'layout_style' => ['3']
				]
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'name', [
				'label' 		=> __( 'Name', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'default' 		=> __( 'Lilar Dikeoa' , 'rasm' ),
				'rows' 			=> 2,
				'label_block' 	=> true,
			]
        );

        $repeater->add_control(
			'profile_link',
			[
				'label' 		=> esc_html__( 'Profile Link', 'rasm' ),
				'type' 			=> Controls_Manager::URL,
				'placeholder' 	=> esc_html__( 'https://your-link.com', 'rasm' ),
				'show_external' => true,
				'default' 		=> [
					'url' 			=> '#',
					'is_external' 	=> false,
					'nofollow' 		=> false,
				],
			]
		);

		$repeater->add_control(
			'designation', [
				'label' 		=> __( 'Designation', 'rasm' ),
				'type' 			=> Controls_Manager::TEXT,
				'default' 		=> __( 'Customer' , 'rasm' ),
				'label_block' 	=> true,
			]
        );		
     
        $repeater->add_control(
			'team_image',
			[
				'label' 		=> esc_html__( 'Member Image', 'rasm' ),
				'type' 			=> Controls_Manager::MEDIA,
				'default' 		=> [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
        );

       $repeater->add_control(
			'fb_link',
			[
				'label' 		=> esc_html__( 'Facebook Link', 'rasm' ),
				'type' 			=> Controls_Manager::URL,
				'placeholder' 	=> esc_html__( 'https://your-link.com', 'rasm' ),
				'show_external' => true,
				'default' 		=> [
					'url' 			=> '#',
					'is_external' 	=> false,
					'nofollow' 		=> false,
				],
			]
		);

		$repeater->add_control(
			'twitter_link',
			[
				'label' 		=> esc_html__( 'Twitter Link', 'rasm' ),
				'type' 			=> Controls_Manager::URL,
				'placeholder' 	=> esc_html__( 'https://your-link.com', 'rasm' ),
				'show_external' => true,
				'default' 		=> [
					'url' 			=> '#',
					'is_external' 	=> false,
					'nofollow' 		=> false,
				],
			]
		);
		$repeater->add_control(
			'linkedin_link',
			[
				'label' 		=> esc_html__( 'Linkedin Link', 'rasm' ),
				'type' 			=> Controls_Manager::URL,
				'placeholder' 	=> esc_html__( 'https://your-link.com', 'rasm' ),
				'show_external' => true,
			]
		);
		$repeater->add_control(
			'skype_link',
			[
				'label' 		=> esc_html__( 'Skype Link', 'rasm' ),
				'type' 			=> Controls_Manager::URL,
				'placeholder' 	=> esc_html__( 'https://your-link.com', 'rasm' ),
				'show_external' => true,
			]
		);

		$this->add_control(
			'team_members',
			[
				'label' 		=> __( 'Member Lists', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'name' 		=> __( 'Mishel D. Marsh', 'rasm' ),
					],
					[
						'name' 		=> __( 'Famhida Ruko Jon', 'rasm' ),
					],
				],
				'title_field' 	=> '{{{ name }}}',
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
					'label' => esc_html__( 'Name', 'rasm' ),
				]
			);

			$this->add_control(
				'first_tab_color',
				[
					'label' 		=> __( 'Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th-title'	=> 'color: {{VALUE}}!important;',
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
					'label' => esc_html__( 'Designation', 'rasm' ),
					// 'condition'	=> [
					// 	'layout_style' => ['1', '2']
					// ]
				]
			);

			$this->add_control(
				'sec_tab_color',
				[
					'label' 		=> __( 'Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .team-desig'	=> 'color: {{VALUE}}!important;',
					],
				]
			);

			$this->add_group_control(
			Group_Control_Typography::get_type(),
					[
					'name' 			=> 'sec_tab_typography',
						'label' 		=> __( 'Typography', 'rasm' ),
						'selector' 	=> '{{WRAPPER}} .team-desig',
				]
			);

			$this->add_responsive_control(
				'sec_tab_margin',
				[
					'label' 		=> __( 'Margin', 'rasm' ),
					'type' 			=> Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em' ],
					'selectors' 	=> [
						'{{WRAPPER}} .team-desig' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
						'{{WRAPPER}} .team-desig' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->end_controls_tab();

			//--------------------threth--------------------//
			// $this->start_controls_tab(
			// 	'third_style_tab',
			// 	[
			// 		'label' => esc_html__( 'Social', 'rasm' ),
			// 		// 'condition'	=> [
			// 		// 	'layout_style' => ['1', '2']
			// 		// ]
			// 	]
			// );

			// $this->add_control(
			// 	'third_tab_color',
			// 	[
			// 		'label' 		=> __( 'Color', 'rasm' ),
			// 		'type' 			=> Controls_Manager::COLOR,
			// 		'selectors' 	=> [
			// 			'{{WRAPPER}} .team-social a'	=> 'color: {{VALUE}}!important;',
			// 		],
			// 	]
			// );

			// $this->add_control(
			// 	'third_tab_color2',
			// 	[
			// 		'label' 		=> __( 'Hover Color', 'rasm' ),
			// 		'type' 			=> Controls_Manager::COLOR,
			// 		'selectors' 	=> [
			// 			'{{WRAPPER}} .team-social a:hover'	=> 'color: {{VALUE}}!important;',
			// 		],
			// 	]
			// );

			// $this->add_group_control(
			// Group_Control_Typography::get_type(),
			// 		[
			// 		'name' 			=> 'third_tab_typography',
			// 			'label' 		=> __( 'Typography', 'rasm' ),
			// 			'selector' 	=> '{{WRAPPER}} .team-social a',
			// 	]
			// );

			// $this->add_responsive_control(
			// 	'third_tab_margin',
			// 	[
			// 		'label' 		=> __( 'Margin', 'rasm' ),
			// 		'type' 			=> Controls_Manager::DIMENSIONS,
			// 		'size_units' 	=> [ 'px', '%', 'em' ],
			// 		'selectors' 	=> [
			// 			'{{WRAPPER}} .team-social a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
			// 		],
			// 	]
			// );

			// $this->end_controls_tab();

		$this->end_controls_tabs();
		$this->end_controls_section();

	}

	protected function render() {

        $settings = $this->get_settings_for_display();
        if( $settings['layout_style'] == '1' ){
	        echo '<div class="row slider-shadow th-carousel teamSlide1" id="teamSlide1" data-slide-show="3" data-lg-slide-show="3" data-md-slide-show="2" data-sm-slide-show="1" data-xs-slide-show="1">';

	        	foreach( $settings['team_members'] as $data ) {
	        		$target = $data['profile_link']['is_external'] ? ' target="_blank"' : '';
					$nofollow = $data['profile_link']['nofollow'] ? ' rel="nofollow"' : '';

					$f_target = $data['fb_link']['is_external'] ? ' target="_blank"' : '';
					$f_nofollow = $data['fb_link']['nofollow'] ? ' rel="nofollow"' : '';

					$t_target = $data['twitter_link']['is_external'] ? ' target="_blank"' : '';
					$t_nofollow = $data['twitter_link']['nofollow'] ? ' rel="nofollow"' : '';

					$l_target = $data['linkedin_link']['is_external'] ? ' target="_blank"' : '';
					$l_nofollow = $data['linkedin_link']['nofollow'] ? ' rel="nofollow"' : '';


		            echo '<!-- Single Item -->';
		            echo '<div class="col-sm-6 col-lg-4 col-xxl-3">';
		                echo '<div class="th-team team-card wow fadeInUp">';
		                	if( ! empty( $data['team_image']['url'] ) ){
			                    echo '<div class="team-img">';
			                        echo rasm_img_tag( array(
			                            'url'       => esc_url( $data['team_image']['url'] ),
			                        ) );
			                    echo '</div>';
			                }
		                    echo '<div class="team-card_content">';
		                        echo '<div class="team-content">';
		                            if( ! empty( $data['name']) ){
		                                echo '<h3 class="box-title th-title "><a '.wp_kses_post( $nofollow.$target ).' href="'.esc_url( $data['profile_link']['url'] ).'">'.esc_html($data['name']).'</a></h3>';
		                            }
		                            if( ! empty( $data['designation']) ){
		                                echo '<span class="team-desig">'.esc_html($data['designation']).'</span>';
		                            }
		                        echo '</div>';
		                        echo '<div class="team-social">';
		                            echo '<div class="icon-btn"><i class="fa-light fa-plus"></i></div>';
		                            echo '<div class="th-social">';
		                                if( ! empty( $data['fb_link']['url']) ){
			                                echo '<a '.wp_kses_post( $f_nofollow.$f_target ).' href="'.esc_url( $data['fb_link']['url'] ).'" class="icon-bg-custom"><i class="fab fa-facebook-f"></i></a>';
			                            }
			                            if( ! empty( $data['twitter_link']['url']) ){
			                                echo '<a '.wp_kses_post( $t_nofollow.$t_target ).' href="'.esc_url( $data['twitter_link']['url'] ).'" class="icon-bg-custom"><i class="fab fa-twitter"></i></a>';
			                            }
			                            if( ! empty( $data['linkedin_link']['url']) ){
			                                echo '<a '.wp_kses_post( $l_nofollow.$l_target ).' href="'.esc_url( $data['linkedin_link']['url'] ).'" class="icon-bg-custom"><i class="fab fa-linkedin-in"></i></a>';
			                            }
		                            echo '</div>';
		                        echo '</div>';
		                    echo '</div>';
		               echo ' </div>';
		            echo '</div>';
		            echo '<!-- Single Item -->';
		        }
	            
	        echo '</div>';
	    }elseif( $settings['layout_style'] == '2' ){
	    	echo '<div class="row slider-shadow th-carousel arrow-wrap" id="teamSlide2" data-slide-show="4" data-lg-slide-show="3" data-md-slide-show="2" data-sm-slide-show="2" data-xs-slide-show="1" data-arrows="true">';

	    		foreach( $settings['team_members'] as $data ) {
	        		$target = $data['profile_link']['is_external'] ? ' target="_blank"' : '';
					$nofollow = $data['profile_link']['nofollow'] ? ' rel="nofollow"' : '';

					$f_target = $data['fb_link']['is_external'] ? ' target="_blank"' : '';
					$f_nofollow = $data['fb_link']['nofollow'] ? ' rel="nofollow"' : '';

					$t_target = $data['twitter_link']['is_external'] ? ' target="_blank"' : '';
					$t_nofollow = $data['twitter_link']['nofollow'] ? ' rel="nofollow"' : '';

					$l_target = $data['linkedin_link']['is_external'] ? ' target="_blank"' : '';
					$l_nofollow = $data['linkedin_link']['nofollow'] ? ' rel="nofollow"' : '';

					$s_target = $data['skype_link']['is_external'] ? ' target="_blank"' : '';
					$s_nofollow = $data['skype_link']['nofollow'] ? ' rel="nofollow"' : '';

		            echo '<!-- Single Item -->';
		            echo '<div class="col-sm-6 col-lg-4 col-xxl-3">';
		                echo '<div class="th-team team-box">';
		                    if( ! empty( $data['team_image']['url'] ) ){
			                    echo '<div class="team-img">';
			                        echo rasm_img_tag( array(
			                            'url'       => esc_url( $data['team_image']['url'] ),
			                        ) );
			                    echo '</div>';
			                }
		                    echo '<div class="team-box_content">';
		                        echo '<div class="team-content">';
		                            if( ! empty( $data['name']) ){
		                                echo '<h3 class="box-title th-title"><a '.wp_kses_post( $nofollow.$target ).' href="'.esc_url( $data['profile_link']['url'] ).'">'.esc_html($data['name']).'</a></h3>';
		                            }
		                            if( ! empty( $data['designation']) ){
		                                echo '<span class="team-desig">'.esc_html($data['designation']).'</span>';
		                            }
		                        echo '</div>';
		                        echo '<div class="team-social">';
		                            echo '<div class="icon-btn"><i class="fa-light fa-plus"></i></div>';
		                            echo '<div class="th-social">';
		                                if( ! empty( $data['fb_link']['url']) ){
			                                echo '<a '.wp_kses_post( $f_nofollow.$f_target ).' href="'.esc_url( $data['fb_link']['url'] ).'" class="icon-bg-custom"><i class="fab fa-facebook-f"></i></a>';
			                            }
			                            if( ! empty( $data['twitter_link']['url']) ){
			                                echo '<a '.wp_kses_post( $t_nofollow.$t_target ).' href="'.esc_url( $data['twitter_link']['url'] ).'" class="icon-bg-custom"><i class="fab fa-twitter"></i></a>';
			                            }
			                            if( ! empty( $data['linkedin_link']['url']) ){
			                                echo '<a '.wp_kses_post( $l_nofollow.$l_target ).' href="'.esc_url( $data['linkedin_link']['url'] ).'" class="icon-bg-custom"><i class="fab fa-linkedin-in"></i></a>';
			                            }
		                            echo '</div>';
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
	            }
	        echo '</div>';
	    }elseif( $settings['layout_style'] == '3' ){
	    	if ( $settings['make_it_slider'] == 'yes' ){
	    		echo '<div class="row slider-shadow th-carousel arrow-wrap" id="teamSlide2" data-slide-show="4" data-lg-slide-show="3" data-md-slide-show="2" data-sm-slide-show="2" data-xs-slide-show="1" data-arrows="true">';
	    	}else{
	    		echo '<div class="row gy-4">';
	    	}
	    	
	    		foreach( $settings['team_members'] as $data ) {
	        		$target = $data['profile_link']['is_external'] ? ' target="_blank"' : '';
					$nofollow = $data['profile_link']['nofollow'] ? ' rel="nofollow"' : '';

					$f_target = $data['fb_link']['is_external'] ? ' target="_blank"' : '';
					$f_nofollow = $data['fb_link']['nofollow'] ? ' rel="nofollow"' : '';

					$t_target = $data['twitter_link']['is_external'] ? ' target="_blank"' : '';
					$t_nofollow = $data['twitter_link']['nofollow'] ? ' rel="nofollow"' : '';

					$l_target = $data['linkedin_link']['is_external'] ? ' target="_blank"' : '';
					$l_nofollow = $data['linkedin_link']['nofollow'] ? ' rel="nofollow"' : '';

					$s_target = $data['skype_link']['is_external'] ? ' target="_blank"' : '';
					$s_nofollow = $data['skype_link']['nofollow'] ? ' rel="nofollow"' : '';


	                echo '<!-- Single Item -->';
	                echo '<div class="col-sm-6 col-lg-4 col-xxl-3">';
	                    echo '<div class="th-team team-box style2">';
	                        if( ! empty( $data['team_image']['url'] ) ){
			                    echo '<div class="team-img">';
			                        echo rasm_img_tag( array(
			                            'url'       => esc_url( $data['team_image']['url'] ),
			                        ) );
			                    echo '</div>';
			                }
	                        echo '<div class="team-box_content">';
	                            if( ! empty( $data['name']) ){
	                                echo '<h3 class="box-title th-title"><a '.wp_kses_post( $nofollow.$target ).' href="'.esc_url( $data['profile_link']['url'] ).'">'.esc_html($data['name']).'</a></h3>';
	                            }
	                            if( ! empty( $data['designation']) ){
	                                echo '<span class="team-desig">'.esc_html($data['designation']).'</span>';
	                            }
	                            echo '<div class="social-links">';
	                                if( ! empty( $data['fb_link']['url']) ){
		                                echo '<a '.wp_kses_post( $f_nofollow.$f_target ).' href="'.esc_url( $data['fb_link']['url'] ).'"><i class="fab fa-facebook-f"></i></a>';
		                            }
		                            if( ! empty( $data['twitter_link']['url']) ){
		                                echo '<a '.wp_kses_post( $t_nofollow.$t_target ).' href="'.esc_url( $data['twitter_link']['url'] ).'"><i class="fab fa-twitter"></i></a>';
		                            }
		                            if( ! empty( $data['linkedin_link']['url']) ){
		                                echo '<a '.wp_kses_post( $l_nofollow.$l_target ).' href="'.esc_url( $data['linkedin_link']['url'] ).'"><i class="fab fa-linkedin-in"></i></a>';
		                            }
		                            if( ! empty( $data['skype_link']['url']) ){
		                                echo '<a '.wp_kses_post( $s_nofollow.$s_target ).' href="'.esc_url( $data['skype_link']['url'] ).'"><i class="fa-brands fa-skype"></i></a>';
		                            }
	                            echo '</div>';
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
	    }elseif( $settings['layout_style'] == '4' ){
	    	echo '<div class="row slider-shadow th-carousel" id="teamSlide2" data-slide-show="4" data-lg-slide-show="3" data-md-slide-show="2" data-sm-slide-show="2" data-xs-slide-show="1" data-arrows="true">';

	    		foreach( $settings['team_members'] as $data ) {
	        		$target = $data['profile_link']['is_external'] ? ' target="_blank"' : '';
					$nofollow = $data['profile_link']['nofollow'] ? ' rel="nofollow"' : '';

					$f_target = $data['fb_link']['is_external'] ? ' target="_blank"' : '';
					$f_nofollow = $data['fb_link']['nofollow'] ? ' rel="nofollow"' : '';

					$t_target = $data['twitter_link']['is_external'] ? ' target="_blank"' : '';
					$t_nofollow = $data['twitter_link']['nofollow'] ? ' rel="nofollow"' : '';

					$l_target = $data['linkedin_link']['is_external'] ? ' target="_blank"' : '';
					$l_nofollow = $data['linkedin_link']['nofollow'] ? ' rel="nofollow"' : '';

	                echo '<!-- Single Item -->';
	                echo '<div class="col-sm-6 col-lg-4 col-xxl-3">';
	                    echo '<div class="th-team team-box style3">';
	                        echo '<div class="team-img">';
	                            if( ! empty( $data['team_image']['url'] ) ){
			                        echo rasm_img_tag( array(
			                            'url'       => esc_url( $data['team_image']['url'] ),
			                        ) );
				                }
	                            echo '<div class="th-social">';
	                                if( ! empty( $data['fb_link']['url']) ){
		                                echo '<a '.wp_kses_post( $f_nofollow.$f_target ).' href="'.esc_url( $data['fb_link']['url'] ).'" class="icon-bg-custom"><i class="fab fa-facebook-f"></i></a>';
		                            }
		                            if( ! empty( $data['twitter_link']['url']) ){
		                                echo '<a '.wp_kses_post( $t_nofollow.$t_target ).' href="'.esc_url( $data['twitter_link']['url'] ).'" class="icon-bg-custom"><i class="fab fa-twitter"></i></a>';
		                            }
		                            if( ! empty( $data['linkedin_link']['url']) ){
		                                echo '<a '.wp_kses_post( $l_nofollow.$l_target ).' href="'.esc_url( $data['linkedin_link']['url'] ).'" class="icon-bg-custom"><i class="fab fa-linkedin-in"></i></a>';
		                            }
	                            echo '</div>';
	                        echo '</div>';
	                        echo '<div class="team-box_content">';
	                            if( ! empty( $data['name']) ){
	                                echo '<h3 class="box-title th-title "><a '.wp_kses_post( $nofollow.$target ).' href="'.esc_url( $data['profile_link']['url'] ).'">'.esc_html($data['name']).'</a></h3>';
	                            }
	                            echo '<div class="team-border"></div>';
	                            if( ! empty( $data['designation']) ){
	                                echo '<span class="team-desig">'.esc_html($data['designation']).'</span>';
	                            }
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
	    }elseif( $settings['layout_style'] == '5' ){

	    	echo '<div class="row slider-shadow th-carousel" id="teamSlide6" data-slide-show="4" data-lg-slide-show="3" data-md-slide-show="2" data-sm-slide-show="2" data-xs-slide-show="1" data-arrows="true">';
	    		foreach( $settings['team_members'] as $data ) {
	    			$target = $data['profile_link']['is_external'] ? ' target="_blank"' : '';
					$nofollow = $data['profile_link']['nofollow'] ? ' rel="nofollow"' : '';

					$f_target = $data['fb_link']['is_external'] ? ' target="_blank"' : '';
					$f_nofollow = $data['fb_link']['nofollow'] ? ' rel="nofollow"' : '';

					$t_target = $data['twitter_link']['is_external'] ? ' target="_blank"' : '';
					$t_nofollow = $data['twitter_link']['nofollow'] ? ' rel="nofollow"' : '';

					$l_target = $data['linkedin_link']['is_external'] ? ' target="_blank"' : '';
					$l_nofollow = $data['linkedin_link']['nofollow'] ? ' rel="nofollow"' : '';

	                echo '<!-- Single Item -->';
	                echo '<div class="col-sm-6 col-lg-4 col-xxl-3">';
	                    echo '<div class="th-team team-block style2">';
	                        echo '<div class="team-img">';
	                            if( ! empty( $data['team_image']['url'] ) ){
			                        echo rasm_img_tag( array(
			                            'url'       => esc_url( $data['team_image']['url'] ),
			                        ) );
				                }
	                            echo '<div class="social-links_wrapp">';
	                                echo '<div class="social-links">';
	                                    if( ! empty( $data['fb_link']['url']) ){
			                                echo '<a '.wp_kses_post( $f_nofollow.$f_target ).' href="'.esc_url( $data['fb_link']['url'] ).'" class="icon-bg-custom"><i class="fab fa-facebook-f"></i></a>';
			                            }
			                            if( ! empty( $data['twitter_link']['url']) ){
			                                echo '<a '.wp_kses_post( $t_nofollow.$t_target ).' href="'.esc_url( $data['twitter_link']['url'] ).'" class="icon-bg-custom"><i class="fab fa-twitter"></i></a>';
			                            }
			                            if( ! empty( $data['linkedin_link']['url']) ){
			                                echo '<a '.wp_kses_post( $l_nofollow.$l_target ).' href="'.esc_url( $data['linkedin_link']['url'] ).'" class="icon-bg-custom"><i class="fab fa-linkedin-in"></i></a>';
			                            }
	                                echo '</div>';
	                            echo '</div>';
	                        echo '</div>';
	                        if( ! empty( $data['name']) ){
                                echo '<h3 class="box-title th-title "><a '.wp_kses_post( $nofollow.$target ).' href="'.esc_url( $data['profile_link']['url'] ).'">'.esc_html($data['name']).'</a></h3>';
                            }
	                        if( ! empty( $data['designation']) ){
                                echo '<span class="team-desig">'.esc_html($data['designation']).'</span>';
                            }
	                    echo '</div>';
	                echo '</div>';
	            }
                

            echo '</div>';
	    }elseif( $settings['layout_style'] == '6' ){
	    	echo '<div class="arrow-wrap row slider-shadow th-carousel" id="teamSlide6" data-slide-show="3" data-lg-slide-show="3" data-md-slide-show="2" data-sm-slide-show="2" data-xs-slide-show="1" data-arrows="true">';

                foreach( $settings['team_members'] as $data ) {
	        		$target = $data['profile_link']['is_external'] ? ' target="_blank"' : '';
					$nofollow = $data['profile_link']['nofollow'] ? ' rel="nofollow"' : '';

					$f_target = $data['fb_link']['is_external'] ? ' target="_blank"' : '';
					$f_nofollow = $data['fb_link']['nofollow'] ? ' rel="nofollow"' : '';

					$t_target = $data['twitter_link']['is_external'] ? ' target="_blank"' : '';
					$t_nofollow = $data['twitter_link']['nofollow'] ? ' rel="nofollow"' : '';

					$l_target = $data['linkedin_link']['is_external'] ? ' target="_blank"' : '';
					$l_nofollow = $data['linkedin_link']['nofollow'] ? ' rel="nofollow"' : '';

					$s_target = $data['skype_link']['is_external'] ? ' target="_blank"' : '';
					$s_nofollow = $data['skype_link']['nofollow'] ? ' rel="nofollow"' : '';

	                echo '<!-- Single Item -->';
	                echo '<div class="col-sm-6 col-lg-4 col-xxl-3">';
	                    echo '<div class="th-team team-grid style2">';
	                        if( ! empty( $data['team_image']['url'] ) ){
			                    echo '<div class="team-img">';
			                        echo rasm_img_tag( array(
			                            'url'       => esc_url( $data['team_image']['url'] ),
			                        ) );
			                    echo '</div>';
			                }
	                        echo '<div class="team-grid_content">';
	                            if( ! empty( $data['name']) ){
	                                echo '<h3 class="box-title th-title"><a '.wp_kses_post( $nofollow.$target ).' href="'.esc_url( $data['profile_link']['url'] ).'">'.esc_html($data['name']).'</a></h3>';
	                            }
	                            echo '<div class="team-border"></div>';
	                            if( ! empty( $data['designation']) ){
	                                echo '<span class="team-desig">'.esc_html($data['designation']).'</span>';
	                            }
	                            echo '<div class="social-links">';
	                                if( ! empty( $data['fb_link']['url']) ){
		                                echo '<a '.wp_kses_post( $f_nofollow.$f_target ).' href="'.esc_url( $data['fb_link']['url'] ).'" class="icon-bg-custom"><i class="fab fa-facebook-f"></i></a>';
		                            }
		                            if( ! empty( $data['twitter_link']['url']) ){
		                                echo '<a '.wp_kses_post( $t_nofollow.$t_target ).' href="'.esc_url( $data['twitter_link']['url'] ).'" class="icon-bg-custom"><i class="fab fa-twitter"></i></a>';
		                            }
		                            if( ! empty( $data['linkedin_link']['url']) ){
		                                echo '<a '.wp_kses_post( $l_nofollow.$l_target ).' href="'.esc_url( $data['linkedin_link']['url'] ).'" class="icon-bg-custom"><i class="fab fa-linkedin-in"></i></a>';
		                            }
	                            echo '</div>';
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
	    }else{
	    	echo '<div class="row slider-shadow th-carousel" id="teamSlide9" data-slide-show="4" data-lg-slide-show="3" data-md-slide-show="2" data-sm-slide-show="2" data-xs-slide-show="1" data-arrows="true">';
	    		foreach( $settings['team_members'] as $data ) {
	        		$target = $data['profile_link']['is_external'] ? ' target="_blank"' : '';
					$nofollow = $data['profile_link']['nofollow'] ? ' rel="nofollow"' : '';

					$f_target = $data['fb_link']['is_external'] ? ' target="_blank"' : '';
					$f_nofollow = $data['fb_link']['nofollow'] ? ' rel="nofollow"' : '';

					$t_target = $data['twitter_link']['is_external'] ? ' target="_blank"' : '';
					$t_nofollow = $data['twitter_link']['nofollow'] ? ' rel="nofollow"' : '';

					$l_target = $data['linkedin_link']['is_external'] ? ' target="_blank"' : '';
					$l_nofollow = $data['linkedin_link']['nofollow'] ? ' rel="nofollow"' : '';

					$s_target = $data['skype_link']['is_external'] ? ' target="_blank"' : '';
					$s_nofollow = $data['skype_link']['nofollow'] ? ' rel="nofollow"' : '';

                
	                echo '<!-- Single Item -->';
	                echo '<div class="col-sm-6 col-lg-4 col-xxl-3">';
	                    echo '<div class="th-team team-block style3">';
	                        if( ! empty( $data['team_image']['url'] ) ){
			                    echo '<div class="team-img">';
			                        echo rasm_img_tag( array(
			                            'url'       => esc_url( $data['team_image']['url'] ),
			                        ) );
			                    echo '</div>';
			                }
	                        echo '<div class="social-wrapp">';
	                            echo '<div class="th-social">';
	                                if( ! empty( $data['fb_link']['url']) ){
		                                echo '<a '.wp_kses_post( $f_nofollow.$f_target ).' href="'.esc_url( $data['fb_link']['url'] ).'" class="icon-bg-custom"><i class="fab fa-facebook-f"></i></a>';
		                            }
		                            if( ! empty( $data['twitter_link']['url']) ){
		                                echo '<a '.wp_kses_post( $t_nofollow.$t_target ).' href="'.esc_url( $data['twitter_link']['url'] ).'" class="icon-bg-custom"><i class="fab fa-twitter"></i></a>';
		                            }
		                            if( ! empty( $data['linkedin_link']['url']) ){
		                                echo '<a '.wp_kses_post( $l_nofollow.$l_target ).' href="'.esc_url( $data['linkedin_link']['url'] ).'" class="icon-bg-custom"><i class="fab fa-linkedin-in"></i></a>';
		                            }
	                                if( ! empty( $data['skype_link']['url']) ){
		                                echo '<a '.wp_kses_post( $s_nofollow.$s_target ).' href="'.esc_url( $data['skype_link']['url'] ).'"><i class="fa-brands fa-skype"></i></a>';
		                            }
	                            echo '</div>';
	                        echo '</div>';
	                        if( ! empty( $data['designation']) ){
                                echo '<span class="team-desig">'.esc_html($data['designation']).'</span>';
                            }
	                        if( ! empty( $data['name']) ){
                                echo '<h3 class="box-title th-title"><a '.wp_kses_post( $nofollow.$target ).' href="'.esc_url( $data['profile_link']['url'] ).'">'.esc_html($data['name']).'</a></h3>';
                            } 
	                    echo '</div>';
	                echo '</div>';
	            }
            echo '</div>';
	    }
	}
}