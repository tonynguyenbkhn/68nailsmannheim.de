<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Repeater;
use \Elementor\Utils;
use \Elementor\Group_Control_Border;
/**
 *
 * Banner Widget.
 *
 */
class rasm_Banner extends Widget_Base {

	public function get_name() {
		return 'rasmbanner';
	}
	public function get_title() {
		return __( 'Banner', 'rasm' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'rasm_header_elements' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'banner_section',
			[
				'label' 	=> __( 'Banner', 'rasm' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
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
					'2' 		=> __( 'Style Two', 'rasm' ),
					'3' 		=> __( 'Style Three', 'rasm' ),
					'4' 		=> __( 'Style Four', 'rasm' ),
					'5' 		=> __( 'Style Five', 'rasm' ),
					'6' 		=> __( 'Style Six', 'rasm' ),
					'7' 		=> __( 'Style Seven', 'rasm' ),
					'8' 		=> __( 'Style Eight', 'rasm' ),
					'9' 		=> __( 'Style Nine', 'rasm' ),
					'10' 		=> __( 'Style Ten', 'rasm' ),
					'11' 		=> __( 'Style Eleven', 'rasm' ),
				],
			]
		);

	
        $repeater = new Repeater();

        $repeater->add_control(
            'banner_img',
            [
                'label'     => __( 'Banner Image', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
				'default' 		=> [
					'url' 		=> Utils::get_placeholder_image_src(),
				],
            ]
        );

        $repeater->add_control(
            'subtitle_img',
            [
                'label'     => __( 'Sub Title Image', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
            ]
        );

        $repeater->add_control(
			'banner_title', [
				'label' 		=> __( 'Title', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 2,
				'default' 		=> __( 'Title here' , 'rasm' ),
				'label_block' 	=> true,
			]
        );
        $repeater->add_control(
			'banner_subtitle', [
				'label' 		=> __( 'Sub Title', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 2,
				'default' 		=> __( 'Subtitle here' , 'rasm' ),
				'label_block' 	=> true,
				'separator' => 'before',
			]
        );
        $repeater->add_control(
			'banner_desc', [
				'label' 		=> __( 'Description', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 2,
				'default' 		=> __( 'Description here' , 'rasm' ),
				'label_block' 	=> true,
				'separator' => 'before',
			]
        );


        $repeater->add_control(
			'button_text',
			[
				'label' 	=> esc_html__( 'Button Text', 'rasm' ),
                'type' 		=> Controls_Manager::TEXT,
                'default'  	=> esc_html__( 'Apply Now', 'rasm' ),
				'label_block' => true,
				'separator' => 'before'
			]
        );

        $repeater->add_control(
			'button_link',
			[
				'label' 		=> esc_html__( 'Button Link', 'rasm' ),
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
			'button_text2',
			[
				'label' 	=> esc_html__( 'Button Text 2', 'rasm' ),
                'type' 		=> Controls_Manager::TEXT,
                'default'  	=> esc_html__( 'Apply Now', 'rasm' ),
				'label_block' => true,
				'separator' => 'before'
			]
        );

        $repeater->add_control(
			'button_link2',
			[
				'label' 		=> esc_html__( 'Button Link 2', 'rasm' ),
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
			'banner_slides',
			[
				'label' 		=> __( 'Banners', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'banner_subtitle' 	=> __( 'Best Spa Massages Parlor', 'rasm' ),
						'banner_title' 		=> __( 'Elevate Your Body And Mind With Our Spa Massages', 'rasm' ),
					],
				],		
				'condition'	=> [
					'layout_style' => ['1','6','10','11']
				]			
			]
		);

		//--------------------------------style 2--------------------------------//

		$repeater = new Repeater();

        $repeater->add_control(
            'banner_img',
            [
                'label'     => __( 'Banner Image', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
				'default' 		=> [
					'url' 		=> Utils::get_placeholder_image_src(),
				],
            ]
        );
        $repeater->add_control(
            'banner_img2',
            [
                'label'     => __( 'Banner Image 2', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
				'default' 		=> [
					'url' 		=> Utils::get_placeholder_image_src(),
				],
            ]
        );
        $repeater->add_control(
            'banner_img3',
            [
                'label'     => __( 'Banner Image 3', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
				'default' 		=> [
					'url' 		=> Utils::get_placeholder_image_src(),
				],
            ]
        );

        $repeater->add_control(
            'subtitle_img',
            [
                'label'     => __( 'Sub Title Image', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
            ]
        );
        $repeater->add_control(
            'title_img',
            [
                'label'     => __( 'Title Image', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
            ]
        );

        $repeater->add_control(
			'banner_title', [
				'label' 		=> __( 'Title', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 2,
				'default' 		=> __( 'Title here' , 'rasm' ),
				'label_block' 	=> true,
			]
        );
        $repeater->add_control(
			'banner_subtitle', [
				'label' 		=> __( 'Sub Title 1', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 2,
				'default' 		=> __( 'Subtitle here' , 'rasm' ),
				'label_block' 	=> true,
				'separator' => 'before',
			]
        );
         $repeater->add_control(
			'banner_subtitle2', [
				'label' 		=> __( 'Sub Title 2', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 2,
				'default' 		=> __( 'Subtitle here' , 'rasm' ),
				'label_block' 	=> true,
				'separator' => 'before',
			]
        );


        $repeater->add_control(
			'button_text',
			[
				'label' 	=> esc_html__( 'Button Text', 'rasm' ),
                'type' 		=> Controls_Manager::TEXT,
                'default'  	=> esc_html__( 'Apply Now', 'rasm' ),
				'label_block' => true,
				'separator' => 'before'
			]
        );

        $repeater->add_control(
			'button_link',
			[
				'label' 		=> esc_html__( 'Button Link', 'rasm' ),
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
			'banner_slides2',
			[
				'label' 		=> __( 'Banners', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'banner_subtitle' 	=> __( 'Best Spa Massages Parlor', 'rasm' ),
						'banner_title' 		=> __( 'Elevate Your Body And Mind With Our Spa Massages', 'rasm' ),
					],
				],		
				'condition'	=> [
					'layout_style' => ['2','4']
				]			
			]
		);

		//----------------------------------------style 3----------------------------------------//

		$repeater = new Repeater();

        $repeater->add_control(
            'banner_img',
            [
                'label'     => __( 'Banner Image', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
				'default' 		=> [
					'url' 		=> Utils::get_placeholder_image_src(),
				],
            ]
        );

        $repeater->add_control(
            'subtitle_img',
            [
                'label'     => __( 'Sub Title Image', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
            ]
        );

        $repeater->add_control(
			'banner_title', [
				'label' 		=> __( 'Title', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 2,
				'default' 		=> __( 'Title here' , 'rasm' ),
				'label_block' 	=> true,
			]
        );
        $repeater->add_control(
			'banner_subtitle', [
				'label' 		=> __( 'Sub Title', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 2,
				'default' 		=> __( 'Subtitle here' , 'rasm' ),
				'label_block' 	=> true,
				'separator' => 'before',
			]
        );
        $repeater->add_control(
			'banner_subtitle2', [
				'label' 		=> __( 'Sub Title 2', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 2,
				'default' 		=> __( 'Subtitle here' , 'rasm' ),
				'label_block' 	=> true,
				'separator' => 'before',
			]
        );
        $repeater->add_control(
			'banner_desc', [
				'label' 		=> __( 'Description', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 2,
				'default' 		=> __( 'Subtitle here' , 'rasm' ),
				'label_block' 	=> true,
				'separator' => 'before',
			]
        );


        $repeater->add_control(
			'button_text',
			[
				'label' 	=> esc_html__( 'Button Text', 'rasm' ),
                'type' 		=> Controls_Manager::TEXT,
                'default'  	=> esc_html__( 'Apply Now', 'rasm' ),
				'label_block' => true,
				'separator' => 'before'
			]
        );

        $repeater->add_control(
			'button_link',
			[
				'label' 		=> esc_html__( 'Button Link', 'rasm' ),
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
			'button_text2',
			[
				'label' 	=> esc_html__( 'Button Text 2', 'rasm' ),
                'type' 		=> Controls_Manager::TEXT,
                'default'  	=> esc_html__( 'Apply Now', 'rasm' ),
				'label_block' => true,
				'separator' => 'before'
			]
        );

        $repeater->add_control(
			'button_link2',
			[
				'label' 		=> esc_html__( 'Button Link 2', 'rasm' ),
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
			'banner_slides3',
			[
				'label' 		=> __( 'Banners', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'banner_subtitle' 	=> __( 'Best Spa Massages Parlor', 'rasm' ),
						'banner_title' 		=> __( 'Elevate Your Body And Mind With Our Spa Massages', 'rasm' ),
					],
				],		
				'condition'	=> [
					'layout_style' => ['3','7','8','9']
				]			
			]
		);

		//----------------------------------------style 4----------------------------------------//

		$repeater = new Repeater();

        $repeater->add_control(
            'banner_img',
            [
                'label'     => __( 'Banner Image', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
				'default' 		=> [
					'url' 		=> Utils::get_placeholder_image_src(),
				],
            ]
        );
        $repeater->add_control(
            'banner_img2',
            [
                'label'     => __( 'Banner Image 2', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
				'default' 		=> [
					'url' 		=> Utils::get_placeholder_image_src(),
				],
            ]
        );

        $repeater->add_control(
            'subtitle_img',
            [
                'label'     => __( 'Sub Title Image', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
            ]
        );

        $repeater->add_control(
			'banner_title', [
				'label' 		=> __( 'Title', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 2,
				'default' 		=> __( 'Title here' , 'rasm' ),
				'label_block' 	=> true,
			]
        );
        $repeater->add_control(
			'banner_subtitle', [
				'label' 		=> __( 'Sub Title', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 2,
				'default' 		=> __( 'Subtitle here' , 'rasm' ),
				'label_block' 	=> true,
				'separator' => 'before',
			]
        );
        

        $repeater->add_control(
			'button_text',
			[
				'label' 	=> esc_html__( 'Button Text', 'rasm' ),
                'type' 		=> Controls_Manager::TEXT,
                'default'  	=> esc_html__( 'Apply Now', 'rasm' ),
				'label_block' => true,
				'separator' => 'before'
			]
        );

        $repeater->add_control(
			'button_link',
			[
				'label' 		=> esc_html__( 'Button Link', 'rasm' ),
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
			'button_text2',
			[
				'label' 	=> esc_html__( 'Button Text 2', 'rasm' ),
                'type' 		=> Controls_Manager::TEXT,
                'default'  	=> esc_html__( 'Apply Now', 'rasm' ),
				'label_block' => true,
				'separator' => 'before'
			]
        );

        $repeater->add_control(
			'button_link2',
			[
				'label' 		=> esc_html__( 'Button Link 2', 'rasm' ),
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
			'banner_slides5',
			[
				'label' 		=> __( 'Banners', 'rasm' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'banner_subtitle' 	=> __( 'Best Spa Massages Parlor', 'rasm' ),
						'banner_title' 		=> __( 'Elevate Your Body And Mind With Our Spa Massages', 'rasm' ),
					],
				],		
				'condition'	=> [
					'layout_style' => ['5']
				]			
			]
		);
		$this->add_control(
			'offer', [
				'label' 		=> __( 'Offer', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 2,
				'default' 		=> __( 'OFF<span class="offer-text">50% </span>' , 'rasm' ),
				'label_block' 	=> true,
				'separator' => 'before',
				'condition'	=> [
					'layout_style' => ['9']
				]
			]
        );
        $this->add_control(
			'offer_text', [
				'label' 		=> __( 'Offer Text', 'rasm' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'rows' 			=> 2,
				'default' 		=> __( 'On Your First Booking' , 'rasm' ),
				'label_block' 	=> true,
				'separator' => 'before',
				'condition'	=> [
					'layout_style' => ['9']
				]
			]
        );

		$this->add_control(
            'bg',
            [
                'label'     => __( 'Background', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
				'condition'	=> [
					'layout_style' => ['1', '2','3','4','5','6']
				]
            ]
        );

		
		$this->add_control(
            'shape',
            [
                'label'     => __( 'Shape', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
				'condition'	=> [
					'layout_style' => ['1', '2','4','5','6','8','9','10','11']
				]	
            ]
        );

		$this->add_control(
            'shape2',
            [
                'label'     => __( 'Shape 2', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
				'condition'	=> [
					'layout_style' => ['1', '2','4','5','6','8','9','10','11']
				]	
            ]
        );

		$this->add_control(
            'shape3',
            [
                'label'     => __( 'Shape 3', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
				'condition'	=> [
					'layout_style' => ['1','4','5','6','8','9','11']
				]	
            ]
        );
        $this->add_control(
            'shape4',
            [
                'label'     => __( 'Shape 4', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
				'condition'	=> [
					'layout_style' => ['1','4','5','6','8','9','11']
				]	
            ]
        );
        $this->add_control(
            'shape5',
            [
                'label'     => __( 'Shape 5', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
				'condition'	=> [
					'layout_style' => ['4','5','6','11']
				]	
            ]
        );
        $this->add_control(
            'shape6',
            [
                'label'     => __( 'Shape 6', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
				'condition'	=> [
					'layout_style' => ['4','5','6','11']
				]	
            ]
        );
        $this->add_control(
            'shape7',
            [
                'label'     => __( 'Shape 7', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
				'condition'	=> [
					'layout_style' => ['4']
				]	
            ]
        );
        $this->add_control(
            'shape8',
            [
                'label'     => __( 'Shape 8', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
				'condition'	=> [
					'layout_style' => ['4']
				]	
            ]
        );
        $this->add_control(
            'shape9',
            [
                'label'     => __( 'Shape 9', 'rasm' ),
                'type'      => Controls_Manager::MEDIA,
                'dynamic' 		=> [
					'active' 		=> true,
				],
				'condition'	=> [
					'layout_style' => ['4','8']
				]	
            ]
        );
        $this->add_control(
			'vdo_url',
			[
				'label'     => __( 'Video Url', 'rasm' ),
				'type'      => Controls_Manager::TEXTAREA,
				'rows' 		=> 2,
				'default' 	=> __( '#', 'rasm' ),
				'condition'	=> [
					'layout_style' => ['8','11']
				]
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
				'condition'	=> [
					'layout_style' => ['8','11']
				]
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
					'label' => esc_html__( 'Sub Title', 'rasm' ),	
				]
			);

			$this->add_control(
				'first_tab_color',
				[
					'label' 		=> __( 'Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .hero-title'	=> 'color: {{VALUE}}!important;',
					],
				]
			);

			$this->add_group_control(
			Group_Control_Typography::get_type(),
					[
					'name' 			=> 'first_tab_typography',
						'label' 		=> __( 'Typography', 'rasm' ),
						'selector' 	=> '{{WRAPPER}} .hero-title',
				]
			);

			$this->add_responsive_control(
				'first_tab_margin',
				[
					'label' 		=> __( 'Margin', 'rasm' ),
					'type' 			=> Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em' ],
					'selectors' 	=> [
						'{{WRAPPER}} .hero-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
						'{{WRAPPER}} .hero-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
						'{{WRAPPER}} .sub-title'	=> 'color: {{VALUE}}!important;',
					],
				]
			);

			$this->add_group_control(
			Group_Control_Typography::get_type(),
					[
					'name' 			=> 'sec_tab_typography',
						'label' 		=> __( 'Typography', 'rasm' ),
						'selector' 	=> '{{WRAPPER}} .sub-title',
				]
			);

			$this->add_responsive_control(
				'sec_tab_margin',
				[
					'label' 		=> __( 'Margin', 'rasm' ),
					'type' 			=> Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em' ],
					'selectors' 	=> [
						'{{WRAPPER}} .sub-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
						'{{WRAPPER}} .sub-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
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
				'selector' 	=> '{{WRAPPER}} .th-btn',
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
						'{{WRAPPER}} .th-btn' => 'color: {{VALUE}}',
					],
				]
			);

			$this->add_control(
				'button_bg',
				[
					'label' 		=> __( 'Background Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th-btn' => 'background-color:{{VALUE}}',
					],
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Border::get_type(),
				[
					'name' => 'border',
					'selector' => '{{WRAPPER}} .th-btn',
				]
			);

			$this->end_controls_tab();

			//--------------------secound--------------------//
			$this->start_controls_tab(
				'hover_style_tab',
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
						'{{WRAPPER}} .th-btn:hover' => 'color: {{VALUE}}',
					],
				]
			);

			$this->add_control(
				'button_h_bg',
				[
					'label' 		=> __( 'Background Hover Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th-btn:before, {{WRAPPER}} .th-btn:after' => 'background-color:{{VALUE}} !important',
					],
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Border::get_type(),
				[
					'name' => 'border2',
					'selector' => '{{WRAPPER}} .th-btn:hover',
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
					'{{WRAPPER}} .th-btn' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .th-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .th-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);

		$this->end_controls_section();



    }

	protected function render() {

    	$settings = $this->get_settings_for_display();

		if( $settings['layout_style'] == '1' ){

			echo '<div class="th-hero-wrapper hero-1" id="hero" data-bg-src="'. esc_url($settings['bg']['url']).'">';
		        echo '<div class="hero-slider-1 th-carousel" data-fade="true" data-slide-show="1" data-md-slide-show="1" data-arrows="true" data-xl-arrows="true" data-ml-arrows="true" data-lg-arrows="true">';

		           foreach( $settings['banner_slides'] as $data ) { 
			            echo '<div class="th-hero-slide">';
			                echo '<div class="container">';
			                    echo '<div class="row align-items-end">';
			                        echo '<div class="col-lg-6 col-xl-7">';
			                            echo '<div class="hero-style1">';
			                            	if( !empty( $data['banner_title'] ) ){
			                            		$arrow_img = $data['subtitle_img']['url'] ? $data['subtitle_img']['url'] : '#';
				                                echo '<span class="sub-title" data-ani="slideinleft" data-ani-delay="0.1s"><img src="'.esc_url( $arrow_img ).'" alt="'.esc_html__('shape', 'rasm').'">'.esc_html( $data['banner_title'] ).'</span>';
				                            }
				                            if( !empty( $data['banner_subtitle'] ) ){
				                                echo '<h1 class="hero-title" data-ani="slideinleft" data-ani-delay="0.3s">'.esc_html( $data['banner_subtitle'] ).' </h1>';
				                            }
				                            if(!empty($data['button_text'])){
				                                echo '<div class="btn-group  justify-content-center justify-content-lg-start" data-ani="slideinleft" data-ani-delay="0.4s"><a href="'.esc_url( $data['button_link']['url'] ).'" class="th-btn">'.esc_html( $data['button_text'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
				                                echo '</div>';
				                            }

			                            echo '</div>';
			                        echo '</div>';
			                        if( !empty( $data['banner_img']['url'] ) ){
				                        echo '<div class="col-lg-6 col-xl-5">';
				                            echo '<div class="th-hero-img" data-ani="slideinright" data-ani-delay="0.5s">';
				                                echo rasm_img_tag( array(
													'url'   => esc_url( $data['banner_img']['url']  ),
												));
				                                echo '<div class="th-hero-shape" data-ani="slideinright" data-ani-delay="0.4s"></div>';
                                				echo '<div class="th-hero-shape2" data-ani="slideinright" data-ani-delay="0.7s"></div>';
				                            echo '</div>';
				                        echo '</div>';
				                    }
			                    echo '</div>';
			                echo '</div>';
			            echo '</div>';
			        }

		            
		        echo '</div>';
		        if( !empty( $settings['shape']['url'] ) ){
			        echo '<div class="shape-mockup movingX d-none d-xl-block" data-top="12%" data-left="2%">';
				        echo rasm_img_tag( array(
							'url'   => esc_url( $settings['shape']['url']  ),
						));
			        echo '</div>';
			    }
			    if( !empty( $settings['shape2']['url'] ) ){
			        echo '<div class="shape-mockup shape2 jump" data-bottom="10%" data-left="0%">';
				        echo rasm_img_tag( array(
							'url'   => esc_url( $settings['shape2']['url']  ),
						));
			        echo '</div>';
			    }
			    if( !empty( $settings['shape3']['url'] ) ){
			        echo '<div class="shape-mockup hero_wrap d-none d-xl-block spin" data-top="3%" data-right="38%">';
				        echo rasm_img_tag( array(
							'url'   => esc_url( $settings['shape3']['url']  ),
						));
			        echo '</div>';
			    }
			    if( !empty( $settings['shape4']['url'] ) ){
				    echo '<div class="hero_flower bg-repeat movingX" data-bg-src="'.esc_url( $settings['shape4']['url']  ).'"></div>';
				}
		    echo '</div>';
		}elseif( $settings['layout_style'] == '2' ){
			echo '<div class="th-hero-wrapper hero-2" id="hero" data-bg-src="'. esc_url($settings['bg']['url']).'">';
		        echo '<div class="hero-slider-2 th-carousel" data-fade="true" data-slide-show="1" data-md-slide-show="1" data-arrows="true" data-xl-arrows="true" data-ml-arrows="true" data-lg-arrows="true">';

		        	foreach( $settings['banner_slides2'] as $data ) { 
			            echo '<div class="th-hero-slide">';
			                echo '<div class="container">';
			                    echo '<div class="row align-items-end">';
			                        echo '<div class="col-lg-7">';
			                            echo '<div class="hero-style2">';
			                            	if( !empty( $data['banner_title'] ) ){
			                            		$arrow_img = $data['subtitle_img']['url'] ? $data['subtitle_img']['url'] : '#';
				                                echo '<span class="sub-title" data-ani="slideindown" data-ani-delay="0.1s"><img src="'.esc_url( $arrow_img ).'" alt="'.esc_html__('shape', 'rasm').'">'.esc_html( $data['banner_title'] ).'</span>';
				                            }
				                            if( !empty( $data['banner_subtitle'] ) ){
				                                echo '<h1 class="hero-title mb-0" data-ani="slideinleft" data-ani-delay="0.2s">'.esc_html( $data['banner_subtitle'] ).'</h1>';
				                            }
				                            if( !empty( $data['title_img']['url'] ) ){
				                                echo '<span class="hero-img" data-ani="slideinup" data-ani-delay="0.3s"><img src="'.esc_url( $data['title_img']['url'] ).'" alt=""></span>';
				                            }
				                            if( !empty( $data['banner_subtitle2'] ) ){
				                                echo '<h1 class="hero-title style2" data-ani="slideinleft" data-ani-delay="0.4s">'.esc_html( $data['banner_subtitle2'] ).'</h1>';
				                            }
				                            if(!empty($data['button_text'])){
				                                echo '<div class="btn-group  justify-content-center justify-content-lg-start" data-ani="slideinup" data-ani-delay="0.3s"><a href="'.esc_url( $data['button_link']['url'] ).'" class="th-btn">'.esc_html( $data['button_text'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a></div>';
				                            }
			                            echo '</div>';
			                        echo '</div>';
			                        echo '<div class="col-lg-5">';
			                            echo '<div class="th-hero-img" data-ani="slideinright" data-ani-delay="0.1s">';
			                            	if( !empty( $data['banner_img']['url'] ) ){
				                                echo rasm_img_tag( array(
													'url'   => esc_url( $data['banner_img']['url']  ),
												));
				                            }
			                                echo '<div class="hero-shape" data-ani="slideinup" data-ani-delay="0.3s"></div>';
			                                if( !empty( $data['banner_img2']['url'] ) ){
				                                echo '<div class="hero-shape_1" data-ani="slideinup" data-ani-delay="0.4s"><div class="" data-ani="slideinup" data-ani-delay="0.6s"><img src="'.esc_url( $data['banner_img2']['url']  ).'" alt=""></div></div>';
				                            }
				                            if( !empty( $data['banner_img3']['url'] ) ){
				                                echo '<div class="hero-shape_2" data-ani="slideinup" data-ani-delay="0.9s"><img src="'.esc_url( $data['banner_img3']['url']  ).'" alt=""></div>';
				                            }

			                            echo '</div>';
			                        echo '</div>';
			                    echo '</div>';
			                echo '</div>';
			            echo '</div>';
			        }
		        echo '</div>';
		        if( !empty( $settings['shape']['url'] ) ){
			        echo '<div class="shape-mockup shape2 d-none d-xl-block" data-bottom="0%" data-left="0%"><img src="'.esc_url( $settings['shape']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape2']['url'] ) ){
			        echo '<div class="shape-mockup shape3 d-none d-xxl-block" data-top="4%" data-left="0%"><img src="'.esc_url( $settings['shape2']['url']  ).'" alt="shape"></div>';
			    }
		        echo '<div class="hero-indicator-wrapp">';
		            echo '<div class="hero-indicator" data-asnavfor=".hero-slider-2">';
		            	$i = 0;
		            	foreach( $settings['banner_slides2'] as $data ) { 
		            		$i++;

		            		$active_class = $i == 1 ? 'active' : '';
			                echo '<a class="indicatior-btn '.esc_attr( $active_class ).'"><img src="'.esc_url( $data['banner_img']['url']  ).'" alt="img"></a>';
			            }
		            echo '</div>';
		        echo '</div>';
		    echo '</div>';
		}elseif( $settings['layout_style'] == '3' ){
			echo '<div class="th-hero-wrapper hero-3" id="hero">';
		        echo '<div class="hero-slider-3 th-carousel" data-fade="true" data-slide-show="1" data-md-slide-show="1" data-arrows="true" data-xl-arrows="true" data-ml-arrows="true" data-lg-arrows="true">';

		            foreach( $settings['banner_slides3'] as $data ) { 
			            echo '<div class="th-hero-slide">';
			            	if( !empty( $data['banner_img']['url'] ) ){
				                echo '<div class="th-hero-bg zoom" data-bg-src="'.esc_url($data['banner_img']['url']  ).'"></div>';
				            }
			                echo '<div class="container">';
			                    echo '<div class="hero-style3">';
			                    	if( !empty( $data['banner_title'] ) ){
	                            		$arrow_img = $data['subtitle_img']['url'] ? $data['subtitle_img']['url'] : '#';
		                                echo '<span class="sub-title" data-ani="slideinup" data-ani-delay="0.1s"><img src="'.esc_url( $arrow_img ).'" alt="'.esc_html__('shape', 'rasm').'">'.esc_html( $data['banner_title'] ).'</span>';
		                            }
		                            if( !empty( $data['banner_subtitle'] ) ){
				                        echo '<h1 class="hero-title" data-ani="slideinup" data-ani-delay="0.3s">'.wp_kses_post( $data['banner_subtitle'] ).'</span></h1>';
				                    }
				                    if( !empty( $data['banner_subtitle2'] ) ){
				                        echo '<div class="hero-big" data-ani="slideinup" data-ani-delay="0.6s"><h1 class="hero-big_text">'.wp_kses_post( $data['banner_subtitle2'] ).'</h1></div>';
				                    }
				                    if( !empty( $data['banner_desc'] ) ){
				                        echo '<p class="hero-text mr-50" data-ani="slideinup" data-ani-delay="0.7s">'.esc_html( $data['banner_desc'] ).'</p>';
				                    }

			                        echo '<div class="btn-group style-1" data-ani="slideinup" data-ani-delay="0.8s">';
			                        	if(!empty($data['button_text'])){
				                            echo '<a href="'.esc_url( $data['button_link']['url'] ).'" class="th-btn">'.esc_html( $data['button_text'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
				                        }
				                        if(!empty($data['button_text2'])){
				                            echo '<a href="'.esc_url( $data['button_link2']['url'] ).'" class="th-btn style5">'.esc_html( $data['button_text2'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
				                        }
			                        echo '</div>';

			                    echo '</div>';
			                echo '</div>';
			            echo '</div>';
			        } 
		        echo '</div>';
		        echo '<div class="shape-mockup hero_wrap d-none d-xxl-block jump" data-bottom="0%" data-left="0%"><img src="'. esc_url($settings['bg']['url']).'" alt="shape"></div>';
		    echo '</div>';
		}elseif( $settings['layout_style'] == '4' ){
			echo '<div class="th-hero-wrapper hero-4" id="hero">';
		        echo '<div class="hero-slider-4 th-carousel" data-fade="true" data-slide-show="1" data-md-slide-show="1">';

		        	foreach( $settings['banner_slides2'] as $data ) { 
			            echo '<div class="th-hero-slide">';
			                echo '<div class="container">';
			                    echo '<div class="row align-items-end">';
			                        echo '<div class="col-lg-8">';
			                            echo '<div class="hero-style4">';
			                                echo '<span class="sub-title" data-ani="slideindown" data-ani-delay="0.1s">'.esc_html( $data['banner_title'] ).'</span>';

			                                echo '<span class="hero-sub-img" data-ani="slideindown" data-ani-delay="0.2s"> <img src="'.esc_url( $data['subtitle_img']['url']  ).'" alt=""> </span>';

			                                if( !empty( $data['banner_subtitle'] ) ){
				                                echo '<h1 class="hero-title" data-ani="slideindown" data-ani-delay="0.3s">'.wp_kses_post( $data['banner_subtitle'] ).'</h1>';
				                            }
				                            if( !empty( $data['banner_subtitle2'] ) ){
				                                echo '<div class="hero-big" data-ani="slideinup" data-ani-delay="0.6s"><h1 class="hero-big_text">'.wp_kses_post( $data['banner_subtitle2'] ).'</h1></div>';
				                            }
				                            if(!empty($data['button_text'])){
				                                echo '<div class="btn-group  justify-content-center justify-content-lg-start" data-ani="slideinup" data-ani-delay="0.7s"><a href="'.esc_url( $data['button_link']['url'] ).'" class="th-btn">'.esc_html( $data['button_text'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a></div>';
				                            }
			                            echo '</div>';
			                        echo '</div>';
			                        echo '<div class="col-lg-4">';
			                            echo '<div class="th-hero-img" data-ani="slideinright" data-ani-delay="0.1s">';
			                                if( !empty( $data['banner_img']['url'] ) ){
				                                echo rasm_img_tag( array(
													'url'   => esc_url( $data['banner_img']['url']  ),
												));
				                            }
				                            if( !empty( $data['banner_img2']['url'] ) ){
				                                echo '<div class="hero-shape_1" data-ani="slideinup" data-ani-delay="0.4s"><img src="'.esc_url( $data['banner_img2']['url']  ).'" alt=""></div>';
				                            }
				                            if( !empty( $data['banner_img3']['url'] ) ){
				                                echo '<div class="hero-shape_2" data-ani="slideindown" data-ani-delay="0.5s"><img src="'.esc_url( $data['banner_img3']['url']  ).'" alt=""></div>';
				                            }
			                            echo '</div>';
			                        echo '</div>';
			                    echo '</div>';
			                echo '</div>';
			            echo '</div>';
			        }
		        echo '</div>';
		        if( !empty( $settings['shape']['url'] ) ){
			        echo '<div class="shape-mockup d-none d-xxl-block movingX" data-top="13.5%" data-left="36%"><img src="'.esc_url( $settings['shape']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape2']['url'] ) ){
			        echo '<div class="shape-mockup d-none d-xxl-block spin" data-bottom="25%" data-left="10%"><img src="'.esc_url( $settings['shape2']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape3']['url'] ) ){
			        echo '<div class="shape-mockup d-none d-xxl-block spin" data-bottom="30%" data-left="45%"><img src="'.esc_url( $settings['shape3']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape4']['url'] ) ){
			        echo '<div class="shape-mockup d-none d-xxl-block spin" data-top="30%" data-right="3%"><img src="'.esc_url( $settings['shape4']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape5']['url'] ) ){
			        echo '<div class="shape-mockup d-none d-xxl-block spin" data-top="20%" data-left="8%"><img src="'.esc_url( $settings['shape5']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape6']['url'] ) ){
			        echo '<div class="shape-mockup d-none d-xxl-block movingX" data-bottom="0%" data-left="30%"><img src="'.esc_url( $settings['shape6']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape7']['url'] ) ){
			        echo '<div class="shape-mockup d-none d-xxl-block jump" data-top="30%" data-left="0%"><img src="'.esc_url( $settings['shape7']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape8']['url'] ) ){
			        echo '<div class="shape-mockup" data-bottom="0%" data-left="0%"><img src="'.esc_url( $settings['shape8']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape9']['url'] ) ){
			        echo '<div class="shape-mockup" data-bottom="0%" data-left="0%"><img src="'.esc_url( $settings['shape9']['url']  ).'" alt="shape"></div>';
			    }
		    echo '</div>';
		}elseif( $settings['layout_style'] == '5' ){
			echo '<div class="th-hero-wrapper hero-5" id="hero" data-bg-src="'. esc_url($settings['bg']['url']).'">';
		        echo '<div class="hero-slider-5 th-carousel number-dots" data-fade="true" data-slide-show="1" data-md-slide-show="1" data-dots="true" data-xl-dots="true" data-ml-dots="true" data-lg-dots="true">';
		        	foreach( $settings['banner_slides5'] as $data ) { 
			            echo '<div class="th-hero-slide">';
			                echo '<div class="container">';
			                    echo '<div class="row align-items-end">';
			                        echo '<div class="col-lg-6 col-xl-7">';
			                            echo '<div class="hero-style5">';
			                            	if( !empty( $data['banner_title'] ) ){
			                            		$arrow_img = $data['subtitle_img']['url'] ? $data['subtitle_img']['url'] : '#';
				                                echo '<span class="sub-title" data-ani="slideinleft" data-ani-delay="0.2s"><img src="'.esc_url( $arrow_img ).'" alt="'.esc_html__('shape', 'rasm').'">'.esc_html( $data['banner_title'] ).'</span>';
				                            }
				                            if( !empty( $data['banner_subtitle'] ) ){
				                                echo '<h1 class="hero-title" data-ani="slideindown" data-ani-delay="0.3s">'.wp_kses_post( $data['banner_subtitle'] ).'</h1>';
				                            }
			                                echo '<div class="btn-group  justify-content-center justify-content-lg-start" data-ani="slideindown" data-ani-delay="0.4s">';
			                                	if(!empty($data['button_text'])){
						                            echo '<a href="'.esc_url( $data['button_link']['url'] ).'" class="th-btn">'.esc_html( $data['button_text'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
						                        }
						                        if(!empty($data['button_text2'])){
						                            echo '<a href="'.esc_url( $data['button_link2']['url'] ).'" class="th-btn style5">'.esc_html( $data['button_text2'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
						                        }
			                                echo '</div>';
			                            echo '</div>';
			                        echo '</div>';
			                        echo '<div class="col-lg-6 col-xl-5">';
			                        	if( !empty( $data['banner_img']['url'] ) ){
				                            echo '<div class="th-hero-img" data-ani="slideinup" data-ani-delay="0.2s">';
				                                echo '<img src="'.esc_url($data['banner_img']['url']  ).'" alt="">';
				                                echo '<div class="th-hero-shape" data-ani="slideinup" data-ani-delay="0.4s"></div>';
				                                echo '<div class="th-hero-shape2" data-ani="slideinup" data-ani-delay="0.5s"></div>';
				                               	echo ' <div class="th-hero-shape3" data-ani="slideinup" data-ani-delay="0.6s"></div>';
				                               	if( !empty( $data['banner_img2']['url'] ) ){
					                                echo '<div class="hero-shape_1" data-ani="slideinup" data-ani-delay="0.7s"><img src="'.esc_url($data['banner_img2']['url']  ).'" alt=""></div>';
					                            }
				                            echo '</div>';
				                        }
			                        echo '</div>';
			                    echo '</div>';
			                echo '</div>';
			            echo '</div>';
			        }

		            
		            
		        echo '</div>';
		        if( !empty( $settings['shape']['url'] ) ){
			        echo '<div class="shape-mockup d-none d-xxl-block jump" data-top="20%" data-left="0%"><img src="'.esc_url( $settings['shape']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape2']['url'] ) ){
			        echo '<div class="shape-mockup d-none d-xxl-block spin" data-top="30%" data-left="4%"><img src="'.esc_url( $settings['shape2']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape3']['url'] ) ){
			        echo '<div class="shape-mockup d-none d-xxl-block spin" data-top="10%" data-left="5%"><img src="'.esc_url( $settings['shape3']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape4']['url'] ) ){
			        echo '<div class="shape-mockup d-none d-xxl-block movingX" data-top="0%" data-left="35%"><img src="'.esc_url( $settings['shape4']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape5']['url'] ) ){
			        echo '<div class="shape-mockup d-none d-xxl-block movingX" data-bottom="0%" data-left="30%"><img src="'.esc_url( $settings['shape5']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape5']['url'] ) ){
			        echo '<div class="shape-mockup d-none d-xxl-block movingX" data-bottom="0%" data-left="35%"><img src="'.esc_url( $settings['shape5']['url']  ).'" alt="shape"></div>';
			    }
		    echo '</div>';
		}elseif( $settings['layout_style'] == '6' ){
			echo '<section class="th-hero-wrapper hero-6" id="hero" data-bg-src="'. esc_url($settings['bg']['url']).'">';
		        echo '<div class="hero-slider-6 th-carousel" data-fade="true" data-slide-show="1" data-md-slide-show="1" data-dots="true" data-xl-dots="true" data-ml-dots="true" data-lg-dots="true">';
		        	foreach( $settings['banner_slides'] as $data ) { 
			          	echo '<div class="th-hero-slide">';
			                echo '<div class="container">';
			                    echo '<div class="row align-items-end">';
			                        echo '<div class="col-lg-6 col-xl-7">';
			                            echo '<div class="hero-style6">';
			                            	if( !empty( $data['banner_title'] ) ){
			                            		$arrow_img = $data['subtitle_img']['url'] ? $data['subtitle_img']['url'] : '#';
				                                echo '<span class="sub-title" data-ani="slideindown" data-ani-delay="0.2s"><img src="'.esc_url( $arrow_img ).'" alt="'.esc_html__('shape', 'rasm').'">'.esc_html( $data['banner_title'] ).'</span>';
				                            }
				                            if( !empty( $data['banner_subtitle'] ) ){
				                                echo '<h1 class="hero-title" data-ani="slideindown" data-ani-delay="0.3s">'.wp_kses_post( $data['banner_subtitle'] ).' </h1>';
				                            }
				                            if(!empty($data['button_text'])){
				                                echo '<div class="btn-group  justify-content-center justify-content-lg-start" data-ani="slideindown" data-ani-delay="0.4s">';
				                                    echo '<a href="'.esc_url( $data['button_link']['url'] ).'" class="th-btn">'.esc_html( $data['button_text'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
				                                echo '</div>';
				                            }
			                            echo '</div>';
			                        echo '</div>';
			                        if( !empty( $data['banner_img']['url'] ) ){
				                        echo '<div class="col-lg-6 col-xl-5">';
				                            echo '<div class="th-hero-img" data-ani="slideinup" data-ani-delay="0.2s">';
				                                echo rasm_img_tag( array(
													'url'   => esc_url( $data['banner_img']['url']  ),
												));
				                            echo '</div>';
				                        echo '</div>';
				                    }
			                    echo '</div>';
			                echo '</div>';
			            echo '</div>';
			        }
		            
		        echo '</div>';
		        if( !empty( $settings['shape']['url'] ) ){
			        echo '<div class="hero-video" data-overlay="title" data-opacity="2">';
			            echo rasm_img_tag( array(
							'url'   => esc_url( $settings['shape']['url']  ),
						));
			            echo '<a href="https://www.youtube.com/watch?v=_sI_Ps7JSEk" class="play-btn popup-video"><i class="fa-sharp fa-solid fa-play"></i></a>';
			        echo '</div>';
			    }
			    if( !empty( $settings['shape2']['url'] ) ){
			        echo '<div class="shape-mockup d-none d-xxl-block spin" data-top="10%" data-left="8%"><img src="'.esc_url( $settings['shape2']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape3']['url'] ) ){
			        echo '<div class="shape-mockup d-none d-xxl-block spin" data-top="5%" data-left="40%"><img src="'.esc_url( $settings['shape3']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape4']['url'] ) ){
			        echo '<div class="shape-mockup d-none d-xxl-block spin" data-bottom="20%" data-left="40%"><img src="'.esc_url( $settings['shape4']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape5']['url'] ) ){
			        echo '<div class="shape-mockup d-none d-xxl-block movingX" data-bottom="0%" data-left="-2%"><img src="'.esc_url( $settings['shape5']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape6']['url'] ) ){
			        echo '<div class="shape-mockup d-none d-xxl-block movingX" data-top="0%" data-right="0%"><img src="'.esc_url( $settings['shape6']['url']  ).'" alt="shape"></div>';
			    }

		        echo '<div class="indicator-number">';
		            echo '<div class="indicator-wrapper">';
		                echo '<div class="number-pagi number-pagination">0<span class="number-pagi pagingInfo1"></span></div>';
		                echo '<div class="progress-wrapper">';
		                    echo '<div class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="100">';
		                        echo '<span class="slider__label sr-only"></span>';
		                    echo '</div>';
		                echo '</div>';
		                echo '<div class="number-pagi total-pagination">0<span class="number-pagi pagingInfo2"></span></div>';
		            echo '</div>';
		        echo '</div>';
		    echo '</section>';
		}elseif( $settings['layout_style'] == '7' ){
			echo '<section class="th-hero-wrapper hero-8" id="hero">';
		        echo '<div class="hero-slider-8 th-carousel number-dots" id="heroSlide8" data-fade="true" data-slide-show="1" data-md-slide-show="1" data-dots="true" data-xl-dots="true" data-ml-dots="true" data-lg-dots="true">';
		            foreach( $settings['banner_slides3'] as $data ) { 
			            echo '<div class="th-hero-slide">';
			            	if( !empty( $data['banner_img']['url'] ) ){
				                echo '<div class="th-hero-bg" data-bg-src="'.esc_url($data['banner_img']['url']  ).'"></div>';
				            }
			                echo '<div class="container">';
			                    echo '<div class="row align-items-center">';
			                        echo '<div class="col-12">';
			                            echo '<div class="hero-style8">';
			                            	if( !empty( $data['banner_title'] ) ){
			                            		$arrow_img = $data['subtitle_img']['url'] ? $data['subtitle_img']['url'] : '#';
			                                	echo '<span class="sub-title" data-ani="slideindown" data-ani-delay="0.2s">'.esc_html( $data['banner_title'] ).'</span>';
			                                	echo '<div data-ani="slideindown" data-ani-delay="0.4s"><img src="'.esc_url( $arrow_img ).'" alt=""></div>';
			                                }
			                                if( !empty( $data['banner_subtitle'] ) ){
				                                echo '<h3 class="hero-title" data-ani="slideindown" data-ani-delay="0.6s">'.wp_kses_post( $data['banner_subtitle'] ).'</h3>';
				                            }
				                            if( !empty( $data['banner_desc'] ) ){
				                                echo '<p class="hero-text text-white" data-ani="slideindown" data-ani-delay="0.5s">'.esc_html( $data['banner_desc'] ).'</p>';
				                            }
			                                echo '<div class="btn-group  justify-content-center" data-ani="slideindown" data-ani-delay="0.8s">';
			                                	if(!empty($data['button_text'])){
				                                    echo '<a href="'.esc_url( $data['button_link']['url'] ).'" class="th-btn style3">'.esc_html( $data['button_text'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
				                                }
				                                if(!empty($data['button_text2'])){
				                                    echo '<a href="'.esc_url( $data['button_link2']['url'] ).'" class="th-btn style5">'.esc_html( $data['button_text2'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
				                                }
			                                echo '</div>';
			                            echo '</div>';
			                        echo '</div>';
			                   echo ' </div>';
			                echo '</div>';
			            echo '</div>';
			        }
		        echo '</div>';
		        echo '<a href="#about-sec" class="scroll-bottom"><i class="fa-solid fa-angle-down"></i></a>';
		        echo '<div class="icon-box">';
		            echo '<button data-slick-prev="#heroSlide8" class="slick-arrow default"><i class="far fa-chevron-left"></i></button>';
		            echo '<button data-slick-next="#heroSlide8" class="slick-arrow default default2"><i class="far fa-chevron-right"></i></button>';
		        echo '</div>';
		    echo '</section>';
		}elseif( $settings['layout_style'] == '8' ){
			echo '<section class="th-hero-wrapper hero-7" id="hero">';
		        echo '<div class="hero-wrapper">';
		            echo '<div class="counter-content style5">';

		            	foreach( $settings['counter_list'] as $data ) {
			                echo '<div class="th-counterup wow fadeInUp ">';
			                    echo '<div class="inner">';
			                    	if( !empty( $data['counter_icon']['url'] ) ){
				                        echo '<div class="th-icon">';
				                           	echo rasm_img_tag( array(
												'url'   => esc_url( $data['counter_icon']['url']  ),
											));
				                        echo '</div>';
				                    }
			                        echo '<div class="content">';
			                            echo '<h3 class="counter"><span class="odometer" data-count="'.esc_attr( esc_html( $data['counter_number'] )).'">00</span>';
			                               echo ' <span class="counter-number">'.esc_attr( $data['counter_number_after'] ).'</span>';
			                            echo '</h3>';
			                            echo '<p class="counter-card_text">'. esc_html( $data['counter_text'] ).'</p>';
			                        echo '</div>';
			                    echo '</div>';
			                echo '</div>';
						}
		                
		            echo '</div>';
		            if( !empty( $settings['shape9']['url'] ) ){
			            echo '<div class="hero-video style2" data-overlay="title" data-opacity="2">';
			                echo '<img src="'.esc_url( $settings['shape9']['url']  ).'" alt="video">';
			                echo '<a href="'.esc_url( $settings['vdo_url']  ).'" class="play-btn popup-video"><i class="fa-sharp fa-solid fa-play"></i></a>';
			            echo '</div>';
			        }
		        echo '</div>';
		        echo '<div class="hero-slider-7 th-carousel number-dots" data-fade="true" data-slide-show="1" data-md-slide-show="1" data-dots="true" data-xl-dots="true" data-ml-dots="true" data-lg-dots="true">';

		            foreach( $settings['banner_slides3'] as $data ) { 
			            echo '<div class="th-hero-slide">';
			                echo '<div class="container">';
			                    echo '<div class="row align-items-end">';
			                        echo '<div class="col-lg-4">';
			                            echo '<div class="hero-style7">';
			                            	if( !empty( $data['banner_title'] ) ){
			                            		$arrow_img = $data['subtitle_img']['url'] ? $data['subtitle_img']['url'] : '#';
				                                echo '<span class="sub-title" data-ani="slideindown" data-ani-delay="0.2s"><img src="'.esc_url( $arrow_img ).'" alt="shape">'.esc_html( $data['banner_title'] ).'</span>';
				                            }
				                            if( !empty( $data['banner_subtitle'] ) ){
				                                echo '<h1 class="hero-title" data-ani="slideindown" data-ani-delay="0.3s">'.wp_kses_post( $data['banner_subtitle'] ).'</h1>';
				                            }
			                                echo '<div class="btn-group  justify-content-center justify-content-lg-start" data-ani="slideindown" data-ani-delay="0.4s">';
			                                	if(!empty($data['button_text'])){
				                                    echo '<a href="'.esc_url( $data['button_link']['url'] ).'" class="th-btn">'.esc_html( $data['button_text'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
				                                }
				                                if(!empty($data['button_text2'])){
				                                    echo '<a href="'.esc_url( $data['button_link2']['url'] ).'" class="th-btn style6">'.esc_html( $data['button_text2'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
				                                }
			                                echo '</div>';
			                            echo '</div>';
			                        echo '</div>';
			                        echo '<div class="col-lg-4">';
			                            echo '<div class="th-hero-img" data-ani="slideinup" data-ani-delay="0.1s">';
			                            	if( !empty( $data['banner_img']['url'] ) ){
				                                echo rasm_img_tag( array(
													'url'   => esc_url( $data['banner_img']['url']  ),
												));
				                            }
			                                if( !empty( $settings['shape']['url'] ) ){
				                                echo '<div class="hero-shape_1" data-ani="slideinup" data-ani-delay="0.4s"><img src="'.esc_url( $settings['shape']['url']  ).'" alt=""></div>';
				                            }
				                            if( !empty( $settings['shape2']['url'] ) ){
				                                echo '<div class="hero-shape_2" data-ani="slideinup" data-ani-delay="0.5s"><img src="'.esc_url( $settings['shape2']['url']  ).'" alt=""></div>';
				                            }
			                            echo '</div>';
			                        echo '</div>';

			                    echo '</div>';
			                echo '</div>';
			            echo '</div>';
			        }
		            

		        echo '</div>';
		        if( !empty( $settings['shape3']['url'] ) ){
			        echo '<div class="shape-mockup movingX d-none d-xl-block" data-bottom="0%" data-left="0%"><img src="'.esc_url( $settings['shape3']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape4']['url'] ) ){
			        echo '<div class="shape-mockup movingX d-none d-xl-block" data-bottom="0%" data-right="5%"><img src="'.esc_url( $settings['shape4']['url']  ).'" alt="shape"></div>';
			    }
		    echo '</section>';
		}elseif( $settings['layout_style'] == '9' ){
			echo '<section class="th-hero-wrapper hero-9" id="hero">';
		        echo '<div class="hero-slider-9 th-carousel number-dots" data-fade="true" data-slide-show="1" data-md-slide-show="1" data-dots="true" data-xl-dots="true" data-ml-dots="true" data-lg-dots="true">';

		        	foreach( $settings['banner_slides3'] as $data ) { 
			            echo '<div class="th-hero-slide">';
			            	if( !empty( $data['banner_img']['url'] ) ){
				                echo '<div class="th-hero-bg" data-bg-src="'.esc_url($data['banner_img']['url']  ).'"></div>';
				            }
			                echo '<div class="container">';
			                    echo '<div class="hero-style9">';
			                    	if( !empty( $data['banner_title'] ) ){
			                           	$arrow_img = $data['subtitle_img']['url'] ? $data['subtitle_img']['url'] : '#';
			                        	echo '<span class="sub-title" data-ani="slideinleft" data-ani-delay="0.2s"><img src="'.esc_url( $arrow_img ).'" alt="shape">'.esc_html( $data['banner_title'] ).'</span>';
			                        }
			                        if( !empty( $data['banner_subtitle'] ) ){
				                        echo '<h1 class="hero-title" data-ani="slideinleft" data-ani-delay="0.3s">'.wp_kses_post( $data['banner_subtitle'] ).'</h1>';
				                    }
			                        echo '<div class="btn-group  justify-content-center justify-content-lg-start" data-ani="slideinleft" data-ani-delay="0.4s">';
			                        	if(!empty($data['button_text'])){
				                            echo '<a href="'.esc_url( $data['button_link']['url'] ).'" class="th-btn">'.esc_html( $data['button_text'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
				                        }
				                        if(!empty($data['button_text2'])){
				                            echo '<a href="'.esc_url( $data['button_link2']['url'] ).'" class="th-btn white-btn">'.esc_html( $data['button_text2'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
				                        }
			                        echo '</div>';
			                    echo '</div>';
			                echo '</div>';
			            echo '</div>';
			        }
		        echo '</div>';
		        echo '<div class="hero-offer">';
		        	if( !empty( $settings['offer'] ) ){
			            echo '<span class=" box-subtitle fs-30 text-title">'.wp_kses_post( $settings['offer'] ).'</span>';
			        }
			        if( !empty( $settings['offer_text'] ) ){
			            echo '<h4 class="box-title">'.esc_html( $settings['offer_text'] ).'</h4>';
			        }
		        echo '</div>';
		        if( !empty( $settings['shape']['url'] ) ){
			        echo '<div class="shape-mockup hero_wrap d-none d-md-block dance" data-top="5%" data-left="-1%"><img src="'.esc_url( $settings['shape']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape2']['url'] ) ){
			        echo '<div class="shape-mockup hero_wrap d-none d-xl-block spin" data-top="3%" data-left="13%"><img src="'.esc_url( $settings['shape2']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape3']['url'] ) ){
			        echo '<div class="shape-mockup hero_wrap d-none d-xxl-block spin" data-top="25%" data-left="6%"><img src="'.esc_url( $settings['shape3']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape4']['url'] ) ){
			        echo '<div class="shape-mockup  d-none d-xxl-block hero_wrap jump" data-bottom="1%" data-left="0%"><img src="'.esc_url( $settings['shape4']['url']  ).'" alt="shape"></div>';
			    }
		    echo '</section>';
		}elseif( $settings['layout_style'] == '10' ){
			echo '<section class="th-hero-wrapper hero-10" id="hero">';
		        echo '<div class="hero-slider-10 th-carousel th-dots" id="heroSlide10" data-fade="true" data-fade="true" data-slide-show="1" data-md-slide-show="1" data-dots="true" data-xl-dots="true" data-ml-dots="true" data-lg-dots="true">';

		            foreach( $settings['banner_slides'] as $data ) { 
			            echo '<div class="th-hero-slide">';
			            	if( !empty( $data['banner_img']['url'] ) ){
				                echo '<div class="th-hero-bg" data-bg-src="'.esc_url( $data['banner_img']['url']  ).'"></div>';
				            }
			                echo '<div class="container">';
			                    echo '<div class="row align-items-center">';
			                        echo '<div class="col-12">';
			                            echo '<div class="hero-style10">';
			                            	if( !empty( $data['banner_title'] ) ){
			                            		$arrow_img = $data['subtitle_img']['url'] ? $data['subtitle_img']['url'] : '#';
				                                echo '<span class="sub-title" data-ani="slideinup" data-ani-delay="0.2s">'.esc_html( $data['banner_title'] ).'</span>';
				                            }
			                                echo '<div data-ani="slideinup" data-ani-delay="0.4s"><img src="'.esc_url( $arrow_img ).'" alt=""></div>';
			                                if( !empty( $data['banner_subtitle'] ) ){
				                                echo '<h3 class="hero-title" data-ani="slideinup" data-ani-delay="0.6s">'.esc_html( $data['banner_subtitle'] ).'</h3>';
				                            }

			                                echo '<div class="btn-group mt-50 justify-content-center" data-ani="slideinup" data-ani-delay="0.8s">';
			                                	if(!empty($data['button_text'])){
				                                    echo '<a href="'.esc_url( $data['button_link']['url'] ).'" class="th-btn style3">'.esc_html( $data['button_text'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
				                                }
				                                if(!empty($data['button_text2'])){
				                                    echo '<a href="'.esc_url( $data['button_link2']['url'] ).'" class="th-btn style5">'.esc_html( $data['button_text2'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
				                                }
			                                echo '</div>';
			                            echo '</div>';
			                        echo '</div>';
			                    echo '</div>';
			                echo '</div>';
			            echo '</div>';
			        }


		            
		        echo '</div>';
		        if( !empty( $settings['shape']['url'] ) ){
			        echo '<div class="shape-mockup hero_wrap d-none d-xxl-block" data-bottom="0%" data-left="0%"><img src="'.esc_url( $settings['shape']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape2']['url'] ) ){
			        echo '<div class="shape-mockup hero_wrap d-none d-xxl-block" data-bottom="0%" data-right="0%"><img src="'.esc_url( $settings['shape2']['url']  ).'" alt="shape"></div>';
			    }
		    echo '</section>';
		}
		else{
			echo '<section class="th-hero-wrapper hero-11" id="hero">';
		        echo '<div class="hero-slider-11 th-carousel" data-fade="true" data-slide-show="1" data-md-slide-show="1">';

		        	foreach( $settings['banner_slides'] as $data ) { 
			            echo '<div class="th-hero-slide">';
			                echo '<div class="container">';
			                    echo '<div class="row align-items-center">';
			                        echo '<div class="col-lg-8">';
			                            echo '<div class="hero-style11">';
			                            	if( !empty( $data['banner_title'] ) ){
			                            		$arrow_img = $data['subtitle_img']['url'] ? $data['subtitle_img']['url'] : '#';
			                                	echo '<span class="sub-title text-title" data-ani="slideindown" data-ani-delay="0.2s"><img src="'.esc_url( $arrow_img ).'" alt="shape">'.esc_html( $data['banner_title'] ).'</span>';
			                                }
			                                if( !empty( $data['banner_subtitle'] ) ){
				                                echo '<h1 class="hero-title" data-ani="slideindown" data-ani-delay="0.3s">'.esc_html( $data['banner_subtitle'] ).'</h1>';
				                            }
				                            if( !empty( $data['banner_desc'] ) ){
				                                echo '<p data-ani="slideindown" data-ani-delay="0.4s">'.esc_html( $data['banner_desc'] ).'</p>';
				                            }
			                                echo '<div class="btn-group mt-40 justify-content-center justify-content-lg-start" data-ani="slideindown" data-ani-delay="0.5s">';
			                                	if(!empty($data['button_text'])){
				                                    echo '<a href="'.esc_url( $data['button_link']['url'] ).'" class="th-btn">'.esc_html( $data['button_text'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
				                                }
				                                if(!empty($data['button_text2'])){
				                                    echo '<a href="'.esc_url( $data['button_link2']['url'] ).'" class="th-btn style6">'.esc_html( $data['button_text2'] ).'<i class="fa-regular fa-arrow-right ms-2"></i></a>';
				                                }
			                                echo '</div>';

			                            echo '</div>';

			                        echo '</div>';
			                        echo '<div class="col-lg-4">';
			                            echo '<div class="hero-image-area">';
			                            	if( !empty( $data['banner_img']['url'] ) ){
				                                echo '<div class="th-hero-img" data-ani="slideinup" data-ani-delay="0.1s">';
				                                    echo '<img src="'.esc_url( $data['banner_img']['url']  ).'" alt="">';
				                                echo '</div>';
				                            }
			                                echo '<div class="hero-indicator-wrapp style2 wow fadeInUp ">';
			                                    echo '<div class="hero-indicator style2" data-asnavfor=".hero-slider-11">';
			                                    	$i = 0;
			                                    	foreach( $settings['banner_slides'] as $data ) { 
			                                    		$i++;
			                                    		$active = $i == 1 ? 'active' : '';

				                                        echo '<a class="indicatior-btn '.esc_attr( $active ).'"><img src="'.esc_url( $data['banner_img']['url']  ).'" alt="img"></a>';
				                                    }
			                                        
			                                    echo '</div>';
			                                echo '</div>';
			                                echo '<div class="hero-shape wow fadeInDown"><img src="https://themeholy.com/wordpress/rasm/wp-content/uploads/2024/01/logo.png" alt=""></div>';
			                            echo '</div>';
			                        echo '</div>';
			                    echo '</div>';
			                echo '</div>';
			            echo '</div>';
			        }
		            


		       echo ' </div>';
		        echo '<div class="hero-counter-content">';

		        	foreach( $settings['counter_list'] as $data ) {
			            echo '<div class="th-counterup style5 wow fadeInUp ">';
			                echo '<div class="inner">';
			                	if( !empty( $data['counter_icon']['url'] ) ){
				                    echo '<div class="th-icon">';
				                        echo rasm_img_tag( array(
											'url'   => esc_url( $data['counter_icon']['url']  ),
										));
				                    echo '</div>';
				                }
			                    echo '<div class="content">';
			                        echo '<h3 class="counter"><span class="odometer" data-count="'.esc_attr( esc_html( $data['counter_number'] )).'">00</span>';
			                            echo '<span class="counter-number">'.esc_attr( $data['counter_number_after'] ).'</span>';
			                        echo '</h3>';
			                        echo '<p class="counter-card_text">'. esc_html( $data['counter_text'] ).'</p>';
			                    echo '</div>';
			                echo '</div>';
			            echo '</div>';
			        }


		        echo '</div>';
		        if( !empty( $settings['shape']['url'] ) ){
			        echo '<div class="hero-video style3 wow fadeInUp ">';
			            echo '<img src="'.esc_url( $settings['shape']['url']  ).'" alt="video">';
			            echo '<a href="'.esc_url( $settings['vdo_url']  ).'" class="play-btn popup-video"><i class="fa-sharp fa-solid fa-play"></i></a>';
			        echo '</div>';
			    }
			    if( !empty( $settings['shape2']['url'] ) ){
			        echo '<div class="shape-mockup hero_wrap d-none d-xxl-block" data-top="20%" data-left="0%"><img src="'.esc_url( $settings['shape2']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape3']['url'] ) ){
			        echo '<div class="shape-mockup hero_wrap spin d-none d-xl-block" data-top="22%" data-right="50%"><img src="'.esc_url( $settings['shape3']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape4']['url'] ) ){
			        echo '<div class="shape-mockup hero_wrap spin d-none d-xxl-block" data-top="15%" data-right="40%"><img src="'.esc_url( $settings['shape4']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape5']['url'] ) ){
			        echo '<div class="shape-mockup hero_wrap spin d-none d-xxl-block" data-top="30%" data-right="36%"><img src="'.esc_url( $settings['shape5']['url']  ).'" alt="shape"></div>';
			    }
			    if( !empty( $settings['shape6']['url'] ) ){
			        echo '<div class="shape-mockup hero_wrap movingX d-none d-xxl-block" data-bottom="20%" data-right="40%"><img src="'.esc_url( $settings['shape6']['url']  ).'" alt="shape"></div>';
			    }

		    echo '</section>';
		}
	}
}