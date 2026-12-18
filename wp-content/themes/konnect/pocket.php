<?php
if (!defined('ABSPATH')) exit;

$content = get_post_field('post_content', get_queried_object_id());
$defaults = kvm_studio_defaults();
$chapters = $defaults;
$collect = function ($blocks) use (&$collect, &$chapters) {
    foreach ($blocks as $block) {
        if ($block['blockName'] === 'konnect/story-chapter') {
            $attributes = $block['attrs'] ?? [];
            $key = $attributes['chapter'] ?? '';
            if (is_string($key) && isset($chapters[$key])) $chapters[$key] = array_merge($chapters[$key], $attributes);
        }
        if (!empty($block['innerBlocks'])) $collect($block['innerBlocks']);
    }
};
$collect(parse_blocks($content));
foreach ($chapters as $key => &$chapter) {
    $chapter['posterUrl'] = isset($chapter['posterId']) ? wp_get_attachment_image_url(absint($chapter['posterId']), 'full') : '';
    $chapter['mobilePosterUrl'] = isset($chapter['mobilePosterId']) ? wp_get_attachment_image_url(absint($chapter['mobilePosterId']), 'full') : '';
    foreach (['heading', 'copy', 'linkText', 'linkUrl'] as $field) {
        if (!is_string($chapter[$field])) $chapter[$field] = $defaults[$key][$field];
    }
}
unset($chapter);
$chapters['intro']['copy'] = kvm_studio_intro_copy($chapters['intro']['copy']);
$chapters['work']['projects'] = [];
foreach (kvm_studio_projects($chapters['work']['projectIds'] ?? []) as $project) {
    $art = get_post_meta($project->ID, '_kvm_art', true);
    if (!in_array($art, ['social', 'identity', 'search', 'lead'], true)) $art = 'work';
    $chapters['work']['projects'][] = [
        'title' => html_entity_decode(get_the_title($project), ENT_QUOTES, get_bloginfo('charset')),
        'url' => get_permalink($project),
        'image' => get_the_post_thumbnail_url($project, 'large') ?: kvm_studio_asset($art . '.webp'),
        'study' => (bool) get_post_meta($project->ID, '_kvm_placeholder', true),
    ];
}

$testimonials = '';
$capture_testimonials = static function ($markup) use (&$testimonials) {
    if ($testimonials === '') $testimonials = $markup;
    // WordPress dequeues the block assets if the render filter returns an empty string.
    return $markup;
};
add_filter('render_block_konnect/testimonials', $capture_testimonials);
$static_content = do_blocks($content);
remove_filter('render_block_konnect/testimonials', $capture_testimonials);
if ($testimonials !== '') $static_content = str_replace($testimonials, '', $static_content);

$links = [
    'booking' => kvm_booking_url(),
    'serviceCards' => kvm_studio_services((array) ($chapters['services']['serviceCopy'] ?? [])),
];
$json_flags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
ob_start();
wp_head();
$head = ob_get_clean()
    . '<script>window.konnectStatic=new URLSearchParams(location.search).has("static")||matchMedia("(prefers-reduced-motion: reduce)").matches||Boolean(navigator.connection?.saveData);'
    . 'window.konnectContent=' . wp_json_encode($chapters, $json_flags)
    . ';window.konnectLinks=' . wp_json_encode($links, $json_flags) . ';</script>';

ob_start();
wp_body_open();
$chrome = ob_get_clean()
    . '<header class="konnect-approved-chrome">' . konnect_brand_link() . konnect_header_booking() . '</header>';
$contact = '<dialog id="konnect-contact" aria-labelledby="konnect-contact-title"><button type="button" class="konnect-close">Close</button><h2 id="konnect-contact-title">'
    . esc_html($chapters['contact']['heading']) . '</h2>' . kvm_form()
    . do_blocks('<!-- wp:konnect/business-contact /-->') . '</dialog>';

$navigation = '';
foreach (konnect_navigation() as $url => $label) {
    $navigation .= '<a href="' . esc_url($url) . '">' . esc_html($label) . '</a>';
}
$chrome .= '<nav class="konnect-links" aria-label="Main navigation">' . $navigation . '</nav>';
$fallback = '<main id="konnect-fallback"><nav aria-label="Main navigation">' . $navigation
    . '</nav><div id="konnect-content">' . $static_content . '</div></main>';
$testimonials_markup = '<div class="konnect-approved-testimonials">' . $testimonials . konnect_home_directory() . '</div>';
ob_start();
wp_footer();
$foot = '<footer class="konnect-home-footer">' . konnect_footer_links()
    . '<div><a href="/privacy/">Privacy</a><a href="/cookie-preferences/">Cookie preferences</a></div></footer>' . ob_get_clean();

$document = file_get_contents(__DIR__ . '/assets/pocket/document.html');
$document = preg_replace('~<title>.*?</title>~s', str_contains($head, '<title>') ? '' : '<title>' . wp_get_document_title() . '</title>', $document);
$document = preg_replace('~<(?:meta name="(?:description|theme-color)"|link rel="icon")[^>]+>~', '', $document);
echo strtr($document, [
    '<!-- KONNECT_HEAD -->' => $head,
    '<!-- KONNECT_CHROME -->' => $chrome,
    '<!-- KONNECT_CONTACT -->' => $contact,
    '<!-- KONNECT_FALLBACK -->' => $fallback,
    '<!-- KONNECT_TESTIMONIALS -->' => $testimonials_markup,
    '<!-- KONNECT_FOOT -->' => $foot,
]);
