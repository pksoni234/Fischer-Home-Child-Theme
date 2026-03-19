<?php 
/* Template Name: Quick Links */ 
get_header();
?>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.14/jquery-ui.min.js"></script>
<script src="https://unpkg.com/jquery-ui-touch-punch@0.2.3/jquery.ui.touch-punch.min.js"></script>
<style type="text/css" media="screen">
*{margin:0;padding:0}
#container{width:1000px}
#categoryorder{float:left;display:inline;list-style-type:none}
#categoryorder li{color:#003366;font-size:16px;float:left;width:200px;background-color:#fcfcfc;border:2px solid #dddddd;margin:0 25px 25px 0;line-height:40px;text-align:center;display:inline;cursor:move}
/* #results{width:450px;float:left} */
#message{height:315px;font-family:"Courier New", Courier, mono;font-size:10pt;padding:5px;background-color:white}
/* #save_quicklinks{color:#fff;background:red;width:150px;display:block;text-align:center;line-height:28px;border:1px solid gray;margin-bottom:10px;text-decoration:none} */
span.smallimage {top: 5px;position: relative;margin-right: 5px;}
</style>

<div id="primary" class="content-area">
    <main id="main" class="site-main" role="main">
	<div class="login-page-intro">
		<h2><?=get_the_title()?></h2>
		<p>Please personalize the content to ensure that the top eight links are displayed in the Quick Links section on the homepage. Thank you.</p>
	</div>

	<?php
	 $userID = get_current_user_id();
	 $quicklinks_row_by_userID = $wpdb->get_results( "SELECT * FROM quicklinks_userid_map_table WHERE userID = ".$userID );	
	 echo '<ul id="categoryorder">';
	//  if(count($quicklinks_row_by_userID) == 0)
    //  {
		$menus = wp_get_nav_menus();
		unset($menus[0]);
	 	unset($menus[2]);
		if ( $menus ) {
			foreach ( $menus as $menu ) {
				// To get the items of a specific menu (replace 'your_menu_id' with the actual ID)
				$menu_items = wp_get_nav_menu_items($menu->term_id);
				// echo "<pre>";print_r($menu_items);exit;
				$custom_order = explode(',',$quicklinks_row_by_userID[0]->menuIDs);

				// Create a lookup array for quick access
				$order_lookup = array_flip($custom_order);
			
				// Sort items based on custom order
				usort($menu_items, function($a, $b) use ($order_lookup) {
					$a_position = isset($order_lookup[$a->ID]) ? $order_lookup[$a->ID] : PHP_INT_MAX;
					$b_position = isset($order_lookup[$b->ID]) ? $order_lookup[$b->ID] : PHP_INT_MAX;
					return $a_position - $b_position;
				});
				if ( $menu_items ) {
					$i=1;
					foreach ( $menu_items as $menu_item ) {
						// Process each menu item (e.g., display the title and link)
						$menu_image 	= get_post_meta( $menu_item->ID,  '_menu_list_image', true );
						$menu_image_id 	= get_post_meta( $menu_item->ID,  '_menu_list_image_id', true );
						$menu_image_pos = get_post_meta( $menu_item->ID,  '_menu_list_image_position', true );
						$menu_image_id  = (isset($menu_image_id) ? (int) $menu_image_id : '');
						if($i<6){
							$bgcolor = "selectedgreen";
						}else{
							$bgcolor = "selectedgreenbold";
						}
						echo '<li id="ID_'.$menu_item->ID.'"><span class="smallimage qsmall">'.wp_get_attachment_image( $menu_image_id, array('25', '25'), false, array( 'alt' => esc_attr($image_alt), 'loading'=>'lazy' ) ). '</span><span style="float:left;">'.mb_strimwidth($menu_item->title, 0, 18, '...').'</span>'.'</li>';
				$i++;}
				}
			 }
		}
	
	echo '</ul>'; 
	?>
		<div id="results">
			<button type="button" id="save_quicklinks">Save changes</button>
			<div id="message"> </div>
		</div>
    </main><!-- .site-main -->
</div><!-- .content-area -->

<?php get_footer(); ?>

<script type="text/javascript">
$("ul#categoryorder").sortable({ 
	opacity: 0.6, 
	cursor: 'move', 
	scrollSensitivity: 40, 
	update: function(){$('#message').html('');
	}
});

$('#save_quicklinks').click(function(event){
	var order = $("ul#categoryorder").sortable("serialize");
	$('#message').html('');
	$.post(ajaxurl, {
		action: 'save_quicklinks',
		menu_item: order
	}, function(response) {
		$('#message').html(response);
		var redirect_to = '<?=site_url()?>';
		console.log(redirect_to);
		setTimeout(function(){ 
			window.location =  redirect_to ;
		}, 1000);
	});		
});

</script>