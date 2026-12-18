# Konnect Vision Media — structural redesign plan

## Scope

This document records the target architecture, search intent and release decisions for the WordPress implementation. The local build and static preview expose 39 pages, including the existing campaign page, three original articles and the contact receipt route. The three longer case studies are separate drafts.

The client asks for a stronger homepage, dedicated service pages that can work as complete landing pages, SEO optimization, use of the logo, and references from social media marketing agency (SMMA) websites. The sitemap sketches add service clusters, industries, work, a blog, contact, a thank-you state, and policy/site files.

## Starting point before the expansion

- The site already has Home, Work, Services, About, and Contact pages.
- Services has an overview and six dedicated pages: Digital Marketing; Performance Marketing; SEO & Organic Growth; Website & App Development; Branding & Creative; Automation & AI Solutions.
- The service pages already have an intro, problem, approach, possible scope, FAQ, related services/work, and a call action. They can be expanded into the client’s requested standalone landing pages.
- The primary navigation currently exposes Work, Services, Studio, and Contact. There is no Industries hub or Blog in the current page model.
- The supplied logo asset is already present in the theme, where it is paired with a text wordmark. Retain it as the approved brand asset and verify its intended use/variants with the client before making any logo changes.
- The project notes name three potential SEO case studies—AS Clinic, Sparkyshop, and Dr Daniel—and say their evidence, scope, and client permission need confirmation before publication.
- A source review found an explicit meta description for the homepage and no broad page-specific metadata setup in the theme. Treat page titles/descriptions, canonical URLs, sitemap and indexability as items to audit and plan across the expanded site.

## Recommended site map

```text
/
├── /services/
│   ├── /digital-marketing/
│   │   ├── /social-media-management/
│   │   └── /content-marketing/
│   ├── /performance-marketing/
│   │   ├── /google-ads-management/
│   │   └── /meta-ads-management/
│   ├── /seo-organic-growth/
│   │   ├── /local-seo/
│   │   ├── /technical-seo/
│   │   └── /ecommerce-seo/
│   ├── /website-app-development/
│   │   ├── /wordpress-development/
│   │   ├── /ecommerce-website-development/
│   │   └── /web-app-development/
│   ├── /branding-creative/
│   │   ├── /brand-identity-design/
│   │   └── /graphic-design/
│   └── /automation-ai-solutions/
│       ├── /workflow-automation/
│       └── /crm-integration/
├── /industries/
│   ├── /healthcare/
│   ├── /ecommerce/
│   ├── /education/
│   ├── /restaurants-hospitality/
│   └── /real-estate/
├── /work/
│   ├── /as-clinic-seo/
│   ├── /sparkyshop-ecommerce-seo/
│   └── /dr-daniel-seo/
├── /about/
├── /blog/
│   └── /{article-slug}/
├── /contact/
│   └── /thank-you/  [form success state; noindex]
└── Footer / technical destinations:
    ├── /privacy/
    ├── /cookie-preferences/
    ├── /robots.txt
    └── /sitemap.xml
```

This preserves the client’s proposed categories and URL names while making the hierarchy explicit. It represents 6 service hub pages plus 14 specific service pages. The hubs explain each discipline and guide visitors into the relevant detail page; the detail pages answer a narrower need. Keep a page in draft until it has unique, approved content, rather than publishing a near-duplicate placeholder for every URL.

## Search result destination requirement

Every core service query should have a specific KVM page as its intended search landing page. For example, someone searching “digital marketing services” should be directed to `/services/digital-marketing/`, where the page answers that query directly. The homepage should target the brand and broad company intent; it should not be the default destination for every service search.

| Search intent | Intended KVM page |
| --- | --- |
| Konnect Vision Media | `/` |
| Explore all KVM services | `/services/` |
| Digital marketing services | `/services/digital-marketing/` |
| Social media management | `/services/digital-marketing/social-media-management/` |
| Content marketing services | `/services/digital-marketing/content-marketing/` |
| Performance marketing services | `/services/performance-marketing/` |
| Google Ads management | `/services/performance-marketing/google-ads-management/` |
| Meta Ads management | `/services/performance-marketing/meta-ads-management/` |
| SEO and organic growth services | `/services/seo-organic-growth/` |
| Local SEO services | `/services/seo-organic-growth/local-seo/` |
| Technical SEO services | `/services/seo-organic-growth/technical-seo/` |
| Ecommerce SEO services | `/services/seo-organic-growth/ecommerce-seo/` |
| Website and app development services | `/services/website-app-development/` |
| WordPress development | `/services/website-app-development/wordpress-development/` |
| Ecommerce website development | `/services/website-app-development/ecommerce-website-development/` |
| Web app development | `/services/website-app-development/web-app-development/` |
| Branding and creative services | `/services/branding-creative/` |
| Brand identity design | `/services/branding-creative/brand-identity-design/` |
| Graphic design | `/services/branding-creative/graphic-design/` |
| Automation and AI solutions | `/services/automation-ai-solutions/` |
| Workflow automation | `/services/automation-ai-solutions/workflow-automation/` |
| CRM integration | `/services/automation-ai-solutions/crm-integration/` |
| Healthcare marketing | `/industries/healthcare/` |
| Ecommerce marketing | `/industries/ecommerce/` |
| Education marketing | `/industries/education/` |
| Restaurant and hospitality marketing | `/industries/restaurants-hospitality/` |
| Real estate marketing | `/industries/real-estate/` |
| AS Clinic search report | `/work/as-clinic-seo/` after approval |
| Sparkyshop search report | `/work/sparkyshop-ecommerce-seo/` after approval |
| Dr Daniel search report | `/work/dr-daniel-seo/` after approval |

