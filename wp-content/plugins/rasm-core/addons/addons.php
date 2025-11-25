<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Main Rasm Core Class
 *
 * The main class that initiates and runs the plugin.
 *
 * @since 1.0.0
 */

final class Rasm_Extension {

	/**
	 * Plugin Version
	 *
	 * @since 1.0.0
	 *
	 * @var string The plugin version.
	 */
	const VERSION = '1.0.0';

	/**
	 * Minimum Elementor Version
	 *
	 * @since 1.0.0
	 *
	 * @var string Minimum Elementor version required to run the plugin.
	 */

	const MINIMUM_ELEMENTOR_VERSION = '2.0.0';

	/**
	 * Minimum PHP Version
	 *
	 * @since 1.0.0
	 *
	 * @var string Minimum PHP version required to run the plugin.
	 */
	const MINIMUM_PHP_VERSION = '7.0';


	/**
	 * Instance
	 *
	 * @since 1.0.0
	 *
	 * @access private
	 * @static
	 *
	 * @var Elementor_Test_Extension The single instance of the class.
	 */

	private static $_instance = null;

	/**
	 * Instance
	 *
	 * Ensures only one instance of the class is loaded or can be loaded.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 * @static
	 *
	 * @return Elementor_Test_Extension An instance of the class.
	 */
	public static function instance() {

		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;

	}

