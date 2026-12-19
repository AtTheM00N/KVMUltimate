<?php
if (!defined('ABSPATH')) exit;

function kvm_studio_defaults() {
    return [
        'intro' => ['label' => 'Konnect', 'heading' => 'KONNECT', 'copy' => '', 'linkText' => '', 'linkUrl' => '', 'length' => 1.5],
        'work' => ['label' => 'Work', 'heading' => 'Made to connect', 'copy' => '', 'linkText' => 'All work', 'linkUrl' => '/work/', 'length' => 2.5],
        'services' => ['label' => 'Services', 'heading' => 'What we do', 'copy' => '', 'linkText' => '', 'linkUrl' => '/services/', 'length' => 4],
        'process' => ['label' => 'Process', 'heading' => 'Understand. Create. Connect.', 'copy' => '', 'linkText' => '', 'linkUrl' => '/about/', 'length' => 1.5],
        'studio' => ['label' => 'Studio', 'heading' => 'Different skills. One studio.', 'copy' => 'A creative and digital marketing partner for Indian businesses.', 'linkText' => 'Meet Konnect', 'linkUrl' => '/about/', 'length' => 1.5],
        'contact' => ['label' => 'Contact', 'heading' => 'Make contact', 'copy' => '', 'linkText' => '', 'linkUrl' => '/contact/', 'length' => 1.5],
    ];
}
function kvm_studio_intro_copy($copy) {
    // Existing homepages may have saved either of the previous defaults.
    $copy = trim($copy);
    return match ($copy) {
        'Creative direction. Digital presence.',
        'Brand design, marketing and web development for Indian businesses.' => '',
        default => $copy,
    };
}
function kvm_studio_services($overrides = []) {
    $cards = [];
    foreach (kvm_service_catalog() as $slug => $service) {
        $heading = $overrides[$service['slot'] . '_heading'] ?? '';
        $copy = $overrides[$service['slot'] . '_copy'] ?? '';
        $cards[] = [
            'title' => is_string($heading) && trim($heading) !== '' ? $heading : $service['name'],
            'copy' => is_string($copy) && trim($copy) !== '' ? $copy : ((kvm_landing_page($slug)->post_excerpt ?? '') ?: $service['description']),
            'image' => $service['art'], 'slug' => $slug, 'url' => kvm_service_url($slug),
            'specialties' => kvm_hub_children($slug),
        ];
    }
    return $cards;
}
function kvm_studio_asset($file) { return get_theme_file_uri('/assets/studio/' . $file); }
function kvm_studio_picture($name, $id = 0, $mobile = 0, $priority = false, $class = '') {
    if ($id && wp_attachment_is_image($id)) {
        $source = $mobile && wp_attachment_is_image($mobile) ? '<source media="(max-width:767px)" srcset="' . esc_url(wp_get_attachment_image_url($mobile, 'large')) . '">' : '';
        return '<picture class="' . esc_attr($class) . '">' . $source . wp_get_attachment_image($id, 'full', false, ['alt' => '', 'loading' => $priority ? 'eager' : 'lazy', 'fetchpriority' => $priority ? 'high' : 'auto']) . '</picture>';
    }
    if (in_array($name, ['kvm-card-front', 'kvm-card-back'], true)) {
        $src = kvm_studio_asset($name . '.svg');
        $source = $mobile && wp_attachment_is_image($mobile) ? '<source media="(max-width:767px)" srcset="' . esc_url(wp_get_attachment_image_url($mobile, 'large')) . '">' : '';
        return '<picture class="' . esc_attr($class) . ' kvm-card-art">' . $source . '<img src="' . esc_url($src) . '" width="345" height="490" alt="" loading="' . ($priority ? 'eager' : 'lazy') . '" decoding="async"></picture>';
    }
    $has_mobile = in_array($name, ['intro', 'work', 'process', 'studio', 'contact'], true);
    $src = kvm_studio_asset($name . '.webp');
    $mobile_src = $mobile && wp_attachment_is_image($mobile) ? wp_get_attachment_image_url($mobile, 'large') : ($has_mobile ? kvm_studio_asset($name . '-mobile.webp') : $src);
    return '<picture class="' . esc_attr($class) . '"><source media="(max-width: 767px)" srcset="' . esc_url($mobile_src) . '"><img src="' . esc_url($src) . '" width="1024" height="1024" alt="" ' . ($priority ? 'fetchpriority="high" loading="eager"' : 'loading="lazy"') . ' decoding="async"></picture>';
}
function kvm_studio_projects($ids = []) {
    $ids = array_slice(array_filter(array_map('absint', (array) $ids)), 0, 2);
    $args = ['post_type' => 'kvm_project', 'post_status' => 'publish', 'has_password' => false, 'posts_per_page' => 2, 'orderby' => $ids ? 'post__in' : ['menu_order' => 'ASC', 'date' => 'DESC']];
    if ($ids) $args['post__in'] = $ids;
    if (!kvm_is_local()) $args['meta_query'] = [['relation' => 'OR', ['key' => '_kvm_placeholder', 'compare' => 'NOT EXISTS'], ['key' => '_kvm_placeholder', 'value' => '1', 'compare' => '!=']]];
    return get_posts($args);
}
function kvm_studio_pattern() {
    $content = '<!-- wp:konnect/studio-story -->';
    foreach (kvm_studio_defaults() as $chapter => $defaults) {
        unset($defaults['length']);
        $content .= '<!-- wp:konnect/story-chapter ' . wp_json_encode(array_merge(['chapter' => $chapter], $defaults)) . ' /-->';
    }
    return $content . '<!-- /wp:konnect/studio-story -->';
}
add_action('init', function () {
    register_block_type('konnect/studio-story', ['api_version' => 3, 'supports' => ['html' => false, 'multiple' => false], 'render_callback' => 'kvm_render_studio']);
    register_block_type('konnect/story-chapter', ['api_version' => 3, 'parent' => ['konnect/studio-story'], 'supports' => ['html' => false, 'reusable' => false], 'attributes' => [
        'chapter' => ['type' => 'string', 'default' => 'intro'],
        'label' => ['type' => 'string'], 'heading' => ['type' => 'string'], 'copy' => ['type' => 'string'],
        'linkText' => ['type' => 'string'], 'linkUrl' => ['type' => 'string'],
        'posterId' => ['type' => 'number', 'default' => 0], 'mobilePosterId' => ['type' => 'number', 'default' => 0],
        'projectIds' => ['type' => 'array', 'default' => [], 'items' => ['type' => 'number']],
        'serviceCopy' => ['type' => 'object', 'default' => (object) []],
    ], 'render_callback' => 'kvm_render_story_chapter']);
});
function kvm_render_studio($attributes, $content) {
    $interactive = is_front_page();
    return '<div class="studio-story' . ($interactive ? '' : ' is-static') . '" ' . ($interactive ? 'data-studio' : 'data-studio-static') . '>' . $content . '</div>';
}
function kvm_render_story_work($attributes) {
    $projects = kvm_studio_projects($attributes['projectIds'] ?? []);
    ob_start(); ?>
    <div class="story-projects">
      <?php foreach ($projects as $project):
          $study = get_post_meta($project->ID, '_kvm_placeholder', true);
          $art = get_post_meta($project->ID, '_kvm_art', true);
          $art = in_array($art, ['social', 'identity', 'search', 'lead'], true) ? $art : 'work';
          $terms = get_the_terms($project->ID, 'kvm_service');
          $caption = $study ? 'Konnect design study' : ($terms && !is_wp_error($terms) ? implode(', ', wp_list_pluck($terms, 'name')) : '');
      ?>
        <a class="story-project" href="<?php echo esc_url(get_permalink($project)); ?>">
          <div class="story-project-image"><?php echo has_post_thumbnail($project) ? get_the_post_thumbnail($project, 'large', ['loading' => 'lazy']) : kvm_studio_picture($art); ?></div>
          <div class="project-caption">
            <h3><?php echo esc_html(get_the_title($project)); ?></h3>
            <?php if ($caption): ?><p><?php echo esc_html($caption); ?></p><?php endif; ?>
          </div>
        </a>
      <?php endforeach; ?>
      <?php if (!$projects): ?>
        <div class="work-art"><?php echo kvm_studio_picture('work', absint($attributes['posterId'] ?? 0), absint($attributes['mobilePosterId'] ?? 0)); ?></div>
        <p class="empty-state">Konnect visual studies. Client work will be shared here once approved.</p>
      <?php endif; ?>
    </div>
    <?php if ($attributes['linkText']): ?><a class="work-index-link editorial-link" href="<?php echo esc_url($attributes['linkUrl']); ?>"><?php echo esc_html($attributes['linkText']); ?></a><?php endif;
    return ob_get_clean();
}

