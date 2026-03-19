setTimeout(() => {
	jQuery('#filter_button').click();
	if (document.body.classList.contains('logged-in')) {
		console.log('tour_checked: '+loggeduser.tour_checked);
		if(loggeduser.tour_checked != 'Yes')
		{
			console.log('tour_checked11: '+loggeduser.tour_checked);
			/*jQuery('#demo_button').click();*/
			jQuery('.menu-item-1006').click();
		}
	  
	}
// 	console.log(loggeduser.tour_checked);
}, 1000);

jQuery(document).ready(function($) {
  // Check if the screen width is 768px or less (commonly used breakpoint for tablets and below)
  if ($(window).width() < 768) {
    // Clone the source div with event handlers and data
    var clonedContent = $('.elementor-element-5bb65ad').html();

    // Set a timeout to delay the execution
    setTimeout(function() {
      // Prepend the cloned content to the target div
      $('.elementor-element-acc62bd').prepend(clonedContent);

      // Clear the content of the original div
      $('.elementor-element-5bb65ad').empty();
    }, 1000); // Delay of 1000 milliseconds (1 second)
  }
});


jQuery(document).on('click', '.dpit-button__text', function() {
  if (jQuery(this).text().indexOf('Done') !== -1) {
    var userID = loggeduser.current_user.ID;
    console.log(userID);

    jQuery.ajax({
      url: ajaxurl, // defined by wp_localize_script
      type: 'POST',
      data: {
        action: 'update_user_tour',
        userID: userID,
      },
      success: function (response) {
        return true;
      },
    });
  }
});
jQuery('#filter_button').on('click', function () {
	jQuery('#ajax-posts').html("");
	jQuery(".loader").show();
	var cat = jQuery("#category-filter").val();

	jQuery.ajax({
		url: ajaxurl, // defined by wp_localize_script
		type: 'POST',
		data: {
			action: 'filter_posts_by_category',
			category: cat,
		},
		success: function (response) {
			jQuery(".loader").hide();
			jQuery('#ajax-posts').html(response);
		},
	});
});

