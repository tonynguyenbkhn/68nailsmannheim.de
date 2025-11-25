<?php
/**
 * @version  1.0
 * @package  rasm
 * @author   Rasm <
 *
 *
 *
 */

/**************************************
*   Creating Newsletter Widget
***************************************/

class rasm_newsletter_widget extends WP_Widget {
	function __construct() {
		parent::__construct(
    		// Base ID of your widget
    		'rasm_newsletter_widget',
    		// Widget name will appear in UI
    		esc_html__( 'Rasm :: Newsletter', 'rasm' ),
    		// Widget description
    		array(
				'description' 	              => esc_html__( 'Add Newsletter', 'rasm' ),
				'classname'		              => 'widget_newsletter widget footer-widget',
                'customize_selective_refresh' => true,
			)
		);
	}

// This is where the action happens
public function widget( $args, $instance ) {
	$title 			= apply_filters( 'widget_title', $instance['title'] );
	$placeholder 	= apply_filters( 'widget_placeholder', $instance['placeholder'] );
	$desc 	= apply_filters( 'widget_desc', $instance['desc'] );


	// before and after widget arguments are defined by themes
	echo $args['before_widget'];
    if ( ! empty( $title ) ){
        echo $args['before_title'] . $title . $args['after_title'];
    }
    	echo '<div class="newsletter-widget">';
            echo '<p class="md-10">'.esc_attr( $desc ).'</p>';
            echo '<div class="footer-search-contact mt-25">';
                echo '<form class="newsletter-widget">';
                    echo '<input class="form-control" type="email" placeholder="'.esc_attr( $placeholder ).'">';
                echo '</form>';
               	echo ' <div class="footer-btn mt-10">';
                    echo '<button type="submit" class="th-btn style3 fw-btn">'.esc_html__( 'Subscribe Now','rasm' ).' <i class="fa-regular fa-arrow-right"></i></button>';
                echo '</div>';
            echo '</div>';
        echo '</div>';
    echo $args['after_widget'];
}

// Widget Backend
public function form( $instance ) {
	//Title
	if ( isset( $instance[ 'title' ] ) ) {
		$title = $instance[ 'title' ];
	}else {
		$title = esc_html__( 'Subscribe Us', 'rasm' );
	}

	// Placeholder Text
	if ( isset( $instance[ 'placeholder' ] ) ) {
		$placeholder = $instance[ 'placeholder' ];
	}else{
		$placeholder = __( 'Your Email Address', 'rasm' );
	}
	if ( isset( $instance[ 'desc' ] ) ) {
		$desc = $instance[ 'desc' ];
	}else{
		$desc = __( 'Fusce varius, dolor tempor interdum tristiquei bibendum service life.', 'rasm' );
	}

// Widget admin form
	?>
	<p>
		<label for="<?php echo $this->get_field_id( 'title' ); ?>">
			<?php
				_e( 'Title:' ,'rasm');
			?>
		</label>
		<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" />
	</p>
	<p>
		<label for="<?php echo $this->get_field_id( 'placeholder' ); ?>">
			<?php
				_e( 'Placeholder:' ,'rasm' );
			?>
		</label>
		<input class="widefat" id="<?php echo $this->get_field_id( 'placeholder' ); ?>" name="<?php echo $this->get_field_name( 'placeholder' ); ?>" type="text" value="<?php echo esc_attr( $placeholder ); ?>" />
	</p>

	<p>
		<label for="<?php echo $this->get_field_id( 'desc' ); ?>">
			<?php
				_e( 'Description:' ,'rasm' );
			?>
		</label>
		<input class="widefat" id="<?php echo $this->get_field_id( 'desc' ); ?>" name="<?php echo $this->get_field_name( 'desc' ); ?>" type="text" value="<?php echo esc_attr( $desc ); ?>" />
	</p>
<?php
	}
// Updating widget replacing old instances with new
public function update( $new_instance, $old_instance ) {
    	$instance 					= array();
    	$instance['title'] 			= ( ! empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
    	$instance['placeholder']  	= ( ! empty( $new_instance['placeholder'] ) ) ? strip_tags( $new_instance['placeholder'] ) : '';
    	$instance['desc']  	= ( ! empty( $new_instance['desc'] ) ) ? strip_tags( $new_instance['desc'] ) : '';

    	return $instance;
	}
} // Class rasm_subscribe_widget ends here


// Register and load the widget
function rasm_newsletter_load_widget() {
	register_widget( 'rasm_newsletter_widget' );
}
add_action( 'widgets_init', 'rasm_newsletter_load_widget' );