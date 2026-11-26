((wp) => {
  const { createElement: e } = wp.element;
  const { useBlockProps, InspectorControls, MediaUpload, MediaUploadCheck } = wp.blockEditor;
  const { Button, PanelBody, SelectControl, TextControl, TextareaControl, ToggleControl } = wp.components;
  const emptyQuote = { quote: '', name: '', context: '', approved: false };
  const fields = {
    heading: { type: 'string', default: 'What clients say' },
    mode: { type: 'string', enum: ['quotes', 'video'], default: 'quotes' },
    includeReports: { type: 'boolean', default: false },
    quotes: { type: 'array', default: [], items: { type: 'object' } },
    videoId: { type: 'number', default: 0 },
    posterId: { type: 'number', default: 0 },
    captionsId: { type: 'number', default: 0 },
    videoCredit: { type: 'string', default: '' },
    videoApproved: { type: 'boolean', default: false },
  };

  function MediaField({ label, types, mediaId, update }) {
    const media = wp.data.useSelect((select) => mediaId ? select('core').getMedia(mediaId) : null, [mediaId]);
    const fileName = media?.source_url?.split('/').at(-1);
    return e('div', {},
      fileName && e('p', {}, fileName),
      e('p', {},
      e(MediaUploadCheck, {},
        e(MediaUpload, {
          value: mediaId,
          allowedTypes: types,
          onSelect: (attachment) => update(Number(attachment.id)),
          render: ({ open }) => e(Button, {
            variant: 'secondary',
            onClick: open,
          }, mediaId ? `Replace ${label.toLowerCase()}` : `Choose ${label.toLowerCase()}`),
        }),
        mediaId > 0 && e(Button, { variant: 'tertiary', onClick: () => update(0) }, `Remove ${label.toLowerCase()}`))));
  }

  function Quotes({ quotes, update }) {
    const change = (index, patch) => {
      update(quotes.map((quote, position) => position === index ? { ...quote, ...patch } : quote));
    };
    return e('div', {},
      e('p', {}, 'Only approved quotes with a client name appear on the website. Use the name and attribution the client approved.'),
      quotes.map((quote, index) => e(PanelBody, {
        key: index,
        title: quote.name?.trim() || 'Client quote',
        initialOpen: !quote.name,
      },
      e(TextareaControl, {
        label: 'Quote',
        value: quote.quote || '',
        onChange: (value) => change(index, { quote: value, approved: false }),
      }),
      e(TextControl, {
        label: 'Client name',
        value: quote.name || '',
        onChange: (value) => change(index, { name: value, approved: false }),
      }),
      e(TextControl, {
        label: 'Role or organization',
        value: quote.context || '',
        onChange: (value) => change(index, { context: value, approved: false }),
      }),
      e(ToggleControl, {
        label: 'Client approved for publication',
        checked: Boolean(quote.approved),
        disabled: !quote.quote?.trim() || !quote.name?.trim(),
        onChange: (value) => change(index, { approved: value }),
      }),
      e(Button, {
        variant: 'tertiary',
        isDestructive: true,
        onClick: () => update(quotes.filter((_, position) => index !== position)),
      }, 'Remove this quote'))),
      e(Button, { variant: 'secondary', onClick: () => update([...quotes, { ...emptyQuote }]) }, 'Add client quote'));
  }

  function Video({ attributes, setAttributes }) {
    const { videoId, posterId, captionsId, videoCredit, videoApproved } = attributes;
    const media = [
      ['videoId', 'portrait video (MP4 or WebM)', ['video'], videoId],
      ['posterId', 'poster image', ['image'], posterId],
      ['captionsId', 'English captions (.vtt)', ['text/vtt'], captionsId],
    ];
    return e('div', {},
      e('p', {}, 'Use a 9:16 video and poster. Upload only media cleared for use on this site. The approved quotes stay visible until the video, poster and captions are ready.'),
      media.map(([key, label, types, mediaId]) => e(MediaField, {
        key, label, types, mediaId,
        update: (id) => setAttributes({ [key]: id, videoApproved: false }),
      })),
      e(TextControl, {
        label: 'Video attribution',
        value: videoCredit,
        onChange: (value) => setAttributes({ videoCredit: value, videoApproved: false }),
      }),
      e(ToggleControl, {
        label: 'Client approved video for publication',
        checked: videoApproved,
        disabled: !(videoId && posterId && captionsId),
        onChange: (value) => setAttributes({ videoApproved: value }),
      }));
  }

  function Edit({ attributes, setAttributes }) {
    const { heading, mode, quotes } = attributes;
    return e('section', useBlockProps(),
      e(InspectorControls, {},
        e(PanelBody, { title: 'Presentation' },
          e(TextControl, {
            label: 'Section heading',
            value: heading,
            onChange: (value) => setAttributes({ heading: value }),
          }),
          e(ToggleControl, {
            label: 'Include approved search reports',
            help: 'AS Clinic, Sparkyshop and Dr Daniel. A complete approved portrait video replaces these cards.',
            checked: Boolean(attributes.includeReports),
            onChange: includeReports => setAttributes({ includeReports }),
          }),
          e(SelectControl, {
            label: 'Display',
            value: mode,
            options: [
              { label: 'Carousel', value: 'quotes' },
              { label: 'Portrait video', value: 'video' },
            ],
            onChange: (value) => setAttributes({ mode: value }),
          }))),
      e('h2', {}, heading.trim() || 'What clients say'),
      mode === 'video'
        ? e(Video, { attributes, setAttributes })
        : e(Quotes, { quotes, update: (value) => setAttributes({ quotes: value }) }));
  }

  wp.blocks.registerBlockType('konnect/testimonials', {
    apiVersion: 3,
    title: 'Konnect testimonials',
    category: 'design',
    icon: 'format-quote',
    supports: { html: false, multiple: false },
    attributes: fields,
    edit: Edit,
    save: () => null,
  });
})(window.wp);
