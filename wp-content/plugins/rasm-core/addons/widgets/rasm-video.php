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
 * Video Widget .
 *
 */
class rasm_Video extends Widget_Base {

	public function get_name() {
		return 'rasmvideo';
	}
	public function get_title() {
		return __( 'Video Box', 'rasm' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'rasm' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'video_section',
			[
				'label' 	=> __( 'video Box', 'rasm' ),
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
				],
			]
		); 
		$this->add_control(
			'video_link',
			[
				'label' 		=> esc_html__( 'Video URL', 'rasm' ),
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
		$this->add_control(
            'bg',
            [
                'label'     => __( 'Background Image', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
				'condition'	=> [
					'layout_style' => ['2','3','4','5']
				]
            ]
        );

		$this->end_controls_section();

      


	}

	protected function render() {

        $settings = $this->get_settings_for_display();

        if( $settings['layout_style'] == '1' ){
	        echo '<div class="appointment-video">';
	            echo '<a href="'.esc_url( $settings['video_link']['url']).'" class="video-play-btn play-btn popup-video"><i class="fa-sharp fa-solid fa-play"></i></a>';
	        echo '</div>';
	    }elseif( $settings['layout_style'] == '2' ){
	    	if( !empty( $settings['bg']['url'] ) ){
		    	echo '<div class="video-box4" data-bg-src="'.esc_url( $settings['bg']['url']  ).'">';
		            echo '<img src="'.esc_url( $settings['bg']['url']  ).'" alt="video">';
		            echo '<a href="'.esc_url( $settings['video_link']['url']).'" class="play-btn popup-video"><i class="fa-sharp fa-solid fa-play"></i></a>';
		        echo '</div>';
		    }
	    }elseif( $settings['layout_style'] == '3' ){
	    	echo '<div class="video-box5" data-bg-src="'.esc_url( $settings['bg']['url']  ).'">';
                echo '<img src="'.esc_url( $settings['bg']['url']  ).'" alt="video">';
                echo '<a href="'.esc_url( $settings['video_link']['url']).'" class="play-btn popup-video"><i class="fa-sharp fa-solid fa-play"></i></a>';
            echo '</div>';
	    }elseif( $settings['layout_style'] == '4' ){
	    	echo '<div class="video-box3">';
                echo '<img src="'.esc_url( $settings['bg']['url']  ).'" alt="video">';
                echo '<a href="'.esc_url( $settings['video_link']['url']).'" class="play-btn popup-video"><i class="fa-sharp fa-solid fa-play"></i></a>';
            echo '</div>';
	    }else{
	    	echo '<div class="video-area-4 overflow-hidden space" data-bg-src="'.esc_url( $settings['bg']['url']  ).'">';
		        echo '<div class="container">';
		            echo '<div class="video-content-box style4 text-center">';
		                echo '<a href="'.esc_url( $settings['video_link']['url']).'" class=" play-btn popup-video"><i class="fa-sharp fa-solid fa-play"></i></a>';
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
	    }

	}

}