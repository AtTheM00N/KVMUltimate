<?php
if (!defined('ABSPATH')) exit;

function konnect_brand_link() {
    return '<a class="site-brand" href="' . esc_url(home_url('/')) . '" aria-label="Konnect Vision Media home">'
        . '<img src="' . esc_url(get_theme_file_uri('/assets/konnect-logo.webp')) . '" alt="" width="46" height="33">'
        . '<span class="site-brand-name">Konnect<span>Vision Media</span></span></a>';
}

function konnect_header_booking() {
    if (function_exists('kvm_booking_link')) return kvm_booking_link('', 'header-booking');
    return '<a class="booking-link header-booking" href="' . esc_url(home_url('/contact/#enquiry')) . '">Book a call</a>';
}

function konnect_render_header($attributes) {
    $campaign = !empty($attributes['campaign']);
    $links = ['/work/' => 'Work', '/services/' => 'Services', '/about/' => 'Studio', '/contact/' => 'Contact'];
    $navigation = '';
    foreach ($links as $path => $label) {
        $current = is_page(trim($path, '/')) ? ' aria-current="page"' : '';
        $navigation .= '<a href="' . esc_url(home_url($path)) . '"' . $current . '>' . esc_html($label) . '</a>';
    }
    ob_start(); ?>
    <header class="site-header konnect-header">
      <?php echo konnect_brand_link(); ?>
      <div class="konnect-header-actions">
        <?php if (!$campaign): ?>
          <button class="menu-toggle" type="button" aria-controls="site-menu" aria-expanded="false" aria-haspopup="dialog">Menu</button>
        <?php endif; ?>
        <?php echo konnect_header_booking(); ?>
      </div>
      <?php if (!$campaign): ?>
        <nav class="fallback-nav" aria-label="Main navigation"><?php echo $navigation; ?></nav>
      <?php endif; ?>
    </header>
    <?php if (!$campaign): ?>
      <dialog class="site-menu konnect-menu" id="site-menu" aria-label="Main navigation">
        <div class="konnect-menu-top">
          <?php echo konnect_brand_link(); ?>
          <div class="konnect-header-actions">
            <button class="menu-close" type="button" autofocus>Close</button>
            <?php echo konnect_header_booking(); ?>
          </div>
        </div>
        <nav aria-label="Main navigation"><?php echo $navigation; ?></nav>
      </dialog>
    <?php endif;
    return ob_get_clean();
}

add_action('init', function () {
    register_block_type('konnect/site-header', [
        'api_version' => 3,
        'attributes' => ['campaign' => ['type' => 'boolean', 'default' => false]],
        'supports' => ['html' => false],
        'render_callback' => 'konnect_render_header',
    ]);
    register_block_type('konnect/footer-brand', [
        'api_version' => 3,
        'supports' => ['html' => false],
        'render_callback' => 'konnect_brand_link',
    ]);
});

add_action('enqueue_block_editor_assets', function () {
    wp_enqueue_script('konnect-shell-editor', get_theme_file_uri('/assets/shell-editor.js'), ['wp-blocks', 'wp-element', 'wp-server-side-render', 'wp-block-editor'], '5.0.0', true);
});
