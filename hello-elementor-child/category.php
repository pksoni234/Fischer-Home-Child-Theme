<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header(); 
?>
<!-- Flatpickr -->
<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri().'/assets/css/flatpickr.min.css'; ?>">
<script src="<?php echo get_stylesheet_directory_uri().'/assets/js/flatpickr.js'; ?>"></script>
<main class="category-archive">
  <header class="cat-header">
    <h1><?php single_cat_title(); ?></h1>
    <p><?php echo category_description(); ?></p>
  </header>
  <?php 
$obj = get_queried_object();
$terms = get_terms([
    'taxonomy'   => $obj->taxonomy,
    'hide_empty' => true,
    'parent'     => $obj->term_id,
]);
?>
<form method="get" action="<?php echo esc_url( home_url('/') ); ?>" class="category-search inline-form">

  <?php if (!empty($terms)) { ?>
    <select id="subcat-dropdown" name="subcategory">
      <option value="">Select subcategory</option>
      <?php foreach ($terms as $t) {
          echo '<option value="' . esc_attr($t->slug) . '">' . esc_html($t->name) . '</option>';
      } ?>
    </select>
  <?php } ?>  

  
  <!-- Keyword Search -->
  <input type="text" class="search_textbox" name="s" placeholder="Search by title" value="<?php echo get_search_query(); ?>" />

  <label>From:</label>
<input type="text" id="start_date" name="start_date" placeholder="MM-DD-YYYY" value="<?php echo esc_attr($_GET['start_date'] ?? ''); ?>" />

<label>To:</label>
<input type="text" id="end_date" name="end_date" placeholder="MM-DD-YYYY" value="<?php echo esc_attr($_GET['end_date'] ?? ''); ?>" />

  <!-- Author Filter -->
  <?php 
  $authors = get_users(['who' => 'authors']);
  if ($authors) { ?>
   <select name="author">
      <option value="">Select Author</option>
      <?php foreach ($authors as $author) { ?>
        <option value="<?php echo esc_attr($author->ID); ?>" <?php selected(get_query_var('author'), $author->ID); ?>>
          <?php echo esc_html($author->first_name).' '.esc_html($author->last_name); ?>
        </option>
      <?php } ?>
    </select> 
  <?php } ?>

  <!-- Keep category context -->
  <input type="hidden" name="cat" value="<?php echo esc_attr($obj->term_id); ?>" />

  <button type="submit" class="search_btn">Search</button>
</form>

  <?php if ( have_posts() ) : ?>
    <div class="post-list">
      <?php while ( have_posts() ) : the_post(); ?>
        <article <?php post_class(); ?>>
          <header>
            <?php if ( has_post_thumbnail() ) { ?>
              <a href="<?php the_permalink(); ?>">
				<?php the_post_thumbnail('medium'); ?>
              </a>
            <?php }else { 
				$thumbnail = content_url()."/uploads/2025/03/2025-03-20_10-10-04.jpg";
			?>
				<a href="<?php the_permalink(); ?>">
					<img src="<?=$thumbnail?>" alt="Full-Size Image" class="attachment-medium size-medium wp-post-image">
				</a>
			<?php } ?>
      <?php
        $author_id = get_post_field( 'post_author', $post_id );
        $author_firstname = get_the_author_meta( 'first_name', $author_id );
        $author_lastname = get_the_author_meta( 'last_name', $author_id );
        $author_desc = get_the_author_meta( 'designation', $author_id ); 
      ?>	
            <h2 class="category_post_title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <p class="cat_date"><?=get_the_date()?> | <?php echo $author_firstname.' '.$author_lastname.', '.$author_desc; ?></p>
          </header>
          <div class="post-excerpt">
            <?php the_excerpt(); ?>
          </div>
        </article>
      <?php endwhile; ?>
    </div>
    <?php the_posts_pagination(); ?>
  <?php else: ?>
    <p>No posts found in this category.</p>
  <?php endif; ?>
</main>
<script>
  flatpickr("#start_date", {
    dateFormat: "m-d-Y"
  });
  flatpickr("#end_date", {
    dateFormat: "m-d-Y"
  });
</script>
<?php get_footer(); ?>