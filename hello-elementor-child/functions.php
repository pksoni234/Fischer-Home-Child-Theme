<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

// BEGIN ENQUEUE PARENT ACTION
// AUTO GENERATED - Do not modify or remove comment markers above or below:

if ( !function_exists( 'chld_thm_cfg_locale_css' ) ):
    function chld_thm_cfg_locale_css( $uri ){
        if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) )
            $uri = get_template_directory_uri() . '/rtl.css';
        return $uri;
    }
endif;
add_filter( 'locale_stylesheet_uri', 'chld_thm_cfg_locale_css' );

if ( !function_exists( 'chld_thm_cfg_parent_css' ) ):
    function chld_thm_cfg_parent_css() {
        wp_enqueue_style( 'chld_thm_cfg_parent', trailingslashit( get_template_directory_uri() ) . 'style.css', array(  ) );
    }
endif;
add_action( 'wp_enqueue_scripts', 'chld_thm_cfg_parent_css', 10 );

// END ENQUEUE PARENT ACTION
// SLK code starts here

add_shortcode( 'category_filter', 'category_filter_shortcode' );

function category_filter_shortcode( $atts, $content = null ) {
    $output = '<select id="category-filter" style="width: 28%; display: inline-block;"><option value="">All Categories</option>';
    $args = array(  
		'hide_empty' => 0,    
		'exclude' =>array(1,8,14) // desire id
	); 
	$categories = get_categories($args );
	foreach ($categories as $cat) {
        $output .= '<option value="' . esc_attr($cat->slug) . '">' . esc_html($cat->name) . '</option>';
    }
	$output .= '</select><button id="filter_button" style="width: 15%;background:red;color:#fff;">Filter</button>';
	$output .= '<div id="ajax-posts"></div><div class="loader"></div>';

    return $output;
}
// SLK Landing page JS loading
function my_enqueue_ajax_script() {
    wp_enqueue_script('my-ajax-script', get_stylesheet_directory_uri() . '/assets/js/ajax-filter.js', ['jquery'], null, true);
    
	wp_localize_script( 'my-ajax-script', 'loggeduser', array(
         'current_user' => wp_get_current_user(),
		 'tour_checked' => get_user_meta( get_current_user_id(), 'tour_checked', true )
     ) );
	
    // Localize script to make ajaxurl available
    wp_localize_script('my-ajax-script', 'ajaxurl', admin_url('admin-ajax.php'));
}
add_action('wp_enqueue_scripts', 'my_enqueue_ajax_script');

// SLK custom CSS 
function additional_custom_styles() {

    /*Enqueue The Styles*/
    wp_enqueue_style( 'uniquestylesheetid', get_stylesheet_directory_uri() . '/assets/css/custom.css' ); 
	wp_enqueue_style( 'homecss', get_stylesheet_directory_uri() . '/assets/css/home.css' ); 
}
add_action( 'wp_enqueue_scripts', 'additional_custom_styles' );

function my_ajax_filter_posts_by_category() {
    $cat_slug = isset($_POST['category']) ? sanitize_text_field($_POST['category']) : '';

    $args = array(
        'post_type' => 'post',
        'posts_per_page' => 10,
    );

    if (!empty($cat_slug)) {
        $args['category_name'] = $cat_slug;
    }

    $query = new WP_Query($args);

    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post();
			echo '<div class="elementor-element e-con-full e-flex e-con e-child" data-element_type="container">
				<div class="elementor-element elementor-grid-1 elementor-posts--thumbnail-left elementor-posts--align-left elementor-grid-tablet-2 elementor-grid-mobile-1 elementor-widget elementor-widget-posts" data-element_type="widget" data-widget_type="posts.classic">
					<div class="elementor-widget-container">
						<div class="elementor-posts-container elementor-posts elementor-posts--skin-classic elementor-grid elementor-has-item-ratio">
							<article class="elementor-post elementor-grid-item">
							<a class="elementor-post__thumbnail__link" href="' . get_permalink() . '">
								<div class="elementor-post__thumbnail">
									<img srcset="'.get_the_post_thumbnail( get_the_ID(), 'large' ).'" src="'.wp_get_attachment_url(get_post_thumbnail_id(get_the_ID())).'" class="attachment-medium_large size-medium_large wp-image-519" alt="" sizes="(max-width: 768px) 100vw, 768px">
								</div>
							</a>	
							<div class="elementor-post__text">
									<h3 class="elementor-post__title">
										<a href="' . get_permalink() . '" target="&quot;_blank&quot;">
											'.get_the_title().'			
										</a>
									</h3>
									<div class="elementor-post__meta-data pull-left">
										<span class="elementor-post-date">'.get_the_date('M d Y').'</span>
										Category: <span class="elementor-post-avatar">'.wp_get_post_terms(get_the_ID(), 'category')[0]->name.'</span>
									</div>
									<div class="elementor-post__excerpt">
										<p>'.get_the_excerpt().'</p>
									</div>
									<div class="elementor-post__read-more-wrapper">
										<a class="elementor-post__read-more" href="' . get_permalink() . '" tabindex="-1">
											Read More »		
										</a>
									</div>
								</div>
							</article>
						</div>
					</div>
				</div>
			</div>';


        endwhile;
        wp_reset_postdata();
    else :
        echo 'No posts found.';
    endif;

    wp_die(); // required for AJAX
}
add_action('wp_ajax_filter_posts_by_category', 'my_ajax_filter_posts_by_category');
add_action('wp_ajax_nopriv_filter_posts_by_category', 'my_ajax_filter_posts_by_category');
// SLK saving quick links
function my_ajax_save_quicklinks() {
    $userID = get_current_user_id();
    $queryString = $_POST['menu_item'];

    // Parse the query string into an associative array
    parse_str($queryString, $output);

    // Extract the 'ID' array
    $ids = $output['ID'];

    // Convert the array to a comma-separated string
    $menuIDs = implode(',', $ids);

    global $wpdb;

    // $quicklinks_row_by_userID = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM quicklinks_userid_map_table WHERE userID = ".$userID ) );
    $quicklinks_row_by_userID = $wpdb->get_results( "SELECT * FROM quicklinks_userid_map_table WHERE userID = ".$userID );
    if(count($quicklinks_row_by_userID) == 0)
    {
        $wpdb->insert("quicklinks_userid_map_table", array(
            "userID" => $userID,
            "menuIDs" => $menuIDs
        ));
    }else{
        $wpdb->update("quicklinks_userid_map_table", array("menuIDs" => $menuIDs),array('userID'=>$userID));
    } 

    // echo '';
    wp_die(); // required for AJAX
}
add_action('wp_ajax_save_quicklinks', 'my_ajax_save_quicklinks');
add_action('wp_ajax_nopriv_save_quicklinks', 'my_ajax_save_quicklinks');

// Website Tour 
function my_ajax_update_user_tour() {
    $userID = get_current_user_id();
    global $wpdb;
	
	$tour_checked = get_user_meta( $userID, 'tour_checked', true );
	if($tour_checked != 'Yes')
	{
		add_user_meta( $userID , 'tour_checked' , 'Yes' , false ); 	
	}

    echo 'Tour checked';
    wp_die(); // required for AJAX
}
add_action('wp_ajax_update_user_tour', 'my_ajax_update_user_tour');
add_action('wp_ajax_nopriv_update_user_tour', 'my_ajax_update_user_tour');

// Quick links list for landing page 
add_shortcode( 'quicklinks', 'quicklinks_by_login_user' );
function quicklinks_by_login_user() {
    global $wpdb;
	$userID = get_current_user_id();
	 $quicklinks_row_by_userID = $wpdb->get_results( "SELECT * FROM quicklinks_userid_map_table WHERE userID = ".$userID );	
	 $menus = wp_get_nav_menus();
     unset($menus[0]);
	 unset($menus[2]);
	
	 echo '<div class="memoboardcontainer">
			<div class="quicklinkmaintitle"><h1 class="quicklinksubheading">Quick Links</h1><a href="quick-links" class="quicklink_link"><img decoding="async" src="'.content_url().'/uploads/2025/07/Vector-2.png"></a></div>';
	
     if ( $menus ) {
        foreach ( $menus as $menu ) {
            // To get the items of a specific menu (replace 'your_menu_id' with the actual ID)
            $menu_items = wp_get_nav_menu_items($menu->term_id);
			// echo "<pre>";print_r($menu_items);exit;
            $custom_order = explode(',',$quicklinks_row_by_userID[0]->menuIDs);
            $order_lookup = array_flip($custom_order);
            // Sort items based on custom order
            usort($menu_items, function($a, $b) use ($order_lookup) {
                $a_position = isset($order_lookup[$a->ID]) ? $order_lookup[$a->ID] : PHP_INT_MAX;
                $b_position = isset($order_lookup[$b->ID]) ? $order_lookup[$b->ID] : PHP_INT_MAX;
                return $a_position - $b_position;
            });
			echo '<ul class="quicklinksul">';
			if($userID!=0)
            { 
                if ( $menu_items ) {
                    $i=1;
                    foreach ( $menu_items as $menu_item ) {
                        if($i==7) break;
                        // Process each menu item (e.g., display the title and link)
                        // echo '<li id="ID_'.$menu_item->ID.'">'.$menu_item->title.'</li>';
                            $menu_image 	= get_post_meta( $menu_item->ID,  '_menu_list_image', true );
                            $menu_image_id 	= get_post_meta( $menu_item->ID,  '_menu_list_image_id', true );
                            $menu_image_pos = get_post_meta( $menu_item->ID,  '_menu_list_image_position', true );
                            $menu_image_id  = (isset($menu_image_id) ? (int) $menu_image_id : '');
                            echo '<li><a href="' . esc_url($menu_item->url) . '"><span class="smallimage qc_image">'.wp_get_attachment_image( $menu_image_id, array('25', '25'), false, array( 'alt' => esc_attr($image_alt), 'loading'=>'lazy' ) ). '</span><span class="qc_font">'.mb_strimwidth($menu_item->title, 0, 20, '...').'</span>'.'</a></li>';
                    $i++;}
                }
            }else{
                echo '<li>Please login to display quicklinks</li>';
            }
			echo '</ul>';
        }
    }
	echo '</div>';
}

