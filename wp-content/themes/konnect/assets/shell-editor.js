(function (wp) {
  const { createElement: el } = wp.element;
  const render = wp.serverSideRender.default || wp.serverSideRender;
  for (const [name, title] of [
    ['konnect/site-header', 'Konnect header'], ['konnect/footer-brand', 'Konnect footer logo']
  ]) {
    wp.blocks.registerBlockType(name, {
      apiVersion: 3,
      title,
      category: 'theme',
      attributes: name === 'konnect/site-header' ? { campaign: { type: 'boolean', default: false } } : {},
      supports: { html: false },
      edit: ({ attributes }) => el('div', wp.blockEditor.useBlockProps(), el(render, { block: name, attributes })),
      save: () => null
    });
  }
})(window.wp);
