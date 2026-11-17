<?php
/**
 * Bild links – Text rechts
 * Felder: image (ID), headline (text), text (wysiwyg)
 */
$img_id   = get_sub_field('image');
$subheading = get_sub_field('subheading');
$description     = get_sub_field('description');
$date    = get_sub_field('date');
$cta    = get_sub_field('button_link');               // ['url','title','target']


// CTA aufbereiten
$cta_url    = is_array($cta) && !empty($cta['url'])   ? $cta['url']   : '';
$cta_title  = is_array($cta) && !empty($cta['title']) ? $cta['title'] : '';
$cta_target = is_array($cta) && !empty($cta['target'])? $cta['target']: '_self';
$cta_rel    = $cta_target === '_blank' ? 'noopener noreferrer' : '';


?>

<div class="row align-items-center g-5">

    <?php
    if ($img_id) {
      echo wp_get_attachment_image($img_id, 'large', false, [
        'class'    => 'img-fluid rounded',
        'loading'  => 'lazy',
        'decoding' => 'async',
      ]);
    }
    ?>
    <?php if ($subheading): ?><h2 class="mb-3"><?php echo esc_html($subheading); ?></h2><?php endif; ?>
    <?php if ($description): ?><div class="rte"><?php echo wp_kses_post($description); ?></div><?php endif; ?>
    <?php if ($date): ?><div class="mb-3"><strong><?php echo esc_html($date); ?></strong></div><?php endif; ?>
    <?php if ($cta_url): ?>
      <a class="btn btn-primary"
         href="<?php echo esc_url($cta_url); ?>"
         target="<?php echo esc_attr($cta_target); ?>"
         rel="<?php echo esc_attr($cta_rel); ?>">
        <?php echo esc_html($cta_title ?: __('Mehr', 'projecttheme')); ?>
      </a>
    <?php endif; ?>
</div>
