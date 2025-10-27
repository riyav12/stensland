<section class="client-reviews-section">
  <div class="container">
    <div class="client-reviews-wrapper">

      <!-- Left: Heading -->
      <div class="client-reviews-left">
        <?php 
          $heading = get_field('client_reviews_heading');
        ?>
        <h2 class="client-reviews-title">
          <?php echo $heading ? nl2br( esc_html($heading) ) : 'Your heading here'; ?>
        </h2>
      </div>

      <!-- Right: Review content -->
      <div class="client-reviews-right">
        <?php 
          $review_text = get_field('client_reviews_text');
        ?>
        <p class="client-review-text">
          <?php echo $review_text ? esc_html($review_text) : 'Client review text goes here.'; ?>
        </p>

        <?php 
          $author_image = get_field('client_reviews_author_image');
          $author_name  = get_field('client_reviews_author_name');
          $author_role  = get_field('client_reviews_author_role');
        ?>
        <?php if( $author_name ): ?>
        <div class="client-review-author">
          <?php if( $author_image && is_array($author_image) && isset($author_image['url']) ): ?>
            <img src="<?php echo esc_url($author_image['url']); ?>" alt="<?php echo esc_attr($author_name); ?>" class="client-author-img">
          <?php endif; ?>
          <div class="client-author-info">
            <h4 class="client-author-name"><?php echo esc_html($author_name); ?></h4>
            <p class="client-author-role"><?php echo esc_html($author_role); ?></p>
          </div>
        </div>
        <?php endif; ?>
      </div>

    </div>
  </div>

  <?php 
    $pattern_image = get_field('client_reviews_pattern_image');
    if( $pattern_image && is_array($pattern_image) && isset($pattern_image['url']) ): ?>
      <img src="<?php echo esc_url($pattern_image['url']); ?>" alt="" class="review-pattern">
  <?php endif; ?>
</section>