add_shortcode( 'quicklinks_new', 'quicklinks_by_login_user_new' );
function quicklinks_by_login_user_new() {
    global $wpdb;
	$userID = get_current_user_id();
	 $quicklinks_row_by_userID = $wpdb->get_results( "SELECT * FROM quicklinks_userid_map_table WHERE userID = ".$userID );	
	 $menus = wp_get_nav_menus();
     unset($menus[0]);
	 unset($menus[2]);
	
	echo '<div class="card-header">
            <div class="card-header-left">
				<h3>Quick Links</h3>
			</div>
            <a href="quick-links">Edit</a>
          </div>';
		  if ( $menus ) {
			foreach ( $menus as $menu ) {
				// To get the items of a specific menu (replace 'your_menu_id' with the actual ID)
				$menu_items = wp_get_nav_menu_items($menu->term_id);
				// echo "<pre>";print_r($menu_items);exit;
				$custom_order = explode(',',$quicklinks_row_by_userID[0]->menuIDs);
				$order_lookup = array_flip($custom_order);
				// Sort items based on custom order
				usort($menu_items, function($a, $b) use ($order_lookup) {
					$a_position = isset($order_lookup[$a->ID]) ? $order_lookup[$a->ID] : PHP_INT_MAX;
					$b_position = isset($order_lookup[$b->ID]) ? $order_lookup[$b->ID] : PHP_INT_MAX;
					return $a_position - $b_position;
				});
				echo '<div class="links-grid">';
				if($userID!=0)
				{ 
					if ( $menu_items ) {
						$i=1;
						foreach ( $menu_items as $menu_item ) {
							if($i==9) break;
							// Process each menu item (e.g., display the title and link)
							// echo '<li id="ID_'.$menu_item->ID.'">'.$menu_item->title.'</li>';
								$menu_image 	= get_post_meta( $menu_item->ID,  '_menu_list_image', true );
								$menu_image_id 	= get_post_meta( $menu_item->ID,  '_menu_list_image_id', true );
								$menu_image_pos = get_post_meta( $menu_item->ID,  '_menu_list_image_position', true );
								$menu_image_id  = (isset($menu_image_id) ? (int) $menu_image_id : '');
								// echo '<li><a href="' . esc_url($menu_item->url) . '"><span class="smallimage qc_image">'.wp_get_attachment_image( $menu_image_id, array('25', '25'), false, array( 'alt' => esc_attr($image_alt), 'loading'=>'lazy' ) ). '</span><span class="qc_font">'.mb_strimwidth($menu_item->title, 0, 20, '...').'</span>'.'</a></li>';
								echo '<div class="link-item">
									<a target="_blank" href="' . esc_url($menu_item->url) . '">'.wp_get_attachment_image( $menu_image_id, '', false, array( 'alt' => esc_attr($image_alt), 'loading'=>'lazy' ) ).'
									<span class="menu-title" data-fulltitle="'.esc_attr($menu_item->title).'">
										'. mb_strimwidth($menu_item->title, 0, 15, '...').'
									</span>

									</a>
								</div>';
						$i++;}
					}
				}else{
					echo '<li>Please login to display quicklinks</li>';
				}
				echo '</div>';
			}
		}
}

//Add Custom scripts in Admin for seting image in menus
function wmi_custom_script(){

	//Script
	wp_enqueue_script( 'wmi-admin-script', get_stylesheet_directory_uri() . '/assets/js/wmi-admin-script.js', ['jquery'], null, true );
	wp_localize_script( 'wmi-admin-script', 'deleteimg_ajax', 
		array( 
			'ajax_url'  => admin_url('admin-ajax.php'),
			'nonce'     => wp_create_nonce('wmi_img_nonce'),
			'edit_img'  => esc_url( get_stylesheet_directory_uri() . '/assets/images/edit-icon.svg'  ),
        	'deleteimg' => esc_url( get_stylesheet_directory_uri() . '/assets/images/delete-icon.svg' )
		) 
	);

	//Style
	wp_enqueue_style( 'wmi-admin-style', get_stylesheet_directory_uri() . '/assets/css/wmi-style.css', [], null, 'all');

	if (is_admin()){
	    wp_enqueue_media ();
	}
}
add_action( 'admin_enqueue_scripts', 'wmi_custom_script' );


//Update menu custom field
add_action( 'wp_update_nav_menu_item', 'wmi_update_custom_img_field', 10, 3 );
function wmi_update_custom_img_field( $menu_id, $menu_item_db_id, $args ) {

	// Verify this came from our screen and with proper authorization.
	$nonce_val = isset($_POST['_menu_list_image_nonce_name']) ? sanitize_text_field( wp_unslash( $_POST['_menu_list_image_nonce_name'] ) ) : '';

	$menu_item_image 		= isset($_REQUEST['menu-item-image']) 		 ?	array_map( 'esc_url_raw', wp_unslash($_REQUEST['menu-item-image'])) : '';
	$menu_item_img_position = isset($_REQUEST['menu-item-img-position']) ? 	array_map( 'sanitize_text_field', wp_unslash($_REQUEST['menu-item-img-position']) ) : '';
	$menu_item_id 			= isset($_REQUEST['menu-item-id']) 			 ? 	array_map( 'absint', wp_unslash($_REQUEST['menu-item-id'])) : '';

	if ( ! isset( $nonce_val ) || ! wp_verify_nonce( $nonce_val, 'menu_list_image_nonce' ) ) {
		return $menu_id;
	}

	if ( ! current_user_can('manage_options') ) {
		return $menu_id;
    }

    if ( is_array($menu_item_image) || is_array($menu_item_img_position) ) {
		
        $image_value 	= isset($menu_item_image[$menu_item_db_id]) 		? sanitize_text_field( wp_unslash( $menu_item_image[$menu_item_db_id] ) ) 		 : '';
        $image_id 		= isset($menu_item_id[$menu_item_db_id]) 			? sanitize_text_field( wp_unslash( $menu_item_id[$menu_item_db_id] ) ) 			 : '';
        $image_position = isset($menu_item_img_position[$menu_item_db_id]) 	? sanitize_text_field( wp_unslash( $menu_item_img_position[$menu_item_db_id] ) ) : '';
		
		if ( $image_value && $image_id ) {
        	update_post_meta( $menu_item_db_id,  '_menu_list_image', 			$image_value 	);
        	update_post_meta( $menu_item_db_id,  '_menu_list_image_id', 		$image_id 		);
        	update_post_meta( $menu_item_db_id,  '_menu_list_image_position', 	$image_position );
        }
    }
}

//Add menu custom field
function wmi_customfield_menu_image( $item_id, $item ) {
	wp_nonce_field( 'menu_list_image_nonce', '_menu_list_image_nonce_name' );
	$menu_image 		 = get_post_meta( $item_id, '_menu_list_image', 			true );
	$menu_image_id 		 = get_post_meta( $item_id, '_menu_list_image_id', 			true );
	$menu_image_position = get_post_meta( $item_id, '_menu_list_image_position',	true );
	$menu_image_id  	 = (isset($menu_image_id) ? (int) $menu_image_id : '');

	if(!empty($menu_image_id)){
		$image_alt = get_post_meta($menu_image_id, '_wp_attachment_image_alt', true);
		$image_alt = !empty($image_alt) ? $image_alt : basename($menu_image);
	} else {
		$image_alt = basename($menu_image);
	} 
	?>
	<div class="field-custom_menu_meta" style="margin: 5px 0;">
		<div class="menu-img">
		    <p><?php esc_html_e( 'Image', 'wp-menu-image' ); ?></p>
			<?php if($menu_image){ ?>
				<div class="menu-img-block menu-block-<?php echo esc_attr($item_id); ?>">
					<ul class="menu-actions">
						<li>
							<a href="javascript:void(0);" class="edit-btn" id="upload-image-<?php echo esc_attr($item_id); ?>"  data-id="<?php echo esc_attr($item_id); ?>">
								<?php /*  <img src="<?php echo esc_url( WMI_MENU_IMG_URL . 'assets/images/edit-icon.svg' ); ?>" alt="edit"> */  ?>
							</a>
						</li>
						<li>
							<a href="javascript:void(0);" class="close-btn" data-id="<?php echo esc_attr($item_id); ?>">
								<?php /* <img src="<?php echo esc_url(WMI_MENU_IMG_URL . 'assets/images/delete-icon.svg'); ?>" alt="delete">  */ ?>
							</a>
						</li>
					</ul>
				    <img class="menu-image upload-image-<?php echo esc_attr($item_id); ?>" src="<?php echo esc_url($menu_image); ?>" alt="<?php echo esc_attr($image_alt); ?>" width="120" height="120">
				</div>
			<?php } ?>
			<input class="widefat custom_media_url img_txt-<?php echo esc_attr($item_id); ?>" id="edit-menu-item-image-<?php echo esc_attr($item_id); ?>" name="menu-item-image[<?php echo esc_attr($item_id); ?>]" type="hidden" value="<?php echo esc_attr($menu_image); ?>">
			<input class="widefat custom_media_id img_id-<?php echo esc_attr($item_id); ?>" id="edit-menu-item-id-<?php echo esc_attr($item_id); ?>" name="menu-item-id[<?php echo esc_attr($item_id); ?>]" type="hidden" value="<?php echo esc_attr($menu_image_id); ?>">
			<input type="button" class="button upload-image widefat" data-id="<?php echo esc_attr($item_id); ?>" id="upload-image-<?php echo esc_attr($item_id); ?>" value="Upload Image" style="margin-top:5px;" />
		</div>
		<div class="img-position" style="margin: 5px 0;">
			<p><?php esc_html_e( 'Image Position', 'wp-menu-image' ); ?></p>
			<label>
				<input type="radio" name="menu-item-img-position[<?php echo esc_attr($item_id); ?>]" value="before" <?php if( esc_attr($menu_image_position) == 'before'){ ?>checked <?php }else{ echo 'checked'; } ?>>
				<span><?php esc_html_e( 'Before', 'wp-menu-image' ); ?></span>
			</label>
			<label>
				<input type="radio" name="menu-item-img-position[<?php echo esc_attr($item_id); ?>]" value="after" <?php if( esc_attr($menu_image_position) == 'after'){ echo 'checked'; } ?>>
				<span><?php esc_html_e( 'After', 'wp-menu-image' ); ?></span>
			</label>
		</div>
	</div>
	<?php
}
add_action( 'wp_nav_menu_item_custom_fields', 'wmi_customfield_menu_image', 10, 2 );

