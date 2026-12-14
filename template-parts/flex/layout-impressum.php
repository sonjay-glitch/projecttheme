<?php
$title    = get_sub_field('title');
$sections = get_sub_field('sections') ?: [];
?>
<div class="impressum">
  <?php if ($title): ?>
    <h1 class="impressum__title"><?php echo esc_html($title); ?></h1>
  <?php endif; ?>

  <?php foreach ($sections as $section) :
    $heading = $section['heading'] ?? '';
    $text    = $section['text'] ?? '';

    if (!$heading && !$text) {
      continue;
    }
  ?>
    <section class="impressum__section">
      <?php if ($heading): ?>
        <h2 class="impressum__heading"><?php echo esc_html($heading); ?></h2>
      <?php endif; ?>

      <?php if ($text): ?>
        <div class="impressum__text"><?php echo wp_kses_post($text); ?></div>
      <?php endif; ?>
    </section>
  <?php endforeach; ?>
</div>
