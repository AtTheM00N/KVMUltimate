<?php
if (!defined('ABSPATH')) exit;

function kvm_hub_notes() {
    return [
        'digital-marketing' => [
            'summary' => 'Plan how customers discover your business, from their first social post to the guide that helps them choose a service.',
            'example' => 'For a new course, begin with questions from prospective students. Answer them in a guide, use short social posts to demonstrate lessons and send interested readers to the right intake page.',
            'question' => 'Which channel should we start with?',
            'answer' => 'Start where customers already ask questions. Use those conversations to choose a topic, publish one useful answer and measure whether people take the next step.',
        ],
        'performance-marketing' => [
            'example' => 'A local studio could use search ads for people ready to book and short demonstrations on Instagram for people comparing options. Both should connect to an available appointment.',
            'question' => 'How do we judge a campaign?',
            'answer' => 'Agree what a qualified enquiry or completed sale looks like. Review spend alongside those actions and feedback from the people handling leads.',
        ],
        'seo-organic-growth' => [
            'example' => 'For a retailer with physical stores, product searches belong on a collection or product page. Opening hours and directions belong on the relevant branch page.',
            'question' => 'Can we keep our existing URLs?',
            'answer' => 'Keep useful pages at stable addresses where possible. Map replacements and redirects before moving or merging any live content.',
        ],
        'website-app-development' => [
            'example' => 'A training business might need a public course catalogue, a payment step and a private workspace for tutors. Mapping who uses each part helps decide what to build first.',
            'question' => 'What do we need for a first brief?',
            'answer' => 'Bring a real task, a rough list of users and a sample of the content or records they work with. Include existing systems that must stay connected.',
        ],
        'branding-creative' => [
            'example' => 'Before rolling out a refreshed identity, compare it on a proposal, a small profile image and a shop sign. Each format tests a different part of the design.',
            'question' => 'Can we start with one campaign?',
            'answer' => 'Yes. Bring existing guidelines, the message and a list of placements. We can identify where a campaign needs new artwork and where the identity already works.',
        ],
        'automation-ai-solutions' => [
            'example' => 'A form can pass the service and location to a sales pipeline, assign an owner and notify a person if the request does not match a known branch.',
            'question' => 'How do we choose a first workflow?',
            'answer' => 'Pick a repeated task with an obvious start, a clear owner and a way to check the result. Include one exception so the team can see how problems are handled.',
        ],
    ];
}

function kvm_landing_catalog() {
    static $catalog;
    if (isset($catalog)) return $catalog;
    $catalog = [];
    $notes = kvm_hub_notes();
    foreach (kvm_service_catalog() as $slug => $service) {
        $extra = $notes[$slug];
        $catalog[$slug] = [
            'type' => 'service-hub', 'path' => 'services/' . $slug, 'name' => $service['name'],
            'summary' => $extra['summary'] ?? $service['description'], 'problem' => $service['problem'],
            'scope' => $service['deliverables'], 'method' => $service['approach'], 'example' => $extra['example'],
            'faq' => [$service['question'] => $service['answer'], $extra['question'] => $extra['answer']],
            'related' => $service['related'],
        ];
    }
    foreach (kvm_specialties() as $slug => $entry) {
        $catalog[$slug] = ['type' => 'service-landing', 'path' => 'services/' . $entry['parent'] . '/' . $slug] + $entry;
    }
    foreach (kvm_industries() as $slug => $entry) {
        $catalog[$slug] = ['type' => 'industry', 'path' => 'industries/' . $slug] + $entry;
    }
    return $catalog;
}

function kvm_public_page($path) {
    static $pages = [], $version;
    $changed = wp_cache_get_last_changed('posts');
    if ($changed !== $version) {
        $version = $changed;
        $pages = [];
    }
    if (array_key_exists($path, $pages)) return $pages[$path];
    $page = get_page_by_path($path, OBJECT, 'page');
    if (!$page || $page->post_status !== 'publish' || $page->post_password !== '') return $pages[$path] = null;
    foreach (get_post_ancestors($page) as $id) {
        $ancestor = get_post($id);
        if (!$ancestor || $ancestor->post_status !== 'publish' || $ancestor->post_password !== '') return null;
    }
    return $pages[$path] = $page;
}

function kvm_landing_page($slug) {
    $entry = kvm_landing_catalog()[$slug] ?? null;
    return $entry ? kvm_public_page($entry['path']) : null;
}

function kvm_landing_title($page) {
    $title = wp_specialchars_decode($page->post_title, ENT_QUOTES);
    $type = get_page_template_slug($page);
    if ($type === 'industry') return 'Marketing for ' . $title;
    if (in_array($type, ['service-hub', 'service-landing'], true) && !preg_match('/\b(services|solutions)\b/i', $title)) {
        return $title . ' Services';
    }
    return $title;
}

function kvm_landing_body($entry) {
    $sector = $entry['type'] === 'industry';
    $scope = '';
    foreach ($entry['scope'] as $line) {
        $scope .= '<!-- wp:list-item --><li>' . esc_html($line) . '</li><!-- /wp:list-item -->';
    }
    $questions = '';
    foreach ($entry['faq'] as $question => $answer) {
        $questions .= '<!-- wp:details --><details class="wp-block-details"><summary>' . esc_html($question)
            . '</summary>' . kvm_paragraph(esc_html($answer)) . '</details><!-- /wp:details -->';
    }
    $section = static function ($heading, $content, $class = '') {
        return kvm_group(kvm_heading($heading) . kvm_group($content, 'kvm-reading'), trim('kvm-spread ' . $class));
    };
    return $section($sector ? 'The customer journey' : 'When this helps', kvm_paragraph(esc_html($entry['problem'])))
        . $section($sector ? 'Where to focus' : 'What we can deliver', '<!-- wp:list --><ul class="wp-block-list">' . $scope . '</ul><!-- /wp:list -->', 'kvm-scope')
        . $section('How we work', kvm_paragraph(esc_html($entry['method'])))
        . $section('A practical example', kvm_paragraph(esc_html($entry['example'])), 'kvm-example')
        . $section('Common questions', $questions, 'kvm-questions');
}

function kvm_directory_content($slug) {
    $sector = $slug === 'industries';
    return kvm_intro('', $sector ? 'Industries' : 'Insights', $sector
        ? 'See how marketing, design and technology fit the way your customers make decisions.'
        : 'Practical guides to planning content, improving search visibility and choosing where to send your next campaign.')
        . '<!-- wp:konnect/' . ($sector ? 'sectors' : 'guides') . ' /-->' . kvm_cta();
}

function kvm_guide_body($entry) {
    $content = '';
    foreach ($entry['sections'] as $heading => $copy) {
        $content .= kvm_heading(esc_html($heading)) . kvm_paragraph(esc_html($copy));
    }
    return $content;
}