//Display Image in Menu
function wmi_display_img_menu( $title, $item, $args, $depth ) {

	$menu_image 	= get_post_meta( $item->ID,  '_menu_list_image', true );
	$menu_image_id 	= get_post_meta( $item->ID,  '_menu_list_image_id', true );
	$menu_image_pos = get_post_meta( $item->ID,  '_menu_list_image_position', true );
	$menu_image_id  = (isset($menu_image_id) ? (int) $menu_image_id : '');

	if(!empty($menu_image_id) ){
		$image_alt  = get_post_meta($menu_image_id, '_wp_attachment_image_alt', true);
		$image_alt  = !empty($image_alt) ? $image_alt : basename($menu_image);
	} else {
		$image_alt  = basename($menu_image);
	}

	if ( $menu_image_id ) {
		$get_menu_image = wp_get_attachment_image( $menu_image_id, array('25', '25'), false, array( 'alt' => esc_attr($image_alt), 'loading'=>'lazy' ) );
	}

	if($menu_image){
		if ($menu_image_pos == 'after') {
			$title = '<span>'.$title.'</span>'. $get_menu_image;
		} else {
    		$title = $get_menu_image . '<span>'.$title.'</span>';
    	}
    }
    return $title;
}
add_filter( 'nav_menu_item_title', 'wmi_display_img_menu', 10, 4 );

//Add class in menu items
add_filter('nav_menu_css_class' , 'wmi_add_custom_class' , 10 , 2);
function wmi_add_custom_class($classes, $item){
	$menu_image_pos = get_post_meta( $item->ID, '_menu_list_image_position', true );
	$classes[] = 'wp-menu-img';
	if($menu_image_pos == 'after'){
		$classes[] = 'wp-menu-img-after';	
	}else{
    	$classes[] = 'wp-menu-img-before';
    }
    return $classes;
}


//Delete Image in Menu
add_action('wp_ajax_del_img', 'wmi_delete_img_menu');  // For logged-in users
// add_action('wp_ajax_nopriv_del_img', 'wmi_delete_img_menu');
function wmi_delete_img_menu(){

	$nonce = isset($_POST['nonce']) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';

	// Verify nonce for CSRF protection
	if ( ! isset($nonce) || ! wp_verify_nonce( $nonce, 'wmi_img_nonce' ) ) {
		$message = esc_html__('Invalid nonce','wp-menu-image');
		$response = array('message' => $message);
		wp_send_json_error($response);
        wp_die();
    }

	// Check user capability
	if ( ! current_user_can('manage_options') ) {
		$message = esc_html__('Unauthorized action','wp-menu-image');
		$response = array('message' => $message);
		wp_send_json_error($response);
        wp_die();
    }

	// Sanitize and process the menu ID
    $menu_id = ( isset($_POST['menu_id']) ? sanitize_text_field( wp_unslash($_POST['menu_id'])) : 0);

	if ( $menu_id ) {

		// Delete the Post meta from the Menu
		delete_post_meta( $menu_id, '_menu_list_image' );
		update_post_meta( $menu_id, '_menu_list_image_position', 'before' );

		$message = esc_html__('Image deleted','wp-menu-image');
		$response = array('message' => $message);
		wp_send_json_success($response);

	} else {
		$message = esc_html__('Invalid menu ID','wp-menu-image');
		$response = array('message' => $message);
		wp_send_json_error($response);
	}

	wp_die();
}

// Memoboard listing
add_shortcode( 'memoboard', 'get_memoboard' );
function get_memoboard() {
    global $wpdb;
	$args = array(
        'post_type' => 'post',
        'posts_per_page' => -1,
    );
	$cat_slug = 'memo-board';
    if (!empty($cat_slug)) {
        $args['category_name'] = $cat_slug;
    }

	$category_id = 13;
    $category_link = get_category_link( $category_id );

    $query = new WP_Query($args);

    echo '<div class="memoboardcontainer">
    <div class="memoboardmaintitle">
		<img src="'.content_url().'/uploads/2025/07/Megaphone.jpg">
		<a href="'.$category_link.'" class="arrow2"><h1 class="memoboardsubheading">'.get_cat_name($category_id).'</h1></a>
	</div>';	
	echo '<div class="memoboardmaincontainer">';
	if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post();
		$post_tags = wp_get_post_tags(get_the_ID());
		echo '<h2 class="memoboardsubtitle"><a href="'.get_permalink().'">'.get_the_title().'</a></h2>
		<p class="memoboarddesc">'.mb_strimwidth(get_the_excerpt(), 0, 200, '...').'</p>
    	<div class="tags">';
		if ($post_tags) {
			foreach($post_tags as $tag) {
				echo '<div class="tag">
					<span>'.$tag->name.'</span>
				</div>';
			}
		}
		echo '</div>';
		echo '<hr class="hrline">';
		endwhile;
		wp_reset_postdata();
	else :
		echo 'No posts found.';
	endif;
	echo '</div></div>';
}

add_shortcode( 'memoboard_new', 'get_memoboard_new' );
function get_memoboard_new() {
    global $wpdb;
	$args = array(
        'post_type' => 'post',
        'posts_per_page' => 3,
    );
	$cat_slug = 'memo-board';
    // if (!empty($cat_slug)) {
    //     // $args['category_name'] = $cat_slug;
    // }

	$user = wp_get_current_user();

	if ( in_array('administrator', $user->roles) ) {
		$args['category_name'] = $cat_slug;
	}

    // print_r($user);exit;
	
    if ( in_array('executive', $user->roles) ) {
		$args['category_name'] = $cat_slug;
	} // executives see all

    if ( in_array('accounting', $user->roles) ) {
		// $query->set('category_name', 'accounting');
        $args['category_name'] = $cat_slug;
		$args['category_name'] = 'accounting';
    }

    if ( in_array('division_atlanta', $user->roles) ) {
        // $query->set('category_name', 'atlanta');
        $args['category_name'] = $cat_slug;
		$args['category_name'] = 'atlanta';
    }

    if ( in_array('division_newyork', $user->roles) ) {
        // $query->set('category_name', 'new-york');
        $args['category_name'] = $cat_slug;
		$args['category_name'] = 'new-york';
    }

    // Default: no access
    // $query->set('post__in', [0]);

	$category_id = 13;
    $category_link = get_category_link( $category_id );
    $query = new WP_Query($args);
	echo '<div class="card-header">
			<div class="card-header-left">
				<img src="'.home_url().'/wp-content/uploads/2025/08/memoboard.png" alt="Memo">
				<h3>'.get_cat_name($category_id).'</h3>
			</div>
     		<a href="'.$category_link.'">View More</a>
    	</div>';
		if ($query->have_posts()) :
			while ($query->have_posts()) : $query->the_post();
			$post_tags = wp_get_post_tags(get_the_ID());
			echo '<div class="memo-item red-border"><div class="memo-content">
				<h3 class="memo-title"><a href="'.get_permalink().'">'.get_the_title().'</a></h3>
				<p class="memo-text">'.mb_strimwidth(get_the_excerpt(), 0, 200, '...').'</p>
				<div class="memo-tags">';
				if ($post_tags) {
					foreach($post_tags as $tag) {
						echo '<span class="memo-tag">'.$tag->name.'</span>';
					}
				}
				echo '</div>
			</div>
			<a href="'.get_permalink().'" class="memo-link">View Details</a>';
			echo '</div>';
			endwhile;
			wp_reset_postdata();
			else :
				echo 'No posts found.';
			endif;
}


add_shortcode( 'fischer_feed', 'get_fischer_feed' );