function kvm_render_story_services($attributes) {
    $overrides = (array) ($attributes['serviceCopy'] ?? []);
    ob_start(); ?>
    <div class="studio-services">
      <?php foreach (kvm_studio_services($overrides) as $index => $service):
          $heading = $service['title'];
          $copy = $service['copy'];
          $url = $service['url'];
      ?>
        <article data-service-beat="<?php echo esc_attr($service['image']); ?>">
          <a class="studio-service-link" href="<?php echo esc_url($url); ?>">
            <div class="service-words">
              <h3><?php echo esc_html($heading); ?></h3>
              <?php if (is_string($copy) && trim($copy) !== ''): ?><p><?php echo esc_html($copy); ?></p><?php endif; ?>
            </div>
            <?php echo kvm_studio_picture($index % 2 ? 'kvm-card-back' : 'kvm-card-front', 0, 0, false, 'service-poster'); ?>
          </a>
          <?php echo kvm_specialty_links($service['slug']); ?>
        </article>
      <?php endforeach; ?>
    </div>
    <?php return ob_get_clean();
}

function kvm_render_story_chapter($attributes) {
    $defaults = kvm_studio_defaults();
    $key = $attributes['chapter'] ?? 'intro';
    if (!isset($defaults[$key])) return '';
    $chapter = array_merge($defaults[$key], $attributes);
    foreach (['heading', 'copy', 'linkText', 'linkUrl'] as $field) {
        if (!is_string($chapter[$field])) $chapter[$field] = $defaults[$key][$field];
    }
    $title_tag = $key === 'intro' ? 'h1' : 'h2';
    $poster = absint($chapter['posterId'] ?? 0);
    $mobile = absint($chapter['mobilePosterId'] ?? 0);
    ob_start(); ?>
    <section id="studio-<?php echo esc_attr($key); ?>" class="story-chapter chapter-<?php echo esc_attr($key); ?>" data-chapter="<?php echo esc_attr($key); ?>" aria-labelledby="title-<?php echo esc_attr($key); ?>">
      <?php
      if ($key === 'intro') echo kvm_studio_picture('kvm-card-front', $poster, $mobile, true, 'chapter-poster hero-field');
      if ($key === 'studio' || ($key === 'process' && $poster)) echo kvm_studio_picture($key, $poster, $mobile, false, 'chapter-poster');
      ?>
      <div class="chapter-body">
        <div class="chapter-lead">
          <<?php echo $title_tag; ?> id="title-<?php echo esc_attr($key); ?>" class="chapter-title">
            <?php if ($key === 'process'): ?><span class="story-process"><?php
                foreach (preg_split('/(?<=[.!?])\s+/u', trim($chapter['heading'])) as $line) echo '<span>' . esc_html($line) . '</span>';
            ?></span><?php else: echo esc_html($chapter['heading']); endif; ?>
          </<?php echo $title_tag; ?>>
          <?php if ($key !== 'intro' && trim($chapter['copy'])): ?><p class="chapter-copy"><?php echo nl2br(esc_html($chapter['copy'])); ?></p><?php endif; ?>
        </div>
        <?php if ($key === 'intro'): ?>
          <div class="hero-floor">
            <?php $intro_copy = kvm_studio_intro_copy($chapter['copy']); ?>
            <?php if ($intro_copy !== ''): ?><p class="chapter-copy"><?php echo nl2br(esc_html($intro_copy)); ?></p><?php endif; ?>
            <div class="hero-actions"><a class="editorial-link" href="#studio-work">View work</a><?php echo kvm_booking_link(); ?></div>
          </div>
        <?php endif; ?>
        <?php if ($key === 'work') echo kvm_render_story_work($chapter); ?>
        <?php if ($key === 'services') echo kvm_render_story_services($chapter); ?>
        <?php if ($key === 'studio' && $chapter['linkText']): ?><a class="editorial-link studio-link" href="<?php echo esc_url($chapter['linkUrl']); ?>"><?php echo esc_html($chapter['linkText']); ?></a><?php endif; ?>
        <?php if ($key === 'contact'): ?>
          <div class="chapter-enquiry"><?php echo do_blocks('<!-- wp:konnect/enquiry /--><!-- wp:konnect/business-contact /-->'); ?></div>
        <?php endif; ?>
      </div>
    </section>
    <?php return ob_get_clean();
}

