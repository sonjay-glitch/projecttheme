<?php
/**
 * Where to go directory
 * ACF fields: title, categories (category_title, locations: place_title, address, description, image, link)
 */

$title      = get_sub_field('title') ?: __('Where to go', 'projecttheme');
$categories = get_sub_field('categories') ?: [];
?>
<div class="where-to-go">
  <div class="where-to-go__inner">
    <h1 class="where-to-go__title"><?php echo esc_html($title); ?></h1>

    <?php foreach ($categories as $category) :
      $category_title = $category['category_title'] ?? '';
      $locations      = $category['locations'] ?? [];

      if (empty($locations)) {
        continue;
      }

      $category_id = wp_unique_id('where-to-go-category-');
    ?>
      <section class="where-to-go__category"<?php echo $category_title ? ' aria-labelledby="' . esc_attr($category_id) . '"' : ''; ?>>
        <?php if ($category_title) : ?>
          <h2 class="where-to-go__category-title" id="<?php echo esc_attr($category_id); ?>">
            <?php echo esc_html($category_title); ?>
          </h2>
        <?php endif; ?>

        <div class="where-to-go__grid">
          <?php foreach ($locations as $location) :
            $place_title = $location['place_title'] ?? '';
            $address     = $location['address'] ?? '';
            $description = $location['description'] ?? '';
            $image_id    = $location['image'] ?? 0;
            $link        = $location['link'] ?? [];
            $url         = is_array($link) ? ($link['url'] ?? '') : '';
            $target      = is_array($link) && !empty($link['target']) ? $link['target'] : '_self';
          ?>
            <article class="where-to-go__card">
              <div class="where-to-go__card-content">
                <div class="where-to-go__copy">
                  <?php if ($place_title) : ?>
                    <h3 class="where-to-go__place-title"><?php echo esc_html($place_title); ?></h3>
                  <?php endif; ?>

                  <?php if ($address) : ?>
                    <p class="where-to-go__address"><?php echo esc_html($address); ?></p>
                  <?php endif; ?>

                  <?php if ($description) : ?>
                    <div class="where-to-go__description"><?php echo wp_kses_post($description); ?></div>
                  <?php endif; ?>

                  <?php if ($url) : ?>
                    <a class="where-to-go__visit-link"
                       href="<?php echo esc_url($url); ?>"
                       target="<?php echo esc_attr($target); ?>"
                       <?php echo $target === '_blank' ? 'rel="noopener noreferrer"' : ''; ?>>
                      <?php echo esc_html__('Website >', 'projecttheme'); ?>
                    </a>
                  <?php endif; ?>
                </div>

                <?php if ($image_id) : ?>
                  <?php echo wp_get_attachment_image($image_id, 'large', false, [
                    'class'    => 'where-to-go__image',
                    'loading'  => 'lazy',
                    'decoding' => 'async',
                  ]); ?>
                <?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endforeach; ?>
  </div>
</div>
