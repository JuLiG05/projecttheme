<?php
$body = get_sub_field('body');
?>
<div class="text-panel">
  <?php if ($body): ?>
    <div class="text-panel-content">
      <?php echo wp_kses_post($body); ?>
    </div>
  <?php endif; ?>
</div>
