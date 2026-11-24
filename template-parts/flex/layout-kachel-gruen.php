<?php
$image_id    = get_sub_field('image');
$title       = get_sub_field('title');
$description = get_sub_field('description');
$link        = get_sub_field('button_link');

$link_url    = is_array($link) && !empty($link['url']) ? $link['url'] : '';
$link_title  = is_array($link) && !empty($link['title']) ? $link['title'] : '';
$link_target = is_array($link) && !empty($link['target']) ? $link['target'] : '_self';
$link_rel    = $link_target === '_blank' ? 'noopener noreferrer' : '';
?>
<article class="kachel-gruen-card">
  <div class="kachel-gruen-media">
    <?php if ($image_id): ?>
      <?php echo wp_get_attachment_image($image_id, 'large', false, [
        'class' => 'kachel-gruen-image',
        'loading' => 'lazy',
        'decoding' => 'async',
      ]); ?>
    <?php endif; ?>
  </div>

  <div class="kachel-gruen-body">
    <div class="kachel-gruen-copy">
      <?php if ($title): ?>
        <h2 class="kachel-gruen-title"><?php echo esc_html($title); ?></h2>
      <?php endif; ?>

      <?php if ($description): ?>
        <p class="kachel-gruen-description"><?php echo nl2br(esc_html($description)); ?></p>
      <?php endif; ?>
    </div>

    <?php if ($link_url): ?>
      <a class="kachel-gruen-link"
         href="<?php echo esc_url($link_url); ?>"
         target="<?php echo esc_attr($link_target); ?>"
         rel="<?php echo esc_attr($link_rel); ?>"
         aria-label="<?php echo esc_attr($link_title ?: __('Open link', 'projecttheme')); ?>">
        <svg aria-hidden="true" viewBox="0 0 24 24" focusable="false">
          <circle cx="12" cy="12" r="9"></circle>
          <ellipse cx="12" cy="12" rx="4" ry="9"></ellipse>
          <path d="M3 12h18M4.5 8h15M4.5 16h15"></path>
        </svg>
      </a>
    <?php endif; ?>
  </div>
</article>
