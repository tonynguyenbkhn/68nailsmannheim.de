<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Repeater;
use \Elementor\Group_Control_Border;
/**
 *
 * Brand Logo Widget .
 *
 */
class rasm_Brand_Logo extends Widget_Base {

	public function get_name() {
		return 'rasmbrandlogo';
	}
	public function get_title() {
		return __( 'Brand Logo', 'rasm' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'rasm' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'client_logo_section',
			[
				'label' 	=> __( 'Brand Logo', 'rasm' ),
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

		// $this->add_control(
		// 	'title',
  //           [
		// 		'label'         => __( 'Title', 'rasm' ),
		// 		'type'          => Controls_Manager::TEXTAREA,
		// 		'default'       => __( 'Title here' , 'rasm' ),
		// 		'label_block'   => true,
		// 		'rows' 		=> 3,
		// 		'condition'	=> [
		// 			'layout_style' => ['1'],
		// 		]
		// 	]
		// );

        $repeater = new Repeater();

		$repeater->add_control(
			'client_logo',
			[
				'label' 	=> __( 'Client Logo', 'rasm' ),
				'type' 		=> Controls_Manager::MEDIA,
				'default' => [
					'url' 	=> Utils::get_placeholder_image_src(),
				],
			]
		);		

		$this->add_control(
			'logos',
			[
				'label' 		=> __( 'Client Logos', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'client_logo' => Utils::get_placeholder_image_src(),
					],
					[
						'client_logo' => Utils::get_placeholder_image_src(),
					],
					[
						'client_logo' => Utils::get_placeholder_image_src(),
					],
				]
			]
		);

        $this->end_controls_section();

		//---------------------------------------
			//Style Section Start
		//---------------------------------------

		//-------------------------Title Style-----------------------//
		// $this->start_controls_section(
		// 	'title_style',
		// 	[
		// 		'label' 	=> __( 'Title Style', 'rasm' ),
		// 		'tab' 		=> Controls_Manager::TAB_STYLE,
		// 	]
		// );

		// $this->add_control(
		// 	'title_color',
		// 	[
		// 		'label' 		=> __( 'Color', 'rasm' ),
		// 		'type' 			=> Controls_Manager::COLOR,
		// 		'selectors' 	=> [
		// 			'{{WRAPPER}} .th-title' => 'color: {{VALUE}} !important',
  //               ],
		// 	]
  //       );

		// $this->add_control(
		// 	'title_color2',
		// 	[
		// 		'label' 		=> __( 'Color 2', 'rasm' ),
		// 		'type' 			=> Controls_Manager::COLOR,
		// 		'selectors' 	=> [
		// 			'{{WRAPPER}} .th-title .counter-title' => 'color: {{VALUE}} !important',
  //               ],
		// 	]
  //       );

		// $this->add_control(
		// 	'title_color3',
		// 	[
		// 		'label' 		=> __( 'Line Color', 'rasm' ),
		// 		'type' 			=> Controls_Manager::COLOR,
		// 		'selectors' 	=> [
		// 			'{{WRAPPER}} .th-title:before, {{WRAPPER}} .th-title:after' => '--border-color: {{VALUE}} !important',
  //               ],
		// 	]
  //       );

  //       $this->add_group_control(
		// 	Group_Control_Typography::get_type(),
		// 	[
		// 		'name' 		=> 'title_typography',
		// 		'label' 	=> __( 'Typography', 'rasm' ),
  //               'selector' 	=> '{{WRAPPER}} .th-title',
		// 	]
  //       );

  //       $this->add_responsive_control(
		// 	'title_margin',
		// 	[
		// 		'label' 		=> __( 'Margin', 'rasm' ),
		// 		'type' 			=> Controls_Manager::DIMENSIONS,
		// 		'size_units' 	=> [ 'px', '%', 'em' ],
		// 		'selectors' 	=> [
		// 			'{{WRAPPER}} .th-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
  //               ]
		// 	]
  //       );

  //       $this->add_responsive_control(
		// 	'title_padding',
		// 	[
		// 		'label' 		=> __( 'Padding', 'rasm' ),
		// 		'type' 			=> Controls_Manager::DIMENSIONS,
		// 		'size_units' 	=> [ 'px', '%', 'em' ],
		// 		'selectors' 	=> [
		// 			'{{WRAPPER}} .th-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
  //               ]
		// 	]
		// );

		// $this->end_controls_section();

	}

	protected function render() {

	$settings = $this->get_settings_for_display();
		if( $settings['layout_style'] == '1' ){
			echo '<div class="container-fluid">';
	            echo '<div class="row th-carousel" id="brandSlide1" data-slide-show="7" data-lg-slide-show="4" data-md-slide-show="3" data-sm-slide-show="3" data-xs-slide-show="2">';
	                foreach( $settings['logos'] as $data ) {
		                echo '<div class="col-auto">';
		                    echo '<div class="brand-box wow fadeInLeft">';
		                        echo '<a href="">';
		                        	echo rasm_img_tag( array(
										'url'   => esc_url( $data['client_logo']['url'] ),
										'class' => 'original'
									) );
									echo rasm_img_tag( array(
										'url'   => esc_url( $data['client_logo']['url'] ),
										'class' => 'gray'
									) );
		                        echo '</a>';
		                    echo '</div>';
		                echo '</div>';
		            }
	                
	            echo '</div>';
	        echo '</div>';
	    }elseif( $settings['layout_style'] == '2' ){
	    	echo '<div class="brand-sec1">';
		        echo '<div class="container th-container">';
		            echo '<div class="brand-content bg-smoke">';
		                echo '<div class="row th-carousel" id="brandSlide1" data-slide-show="6" data-lg-slide-show="4" data-md-slide-show="3" data-sm-slide-show="3" data-xs-slide-show="1">';
		                	foreach( $settings['logos'] as $data ) {
			                    echo '<div class="col-auto">';
			                        echo '<div class="brand-box wow fadeInLeft">';
			                            echo '<a href="">';
			                                echo rasm_img_tag( array(
												'url'   => esc_url( $data['client_logo']['url'] ),
												'class' => 'original'
											) );
											echo rasm_img_tag( array(
												'url'   => esc_url( $data['client_logo']['url'] ),
												'class' => 'gray'
											) );
			                            echo '</a>';
			                        echo '</div>';
			                   echo ' </div>';
			               }
		                echo '</div>';
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
	    }elseif( $settings['layout_style'] == '3' ){
	    	echo '<div class="brand-area overflow-hidden">';
		        echo '<div class="container th-container">';
		            echo '<div class="row th-carousel" id="brandSlide1" data-slide-show="7" data-lg-slide-show="4" data-md-slide-show="3" data-sm-slide-show="3" data-xs-slide-show="1">';
		                foreach( $settings['logos'] as $data ) {
			                echo '<div class="col-auto">';
			                    echo '<div class="brand-box wow fadeInRight">';
			                        echo '<a href="">';
			                            echo rasm_img_tag( array(
											'url'   => esc_url( $data['client_logo']['url'] ),
											'class' => 'original'
										) );
										echo rasm_img_tag( array(
											'url'   => esc_url( $data['client_logo']['url'] ),
											'class' => 'gray'
										) );
			                        echo '</a>';
			                    echo '</div>';
			                echo '</div>';
			            }
		           echo ' </div>';
		        echo '</div>';
		    echo '</div>';
	    }elseif( $settings['layout_style'] == '4' ){
	    	echo '<div class="brea-area2">';
		        echo '<div class="container th-container">';
		            echo '<div class="row th-carousel" id="brandSlide" data-slide-show="6" data-lg-slide-show="5" data-md-slide-show="4" data-sm-slide-show="2" data-xs-slide-show="1">';
		            	foreach( $settings['logos'] as $data ) {
			                echo '<div class="col-auto">';
			                    echo '<div class="text-center">';
			                        echo rasm_img_tag( array(
										'url'   => esc_url( $data['client_logo']['url'] ),
									) );
			                    echo '</div>';
			                echo '</div>';
			            }
		                
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
	    }else{
	    	echo '<div class="brand-area style2 overflow-hidden">';
		        echo '<div class="container th-container ">';
		            echo '<div class="row th-carousel" id="brandSlide1" data-slide-show="7" data-lg-slide-show="4" data-md-slide-show="3" data-sm-slide-show="3" data-xs-slide-show="1">';
		                foreach( $settings['logos'] as $data ) {
			                echo '<div class="col-auto">';
			                    echo '<div class="brand-box wow fadeInRight">';
			                        echo '<a href="">';
			                            echo rasm_img_tag( array(
											'url'   => esc_url( $data['client_logo']['url'] ),
											'class' => 'original'
										) );
										echo rasm_img_tag( array(
											'url'   => esc_url( $data['client_logo']['url'] ),
											'class' => 'gray'
										) );
			                        echo '</a>';
			                    echo '</div>';
			                echo '</div>';
			            }
		           echo ' </div>';
		        echo '</div>';
		    echo '</div>';
	    }

	}
}