<?php
$brand_name = get_sub_field('brand_name') ?: 'GRAZPBERRY';
$links = get_sub_field('links');
?>
<nav class="nav-module" aria-label="<?php esc_attr_e('Primary navigation', 'projecttheme'); ?>">
  <a class="nav-module-brand" href="<?php echo esc_url(home_url('/')); ?>">
    <?php echo esc_html($brand_name); ?>
  </a>

  <?php if (!empty($links)): ?>
    <ul class="nav-module-links">
      <?php foreach ($links as $item): ?>
        <?php
        $link = $item['link'] ?? null;
        $link_url = is_array($link) && !empty($link['url']) ? $link['url'] : '';
        $link_title = is_array($link) && !empty($link['title']) ? $link['title'] : '';
        $link_target = is_array($link) && !empty($link['target']) ? $link['target'] : '_self';
        $link_rel = $link_target === '_blank' ? 'noopener noreferrer' : '';
        ?>
        <?php if ($link_url && $link_title): ?>
          <li>
            <a href="<?php echo esc_url($link_url); ?>"
               target="<?php echo esc_attr($link_target); ?>"
               rel="<?php echo esc_attr($link_rel); ?>">
              <?php echo esc_html($link_title); ?>
            </a>
          </li>
        <?php endif; ?>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</nav>
