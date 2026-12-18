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
      h('p', { className: 'konnect-offer', children: chapter?.copy || 'We help Indian businesses shape their brand, reach customers and manage the enquiries that follow.' }),
      h('div', {
        className: 'konnect-services-grid',
        children: services.map(service => hs('article', {
          className: 'konnect-service-group',
          children: [
            hs('a', {
              className: 'konnect-service',
              href: service.url,
              children: [
                h('h3', { children: service.title }),
                h('p', { children: service.copy }),
              ],
            }),
            service.specialties?.length > 0 && h('div', {
              className: 'kvm-specialties',
              children: service.specialties.map(child => h('a', { href: child.url, children: child.title }, child.url)),
            }),
          ],
        }, service.slug)),
      }),
      h('div', { className: 'konnect-client-voices', ref: testimonialsSlot }),
    ],
  });
}
