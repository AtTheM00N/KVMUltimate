<?php
if (!defined('ABSPATH')) exit;

// Run only during fresh setup or an explicit maintenance operation.
function kvm_migrate_directory() {
    $preview = kvm_is_local() || (defined('KVM_STATIC_PREVIEW') && KVM_STATIC_PREVIEW);
    $status = $preview ? 'publish' : 'draft';
    $report = ['created' => [], 'upgraded' => [], 'preserved' => []];
    $create = static function ($path, $fields) use (&$report, $status) {
        $type = $fields['post_type'] ?? 'page';
        $post = get_page_by_path($path, OBJECT, [$type]);
        if ($post) {
            $report['preserved'][] = $path;
            return $post->ID;
        }
        $parent = 0;
        if ($type === 'page' && str_contains($path, '/')) {
            $parent = get_page_by_path(dirname($path), OBJECT, 'page')->ID ?? 0;
            if (!$parent) return new WP_Error('missing_parent', 'Missing parent for ' . $path);
        }
        $id = wp_insert_post(wp_slash($fields + [
            'post_type' => $type, 'post_name' => basename($path), 'post_status' => $status,
            'post_parent' => $parent,
        ]), true);
        if (!is_wp_error($id)) $report['created'][] = $path;
        return $id;
    };

    foreach (['industries' => 'Industries', 'blog' => 'Insights'] as $path => $title) {
        $id = $create($path, ['post_title' => $title, 'post_content' => kvm_directory_content($path)]);
        if (is_wp_error($id)) return $id;
    }
    $id = $create('contact/thank-you', ['post_title' => 'Thank you', 'post_status' => 'publish',
        'post_content' => '<!-- wp:konnect/receipt /-->']);
    if (is_wp_error($id)) return $id;

    $overview = kvm_public_page('services');
    if (!$overview) return new WP_Error('missing_services', 'The Services overview is required.');
    $original = kvm_service_catalog(kvm_find_service_copy(parse_blocks($overview->post_content)) ?? []);
    foreach (kvm_landing_catalog() as $slug => $entry) {
        $path = $entry['path'];
        $fields = [
            'post_title' => $entry['name'], 'post_excerpt' => $entry['summary'],
            'post_content' => kvm_landing_body($entry), 'page_template' => $entry['type'],
        ];
        $page = get_page_by_path($path, OBJECT, 'page');
        if ($page && $entry['type'] === 'service-hub' && get_page_template_slug($page) === 'service-detail'
            && wp_specialchars_decode($page->post_title, ENT_QUOTES) === $entry['name'] && $page->post_excerpt === ''
            // WordPress may normalise the self-closing poster tag on insertion.
            && str_replace('alt="" />', 'alt=""/>', $page->post_content) === kvm_service_page_content($slug, $original[$slug])
            && $original[$slug] === kvm_service_catalog()[$slug]) {
            wp_save_post_revision($page->ID);
            $id = wp_update_post(wp_slash(['ID' => $page->ID] + $fields), true);
            $report['upgraded'][] = $path;
        } else {
            $id = $create($path, $fields);
        }
        if (is_wp_error($id)) return $id;
        if ($entry['type'] !== 'industry' && !term_exists($slug, 'kvm_service')) {
            wp_insert_term($entry['name'], 'kvm_service', ['slug' => $slug]);
        }
    }
    foreach (kvm_guides() as $slug => $guide) {
        $id = $create($slug, ['post_type' => 'post', 'post_title' => $guide['title'],
            'post_excerpt' => $guide['summary'], 'post_content' => kvm_guide_body($guide),
            'meta_input' => ['_kvm_guide_service' => $guide['service']]]);
        if (is_wp_error($id)) return $id;
    }

    // Approved report cards remain on Work. The longer project narratives
    // require separate sign-off and are never published by this migration.
    foreach (kvm_approved_search_reports() as $source) {
        $slug = $source['slug'];
        $client = $source['client'];
        $results = sprintf("%s search clicks and %s impressions. %s\n\nGoogle Search Console · %s",
            $source['clicks'], $source['impressions'], $source['comparison'], $source['period']);
        $id = $create($slug, ['post_type' => 'kvm_project', 'post_status' => 'draft',
            'meta_input' => ['_kvm_results' => $results, '_kvm_results_verified' => false],
            'post_title' => $client . ($slug === 'sparkyshop-ecommerce-seo' ? ' — Ecommerce SEO' : ' — SEO')]);
        if (is_wp_error($id)) return $id;
        if (in_array($slug, $report['created'], true)) {
            wp_set_object_terms($id, $slug === 'sparkyshop-ecommerce-seo' ? ['seo-organic-growth', 'ecommerce-seo'] : ['seo-organic-growth'], 'kvm_service');
        }
    }
    flush_rewrite_rules(false);
    return $report;
}