function get_fischer_feed() {
    global $wpdb;
	$args = array(
        'post_type' => 'post',
        'posts_per_page' => -1,
    );

	$category_id = 11;
    $category_link = get_category_link( $category_id );
	
    echo '<div class="fischer_feed_container">
		<div class="announcementsmaintitle">
			<a href="'.$category_link.'" class="arrow2"><h1 class="announcementssubheading">'.get_cat_name($category_id).'</h1></a>
		</div>	
		<div class="fischertabs">
			<div class="tab-titles">
				<button class="tab-title active" data-tab="2">'.get_cat_name(17).'</button>
				<button class="tab-title" data-tab="3">'.get_cat_name(18).'</button>
				<button class="tab-title" data-tab="4">'.get_cat_name(19).'</button>
				<button class="tab-title" data-tab="5">'.get_cat_name(24).'</button>
			</div>
			<div class="tab-content">
				<div class="tab-pane" data-tab="1">
					<ul class="image-text-list">';
					$args = [
						'category_name'  => 'the-fischer-feed,company-news,industry_news,product', // comma‑separated slugs = posts in any
						'posts_per_page' => 5
					];
					$query = new WP_Query($args);
					if ($query->have_posts()) :
						$i=1;
						while ($query->have_posts()) : $query->the_post();
						$excerpt = get_the_excerpt();

						// Set the desired character length
						$length = 70;

						// Trim the excerpt to the specified character length
						$trimmed_excerpt = (strlen($excerpt) > $length) ? substr($excerpt, 0, $length) . '...' : $excerpt;

						$thumbnail = content_url()."/uploads/2025/0/2025-03-20_10-10-04.jpg";
						if ( has_post_thumbnail() ) {
							$thumbnail = get_the_post_thumbnail_url( get_the_ID(), 'large' );
						}
						$author_id = get_post_field( 'post_author', $post_id );
						$author_firstname = get_the_author_meta( 'first_name', $author_id );
						$author_lastname = get_the_author_meta( 'last_name', $author_id );
						$author_desc = get_the_author_meta( 'designation', $author_id );

						if($i==1)
						{
							echo '<li class="first-item">
								<a href="'.get_permalink().'"><img src="'.$thumbnail.'" alt="Full-Size Image" class="full-size-image"></a>
								<div class="text-below">
								<h3 class="heading"><a href="'.get_permalink().'">'.mb_strimwidth(get_the_title(), 0, 80, '...').'</a></h3>
								<p class="date">'.get_the_date('M d Y').'</p>
								<p class="description">'.$trimmed_excerpt.'</p>
								<p class="author_info">'.$author_firstname.' '.$author_lastname.', '.$author_desc.'</p>
								</div>
							</li>';
						}else{
							echo '<li class="other-item">
								<a href="'.get_permalink().'"><img src="'.$thumbnail.'" alt="Image 2" class="list-image"></a>
								<div class="text-below">
								<h3 class="heading"><a href="'.get_permalink().'">'.get_the_title().'</a></h3>
								<p class="date">'.get_the_date('M d Y').'</p>
								<p class="description">'.$trimmed_excerpt.'</p>
								<p class="author_info">'.$author_firstname.' '.$author_lastname.', '.$author_desc.'</p>
								</div>
							</li>';
						}

						$i++;
						endwhile;
						wp_reset_postdata();
					else :
						echo 'No posts found.';
					endif;
					echo '</ul>';
						
				echo '</div>
				<div class="tab-pane active" data-tab="2">
					<ul class="image-text-list">';
						$args = [
							'category_name'  => 'company-news', // comma‑separated slugs = posts in any
							'posts_per_page' => 5
						];
						$query = new WP_Query($args);
						if ($query->have_posts()) :
							$i=1;
							while ($query->have_posts()) : $query->the_post();
							$excerpt = get_the_excerpt();

							// Set the desired character length
							$length = 70;

							// Trim the excerpt to the specified character length
							$trimmed_excerpt = (strlen($excerpt) > $length) ? substr($excerpt, 0, $length) . '...' : $excerpt;

							$thumbnail = content_url()."/uploads/2025/03/2025-03-20_10-10-04.jpg";
							if ( has_post_thumbnail() ) {
								$thumbnail = get_the_post_thumbnail_url( get_the_ID(), 'large' );
							}

							$author_id = get_post_field( 'post_author', $post_id );
							$author_firstname = get_the_author_meta( 'first_name', $author_id );
							$author_lastname = get_the_author_meta( 'last_name', $author_id );
							$author_desc = get_the_author_meta( 'designation', $author_id );

							if($i==1)
							{
								echo '<li class="first-item">
									<a href="'.get_permalink().'"><img src="'.$thumbnail.'" alt="Full-Size Image" class="full-size-image"></a>
									<div class="text-below">
									<h3 class="heading"><a href="'.get_permalink().'">'.mb_strimwidth(get_the_title(), 0, 80, '...').'</a></h3>
									<p class="date">'.get_the_date('M d Y').'</p>
									<p class="description">'.$trimmed_excerpt.'</p>
									<p class="author_info">'.$author_firstname.' '.$author_lastname.', '.$author_desc.'</p>
									</div>
								</li>';
							}else{
								echo '<li class="other-item">
									<a href="'.get_permalink().'"><img src="'.$thumbnail.'" alt="Image 2" class="list-image"></a>
									<div class="text-below">
									<h3 class="heading"><a href="'.get_permalink().'">'.get_the_title().'</a></h3>
									<p class="date">'.get_the_date('M d Y').'</p>
									<p class="description">'.$trimmed_excerpt.'</p>
									<p class="author_info">'.$author_firstname.' '.$author_lastname.', '.$author_desc.'</p>
									</div>
								</li>';
							}

							$i++;
							endwhile;
							wp_reset_postdata();
						else :
							echo 'No posts found.';
						endif;
						echo '</ul>	
				</div>
				<div class="tab-pane" data-tab="3">
					<ul class="image-text-list">';
						$args = [
							'category_name'  => 'special-announcement', // comma‑separated slugs = posts in any
							'posts_per_page' => 5
						];
						$query = new WP_Query($args);
						if ($query->have_posts()) :
							$i=1;
							while ($query->have_posts()) : $query->the_post();
							$excerpt = get_the_excerpt();

							// Set the desired character length
							$length = 70;

							// Trim the excerpt to the specified character length
							$trimmed_excerpt = (strlen($excerpt) > $length) ? substr($excerpt, 0, $length) . '...' : $excerpt;

							$thumbnail = content_url()."/uploads/2025/03/2025-03-20_10-10-04.jpg";
							if ( has_post_thumbnail() ) {
								$thumbnail = get_the_post_thumbnail_url( get_the_ID(), 'large' );
							}
							$author_id = get_post_field( 'post_author', $post_id );
							$author_firstname = get_the_author_meta( 'first_name', $author_id );
							$author_lastname = get_the_author_meta( 'last_name', $author_id );
							$author_desc = get_the_author_meta( 'designation', $author_id );

							if($i==1)
							{
								echo '<li class="first-item">
									<a href="'.get_permalink().'"><img src="'.$thumbnail.'" alt="Full-Size Image" class="full-size-image"></a>
									<div class="text-below">
									<h3 class="heading"><a href="'.get_permalink().'">'.mb_strimwidth(get_the_title(), 0, 80, '...').'</a></h3>
									<p class="date">'.get_the_date('M d Y').'</p>
									<p class="description">'.$trimmed_excerpt.'</p>
									<p class="author_info">'.$author_firstname.' '.$author_lastname.', '.$author_desc.'</p>
									</div>
								</li>';
							}else{
								echo '<li class="other-item">
									<a href="'.get_permalink().'"><img src="'.$thumbnail.'" alt="Image 2" class="list-image"></a>
									<div class="text-below">
									<h3 class="heading"><a href="'.get_permalink().'">'.get_the_title().'</a></h3>
									<p class="date">'.get_the_date('M d Y').'</p>
									<p class="description">'.$trimmed_excerpt.'</p>
									<p class="author_info">'.$author_firstname.' '.$author_lastname.', '.$author_desc.'</p>
									</div>
								</li>';
							}

							$i++;
							endwhile;
							wp_reset_postdata();
						else :
							echo 'No posts found.';
						endif;
						echo '</ul>	
				</div>
				<div class="tab-pane" data-tab="4">
						<ul class="image-text-list">';
						$args = [
							'category_name'  => 'feature-releases', // comma‑separated slugs = posts in any
							'posts_per_page' => 5
						];
						$query = new WP_Query($args);
						if ($query->have_posts()) :
							$i=1;
							while ($query->have_posts()) : $query->the_post();
							$excerpt = get_the_excerpt();

							// Set the desired character length
							$length = 70;

							// Trim the excerpt to the specified character length
							$trimmed_excerpt = (strlen($excerpt) > $length) ? substr($excerpt, 0, $length) . '...' : $excerpt;

							$thumbnail = content_url()."/uploads/2025/03/2025-03-20_10-10-04.jpg";
							if ( has_post_thumbnail() ) {
								$thumbnail = get_the_post_thumbnail_url( get_the_ID(), 'large' );
							}
							$author_id = get_post_field( 'post_author', $post_id );
							$author_firstname = get_the_author_meta( 'first_name', $author_id );
							$author_lastname = get_the_author_meta( 'last_name', $author_id );
							$author_desc = get_the_author_meta( 'designation', $author_id );

							if($i==1)
							{
								echo '<li class="first-item">
									<a href="'.get_permalink().'"><img src="'.$thumbnail.'" alt="Full-Size Image" class="full-size-image"></a>
									<div class="text-below">
									<h3 class="heading"><a href="'.get_permalink().'">'.mb_strimwidth(get_the_title(), 0, 80, '...').'</a></h3>
									<p class="date">'.get_the_date('M d Y').'</p>
									<p class="description">'.$trimmed_excerpt.'</p>
									<p class="author_info">'.$author_firstname.' '.$author_lastname.', '.$author_desc.'</p>
									</div>
								</li>';
							}else{
								echo '<li class="other-item">
									<a href="'.get_permalink().'"><img src="'.$thumbnail.'" alt="Image 2" class="list-image"></a>
									<div class="text-below">
									<h3 class="heading"><a href="'.get_permalink().'">'.get_the_title().'</a></h3>
									<p class="date">'.get_the_date('M d Y').'</p>
									<p class="description">'.$trimmed_excerpt.'</p>
									<p class="author_info">'.$author_firstname.' '.$author_lastname.', '.$author_desc.'</p>
									</div>
								</li>';
							}

							$i++;
							endwhile;
							wp_reset_postdata();
						else :
							echo 'No posts found.';
						endif;
						echo '</ul>	
				</div>
				<div class="tab-pane" data-tab="5">
						<ul class="image-text-list">';
						$args = [
							'category_name'  => 'system-outage', // comma‑separated slugs = posts in any
							'posts_per_page' => 5
						];
						$query = new WP_Query($args);
						if ($query->have_posts()) :
							$i=1;
							while ($query->have_posts()) : $query->the_post();
							$excerpt = get_the_excerpt();

							// Set the desired character length
							$length = 70;

							// Trim the excerpt to the specified character length
							$trimmed_excerpt = (strlen($excerpt) > $length) ? substr($excerpt, 0, $length) . '...' : $excerpt;

							$thumbnail = content_url()."/uploads/2025/03/2025-03-20_10-10-04.jpg";
							if ( has_post_thumbnail() ) {
								$thumbnail = get_the_post_thumbnail_url( get_the_ID(), 'large' );
							}
							$author_id = get_post_field( 'post_author', $post_id );
							$author_firstname = get_the_author_meta( 'first_name', $author_id );
							$author_lastname = get_the_author_meta( 'last_name', $author_id );
							$author_desc = get_the_author_meta( 'designation', $author_id );

							if($i==1)
							{
								echo '<li class="first-item">
									<a href="'.get_permalink().'"><img src="'.$thumbnail.'" alt="Full-Size Image" class="full-size-image"></a>
									<div class="text-below">
									<h3 class="heading"><a href="'.get_permalink().'">'.mb_strimwidth(get_the_title(), 0, 60, '...').'</a></h3>
									<p class="date">'.get_the_date('M d Y').'</p>
									<p class="description">'.$trimmed_excerpt.'</p>
									<p class="author_info">'.$author_firstname.' '.$author_lastname.', '.$author_desc.'</p>
									</div>
								</li>';
							}else{
								echo '<li class="other-item">
									<a href="'.get_permalink().'"><img src="'.$thumbnail.'" alt="Image 2" class="list-image"></a>
									<div class="text-below">
									<h3 class="heading"><a href="'.get_permalink().'">'.get_the_title().'</a></h3>
									<p class="date">'.get_the_date('M d Y').'</p>
									<p class="description">'.$trimmed_excerpt.'</p>
									<p class="author_info">'.$author_firstname.' '.$author_lastname.', '.$author_desc.'</p>
									</div>
								</li>';
							}

							$i++;
							endwhile;
							wp_reset_postdata();
						else :
							echo 'No posts found.';
						endif;
						echo '</ul>	
				</div>
			</div>
		</div>
	</div>
  <script>
  document.querySelectorAll(".tab-title").forEach(button => {
    button.addEventListener("click", function() {
      const tabId = this.getAttribute("data-tab");

      // Hide all tab panes
      document.querySelectorAll(".tab-pane").forEach(pane => {
        pane.classList.remove("active");
      });

      // Remove active class from all tab titles
      document.querySelectorAll(".tab-title").forEach(title => {
        title.classList.remove("active");
      });

      // Show the clicked tab content
      document.querySelector(`.tab-pane[data-tab="${tabId}"]`).classList.add("active");

      // Activate the clicked tab title
      this.classList.add("active");
    });
  });
</script>
';

}

