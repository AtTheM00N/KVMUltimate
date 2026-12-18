<?php
if (!defined('ABSPATH')) exit;

function kvm_service_catalog($overrides = []) {
    $services = [
        'digital-marketing' => [
            'name' => 'Digital Marketing', 'art' => 'social', 'slot' => 0,
            'heading' => 'A plan behind every post.',
            'description' => 'Give each channel a purpose and build a content plan around what your audience comes to you for.',
            'problem' => 'Audiences see a different message on every channel. A shared plan gives each post a job and each campaign a destination.',
            'deliverables' => 'Audience research / Content strategy / Channel planning',
            'approach' => 'Start with your audience and offer. Review the channels you already use, choose a role for each, then plan the content and review the response.',
            'question' => 'Is paid advertising included?',
            'answer' => 'Paid advertising has its own budget, creative testing and measurement. Explore Performance Marketing for that part of the brief.',
            'related' => ['branding-creative', 'performance-marketing'],
        ],
        'performance-marketing' => [
            'name' => 'Performance Marketing', 'art' => 'lead', 'slot' => 3,
            'heading' => 'Advertising built around the next action.',
            'description' => 'Connect the advert, landing page and measurement around a specific enquiry, purchase or sign-up.',
            'problem' => 'Clicks can look promising even when few visitors enquire. Reviewing the journey from advert to action helps identify the break.',
            'deliverables' => 'Conversion goals / Campaign creative / Measurement planning',
            'approach' => 'Agree on one conversion goal, check how it is measured, then test one change at a time so the result can inform the next decision.',
            'question' => 'What should we bring to the first call?',
            'answer' => 'Bring your current offer, landing page and any campaign reporting you already use. Those give us a starting point for discussing goals and budget.',
            'related' => ['website-app-development', 'digital-marketing'],
        ],
        'seo-organic-growth' => [
            'name' => 'SEO & Organic Growth', 'art' => 'search', 'slot' => 2,
            'heading' => 'Be found by people who are already looking.',
            'description' => 'Help customers discover the right page when they search for your product, service or location.',
            'problem' => 'A visitor searching for a specific answer can land on a generic page. Search work connects that question to content that actually answers it.',
            'deliverables' => 'Search audit / Page structure / Content priorities',
            'approach' => 'Review how people search, check which pages can be discovered and prioritise the technical and editorial changes that matter to those searches.',
            'question' => 'Where does content fit into search?',
            'answer' => 'Search questions point to gaps in existing pages. Answering them clearly gives visitors a reason to stay and a relevant next step.',
            'related' => ['website-app-development', 'digital-marketing'],
        ],
        'website-app-development' => [
            'name' => 'Website & App Development', 'art' => 'work', 'slot' => 4,
            'heading' => 'A clearer path from first visit to enquiry.',
            'description' => 'Plan websites and applications around the tasks people come to complete, on the devices they actually use.',
            'problem' => 'Visitors may like the work and still struggle to find a service, complete a form or pick up where they left off on a phone.',
            'deliverables' => 'Visitor journeys / Interface design / Build and handover planning',
            'approach' => 'Map the most important visitor task. Test the navigation and page structure around it, then define the build, launch checks and handover.',
            'question' => 'How do we choose between a website and an app?',
            'answer' => 'Start with the task and how often people return to it. The discovery conversation can then cover devices, essential features and who will maintain the product.',
            'related' => ['branding-creative', 'automation-ai-solutions'],
        ],
        'branding-creative' => [
            'name' => 'Branding & Creative', 'art' => 'identity', 'slot' => 1,
            'heading' => 'One business. One voice. One look.',
            'description' => 'Build a recognisable identity that carries from the first introduction through every customer touchpoint.',
            'problem' => 'When the website, social posts and proposals each sound like a different business, even strong individual pieces can be hard to recognise.',
            'deliverables' => 'Positioning / Visual identity / Creative direction',
            'approach' => 'Review how the brand appears today, agree on what should make it distinctive and carry that direction into the materials people use most.',
            'question' => 'How does branding relate to campaign creative?',
            'answer' => 'Branding defines the voice and visual identity. Campaign creative uses that identity to communicate a particular offer or idea.',
            'related' => ['digital-marketing', 'website-app-development'],
        ],
        'automation-ai-solutions' => [
            'name' => 'Automation & AI Solutions', 'art' => 'process', 'slot' => 5,
            'heading' => 'Connect the tools. Free the team.',
            'description' => 'Trace how enquiries and information move between people, then identify repetitive steps worth automating.',
            'problem' => 'A message copied between a form, an inbox and a spreadsheet can lose its owner. Mapping the handoffs makes those gaps visible.',
            'deliverables' => 'Workflow mapping / Enquiry routing / Human review points',
            'approach' => 'Follow one real enquiry end to end. Identify repeated work, agree where a person needs to decide and test a bounded workflow before expanding it.',
            'question' => 'Does every workflow need AI?',
            'answer' => 'Some tasks only need a reliable rule. AI is worth discussing where the input varies, such as sorting free-text enquiries, and a person can review the result.',
            'related' => ['website-app-development', 'performance-marketing'],
        ],
    ];

    foreach ($services as &$service) {
        foreach (['heading', 'description', 'deliverables'] as $key) {
            $override = $overrides[$service['slot'] . '_' . $key] ?? '';
            if (!is_string($override)) continue;
            $override = sanitize_textarea_field($override);
            if ($override === '') continue;
            $service[$key] = $override;
        }
        $service['deliverables'] = array_values(array_filter(array_map(
            'trim',
            preg_split('~(?:\h+/\h+|\R)+~u', $service['deliverables'])
        )));
    }
    unset($service);
    return $services;
}

