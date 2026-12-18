# Architecture decision — 2026-12-19

## Inner page composition

The front page retains its own layout and assets. WordPress loads `assets/directory.css` and `assets/pages.css` only away from the front page. The former sets the shared navigation, content width, type scale, detail sections and actions. The latter handles the service chooser, report comparisons, articles, forms and company pages. Changes to these layouts require no database migration.

The inner pages share a maximum reading area of 86rem with fluid outer margins. Editorial rows pair a heading with a wider text column. The directory indexes align each description with the introduction. These arrangements stack at narrow widths. The service selector reserves space for the tallest panel on desktop to keep the choices stationary. The Work page displays reports together with each client's reporting period. Blocks with approved quotations or videos retain their existing controls.

# Architecture decision — 2026-12-18

## Search destinations and editorial ownership

The [site map and query map](structural-redesign-plan.md) use hierarchical WordPress Pages for the Services and Industries trees, Posts for Insights and the existing Projects content type for case studies. Post URLs live under `/blog/` and project URLs under `/work/`. Old service URLs move to their published replacements. Existing project links under `/project/` redirect to their public equivalents.

The plugin seeds editable content during setup or explicit migration. The theme renders an introduction and related links around the edited blocks. WordPress core supplies canonical links, title markup, robots handling and public XML sitemaps. The plugin supplies the search title, description, social tags, structured data and sitemap exclusions. Use a single metadata provider if introducing an SEO plugin.

The approved homepage retains its interactive sequence with a server-rendered alternative. Both expose the same navigation and specialist destinations. The static exporter discovers public content from its own fresh preview installation. It has no submission backend and retains the preview indexing block. WordPress handles live enquiries. A successful submission produces a short-lived receipt. A direct visit to the receipt URL cannot confirm a submission or trigger a conversion.

# Architecture decision — 2026-11-11

> Current design update (13 November 2026): WordPress ownership and content interfaces below remain current; the homepage runtime is now editorial 2D, described in [editorial-2d.md](editorial-2d.md). The cinematic studio document is historical.

## WordPress owns the full page response

Use a Gutenberg block theme with shared `theme.json` settings and a small companion plugin. The plugin owns portfolio records, service taxonomy, private enquiries, dynamic blocks and integrations. The theme owns templates, type, layout and motion. This keeps project records portable when the visual theme changes and avoids a paid field-plugin dependency.

Native blocks and layout patterns provide the content structure; dynamic blocks render project listings, case-study metadata and forms. The cinematic redesign adds native studio-story and story-chapter blocks for six editable homepage slots. Native WordPress media attachments supply responsive image variants. Some supporting editorial sections retain Custom HTML, with the editing trade-off documented in README. See [cinematic-studio.md](cinematic-studio.md) for the 12 November scene, motion, build, editing and migration decisions that supersede the first visual treatment.

## Runtime

Use WordPress Playground/PHP 8.3 with a persistent local SQLite database because system PHP, Docker and WP-CLI were absent. WordPress 6.8 is the compatibility baseline; test the host's maintained WordPress/PHP releases again on staging. Production runs on normal managed WordPress hosting. SQLite and the Playground runtime are development dependencies only.

## Enquiries and integrations

Store enquiries as a private, administrator-only post type with no REST exposure. Validate data before storage; use nonce verification, honeypot, per-IP rate limits and short-lived duplicate fingerprints. Do not store raw IP addresses. Preserve submissions independently of email delivery status. Rate limits are designed for ordinary enquiry traffic; use the host/WAF for stronger abuse controls if campaigns attract substantial bot traffic.

GTM and the AdSense adapter are inert until a production administrator enters valid account identifiers and marks the privacy setup reviewed. Analytics and publisher advertising are separate visitor choices. Attribution captures only UTM source, medium and campaign after analytics consent. The conversion dataLayer event carries no form fields. Avoid including personal information in campaign names or URLs.

Publisher support initially targets AdSense because the final network was unspecified. Slots are optional, consent-aware, outside conversion surfaces, and exclude demo projects. Changing networks requires replacing the adapter. GA4 and any campaign pixels are configured in the owner's GTM container, respecting the chosen consent categories; advertising pixels requiring additional marketing consent need that category added before deployment.

## Release boundary

No client assets, case-study results, team identities or contact details are fabricated. Illustrative projects publish only in local/development. Final business content, consent/legal configuration, SMTP, hosting, tracking and ad accounts are launch dependencies. Actual field Core Web Vitals, ad network approval and email deliverability can be established only in the deployment environment.
