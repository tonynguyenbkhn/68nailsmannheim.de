<?php
    /**
     * Class For Builder
     */
    class RasmBuilder{

        function __construct(){
            // register admin menus
        	add_action( 'admin_menu', [$this, 'register_settings_menus'] );

            // Custom Footer Builder With Post Type
			add_action( 'init',[ $this,'post_type' ],0 );

 		    add_action( 'elementor/frontend/after_enqueue_scripts', [ $this,'widget_scripts'] );

			add_filter( 'single_template', [ $this, 'load_canvas_template' ] );

            add_action( 'elementor/element/wp-page/document_settings/after_section_end', [ $this,'rasm_add_elementor_page_settings_controls' ],10,2 );

		}

		public function widget_scripts( ) {
			wp_enqueue_script( 'rasm-core',RASM_PLUGDIRURI.'assets/js/rasm-core.js',array( 'jquery' ),'1.0',true );
		}


        public function rasm_add_elementor_page_settings_controls( \Elementor\Core\DocumentTypes\Page $page ){

			$page->start_controls_section(
                'rasm_header_option',
                [
                    'label'     => __( 'Header Option', 'rasm' ),
                    'tab'       => \Elementor\Controls_Manager::TAB_SETTINGS,
                ]
            );


            $page->add_control(
                'rasm_header_style',
                [
                    'label'     => __( 'Header Option', 'rasm' ),
                    'type'      => \Elementor\Controls_Manager::SELECT,
                    'options'   => [
    					'prebuilt'             => __( 'Pre Built', 'rasm' ),
    					'header_builder'       => __( 'Header Builder', 'rasm' ),
    				],
                    'default'   => 'prebuilt',
                ]
			);

            $page->add_control(
                'rasm_header_builder_option',
                [
                    'label'     => __( 'Header Name', 'rasm' ),
                    'type'      => \Elementor\Controls_Manager::SELECT,
                    'options'   => $this->rasm_header_choose_option(),
                    'condition' => [ 'rasm_header_style' => 'header_builder'],
                    'default'	=> ''
                ]
            );

            $page->end_controls_section();

            $page->start_controls_section(
                'rasm_footer_option',
                [
                    'label'     => __( 'Footer Option', 'rasm' ),
                    'tab'       => \Elementor\Controls_Manager::TAB_SETTINGS,
                ]
            );
            $page->add_control(
    			'rasm_footer_choice',
    			[
    				'label'         => __( 'Enable Footer?', 'rasm' ),
    				'type'          => \Elementor\Controls_Manager::SWITCHER,
    				'label_on'      => __( 'Yes', 'rasm' ),
    				'label_off'     => __( 'No', 'rasm' ),
    				'return_value'  => 'yes',
    				'default'       => 'yes',
    			]
    		);
            $page->add_control(
                'rasm_footer_style',
                [
                    'label'     => __( 'Footer Style', 'rasm' ),
                    'type'      => \Elementor\Controls_Manager::SELECT,
                    'options'   => [
    					'prebuilt'             => __( 'Pre Built', 'rasm' ),
    					'footer_builder'       => __( 'Footer Builder', 'rasm' ),
    				],
                    'default'   => 'prebuilt',
                    'condition' => [ 'rasm_footer_choice' => 'yes' ],
                ]
            );
            $page->add_control(
                'rasm_footer_builder_option',
                [
                    'label'     => __( 'Footer Name', 'rasm' ),
                    'type'      => \Elementor\Controls_Manager::SELECT,
                    'options'   => $this->rasm_footer_build_choose_option(),
                    'condition' => [ 'rasm_footer_style' => 'footer_builder','rasm_footer_choice' => 'yes' ],
                    'default'	=> ''
                ]
            );

			$page->end_controls_section();

        }

		public function register_settings_menus(){
			add_menu_page(
				esc_html__( 'Rasm Builder', 'rasm' ),
            	esc_html__( 'Rasm Builder', 'rasm' ),
				'manage_options',
				'rasm',
				[$this,'register_settings_contents__settings'],
				'dashicons-admin-site',
				2
			);

			add_submenu_page('rasm', esc_html__('Footer Builder', 'rasm'), esc_html__('Footer Builder', 'rasm'), 'manage_options', 'edit.php?post_type=rasm_footerbuild');
			add_submenu_page('rasm', esc_html__('Header Builder', 'rasm'), esc_html__('Header Builder', 'rasm'), 'manage_options', 'edit.php?post_type=rasm_header');
			add_submenu_page('rasm', esc_html__('Tab Builder', 'rasm'), esc_html__('Tab Builder', 'rasm'), 'manage_options', 'edit.php?post_type=rasm_tab_builder');
		}

		// Callback Function
		public function register_settings_contents__settings(){
            echo '<h2>';
			    echo esc_html__( 'Welcome To Header And Footer Builder Of This Theme','rasm' );
            echo '</h2>';
		}

		public function post_type() {

			$labels = array(
				'name'               => __( 'Footer', 'rasm' ),
				'singular_name'      => __( 'Footer', 'rasm' ),
				'menu_name'          => __( 'Rasm Footer Builder', 'rasm' ),
				'name_admin_bar'     => __( 'Footer', 'rasm' ),
				'add_new'            => __( 'Add New', 'rasm' ),
				'add_new_item'       => __( 'Add New Footer', 'rasm' ),
				'new_item'           => __( 'New Footer', 'rasm' ),
				'edit_item'          => __( 'Edit Footer', 'rasm' ),
				'view_item'          => __( 'View Footer', 'rasm' ),
				'all_items'          => __( 'All Footer', 'rasm' ),
				'search_items'       => __( 'Search Footer', 'rasm' ),
				'parent_item_colon'  => __( 'Parent Footer:', 'rasm' ),
				'not_found'          => __( 'No Footer found.', 'rasm' ),
				'not_found_in_trash' => __( 'No Footer found in Trash.', 'rasm' ),
			);

			$args = array(
				'labels'              => $labels,
				'public'              => true,
				'rewrite'             => false,
				'show_ui'             => true,
				'show_in_menu'        => false,
				'show_in_nav_menus'   => false,
				'exclude_from_search' => true,
				'capability_type'     => 'post',
				'hierarchical'        => false,
				'supports'            => array( 'title', 'elementor' ),
			);

			register_post_type( 'rasm_footerbuild', $args );

			$labels = array(
				'name'               => __( 'Header', 'rasm' ),
				'singular_name'      => __( 'Header', 'rasm' ),
				'menu_name'          => __( 'Rasm Header Builder', 'rasm' ),
				'name_admin_bar'     => __( 'Header', 'rasm' ),
				'add_new'            => __( 'Add New', 'rasm' ),
				'add_new_item'       => __( 'Add New Header', 'rasm' ),
				'new_item'           => __( 'New Header', 'rasm' ),
				'edit_item'          => __( 'Edit Header', 'rasm' ),
				'view_item'          => __( 'View Header', 'rasm' ),
				'all_items'          => __( 'All Header', 'rasm' ),
				'search_items'       => __( 'Search Header', 'rasm' ),
				'parent_item_colon'  => __( 'Parent Header:', 'rasm' ),
				'not_found'          => __( 'No Header found.', 'rasm' ),
				'not_found_in_trash' => __( 'No Header found in Trash.', 'rasm' ),
			);

			$args = array(
				'labels'              => $labels,
				'public'              => true,
				'rewrite'             => false,
				'show_ui'             => true,
				'show_in_menu'        => false,
				'show_in_nav_menus'   => false,
				'exclude_from_search' => true,
				'capability_type'     => 'post',
				'hierarchical'        => false,
				'supports'            => array( 'title', 'elementor' ),
			);

			register_post_type( 'rasm_header', $args );

			$labels = array(
				'name'               => __( 'Tab Builder', 'rasm' ),
				'singular_name'      => __( 'Tab Builder', 'rasm' ),
				'menu_name'          => __( 'Gesund Tab Builder', 'rasm' ),
				'name_admin_bar'     => __( 'Tab Builder', 'rasm' ),
				'add_new'            => __( 'Add New', 'rasm' ),
				'add_new_item'       => __( 'Add New Tab Builder', 'rasm' ),
				'new_item'           => __( 'New Tab Builder', 'rasm' ),
				'edit_item'          => __( 'Edit Tab Builder', 'rasm' ),
				'view_item'          => __( 'View Tab Builder', 'rasm' ),
				'all_items'          => __( 'All Tab Builder', 'rasm' ),
				'search_items'       => __( 'Search Tab Builder', 'rasm' ),
				'parent_item_colon'  => __( 'Parent Tab Builder:', 'rasm' ),
				'not_found'          => __( 'No Tab Builder found.', 'rasm' ),
				'not_found_in_trash' => __( 'No Tab Builder found in Trash.', 'rasm' ),
			);

			$args = array(
				'labels'              => $labels,
				'public'              => true,
				'rewrite'             => false,
				'show_ui'             => true,
				'show_in_menu'        => false,
				'show_in_nav_menus'   => false,
				'exclude_from_search' => true,
				'capability_type'     => 'post',
				'hierarchical'        => false,
				'supports'            => array( 'title', 'elementor' ),
			);

			register_post_type( 'rasm_tab_builder', $args );
		}

		function load_canvas_template( $single_template ) {

			global $post;

			if ( 'rasm_footerbuild' == $post->post_type || 'rasm_header' == $post->post_type || 'rasm_tab_build' == $post->post_type ) {

				$elementor_2_0_canvas = ELEMENTOR_PATH . '/modules/page-templates/templates/canvas.php';

				if ( file_exists( $elementor_2_0_canvas ) ) {
					return $elementor_2_0_canvas;
				} else {
					return ELEMENTOR_PATH . '/includes/page-templates/canvas.php';
				}
			}

			return $single_template;
		}

        public function rasm_footer_build_choose_option(){

			$rasm_post_query = new WP_Query( array(
				'post_type'			=> 'rasm_footerbuild',
				'posts_per_page'	    => -1,
			) );

			$rasm_builder_post_title = array();
			$rasm_builder_post_title[''] = __('Select a Footer','rasm');

			while( $rasm_post_query->have_posts() ) {
				$rasm_post_query->the_post();
				$rasm_builder_post_title[ get_the_ID() ] =  get_the_title();
			}
			wp_reset_postdata();

			return $rasm_builder_post_title;

		}

		public function rasm_header_choose_option(){

			$rasm_post_query = new WP_Query( array(
				'post_type'			=> 'rasm_header',
				'posts_per_page'	    => -1,
			) );

			$rasm_builder_post_title = array();
			$rasm_builder_post_title[''] = __('Select a Header','rasm');

			while( $rasm_post_query->have_posts() ) {
				$rasm_post_query->the_post();
				$rasm_builder_post_title[ get_the_ID() ] =  get_the_title();
			}
			wp_reset_postdata();

			return $rasm_builder_post_title;

        }

    }

    $builder_execute = new RasmBuilder();