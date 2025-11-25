<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Border;
use \Elementor\Utils;
/**
 *
 * Blog Post Widget .
 *
 */
class rasm_Blog extends Widget_Base {

	public function get_name() {
		return 'rasmblog';
	}
	public function get_title() {
		return __( 'Blog Post', 'rasm' );
	}
	public function get_icon() {
		return 'th-icon';
    }
	public function get_categories() {
		return [ 'rasm' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'blog_post_section',
			[
				'label' => __( 'Blog Post', 'rasm' ),
				'tab' => Controls_Manager::TAB_CONTENT,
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
					'6' 		=> __( 'Style Six', 'rasm' ),
					'7' 		=> __( 'Style Seven', 'rasm' ),
					'8' 		=> __( 'Style Eight', 'rasm' ),
					'9' 		=> __( 'Style Nine', 'rasm' ),
					'10' 		=> __( 'Style Ten', 'rasm' ),
				],
				'separator' => 'after'
			]
		);
		$this->add_control(
			'icon',
			[
				'label' 		=> __( 'Choose Image', 'rasm' ),
				'type' 			=> Controls_Manager::MEDIA,
				'dynamic' 		=> [
					'active' 		=> true,
				],
				'default' 		=> [
					'url' 			=> Utils::get_placeholder_image_src(),
				],
				'condition'	=> [
					'layout_style' => ['7','8','9']
				]
			]
		); 

        $this->add_control(
			'blog_post_count',
			[
				'label' 	=> __( 'No of Post to show', 'rasm' ),
                'type' 		=> Controls_Manager::NUMBER,
                'min'       => 1,
                'max'       => count( get_posts( array('post_type' => 'post', 'post_status' => 'publish', 'fields' => 'ids', 'posts_per_page' => '-1') ) ),
                'default'  	=> __( '4', 'rasm' )
			]
        );

		$this->add_control(
			'title_count',
			[
				'label' 	=> __( 'Title Length', 'rasm' ),
				'type' 		=> Controls_Manager::TEXT,
				'default'  	=> __( '5', 'rasm' ),
			]
		);

		$this->add_control(
			'con_count',
			[
				'label' 	=> __( 'Excerpt Length', 'rasm' ),
				'type' 		=> Controls_Manager::TEXT,
				'default'  	=> __( '16', 'rasm' ),
			]
		);

        $this->add_control(
			'blog_post_order',
			[
				'label' 	=> __( 'Order', 'rasm' ),
                'type' 		=> Controls_Manager::SELECT,
                'options'   => [
                    'ASC'   	=> __('ASC','rasm'),
                    'DESC'   	=> __('DESC','rasm'),
                ],
                'default'  	=> 'DESC'
			]
        );

        $this->add_control(
			'blog_post_order_by',
			[
				'label' 	=> __( 'Order By', 'rasm' ),
                'type' 		=> Controls_Manager::SELECT,
                'options'   => [
                    'ID'    	=> __( 'ID', 'rasm' ),
                    'author'    => __( 'Author', 'rasm' ),
                    'title'    	=> __( 'Title', 'rasm' ),
                    'date'    	=> __( 'Date', 'rasm' ),
                    'rand'    	=> __( 'Random', 'rasm' ),
                ],
                'default'  	=> 'ID'
			]
        );

        $this->add_control(
			'exclude_cats',
			[
				'label' 		=> __( 'Exclude Categories', 'rasm' ),
                'type' 			=> Controls_Manager::SELECT2,
                'multiple' 		=> true,
				'options' 		=> $this->rasm_get_categories(),
			]
        );

        $this->add_control(
			'exclude_tags',
			[
				'label' 		=> __( 'Exclude Tags', 'rasm' ),
                'type' 			=> Controls_Manager::SELECT2,
                'multiple' 		=> true,
				'options' 		=> $this->rasm_get_tags(),
			]
        );

        $this->add_control(
			'exclude_post_id',
			[
				'label'         => __( 'Exclude Post', 'rasm' ),
                'type'          => Controls_Manager::SELECT2,
                'multiple'      => true,
				'options'       => $this->rasm_post_id(),
			]
        );

        $this->add_control(
			'read_more',
			[
				'label' 	=> __( 'Read More Text', 'rasm' ),
                'type' 		=> Controls_Manager::TEXTAREA,
				'rows'	=> 3,
                'default'  	=> __( 'Read More', 'rasm' ),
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
					'label' => esc_html__( 'Title', 'rasm' ),
				]
			);