The entries represent desired destinations. No search volume or ranking data was supplied. A question such as “how do I plan a month of social posts?” belongs on the planning guide, which links to Social Media Management. A buyer comparing full marketing support should find the Digital Marketing hub and be able to enquire without opening another service page.

### How to evaluate search performance

On the public domain, inspect the Digital Marketing URL in Search Console to check indexing and the selected canonical. In the performance report, filter for the query “digital marketing services” and compare the Pages tab with this table. Repeat for the narrower terms. Record the dates, region, pages shown, impressions and clicks. Track successful enquiries separately from search visibility.

If a target is missing, review indexability, redirects, sitemap inclusion and inbound links. If the homepage appears for a specific service, review whether the service page actually explains scope and answers buyer questions. Link to it by name from the overview, relevant guides and related industries. Keep useful distinct pages independently canonical. Do not redirect the homepage based on a search term.

The intended outcome is that the relevant KVM service page is eligible and clearly signaled as the best result for its service query. Search engines choose rankings, URLs, and snippets, so the plan cannot guarantee a particular listing or position.

## Navigation

Use the logo as the Home link. Recommended main navigation:

1. Services
2. Industries
3. Work
4. About
5. Insights (the Blog)
6. Contact
7. One prominent “Book a call” or equivalent enquiry action

Services should open to the overview and expose the six hubs. Each hub should link to its own specific services. Industries should expose the five sectors from the client diagram. Work should lead to the case-study index. Keep privacy, cookie preferences, and legal links in the footer. Do not put the thank-you state or technical files in the visitor navigation.

## Page structures

### Home

Order the content around the questions a new prospect needs answered:

1. Clear statement of who Konnect helps and the work it does, with one primary enquiry action.
2. Short credibility/proof section using only approved clients, work, or claims.
3. Six service hubs with concise descriptions and direct links to the most relevant detail pages.
4. Industries served, with a link to each sector page.
5. Selected work linking to approved case studies.
6. How the engagement works, from first conversation through delivery and review.
7. Short About introduction and link to the full page.
8. Recent articles only when the Blog has current, useful content.
9. Closing enquiry action and a complete footer.

The current theatrical homepage can remain a visual treatment if desired, but its content order should make the offer, proof, service routes, and enquiry path easy to find without relying on motion or prior context.

### Services overview and six hubs

The overview introduces the connected offer, then presents six clear routes. Each service hub should state the customer need it addresses, outline the service, show the specific offerings below it, link to relevant work, and provide a contextual CTA. The hub should still make sense when reached directly from search.

### Each specific service landing page

Treat each detail page as a self-contained entry point. Include:

- A descriptive page title and concise summary naming the audience/problem and offer.
- A direct enquiry action.
- Who the service is for and the situation it helps with.
- What is included, with concrete deliverables and scope boundaries.
- The working process and what the client needs to provide.
- Relevant approved example work or evidence, when available.
- FAQs specific to that service.
- Links to the parent hub and genuinely related services.
- A final contextual enquiry action.

Use one editable page template for these pages, but write unique copy and FAQs for each search intent. Avoid generic pages that simply swap the service name in repeated text.

### Industry pages

Each of the five pages should explain the sector’s specific marketing context, the services relevant to it, and any matching approved project. Link to relevant service pages and finish with a sector-aware enquiry action. If the business cannot provide genuinely distinct sector content, keep that sector out of the public site until it can.

### Work / case studies

The Work index summarizes the available approved projects and lets visitors reach each story. A project page should cover the client/context, challenge, scope, approach, and outcome with the reporting period and source made clear where metrics are used. Confirm client permission, metric source, dates, and Konnect’s role before publishing the three named SEO projects. Do not expose draft or illustrative work as client results.

### About

Explain the studio, its point of view, how collaboration works, and who the client will work with. Add team bios only when names, roles, and biographies are approved.

### Blog / Insights

Create an index and article template, and connect articles to related service and industry pages. Publish only if someone owns editorial review and updates. Each article should answer a distinct useful question and offer a relevant next step; avoid a thin set of SEO-only posts.

### Contact and thank-you

Keep the Contact page focused on the enquiry task: what to share, how the team follows up (once confirmed), and the form or approved booking route. Show a dedicated thank-you state after successful submission. Set it to `noindex` and keep it out of the XML sitemap; do not treat a mere visit to the page as a conversion.

## SEO plan to apply to the structure