add_shortcode( 'fischer_feed_new', 'get_fischer_feed_new' );
function get_fischer_feed_new() {
    global $wpdb;
	$args = array(
        'post_type' => 'post',
        'posts_per_page' => -1,
    );

	$category_id = 11;
    $category_link = get_category_link( $category_id );

echo '<div class="card-header">
		<div class="card-header-left">
			<img src="'.home_url().'/wp-content/uploads/2025/08/feed.png" alt="Memo">
			<h3>'.get_cat_name($category_id).'</h3>
		</div>
		<a href="'.$category_link.'">View More</a>
		</div>
        <div class="tabs">
          <button class="active" data-tab="all">ALL</button>
		  <button data-tab="news">'.get_cat_name(17).'</button>
          <button data-tab="announcement">'.get_cat_name(41).'</button>
          <button data-tab="feature">'.get_cat_name(19).'</button>
        </div>
        <div id="all" class="tab-content active">';
		$args = [
			'category_name'  => 'the-fischer-feed', // comma‑separated slugs = posts in any
			'posts_per_page' => 5
		];
		$query = new WP_Query($args);
		if ($query->have_posts()) :
		$i=1;
		while ($query->have_posts()) : $query->the_post();
		$excerpt = get_the_excerpt();
	
		// Set the desired character length
		$length = 170;
	
		// Trim the excerpt to the specified character length
		$trimmed_excerpt = (strlen($excerpt) > $length) ? substr($excerpt, 0, $length) . '...' : $excerpt;
	
		$thumbnail = content_url()."/uploads/2025/0/2025-03-20_10-10-04.jpg";
		if ( has_post_thumbnail() ) {
			$thumbnail = get_the_post_thumbnail_url( get_the_ID(), 'large' );
		}
		$author_id = get_post_field( 'post_author', $post_id );
		$author_firstname = get_the_author_meta( 'first_name', $author_id );
		$author_lastname = get_the_author_meta( 'last_name', $author_id );
		$author_desc = get_the_author_meta( 'designation', $author_id );

			echo '<div class="feed-item">
				<div class="feed-image">
					<img src="'.$thumbnail.'" alt="Event Image">
				</div>
				<div class="feed-content">
					<h3 class="memo-title"><a href="'.get_permalink().'">'.mb_strimwidth(get_the_title(), 0, 80, '...').'</a></h3>
					<div class="date">'.get_the_date('M d Y').' | '.$author_firstname.' '.$author_lastname.', '.$author_desc.'</div>
						<p class="memo-text">'.$trimmed_excerpt.'</p>
				</div>
				<a href="'.get_permalink().'" class="memo-link">View Details</a>
			</div>';
		$i++;
			endwhile;
			wp_reset_postdata();
		else :
			echo 'No posts found.';
		endif;	
		echo '</div>
		<div id="news" class="tab-content">';
		$args = [
			'category_name'  => 'company-news', // comma‑separated slugs = posts in any
			'posts_per_page' => 5
		];
		$query = new WP_Query($args);
		if ($query->have_posts()) :
		$i=1;
		while ($query->have_posts()) : $query->the_post();
		$excerpt = get_the_excerpt();
	
		// Set the desired character length
		$length = 170;
	
		// Trim the excerpt to the specified character length
		$trimmed_excerpt = (strlen($excerpt) > $length) ? substr($excerpt, 0, $length) . '...' : $excerpt;
	
		$thumbnail = content_url()."/uploads/2025/0/2025-03-20_10-10-04.jpg";
		if ( has_post_thumbnail() ) {
			$thumbnail = get_the_post_thumbnail_url( get_the_ID(), 'large' );
		}
		$author_id = get_post_field( 'post_author', $post_id );
		$author_firstname = get_the_author_meta( 'first_name', $author_id );
		$author_lastname = get_the_author_meta( 'last_name', $author_id );
		$author_desc = get_the_author_meta( 'designation', $author_id );

			echo '<div class="feed-item">
				<div class="feed-image">
					<img src="'.$thumbnail.'" alt="Event Image">
				</div>
				<div class="feed-content">
					<h3 class="memo-title"><a href="'.get_permalink().'">'.mb_strimwidth(get_the_title(), 0, 80, '...').'</a></h3>
					<div class="date">'.get_the_date('M d Y').' | '.$author_firstname.' '.$author_lastname.', '.$author_desc.'</div>
						<p class="memo-text">'.$trimmed_excerpt.'</p>
				</div>
				<a href="'.get_permalink().'" class="memo-link">View Details</a>
			</div>';
		$i++;
			endwhile;
			wp_reset_postdata();
		else :
			echo 'No posts found.';
		endif;	
		echo '</div>

		<div id="announcement" class="tab-content">';
		$args = [
			'category_name'  => 'division-news', // comma‑separated slugs = posts in any
			'posts_per_page' => 5
		];
		$query = new WP_Query($args);
		if ($query->have_posts()) :
		$i=1;
		while ($query->have_posts()) : $query->the_post();
		$excerpt = get_the_excerpt();
	
		// Set the desired character length
		$length = 170;
	
		// Trim the excerpt to the specified character length
		$trimmed_excerpt = (strlen($excerpt) > $length) ? substr($excerpt, 0, $length) . '...' : $excerpt;
	
		$thumbnail = content_url()."/uploads/2025/0/2025-03-20_10-10-04.jpg";
		if ( has_post_thumbnail() ) {
			$thumbnail = get_the_post_thumbnail_url( get_the_ID(), 'large' );
		}
		$author_id = get_post_field( 'post_author', $post_id );
		$author_firstname = get_the_author_meta( 'first_name', $author_id );
		$author_lastname = get_the_author_meta( 'last_name', $author_id );
		$author_desc = get_the_author_meta( 'designation', $author_id );

			echo '<div class="feed-item">
				<div class="feed-image">
					<img src="'.$thumbnail.'" alt="Event Image">
				</div>
				<div class="feed-content">
					<h3 class="memo-title"><a href="'.get_permalink().'">'.mb_strimwidth(get_the_title(), 0, 80, '...').'</a></h3>
					<div class="date">'.get_the_date('M d Y').' | '.$author_firstname.' '.$author_lastname.', '.$author_desc.'</div>
						<p class="memo-text">'.$trimmed_excerpt.'</p>
				</div>
				<a href="'.get_permalink().'" class="memo-link">View Details</a>
			</div>';
		$i++;
			endwhile;
			wp_reset_postdata();
		else :
			echo 'No posts found.';
		endif;	
		echo '</div>

		<div id="feature" class="tab-content">';
		$args = [
			'category_name'  => 'feature-releases', // comma‑separated slugs = posts in any
			'posts_per_page' => 5
		];
		$query = new WP_Query($args);
		if ($query->have_posts()) :
		$i=1;
		while ($query->have_posts()) : $query->the_post();
		$excerpt = get_the_excerpt();
	
		// Set the desired character length
		$length = 140;
	
		// Trim the excerpt to the specified character length
		$trimmed_excerpt = (strlen($excerpt) > $length) ? substr($excerpt, 0, $length) . '...' : $excerpt;
	
		$thumbnail = content_url()."/uploads/2025/0/2025-03-20_10-10-04.jpg";
		if ( has_post_thumbnail() ) {
			$thumbnail = get_the_post_thumbnail_url( get_the_ID(), 'large' );
		}
		$author_id = get_post_field( 'post_author', $post_id );
		$author_firstname = get_the_author_meta( 'first_name', $author_id );
		$author_lastname = get_the_author_meta( 'last_name', $author_id );
		$author_desc = get_the_author_meta( 'designation', $author_id );

			echo '<div class="feed-item">
				<div class="feed-image">
					<img src="'.$thumbnail.'" alt="Event Image">
				</div>
				<div class="feed-content">
					<h3 class="memo-title"><a href="'.get_permalink().'">'.mb_strimwidth(get_the_title(), 0, 80, '...').'</a></h3>
					<div class="date">'.get_the_date('M d Y').' | '.$author_firstname.' '.$author_lastname.', '.$author_desc.'</div>
						<p class="memo-text">'.$trimmed_excerpt.'</p>
				</div>
				<a href="'.get_permalink().'" class="memo-link">View Details</a>
			</div>';
		$i++;
			endwhile;
			wp_reset_postdata();
		else :
			echo 'No posts found.';
		endif;	
		echo '</div>

		<div id="outage" class="tab-content">';
		$args = [
			'category_name'  => 'system-outage', // comma‑separated slugs = posts in any
			'posts_per_page' => 5
		];
		$query = new WP_Query($args);
		if ($query->have_posts()) :
		$i=1;
		while ($query->have_posts()) : $query->the_post();
		$excerpt = get_the_excerpt();
	
		// Set the desired character length
		$length = 170;
	
		// Trim the excerpt to the specified character length
		$trimmed_excerpt = (strlen($excerpt) > $length) ? substr($excerpt, 0, $length) . '...' : $excerpt;
	
		$thumbnail = content_url()."/uploads/2025/0/2025-03-20_10-10-04.jpg";
		if ( has_post_thumbnail() ) {
			$thumbnail = get_the_post_thumbnail_url( get_the_ID(), 'large' );
		}
		$author_id = get_post_field( 'post_author', $post_id );
		$author_firstname = get_the_author_meta( 'first_name', $author_id );
		$author_lastname = get_the_author_meta( 'last_name', $author_id );
		$author_desc = get_the_author_meta( 'designation', $author_id );

			echo '<div class="feed-item">
				<div class="feed-image">
					<img src="'.$thumbnail.'" alt="Event Image">
				</div>
				<div class="feed-content">
					<h3 class="memo-title"><a href="'.get_permalink().'">'.mb_strimwidth(get_the_title(), 0, 80, '...').'</a></h3>
					<div class="date">'.get_the_date('M d Y').' | '.$author_firstname.' '.$author_lastname.', '.$author_desc.'</div>
						<p class="memo-text">'.$trimmed_excerpt.'</p>
				</div>
				<a href="'.get_permalink().'" class="memo-link">View Details</a>
			</div>';
		$i++;
			endwhile;
			wp_reset_postdata();
		else :
			echo 'No posts found.';
		endif;	
	echo '</div>
    <script>
    const tabs = document.querySelectorAll(".tabs button");
    const contents = document.querySelectorAll(".tab-content");

    tabs.forEach(tab => {
      tab.addEventListener("click", () => {
        tabs.forEach(btn => btn.classList.remove("active"));
        contents.forEach(content => content.classList.remove("active"));
        tab.classList.add("active");
        document.getElementById(tab.dataset.tab).classList.add("active");
      });
    });
  </script>';	
}