function kvm_public_service_page($slug) {
    $page = get_page_by_path('services/' . $slug, OBJECT, 'page');
    return $page && $page->post_status === 'publish' && $page->post_password === '' ? $page : null;
}

function kvm_previous_services() {
    return ['services/social-media-marketing' => 'social-media-management', 'services/graphic-design' => 'graphic-design',
        'services/seo' => 'seo-organic-growth', 'services/lead-generation' => 'performance-marketing'];
}

// Keep old content in the editor. Redirect only once its replacement is public.
add_action('template_redirect', function () {
    if (is_preview() || (!is_404() && !is_page_template('service-detail'))) return;
    global $wp;
    $slug = kvm_previous_services()[trim($wp->request, '/')] ?? '';
    if (!$slug) return;
    $page = kvm_landing_page($slug);
    if (!$page && is_404() && isset(kvm_specialties()[$slug])) {
        $page = kvm_landing_page(kvm_specialties()[$slug]['parent']);
    }
    if ($page) {
        wp_safe_redirect(get_permalink($page), 301);
        exit;
    }
}, 8);

function kvm_service_url($slug) {
    $page = kvm_public_service_page($slug);
    return $page ? get_permalink($page) : home_url('/services/#' . $slug);
}

function kvm_service_sections($attributes = []) {
    $items = kvm_service_catalog((array) ($attributes['serviceCopy'] ?? []));
    $menu_id = wp_unique_id('services-menu-');
    static $rendered = false;
    $panel_prefix = $rendered ? $menu_id . '-' : '';
    $rendered = true;
    ob_start(); ?>
    <div class="services-menu" data-service-index>
      <nav aria-label="Services">
        <div class="services-menu-list">
          <?php foreach ($items as $slug => $service) : ?>
            <a class="services-menu-choice"
               id="<?php echo esc_attr($menu_id . '-tab-' . $slug); ?>"
               href="#<?php echo esc_attr($panel_prefix . $slug); ?>"><?php echo esc_html($service['name']); ?></a>
          <?php endforeach; ?>
        </div>
      </nav>
      <div class="services-menu-panels">
        <?php foreach ($items as $slug => $service) :
            $page = kvm_public_service_page($slug);
            $title_id = $menu_id . '-title-' . $slug;
        ?>
          <section class="services-menu-panel" id="<?php echo esc_attr($panel_prefix . $slug); ?>" aria-labelledby="<?php echo esc_attr($title_id); ?>">
            <p class="services-menu-label"><?php echo esc_html($service['name']); ?></p>
            <h2 id="<?php echo esc_attr($title_id); ?>"><?php echo esc_html($service['heading']); ?></h2>
            <p class="services-menu-description"><?php echo esc_html($service['description']); ?></p>
            <?php if ($service['deliverables']) : ?>
              <div class="services-menu-includes">
                <h3>Possible scope</h3>
                <ul>
                  <?php foreach ($service['deliverables'] as $deliverable) : ?><li><?php echo esc_html($deliverable); ?></li><?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>
            <div class="services-menu-links">
              <?php if ($page) : ?>
                <a class="services-menu-enquiry" data-service-detail href="<?php echo esc_url(get_permalink($page)); ?>"
                   aria-label="<?php echo esc_attr('Explore service: ' . $service['name']); ?>">Explore service</a>
              <?php else : ?>
                <a class="services-menu-enquiry" href="<?php echo esc_url(kvm_booking_url($service['name'])); ?>">Book a call</a>
              <?php endif; ?>
            </div>
            <?php echo kvm_specialty_links($slug); ?>
          </section>
        <?php endforeach; ?>
      </div>
    </div>
    <?php
    if (is_page('services')) echo kvm_ad_slot('services');
    return ob_get_clean();
}

