<?php
$brand_name = get_sub_field('brand_name') ?: 'GRAZPBERRY';
$instagram_link = get_sub_field('instagram_link');
$instagram_url = is_array($instagram_link) && !empty($instagram_link['url']) ? $instagram_link['url'] : '';
$instagram_target = is_array($instagram_link) && !empty($instagram_link['target']) ? $instagram_link['target'] : '_self';
$instagram_rel = $instagram_target === '_blank' ? 'noopener noreferrer' : '';
$columns = get_sub_field('columns');
?>
<div class="desktop-module">
  <div class="footer-module-inner">
    <div class="footer-module-brand-area">
      <a class="footer-module-brand" href="<?php echo esc_url(home_url('/')); ?>">
        <?php echo esc_html($brand_name); ?>
      </a>

      <?php if ($instagram_url): ?>
        <a class="footer-module-social"
           href="<?php echo esc_url($instagram_url); ?>"
           target="<?php echo esc_attr($instagram_target); ?>"
           rel="<?php echo esc_attr($instagram_rel); ?>"
           aria-label="<?php esc_attr_e('Instagram', 'projecttheme'); ?>">
          <svg aria-hidden="true" viewBox="0 0 24 24" focusable="false">
            <rect x="3" y="3" width="18" height="18" rx="5"></rect>
            <circle cx="12" cy="12" r="4"></circle>
            <circle class="footer-module-social-dot" cx="17.5" cy="6.5" r="1"></circle>
          </svg>
        </a>
      <?php endif; ?>
    </div>

    <?php if (!empty($columns)): ?>
      <nav class="footer-module-nav" aria-label="<?php esc_attr_e('Desktop navigation', 'projecttheme'); ?>">
        <?php foreach ($columns as $column): ?>
          <div class="footer-module-column">
            <?php if (!empty($column['heading'])): ?>
              <h2 class="footer-module-heading"><?php echo esc_html($column['heading']); ?></h2>
            <?php endif; ?>

            <?php if (!empty($column['links'])): ?>
              <ul class="footer-module-links">
                <?php foreach ($column['links'] as $item): ?>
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
          </div>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>
  </div>
</div>
