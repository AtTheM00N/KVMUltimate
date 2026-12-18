(function (wp) {
  const { createElement: el } = wp.element;
  const render = wp.serverSideRender.default || wp.serverSideRender;
  for (const [name, title] of [
    ['konnect/site-header', 'Konnect header'], ['konnect/footer-brand', 'Konnect footer logo'],
    ['konnect/landing-header', 'Landing page introduction'], ['konnect/landing-footer', 'Related pages and enquiry'],
    ['konnect/breadcrumbs', 'Konnect breadcrumbs'], ['konnect/article-links', 'Related service and insights']
  ]) {
    wp.blocks.registerBlockType(name, {
      apiVersion: 3,
      title,
      category: 'theme',
      attributes: name === 'konnect/site-header' ? { campaign: { type: 'boolean', default: false } } : {},
      supports: { html: false, inserter: ['konnect/site-header', 'konnect/footer-brand'].includes(name) },
      edit: ({ attributes }) => el('div', wp.blockEditor.useBlockProps(), el(render, { block: name, attributes })),
      save: () => null
    });
  }
})(window.wp);
