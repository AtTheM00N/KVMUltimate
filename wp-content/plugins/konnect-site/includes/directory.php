<?php
if (!defined('ABSPATH')) exit;

add_action('init', function () {
    add_post_type_support('page', 'excerpt');
    foreach (['sectors' => 'kvm_sectors', 'guides' => 'kvm_guides_index', 'receipt' => 'kvm_receipt'] as $name => $callback) {
        register_block_type('konnect/' . $name, ['api_version' => 3, 'render_callback' => $callback]);
    }
});

function kvm_index_symbol($slug) {
    // All index drawings share a 32-unit grid. Text alone identifies the link.
    $paths = [
        'healthcare' => 'M12 3h8v9h9v8h-9v9h-8v-9H3v-8h9z',
        'ecommerce' => 'M5 10h22l2 19H3z M11 14V8a5 5 0 0 1 10 0v6',
        'education' => 'M2 12l14-8 14 8-14 8z M7 15v8l9 5 9-5v-8 M30 12v10',
        'restaurants-hospitality' => 'M2 24h28 M4 24a12 12 0 1 1 24 0 M16 12V7 M13 7h6 M5 28h22',
        'real-estate' => 'M4 29V12l12-9 12 9v17h-8V18h-8v11z',
        'check-a-local-service-page' => 'M16 29S5 19 5 13a11 11 0 1 1 22 0c0 6-11 16-11 16z M20 13a4 4 0 1 1-8 0 4 4 0 1 1 8 0z',
        'choose-a-campaign-landing-page' => 'M15 26H4V5h24v13 M4 11h24 M15 16l14 6-6 2-2 6z',
        'plan-a-month-of-social-content' => 'M4 7h24v21H4z M4 13h24 M10 3v7 M22 3v7 M10 18h2m3 0h2m3 0h2M10 23h2m3 0h2',
    ];
    $d = $paths[$slug] ?? 'M6 3h14l6 6v20H6z M20 3v7h6 M11 15h10 M11 20h10';
    return '<svg class="kvm-index-symbol" aria-hidden="true" width="32" height="32" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linejoin="round" stroke-linecap="round"><path d="' . $d . '"/></svg>';
}

function kvm_directory_row($page, $summary = '', $index = false) {
    $copy = $summary ?: $page->post_excerpt;
    $icon = $index ? kvm_index_symbol($page->post_name) : '';
    return '<a class="kvm-row" href="' . esc_url(get_permalink($page)) . '">' . $icon . '<span>' . esc_html($page->post_title)
        . '</span>' . ($copy ? '<small>' . esc_html($copy) . '</small>' : '') . '<i aria-hidden="true">↗</i></a>';
}

function kvm_hub_children($parent) {
    $children = [];
    foreach (kvm_specialties() as $slug => $entry) {
        if ($entry['parent'] !== $parent || !($page = kvm_landing_page($slug))) continue;
        $children[] = ['title' => wp_specialchars_decode($page->post_title, ENT_QUOTES), 'url' => get_permalink($page)];
    }
    return $children;
}

function kvm_specialty_links($parent) {
    $links = '';
    foreach (kvm_hub_children($parent) as $child) {
        $links .= '<a href="' . esc_url($child['url']) . '">' . esc_html($child['title']) . '</a>';
    }
    return $links ? '<div class="kvm-specialties">' . $links . '</div>' : '';
}

function kvm_sectors() {
    $html = '';
    foreach (kvm_industries() as $slug => $entry) {
        if ($page = kvm_landing_page($slug)) $html .= kvm_directory_row($page, '', true);
    }
    return $html ? '<div class="kvm-directory">' . $html . '</div>' : kvm_paragraph('Tell us how your customers find you and what they need to do next.');
}

function kvm_latest_guides($limit = -1) {
    return get_posts(['post_type' => 'post', 'post_status' => 'publish', 'has_password' => false,
        'posts_per_page' => $limit, 'orderby' => ['date' => 'DESC', 'ID' => 'DESC']]);
}

function kvm_guides_index() {
    $html = '';
    foreach (kvm_latest_guides() as $page) $html .= kvm_directory_row($page, '', true);
    return $html ? '<div class="kvm-directory">' . $html . '</div>' : '<p>Explore our <a class="text-link" href="/services/">services</a> for practical examples and common questions.</p>';
}