add_action( 'template_redirect', function() {
    if( ( !is_page('login') ) ) {
		if (!is_user_logged_in() ) {
			wp_redirect( site_url( '/wp-admin' ) );
            exit();
        }
    }
});

function restrict_category_search_to_titles( $query ) {
    if ( ! is_admin() 
         && $query->is_main_query() 
         && $query->is_search() 
         && isset( $_GET['cat'] ) 
         && is_numeric( $_GET['cat'] ) ) {

		// Date Range Filter
        $date_query = [];

		if ( ! empty($_GET['start_date']) ) {
			$start_date = DateTime::createFromFormat('m-d-Y', sanitize_text_field($_GET['start_date']));
			if ($start_date) {
				$date_query['after'] = $start_date->format('Y-m-d'); // Convert to yyyy-mm-dd
			}
		}

		if ( ! empty($_GET['end_date']) ) {
			$end_date = DateTime::createFromFormat('m-d-Y', sanitize_text_field($_GET['end_date']));
			if ($end_date) {
				// Include the entire day till 23:59:59
				$date_query['before'] = $end_date->format('Y-m-d 23:59:59');
			}
		}

		if ( ! empty($date_query) ) {
			$date_query['inclusive'] = true;
			$query->set('date_query', [ $date_query ]);
		}


        // Author filter
        if (!empty($_GET['author'])) {
            $query->set('author', (int) $_GET['author']);
        }	

		if ( !empty($_GET['subcategory']) ) {
			$query->set('category_name', sanitize_text_field($_GET['subcategory']));
		}	

        add_filter( 'posts_search', function( $search_sql, $wp_query ) {
            global $wpdb;
            $term = $wp_query->get( 's' );
            if ( empty( $term ) ) return $search_sql;
            
            $like = '%' . $wpdb->esc_like( $term ) . '%';
            return $wpdb->prepare(
                " AND {$wpdb->posts}.post_title LIKE %s ",
                $like
            );
        }, 10, 2 );
    }
}
add_action( 'pre_get_posts', 'restrict_category_search_to_titles' );

function kudos_carousel_assets() {
    wp_enqueue_style('kudos-carousel-css', get_stylesheet_directory_uri() . '/assets/css/kudos-carousel.css');
    wp_enqueue_script('kudos-carousel-js', get_stylesheet_directory_uri() . '/assets/js/kudos-carousel.js', ['jquery'], null, true);
}
add_action('wp_enqueue_scripts', 'kudos_carousel_assets');

add_shortcode( 'kudos', 'get_kudos' );

function get_kudos() {
    global $wpdb;
	$args = array(
        'post_type' => 'post',
        'posts_per_page' => -1,
    );

	$category_id = 12;
    $category_link = get_category_link( $category_id );
	
    echo '<div class="kudoscontainer">
		<div class="announcementsmaintitle">
			<a href="'.$category_link.'" class="arrow2"><h1 class="announcementssubheading">'.get_cat_name($category_id).'</h1></a>
		</div>	
		<div class="fischertabs">
					<ul class="image-text-list">';
					$args = [
						'category_name'  => 'kudos', // comma‑separated slugs = posts in any
						'posts_per_page' => 3
					];
					$query = new WP_Query($args);
					if ($query->have_posts()) :
						$i=1;
						while ($query->have_posts()) : $query->the_post();
						$excerpt = get_the_excerpt();

						// Set the desired character length
						$length = 55;

						// Trim the excerpt to the specified character length
						$trimmed_excerpt = (strlen($excerpt) > $length) ? substr($excerpt, 0, $length) . '...' : $excerpt;

						$thumbnail = content_url()."/uploads/2025/0/2025-03-20_10-10-04.jpg";
						if ( has_post_thumbnail() ) {
							$thumbnail = get_the_post_thumbnail_url( get_the_ID(), 'large' );
						}
						$author_id = get_post_field( 'post_author', $post_id );
						$author_firstname = get_the_author_meta( 'first_name', $author_id );
						$author_lastname = get_the_author_meta( 'last_name', $author_id );
						$author_desc = get_the_author_meta( 'designation', $author_id );

						echo '<li class="other-item">
								<a href="'.get_permalink().'"><img src="'.$thumbnail.'" alt="Image 2" class="list-image"></a>
								<div class="text-below">
								<h3 class="heading"><a href="'.get_permalink().'">'.get_the_title().'</a></h3>
								<p class="date">'.get_the_date('M d Y').'</p>
								<p class="description">'.$trimmed_excerpt.'</p>
								<p class="author_info">'.$author_firstname.' '.$author_lastname.', '.$author_desc.'</p>
								</div>
						</li>';
						
						$i++;
						endwhile;
						wp_reset_postdata();
					else :
						echo 'No posts found.';
					endif;
					echo '</ul>';
						
				echo '
		</div>
	</div>
';
}

add_shortcode( 'kudos_new', 'get_kudos_new' );

