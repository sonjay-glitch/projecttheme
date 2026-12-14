<?php
/**
 * Rendert die ACF Flexible-Content-Felder aus `page_modules`
 * Erwartet pro Layout ein Partial unter: /template-parts/flex/layout-*.php
 */

if (!function_exists('have_rows') || !have_rows('page_modules')) {
  return;
}

while (have_rows('page_modules')) : the_row();

  // Section-Optionen 
  $row_layout = get_row_layout();
  $full_width_layout = in_array($row_layout, ['hero_basic', 'image_left_text_right', 'text_left_image_right', 'concerts', 'club_events', 'where_to_go', 'respect', 'rebellion_to_resistance', 'diy'], true);
  $opts = [
    'name'       => $row_layout,
    'container'  => $full_width_layout ? 'none' : (get_sub_field('container') ?: 'container-lg'),
    'padding_y'  => $full_width_layout ? 'py-0' : (get_sub_field('padding_y') ?: 'py-5'),
    'bg'         => get_sub_field('background') ?: 'none',
    'id'         => get_sub_field('id-anchor') ?: '',
    'show_on'    => get_sub_field('show-on') ?: 'everywhere',
  ];

  // Öffne Section-Hülle nur, wenn Helper existieren – sonst simple Wrapper
  if (function_exists('section_open')) {
    section_open($opts);
  } else {
    $name = $opts['name'];
    $id   = $opts['id'] ? ' id="'.esc_attr($opts['id']).'"' : '';
    $cont = $opts['container'];
    $py   = $opts['padding_y'];
    echo '<section'.$id.' class="'.$name.' '.$py.'">';
    if ($cont !== 'none') echo '<div class="'.$cont.'">';
  }

  switch (get_row_layout()) {
    case 'header':
      get_template_part('template-parts/flex/layout', 'header'); break;

    case 'concerts':
      get_template_part('template-parts/flex/layout', 'concerts'); break;

    case 'club_events':
      get_template_part('template-parts/flex/layout', 'club-events'); break;

    case 'hero_basic':
      get_template_part('template-parts/flex/layout', 'hero-basic'); break;

    case 'intro':
      get_template_part('template-parts/flex/layout', 'intro'); break;

    case 'text_1col':
      get_template_part('template-parts/flex/layout', 'text-1col'); break;

    case 'privacy_policy':
      get_template_part('template-parts/flex/layout', 'privacy-policy'); break;

    case 'impressum':
      get_template_part('template-parts/flex/layout', 'impressum'); break;

    case 'text_2col':
      get_template_part('template-parts/flex/layout', 'text-2col'); break;

    case 'text_3col':
      get_template_part('template-parts/flex/layout', 'text-3col'); break;

    case 'text_4col':
      get_template_part('template-parts/flex/layout', 'text-4col'); break;

    case 'text_left_image_right':
      get_template_part('template-parts/flex/layout', 'text-left-image-right'); break;

    case 'image_left_text_right':
      get_template_part('template-parts/flex/layout', 'image-left-text-right'); break;

    case 'image_slider':
      get_template_part('template-parts/flex/layout', 'image-slider'); break;

    case 'bildboxen':
      get_template_part('template-parts/flex/layout', 'bildboxen'); break;

    case 'galerie':
      get_template_part('template-parts/flex/layout', 'galerie'); break;

    case 'tabs':
      get_template_part('template-parts/flex/layout', 'tabs'); break;

    case 'akkordeon':
      get_template_part('template-parts/flex/layout', 'akkordeon'); break;

    case 'breaker':
      get_template_part('template-parts/flex/layout', 'breaker'); break;

    case 'code_editor':
      get_template_part('template-parts/flex/layout', 'code-editor'); break;

    case 'google_map':
      get_template_part('template-parts/flex/layout', 'google-map'); break;

    case 'project_highlight':
    get_template_part('template-parts/flex/layout', 'project-highlight'); break;

    case 'about_punk':
      get_template_part('template-parts/flex/layout', 'about-punk'); break;

    case 'where_to_go':
      get_template_part('template-parts/flex/layout', 'where-to-go'); break;

    case 'respect':
      get_template_part('template-parts/flex/layout', 'respect'); break;

    case 'rebellion_to_resistance':
      get_template_part('template-parts/flex/layout', 'rebellion-to-resistance'); break;

    case 'diy':
      get_template_part('template-parts/flex/layout', 'diy'); break;
  }

  if (function_exists('section_close')) {
    section_close($opts);
  } else {
    if ($opts['container'] !== 'none') echo '</div>';
    echo '</section>';
  }

endwhile;