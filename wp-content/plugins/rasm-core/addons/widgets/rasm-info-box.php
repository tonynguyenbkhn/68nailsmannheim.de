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
 * Info Box Widget .
 *
 */
class rasm_Info_Box extends Widget_Base {

	public function get_name() {
		return 'rasminfobox';
	}
	public function get_title() {
		return __( 'Info Box', 'rasm' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'rasm' ];
	}

	protected function register_controls() {

		 $this->start_controls_section(
			'section_title_section',
			[
				'label'		 	=> __( 'Info Box', 'rasm' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
				
			]
        );

		$this->add_control(
			'layout_style',
			[
				'label' 		=> __( 'Layout Style', 'rasm' ),
				'type' 			=> Controls_Manager::SELECT,
				'default' 		=> '1',
				'options' 		=> [
					'1'  		=> __( 'Style One', 'rasm' ),											
					'2'  		=> __( 'Style Two', 'rasm' ),											
				],
			]
		);

		$this->add_control(
			'image',
			[
				'label' 		=> __( 'Choose Image', 'rasm' ),
				'type' 			=> Controls_Manager::MEDIA,
				'dynamic' 		=> [
					'active' 		=> true,
				],
				// 'condition'	=> [
				// 	'layout_style' => ['1']
				// ]	
			]
		);  

		$this->add_control(
			'title',
            [
				'label'         => __( 'Title', 'rasm' ),
				'type'          => Controls_Manager::TEXTAREA,
				'default'       => __( 'Title' , 'rasm' ),
				'label_block'   => true,
				'rows' 		=> 3,
				'condition'	=> [
					'layout_style' => ['2']
				]	
			]
		);

		$this->add_control(
			'features',
			[
				'label' 	=> __( 'Features', 'rasm' ),
                'type' 		=> Controls_Manager::WYSIWYG,
                'default'  	=> __( '', 'rasm' )
			]
        );

        $this->end_controls_section();


        //---------------------------------------
			//Style Section Start
		//---------------------------------------
		

	}

	protected function render() {

        $settings = $this->get_settings_for_display();
    ?>

        <?php if( $settings['layout_style'] == '2' ): ?>
			<div class="advantage-list_wrapper">
				<div class="advantage-img">
					<?php echo rasm_img_tag( array(
						'url'   => esc_url( $settings['image']['url'] ),
					)); ?>
				</div>
				<div class="checklist">
					<p class="advan-list-title"><?php echo wp_kses_post($settings['title']); ?></p>
					<?php echo wp_kses_post($settings['features']); ?>
				</div>
			</div>
   
    	<?php else: ?>
			<div class="journey-wrap style2">
				<div class="journey-image">
				<?php echo rasm_img_tag( array(
					'url'   => esc_url( $settings['image']['url'] ),
				)); ?>
				</div>
				<div class="checklist">
					<?php echo wp_kses_post($settings['features']); ?>
				</div>
			</div>

	<?php  endif;

	}

}