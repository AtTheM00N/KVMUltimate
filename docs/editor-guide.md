# Editing Konnect

## Homepage

Open Home in Gutenberg and use List View. The **Konnect studio journey** contains six fixed chapters: Intro, Work, Services, Process, Studio and Contact. Select a chapter to edit its sidebar controls. The editor shows representative artwork. Preview Home to see the scroll animation.

- Keep headings short. Use supporting copy when it adds detail. Bespoke Stencil is reserved for the Konnect wordmark.
- The process heading is split at sentence boundaries into its visible words.
- Work and Studio have editable link text and URLs. The intro uses the shared booking destination from Konnect settings.
- The Intro, Work, Process and Studio chapters offer desktop and mobile artwork. Built-in artwork returns when a selection is cleared. Artwork in Work appears when there are no featured projects.
- Work can select up to two published projects. With both selectors on Automatic, portfolio Order determines the selection. Explicit selections are limited to those selected published records. Draft and private entries are never exposed. Production also excludes preview placeholders.
- Service chapter panels edit each service heading and description. An empty override uses the default copy. The dedicated Services page has its own service-copy controls.

Featured images populate project cards. Use readable project titles, service terms and meaningful alt text on Work and project pages. The Work page’s **Konnect testimonials** block shows the three approved search reports. Toggle **Include approved search reports** to change their visibility, add attributed quotes in the carousel editor, or select **Portrait video** and supply the approved video, poster and captions. See [client revision notes](client-revision.md).

## Service pages

Open **Pages** and expand the Services hierarchy. Social media marketing, Graphic design, SEO and Lead generation each use the **Service detail** template. Edit the title, opening statement, description, artwork and deliverables with the standard WordPress blocks. The related work and booking block uses the service’s project classification and the configured scheduling link.

On an existing installation, stop the local preview and run `npm run migrate:client`, or run `wp eval 'kvm_migrate_services();'` on WordPress staging. The service migration creates missing child pages using any edited copy in the Services overview block. Existing child pages keep their content and template. To change a service after migration, edit its child page and update the short summary on Services as needed.

## Work and project pages

Use Projects → Add project. Add a title, service classifications, featured image, brief, scope and approach. Gallery controls accept WordPress image attachments. Optional empty sections disappear. Results require both actual supporting text and the verified/approved switch. Do not use that switch for speculative outcomes.

### Featured SEO case study

Keep the project in Draft while confirming the reporting dates, documenting the work KVM performed and getting approval for the copy. Use a short Excerpt for the Work feature. In Results, put the main figures in the first paragraph, followed by the date range, source and what the figures measure. Preview the draft from the editor to see its results layout.

Assign the SEO service, turn on **Results verified and approved**, then publish. Work and the SEO detail page feature a published SEO project with approved results. The static Vercel export starts with a fresh WordPress database, so publishing in the local editor does not publish the case study to Vercel.

Preview placeholders can publish only in local/development environments. They remain hidden from production listings, scene selections and direct project URLs. Until approved work exists, the homepage uses original Konnect studio materials and an honest portfolio availability message.

## Enquiries and campaigns

Enquiries remain administrator-only records. Set the scheduling URL, notification recipient and public email under Settings → Konnect. Configure authenticated mail delivery separately and verify delivery on staging. Notification failures are visible to administrators.

Campaign pages use the simplified Campaign template, normal HTML content, a studio still and the enquiry block. They contain no 3D journey or publisher-ad slots. Analytics and publisher providers remain disabled locally.

## Before publishing edits

Preview the page at a desktop width and on a phone. Check long headings, visible project labels, every CTA, image crops and the enquiry form. Review the static/reduced-motion version as well as the animated desktop version. Scene content must remain understandable without animation.