function kvm_migrate_client_content() {
    $home = get_post((int) get_option('page_on_front'));
    $work = get_page_by_path('work', OBJECT, 'page');
    if (!$work) return new WP_Error('kvm_work_missing', 'The Work page could not be found.');

    // This dynamic block is saved as a single self-closing comment. Move its
    // original attributes without reserializing the surrounding editor content.
    $pattern = '~<!--\s+wp:konnect/testimonials\b(?:(?!-->).)*?/-->~s';
    $home_block = $home && preg_match($pattern, $home->post_content, $match) ? $match[0] : '';
    $work_block = preg_match($pattern, $work->post_content, $match) ? $match[0] : '';
    $default = kvm_client_results_block();
    $empty = '<!-- wp:konnect/testimonials /-->';
    $source = $home_block && $home_block !== $empty ? $home_block : $default;

    if ($work_block && $home_block && $source !== $work_block && $source !== $default && $work_block !== $empty) {
        return new WP_Error('kvm_distinct_blocks', 'Home and Work contain different edited testimonial blocks.');
    }
    $changed = false;
    if (!$work_block || $work_block === $empty) {
        $content = $work->post_content;
        if ($work_block) {
            $content = str_replace($work_block, $source, $content);
        } elseif (preg_match('~<!--\s+wp:konnect/projects\b(?:(?!-->).)*?/-->~s', $content, $project, PREG_OFFSET_CAPTURE)) {
            $after_gallery = $project[0][1] + strlen($project[0][0]);
            $content = substr_replace($content, "\n" . $source . "\n", $after_gallery, 0);
        } else {
            $content = rtrim($content) . "\n" . $source;
        }
        wp_save_post_revision($work->ID);
        $saved = wp_update_post(wp_slash(['ID' => $work->ID, 'post_content' => $content]), true);
        if (is_wp_error($saved)) return $saved;
        $changed = true;
    }
    if ($home_block) {
        wp_save_post_revision($home->ID);
        $saved = wp_update_post(wp_slash(['ID' => $home->ID, 'post_content' => str_replace($home_block, '', $home->post_content)]), true);
        if (is_wp_error($saved)) return $saved;
        $changed = true;
    }
    return ['testimonials' => $changed ? 'moved-to-work' : 'unchanged'];
}

