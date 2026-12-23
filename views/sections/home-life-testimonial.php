<?php
$headline_center_no_button = [
  'topic'      => 'Testimonial',
  'title'      => 'What our clients say about their care',
  'subtitle'   => 'Real experiences from people who started treatment with us.',
  'alignment'  => 'center',
];
?>



<section class="section">
  <div class="container">
    <?php component('headline', $headline_center_no_button); ?>
    <div class="carousel carousel-testimonial js-life-carousel-testimonial mt-10">
      <div class="carousel-item bg-surface-muted rounded-panel grid grid-cols-4">
        <div class="col-span-2 flex flex-col items-stretch justify-between p-10">
          <div>
            <p class="font-display font-bold text-2xl color-strong">RR's products has helped me feel like myself again, it’s been life-changing.</p>
            <p class="text-base text-pretty leading-7 mt-5">"Before this, I was constantly worrying about my hair until a friend told me about RR Hair Clinic. Six months in and my hair looks thicker, fuller and I’ve seen actual regrowth. Their expert support and easy, reliable service have made all the difference”</p>
          </div>
          <div>
            
            <div class="mt-4 pt-4 border-t border-line">
              <div class="font-semibold color-strong">Faizal Nordin</div>
              <div class="color-muted">Bangsar, Kuala Lumpur</div>
            </div>
          </div>
        </div>
        <div class="col-span-2 grid grid-cols-2 gap-2 m-2">
          <div class="col-span-1 bg-tone-300 rounded-control aspect-3/5 relative">
            <div class="absolute bottom-2 left-2 bg-tone-500 rounded-inset px-4 py-2 font-semibold text-xs text-white">Day 1</div>
          </div>
          <div class="col-span-1 bg-tone-300 rounded-control aspect-3/5 relative">
            <div class="absolute bottom-2 left-2 bg-tone-500 rounded-inset px-4 py-2 font-semibold text-xs text-white">6 Months</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
