<?php
$events = get_sub_field('events');
?>
<div class="events">
  <?php if (!empty($events)): ?>
    <?php
    $categories = [];
    foreach ($events as $event) {
      $category = trim((string) ($event['category'] ?? ''));
      if ($category !== '') {
        $categories[$category] = $category;
      }
    }
    ?>

    <?php if (!empty($categories)): ?>
      <div class="events-filter" aria-label="<?php esc_attr_e('Events filtern', 'projecttheme'); ?>">
        <button class="events-filter-button is-active" type="button" data-event-filter="all">
          <?php esc_html_e('Alle', 'projecttheme'); ?>
        </button>
        <?php foreach ($categories as $category): ?>
          <button class="events-filter-button" type="button" data-event-filter="category" data-category="<?php echo esc_attr($category); ?>">
            <?php echo esc_html($category); ?>
          </button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="events-grid">
      <?php foreach ($events as $event_index => $event): ?>
        <?php
        $image_id = $event['image'] ?? 0;
        $title = $event['title'] ?? '';
        $description = $event['description'] ?? '';
        $date = $event['date'] ?? '';
        $category = trim((string) ($event['category'] ?? ''));
        $link = $event['button_link'] ?? null;
        $link_url = is_array($link) && !empty($link['url']) ? $link['url'] : '';
        $link_title = is_array($link) && !empty($link['title']) ? $link['title'] : '';
        $link_target = is_array($link) && !empty($link['target']) ? $link['target'] : '_self';
        $link_rel = $link_target === '_blank' ? 'noopener noreferrer' : '';
        $color_class = $event_index % 2 === 0 ? 'event-card--green' : 'event-card--pink';
        ?>
        <article class="event-card <?php echo esc_attr($color_class); ?>" data-event-category="<?php echo esc_attr($category); ?>">
          <?php if ($image_id): ?>
            <?php echo wp_get_attachment_image($image_id, 'large', false, [
              'class' => 'event-card-image',
              'loading' => 'lazy',
              'decoding' => 'async',
            ]); ?>
          <?php endif; ?>

          <div class="event-card-content">
            <?php if ($title): ?>
              <h2 class="event-card-title"><?php echo esc_html($title); ?></h2>
            <?php endif; ?>

            <?php if ($description): ?>
              <p class="event-card-description"><?php echo nl2br(esc_html($description)); ?></p>
            <?php endif; ?>

            <?php if ($date || $link_url): ?>
              <div class="event-card-footer">
                <?php if ($date): ?>
                  <span class="event-card-date"><?php echo esc_html($date); ?></span>
                <?php endif; ?>

                <?php if ($link_url): ?>
                  <a class="event-card-link"
                     href="<?php echo esc_url($link_url); ?>"
                     target="<?php echo esc_attr($link_target); ?>"
                     rel="<?php echo esc_attr($link_rel); ?>">
                    <?php echo esc_html($link_title ?: __('infos', 'projecttheme')); ?>
                  </a>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
