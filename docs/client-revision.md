# Konnect client revision

The local WordPress front page uses the approved Vercel design from `3fba241`. Its card hero, responsive navigation, phone scene, scroll-driven carousel and contact composition use the project's original homepage runtime. Six Gutenberg chapters supply the content and a static fallback. The approved composition also uses the supplied mark, persistent booking, deeper red accents and the native cursor.

The Services overview keeps its vertical selector and burgundy detail panel. Each panel links to its dedicated Gutenberg service page. The campaign template keeps its simplified header and dedicated enquiry form.

## Art direction and service architecture

The entrance stays theatrical. The oversized stencil lettering, orbiting artwork and navigation handoff to the phone are the visual signatures of the approved site. Burgundy light sits on the card stage itself. The site uses Clash Grotesk for navigation and headings, General Sans for reading and Bespoke Stencil for the hero.

After the poster carousel, a quieter two-column service index helps visitors choose a discipline. The index becomes a single column on phones. Each row has one destination. The following work section uses published projects; the local preview labels illustrative studies. The contact finale retains the red fan composition and removes the chapter counter and repeated brand lines.

The six pages follow sections B4–B9 of *KVM Website Content Manuscript, Draft 1*. Digital Marketing, Performance Marketing, SEO & Organic Growth, Website & App Development, Branding & Creative and Automation & AI Solutions use one WordPress template. Each explains the visitor’s problem, the studio’s approach, possible scope and a common question, then links to two relevant services and a contextual call request. Wording for platforms, delivery terms and results awaits owner confirmation.

## Follow-up action plan

1. **Connect live booking.** Enter the approved scheduling URL in the WordPress setting. For the static Vercel build, set the public HTTPS destination in the build environment as `KVM_BOOKING_URL`. Run a real appointment through the scheduler and verify its confirmation and time zone before release. WordPress can accept callback requests without a scheduler. The standalone static preview has no submission backend.
2. **Prepare the video replacement.** The Work page carousel includes three approved Google Search Console reports. AS Clinic leads with a 28-day comparison, followed by Sparkyshop’s three-month view and Dr Daniel’s custom-period view. Each card displays the approved figures as text. To replace the carousel, provide the approved 9:16 video, poster and English captions in the Work block.

3. **Review the final content on real devices.** Confirm the six service scopes, then review the hero, phone handoff, service index and booking flow on an iPhone using Safari and a mid-range Android phone. Focus on scrolling with the address bar collapsing, keyboard navigation and reduced motion.

## Update an existing site

Back up the database and install the matching theme and companion plugin. On local Playground, stop the preview and run `npm run migrate:client`. On WordPress staging, run these maintenance calls from WP-CLI. A repeat keeps existing service pages and the existing testimonials block.

```sh
wp eval '$services = kvm_migrate_services(); if (is_wp_error($services)) { WP_CLI::error($services->get_error_message()); } $home = kvm_migrate_client_content(); if (is_wp_error($home)) { WP_CLI::error($home->get_error_message()); } print_r([$services, $home]);'
```

Set the approved HTTPS scheduler under **Settings → Konnect → Call scheduling URL**. Until then, booking leads to a call request via Contact. Service buttons also preselect the visitor's service in the fallback form. WordPress labels saved requests and notification emails so the team can follow up. Verify the scheduling destination and a real staging enquiry before going live.

Edit Work in Gutenberg to fill **Konnect testimonials**. The **Include approved search reports** switch controls the three supplied performance cards. Written quotes appear only with an approved attribution. With two or more approved quotes, visitors can swipe or use the text controls. In video mode, choose the approved portrait video, poster and English VTT captions. The approved media replaces the carousel when it is complete.

Keep the SEO case study in Draft while reviewing the source files. Confirm the property, reporting period, metric, Konnect's role and client permission before enabling verified results. Publish only the agreed claims and approved media through the existing Projects workflow. The Work page uses the approved figures as text. Keep the original workbook, Word document and unrelated screenshots outside the export.

## Artwork

The supplied transparent logo was cropped to the central mark and exported to `wp-content/themes/konnect/assets/konnect-logo.webp`. The site pairs the crop with a readable text wordmark at small sizes.

The hero and carousel use the approved Konnect poster series. Subtle graphite and burgundy fills give the existing dark scenes depth. The source attribution is recorded in the [homepage integration notes](pocket-integration.md).
