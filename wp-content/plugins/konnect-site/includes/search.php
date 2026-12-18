<?php
if (!defined('ABSPATH')) exit;

// Keep existing page addresses while grouping articles and work under their indexes.
add_action('init', function () {
    add_rewrite_rule('^blog/([^/]+)/?$', 'index.php?name=$matches[1]', 'top');
});
add_filter('pre_post_link', function ($structure, $post) {
    return $post->post_type === 'post' ? '/blog/%postname%/' : $structure;
}, 10, 2);

add_action('template_redirect', function () {
    global $wp;
    $path = trim($wp->request, '/');
    if (is_404() && preg_match('~^project/([^/]+)$~', $path, $match)) {
        $project = get_page_by_path($match[1], OBJECT, ['kvm_project']);
        if ($project && $project->post_status === 'publish' && $project->post_password === '' && !get_post_meta($project->ID, '_kvm_placeholder', true)) {
            wp_safe_redirect(get_permalink($project), 301);
            exit;
        }
    }
    if (is_singular('post') && !is_preview() && $path === get_queried_object()->post_name) {
        wp_safe_redirect(get_permalink(), 301);
        exit;
    }
}, 8);

function kvm_search_copy($post) {
    $base = [
        'services' => ['Our Services', 'Explore Konnect’s services across digital marketing, advertising, organic search, web development, brand identity and automation.'],
        'industries' => ['Industries We Serve', 'Explore marketing for healthcare, ecommerce, education, restaurants, hospitality and real estate businesses.'],
        'about' => ['About Konnect Vision Media', 'Meet the studio behind Konnect Vision Media and learn how we bring marketing, design and technology together for Indian businesses.'],
        'contact' => ['Contact Us', 'Share a project brief with Konnect Vision Media or request a call about a specific service.'],
        'work' => ['Selected Work', 'Explore client work and organic search reports from Konnect Vision Media.'],
        'blog' => ['Marketing Insights', 'Practical guides to content planning, local search, advertising and digital experiences from Konnect Vision Media.'],
        'privacy' => ['Privacy', 'How Konnect Vision Media handles website enquiries, contact details and optional measurement.'],
        'cookie-preferences' => ['Cookie Preferences', 'Review your choices for optional analytics and advertising on the Konnect Vision Media website.'],
    ];
    if (is_front_page()) return ['Konnect Vision Media | Creative & Digital Agency', 'Konnect Vision Media helps Indian businesses build a brand, reach customers and connect their websites, campaigns and sales tools.'];
    [$title, $summary] = $post->post_type === 'page' && !$post->post_parent && isset($base[$post->post_name])
        ? $base[$post->post_name] : [kvm_landing_title($post), ''];
    if (post_password_required($post)) return ['Protected page', ''];
    $summary = $post->post_excerpt ?: ($summary ?: wp_trim_words(wp_strip_all_tags(strip_shortcodes($post->post_content)), 26, '…'));
    if (!str_contains($title, 'Konnect Vision Media')) $title .= ' | Konnect Vision Media';
    return [$title, $summary];
}

add_filter('pre_get_document_title', function ($title) {
    if ($title || !is_singular()) return $title;
    return esc_html(kvm_search_copy(get_queried_object())[0]);
});

add_action('wp_head', function () {
    if (!is_singular() || is_preview()) return;
    $post = get_queried_object();
    [$title, $description] = kvm_search_copy($post);
    $url = wp_get_canonical_url($post);
    if ($description !== '') echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
    if (!$url || $post->post_password !== '') return;
    $image = get_the_post_thumbnail_url($post, 'large') ?: get_theme_file_uri('/assets/konnect-logo.webp');
    $tags = ['og:title' => $title, 'og:description' => $description, 'og:url' => $url, 'og:site_name' => get_bloginfo('name'),
        'og:image' => $image, 'og:type' => is_singular('post') ? 'article' : 'website'];
    foreach ($tags as $property => $value) echo '<meta property="' . esc_attr($property) . '" content="' . esc_attr($value) . '">' . "\n";

    $org = ['@type' => 'Organization', '@id' => home_url('/#organization'), 'name' => get_bloginfo('name'),
        'url' => home_url('/'), 'logo' => get_theme_file_uri('/assets/konnect-logo.webp')];
    $graph = [$org];
    if (!is_front_page()) {
        $items = [];
        foreach (kvm_breadcrumb_items($post) as $link => $label) {
            $items[] = ['@type' => 'ListItem', 'position' => count($items) + 1, 'name' => $label, 'item' => $link];
        }
        $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }
    if (is_singular('post')) {
        $graph[] = ['@type' => 'Article', 'headline' => $post->post_title, 'url' => $url,
            'datePublished' => get_the_date(DATE_W3C, $post), 'dateModified' => get_the_modified_date(DATE_W3C, $post),
            'publisher' => ['@id' => $org['@id']]];
    } elseif (is_page_template(['service-hub', 'service-landing', 'service-detail'])) {
        $graph[] = ['@type' => 'Service', 'name' => kvm_landing_title($post), 'description' => $description,
            'url' => $url, 'provider' => ['@id' => $org['@id']]];
    }
    echo '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) . '</script>';
}, 5);

function kvm_utility_paths() {
    return ['contact/thank-you', 'cookie-preferences', 'campaign'];
}
add_filter('wp_robots', function ($robots) {
    if (is_archive() || is_404() || is_search() || is_preview() || isset($_GET['enquiry_state']) || isset($_GET['enquiry_sent'])
        || (is_page() && in_array(get_page_uri(get_queried_object_id()), kvm_utility_paths(), true))
        || (is_singular() && (post_password_required() || get_post_meta(get_queried_object_id(), '_kvm_placeholder', true)))) {
        $robots['noindex'] = true;
    }
    return $robots;
});
add_filter('wp_sitemaps_add_provider', function ($provider, $name) {
    return in_array($name, ['users', 'taxonomies'], true) ? false : $provider;
}, 10, 2);
add_filter('wp_sitemaps_posts_query_args', function ($args, $type) {
    $args['has_password'] = false;
    if ($type === 'page') {
        foreach (kvm_previous_services() as $old => $slug) {
            $previous = get_page_by_path($old);
            if ($previous && get_page_template_slug($previous) === 'service-detail' && kvm_landing_page($slug)) {
                $args['post__not_in'][] = $previous->ID;
            }
        }
        foreach (kvm_utility_paths() as $path) {
            if ($page = get_page_by_path($path)) $args['post__not_in'][] = $page->ID;
        }
    }
    if ($type === 'kvm_project') {
        $args['meta_query'][] = ['relation' => 'OR', ['key' => '_kvm_placeholder', 'compare' => 'NOT EXISTS'],
            ['key' => '_kvm_placeholder', 'value' => '1', 'compare' => '!=']];
    }
    return $args;
}, 10, 2);
