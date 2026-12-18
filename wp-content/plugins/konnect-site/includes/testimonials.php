<?php
if (!defined('ABSPATH')) exit;

add_action('init', function () {
    $editor = KVM_SITE_DIR . '/testimonials-editor.js';
    wp_register_script(
        'kvm-testimonials-editor',
        plugins_url('testimonials-editor.js', KVM_SITE_DIR . '/konnect-site.php'),
        ['wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-data', 'wp-core-data'],
        filemtime($editor),
        true
    );
    register_block_type('konnect/testimonials', [
        'api_version' => 3,
        'attributes' => [
            'heading' => ['type' => 'string', 'default' => 'What clients say'],
            'mode' => ['type' => 'string', 'enum' => ['quotes', 'video'], 'default' => 'quotes'],
            'includeReports' => ['type' => 'boolean', 'default' => false],
            'quotes' => ['type' => 'array', 'default' => [], 'items' => ['type' => 'object']],
            'videoId' => ['type' => 'number', 'default' => 0],
            'posterId' => ['type' => 'number', 'default' => 0],
            'captionsId' => ['type' => 'number', 'default' => 0],
            'videoCredit' => ['type' => 'string', 'default' => ''],
            'videoApproved' => ['type' => 'boolean', 'default' => false],
        ],
        'supports' => ['html' => false, 'multiple' => false],
        'editor_script_handles' => ['kvm-testimonials-editor'],
        'render_callback' => 'kvm_render_testimonials',
    ]);
});

function kvm_testimonial_text($value) {
    return is_string($value) ? sanitize_textarea_field($value) : '';
}

function kvm_testimonial_quotes($entries) {
    $quotes = [];
    foreach ($entries as $entry) {
        if (!is_array($entry) || ($entry['approved'] ?? false) !== true) continue;
        $quote = kvm_testimonial_text($entry['quote'] ?? '');
        $name = kvm_testimonial_text($entry['name'] ?? '');
        if ($quote === '' || $name === '') continue;
        $quotes[] = [
            'quote' => $quote,
            'name' => $name,
            'context' => kvm_testimonial_text($entry['context'] ?? ''),
        ];
    }
    return $quotes;
}

function kvm_testimonial_attachment_url($id, $type) {
    $attachment = get_post(absint($id));
    if (!$attachment || $attachment->post_type !== 'attachment' || $attachment->post_status === 'trash') return '';
    $mime = get_post_mime_type($attachment);
    if ($type === 'video' && !in_array($mime, ['video/mp4', 'video/webm'], true)) return '';
    if ($type === 'image' && !wp_attachment_is_image($attachment->ID)) return '';
    if ($type === 'captions' && $mime !== 'text/vtt') return '';
    return wp_get_attachment_url($attachment->ID) ?: '';
}

function kvm_client_results_block() {
    return '<!-- wp:konnect/testimonials {"heading":"Client results","includeReports":true} /-->';
}

function kvm_approved_search_reports() {
    return [
        [
            'client' => 'AS Clinic', 'period' => '28-day comparison', 'slug' => 'as-clinic-seo',
            'clicks' => '172', 'impressions' => '22.7K',
            'comparison' => 'The previous 28 days recorded 126 clicks and 17.7K impressions.',

        ],
        [
            'client' => 'Sparkyshop', 'period' => 'Three-month report', 'slug' => 'sparkyshop-ecommerce-seo',
            'clicks' => '4.68K', 'impressions' => '428K',
            'comparison' => '',
        ],
        [
            'client' => 'Dr Daniel', 'period' => 'Custom reporting period', 'slug' => 'dr-daniel-seo',
            'clicks' => '6.34K', 'impressions' => '1.15M',
            'comparison' => '',
        ],
    ];
}

