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
 * Skill Widget .
 *
 */
class rasm_Skill extends Widget_Base {

	public function get_name() {
		return 'rasmskill';
	}
	public function get_title() {
		return __( 'Skill Bar', 'rasm' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'rasm' ];
	}

	protected function register_controls() {

        $this->start_controls_section(
                'skill_bar_section',
                    [
                        'label' 	=> __( 'Skill Bar', 'rasm' ),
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
                    ],
                ]
        );
        $this->add_control(
            'title',
                [
                'label'         => __( 'Title', 'rasm' ),
                'type'          => Controls_Manager::TEXT,
                'default'       => __( 'Skill' , 'rasm' ),
                'label_block'   => true,
                ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'skill_title',
                [
                'label'         => __( 'Title', 'rasm' ),
                'type'          => Controls_Manager::TEXT,
                'default'       => __( 'Skill' , 'rasm' ),
                'label_block'   => true,
                ]
        );

        $repeater->add_control(
            'skill_num',
                [
                'label'         => __( 'Number', 'rasm' ),
                'type'          => Controls_Manager::TEXT,
                'default'       => __( '90' , 'rasm' ),
                'label_block'   => true,
                ]
        );

        $this->add_control(
            'skill_lists',
            [
                'label' 		=> __( 'Skill Lists', 'rasm' ),
                'type' 			=> Controls_Manager::REPEATER,
                'fields' 		=> $repeater->get_controls(),
                'default' 		=> [
                        [
                            'skill_title' 		=> __( 'Title', 'rasm' ),
                        ],
                ],
            ]
        );

        $this->end_controls_section();

    //---------------------------------------
        //Style Section Start
    //---------------------------------------

	//-------------------------General Style-----------------------//
    $this->start_controls_section(
        'general_section',
        [
            'label' => __( 'General Style', 'rasm' ),
            'tab' 	=> Controls_Manager::TAB_STYLE,
        ]
    );

    $this->add_control(
        'general_color',
        [
            'label' 	=> __( 'Bar Color', 'rasm' ),
            'type' 		=> Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .progress-bar' => '--theme-color: {{VALUE}}!important;',
            ],
        ]
    );

    $this->end_controls_section();

	//-------------------------Content Style-----------------------//
    $this->start_controls_section(
        'content_style_section',
        [
            'label' => __( 'Content Style', 'rasm' ),
            'tab' 	=> Controls_Manager::TAB_STYLE,
        ]
    );

    $this->add_control(
        'content_color',
        [
            'label' 	=> __( 'Label Color', 'rasm' ),
            'type' 		=> Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .th-title' => 'color: {{VALUE}}!important;',
            ],
        ]
    );

    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' 		=> 'content_typography',
            'label' 	=> __( 'Label Typography', 'rasm' ),
            'selector' 	=> '{{WRAPPER}} .th-title',
        ]
    );

    $this->add_control(
        'content_color2',
        [
            'label' 	=> __( 'Number Color', 'rasm' ),
            'type' 		=> Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .progress-value' => 'color: {{VALUE}}!important;',
            ],
        ]
    );

    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' 		=> 'content_typography2',
            'label' 	=> __( 'Number Typography', 'rasm' ),
            'selector' 	=> '{{WRAPPER}} .progress-value',
        ]
    );

    $this->end_controls_section();


	}

	protected function render() {

    $settings = $this->get_settings_for_display();

        echo '<div class="skill-card_wrapp">';
            echo '<h4 class="skill-card_title">'.esc_html($settings['title']).'</h4>';
            echo '<div class="skill-card">';

                foreach( $settings['skill_lists'] as $data ) {
                    echo '<div class="skill-feature style2">';
                        echo '<h5 class="skill-feature_title">'.esc_html($data['skill_title']).'</h5>';
                        echo '<div class="progress">';
                            echo '<div class="progress-bar" style="width: '.esc_attr($data['skill_num']).'%;">';
                                echo '<div class="progress-value">'.esc_attr($data['skill_num']).'%</div>';
                            echo '</div>';
                        echo '</div>';
                    echo '</div>';
                }
                
            echo '</div>';
        echo '</div>';

	}

}