function get_kudos_new() {
    global $wpdb;
	$args = array(
        'post_type' => 'post',
        'posts_per_page' => -1,
    );

	$category_id = 12;
    $category_link = get_category_link( $category_id );

echo '<div class="card-header">
      <div class="card-header-left">
        <img src="'.content_url()."/uploads/2025/08/kudos.png".'" alt="kudos">
        <h3>'.get_cat_name($category_id).'</h3>
      </div>
      <a href="'.$category_link.'">View More</a>
    </div>';

	$args = [
		'category_name'  => 'kudos', // comma‑separated slugs = posts in any
		'posts_per_page' => 3
	];
	$query = new WP_Query($args);
	if ($query->have_posts()) :
		$i=1;
		while ($query->have_posts()) : $query->the_post();
		$excerpt = get_the_excerpt();

		// Set the desired character length
		$length = 80;

		// Trim the excerpt to the specified character length
		$trimmed_excerpt = (strlen($excerpt) > $length) ? substr($excerpt, 0, $length) . '...' : $excerpt;

		$thumbnail = content_url()."/uploads/2025/0/2025-03-20_10-10-04.jpg";
		if ( has_post_thumbnail() ) {
			$thumbnail = get_the_post_thumbnail_url( get_the_ID(), 'small' );
		}
		$author_id = get_post_field( 'post_author', $post_id );
		$author_firstname = get_the_author_meta( 'first_name', $author_id );
		$author_lastname = get_the_author_meta( 'last_name', $author_id );
		$author_desc = get_the_author_meta( 'designation', $author_id );

		echo '<div class="kudos-item">
		<div class="kudos-left">
			<img src="'.$thumbnail.'" alt="User">
			<div class="kudos-text">
			<a href="'.get_permalink().'"><h4>'.mb_strimwidth(get_the_title(), 0, 60, '...').'</h4></a>
			<p>'.$trimmed_excerpt.'</p>
			<div class="kudos-footer">
				<span class="tags">Innovation</span>
				<span class="date">'.get_the_date('M d').'</span>
			</div>
			</div>
		</div>
		<div class="kudos-right">
			<img src="'.content_url()."/uploads/2025/08/confetti.png".'" alt="icon">
		</div>
		</div>';
		
		$i++;
		endwhile;
		wp_reset_postdata();
	else :
		echo 'No posts found.';
	endif;
}

// Edit by Pankaj start
// function enqueue_custom_sso_script() {
//     wp_enqueue_script('custom-sso-script', get_stylesheet_directory_uri() . '/assets/js/custom-sso.js', [], false, true);
// }
// add_action('wp_enqueue_scripts', 'enqueue_custom_sso_script');

function custom_login_js() {
    ?>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
      const btn = document.getElementById("mo_saml_login_sso_button");
      if (btn) {
        btn.style.fontSize = "0";
        btn.setAttribute("aria-label", "Login with ABC");
        const style = document.createElement("style");
        style.innerHTML = `
          #mo_saml_login_sso_button::after {
            content: "Login with your TFG Account";
            font-size: 14px;
            margin-left: 5px;
            color: #fff;
          }
        `;
        document.head.appendChild(style);
      }
    });
    </script>
    <?php
}
add_action('login_footer', 'custom_login_js');

// add_action('admin_init', function() {
//     if (!defined('DOING_AJAX') || !DOING_AJAX) {
//         wp_redirect(home_url());
//         exit;
//     }
// });
function custom_login_styles() {
    echo '<style>
        #loginform, #registerform, #lostpasswordform {
            height: auto !important;
        }
		.ml-form-container #login>h1 {
			top: 25px !important;
		}
		.notice.notice-info.message, #login form p, #login form b, .user-pass-wrap {
			display: none !important;
		}
		.wp-core-ui .button-primary {
			margin-top: 10% !important;
		}

    </style>';
}
add_action('login_enqueue_scripts', 'custom_login_styles');
// FormCode by Pankaj Start

add_shortcode('it_support_form', 'render_it_support_form');
function render_it_support_form() {
    if (!is_user_logged_in()) {
        return '<p class="it-support-warning">You must be logged in to submit a support request.</p>';
    }

    $current_user = wp_get_current_user();

    ob_start(); ?>
    
    <style>
    .it-support-form {
        max-width: 600px;
        margin: 30px auto;
        padding: 25px;
        border: 1px solid #ddd;
        background-color: #f9f9f9;
        border-radius: 8px;
        font-family: Arial, sans-serif;
    }
    .it-support-form h2 {
        margin-bottom: 20px;
        font-size: 22px;
        color: #333;
    }
    .it-support-form label {
        display: block;
        font-weight: bold;
        margin-bottom: 5px;
        color: #444;
    }
    .it-support-form input[type="text"],
    .it-support-form input[type="email"],
    .it-support-form textarea,
    .it-support-form input[type="file"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }
    .it-support-form input[readonly] {
        background-color: #eee;
    }
    .it-support-form textarea {
        height: 150px;
        resize: vertical;
    }
    .it-support-form input[type="submit"] {
        background-color: #ba1f31;
        color: #fff;
        border: none;
        padding: 12px 20px;
        cursor: pointer;
        font-size: 16px;
        border-radius: 4px;
        transition: background-color 0.3s ease;
    }
    .it-support-form input[type="submit"]:hover {
        background-color: #005177;
    }
    .it-support-success {
        max-width: 600px;
        margin: 20px auto;
        padding: 15px;
        background-color: #dff0d8;
        border: 1px solid #3c763d;
        color: #3c763d;
        border-radius: 5px;
    }
    </style>

    <?php if (isset($_GET['submitted'])): ?>
        <div class="it-support-success">✅ Your Helpdesk support request has been submitted successfully.</div>
    <?php endif; ?>

    <form class="it-support-form" method="post" enctype="multipart/form-data">
        <h2>Submit Helpdesk Support Request</h2>

        <label for="name">Name:</label>
		<?php 
		$current_user = wp_get_current_user();
		// To get all user meta data for the current user
		$all_user_meta = get_user_meta( get_current_user_id() );
		echo "<pre>";print_r($all_user_meta['mo_saml_user_attributes']);
		// echo wp_logout_url( home_url() );
		?>
        <input type="text" name="name" value="<?php echo esc_attr($current_user->first_name) . ' ' . esc_attr($current_user->last_name); ?>" readonly>

        <label for="email">Email:</label>
        <input type="email" name="email" value="<?php echo esc_attr($current_user->user_email); ?>" readonly>

        <label for="subject">Subject:</label>
        <input type="text" name="subject" required>

        <label for="message">Message:</label>
        <textarea name="message" required></textarea>

        <label for="attachment">Attachment (optional):</label>
        <input type="file" name="attachment[]" multiple>

        <input type="submit" name="submit_it_support" value="Submit Request">
		<script>
		const maxFileSize    = 10 * 1024 * 1024; // 10 MB per file
		const maxTotalSize   = 50 * 1024 * 1024; // 50 MB total
		const allowedMimes   = /^(application\/pdf|image\/jpeg|image\/jpg|image\/png|image\/webp|image\/heic|image\/heif)$/i;
		const allowedExts    = /\.(pdf|jpe?g|jpg|png|webp|heic|heif)$/i;

		document.querySelector('input[type=file][name="attachment[]"]').addEventListener('change', e => {
		const files = [...e.target.files];
		let totalSize = 0;
		let badFiles = [];

		files.forEach(f => {
			totalSize += f.size;

			if (!allowedMimes.test(f.type) && !allowedExts.test(f.name)) {
			badFiles.push(`${f.name} (invalid type)`);
			} else if (f.size > maxFileSize) {
			badFiles.push(`${f.name} (exceeds ${maxFileSize / 1024 / 1024}MB)`);
			}
		});

		if (totalSize > maxTotalSize) {
			badFiles.push(`Total file size exceeds ${maxTotalSize / 1024 / 1024}MB`);
		}

		if (badFiles.length) {
			alert("File upload error:\n\n" + badFiles.join("\n"));
			e.target.value = ''; // Reset selection
		}
		});
	</script>
    </form>

    <?php return ob_get_clean();
}

