(() => {
  for (const menu of document.querySelectorAll('[data-service-index]')) {
    const list = menu.querySelector('.services-menu-list');
    const tabs = [...list.querySelectorAll('.services-menu-choice')];
    const panels = tabs.map(tab => document.getElementById(tab.hash.slice(1)));
    if (!tabs.length || panels.some(panel => !panel || !menu.contains(panel))) continue;

    list.setAttribute('role', 'tablist');
    list.setAttribute('aria-label', 'Choose a service');
    list.setAttribute('aria-orientation', 'vertical');

    const select = (active, updateFragment = false) => {
      tabs.forEach((tab, index) => {
        const selected = index === active;
        tab.setAttribute('aria-selected', String(selected));
        tab.tabIndex = selected ? 0 : -1;
        panels[index].hidden = !selected;
      });
      const hash = tabs[active].hash;
      if (updateFragment && location.hash !== hash) history.replaceState(history.state, '', hash);
    };

    tabs.forEach((tab, index) => {
      tab.setAttribute('role', 'tab');
      tab.setAttribute('aria-controls', panels[index].id);
      panels[index].setAttribute('role', 'tabpanel');
      panels[index].setAttribute('aria-labelledby', tab.id);
      panels[index].tabIndex = 0;

      tab.addEventListener('click', event => {
        if (event.button !== 0 || event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;
        event.preventDefault();
        select(index, true);
        if (window.matchMedia('(max-width: 899px)').matches && panels[index].getBoundingClientRect().top > window.innerHeight * .45) {
          panels[index].focus({ preventScroll: true });
          panels[index].scrollIntoView({ block: 'start' });
        }
      });
      tab.addEventListener('keydown', event => {
        if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;
        const destinations = {
          ArrowUp: (index + tabs.length - 1) % tabs.length,
          ArrowDown: (index + 1) % tabs.length,
          Home: 0,
          End: tabs.length - 1,
          ' ': index
        };
        if (!Object.hasOwn(destinations, event.key)) return;
        event.preventDefault();
        const next = destinations[event.key];
        select(next, true);
        tabs[next].focus();
      });
    });

    const selectFromFragment = () => {
      const legacy = { '#social-media-marketing': '#digital-marketing', '#graphic-design': '#branding-creative', '#seo': '#seo-organic-growth', '#lead-generation': '#performance-marketing' };
      const hash = legacy[location.hash] || location.hash;
      const index = tabs.findIndex(tab => tab.hash === hash);
      if (index >= 0) select(index);
      else if (!location.hash) select(0);
    };
    select(0);
    selectFromFragment();
    menu.classList.add('is-interactive');
    window.addEventListener('hashchange', selectFromFragment);
  }
})();
