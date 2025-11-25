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
 * WCU Box Widget .
 *
 */
class Rasm_Products2 extends Widget_Base {

	public function get_name() {
		return 'rasmproducts2';
	}

	public function get_title() {
		return __( 'Products Filter', 'rasm' );
	}


	public function get_icon() {
		return 'th-icon';
    }


	public function get_categories() {
		return [ 'rasm' ];
	}


	protected function register_controls() {

		$this->start_controls_section(
			'galleryes_section',
			[
				'label' 	=> __( 'Products', 'rasm' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
        $this->add_control(
			'layout',
			[
				'label' 		=> __( 'Style', 'rasm' ),
				'type' 			=> Controls_Manager::SELECT,
				'default' 		=> '1',
				'options'		=> [
					'1'  			=> __( 'Style One', 'rasm' ),
					// '2' 			=> __( 'Style Two', 'rasm' ),
				],
			]
		);
		$this->add_control(
			'title',
			[
				'label'     	=> __( 'Title', 'rasm' ),
                'type'      	=> Controls_Manager::TEXTAREA,
                'rows' 			=> 2,
                'default' 		=>  __( 'This is title area', 'rasm'),
			]
        );
        $this->add_control(
			'id',
			[
				'label'     	=> __( 'Give a uniqid()', 'rasm' ),
                'type'      	=> Controls_Manager::TEXTAREA,
                'rows' 			=> 2,
                'default' 		=>  __( 'id-1', 'rasm'),
			]
        );
        

		$this->add_control(
			'product_filter',
			[
				'label' 		=> esc_html__( 'Filter Product', 'rasm' ),
				'type' 			=> \Elementor\Controls_Manager::SELECT,
				'default' 		=> 'noraml',
				'options' 		=> [
					'noraml' 		=> esc_html__( 'Default', 'rasm' ),
					'best_sale'  	=> esc_html__( 'Best-selling', 'rasm' ),
					'on_sale' 		=> esc_html__( 'On Sale', 'rasm' ),
					'top_rated'  	=> esc_html__( 'Top Rated', 'rasm' ),
					'featured'  	=> esc_html__( 'Featured', 'rasm' ),
				],
			]
		);

		$this->add_control(
			'post_limit',
			[
				'label' 		=> esc_html__( 'Post Limit', 'rasm' ),
				'type' 			=> \Elementor\Controls_Manager::TEXT,
				'placeholder'	=> esc_html__( 'Only Numeric Number', 'rasm' ),
			]
		);
		$this->add_control(
			'order',
			[
				'label' 		=> esc_html__( 'Order', 'rasm' ),
				'type' 			=> \Elementor\Controls_Manager::SELECT,
				'default' 		=> 'ASC',
				'options' 		=> [
					'ASC'  			=> esc_html__( 'Ascending', 'rasm' ),
					'DESC' 			=> esc_html__( 'Descending', 'rasm' ),
				],
			]
		);
		$this->add_control(
			'order_by',
			[
				'label' 		=> esc_html__( 'Order By', 'rasm' ),
				'type' 			=> \Elementor\Controls_Manager::SELECT,
				'default' 		=> 'date',
				'options' 		=> [
					'none'  		=> esc_html__( 'None', 'rasm' ),
					'type' 			=> esc_html__( 'Type', 'rasm' ),
					'title' 		=> esc_html__( 'Title', 'rasm' ),
					'name' 			=> esc_html__( 'Name', 'rasm' ),
					'date' 			=> esc_html__( 'Date', 'rasm' ),
				],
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

        if($settings['product_filter'] == 'noraml'):
	        $args = array(
	            'post_type'   => 'product',
	            'post_status'    => 'publish',
	            'posts_per_page'   => esc_attr( $settings['post_limit'] ),
		        'orderby'     => esc_attr( $settings['order_by'] ),
		        'order'       => esc_attr( $settings['order'] ),
	        );
	    elseif($settings['product_filter'] == 'best_sale'):
	    	$args = array(
			    'post_type' => 'product',
			    'post_status'    => 'publish',
			    'meta_key' => 'total_sales',
			    'orderby' => 'meta_value_num',
			    'posts_per_page' => esc_attr( $settings['post_limit'] ),
			);
		elseif($settings['product_filter'] == 'on_sale'):
			$args = array(
			    'post_type'      => 'product',
			    'post_status'    => 'publish',
			    'order'       => esc_attr( $settings['order'] ),
			    'orderby'     => esc_attr( $settings['order_by'] ),
			    'posts_per_page' => esc_attr( $settings['post_limit'] ),
			    'meta_query'     => array(
			        'relation' => 'OR',
			        array( // Simple products type
			            'key'           => '_sale_price',
			            'value'         => 0,
			            'compare'       => '>',
			            'type'          => 'numeric'
			        ),
			        array( // Variable products type
			            'key'           => '_min_variation_sale_price',
			            'value'         => 0,
			            'compare'       => '>',
			            'type'          => 'numeric'
			        )
			    )
			);
		elseif($settings['product_filter'] == 'top_rated'):
			$args = array(
				'posts_per_page' => esc_attr( $settings['post_limit'] ),
				'no_found_rows'  => 1,
				'post_status'    => 'publish',
				'post_type'      => 'product',
				'meta_key'       => '_wc_average_rating',
				'orderby'        => 'meta_value_num',
				'order'          => esc_attr( $settings['order'] ),
				'meta_query'     => WC()->query->get_meta_query(),
				'tax_query'      => WC()->query->get_tax_query(),
			);
		elseif($settings['product_filter'] == 'featured'):	
			$args = array(
			    'post_type'           => 'product',
			    'posts_per_page'      =>  esc_attr( $settings['post_limit'] ),
			    'orderby'             => esc_attr( $settings['order_by'] ),
			    'order'               => esc_attr( $settings['order'] ),
			    'post__in'            => wc_get_featured_product_ids(),
			); 
	    endif;

	    if( ! empty( $settings['product_cats'] ) ) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'product_cat',
                    'field'    => 'slug',
                    'terms'    => $settings['product_cats'],
                ),
            );
        }

        $loop = new WP_Query( $args );

        if( $settings['layout'] == '1' ){

        	echo '<div class="product-shop-slider">';
        		if(!empty( $settings['title'] )){
	                echo '<h4 class="product-title">'.esc_html( $settings['title'] ).'</h4>';
	            }
                echo '<div class="product-shop shopp-slider" id="'.esc_attr( $settings['id'] ).'">';

                    if ( $loop->have_posts() ) {
                    	
			        	while ( $loop->have_posts() ) : $loop->the_post();
			                wc_get_template( 'content-product-4.php' );
			            endwhile;

			        } else {
			            echo __( 'No products found' );
			        }
			        wp_reset_postdata();

                    

                echo '</div>';
                echo '<div class="icon-item"><button data-slick-prev="#'.esc_attr( $settings['id'] ).'" class="price-icon default"><i class="fa-solid fa-angle-down"></i></button></div>';
            echo '</div>';
	    }
	}
}