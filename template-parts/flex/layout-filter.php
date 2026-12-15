<?php
$title = get_sub_field('title');
$all_label = get_sub_field('all_label');
$items = get_sub_field('items') ?: [];
$target = get_sub_field('target');

$all_label = $all_label ?: __('Alle', 'projecttheme');
$target = is_string($target) ? trim($target) : '';
$filter_id = 'filter-' . wp_unique_id();
?>
<div class="projecttheme-filter" id="<?php echo esc_attr($filter_id); ?>" role="group" aria-label="<?php echo esc_attr($title ?: __('Filter', 'projecttheme')); ?>"<?php if ($target): ?> data-filter-target="<?php echo esc_attr($target); ?>"<?php endif; ?>>
  <?php if ($title): ?>
    <span class="projecttheme-filter-title"><?php echo esc_html($title); ?></span>
  <?php endif; ?>

  <button class="projecttheme-filter-button is-active"
          type="button"
          data-filter-category=""
          aria-pressed="true">
    <?php echo esc_html($all_label); ?>
  </button>

  <?php foreach ($items as $item):
    $label = trim((string) ($item['label'] ?? ''));
    $category = trim((string) ($item['category'] ?? '')) ?: $label;
    if ($label === '') continue;
  ?>
    <button class="projecttheme-filter-button"
            type="button"
            data-filter-category="<?php echo esc_attr($category); ?>"
            aria-pressed="false">
      <?php echo esc_html($label); ?>
    </button>
  <?php endforeach; ?>
</div>
