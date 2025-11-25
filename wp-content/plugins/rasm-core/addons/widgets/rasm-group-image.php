<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Border;
/**
 *
 * Image Widget .
 *
 */
class Rasm_Group_Image extends Widget_Base {

	public function get_name() {
		return 'rasmgroupimage';
	}

	public function get_title() {
		return __( 'Rasm Group Image', 'rasm' );
	}


	public function get_icon() {
		return 'th-icon';
    }


	public function get_categories() {
		return [ 'rasm' ];
	}


	protected function register_controls() {

		$this->start_controls_section(
			'image_section',
			[
				'label' 	=> __( 'Group Image', 'rasm' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
        $this->add_control(
			'iamge_style',
			[
				'label' 	=> __( 'Group Style', 'rasm' ),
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
					'8'  		=> __( 'Style Eight', 'rasm' ),
					'9'  		=> __( 'Style Nine', 'rasm' ),
					'10'  		=> __( 'Style Ten', 'rasm' ),
					'11'  		=> __( 'Style Eleven', 'rasm' ),
				],
			]
		);


        $this->add_control(
			'image1',
			[
				'label' 		=> __( 'Image 1', 'rasm' ),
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
			'image2',
			[
				'label' 		=> __( 'Image 2', 'rasm' ),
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
			'image3',
			[
				'label' 		=> __( 'Image 3', 'rasm' ),
				'type' 			=> Controls_Manager::MEDIA,
				'dynamic' 		=> [
					'active' 		=> true,
				],
				'default' 		=> [
					'url' 			=> Utils::get_placeholder_image_src(),
				],
				'condition'		=> [ 'iamge_style' => ['1','3','4','6'] ],
			]
		);
		$this->add_control(
			'image4',
			[
				'label' 		=> __( 'Image 4', 'rasm' ),
				'type' 			=> Controls_Manager::MEDIA,
				'dynamic' 		=> [
					'active' 		=> true,
				],
				'default' 		=> [
					'url' 			=> Utils::get_placeholder_image_src(),
				],
				'condition'	=> [
					'iamge_style' => ['3']
				]
			]
		);
		$this->add_control(
			'curve_text',
            [
				'label'         => __( 'Curve Text', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Company Since 1996' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2',
				'condition'	=> [
					'iamge_style' => ['3','6']
				]
			]
		);
		$this->add_control(
			'counter',
            [
				'label'         => __( 'Counter', 'rasm' ),
				'type'          => Controls_Manager::WYSIWYG,
				'default'       => __( 'Company Since 1996' , 'rasm' ),
				'label_block'   => true,
				'rows' => '2',
				'condition'	=> [
					'iamge_style' => ['8']
				]
			]
		);
		
		
        $this->end_controls_section();
	}

	protected function render() {

        $settings = $this->get_settings_for_display();
        if( $settings['iamge_style'] == '1' ){
        	echo '<div class="img-box1">';
        		if(!empty($settings['image1']['url'])){
	                echo '<div class="img1">';
	                    echo rasm_img_tag( array(
		                    'url'   => esc_url( $settings['image1']['url']  ),
		                ));
	                echo '</div>';
	            }
	            if(!empty($settings['image2']['url'])){
	                echo '<div class="img2">';
	                    echo rasm_img_tag( array(
		                    'url'   => esc_url( $settings['image2']['url']  ),
		                ));
	                echo '</div>';
	            }
	            if(!empty($settings['image3']['url'])){
	                echo '<div class="img3">';
	                    echo rasm_img_tag( array(
		                    'url'   => esc_url( $settings['image3']['url']  ),
		                ));
	                echo '</div>';
	            }
            echo '</div>';
        }elseif( $settings['iamge_style'] == '2' ){
        	echo '<div class="choose-image">';
        		if(!empty($settings['image1']['url'])){
	                echo '<div class="img1  wow fadeInRight">';
	                    echo rasm_img_tag( array(
		                    'url'   => esc_url( $settings['image1']['url']  ),
		                ));
	                echo '</div>';
	            }
	            if(!empty($settings['image2']['url'])){
	                echo '<div class="img2 movingX">';
	                    echo rasm_img_tag( array(
		                    'url'   => esc_url( $settings['image2']['url']  ),
		                ));
	                echo '</div>';
	            }
            echo '</div>';
        }elseif( $settings['iamge_style'] == '3' ){
        	echo '<div class="img-box4">';
        		if(!empty($settings['image1']['url'])){
	                echo '<div class="img4 wow fadeInUp">';
	                	echo rasm_img_tag( array(
		                    'url'   => esc_url( $settings['image1']['url']  ),
		                    'class' => 'tilt-active',
		                ));
	                echo '</div>';
	            }
	            if(!empty($settings['image2']['url'])){
	                echo '<div class="img5 wow fadeInRight">';
	                    echo rasm_img_tag( array(
		                    'url'   => esc_url( $settings['image2']['url']  ),
		                    'class' => 'tilt-active',
		                ));
	                echo '</div>';
	            }
	            if(!empty($settings['image3']['url'])){
	                echo '<div class="about-shape">';
	                    echo rasm_img_tag( array(
		                    'url'   => esc_url( $settings['image3']['url']  ),
		                ));
	                echo '</div>';
	            }
                echo '<div class="about-company-since-wrap">';
                	if(!empty($settings['image4']['url'])){
	                    echo '<div class="about-icon">';
	                        echo rasm_img_tag( array(
			                    'url'   => esc_url( $settings['image4']['url']  ),
			                ));
	                    echo '</div>';
	                }
	                if(!empty( $settings['curve_text'] )){
	                    echo '<div class="about-tag">';
	                        echo '<span class="about-anime">'.esc_html( $settings['curve_text'] ).'</span>';
	                    echo '</div>';
	                }

                echo '</div>';
            echo '</div>';
        }elseif( $settings['iamge_style'] == '4' ){
        	echo '<div class="img-box5">';
        		if(!empty($settings['image1']['url'])){
		            echo '<div class="img1 wow fadeInLeft">';
		                echo rasm_img_tag( array(
		                    'url'   => esc_url( $settings['image1']['url']  ),
		                    'class' => 'tilt-active',
		                ));
		            echo '</div>';
		        }
		        if(!empty($settings['image2']['url'])){
		            echo '<div class="img2 wow fadeInUp">';
		                echo rasm_img_tag( array(
		                    'url'   => esc_url( $settings['image2']['url']  ),
		                    'class' => 'tilt-active',
		                ));
		            echo '</div>';
		        }
		        if(!empty($settings['image3']['url'])){
		            echo '<div class="img3 movingX">';
		                echo rasm_img_tag( array(
		                    'url'   => esc_url( $settings['image3']['url']  ),
		                ));
		            echo '</div>';
		        }
	        echo '</div>';
        }elseif( $settings['iamge_style'] == '5' ){
        	echo '<div class="choose-slide-image">';
        		if(!empty($settings['image1']['url'])){
	                echo '<div class="img background-img" data-bg-src="'.esc_url( $settings['image1']['url']  ).'"></div>';
	            }
	            if(!empty($settings['image2']['url'])){
	                echo '<div class="img foreground-img" data-bg-src="'.esc_url( $settings['image2']['url']  ).'"></div>';
	            }
                echo '<input type="range" min="1" max="100" value="50" class="slider" name="slider" id="slider">';
                echo '<div class="slider-button"></div>';
            echo '</div>';
        }elseif( $settings['iamge_style'] == '6' ){
        	echo '<div class="img-box7 wow fadeInLeft">';
        		if(!empty($settings['image1']['url'])){
	                echo '<div class="img1">';
	                    echo rasm_img_tag( array(
		                    'url'   => esc_url( $settings['image1']['url']  ),
		                    'class' => 'tilt-active',
		                ));
	                echo '</div>';
	            }
	            if(!empty($settings['image2']['url'])){
	                echo '<div class="img2">';
	                    echo rasm_img_tag( array(
		                    'url'   => esc_url( $settings['image2']['url']  ),
		                    'class' => 'tilt-active',
		                ));
	                echo '</div>';
	            }
	            if(!empty($settings['image3']['url'])){
	                echo '<div class="about-company-since-wrap">';
	                    echo '<div class="about-icon">';
	                        echo rasm_img_tag( array(
			                    'url'   => esc_url( $settings['image3']['url']  ),
			                ));
	                    echo '</div>';
	                    if(!empty( $settings['curve_text'] )){
		                    echo '<div class="about-tag">';
		                        echo '<span class="about-anime">'.esc_html( $settings['curve_text'] ).'</span>';
		                    echo '</div>';
		                }
	                echo '</div>';
	            }
            echo '</div>';
        }elseif( $settings['iamge_style'] == '7' ){
        	echo '<div class="choose-slide-image style3">';
        		if(!empty($settings['image1']['url'])){
	                echo '<div class="img background-img" data-bg-src="'.esc_url( $settings['image1']['url']  ).'">';
	                echo '</div>';
	            }
	            if(!empty($settings['image2']['url'])){
	                echo '<div class="img foreground-img" data-bg-src="'.esc_url( $settings['image2']['url']  ).'">';
	                echo '</div>';
	            }
                echo '<input type="range" min="1" max="100" value="50" class="slider" name="slider" id="slider">';
                echo '<div class="slider-button"></div>';
            echo '</div>';
        }elseif( $settings['iamge_style'] == '8' ){
        	echo '<div class="img-box8">';
        		if(!empty($settings['image1']['url'])){
	                echo '<div class="img1">';
	                    echo '<img class="tilt-active" src="'.esc_url( $settings['image1']['url']  ).'" alt="About">';
	                echo '</div>';
	            }
                echo '<div class="counter-content style6">';
                    echo '<div class="th-counterup wow fadeInUp">';
                        echo '<div class="inner">';
                        	if(!empty($settings['image2']['url'])){
	                            echo '<div class="th-icon">';
	                                echo '<img src="'.esc_url( $settings['image2']['url']  ).'" alt="">';
	                            echo '</div>';
	                            if(!empty($settings['counter'])){
		                            echo '<div class="content">';

		                            	echo wp_kses_post( $settings['counter'] );

		                            echo '</div>';
		                        }
	                        }
                        echo '</div>';
                    echo '</div>';
                echo '</div>';
            echo '</div>';
        }elseif( $settings['iamge_style'] == '9' ){
        	echo '<div class="testimonial-slide-image">';
        		if(!empty($settings['image1']['url'])){
	                echo '<div class="img background-img" data-bg-src="'.esc_url( $settings['image1']['url']  ).'">';
	                echo '</div>';
	            }
	            if(!empty($settings['image2']['url'])){
	                echo '<div class="img foreground-img" data-bg-src="'.esc_url( $settings['image2']['url']  ).'">';
	                echo '</div>';
	            }
                echo '<input type="range" min="1" max="100" value="50" class="slider" name="slider" id="slider">';
                echo '<div class="slider-button"></div>';
            echo '</div>';
        }elseif( $settings['iamge_style'] == '10' ){
        	echo '<div class="img-box8 pe-xl-2">';
        		if(!empty($settings['image1']['url'])){
	                echo '<div class="img1">';
	                    echo '<img class="tilt-active" src="'.esc_url( $settings['image1']['url']  ).'" alt="About">';
	                echo '</div>';
	            }
	            if(!empty($settings['image2']['url'])){
	                echo '<div class="img2 dance">';
	                    echo '<img src="'.esc_url( $settings['image2']['url']  ).'" alt="About">';
	                echo '</div>';
	            }
            echo '</div>';
        }else{
        	echo '<div class="about-image pe-xl-5 me-xl-3">';
        		if(!empty($settings['image1']['url'])){
	                echo '<div class="img1  wow fadeInLeft">';
	                    echo '<img src="'.esc_url( $settings['image1']['url']  ).'" alt="About">';
	                echo '</div>';
	            }
	            if(!empty($settings['image2']['url'])){
	                echo '<div class="img2 jump">';
	                    echo '<img src="'.esc_url( $settings['image2']['url']  ).'" alt="image">';
	                echo '</div>';
	            }
            echo '</div>';
        }
	}
}