function kvm_service_page_content($slug, $service) {
    $image_url = wp_parse_url(kvm_studio_asset($service['art'] . '.webp'), PHP_URL_PATH);
    $image = '<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"service-page-art"} -->'
        . '<figure class="wp-block-image size-full service-page-art"><img src="' . esc_url($image_url) . '" alt=""/></figure><!-- /wp:image -->';
    $summary = kvm_group(
        kvm_heading(esc_html($service['heading'])) . kvm_paragraph(nl2br(esc_html($service['description']))),
        'service-page-summary'
    );
    $deliverables = kvm_heading('Possible scope');
    $deliverables .= '<!-- wp:list --><ul class="wp-block-list">';
    foreach ($service['deliverables'] as $item) {
        $deliverables .= '<!-- wp:list-item --><li>' . esc_html($item) . '</li><!-- /wp:list-item -->';
    }
    $deliverables .= '</ul><!-- /wp:list -->';

    return kvm_group($summary . $image, 'service-page-intro')
        . kvm_group(
            kvm_group(kvm_heading('When this helps') . kvm_paragraph(esc_html($service['problem'])), 'service-reading')
            . kvm_group(kvm_heading('How we approach it') . kvm_paragraph(esc_html($service['approach'])), 'service-reading'),
            'service-page-notes'
        )
        . kvm_group($deliverables, 'service-page-deliverables')
        . kvm_group(kvm_heading(esc_html($service['question'])) . kvm_paragraph(esc_html($service['answer'])), 'service-reading service-page-question')
        . '<!-- wp:konnect/service-page-end ' . wp_json_encode(['service' => $slug]) . ' /-->';
}

