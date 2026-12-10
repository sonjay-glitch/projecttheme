<?php
$title = get_sub_field('title') ?: __('FROM REBELLION TO RESISTANCE', 'projecttheme');
$intro_image_id = get_sub_field('intro_image');
$intro_text = get_sub_field('intro_text') ?: '<p>Punk emerged in the mid-1970s as a reaction against mainstream culture, political frustration, and the idea that music had to be polished, expensive, or technically perfect. In the US and the UK, young people turned to raw sounds, aggressive guitars, and direct lyrics to express their anger, boredom, and desire for change. Bands like the Ramones, Sex Pistols, and The Clash helped shape a movement that challenged the rules of music and society alike.</p>';
$attitude_text = get_sub_field('attitude_text') ?: "<p>But punk was never just about the sound. It was an attitude. You didn't need expensive equipment, a record deal, or anyone's permission to start something. People started their own bands, printed zines, organized gigs, customized their clothes, and built communities outside the mainstream. The DIY ethos became central to punk culture.</p>";
$subgenres_text = get_sub_field('subgenres_text') ?: '<p>Over time, punk evolved into countless subgenres. Hardcore pushed the music to faster, heavier extremes, while anarcho-punk connected it with political activism. Riot grrrl challenged sexism and brought feminist voices to the forefront, while post-punk explored darker, more experimental sounds.</p>';
$feature_image_id = get_sub_field('feature_image');
$feature_image_url = $feature_image_id ? wp_get_attachment_image_url($feature_image_id, 'large') : false;
$feature_image_alt = $feature_image_id ? (get_post_meta($feature_image_id, '_wp_attachment_image_alt', true) ?: get_the_title($feature_image_id)) : '';
$today_title = get_sub_field('today_title') ?: __('So, what does punk mean today?', 'projecttheme');
$today_text = get_sub_field('today_text') ?: "<p>Punk continues to evolve, but its spirit remains: question authority, challenge conformity, and create instead of waiting for permission. From basement gigs to independent collectives, local scenes survive through the people who support them. Punk isn't a uniform or a competition over who's the most authentic; it's about freedom, resistance, creativity, and choice.</p>";
$toggle_id = wp_unique_id('rtr-more-');
$statement = get_sub_field('statement') ?: __("The world doesn't need more people following the rules. It needs people willing to question them.", 'projecttheme');
?>
<div class="rebellion-to-resistance">
  <div class="rebellion-to-resistance__inner">
    <h2 class="rebellion-to-resistance__title"><?php echo esc_html($title); ?></h2>

    <div class="rebellion-to-resistance__main">
    <div class="rebellion-to-resistance__intro<?php echo $intro_image_id ? '' : ' rebellion-to-resistance__intro--no-image'; ?>">
      <?php if ($intro_image_id) : ?>
        <?php echo wp_get_attachment_image($intro_image_id, 'large', false, [
          'class'    => 'rebellion-to-resistance__image rebellion-to-resistance__image--intro',
          'loading'  => 'lazy',
          'decoding' => 'async',
        ]); ?>
      <?php endif; ?>
      <div class="rebellion-to-resistance__copy rebellion-to-resistance__copy--intro">
        <?php echo wp_kses_post($intro_text); ?>
      </div>
    </div>

    <div class="rebellion-to-resistance__body<?php echo $feature_image_url ? '' : ' rebellion-to-resistance__body--no-image'; ?>">
      <input type="checkbox" id="<?php echo esc_attr($toggle_id); ?>" class="rebellion-to-resistance__toggle">
      <div class="rebellion-to-resistance__copy rebellion-to-resistance__copy--body">
        <?php echo wp_kses_post($attitude_text); ?>
        <?php echo wp_kses_post($subgenres_text); ?>

        <div class="rebellion-to-resistance__today">
          <h3 class="rebellion-to-resistance__today-title"><?php echo esc_html($today_title); ?></h3>
          <div class="rebellion-to-resistance__copy rebellion-to-resistance__copy--today">
            <?php echo wp_kses_post($today_text); ?>
          </div>
        </div>
      </div>
      <label class="rebellion-to-resistance__more" for="<?php echo esc_attr($toggle_id); ?>">
        <span class="rebellion-to-resistance__more-open"><?php esc_html_e('Read more', 'projecttheme'); ?></span>
        <span class="rebellion-to-resistance__more-close"><?php esc_html_e('Read less', 'projecttheme'); ?></span>
      </label>
      <?php if ($feature_image_url) : ?>
        <div class="rebellion-to-resistance__image rebellion-to-resistance__image--feature"
             role="img"
             aria-label="<?php echo esc_attr($feature_image_alt); ?>"
             style="--feature-image: url('<?php echo esc_url($feature_image_url); ?>');"></div>
      <?php endif; ?>
    </div>

    <?php if ($statement) : ?>
      <p class="rebellion-to-resistance__statement"><?php echo esc_html($statement); ?></p>
    <?php endif; ?>
    </div><!-- /.rebellion-to-resistance__main -->
  </div>
</div>