function kvm_render_testimonials($attributes) {
    $heading = kvm_testimonial_text($attributes['heading'] ?? '') ?: 'What clients say';
    $video_mode = ($attributes['mode'] ?? 'quotes') === 'video';
    $quotes = kvm_testimonial_quotes((array) ($attributes['quotes'] ?? []));
    $reports = !empty($attributes['includeReports']) ? kvm_approved_search_reports() : [];
    $has_video = false;
    if ($video_mode && ($attributes['videoApproved'] ?? false) === true) {
        $video = kvm_testimonial_attachment_url($attributes['videoId'] ?? 0, 'video');
        $poster = kvm_testimonial_attachment_url($attributes['posterId'] ?? 0, 'image');
        $captions = kvm_testimonial_attachment_url($attributes['captionsId'] ?? 0, 'captions');
        $has_video = $video && $poster && $captions;
    }
    if (!$has_video && !$quotes && !$reports) return '';

    $assets = get_template_directory() . '/assets/';
    $url = get_template_directory_uri() . '/assets/';
    if (is_file($assets . 'testimonials.css')) {
        wp_enqueue_style('kvm-testimonials', $url . 'testimonials.css', [], filemtime($assets . 'testimonials.css'));
    }
    // Keep reporting periods and metrics visible together for comparison.
    $comparison = is_page('work') && $reports && !$has_video && !$quotes;
    $carousel = !$has_video && !$comparison && count($quotes) + count($reports) > 1;
    if ($carousel && is_file($assets . 'testimonials.js')) {
        wp_enqueue_script('kvm-testimonials', $url . 'testimonials.js', [], filemtime($assets . 'testimonials.js'), true);
    }

    $id = wp_unique_id('kvm-testimonials-');
    $track_id = $id . '-quotes';
    ob_start();
    ?>
    <section class="kvm-testimonials<?php if ($comparison) echo ' kvm-reports'; ?>"<?php if (is_page('work')) echo ' id="client-results"'; ?> aria-labelledby="<?php echo esc_attr($id); ?>" <?php if ($carousel) echo 'data-kvm-testimonials'; ?>>
      <div class="kvm-testimonials-intro">
        <h2 id="<?php echo esc_attr($id); ?>"><?php echo esc_html($heading); ?></h2>
        <?php if ($reports && !$has_video) : ?>
          <p class="kvm-results-description">Organic search performance from client Google Search Console reports.</p>
        <?php endif; ?>
        <?php if ($carousel) : ?>
          <div class="kvm-testimonials-actions" hidden>
            <button type="button" data-testimonial-step="-1" aria-controls="<?php echo esc_attr($track_id); ?>">Previous</button>
            <button type="button" data-testimonial-step="1" aria-controls="<?php echo esc_attr($track_id); ?>">Next</button>
            <span class="screen-reader-text" data-testimonial-status role="status"></span>
          </div>
        <?php endif; ?>
      </div>
      <?php if ($has_video) : $credit = kvm_testimonial_text($attributes['videoCredit'] ?? ''); ?>
        <figure class="kvm-testimonials-video">
          <video controls playsinline preload="none" width="360" height="640" src="<?php echo esc_url($video); ?>" poster="<?php echo esc_url($poster); ?>" aria-label="Client testimonial video">
            <track kind="captions" label="English" srclang="en" src="<?php echo esc_url($captions); ?>" default>
          </video>
          <?php if ($credit !== '') : ?><figcaption><?php echo esc_html($credit); ?></figcaption><?php endif; ?>
        </figure>
      <?php else : ?>
        <ul class="kvm-testimonials-quotes" id="<?php echo esc_attr($track_id); ?>" role="list">
          <?php foreach ($reports as $report) : ?>
            <li class="kvm-testimonial kvm-result">
              <div class="kvm-result-intro">
                <h3><?php echo esc_html($report['client']); ?></h3>
                <p><?php echo esc_html($report['period']); ?></p>
              </div>
              <dl class="kvm-result-metrics">
                <div><dt>Search clicks</dt><dd><?php echo esc_html($report['clicks']); ?></dd></div>
                <div><dt>Search impressions</dt><dd><?php echo esc_html($report['impressions']); ?></dd></div>
              </dl>
              <?php if ($report['comparison']) : ?><p class="kvm-result-comparison"><?php echo esc_html($report['comparison']); ?></p><?php endif; ?>
              <?php $case = get_page_by_path($report['slug'], OBJECT, ['kvm_project']);
              if ($case && $case->post_status === 'publish' && $case->post_password === ''
                  && !get_post_meta($case->ID, '_kvm_placeholder', true) && get_post_meta($case->ID, '_kvm_results_verified', true)
                  && get_post_meta($case->ID, '_kvm_results', true)) : ?>
                <a class="text-link" href="<?php echo esc_url(get_permalink($case)); ?>">Read the <?php echo esc_html($report['client']); ?> case study ↗</a>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
          <?php foreach ($quotes as $quote) : ?>
            <li class="kvm-testimonial">
              <figure>
                <blockquote><p><?php echo nl2br(esc_html($quote['quote'])); ?></p></blockquote>
                <figcaption>
                  <strong><?php echo esc_html($quote['name']); ?></strong>
                  <?php if ($quote['context'] !== '') : ?><span><?php echo esc_html($quote['context']); ?></span><?php endif; ?>
                </figcaption>
              </figure>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>
    <?php
    return ob_get_clean();
}