// Explicit migration only. Never called on init or ordinary page requests.
function kvm_normalize_studio_urls() {
    $updated = [];
    foreach (get_posts(['post_type' => 'page', 'post_status' => 'any', 'posts_per_page' => -1]) as $page) {
        $content = preg_replace('~https?://[^/\s"<>]+(/wp-content/themes/konnect/assets/studio/[a-z-]+\.webp)~', '$1', $page->post_content);
        if ($content !== $page->post_content) { wp_save_post_revision($page->ID); wp_update_post(['ID' => $page->ID, 'post_content' => wp_slash($content)]); $updated[] = $page->ID; }
    }
    return $updated;
}
function kvm_remove_legacy_arrows() {
    $updated = [];
    foreach (get_posts(['post_type'=>'page','post_status'=>'any','posts_per_page'=>-1]) as $page) {
        $content = str_replace(['↗','↓','→','↑','←','↘'], '', $page->post_content);
        if ($content !== $page->post_content) {
            wp_save_post_revision($page->ID);
            wp_update_post(['ID'=>$page->ID,'post_content'=>wp_slash($content)]);
            $updated[]=$page->post_name;
        }
    }
    return $updated;
}
function kvm_migrate_studio($replace = false) {
    if (!$replace && get_option('kvm_studio_version') === '3') return ['status' => 'already-current', 'cleaned' => kvm_remove_legacy_arrows()];
    $updated = []; $preserved = [];
    $previous = json_decode(file_get_contents(__DIR__ . '/studio-defaults-v2.json'), true) ?: [];
    foreach (['home','work','services','about','contact','campaign'] as $slug) {
        $page = get_page_by_path($slug);
        if (!$page) continue;
        if (trim($page->post_content) === trim(kvm_page_content($slug))) continue;
        $old = kvm_legacy_page_content($slug);
        if (!$replace && trim($page->post_content) !== trim($old) && !in_array(trim($page->post_content), array_map('trim', $previous[$slug] ?? []), true)) { $preserved[] = $slug; continue; }
        wp_save_post_revision($page->ID);
        $result = wp_update_post(['ID' => $page->ID, 'post_content' => wp_slash(kvm_page_content($slug))], true);
        if (is_wp_error($result)) return $result;
        $updated[] = $slug;
    }
    if (!$preserved) update_option('kvm_studio_version', '3');
    return ['cleaned' => kvm_remove_legacy_arrows(), 'status' => $preserved ? 'custom-content-preserved' : 'migrated', 'updated' => $updated, 'preserved' => $preserved];
}