1. Confirm target geography, priority audience, and the language/markets the site serves.
2. Map one primary search intent to each service, industry, case-study, and article URL. Resolve overlap before writing so parent hubs and detail pages do not compete for identical intent.
3. Give every indexable page a unique title, meta description, H1, canonical URL, and useful link text. Use breadcrumbs to express the page hierarchy.
4. Build internal links across hubs, detail pages, industries, case studies, and relevant articles. Make important pages reachable from navigation or a relevant index, not only from the XML sitemap.
5. Keep the XML sitemap limited to canonical, public, indexable pages. Exclude thank-you states, drafts, duplicates, and filtered/query URLs. Check `robots.txt`, redirects, 404s, and the preferred HTTPS host.
6. Add structured data only where it matches visible, verified information (for example Organization, BreadcrumbList, Article, or an eligible case-study representation). Do not fabricate reviews, ratings, or business details.
7. Write descriptive alt text for meaningful images, keep decorative images empty-alt, and retain readable server-rendered page content. Review mobile performance and accessibility on the actual expanded templates.
8. Connect Search Console after launch, inspect indexing and queries, and revise pages based on observed data. No rankings or traffic outcomes can be promised from page structure alone.

## Reference patterns reviewed

These are structural references, not visual templates:

- [Sociallyin — Social Media Strategy](https://sociallyin.com/services/social-media-strategy/) connects its service offer to detailed components, proof, FAQs, and a proposal CTA.
- [Sociallyin — Work](https://sociallyin.com/work/) provides a dedicated case-study index with specific stories and outcomes.
- [LYFE Marketing — Paid Social Services](https://www.lyfemarketing.com/services/social-media-advertising-services/) connects a focused service page to scope, proof, and a proposal action.
- [LYFE Marketing — Industries](https://www.lyfemarketing.com/industries/) gives industry-specific pages their own context and related evidence.

The useful pattern is the link between a clear service page, relevant proof, and a next step. Konnect’s service and industry pages should use its own confirmed scope and evidence rather than borrowing claims or page copy from these references.

## Inputs to confirm before content production

- Priority location(s), audience size/type, and the services the client wants to sell first.
- Approved scope and naming for the 14 specific services, including platforms, deliverables, limits, and engagement model.
- Which existing logo file/variants are approved for site use.
- Permission and source documentation for the three named case studies and any testimonial or client mark.
- Whether Blog/Insights will have an ongoing editor and publishing schedule.
- Approved enquiry destination, follow-up expectations, legal business identity, and policy content.

## Suggested delivery order

1. Confirm the business positioning, target markets, and page-level search intent.
2. Lock navigation and the sitemap; set up the page templates for home, service hub, service detail, industry, case study, article, and contact.
3. Write and approve the core page content, then populate the six hubs and the 14 service pages with distinct scope.
4. Add the five industries, About, Contact, legal pages, and the thank-you state.
5. Publish approved case studies and launch the Blog only when their content and editorial ownership are ready.
6. Review metadata, internal links, sitemap/indexability, page performance, mobile use, form completion, and real-domain indexing before release.

## Build approach

Build on the repository’s existing WordPress block theme and companion plugin. WordPress remains the content source, and page content should render in the initial HTML so each service URL works as a complete landing page for visitors and crawlers. Keep the existing homepage runtime and brand assets as the current presentation layer while reorganizing its content and adding the missing routes.

1. **Lock the routes and search targets.** Approve the sitemap and query-to-URL table first. Decide redirects for any URLs that change, preserving useful existing links.
2. **Extend the current content model.** Retain the six existing service pages as the six hub pages, then create 14 child pages under their hubs. Use a service-hub template and a separate service-detail template, with editable page copy rather than service-specific code. Create the five industry pages as a second hierarchical page group. Keep case studies in the existing project content type and use WordPress posts for Blog articles.
3. **Create reusable page templates and blocks.** Build the homepage, Services index, service hub, service detail, industry, case-study, article, About, Contact, and policy layouts once. Reuse clear content components—breadcrumbs, service links, related work, FAQs, contextual CTAs, and enquiry forms—while keeping each page’s content and search intent distinct.
4. **Populate approved content.** Draft each page against its target query, then fill its unique audience, problem, scope, process, evidence, FAQ, and next step. Keep incomplete pages as drafts. Publish the case studies only after the current evidence and client-permission checks are complete.
5. **Add page-level SEO.** Give each indexable page its own title, description, H1, canonical, structured data where appropriate, and internal links. Generate the XML sitemap from canonical public pages; exclude thank-you pages and drafts. Configure robots/indexing rules and 301 redirects for changed live URLs. Use one metadata source of truth to avoid duplicate tags.
6. **Review the assembled site before release.** Inspect the sitemap, titles, descriptions, canonicals and internal links on the production host. Confirm email delivery and booking availability. Follow the search performance review above after launch.

This approach creates a page-specific search destination without building 20 unrelated layouts or treating the homepage as a proxy for every service. The template is shared; the content, query intent, metadata, and internal links are specific to each URL.
