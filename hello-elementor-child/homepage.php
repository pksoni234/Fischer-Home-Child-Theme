<?php
/*
Template Name: Home page
*/
get_header(); ?>

<section class="hero-carousel">
  <div class="carousel-track">
    <?php
    $args = [
      'category_name'  => 'carousel',
      'posts_per_page' => 5
    ];
    $query = new WP_Query($args);

    if ($query->have_posts()) :
      $i = 0;
      while ($query->have_posts()) : $query->the_post();
        $excerpt = get_the_excerpt();
        $length = 155;
        $trimmed_excerpt = (strlen($excerpt) > $length) ? substr($excerpt, 0, $length) . '...' : $excerpt;
        
        // Featured image fallback
        $bg = get_the_post_thumbnail_url(get_the_ID(), 'full');
        if (!$bg) {
          $bg = 'https://developers.elementor.com/docs/assets/img/elementor-placeholder-image.png'; // fallback image
        }
        ?>
          <div class="hero-slide" style="background-image:url('<?php echo esc_url($bg); ?>');cursor: pointer;" onclick="window.open('<?php echo get_field('banner_link'); ?>', '_blank')">
            <div class="slide-content">
              <!-- <h2><?php the_title(); ?></h2> -->
              <!-- <p><?php echo esc_html($trimmed_excerpt); ?></p> -->
              <!-- <div class="buttons">
                  <?php if(get_field('button_1_text')){ ?>
                      <a href="<?php echo get_field('button_1_url'); ?>" class="primary"><?=get_field('button_1_text')?></a>
                  <?php } ?>
                  <?php if(get_field('button_2_text')){ ?>
                      <a href="<?php echo get_field('button_2_url'); ?>" class="primary"><?=get_field('button_2_text')?></a>
                  <?php } ?>
                  <a href="<?php the_permalink(); ?>" class="primary">Read More</a> 
              </div> -->
            </div>
          </div>
        <?php
        $i++;
      endwhile;
      wp_reset_postdata();
    else :
      echo '<p>No posts found.</p>';
    endif;
    ?>
  </div>

  <!-- Arrows -->
  <div class="carousel-arrows">
  <div class="carousel-arrow left">&#10094;</div>
  <div class="carousel-arrow right">&#10095;</div>
  </div>

  <!-- Dots -->
  <div class="carousel-dots">
    <?php if ($query->have_posts()) : ?>
      <?php for ($j = 0; $j < $query->post_count; $j++) : ?>
        <span class="dot <?php echo ($j === 0) ? 'active' : ''; ?>"></span>
      <?php endfor; ?>
    <?php endif; ?>
  </div>
