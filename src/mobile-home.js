import { deckMarkup, fanMarkup, runDeck } from './mobile-deck.js';

const arrow = '<svg aria-hidden="true" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 20 20 4M4 4h16v16"/></svg>';
const element = (tag, text, cls) => {
  const node = document.createElement(tag);
  if (text) node.textContent = text;
  if (cls) node.className = cls;
  return node;
};
function link(title, url, cls) {
  const a = element('a', title, cls);
  a.href = url;
  a.insertAdjacentHTML('beforeend', arrow);
  return a;
}

function menu(header, navigation) {
  const toggle = element('button', '', 'km-menu-button');
  toggle.type = 'button';
  toggle.setAttribute('aria-label', 'Open menu');
  toggle.setAttribute('aria-haspopup', 'dialog');
  toggle.setAttribute('aria-controls', 'km-menu');
  const panel = element('dialog');
  panel.id = 'km-menu';
  panel.setAttribute('aria-label', 'Site menu');
  panel.innerHTML = '<div class="km-menu-head"><span>Menu</span><button type="button" class="km-menu-button" aria-label="Close menu" autofocus></button></div>';
  for (const a of navigation.querySelectorAll('a')) a.insertAdjacentHTML('beforeend', arrow);
  panel.append(navigation);
  panel.querySelector('button').onclick = () => panel.close();
  toggle.onclick = () => panel.showModal();
  panel.addEventListener('click', e => { if (e.target.closest('a')) panel.close(); });
  header.append(toggle);
  header.after(panel);
}

function services(chapter, cards) {
  const section = element('section', '', 'km-services');
  section.id = 'km-services';
  section.append(element('h2', chapter.heading || 'What we do'));
  if (chapter.copy) section.append(element('p', chapter.copy));
  for (const [i, service] of cards.entries()) {
    const item = element('details');
    const summary = element('summary');
    const number = element('span', String(i + 1).padStart(2, '0'));
    number.setAttribute('aria-hidden', 'true');
    summary.append(number, element('h3', service.title));
    const body = element('div', '', 'km-scope');
    body.append(element('p', service.copy), link('Explore ' + service.title, service.url, 'km-hub'));
    for (const child of service.specialties || []) body.append(link(child.title, child.url));
    item.append(summary, body);
    section.append(item);
  }
  return section;
}

function studio(chapters) {
  const section = element('section', '', 'km-studio');
  const heading = element('h2');
  for (const phrase of chapters.process.heading.match(/[^.!?]+[.!?]*/g) || []) {
    heading.append(element('span', phrase.trim() + ' '));
  }
  const {copy, linkText, linkUrl} = chapters.studio;
  section.append(heading, element('p', copy));
  if (linkText && linkUrl) section.append(link(linkText, linkUrl, 'km-link'));
  return section;
}

// Enhance the standard search report only. Keep any other editorial copy intact.
function formatReport(proof) {
  const summary = proof.querySelector('p + p');
  const result = summary?.textContent.match(/^([\d,.]+[KM]?) search clicks and ([\d,.]+[KM]?) impressions\. (.+)$/);
  if (!result) return;
  const [, clicks, impressions, comparison] = result;
  const metrics = element('dl', '', 'km-metrics');
  for (const [label, value] of [['Search clicks', clicks], ['Impressions', impressions]]) {
    const item = element('div');
    item.append(element('dt', label), element('dd', value));
    metrics.append(item);
  }
  summary.before(metrics);
  summary.textContent = comparison;
}

function work(projects) {
  const section = element('section', '', 'km-work');
  section.append(element('h2', 'Selected work'));
  for (const project of projects) {
    const a = link(project.title, project.url);
    const image = new Image();
    image.loading = 'lazy';
    image.alt = '';
    image.src = project.image;
    a.prepend(image);
    if (project.study) a.append(element('small', 'Studio study'));
    section.append(a);
  }
  return section;
}

function mobileHome() {
  const chapters = window.konnectContent;
  const { booking, serviceCards } = window.konnectLinks;
  const root = document.querySelector('#root');
  const header = document.querySelector('.konnect-approved-chrome');
  const directory = document.querySelector('.konnect-approved-testimonials');
  const hero = element('section', '', 'km-hero');
  hero.innerHTML = `<div class="km-title"><h1></h1><span>Vision Media</span></div>
    ${deckMarkup()}
    <div class="km-controls">
      <a href="#km-services">Explore services ${arrow}</a>
      <button class="km-motion" type="button" aria-label="Pause card rotation"></button>
    </div>`;
  const title = chapters.intro.heading || 'KONNECT';
  hero.querySelector('h1').textContent = title;
  if (title !== 'KONNECT') hero.classList.add('km-custom-title');
  if (chapters.intro.copy) hero.querySelector('.km-title').append(element('p', chapters.intro.copy));
  const contact = element('section', '', 'km-contact');
  contact.innerHTML = fanMarkup() + '<h2>Let’s make<br>contact.</h2>';
  contact.append(link('Book a call', booking, 'km-cta'));
  const page = document.createDocumentFragment();
  page.append(hero, services(chapters.services, serviceCards));
  if (chapters.work.projects?.length) page.append(work(chapters.work.projects));
  const proof = directory.querySelector('.konnect-proof');
  if (proof) {
    formatReport(proof);
    page.append(proof);
  }
  page.append(studio(chapters), directory, contact);
  for (const a of page.querySelectorAll('.konnect-directory a, .konnect-proof a')) {
    a.textContent = a.textContent.replace(/↗\s*$/, '').trim();
    a.insertAdjacentHTML('beforeend', arrow);
  }
  menu(header, document.querySelector('.konnect-links'));
  root.classList.add('km-home');
  root.replaceChildren(page);
  document.querySelector('#konnect-fallback').inert = true;
  document.documentElement.classList.add('konnect-ready', 'km-active');
  const footer = document.querySelector('.konnect-home-footer');
  footer.prepend(link('Back to top', '#root', 'km-top'));
  footer.append(element('small', '© ' + new Date().getFullYear() + ' Konnect Vision Media'));
  runDeck(hero);
}

if (document.readyState === 'loading') {
  await new Promise(resolve => document.addEventListener('DOMContentLoaded', resolve, { once: true }));
}
mobileHome();
