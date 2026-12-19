<?php
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/site-shell.php';
require_once __DIR__ . '/landing.php';

function konnect_uses_approved_home() {
    return is_front_page() && function_exists('kvm_studio_defaults')
        && is_readable(__DIR__ . '/assets/pocket/document.html');
}

add_action('after_setup_theme', function () {
    add_theme_support('post-thumbnails');
    add_theme_support('editor-styles');
    add_editor_style('assets/palette.css');
    add_editor_style('assets/studio.css');
    add_editor_style('assets/scroll.css');
    add_editor_style('assets/editorial.css');
    add_editor_style('assets/supporting-revision.css');
});
add_filter('body_class', function ($classes) {
    if (is_page('services')) $classes[] = 'services-page';
    if (is_page('work')) $classes[] = 'work-page';
    return $classes;
});
add_action('wp_enqueue_scripts', function () {
    $url = get_template_directory_uri();
    wp_enqueue_style('konnect-palette', $url . '/assets/palette.css', [], filemtime(__DIR__ . '/assets/palette.css'));
    wp_enqueue_style('konnect-page-transitions', $url . '/assets/page-transitions.css', ['konnect-palette'], filemtime(__DIR__ . '/assets/page-transitions.css'));
    wp_enqueue_script('konnect-page-transitions', $url . '/assets/page-transitions.js', [], filemtime(__DIR__ . '/assets/page-transitions.js'), true);
    wp_enqueue_script('konnect-site', $url . '/assets/site.js', [], filemtime(__DIR__ . '/assets/site.js'), true);
    wp_add_inline_script('konnect-site', 'window.kvmConfig=' . wp_json_encode(function_exists('kvm_integration_config') ? kvm_integration_config() : []) . ';', 'before');
    $manifest_file = __DIR__ . '/assets/dist/.vite/manifest.json';
    $manifest = is_readable($manifest_file) ? json_decode(file_get_contents($manifest_file), true) : [];
    if (konnect_uses_approved_home()) {
        if (!empty($manifest['src/pocket-motion.js']['file'])) {
            $motion = $url . '/assets/dist/' . $manifest['src/pocket-motion.js']['file'];
            // The homepage chooses its renderer during parsing, before deferred modules run.
            add_action('wp_head', static function () use ($motion) {
                echo wp_get_inline_script_tag('if (!window.konnectStatic) import(' . wp_json_encode($motion, JSON_UNESCAPED_SLASHES) . ');',
                    ['type' => 'module', 'id' => 'konnect-slideshow-js-module']);
            }, 20);
        }
        return;
    }
    wp_enqueue_style('konnect-site', $url . '/assets/studio.css', ['konnect-palette'], filemtime(__DIR__ . '/assets/studio.css'));
    wp_enqueue_style('konnect-experience', $url . '/assets/scroll.css', ['konnect-site'], filemtime(__DIR__ . '/assets/scroll.css'));
    wp_enqueue_style('konnect-editorial', $url . '/assets/editorial.css', ['konnect-experience'], filemtime(__DIR__ . '/assets/editorial.css'));
    if (is_readable(__DIR__ . '/assets/supporting-revision.css')) {
        wp_enqueue_style('konnect-supporting-revision', $url . '/assets/supporting-revision.css', ['konnect-editorial'], filemtime(__DIR__ . '/assets/supporting-revision.css'));
    }
    if (is_front_page() && !empty($manifest['src/main.js']['file'])) {
        wp_enqueue_script_module('konnect-motion', $url . '/assets/dist/' . $manifest['src/main.js']['file'], [], null);
    }
    if (!is_front_page()) {
        wp_enqueue_style('konnect-directory', $url . '/assets/directory.css', ['konnect-editorial'], filemtime(__DIR__ . '/assets/directory.css'));
        wp_enqueue_style('konnect-pages', $url . '/assets/pages.css', ['konnect-directory'], filemtime(__DIR__ . '/assets/pages.css'));
    }
});
add_action('wp_head', function () {
    echo '<script>document.documentElement.classList.add("js");</script>';
}, 0);
add_action('wp_head', function () {
    echo '<meta name="theme-color" content="#141115">';
    if (!has_site_icon()) echo '<link rel="icon" type="image/webp" href="' . esc_url(get_theme_file_uri('/assets/konnect-logo.webp')) . '">';
});
add_action('template_redirect', function () {
    // The homepage chapter renders the enquiry form dynamically, so its nonce must not be cached.
    if (is_front_page() || is_page('contact') || is_page_template('campaign') || has_block('konnect/enquiry', get_queried_object_id()) || isset($_GET['enquiry_state']) || isset($_GET['enquiry_sent'])) { nocache_headers(); if (!defined('DONOTCACHEPAGE')) define('DONOTCACHEPAGE', true); }
});
// Unknown campaign/project URLs must show the useful 404 rather than a guessed destination.
add_filter('redirect_canonical', function ($redirect) { return is_404() ? false : $redirect; });
add_filter('template_include', function ($template) {
    return konnect_uses_approved_home() ? __DIR__ . '/pocket.php' : $template;
}, 99);
add_action('parse_request', function ($wp) {
    if ($wp->request !== '' && empty($wp->query_vars)) $wp->query_vars['error'] = '404';
}, 99);