</section>

  <main class="container"> 
    <section class="left-column">  
      <div class="card fischer_feeds">
        <?php echo do_shortcode( '[fischer_feed_new]' ); ?>
      </div>

      <div class="card memoboards" style="padding:32px">
        <?php echo do_shortcode( '[memoboard_new]' ); ?>
      </div>
    </section>

    <aside class="right-column">
        <div class="card-right quicklinks">
            <?php echo do_shortcode( '[quicklinks_new]' ); ?>
        </div>
        <div class="card-right kudos">
            <?php echo do_shortcode( '[kudos_new]' ); ?>
        </div>
        <div class="card-right chatboats" style="padding:0;">
            <?php echo do_shortcode( '[home_chatbot_new]' ); ?>
        </div>
        <a class="feedback-section feedbacks" href="#elementor-action:action=off_canvas:toggle&settings=eyJpZCI6ImViOWY4NjEiLCJkaXNwbGF5TW9kZSI6InRvZ2dsZSJ9" target="_blank" aria-controls="off-canvas-eb9f861" aria-expanded="false" style="max-width: 560px;">
            <div class="feedback-box">
                <!-- Icon -->
                <div class="feedback-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 32 32" fill="none">
                    <path d="M30 16.7033V29.2033C30 29.8663 29.7366 30.5022 29.2678 30.9711C28.7989 31.4399 28.163 31.7033 27.5 31.7033H2.5C1.83696 31.7033 1.20107 31.4399 0.732233 30.9711C0.263392 30.5022 0 29.8663 0 29.2033V4.20328C0 3.54024 0.263392 2.90436 0.732233 2.43552C1.20107 1.96668 1.83696 1.70328 2.5 1.70328H15C15.3315 1.70328 15.6495 1.83498 15.8839 2.0694C16.1183 2.30382 16.25 2.62176 16.25 2.95328C16.25 3.2848 16.1183 3.60275 15.8839 3.83717C15.6495 4.07159 15.3315 4.20328 15 4.20328H2.5V29.2033H27.5V16.7033C27.5 16.3718 27.6317 16.0538 27.8661 15.8194C28.1005 15.585 28.4185 15.4533 28.75 15.4533C29.0815 15.4533 29.3995 15.585 29.6339 15.8194C29.8683 16.0538 30 16.3718 30 16.7033ZM30.8844 7.58766L15.8844 22.5877C15.7682 22.7037 15.6303 22.7957 15.4786 22.8585C15.3268 22.9212 15.1642 22.9534 15 22.9533H10C9.66848 22.9533 9.35054 22.8216 9.11612 22.5872C8.8817 22.3527 8.75 22.0348 8.75 21.7033V16.7033C8.74987 16.5391 8.78209 16.3765 8.84483 16.2247C8.90757 16.073 8.99958 15.9351 9.11562 15.8189L24.1156 0.818909C24.2317 0.702689 24.3696 0.61049 24.5213 0.547584C24.6731 0.484679 24.8357 0.452301 25 0.452301C25.1643 0.452301 25.3269 0.484679 25.4787 0.547584C25.6304 0.61049 25.7683 0.702689 25.8844 0.818909L30.8844 5.81891C31.0006 5.935 31.0928 6.07286 31.1557 6.22461C31.2186 6.37636 31.251 6.53902 31.251 6.70328C31.251 6.86755 31.2186 7.03021 31.1557 7.18196C31.0928 7.33371 31.0006 7.47157 30.8844 7.58766ZM28.2281 6.70328L25 3.47047L23.0172 5.45328L26.25 8.6861L28.2281 6.70328Z" fill="white"></path>
                </svg>
                </div>

                <!-- Text -->
                <div class="feedback-text">
                <h3 class="feedback-title">Help us improve this site!</h3>
                <p class="feedback-desc">Write Feedback</p>
                </div>
            </div>
        </a>

    </aside>
  </main>
<script>
let slideIndex = 0;
const slides = document.querySelectorAll(".hero-slide");
const dots = document.querySelectorAll(".dot");
const nextBtn = document.querySelector(".carousel-arrow.right");
const prevBtn = document.querySelector(".carousel-arrow.left");
const track = document.querySelector(".carousel-track");

function showSlide(index) {
  slideIndex = (index + slides.length) % slides.length; // loop safely
  track.style.transform = `translateX(-${slideIndex * 100}%)`;

  dots.forEach(dot => dot.classList.remove("active"));
  dots[slideIndex].classList.add("active");
}

function nextSlide() {
  showSlide(slideIndex + 1);
}
function prevSlide() {
  showSlide(slideIndex - 1);
}

let autoSlide = setInterval(nextSlide, 4000); // Auto slide every 4s

// Events
dots.forEach((dot, i) => {
  dot.addEventListener("click", () => {
    clearInterval(autoSlide);
    showSlide(i);
    autoSlide = setInterval(nextSlide, 4000);
  });
});

nextBtn.addEventListener("click", () => {
  clearInterval(autoSlide);
  nextSlide();
  autoSlide = setInterval(nextSlide, 4000);
});

prevBtn.addEventListener("click", () => {
  clearInterval(autoSlide);
  prevSlide();
  autoSlide = setInterval(nextSlide, 4000);
});

// Init
showSlide(0);
    
</script>
<?php get_footer(); ?>
