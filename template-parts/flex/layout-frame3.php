<?php
$body          = get_sub_field('body');
$banner_text   = get_sub_field('banner_text', false);
$heading       = get_sub_field('form_heading');
$name_label    = get_sub_field('name_label') ?: __('Name', 'projecttheme');
$email_label   = get_sub_field('email_label') ?: __('E-Mail', 'projecttheme');
$message_label = get_sub_field('message_label') ?: __('Your Thoughts:', 'projecttheme');
$button_label  = get_sub_field('button_label') ?: __('Send', 'projecttheme');
$form_id       = wp_unique_id('frame3-');

$form_status = '';
if (isset($_GET['formular_status']) && is_string($_GET['formular_status'])) {
  $form_status = sanitize_key(wp_unslash($_GET['formular_status']));
}

$status_messages = [
  'success' => __('Thank you for your message. It has been sent.', 'projecttheme'),
  'invalid' => __('Please check the form and try again.', 'projecttheme'),
  'error'   => __('Your message could not be sent. Please try again later.', 'projecttheme'),
];
?>
<div class="frame3">
  <?php if ($body): ?>
    <div class="frame3-copy rte"><?php echo wp_kses_post($body); ?></div>
  <?php endif; ?>

  <?php if ($banner_text): ?>
    <div class="frame3-banner"><?php echo esc_html($banner_text); ?></div>
  <?php endif; ?>

  <div class="frame3-form-card">
    <?php if ($heading): ?>
      <h2 class="frame3-form-heading"><?php echo esc_html($heading); ?></h2>
    <?php endif; ?>

    <form class="frame3-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
      <input type="hidden" name="action" value="projecttheme_submit_formular">
      <?php wp_nonce_field('projecttheme_submit_formular', 'formular_nonce'); ?>

      <?php if (isset($status_messages[$form_status])): ?>
        <p class="frame3-status<?php echo 'success' === $form_status ? ' is-success' : ' is-error'; ?>"
           <?php echo 'success' === $form_status ? 'role="status"' : 'role="alert"'; ?>>
          <?php echo esc_html($status_messages[$form_status]); ?>
        </p>
      <?php endif; ?>

      <div class="frame3-fields">
        <div class="frame3-row">
          <div class="frame3-field">
            <label class="frame3-visually-hidden" for="<?php echo esc_attr($form_id . '-name'); ?>">
              <?php echo esc_html($name_label); ?>
            </label>
            <input id="<?php echo esc_attr($form_id . '-name'); ?>"
                   name="name"
                   type="text"
                   placeholder="<?php echo esc_attr($name_label); ?>"
                   autocomplete="name"
                   maxlength="120"
                   required>
          </div>

          <div class="frame3-field">
            <label class="frame3-visually-hidden" for="<?php echo esc_attr($form_id . '-email'); ?>">
              <?php echo esc_html($email_label); ?>
            </label>
            <input id="<?php echo esc_attr($form_id . '-email'); ?>"
                   name="email"
                   type="email"
                   placeholder="<?php echo esc_attr($email_label); ?>"
                   autocomplete="email"
                   maxlength="254"
                   required>
          </div>
        </div>

        <div class="frame3-field frame3-message-field">
          <label class="frame3-visually-hidden" for="<?php echo esc_attr($form_id . '-message'); ?>">
            <?php echo esc_html($message_label); ?>
          </label>
          <textarea id="<?php echo esc_attr($form_id . '-message'); ?>"
                    name="message"
                    placeholder="<?php echo esc_attr($message_label); ?>"
                    rows="6"
                    maxlength="10000"
                    required></textarea>
        </div>

        <div class="frame3-honeypot" aria-hidden="true">
          <label for="<?php echo esc_attr($form_id . '-company-website'); ?>">Leave this field empty</label>
          <input id="<?php echo esc_attr($form_id . '-company-website'); ?>"
                 name="company_website"
                 type="text"
                 tabindex="-1"
                 autocomplete="off">
        </div>

        <button class="frame3-submit" type="submit"><?php echo esc_html($button_label); ?></button>
      </div>
    </form>
  </div>
</div>
