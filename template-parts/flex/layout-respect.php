<?php
$title = get_sub_field('title') ?: __('RESPECT', 'projecttheme');
$statements = get_sub_field('statements');

if (!is_array($statements) || !$statements) {
  $statements = [
    ['statement' => 'Leave your ego at the door. Nobody is too punk to be kind.'],
    ['statement' => 'Buy merch if you can, share music, and spread the word.'],
    ['statement' => "Respect people's boundaries — on and off the dance floor."],
    ['statement' => "Don't judge someone by their outfit or how long they've been around."],
    ['statement' => 'Support local bands and small venues.'],
    ['statement' => 'Support especially the people organising events.'],
  ];
}

$statements = array_values(array_filter(array_map(static function ($row) {
  return trim((string) ($row['statement'] ?? ''));
}, $statements)));
?>
<div class="respect">
  <div class="respect__inner">
    <h2 class="respect__title"><?php echo esc_html($title); ?></h2>
    <ol class="respect__statements">
      <?php foreach ($statements as $statement) : ?>
        <li class="respect__statement">
          <span><?php echo esc_html($statement); ?></span>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</div>
