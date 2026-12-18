# Konnect Vision Media

## Full website

The [structural plan](docs/structural-redesign-plan.md) maps six service hubs, 14 specialist pages, five sectors, case studies and articles to their intended search destinations. The [editor guide](docs/editor-guide.md) covers content ownership and publication. Try `/services/digital-marketing/`, `/industries/healthcare/` and `/blog/` in the local preview.

For an existing local installation, back up the database, stop the preview, run `npm run migrate:client` and restart with `npm run dev`. The migration reports which pages it created, upgraded or preserved. It upgrades unchanged starter service pages and keeps editor changes. A fresh installation uses the same directory setup automatically.

On existing WordPress staging, install the matching plugin and theme together, back up the database and run the following from the WordPress root.

```sh
wp eval 'foreach (["kvm_migrate_services", "kvm_migrate_client_content", "kvm_migrate_directory"] as $fn) { $r = $fn(); if (is_wp_error($r)) WP_CLI::error($r->get_error_message()); print_r($r); }'
```

Production and staging create the new specialty pages, industry pages, Insights index and guides as drafts. Review copy and publish parents before children. Full case studies remain drafts in all environments. The existing campaign remains separate from the main navigation.

The Vercel preview runs `node scripts/export-vercel.mjs` after the build. It previews the expanded site, blocks indexing and replaces submission forms with a notice. The live site needs WordPress at its own HTTPS origin. Follow the [launch checklist](docs/launch-checklist.md), including search visibility, email and booking settings. WordPress serves its public XML index at `/wp-sitemap.xml` when indexing is enabled.

## Current design

The WordPress homepage uses the design approved on Vercel and tracked at `3fba241`: the Bespoke Stencil wordmark, floating card hero, red phone sequence, scroll-driven carousel and red contact finale. WordPress supplies the chapter content, original artwork and project links. Clash Grotesk and General Sans serve supporting headings and body copy.

The diary revision adds the supplied logo, persistent booking, deeper reds, a native cursor, dedicated service pages and an editable section for approved testimonials. The server-rendered homepage remains available when the interactive presentation is unavailable. See [client revision notes](docs/client-revision.md) and the [editor guide](docs/editor-guide.md).

## Local preview

Use Node.js 24. Production WordPress does not need Node or Blender.

```powershell
npm ci --ignore-scripts
npm run build
npm run dev
```

Open http://127.0.0.1:9400/. WordPress Playground downloads WordPress/PHP on first boot and stores private development data in ignored `.local/`. The server binds to loopback. The local defaults are `admin` / `password`. Never use those credentials publicly. The preview includes the expanded directory and three clearly labelled original design studies. The studies are excluded from production listings and publishing.

Start preview and isolated verification sequentially on a fresh machine so their first downloads do not compete for the same Playground cache archive.

## Build and packages

```powershell
npm run build
npm run verify
npm run verify:assets
npm run verify:lifecycle
npm run package
```

Build prepares self-hosted fonts, regenerates the original service and project artwork, verifies and adapts the registered homepage source, and builds the homepage motion modules.

Verification uses isolated WordPress instances on port 9401. Asset checks inspect the approved homepage build and its dependencies. Lifecycle checks exercise the fallback scroll module with DOM/GSAP test doubles. Desktop and mobile rendering need a separate browser review. Results go to ignored `artifacts/`. Packaging copies reports to `docs/evidence/`.

Install `artifacts/konnect-site-plugin.zip` and `artifacts/konnect-theme.zip` in WordPress and activate both. On a fresh site, run `wp eval 'kvm_seed_site();'` once, or insert the Konnect layout patterns and configure a static home page. The source archive includes original editable artwork and legacy Blender source; it is not a WordPress upload. Installable packages exclude the legacy model, decoder and 3D-only stylesheet.

## Editing and compatibility

For an existing installation, back up its database and run `npm run migrate:client` with the local preview stopped, or use the WordPress maintenance functions listed in the client revision notes. The migration creates missing service pages and moves the client results block to Work while preserving existing content.

Projects use Featured image, Services, Order and the Project details sidebar. Results appear only when both supporting text and approval are set. Original studies are visibly identified as non-client work; never invent clients, testimonials or results.

For an installation predating the six chapter blocks, stop preview and use `npm run migrate:studio`, or review `kvm_migrate_studio()` on staging. Explicit migration saves revisions and preserves customised pages. `--replace` deliberately replaces customised content; back up and review before using it. Normal requests do not migrate content.

## Enquiries and release

The existing REST endpoint and native POST fallback store enquiries privately, independently of email delivery. Configure Settings → Konnect and authenticated email delivery on the chosen host. Confirm an actual staging enquiry arrives. Forms and state-token URLs must bypass host/CDN caching. Optional analytics and ads stay off locally and require reviewed configuration and visitor consent in production.

Follow [the launch checklist](docs/launch-checklist.md). Keep the site at the root of its domain because navigation uses root-relative links. Keep `.local/`, `.backups/`, `.tools/`, credentials and dependencies out of deployments. No external deployment is performed by the build.

The earlier [cinematic studio document](docs/cinematic-studio.md) describes the retained historical 3D source, not the current runtime. The YouTube guide is also historical reference.

The [Pocket Quest integration notes](docs/pocket-integration.md) document the approved homepage source and its attribution.
