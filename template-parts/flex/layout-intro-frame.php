<?php
$image_id = get_sub_field('background_image');
$title = get_sub_field('title');
$text = get_sub_field('text');
$heading_tag = apply_filters('theme_intro_heading_tag', 'h1');
?>
<div class="intro-frame">
  <?php if ($image_id): ?>
    <div class="intro-frame-image-wrap">
      <?php echo wp_get_attachment_image($image_id, 'full', false, [
        'class' => 'intro-frame-image',
        'alt' => '',
        'aria-hidden' => 'true',
        'loading' => 'lazy',
        'decoding' => 'async',
      ]); ?>
    </div>
  <?php endif; ?>

  <div class="intro-frame-content">
    <div class="intro-frame-copy">
      <?php if ($title): ?>
        <<?php echo tag_escape($heading_tag); ?> class="intro-frame-title">
          <?php echo esc_html($title); ?>
        </<?php echo tag_escape($heading_tag); ?>>
      <?php endif; ?>

      <?php if ($text): ?>
        <div class="intro-frame-text rte"><?php echo wp_kses_post($text); ?></div>
      <?php endif; ?>
    </div>
  </div>
</div>