function kvm_service_page_end($attributes) {
    $slug = $attributes['service'] ?? '';
    $services = kvm_service_catalog();
    $legacy = ['seo' => 'seo-organic-growth', 'social-media-marketing' => 'digital-marketing', 'graphic-design' => 'branding-creative', 'lead-generation' => 'performance-marketing'];
    $slug = is_string($slug) ? ($legacy[$slug] ?? $slug) : '';
    if (!is_string($slug) || !isset($services[$slug])) return '';
    $featured = $slug === 'seo-organic-growth' ? kvm_featured_seo_case_study() : null;
    $projects = get_posts([
        'post_type' => 'kvm_project',
        'post_status' => 'publish',
        'has_password' => false,
        'posts_per_page' => $featured ? 1 : 2,
        'post__not_in' => $featured ? [$featured->ID] : [],
        'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'],
        'tax_query' => [['taxonomy' => 'kvm_service', 'field' => 'slug', 'terms' => array_filter([$slug, array_search($slug, $legacy, true)])]],
        'meta_query' => [['relation' => 'OR',
            ['key' => '_kvm_placeholder', 'compare' => 'NOT EXISTS'],
            ['key' => '_kvm_placeholder', 'value' => '1', 'compare' => '!='],
        ]],
    ]);
    if ($featured) array_unshift($projects, $featured);
    ob_start(); ?>
    <?php if ($projects) : ?>
      <section class="service-page-related">
        <h2>Related work</h2>
        <ul>
          <?php foreach ($projects as $project) : ?>
            <li><a class="text-link" href="<?php echo esc_url(get_permalink($project)); ?>"><?php echo esc_html(get_the_title($project)); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endif; ?>
    <nav class="service-connections" aria-label="Related services">
      <h2>Related services</h2>
      <?php foreach ($services[$slug]['related'] as $related) : ?>
        <a href="<?php echo esc_url(kvm_service_url($related)); ?>"><?php echo esc_html($services[$related]['name']); ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="service-page-actions">
      <?php echo kvm_booking_link($services[$slug]['name'], 'button button-red'); ?>
      <a class="text-link" href="<?php echo esc_url(home_url('/services/')); ?>">All services</a>
    </div>
    <?php return ob_get_clean();
}

add_action('init', function () {
    register_block_type('konnect/service-page-end', [
        'api_version' => 3,
        'attributes' => ['service' => ['type' => 'string']],
        'supports' => ['html' => false, 'inserter' => false],
        'render_callback' => 'kvm_service_page_end',
    ]);
});

add_action('wp_enqueue_scripts', function () {
    if (!is_page('services') || is_page_template('service-detail')) return;
    wp_enqueue_script('konnect-service-links', plugins_url('service-links.js', KVM_SITE_DIR . '/konnect-site.php'), [], filemtime(KVM_SITE_DIR . '/service-links.js'), true);
});

function kvm_find_service_copy($blocks) {
    foreach ($blocks as $block) {
        if ($block['blockName'] === 'konnect/services') return (array) ($block['attrs']['serviceCopy'] ?? []);
        $nested = kvm_find_service_copy($block['innerBlocks'] ?? []);
        if ($nested !== null) return $nested;
    }
    return null;
}

// Explicit maintenance and fresh installation only. Existing children retain their content and templates.
function kvm_migrate_services() {
    $parent = get_page_by_path('services', OBJECT, 'page');
    if (!$parent || $parent->post_status !== 'publish' || $parent->post_password !== '') {
        return new WP_Error('kvm_services_parent', 'Publish the Services overview before creating its child pages.');
    }
    $catalog = kvm_service_catalog(kvm_find_service_copy(parse_blocks($parent->post_content)) ?? []);
    $outcome = ['created' => [], 'preserved' => []];
    foreach ($catalog as $slug => $service) {
        if (!term_exists($service['name'], 'kvm_service')) wp_insert_term($service['name'], 'kvm_service', ['slug' => $slug]);
        if (get_page_by_path('services/' . $slug, OBJECT, 'page')) {
            $outcome['preserved'][] = $slug;
            continue;
        }
        $page = wp_insert_post([
            'post_type' => 'page',
            'post_status' => 'publish',
            'post_parent' => $parent->ID,
            'post_name' => $slug,
            'post_title' => wp_slash($service['name']),
            'post_content' => wp_slash(kvm_service_page_content($slug, $service)),
            'page_template' => 'service-detail',
        ], true);
        if (is_wp_error($page)) return $page;
        $outcome['created'][] = $slug;
    }
    return $outcome;
}
