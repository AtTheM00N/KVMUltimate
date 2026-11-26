export function PocketMagic() {
  const chapter = window.konnectContent?.services;
  const services = window.konnectLinks?.serviceCards || [];
  const testimonialsSlot = useRef(null);
  useEffect(() => {
    const block = document.querySelector('.konnect-approved-testimonials');
    if (!block || !testimonialsSlot.current) return;
    const original = document.createComment('Konnect testimonials');
    block.before(original);
    testimonialsSlot.current.append(block);
    return () => original.replaceWith(block);
  }, []);
  if (!services.length) return null;

  return hs('section', {
    id: 'pocket-magic',
    className: 'pq-magic konnect-services',
    'aria-labelledby': 'pq-magic-title',
    children: [
      h('h2', { id: 'pq-magic-title', children: chapter?.heading || 'What we do' }),
      h('div', {
        className: 'konnect-services-grid',
        children: services.map(service => hs('a', {
          className: 'konnect-service',
          href: service.url,
          children: [
            h('h3', { children: service.title }),
            h('p', { children: service.copy }),
          ],
        }, service.slug)),
      }),
      h('div', { className: 'konnect-client-voices', ref: testimonialsSlot }),
    ],
  });
}