	/**
	 * Constructor
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function __construct() {
		add_action( 'plugins_loaded', [ $this, 'init' ] );
	}

	/**
	 * Initialize the plugin
	 *
	 * Load the plugin only after Elementor (and other plugins) are loaded.
	 * Checks for basic plugin requirements, if one check fail don't continue,
	 * if all check have passed load the files required to run the plugin.
	 *
	 * Fired by `plugins_loaded` action hook.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function init() {

		// Check if Elementor installed and activated

		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_missing_main_plugin' ] );
			return;
		}

		// Check for required Elementor version

		if ( ! version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_elementor_version' ] );
			return;
		}

		// Check for required PHP version

		if ( version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_php_version' ] );
			return;
		}


		// Add Plugin actions

		add_action( 'elementor/widgets/register', [ $this, 'init_widgets' ] );


        // Register widget scripts

		add_action( 'elementor/frontend/after_enqueue_scripts', [ $this, 'widget_scripts' ]);


		// Specific Register widget scripts

		// add_action( 'elementor/frontend/after_register_scripts', [ $this, 'rasm_regsiter_widget_scripts' ] );
		// add_action( 'elementor/frontend/before_register_scripts', [ $this, 'rasm_regsiter_widget_scripts' ] );


        // category register

		add_action( 'elementor/elements/categories_registered',[ $this, 'rasm_elementor_widget_categories' ] );
	}

	/**
	 * Admin notice
	 *
	 * Warning when the site doesn't have Elementor installed or activated.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function admin_notice_missing_main_plugin() {

		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor */
			esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'rasm' ),
			'<strong>' . esc_html__( 'Rasm Core', 'rasm' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'rasm' ) . '</strong>'
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	/**
	 * Admin notice
	 *
	 * Warning when the site doesn't have a minimum required Elementor version.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function admin_notice_minimum_elementor_version() {

		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor 3: Required Elementor version */

			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'rasm' ),
			'<strong>' . esc_html__( 'Rasm Core', 'rasm' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'rasm' ) . '</strong>',
			 self::MINIMUM_ELEMENTOR_VERSION
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}
	/**
	 * Admin notice
	 *
	 * Warning when the site doesn't have a minimum required PHP version.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function admin_notice_minimum_php_version() {

		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

		$message = sprintf(

			/* translators: 1: Plugin name 2: PHP 3: Required PHP version */
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'rasm' ),
			'<strong>' . esc_html__( 'Rasm Core', 'rasm' ) . '</strong>',
			'<strong>' . esc_html__( 'PHP', 'rasm' ) . '</strong>',
			 self::MINIMUM_PHP_VERSION
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	/**
	 * Init Widgets
	 *
	 * Include widgets files and register them
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */

	public function init_widgets() {

		$widget_register = \Elementor\Plugin::instance()->widgets_manager;

		// Header Include file & Widget Register
		require_once( RASM_ADDONS . '/header/header.php' );
		$widget_register->register ( new \Rasm_Header() );

		// Include All Widget Files
		foreach($this->Rasm_Include_File() as $widget_file_name){
			require_once( RASM_ADDONS . '/widgets/rasm-'."$widget_file_name".'.php' );
		}

		// All Widget Register
		foreach($this->Rasm_Register_File() as $name){
			$widget_register->register ( $name );
		}
		
	}

	public function Rasm_Include_File(){
		return [
			'banner', 
			'cta', 
			'section-title', 
			'group-image', 
			'animated-shape', 
			'button', 
			'counterup', 
			'shape-divider', 
			'price',
			'blog', 
			'brand-logo', 
			'service', 
			'testimonial', 
			'project', 
			'team', 
			'group-btn', 
			'image', 
			'features', 
			'newsletter', 
			'btn-with-author', 
			'gift-card', 
			'pricing-tab', 
			'contact-form', 
			'faq', 
			'contact-info', 
			'gallery', 
			'about-info', 
			'menu-select', 
			'skill', 
			'video', 
			'products', 
			'wcu', 
			'shop-cart', 
			'product-woo', 
			// 'team-info', 
			// 'contact-form', 
			// 'info-box', 
			// 'portfolio', 
			// 'portfolio-info',
 
			// 'service-tab',
			// 'taxi-service',
			// 'taxi-info',
			// 'download-button',
			// 'arrows', 
			// 'tab-builder', 
			// 'step', 
			// // 'choose', 
		];
	}

	public function Rasm_Register_File(){
		return [
			new \Rasm_Banner() ,
			new \Rasm_Cta(),
			new \Rasm_Section_Title_Widget(),
			new \Rasm_Group_Image(),
			new \Rasm_Animated_Shape(),
			new \Rasm_Button(),
			new \Rasm_Counterup(),
			new \rasm_Shape_Divider(),
			new \Rasm_Price(),
			new \Rasm_Blog(),
			new \Rasm_Brand_Logo(),
			new \Rasm_Service(),
			new \Rasm_Testimonial(),
			new \Rasm_Project(),
			new \Rasm_Team(),
			new \Rasm_Group_Button(),
			new \Rasm_Image(),
			new \Rasm_Features(),
			new \rasm_Newsletter(),
			new \Rasm_Button_Author(),
			new \Rasm_Gift_Card(),
			new \Rasm_Pricing_Tab(),
			new \rasm_Contact_Form(),
			new \Rasm_Faq(),
			new \Rasm_Contact_Info_V2(),
			new \Rasm_Gallery(),
			new \Rasm_About_Info(),
			new \Rasm_Menu(),
			new \rasm_Skill(),
			new \rasm_Video(),
			new \Rasm_Product_Tab(),
			new \Rasm_WCU(),
			new \rasm_Shop_Cart(),
			new \Rasm_Products2(),
			// new \Rasm_Team_info(),
			// new \Rasm_Contact_Info(),
			// new \Rasm_Contact_Form(),
			// new \Rasm_Info_Box(),
			// new \rasm_Portfolio(),
			// new \rasm_Portfolio_Info(),

			// new \Rasm_Service_Tab(),
			// new \Rasm_Taxi_Service(),
			// new \Rasm_Taxi_Info(),
			// new \rasm_Download_Button(),
			// new \Rasm_Arrows(),
			// new \Rasm_Tab_Builder(),
			// new \rasm_Step(),
			// // new \rasm_Choose(),
		];
	}

    public function widget_scripts() {

        wp_enqueue_script(
            'rasm-frontend-script',
            RASM_PLUGDIRURI . 'assets/js/rasm-frontend.js',
            array('jquery'),
            false,
            true
		);

	}


	// public function rasm_regsiter_widget_scripts( ) {

	// 	wp_register_script(
 //            'rasm-tilt',
 //            RASM_PLUGDIRURI . 'assets/js/tilt.jquery.min.js',
 //            array('jquery'),
 //            false,
 //            true
	// 	);
	// }


    function rasm_elementor_widget_categories( $elements_manager ) {

        $elements_manager->add_category(
            'rasm',
            [
                'title' => __( 'Rasm', 'rasm' ),
                'icon' 	=> 'fa fa-plug',
            ]
        );

        $elements_manager->add_category(
            'rasm_footer_elements',
            [
                'title' => __( 'Rasm Footer Elements', 'rasm' ),
                'icon' 	=> 'fa fa-plug',
            ]
		);

		$elements_manager->add_category(
            'rasm_header_elements',
            [
                'title' => __( 'Rasm Header Elements', 'rasm' ),
                'icon' 	=> 'fa fa-plug',
            ]
        );
	}
}

Rasm_Extension::instance();