add_action('init', 'handle_it_support_submission');
function handle_it_support_submission() {
    if (isset($_POST['submit_it_support'])) {
        $name    = sanitize_text_field($_POST['name']);
        $email   = sanitize_email($_POST['email']);
        $subject = sanitize_text_field($_POST['subject']);
        $message = sanitize_textarea_field($_POST['message']);
        $file    = $_FILES['attachment'];
		
		// echo $email;exit;
		$email_portion = explode("@",$email);
		if($email_portion[1]=='victorymortgage.com')
		{
			$to      = 'test-user-tfgh@victorymortgage.com';	
		}else{
			$to      = 'jbaldwin@fischerhomes.com';	
		}

        $headers = ['From: ' . $name . ' <' . $email . '>'];

        $body = "Name: $name\nEmail: $email\nSubject: $subject\n\nMessage:\n$message";

        // Handle file attachment
		if ( ! function_exists( 'wp_handle_upload' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}
        $attachments = [];
		foreach ( $_FILES['attachment']['name'] as $key => $value ) {

			// if ( $_FILES['attachment']['error'][$key] === UPLOAD_ERR_OK ) {
	
				$file = [
					'name'     => $_FILES['attachment']['name'][$key],
					'type'     => $_FILES['attachment']['type'][$key],
					'tmp_name' => $_FILES['attachment']['tmp_name'][$key],
					'error'    => $_FILES['attachment']['error'][$key],
					'size'     => $_FILES['attachment']['size'][$key]
				];
	
				// Upload the file to WordPress
				$upload = wp_handle_upload( $file, [ 'test_form' => false ] );
	
				if ( isset( $upload['file'] ) && ! isset( $upload['error'] ) ) {
					$attachments[] = $upload['file']; // Full path for wp_mail()
				}
			// }
		}

		// echo "<pre>";print_r($attachments);exit;
		$headers .= [ 'Content-Type: text/html; charset=UTF-8' ];
        wp_mail($to, "[IT Support] $subject", $body, $headers, $attachments);

        // Redirect to avoid resubmission on refresh
        wp_redirect(add_query_arg('submitted', '1', $_SERVER['REQUEST_URI']));
        exit;
    }
}
add_action('wp_footer', function () {
    if (isset($_GET['submitted'])) {
        echo "<script>alert('Your support request has been submitted.');</script>";
    }
});
// FormCode by Pankaj End
// ChatBot code by Pankaj Start

function home_chatbot_shortcode() {	
    if ( !is_front_page() ) return ''; // safety check
    // Use output buffering to capture HTML + inline CSS + script
    ob_start(); ?>
	<!-- <div class="ask-greg-box">
		<div class="ask-greg-wrapper">
			<div class="ask-greg-icon">
			<span class="icon">
				<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
				<path fill-rule="evenodd" clip-rule="evenodd" d="M28.7508 20.8998C26.5196 21.7944 24.1112 22.3462 21.5921 22.4892C21.1577 22.5138 20.72 22.5263 20.2793 22.5263C19.8386 22.5263 19.4009 22.5138 18.9665 22.4892C16.4468 22.3462 14.0378 21.7942 11.8062 20.8992C7.12281 19.021 3.22033 15.6323 0.714844 11.3431C4.62008 4.65779 11.9193 0.159912 20.2793 0.159912C28.6393 0.159912 35.9385 4.65779 39.8437 11.3431C37.338 15.6327 33.4349 19.0217 28.7508 20.8998Z" fill="white"></path>
				<path d="M11.8067 22.6402C11.2671 22.4238 10.738 22.1874 10.2201 21.9319C8.53708 23.106 7.11431 24.5682 6.04297 26.2365C7.86396 29.0722 10.7003 31.3126 14.1042 32.5543C15.7261 33.146 17.477 33.511 19.3083 33.6055H21.2166C23.0474 33.511 26.2654 35.3072 21.5926 39.8399C24.997 38.5982 32.6607 29.0725 34.4819 26.2365C33.4136 24.573 31.9959 23.1143 30.3191 21.9419C29.8073 22.1939 29.2844 22.4271 28.7514 22.6408C26.5201 23.5355 24.1117 24.0872 21.5926 24.2302C21.1582 24.2549 20.7205 24.2674 20.2798 24.2674C19.8391 24.2674 19.4014 24.2549 18.967 24.2302C16.4473 24.0872 14.0384 23.5352 11.8067 22.6402Z" fill="white"></path>
				<rect x="10.8438" y="8.48242" width="18.9093" height="6.68764" rx="3.34382" fill="#BA1F31"></rect>
				<ellipse cx="25.5155" cy="11.7891" rx="1.23811" ry="1.22607" fill="white"></ellipse>
				<ellipse cx="20.2615" cy="28.2851" rx="1.23811" ry="1.22607" fill="#252525"></ellipse>
				<ellipse cx="15.3084" cy="11.7891" rx="1.23811" ry="1.22607" fill="white"></ellipse>
				<ellipse cx="15.3084" cy="28.2851" rx="1.23811" ry="1.22607" fill="#252525"></ellipse>
				<ellipse cx="25.2147" cy="28.2851" rx="1.23811" ry="1.22607" fill="#252525"></ellipse>
				</svg>
			</span>
			</div>
			<div class="ask-greg-text">
			<h3>Ask Greg!</h3>
			</div>
		</div>
	</div> -->
    <div id="chatbot-container">
		<div id="webchat" role="main"></div>
    </div>

    <style>
      #chatbot-container {
        /* position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9999; */
        width: auto;
    	height: 420px;
		max-height: 420px !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        border-radius: 8px;
        overflow: auto;
        /* background: aliceblue; */
      }
    </style>
    <?php
    return ob_get_clean();
}
add_shortcode('home_chatbot', 'home_chatbot_shortcode');

function home_chatbot_shortcode_new() {	
    // if ( !is_front_page() ) return ''; // safety check
    // Use output buffering to capture HTML + inline CSS + script
    ob_start(); ?>
	<div class="ask-greg-box">
		<div class="ask-greg-wrapper">
			<div class="ask-greg-icon">
			<span class="icon">
				<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
				<path fill-rule="evenodd" clip-rule="evenodd" d="M28.7508 20.8998C26.5196 21.7944 24.1112 22.3462 21.5921 22.4892C21.1577 22.5138 20.72 22.5263 20.2793 22.5263C19.8386 22.5263 19.4009 22.5138 18.9665 22.4892C16.4468 22.3462 14.0378 21.7942 11.8062 20.8992C7.12281 19.021 3.22033 15.6323 0.714844 11.3431C4.62008 4.65779 11.9193 0.159912 20.2793 0.159912C28.6393 0.159912 35.9385 4.65779 39.8437 11.3431C37.338 15.6327 33.4349 19.0217 28.7508 20.8998Z" fill="white"></path>
				<path d="M11.8067 22.6402C11.2671 22.4238 10.738 22.1874 10.2201 21.9319C8.53708 23.106 7.11431 24.5682 6.04297 26.2365C7.86396 29.0722 10.7003 31.3126 14.1042 32.5543C15.7261 33.146 17.477 33.511 19.3083 33.6055H21.2166C23.0474 33.511 26.2654 35.3072 21.5926 39.8399C24.997 38.5982 32.6607 29.0725 34.4819 26.2365C33.4136 24.573 31.9959 23.1143 30.3191 21.9419C29.8073 22.1939 29.2844 22.4271 28.7514 22.6408C26.5201 23.5355 24.1117 24.0872 21.5926 24.2302C21.1582 24.2549 20.7205 24.2674 20.2798 24.2674C19.8391 24.2674 19.4014 24.2549 18.967 24.2302C16.4473 24.0872 14.0384 23.5352 11.8067 22.6402Z" fill="white"></path>
				<rect x="10.8438" y="8.48242" width="18.9093" height="6.68764" rx="3.34382" fill="#BA1F31"></rect>
				<ellipse cx="25.5155" cy="11.7891" rx="1.23811" ry="1.22607" fill="white"></ellipse>
				<ellipse cx="20.2615" cy="28.2851" rx="1.23811" ry="1.22607" fill="#252525"></ellipse>
				<ellipse cx="15.3084" cy="11.7891" rx="1.23811" ry="1.22607" fill="white"></ellipse>
				<ellipse cx="15.3084" cy="28.2851" rx="1.23811" ry="1.22607" fill="#252525"></ellipse>
				<ellipse cx="25.2147" cy="28.2851" rx="1.23811" ry="1.22607" fill="#252525"></ellipse>
				</svg>
			</span>
			</div>
			<div class="ask-greg-text">
			<h3>Ask Greg!</h3>
			</div>
		</div>
	</div>
    <div id="chatbot-container">
		<div id="webchat" role="main"></div>
    </div>

    <style>
      #chatbot-container {
        /* position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9999; */
        width: auto;
    	height: 420px;
		max-height: 420px !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        border-radius: 8px;
        overflow: auto;
        /* background: aliceblue; */
      }
    </style>
    <?php
    return ob_get_clean();
}
add_shortcode('home_chatbot_new', 'home_chatbot_shortcode_new');


function enqueue_chat_scripts() {
    if ( !is_front_page() ) return; // Load only on homepage
	
	
    // External libraries
    wp_enqueue_script('react', 'https://unpkg.com/react@16.8.6/umd/react.production.min.js', [], null, true);
    wp_enqueue_script('react-dom', 'https://unpkg.com/react-dom@16.8.6/umd/react-dom.production.min.js', ['react'], null, true);
    wp_enqueue_script('webchat', 'https://unpkg.com/botframework-webchat@4.18.1-main.20241015.4744d69/dist/webchat.js', ['react-dom'], null, true);
    wp_enqueue_script('fluent-theme', 'https://unpkg.com/botframework-webchat-fluent-theme@4.18.1-main.20241015.4744d69/dist/botframework-webchat-fluent-theme.production.min.js', ['webchat'], null, true);
    wp_enqueue_script('copilot-adapter', 'https://unpkg.com/copilot-studio-direct-to-engine-chat-adapter@0.0.0-main.20241022-173702.3e37c28/dist/copilot-studio-direct-to-engine-chat-adapter.production.global.js', ['fluent-theme'], null, true);
    wp_enqueue_script('msal', 'https://alcdn.msauth.net/browser/2.35.0/js/msal-browser.min.js', ['copilot-adapter'], null, true);

	 // Your custom JS file, depends on all above
    wp_enqueue_script('custom-chat-init', get_stylesheet_directory_uri() . '/assets/js/chatbot-script.js', ['msal'], null, true);
   
}
add_action('wp_enqueue_scripts', 'enqueue_chat_scripts');
function custom_login_background() {
    echo '
    <style type="text/css">
        body.login .ml-container .ml-extra-div {
            background-image: url("https://tfg-homepage-staging.fischermgmt.com/wp-content/uploads/2025/07/login-bg.png");
            background-size: cover;
            background-position: center;
        }
    </style>
    ';
}
add_action('login_enqueue_scripts', 'custom_login_background');

// ChatBot code by Pankaj end

// Add dropdown arrow for items with children
function add_menu_dropdown_arrows( $items, $args ) {
    foreach ( $items as &$item ) {
        if ( in_array( 'menu-item-has-children', $item->classes ) ) {
            $item->title .= ' <span class="submenu-toggle">▼</span>';
        }
    }
    return $items;
}
add_filter( 'wp_nav_menu_objects', 'add_menu_dropdown_arrows', 10, 2 );
