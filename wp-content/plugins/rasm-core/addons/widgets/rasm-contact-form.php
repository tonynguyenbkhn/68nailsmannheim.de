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
 * Contact Form Widget .
 *
 */
class rasm_Contact_Form extends Widget_Base {

	public function get_name() {
		return 'rasmcontactform';
	}
	public function get_title() {
		return __( 'Contact Form', 'rasm' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'rasm' ];
	}

	public function get_as_contact_form(){
        if ( ! class_exists( 'WPCF7' ) ) {
            return;
        }
        $as_cfa         = array();
        $as_cf_args     = array( 'posts_per_page' => -1, 'post_type'=> 'wpcf7_contact_form' );
        $as_forms       = get_posts( $as_cf_args );
        $as_cfa         = ['0' => esc_html__( 'Select Form', 'rasm' ) ];
        if( $as_forms ){
            foreach ( $as_forms as $as_form ){
                $as_cfa[$as_form->ID] = $as_form->post_title;
            }
        }else{
            $as_cfa[ esc_html__( 'No contact form found', 'rasm' ) ] = 0;
        }
        return $as_cfa;
    }

	protected function register_controls() {

		$this->start_controls_section(
			'contact_form_section',
			[
				'label' 	=> __( 'Contact Form', 'rasm' ),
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
					// '6' 		=> __( 'Style Six', 'rasm' ),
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
                'condition'	=> [ 'layout' => ['1', '2'] ]
			]
        );
		$this->add_control(
			'section_title',
			[
				'label' 	=> __( 'Section Title', 'rasm' ),
                'type' 		=> Controls_Manager::TEXTAREA,
                'default'  	=> __( 'Section Title', 'rasm' ),
                'condition'	=> [ 'layout' => ['1','3','4'] ]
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
				'condition'	=> [ 'layout' => ['1','4'] ]
			]
		); 

		
		$this->add_control(
            'rasm_select_contact_form',
            [
                'label'   => esc_html__( 'Select Form', 'rasm' ),
                'type'    => Controls_Manager::SELECT,
                'default' => '0',
                'options' => $this->get_as_contact_form(),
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


	}

	protected function render() {

	    $settings = $this->get_settings_for_display();

	    if( $settings['layout'] == '1' ){
		    echo '<div class="quote-form">';
	            echo '<div class="title-area mb-40">';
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
	                    echo '<h3 class="sec-title th-title">'.esc_html( $settings['section_title'] ).'</h3>';
	                }
	            echo '</div>';
	            if( !empty($settings['rasm_select_contact_form']) ){
					echo do_shortcode( '[contact-form-7  id="'.$settings['rasm_select_contact_form'].'"]' ); 
				}else{
					echo '<div class="alert alert-warning"><p class="m-0">' . __('Please Select contact form.', 'rasm' ). '</p></div>';
				}

	        echo '</div>';
	    }elseif( $settings['layout'] == '2' ){
	    	 echo '<div class="contact-form-wrapper">';
	            echo '<div class="contact-form">';
	                echo '<h2 class="form-title text-center">'.esc_html( $settings['section_subtitle'] ).'</h2>';
	                if( !empty($settings['rasm_select_contact_form']) ){
						echo do_shortcode( '[contact-form-7  id="'.$settings['rasm_select_contact_form'].'"]' ); 
					}else{
						echo '<div class="alert alert-warning"><p class="m-0">' . __('Please Select contact form.', 'rasm' ). '</p></div>';
					}
	            echo '</div>';
	        echo '</div> ';
	    }elseif( $settings['layout'] == '3' ){
	    	echo '<div class="widget widget_categories  ">';
                echo '<h3 class="widget_title">'.esc_html( $settings['section_title'] ).'</h3>';
                if( !empty($settings['rasm_select_contact_form']) ){
					echo do_shortcode( '[contact-form-7  id="'.$settings['rasm_select_contact_form'].'"]' ); 
				}else{
					echo '<div class="alert alert-warning"><p class="m-0">' . __('Please Select contact form.', 'rasm' ). '</p></div>';
				}
            echo '</div>';
	    }elseif( $settings['layout'] == '4' ){
	    	echo '<div class="pricing-form ">';
                echo '<div class="title-area mb-40 text-center">';
                    echo '<h3 class="sec-title mb-0 text-white">'.esc_html( $settings['section_title'] ).'</h3>';
                    if( ! empty( $settings['title_image']['url'] ) ){
                    	echo rasm_img_tag( array(
							'url'	=> esc_url( $settings['title_image']['url'] ),
						) );
                    }
                echo '</div>';

                if( !empty($settings['rasm_select_contact_form']) ){
					echo do_shortcode( '[contact-form-7  id="'.$settings['rasm_select_contact_form'].'"]' ); 
				}else{
					echo '<div class="alert alert-warning"><p class="m-0">' . __('Please Select contact form.', 'rasm' ). '</p></div>';
				}
            echo '</div>';
	    }else{
	    	echo '<div class="appointment-form mt-xl-5 pt-xl-4 wow fadeInUp">';
                if( !empty($settings['rasm_select_contact_form']) ){
					echo do_shortcode( '[contact-form-7  id="'.$settings['rasm_select_contact_form'].'"]' ); 
				}else{
					echo '<div class="alert alert-warning"><p class="m-0">' . __('Please Select contact form.', 'rasm' ). '</p></div>';
				}     
            echo '</div>';
	    }        
	}
}