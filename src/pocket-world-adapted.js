export function PocketWorld() {
  const projects = window.konnectContent?.work?.projects || [];
  if (!projects.length) return null;
  return hs('section', {
    id: 'pocket-world',
    className: 'pq-world pq-world-compact',
    'aria-labelledby': 'pq-world-title',
    children: [
      h('h2', { id: 'pq-world-title', children: 'Selected work' }),
      h('div', {
        className: 'konnect-selected-work',
        children: projects.map(project => hs('a', {
          href: project.url,
          children: [
            h('img', { src: project.image, alt: '', loading: 'lazy', decoding: 'async' }),
            h('h3', { children: project.title }),
            project.study && h('p', { children: 'Studio study' }),
          ],
        }, project.url)),
      }),
    ],
  });
}
