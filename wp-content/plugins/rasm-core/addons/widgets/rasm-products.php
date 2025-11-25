<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Border;
use \Elementor\Utils;
/**
 *
 * Product Tab Widget .
 *
 */
class Rasm_Product_Tab extends Widget_Base {

	public function get_name() {
		return 'rasmproducttab';
	}

	public function get_title() {
		return __( 'Product', 'rasm' );
	}

	public function get_icon() {
		return 'th-icon';
    }

	public function get_categories() {
		return [ 'rasm' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'product_slider_section',
			[
				'label' 	=> __( 'Product Tab', 'rasm' ),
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
				],
			]
		);
		
		
        $this->add_control(
			'product_count',
			[
				'label' 		=> __( 'Product Count', 'rasm' ),
				'type' 			=> Controls_Manager::NUMBER,
				'min' 			=> 1,
				'max' 			=> 50,
				'step' 			=> 1,
				'default' 		=> 6,
			]
		);

        $this->add_control(
			'product_cats',
			[
				'label' 		=> __( 'Product Categories', 'rasm' ),
                'type' 			=> Controls_Manager::SELECT2,
                'multiple' 		=> true,
                'label_block'   => true,
                'options' 		=> $this->product_cats_get(),
			]
        );

		
		$this->end_controls_section();
		
		
		// ----------------------------title---------------------------- //
		
        $this->start_controls_section(
			'product_title_style_section',
			[
				'label' 	=> __( 'Product Title Style', 'rasm' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );

        $this->add_control(
			'product_title_color',
			[
				'label' 	=> __( 'Product Title Color', 'rasm' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .product-title a' => 'color: {{VALUE}}',
                ],
			]
        );
		
        $this->add_control(
			'product_title_hover_color',
			[
				'label' 	=> __( 'Product Title Hover Color', 'rasm' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .product-title a:hover' => 'color: {{VALUE}}',
                ],
			]
        );


        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'product_title_typography',
				'label' 	=> __( 'Product Title Typography', 'rasm' ),
                'selector' 	=> '{{WRAPPER}} .product-title',
			]
        );

        $this->add_responsive_control(
			'product_title_margin',
			[
				'label' 		=> __( 'Product Title Margin', 'rasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .product-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
        );

        $this->add_responsive_control(
			'product_title_padding',
			[
				'label' 		=> __( 'Product Title Padding', 'rasm' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .product-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
        );

        $this->end_controls_section();
    }

    protected function product_cats_get() {
        $terms = get_terms( array( 'taxonomy' => 'product_cat' ) );
        $term_array = array();
        if ( ! empty( $terms ) && ! is_wp_error( $terms ) ){
            foreach ( $terms as $term ) {
                $term_array[$term->slug] = $term->name;
            }
        }
        return $term_array;
    }

	protected function render() {

        $settings = $this->get_settings_for_display();

        $args = array(
            "posts_per_page"    => $settings['product_count'],
            "post_type"         => "product",
        );
		
		if( ! empty( $settings['product_cats'] ) ) {
			$args['tax_query'] = array(
				array(
					'taxonomy' => 'product_cat',
					'field'    => 'slug',
					'terms'    => $settings['product_cats'],
				),
			);
		}
		
        $prods = new WP_Query( $args );


        	if( $settings['layout_style'] == '1' ){
	        	echo '<div class="row th-carousel arrow-wrap" id="productCarousel" data-slide-show="3" data-lg-slide-show="2" data-md-slide-show="2" data-sm-slide-show="1" data-xs-slide-show="1" data-arrows="true">';
	        		 $counter = 0;
		            while( $prods->have_posts() ) {
		            	$counter++;
		                $prods->the_post();

		                wc_get_template( 'content-product-2.php' ); 

		                wp_reset_postdata();
		            }
	               
	            echo '</div>';
	        }else{
	        	echo '<div class="product-feature_wrapper">';


                    $counter = 0;
		            while( $prods->have_posts() ) {
		            	$counter++;
		                $prods->the_post();

		                wc_get_template( 'content-product-3.php' ); 

		                wp_reset_postdata();
		            }

                echo '</div>';
	        }

	}
}