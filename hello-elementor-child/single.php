<?php get_header(); ?>

<style>
/* Wrapper */
.single-post-wrapper {
  font-family: "Helvetica Neue", Arial, sans-serif;
  color: #333;
  max-width: 100%;
  margin-top: 150px;
  padding: 0 40px;
}

/* Top row: Back + Title */
.post-header-row {
  display: flex;
  align-items: center;
  justify-content: space-between; /* pushes left & right */
  margin: 20px 0;
}
.post-header-row .entry-title {
  flex: 1;
  text-align: center;
  font-size: 2rem;
  font-weight: 700;
  margin: 0;
  color: #333;
}
.back-to-home .home-btn {
  display: inline-block;
  padding: 8px 2px;
  /* background: #0073aa; */
  color: #333;
  font-weight: 600;
  border-radius: 5px;
  text-decoration: none;
  transition: background 0.3s ease;
}

/* Featured Image */
.featured-image {
  margin: 20px 0;
  /* padding: 0 40px; */
}
.featured-image img {
  width: 100%;
  height: auto;
  border-radius: 8px;
  display: block;
}

/* Meta info */
.post-meta {
  /* margin: 15px 0 30px; */
  font-size: 1rem;
  color: #555;
}
.post-meta .post-author {
  font-weight: bold;
}
.post-meta .post-category {
  color: #555;
  font-weight: 600;
}

/* Content */
.entry-content {
  /* max-width: 900px; */
  margin: 0 0 40px;
  font-size: 1.05rem;
  line-height: 1.7;
  /* text-align: left; */
}
.entry-content img {
  max-width: 100%;
  height: auto;
  margin: 20px 0;
  border-radius: 5px;
}

/* Navigation row */
.post-navigation {
  display: flex;
  justify-content: center; /* center align both */
  gap: 20px; /* spacing between prev & next */
  margin: 40px 0;
}
.post-navigation a {
  display: inline-block;
  padding: 10px 18px;
  background: #f1f1f1;
  border-radius: 6px;
  color: #333;
  text-decoration: none;
  font-size: 1rem;
  transition: all 0.3s ease;
}
.post-navigation a:hover {
  background: #0073aa;
  color: #fff !important;
}
  
</style>
<div class="single-post-wrapper">

  <!-- Header Row -->
  <div class="post-header-row">
    <div class="back-to-home">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="home-btn">← Back to Home</a>
    </div>
    <h1 class="entry-title"><?php the_title(); ?></h1>
  </div>

  <!-- Featured Image -->
  <?php if ( has_post_thumbnail() ) : ?>
    <div class="featured-image">
      <?php //the_post_thumbnail( 'full' ); ?>
    </div>
  <?php endif; ?>

  <!-- Author & Date -->
  <?php
      $author_id = get_post_field( 'post_author', $post_id );
      $author_firstname = get_the_author_meta( 'first_name', $author_id );
      $author_lastname = get_the_author_meta( 'last_name', $author_id );
      $author_desc = get_the_author_meta( 'designation', $author_id ); 
  ?>
  <div class="post-meta">
    <span class="post-author"><?php echo $author_firstname.' '.$author_lastname.', '.$author_desc; ?></span> | 
    <span class="post-category">
      <?php 
        $categories = get_the_category();
        if ( ! empty( $categories ) ) {
            echo esc_html( $categories[0]->name ); // First category
        }
      ?>
    </span> | 
    <span class="post-date"><?php echo get_the_date(); ?></span>
    
  </div>

  <!-- Content -->
  <div class="entry-content">
    <?php the_content(); ?>
  </div>

  <!-- Navigation -->
  <!-- <div class="post-navigation">
    <div class="nav-previous"><?php previous_post_link('%link', '← Previous', true, '', 'category'); ?></div>
    <div class="nav-next"><?php next_post_link('%link', 'Next →', true, '', 'category'); ?></div>
  </div> -->

  <div class="post-navigation">
    <div class="nav-previous">
      <?php
      $prev_post = get_adjacent_post(true, '', true, 'category'); // true = same category
      if ($prev_post) {
          echo '<a href="' . get_permalink($prev_post->ID) . '">← Previous: ' . get_the_title($prev_post->ID) . '</a>';
      }
      ?>
    </div>

    <div class="nav-next">
      <?php
      $next_post = get_adjacent_post(true, '', false, 'category'); // true = same category
      if ($next_post) {
          echo '<a href="' . get_permalink($next_post->ID) . '">Next: ' . get_the_title($next_post->ID) . ' →</a>';
      }
      ?>
    </div>
  </div>

</div>

<?php get_footer(); ?>
