<?php
$image_id = get_sub_field('image');
?>
<div class="diy">
  <div class="diy__inner">
    <h2 class="diy__letters" aria-label="DIY">
      <span aria-hidden="true">D</span>
      <span aria-hidden="true">I</span>
      <span aria-hidden="true">Y</span>
    </h2>

    <p class="diy__tagline"><?php esc_html_e('or die trying', 'projecttheme'); ?></p>

    <div class="diy__content<?php echo $image_id ? '' : ' diy__content--no-image'; ?>">
      <p class="diy__copy diy__copy--independence">
        <?php esc_html_e('Punk is about independence, self-expression, and questioning the status quo.', 'projecttheme'); ?>
      </p>

      <?php if ($image_id) : ?>
        <figure class="diy__visual">
          <?php echo wp_get_attachment_image($image_id, 'large', false, [
            'class'    => 'diy__image',
            'loading'  => 'lazy',
            'decoding' => 'async',
          ]); ?>
        </figure>
      <?php endif; ?>

      <p class="diy__copy diy__copy--practice">
        <?php esc_html_e("It's about making things yourself, supporting small artists, standing up against discrimination, and building a community where everyone gets a chance to belong.", 'projecttheme'); ?>
      </p>
    </div>
  </div>
</div>
