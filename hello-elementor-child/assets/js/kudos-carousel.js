jQuery(document).ready($ => {
  const $slides = $('.carousel .slides');
  const $dotsEl = $('.controls .dots');
  const total = $('.carousel .slide').length;
  let current = 0;

  for (let i = 0; i < total; i++) {
    $dotsEl.append(`<span class="dot${i===0?' active':''}" data-index="${i}"></span>`);
  }
  const $dots = $dotsEl.find('.dot');

  function update() {
    $slides.css('transform', `translateX(-${current*100}%)`);
    $dots.removeClass('active').eq(current).addClass('active');
  }

  $dots.on('click', function() {
    current = +$(this).data('index');
    update();
  });
  $('.controls .prev').on('click', () => {
    current = (current - 1 + total) % total;
    update();
  });
  $('.controls .next').on('click', () => {
    current = (current + 1) % total;
    update();
  });
});
