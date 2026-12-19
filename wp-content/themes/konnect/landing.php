<?php
if (!defined('ABSPATH')) exit;

function konnect_crumbs() {
    $page = get_queried_object();
    if (!$page instanceof WP_Post || !function_exists('kvm_breadcrumb_items')) return '';
    $items = kvm_breadcrumb_items($page);
    $current = array_key_last($items);
    $out = '<nav class="kvm-crumbs" aria-label="Breadcrumb">';
    foreach ($items as $url => $label) {
        $out .= $url === $current ? '<span aria-current="page">' . esc_html($label) . '</span>'
            : '<a href="' . esc_url($url) . '">' . esc_html($label) . '</a><i aria-hidden="true">/</i>';
    }
    return $out . '</nav>';
}

// Each discipline has its own printed line motif, with smaller variations
// for the specialist pages. Only the SVG definitions carry the path data.
function konnect_plate($slug, $entry) {
    $shapes = [
        'digital-marketing' => 'M-112 0a112 64 0 1 0 224 0a112 64 0 1 0 -224 0Z',
        'performance-marketing' => 'M-119 -74H-14L110 0L-14 74H-119L-18 0Z',
        'seo-organic-growth' => 'M-101 -101H101V101H-101Z',
        'website-app-development' => 'M-112 -67Q-112 -94 -85 -94H85Q112 -94 112 -67V67Q112 94 85 94H-85Q-112 94 -112 67Z',
        'branding-creative' => 'M0 -122Q12 -12 122 0Q12 12 0 122Q-12 12 -122 0Q-12 -12 0 -122Z',
        'automation-ai-solutions' => 'M0 -112L97 -56V56L0 112L-97 56V-56Z',
    ];
    $group = $entry['parent'] ?? $slug;
    if ($entry['type'] === 'industry') $group = kvm_specialties()[$entry['related'][0]]['parent'];
    $path = $shapes[$group] ?? reset($shapes);
    $twist = isset($entry['parent']) ? 3 : 2;
    $turn = crc32($slug) % 180;
    $svg = '<svg class="kvm-plate" viewBox="-276 -276 552 552" aria-hidden="true" focusable="false">'
        . '<defs><linearGradient id="kvm-ink" x1="0" y1="0" x2="1" y2="1">'
        . '<stop stop-color="currentColor"/><stop offset=".44" stop-color="currentColor" stop-opacity=".85"/>'
        . '<stop offset=".68" stop-color="currentColor" stop-opacity=".55"/><stop offset=".86" stop-color="currentColor"/>'
        . '<stop offset="1" stop-color="currentColor" stop-opacity=".45"/></linearGradient>'
        . '<path id="kvm-line" d="' . $path . '" fill="#0d0b0c" stroke="url(#kvm-ink)" stroke-width="2.8" stroke-linejoin="round"/></defs>'
        . '<g transform="rotate(' . $turn . ')">';
    for ($i = 0; $i < 120; $i++) {
        $angle = $i * 3;
        $svg .= '<use href="#kvm-line" transform="rotate(' . $angle . ') translate(126 0) rotate(' . ($twist * $angle / 2) . ')"/>';
    }
    return $svg . '</g></svg>';
}

function konnect_landing_header() {
    $page = get_queried_object();
    if (!$page instanceof WP_Post || !function_exists('kvm_landing_catalog')) return '';
    $slug = $page->post_name;
    $entry = kvm_landing_catalog()[$slug] ?? null;
    if (!$entry || post_password_required($page)) return konnect_crumbs() . '<h1>' . esc_html(get_the_title($page)) . '</h1>';
    $sector = $entry['type'] === 'industry';
    $links = kvm_landing_connections($page, $entry);
    $interest = $sector ? '' : $entry['name'];
    $url = $sector ? home_url('/contact/#enquiry') : kvm_booking_url($interest);
    $action = $sector ? 'Get in touch' : 'Book a call';
    $choices = $sector ? 'Relevant services' : 'What’s included';
    $jump = $links['choices'] ? '#offerings' : '#details';
    ob_start();
    echo konnect_crumbs(); ?>
    <div class="kvm-hero">
      <div class="kvm-lead">
        <h1><?php echo esc_html(kvm_landing_title($page)); ?></h1>
        <p><?php echo esc_html($page->post_excerpt); ?></p>
        <div class="kvm-actions">
          <a class="kvm-action" href="<?php echo esc_url($url); ?>"><?php echo esc_html($action); ?></a>
          <?php if ($links['choices'] || trim($page->post_content)): ?><a class="kvm-jump" href="<?php echo esc_attr($jump); ?>"><?php echo $links['choices'] ? 'View services' : 'View details'; ?></a><?php endif; ?>
        </div>
      </div>
      <?php echo has_post_thumbnail($page) ? get_the_post_thumbnail($page, 'large', ['class' => 'kvm-cover']) : konnect_plate($slug, $entry); ?>
    </div>
    <?php if ($links['choices']): ?>
      <section class="kvm-spread" id="offerings"><h2><?php echo esc_html($choices); ?></h2>
        <div class="kvm-directory"><?php echo $links['choices']; ?></div>
      </section>
    <?php endif;
    return ob_get_clean();
}

function konnect_landing_footer() {
    $page = get_queried_object();
    if (!$page instanceof WP_Post || post_password_required($page) || !function_exists('kvm_landing_catalog')) return '';
    $entry = kvm_landing_catalog()[$page->post_name] ?? null;
    if (!$entry) return do_shortcode('[konnect_booking]');
    $links = kvm_landing_connections($page, $entry);
    $out = '';
    foreach (['work' => 'Related work', 'paths' => 'Explore further'] as $key => $title) {
        if ($links[$key]) $out .= '<section class="kvm-spread kvm-' . $key . '"><h2>' . $title . '</h2><div class="kvm-directory">' . $links[$key] . '</div></section>';
    }
    $url = home_url('/contact/');
    if ($entry['type'] !== 'industry') $url = add_query_arg('interest', rawurlencode($entry['name']), $url);
    return $out . '<section class="kvm-close"><h2>Tell us about your project.</h2><a class="kvm-action" href="'
        . esc_url($url . '#enquiry') . '">Send a brief</a></section>';
}

function konnect_article_links() {
    $service = get_post_meta(get_queried_object_id(), '_kvm_guide_service', true);
    $page = function_exists('kvm_landing_page') ? kvm_landing_page($service) : null;
    $link = $page ? kvm_directory_row($page) : '';
    return '<section class="kvm-spread"><h2>Next steps</h2><div class="kvm-directory">' . $link .
        '<a class="text-link" href="/blog/">More insights ↗</a></div></section>';
}

add_action('init', function () {
    foreach (['landing-header' => 'konnect_landing_header', 'landing-footer' => 'konnect_landing_footer',
        'breadcrumbs' => 'konnect_crumbs', 'article-links' => 'konnect_article_links'] as $block => $callback) {
        register_block_type('konnect/' . $block, ['api_version' => 3, 'render_callback' => $callback, 'supports' => ['inserter' => false]]);
    }
});