			$this->add_control(
				'first_tab_color',
				[
					'label' 		=> __( 'Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th-title a'	=> 'color: {{VALUE}}!important;',
					],
				]
			);
			
			$this->add_control(
				'first_tab_color2',
				[
					'label' 		=> __( 'Hover Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th-title a:hover'	=> 'color: {{VALUE}}!important;',
					],
				]
			);

			$this->add_group_control(
			Group_Control_Typography::get_type(),
					[
					'name' 			=> 'first_tab_typography',
						'label' 		=> __( 'Typography', 'rasm' ),
						'selector' 	=> '{{WRAPPER}} .th-title',
				]
			);

			$this->add_responsive_control(
				'first_tab_margin',
				[
					'label' 		=> __( 'Margin', 'rasm' ),
					'type' 			=> Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em' ],
					'selectors' 	=> [
						'{{WRAPPER}} .th-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
						'{{WRAPPER}} .th-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->end_controls_tab();

			//--------------------secound--------------------//
			$this->start_controls_tab(
				'sec_style_tab',
				[
					'label' => esc_html__( 'Content', 'rasm' ),
					'condition'	=> [
						'layout_style' => ['4']
					]
				]
			);

			$this->add_control(
				'sec_tab_color',
				[
					'label' 		=> __( 'Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th-desc'	=> 'color: {{VALUE}}!important;',
					],
				]
			);

			$this->add_group_control(
			Group_Control_Typography::get_type(),
					[
					'name' 			=> 'sec_tab_typography',
						'label' 		=> __( 'Typography', 'rasm' ),
						'selector' 	=> '{{WRAPPER}} .th-desc',
				]
			);

			$this->add_responsive_control(
				'sec_tab_margin',
				[
					'label' 		=> __( 'Margin', 'rasm' ),
					'type' 			=> Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em' ],
					'selectors' 	=> [
						'{{WRAPPER}} .th-desc' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
						'{{WRAPPER}} .th-desc' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->end_controls_tab();

			//--------------------threth--------------------//
			$this->start_controls_tab(
				'third_style_tab',
				[
					'label' => esc_html__( 'Button', 'rasm' ),
				]
			);

			$this->add_control(
				'third_tab_color',
				[
					'label' 		=> __( 'Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th_btn'	=> '--theme-color: {{VALUE}}!important;',
					],
				]
			);

			$this->add_control(
				'third_tab_bg',
				[
					'label' 		=> __( 'Hover Color', 'rasm' ),
					'type' 			=> Controls_Manager::COLOR,
					'selectors' 	=> [
						'{{WRAPPER}} .th_btn:hover'	=> '--theme-color: {{VALUE}}!important;',
					],
				]
			);

			$this->add_group_control(
			Group_Control_Typography::get_type(),
					[
					'name' 			=> 'third_tab_typography',
						'label' 		=> __( 'Typography', 'rasm' ),
						'selector' 	=> '{{WRAPPER}} .th_btn',
				]
			);

			$this->add_responsive_control(
				'third_tab_margin',
				[
					'label' 		=> __( 'Margin', 'rasm' ),
					'type' 			=> Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em' ],
					'selectors' 	=> [
						'{{WRAPPER}} .th_btn' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->end_controls_tab();

		$this->end_controls_tabs();
		$this->end_controls_section();

    }

    public function rasm_get_categories() {
        $cats = get_terms(array(
            'taxonomy' => 'category',
            'hide_empty' => true,
        ));

        $catarr = [];

        foreach( $cats as $singlecat ) {
            $catarr[$singlecat->term_id] = __($singlecat->name,'rasm');
        }

        return $catarr;
    }

    public function rasm_get_tags() {
        $cats = get_terms(array(
            'taxonomy' => 'post_tag',
            'hide_empty' => true,
        ));

        $catarr = [];

        foreach( $cats as $singlecat ) {
            $catarr[$singlecat->term_id] = __($singlecat->name,'rasm');
        }

        return $catarr;
    }

    // Get Specific Post
    public function rasm_post_id(){
        $args = array(
            'post_type'         => 'post',
            'posts_per_page'    => -1,
        );

        $rasm_post = new WP_Query( $args );

        $postarray = [];

        while( $rasm_post->have_posts() ){
            $rasm_post->the_post();
            $postarray[get_the_Id()] = get_the_title();
        }
        wp_reset_postdata();
        return $postarray;
    }

	protected function render() {

        $settings = $this->get_settings_for_display();
        $exclude_post = $settings['exclude_post_id'];

        if( !empty( $settings['exclude_cats'] ) && empty( $settings['exclude_tags'] ) && empty( $settings['exclude_post_id'] ) ) {
            $args = array(
                'post_type'             => 'post',
                'posts_per_page'        => esc_attr( $settings['blog_post_count'] ),
                'order'                 => esc_attr( $settings['blog_post_order'] ),
                'orderby'               => esc_attr( $settings['blog_post_order_by'] ),
                'ignore_sticky_posts'   => true,
                'category__not_in'      => $settings['exclude_cats']
            );
        } elseif( !empty( $settings['exclude_cats'] ) && !empty( $settings['exclude_tags'] ) && empty( $settings['exclude_post_id'] ) ) {
            $args = array(
                'post_type'             => 'post',
                'posts_per_page'        => esc_attr( $settings['blog_post_count'] ),
                'order'                 => esc_attr( $settings['blog_post_order'] ),
                'orderby'               => esc_attr( $settings['blog_post_order_by'] ),
                'ignore_sticky_posts'   => true,
                'category__not_in'      => $settings['exclude_cats'],
                'tag__not_in'           => $settings['exclude_tags']
            );
        }elseif( !empty( $settings['exclude_cats'] ) && !empty( $settings['exclude_tags'] ) && !empty( $settings['exclude_post_id'] ) ) {
            $args = array(
                'post_type'             => 'post',
                'posts_per_page'        => esc_attr( $settings['blog_post_count'] ),
                'order'                 => esc_attr( $settings['blog_post_order'] ),
                'orderby'               => esc_attr( $settings['blog_post_order_by'] ),
                'ignore_sticky_posts'   => true,
                'category__not_in'      => $settings['exclude_cats'],
                'tag__not_in'           => $settings['exclude_tags'],
                'post__not_in'          => $exclude_post
            );
        } elseif( !empty( $settings['exclude_cats'] ) && empty( $settings['exclude_tags'] ) && !empty( $settings['exclude_post_id'] ) ) {
            $args = array(
                'post_type'             => 'post',
                'posts_per_page'        => esc_attr( $settings['blog_post_count'] ),
                'order'                 => esc_attr( $settings['blog_post_order'] ),
                'orderby'               => esc_attr( $settings['blog_post_order_by'] ),
                'ignore_sticky_posts'   => true,
                'category__not_in'      => $settings['exclude_cats'],
                'post__not_in'          => $exclude_post
            );
        } elseif( empty( $settings['exclude_cats'] ) && !empty( $settings['exclude_tags'] ) && !empty( $settings['exclude_post_id'] ) ) {
            $args = array(
                'post_type'             => 'post',
                'posts_per_page'        => esc_attr( $settings['blog_post_count'] ),
                'order'                 => esc_attr( $settings['blog_post_order'] ),
                'orderby'               => esc_attr( $settings['blog_post_order_by'] ),
                'ignore_sticky_posts'   => true,
                'tag__not_in'           => $settings['exclude_tags'],
                'post__not_in'          => $exclude_post
            );
        } elseif( empty( $settings['exclude_cats'] ) && !empty( $settings['exclude_tags'] ) && empty( $settings['exclude_post_id'] ) ) {
            $args = array(
                'post_type'             => 'post',
                'posts_per_page'        => esc_attr( $settings['blog_post_count'] ),
                'order'                 => esc_attr( $settings['blog_post_order'] ),
                'orderby'               => esc_attr( $settings['blog_post_order_by'] ),
                'ignore_sticky_posts'   => true,
                'tag__not_in'           => $settings['exclude_tags'],
            );
        } elseif( empty( $settings['exclude_cats'] ) && empty( $settings['exclude_tags'] ) && !empty( $settings['exclude_post_id'] ) ) {
            $args = array(
                'post_type'             => 'post',
                'posts_per_page'        => esc_attr( $settings['blog_post_count'] ),
                'order'                 => esc_attr( $settings['blog_post_order'] ),
                'orderby'               => esc_attr( $settings['blog_post_order_by'] ),
                'ignore_sticky_posts'   => true,
                'post__not_in'          => $exclude_post
            );
        } else {
            $args = array(
                'post_type'             => 'post',
                'posts_per_page'        => esc_attr( $settings['blog_post_count'] ),
                'order'                 => esc_attr( $settings['blog_post_order'] ),
                'orderby'               => esc_attr( $settings['blog_post_order_by'] ),
                'ignore_sticky_posts'   => true
            );
        }

    $blogpost = new WP_Query( $args );

    	if( $settings['layout_style'] == '1' ){
	    	echo '<div class="row slider-shadow th-carousel arrow-wrap" id="blogSlide1" data-slide-show="3" data-lg-slide-show="2" data-md-slide-show="2" data-sm-slide-show="1" data-arrows="true">';
	             
	            while( $blogpost->have_posts() ) { $blogpost->the_post();
	        		$categories = get_the_category();
	        		$post_tags = get_the_tags();   

		            echo '<div class="col-md-6 col-xl-4">';
		                echo '<div class="blog-card">';

		                    if(has_post_thumbnail()){
		                        echo '<div class="blog-img">';
		                            the_post_thumbnail('rasm_387X280');
		                        echo '</div>';
		                    }

		                    echo '<div class="blog-card_wrapper">';
		                        echo '<div class="blog-card_date">'.esc_html( get_the_date( 'd' ) ).'<span class="blog-card_month">'.esc_html( get_the_date( 'M, Y' ) ).'</span></div>';
		                        echo '<div class="blog-card-content">';
		                            echo '<div class="blog-meta">';
		                                echo '<a href="'.esc_url( get_author_posts_url( get_the_author_meta('ID') ) ).'"><i class="fa-solid fa-user"></i>'.esc_html__('By ', 'rasm') . esc_html( ucwords( get_the_author()  )).'</a>';

		                                echo '<a href="'. esc_url( get_category_link( $categories[0]->term_id ) ) . '"><i class="fa-solid fa-tags"></i>'.esc_html( $categories[0]->name ).'</a>';
		                            echo '</div>';
		                            if( get_the_title() ){
			                            echo '<h3 class="box-title th-title"><a href="'.esc_url( get_permalink() ).'">'.esc_html( wp_trim_words( get_the_title( ), $settings['title_count'], '' ) ).'</a></h3>';
			                        }
		                            if(!empty($settings['read_more'])){
			                            echo '<a href="'.esc_url( get_permalink() ).'" class="line-btn th_btn">'.esc_html($settings['read_more']).'<i class="fa-solid fa-arrow-right ms-2"></i></a>';
			                        }
		                        echo '</div>';
		                    echo '</div>';
		                echo '</div>';
		            echo '</div>';
		            wp_reset_postdata();
		        }
	            
	        echo '</div>';
	    }elseif( $settings['layout_style'] == '2' ){
	    	echo '<div class="row arrow-wrap slider-shadow th-carousel" id="blogSlide1" data-slide-show="3" data-lg-slide-show="2" data-md-slide-show="2" data-sm-slide-show="1" data-arrows="true">';

                while( $blogpost->have_posts() ) { $blogpost->the_post();
	        		$categories = get_the_category();
	        		$post_tags = get_the_tags();  

	                echo '<div class="col-md-6 col-xl-4">';
	                    echo '<div class="blog-box">';
	                    	if(has_post_thumbnail()){
		                        echo '<div class="blog-img">';
		                            the_post_thumbnail('rasm_387X280');
		                            echo '<div class="blog-wrapper">';
		                                echo '<span class="blog-box_date">'.esc_html( get_the_date( 'd' ) ).'</span>';
		                                echo '<span class="blog-box_month">'.esc_html( get_the_date( 'M, Y' ) ).'</span>';
		                            echo '</div>';
		                        echo '</div>';
		                    }

	                        echo '<div class="blog-box_content">';
	                            echo '<div class="blog-meta">';
	                                echo '<a href="'.esc_url( get_author_posts_url( get_the_author_meta('ID') ) ).'"><i class="fa-regular fa-user"></i>'.esc_html__('Post By ', 'rasm') .' <span class="blog-post">'. esc_html( ucwords( get_the_author()  )).'</span></a>';

	                                if( get_comments_number() > 1 ){
			                            $comment_text = __( 'Comments ', 'dealato' );
			                        }else{
			                            $comment_text = __( 'Comment ', 'dealato' );
			                        }
	                                echo '<a href="'.esc_url( get_comments_link( get_the_ID() ) ).'"><i class="fa-regular fa-comments"></i>'.$comment_text.' ('.esc_html( get_comments_number() ).')</a>';
	                            echo '</div>';
	                            if( get_the_title() ){
		                            echo '<h3 class="box-title"><a href="'.esc_url( get_permalink() ).'">'.esc_html( wp_trim_words( get_the_title( ), $settings['title_count'], '' ) ).'</a></h3>';
		                        }
		                        if(!empty($settings['read_more'])){
		                            echo '<a href="'.esc_url( get_permalink() ).'" class="half-line-btn">'.esc_html($settings['read_more']).'<i class="fa-solid fa-arrow-right ms-2"></i></a>';
		                        }
	                        echo '</div>';
	                    echo '</div>';

	                echo '</div>';
	                wp_reset_postdata();
	            }
            echo '</div>';
	    }elseif( $settings['layout_style'] == '3' ){
	    	echo '<div class="row slider-shadow th-carousel" id="blogSlide3" data-slide-show="2" data-lg-slide-show="2" data-md-slide-show="2" data-sm-slide-show="1" data-arrows="true">';
	    		while( $blogpost->have_posts() ) { $blogpost->the_post();
	        		$categories = get_the_category();
	        		$post_tags = get_the_tags(); 

	                echo '<div class="col-md-6 col-xl-4">';
	                    echo '<div class="blog-grid">';
	                    	if(has_post_thumbnail()){
		                        echo '<div class="blog-img">';
		                            the_post_thumbnail('rasm_595X300');
		                        echo '</div>';
		                    }
	                        echo '<div class="blog-grid-content">';
	                            echo '<div class="blog-meta">';
	                                echo '<a href="'.esc_url( get_author_posts_url( get_the_author_meta('ID') ) ).'"><i class="fas fa-user"></i>'.esc_html__('Post By ', 'rasm') .' '. esc_html( ucwords( get_the_author()  )).' </a>';
	                                echo '<a href="'.esc_url( rasm_blog_date_permalink() ).'"><i class="fa-solid fa-calendar-days"></i>'.esc_html( get_the_date( 'd M, Y' ) ).'</a>';
	                                echo '<a href="'. esc_url( get_category_link( $categories[0]->term_id ) ) . '"><i class="fa-solid fa-tags"></i>'.esc_html( $categories[0]->name ).'</a>';
	                            echo '</div>';
	                            if( get_the_title() ){
		                            echo '<h3 class="box-title"><a href="'.esc_url( get_permalink() ).'">'.esc_html( wp_trim_words( get_the_title( ), $settings['title_count'], '' ) ).'</a></h3>';
		                        }
		                        if(!empty($settings['read_more'])){
		                            echo '<a href="'.esc_url( get_permalink() ).'" class="line-btn">'.esc_html($settings['read_more']).'<i class="fa-solid fa-arrow-right ms-2"></i></a>';
		                        }
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	                wp_reset_postdata();
	            } 
            echo '</div>';
	    }elseif( $settings['layout_style'] == '4' ){
	    	echo '<div class="blog-item-wrap">';
                
                $i = 0;
	    		while( $blogpost->have_posts() ) { $blogpost->the_post();
	        		$categories = get_the_category();
	        		$post_tags = get_the_tags(); 

	        		$i++;

	        		$thumb_size = $i == 1  ? 'rasm_595X428' : 'rasm_245X200';

	                echo '<div class="blog-item wow fadeInLeft">';
	                    if(has_post_thumbnail()){
	                        echo '<div class="blog-img">';
	                            the_post_thumbnail($thumb_size);
	                        echo '</div>';
	                    }
	                    echo '<div class="blog-content">';
	                        echo '<div class="blog-meta">';
	                            echo '<a href="'.esc_url( get_author_posts_url( get_the_author_meta('ID') ) ).'"><i class="fas fa-user"></i>'.esc_html__('Post By ', 'rasm') .' '. esc_html( ucwords( get_the_author()  )).' </a>';
	                            echo '<a href="'.esc_url( rasm_blog_date_permalink() ).'"><i class="fa-solid fa-calendar-days"></i>'.esc_html( get_the_date( 'd M, Y' ) ).'</a>';
	                            echo ' <a href="'. esc_url( get_category_link( $categories[0]->term_id ) ) . '"><i class="fa-solid fa-tags"></i>'.esc_html( $categories[0]->name ).'</a>';
	                        echo '</div>';
	                        if( get_the_title() ){
	                            echo '<h3 class="blog-title"><a href="'.esc_url( get_permalink() ).'">'.esc_html( wp_trim_words( get_the_title( ), $settings['title_count'], '' ) ).'</a></h3>';
	                        }
	                        if(!empty($settings['read_more'])){
		                        echo '<a href="'.esc_url( get_permalink() ).'" class="link-btn">'.esc_html($settings['read_more']).'<i class="fas fa-arrow-right"></i></a>';
		                    }
	                    echo '</div>';
	                echo '</div>';
	                wp_reset_postdata();
	            }
            echo '</div>';
	    }elseif( $settings['layout_style'] == '5' ){
	    	echo '<div class="row slider-shadow th-carousel" id="blogSlide1" data-slide-show="3" data-lg-slide-show="2" data-md-slide-show="2" data-sm-slide-show="1" data-arrows="true">';
                while( $blogpost->have_posts() ) { $blogpost->the_post();
	        		$categories = get_the_category();
	        		$post_tags = get_the_tags(); 
	                echo '<div class="col-md-6 col-xl-4">';
	                    echo '<div class="blog-card-2 style2">';
	                        if(has_post_thumbnail()){
		                        echo '<div class="blog-img">';
		                            the_post_thumbnail('rasm_387X280');
		                        echo '</div>';
		                    }
	                        echo '<div class="blog-card-2_wrapper">';
	                            echo '<div class="blog-wrapp">';
	                               echo ' <p class="blog-date"> '.esc_html( get_the_date( 'd M, Y' ) ).'</p>';
	                            echo '</div>';
	                            echo '<div class="blog-card-2-content">';
	                                echo '<div class="blog-meta">';
	                                    echo '<a href="'.esc_url( get_author_posts_url( get_the_author_meta('ID') ) ).'"><i class="fa-solid fa-user"></i>'.esc_html__('By ', 'rasm') .' '. esc_html( ucwords( get_the_author()  )).'</a>';
	                                    echo '<a href="'. esc_url( get_category_link( $categories[0]->term_id ) ) . '"><i class="fa-solid fa-tags"></i>'.esc_html( $categories[0]->name ).'</a>';
	                                echo '</div>';
	                                echo '<h3 class="box-title"><a href="'.esc_url( get_permalink() ).'">'.esc_html( wp_trim_words( get_the_title( ), $settings['title_count'], '' ) ).'</a></h3>';
	                                echo '<a href="'.esc_url( get_permalink() ).'" class="line-btn">'.esc_html($settings['read_more']).'<i class="fa-solid fa-arrow-right ms-2"></i></a>';
	                            echo '</div>';
	                        echo '</div>';
	                   echo ' </div>';
	                echo '</div>';
	                wp_reset_postdata();
	            }
            echo '</div>';
	    }elseif( $settings['layout_style'] == '6' ){
	    	echo '<div class="row slider-shadow th-carousel" id="blogSlide1" data-slide-show="3" data-lg-slide-show="2" data-md-slide-show="2" data-sm-slide-show="1" data-arrows="true">';
                while( $blogpost->have_posts() ) { $blogpost->the_post();
	        		$categories = get_the_category();
	        		$post_tags = get_the_tags(); 

	                echo '<div class="col-md-6 col-xl-4">';
	                    echo '<div class="blog-block">';
	                        echo '<div class="blog-meta">';
	                            echo '<a href="'.esc_url( get_author_posts_url( get_the_author_meta('ID') ) ).'"><i class="fas fa-tags"></i>'.esc_html__('By ', 'rasm') .' '. esc_html( ucwords( get_the_author()  )).'</a>';
	                            echo '<a href="'.esc_url( get_permalink() ).'"><i class="fas fa-calendar-alt"></i>'.esc_html( get_the_date( 'd M, Y' ) ).'</a>';
	                        echo '</div>';
	                        if(has_post_thumbnail()){
		                        echo '<div class="blog-img">';
		                            the_post_thumbnail('rasm_387X280');
		                        echo '</div>';
		                    }
	                        echo '<div class="blog-content">';
	                            echo '<h3 class="blog-title"><a href="'.esc_url( get_permalink() ).'">'.esc_html( wp_trim_words( get_the_title( ), $settings['title_count'], '' ) ).'</a></h3>';
	                            echo '<a href="'.esc_url( get_permalink() ).'" class="line-btn">'.esc_html($settings['read_more']).'<i class="fas fa-arrow-right"></i></a>';
	                        echo '</div>';
	                    echo '</div>';
	               	echo ' </div>';
                wp_reset_postdata();
	            }

            echo '</div>';
	    }elseif( $settings['layout_style'] == '7' ){
	    	echo '<div class="row slider-shadow th-carousel" id="blogSlide7" data-slide-show="3" data-lg-slide-show="2" data-md-slide-show="2" data-sm-slide-show="1" data-arrows="true">';
	    		while( $blogpost->have_posts() ) { $blogpost->the_post();
	        		$categories = get_the_category();
	        		$post_tags = get_the_tags(); 
	                echo '<div class="col-md-6 col-xl-4">';
	                    echo '<div class="blog-grid style2 wow fadeInLeft">';
	                        if(has_post_thumbnail()){
		                        echo '<div class="blog-img">';
		                            the_post_thumbnail('rasm_387X280');
		                        echo '</div>';
		                    }
	                        echo '<div class="blog-grid-content">';
	                            echo '<div class="blog-meta">';
	                            	echo '<a href="'.esc_url( get_author_posts_url( get_the_author_meta('ID') ) ).'"><i class="fas fa-user"></i>'.esc_html__('By ', 'rasm') .' '. esc_html( ucwords( get_the_author()  )).'</a>';
	                                echo '<a href="'.esc_url( get_permalink() ).'"><i class="fas fa-calendar-alt"></i>'.esc_html( get_the_date( 'd M, Y' ) ).'</a>';
	                            echo '</div>';
	                            echo '<h3 class="box-title"><a href="'.esc_url( get_permalink() ).'">'.esc_html( wp_trim_words( get_the_title( ), $settings['title_count'], '' ) ).'</a></h3>';
	                            echo '<p class="text-white">'.esc_html( wp_trim_words( get_the_content( ), $settings['con_count'], '' ) ).'</p>';
	                            if(!empty($settings['read_more'])){
		                            echo '<a href="'.esc_url( get_permalink() ).'" class="line-btn">'.esc_html($settings['read_more']).'<i class="fa-solid fa-arrow-right ms-2"></i></a>';
		                        }
	                            echo '<div class="blog-shape"><img src="'.esc_url( $settings['icon']['url'] ).'" alt=""></div>';
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	                wp_reset_postdata();
	            }
            echo '</div>';
	    }elseif( $settings['layout_style'] == '8' ){
	    	echo '<div class="row slider-shadow th-carousel" id="blogSlide7" data-slide-show="3" data-lg-slide-show="2" data-md-slide-show="2" data-sm-slide-show="1" data-arrows="true">';

                while( $blogpost->have_posts() ) { $blogpost->the_post();
	        		$categories = get_the_category();
	        		$post_tags = get_the_tags(); 
	                echo '<div class="col-md-6 col-xl-4">';
	                    echo '<div class="blog-grid style4 wow fadeInLeft">';
	                        if(has_post_thumbnail()){
		                        echo '<div class="blog-img">';
		                            the_post_thumbnail('rasm_387X280');
		                        echo '</div>';
		                    }
	                        echo '<div class="blog_icon"><img src="'.esc_url( $settings['icon']['url'] ).'" alt=""></div>';
	                        echo '<div class="blog-grid-content">';
	                            echo '<div class="blog-meta">';
	                            	echo '<a href="'.esc_url( get_author_posts_url( get_the_author_meta('ID') ) ).'"><i class="fas fa-user"></i>'.esc_html__('By ', 'rasm') .' '. esc_html( ucwords( get_the_author()  )).'</a>';
	                                echo '<a href="'.esc_url( get_permalink() ).'"><i class="fas fa-calendar-alt"></i>'.esc_html( get_the_date( 'd M, Y' ) ).'</a>';
	                            echo '</div>';
	                            echo '<h3 class="box-title"><a href="'.esc_url( get_permalink() ).'">'.esc_html( wp_trim_words( get_the_title( ), $settings['title_count'], '' ) ).'</a></h3>';
	                            if(!empty($settings['read_more'])){
		                            echo '<a href="'.esc_url( get_permalink() ).'" class="line-btn">'.esc_html($settings['read_more']).'<i class="fa-solid fa-arrow-right ms-2"></i></a>';
		                        }
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
                wp_reset_postdata();
	            }

            echo '</div>';
	    }elseif( $settings['layout_style'] == '9' ){
	    	echo '<div class="row slider-shadow th-carousel" id="blogSlide1" data-slide-show="3" data-lg-slide-show="2" data-md-slide-show="2" data-sm-slide-show="1" data-arrows="true">';

	    		while( $blogpost->have_posts() ) { $blogpost->the_post();
	        		$categories = get_the_category();
	        		$post_tags = get_the_tags(); 
	                echo '<div class="col-md-6 col-xl-4">';
	                    echo '<div class="blog-box style4 wow fadeInUp">';
	                    	if(has_post_thumbnail()){
		                        echo '<div class="blog-img">';
		                            the_post_thumbnail('rasm_387X280');
		                            echo '<div class="blog-wrapper">';
		                                echo '<span class="blog-box_date">'.esc_html( get_the_date( 'd' ) ).'</span>';
		                                echo '<span class="blog-box_month">'.esc_html( get_the_date( 'M' ) ).'</span>';
		                                echo '<span class="blog-box_year">'.esc_html( get_the_date( 'Y' ) ).'</span>';

		                            echo '</div>';
		                        echo '</div>';
		                    }
	                        echo '<div class="blog-box_content" data-bg-src="'.esc_url( $settings['icon']['url'] ).'">';
	                            echo '<div class="blog-meta">';
	                                echo '<a href="'.esc_url( get_author_posts_url( get_the_author_meta('ID') ) ).'"><i class="fa-regular fa-user"></i>'.esc_html__('By ', 'rasm') .' '. esc_html( ucwords( get_the_author()  )).'</a>';
	                                if( get_comments_number() > 1 ){
			                            $comment_text = __( 'Comments ', 'dealato' );
			                        }else{
			                            $comment_text = __( 'Comment ', 'dealato' );
			                        }
	                                echo '<a href="'.esc_url( get_comments_link( get_the_ID() ) ).'"><i class="fa-regular fa-comments"></i>'.$comment_text.' ('.esc_html( get_comments_number() ).')</a>';
	                            echo '</div>';
	                            echo '<h3 class="box-title"><a href="'.esc_url( get_permalink() ).'">'.esc_html( wp_trim_words( get_the_title( ), $settings['title_count'], '' ) ).'</a></h3>';
	                            if(!empty($settings['read_more'])){
		                            echo '<a href="'.esc_url( get_permalink() ).'" class="half-line-btn">'.esc_html($settings['read_more']).'<i class="fa-solid fa-arrow-right ms-2"></i></a>';
		                        }
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            wp_reset_postdata();
	            }
            echo '</div>';
	    }else{
	    	echo '<div class="row slider-shadow th-carousel" id="blogSlide1" data-slide-show="3" data-lg-slide-show="2" data-md-slide-show="2" data-sm-slide-show="1" data-arrows="true">';
	    		while( $blogpost->have_posts() ) { $blogpost->the_post();
	        		$categories = get_the_category();
	        		$post_tags = get_the_tags(); 
                
	                echo '<div class="col-md-6 col-xl-4">';
	                    echo '<div class="blog-box style5 wow fadeInUp">';
	                    	if(has_post_thumbnail()){
		                        echo '<div class="blog-img">';
		                            the_post_thumbnail('rasm_387X280');
		                            echo '<span class="blog-box_name">'.esc_html( $categories[0]->name ).'</span>';
		                        echo '</div>';
		                    }
	                        echo '<div class="blog-box_content">';
	                            echo '<div class="blog-meta">';
	                                echo '<a href="blog.html"><i class="fa-regular fa-user"></i>'.esc_html__('By ', 'rasm') .' '. esc_html( ucwords( get_the_author()  )).'</a>';
	                                if( get_comments_number() > 1 ){
			                            $comment_text = __( 'Comments ', 'dealato' );
			                        }else{
			                            $comment_text = __( 'Comment ', 'dealato' );
			                        }
	                                echo '<a href="'.esc_url( get_comments_link( get_the_ID() ) ).'"><i class="fa-regular fa-comments"></i>'.$comment_text.' ('.esc_html( get_comments_number() ).')</a>';
	                            echo '</div>';
	                            echo '<h3 class="box-title"><a href="'.esc_url( get_permalink() ).'">'.esc_html( wp_trim_words( get_the_title( ), $settings['title_count'], '' ) ).'</a></h3>';
	                            if(!empty($settings['read_more'])){
		                            echo '<a href="'.esc_url( get_permalink() ).'" class="half-line-btn">'.esc_html($settings['read_more']).'<i class="fa-solid fa-arrow-right ms-2"></i></a>';
		                        }
	                        echo '</div>';
	                    echo '</div>';
	                echo '</div>';
	            }
	            wp_reset_postdata();
            echo '</div>';
	    }
	}
}