function kvm_receipt() {
    $token = $_GET['enquiry_sent'] ?? '';
    $kind = is_string($token) && preg_match('/^[a-z0-9]{32}$/D', $token) ? get_transient('kvm_form_receipt_' . $token) : false;
    $heading = $kind ? kvm_enquiry_confirmation($kind === 'call') : 'Contact Konnect';
    $copy = $kind ? 'Our team will review your brief and follow up using the details you shared.' : 'Use the contact form to send a brief or request a call.';
    return '<div class="page-intro" id="enquiry"><h1>' . esc_html($heading) . '</h1><p>' . esc_html($copy)
        . '</p></div><a class="booking-link" href="' . esc_url(home_url($kind ? '/work/' : '/contact/')) . '">'
        . ($kind ? 'Explore our work' : 'Go to contact') . '</a>';
}

function kvm_has_public_reports() {
    $work = kvm_public_page('work');
    if (!$work) return false;
    $blocks = parse_blocks($work->post_content);
    while ($blocks) {
        $block = array_pop($blocks);
        if ($block['blockName'] === 'konnect/testimonials' && !empty($block['attrs']['includeReports'])
            && ($block['attrs']['mode'] ?? 'quotes') !== 'video') return true;
        if ($block['innerBlocks']) array_push($blocks, ...$block['innerBlocks']);
    }
    return false;
}

function kvm_breadcrumb_items($page) {
    $items = [home_url('/') => 'Home'];
    $parent = ['post' => 'blog', 'kvm_project' => 'work'][$page->post_type] ?? null;
    if ($parent && ($index = kvm_public_page($parent))) $items[get_permalink($index)] = $index->post_title;
    foreach (array_reverse(get_post_ancestors($page)) as $id) {
        $ancestor = get_post($id);
        if ($ancestor && $ancestor->post_status === 'publish' && $ancestor->post_password === '') {
            $items[get_permalink($ancestor)] = wp_specialchars_decode($ancestor->post_title, ENT_QUOTES);
        }
    }
    $items[get_permalink($page)] = wp_specialchars_decode($page->post_title, ENT_QUOTES);
    return $items;
}

function kvm_landing_connections($page, $entry) {
    static $content = [];
    if (isset($content[$page->ID])) return $content[$page->ID];
    $links = '';
    $sector = $entry['type'] === 'industry';
    $hub = $entry['type'] === 'service-hub';
    $slug = $page->post_name;
    $focus = $entry['parent'] ?? $slug;
    $topics = $sector ? $entry['related'] : [$slug];
    foreach (kvm_specialties() as $key => $child) {
        if ($child['parent'] === $slug) $topics[] = $key;
    }
    if ($sector) {
        foreach ($entry['related'] as $key) {
            if ($service = kvm_landing_page($key)) $links .= kvm_directory_row($service);
        }
    } elseif ($hub) {
        foreach (array_slice($topics, 1) as $key) {
            if ($service = kvm_landing_page($key)) $links .= kvm_directory_row($service);
        }
    }
    $paths = '';
    foreach ($sector ? [] : $entry['related'] as $key) {
        if ($related = kvm_landing_page($key)) $paths .= kvm_directory_row($related, 'Service');
    }
    if (!$sector) {
        foreach (kvm_industries() as $key => $industry) {
            if (array_intersect($topics, $industry['related']) && ($related = kvm_landing_page($key))) {
                $paths .= kvm_directory_row($related, 'Industry');
            }
        }
    }
    if (kvm_public_page('blog')) {
        $guides = get_posts(['post_type' => 'post', 'has_password' => false, 'posts_per_page' => 2,
            'meta_query' => [['key' => '_kvm_guide_service', 'value' => $topics, 'compare' => 'IN']]]);
        foreach ($guides as $guide) $paths .= kvm_directory_row($guide, 'Insight');
    }
    $work = '';
    $projects = get_posts(['post_type' => 'kvm_project', 'post_status' => 'publish', 'has_password' => false, 'posts_per_page' => 2,
        'tax_query' => [['taxonomy' => 'kvm_service', 'field' => 'slug', 'terms' => $topics]],
        'meta_query' => [['relation' => 'OR', ['key' => '_kvm_placeholder', 'compare' => 'NOT EXISTS'],
            ['key' => '_kvm_placeholder', 'value' => '1', 'compare' => '!=']]]]);
    foreach ($projects as $project) $work .= kvm_directory_row($project);
    if (!$work && ($focus === 'seo-organic-growth' || in_array($slug, ['healthcare', 'ecommerce'], true))) {
        $index = kvm_public_page('work');
        if ($index && kvm_has_public_reports()) {
            $work = '<a class="text-link" href="' . esc_url(get_permalink($index)) . '#client-results">See client search reports ↗</a>';
        }
    }
    return $content[$page->ID] = ['choices' => $links, 'paths' => $paths, 'work' => $work];
}
