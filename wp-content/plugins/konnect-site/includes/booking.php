<?php
if (!defined('ABSPATH')) exit;

function kvm_sanitize_booking_url($value) {
    if (!is_string($value) || trim($value) === '') return '';
    $url = esc_url_raw(trim($value), ['https']);
    $parts = wp_parse_url($url);
    if (is_array($parts) && ($parts['scheme'] ?? '') === 'https' && filter_var($url, FILTER_VALIDATE_URL) && empty($parts['user']) && empty($parts['pass'])) return $url;
    if (function_exists('add_settings_error')) {
        add_settings_error('kvm_booking_url', 'invalid_booking_url', 'Enter the complete HTTPS URL of your scheduling page.');
    }
    return get_option('kvm_booking_url', '');
}

function kvm_booking_url($service = '') {
    $booking = get_option('kvm_booking_url', '');
    if ($booking) return $booking;

    $fallback = add_query_arg('request', 'call', home_url('/contact/'));
    $service = kvm_normalize_service($service);
    if (in_array($service, kvm_services(), true)) $fallback = add_query_arg('interest', rawurlencode($service), $fallback);
    return $fallback . '#enquiry';
}

function kvm_booking_link($service = '', $class = '') {
    return '<a class="' . esc_attr(trim('booking-link ' . $class)) . '" href="' . esc_url(kvm_booking_url($service)) . '">Book a call</a>';
}

add_shortcode('konnect_booking', function () {
    return '<section class="cta-section"><h2>Have something in mind?</h2>' . kvm_booking_link() . '</section>';
});

// Existing seeded CTA blocks stay editable without replacing surrounding page copy.
add_filter('render_block_core/html', function ($content) {
    $legacy = '<section class="cta-section"><h2>Have something<br>in mind?</h2><a class="button button-red" href="/#studio-contact">Let’s talk</a></section>';
    return $content === $legacy ? do_shortcode('[konnect_booking]') : $content;
});

add_filter('render_block_konnect/enquiry', function ($content) {
    if (!is_page('contact') || ($_GET['request'] ?? null) !== 'call') return $content;
    return str_replace('<div id="enquiry">', '<div id="enquiry" class="call-request"><h2>Request a call</h2><p>Tell us what you’d like to discuss. We’ll follow up to arrange a time.</p>', $content);
});
