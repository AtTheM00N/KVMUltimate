<?php
if (!defined('ABSPATH')) exit;

function konnect_brand_link() {
    return '<a class="site-brand" href="' . esc_url(home_url('/')) . '" aria-label="Konnect Vision Media home">'
        . '<img src="' . esc_url(get_theme_file_uri('/assets/konnect-logo.webp')) . '" alt="" width="46" height="33">'
        . '<span class="site-brand-name">Konnect<span>Vision Media</span></span></a>';
}

function konnect_header_booking() {
    if (function_exists('kvm_booking_link')) {
        $service = '';
        if (is_page_template(['service-hub', 'service-landing', 'service-detail'])) {
            $service = kvm_landing_catalog()[get_queried_object()->post_name]['name'] ?? '';
        }
        return kvm_booking_link($service, 'header-booking');
    }
    return '<a class="booking-link header-booking" href="' . esc_url(home_url('/contact/#enquiry')) . '">Book a call</a>';
}

function konnect_navigation() {
    $paths = ['services' => 'Services', 'industries' => 'Industries', 'work' => 'Work', 'about' => 'About', 'blog' => 'Insights', 'contact' => 'Contact'];
    $links = [];
    foreach ($paths as $path => $label) {
        if (function_exists('kvm_public_page') && !kvm_public_page($path)) continue;
        $links[home_url('/' . $path . '/')] = $label;
    }
    return $links;
}

function konnect_render_header($attributes) {
    $campaign = !empty($attributes['campaign']);
    $navigation = '';
    $ancestors = is_page() ? get_post_ancestors(get_queried_object_id()) : [];
    $section = $ancestors ? get_post_field('post_name', end($ancestors)) : '';
    if (is_singular('post')) $section = 'blog';
    if (is_singular('kvm_project')) $section = 'work';
    foreach (konnect_navigation() as $path => $label) {
        $slug = basename(wp_parse_url($path, PHP_URL_PATH));
        $current = is_page($slug) ? ' aria-current="page"' : ($slug === $section ? ' aria-current="location"' : '');
        $navigation .= '<a href="' . esc_url($path) . '"' . $current . '>' . esc_html($label) . '</a>';
    }
    ob_start(); ?>
    <header class="site-header konnect-header">
      <?php echo konnect_brand_link(); ?>
      <?php if (!$campaign): ?><nav class="kvm-nav" aria-label="Main navigation"><?php echo $navigation; ?></nav><?php endif; ?>
      <div class="konnect-header-actions">
        <?php if (!$campaign): ?>
          <button class="menu-toggle" type="button" aria-controls="site-menu" aria-expanded="false" aria-haspopup="dialog">Menu</button>
        <?php endif; ?>
        <?php echo konnect_header_booking(); ?>
      </div>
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

function konnect_home_directory() {
    $sections = [];
    if (kvm_public_page('industries')) {
        foreach (kvm_industries() as $slug => $entry) {
            if ($page = kvm_landing_page($slug)) $sections['Industries'][] = $page;
        }
    }
    if (kvm_public_page('blog') && ($articles = kvm_latest_guides(3))) $sections['Latest insights'] = $articles;
    $html = '<div class="konnect-directory">';
    if ($work = kvm_public_page('work')) {
        $reports = kvm_has_public_reports() ? kvm_approved_search_reports() : [];
        if ($reports) {
            $report = reset($reports);
            $html .= '<div class="konnect-proof"><h2>Client results</h2><div><p>' . esc_html($report['client'] . ' · ' . $report['period'])
                . '</p><p>' . esc_html($report['clicks'] . ' search clicks and ' . $report['impressions'] . ' impressions. ' . $report['comparison'])
                . '</p><a href="' . esc_url(get_permalink($work)) . '#client-results">View search reports ↗</a></div></div>';
        } else {
            $html .= '<div class="konnect-proof"><h2>Our portfolio</h2><a href="' . esc_url(get_permalink($work)) . '">Explore our work ↗</a></div>';
        }
    }
    foreach ($sections as $title => $items) {
        $html .= '<div><h2>' . esc_html($title) . '</h2><div>';
        foreach ($items as $item) {
            $html .= '<a href="' . esc_url(get_permalink($item)) . '">' . esc_html($item->post_title) . '<span aria-hidden="true">↗</span></a>';
        }
        $html .= '</div></div>';
    }
    return $html . '</div>';
}

function konnect_footer_links() {
    $html = '<nav class="kvm-footer-links" aria-label="Site links">';
    foreach (konnect_navigation() as $url => $label) {
        $html .= '<a href="' . esc_url($url) . '">' . esc_html($label) . '</a>';
    }
    return $html . '</nav>';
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
        'render_callback' => static fn() => konnect_brand_link() . konnect_footer_links(),
    ]);
});

add_action('enqueue_block_editor_assets', function () {
    wp_enqueue_script('konnect-shell-editor', get_theme_file_uri('/assets/shell-editor.js'), ['wp-blocks', 'wp-element', 'wp-server-side-render', 'wp-block-editor'], (string) filemtime(get_theme_file_path('/assets/shell-editor.js')), true);
});
