const card = side => '/wp-content/themes/konnect/assets/studio/kvm-card-' + side + '.svg';
const count = 8;

export function deckMarkup() {
  const pair = ['front', 'back'].map(side =>
    `<img class="km-${side}" alt="" width="345" height="490" src="${card(side)}">`).join('');
  const cards = Array.from({length: count}, (_, i) =>
    `<div class="km-card" style="--angle:${i * 360 / count}deg">${pair}</div>`).join('');
  return `<div class="km-stage" aria-hidden="true"><div class="km-axis"><div class="km-orbit">${cards}</div></div></div>`;
}

export function fanMarkup() {
  return `<div class="km-fan" aria-hidden="true">${['back','front','back'].map(side =>
    `<img alt="" width="345" height="490" loading="lazy" src="${card(side)}">`).join('')}</div>`;
}

// Only the ring rotates. Each two-sided card stays tangent to the same circle.
export function runDeck(hero) {
  const stage = hero.querySelector('.km-stage');
  const ring = stage.querySelector('.km-orbit');
  const button = hero.querySelector('.km-motion');
  const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
  let playing = !reduced && !navigator.connection?.saveData;
  if (playing) stage.classList.add('km-deal');
  let visible = false, frame = 0, time = 0, angle = -5, drag = null, velocity = 0;
  const paint = () => { ring.style.transform = 'rotateY(' + angle + 'deg)'; };
  function draw(now) {
    const delta = Math.min(48, now - time);
    time = now;
    angle += ((playing ? .009 : 0) + velocity) * delta;
    velocity *= Math.exp(-delta / 270);
    if (Math.abs(velocity) < .001) velocity = 0;
    paint();
    frame = playing || velocity ? requestAnimationFrame(draw) : 0;
  }
  function update() {
    cancelAnimationFrame(frame);
    button.setAttribute('aria-label', playing ? 'Pause card rotation' : 'Play card rotation');
    button.classList.toggle('is-playing', playing);
    if (visible && !document.hidden && !document.querySelector('dialog[open]') && !drag && (playing || velocity)) {
      time = performance.now();
      frame = requestAnimationFrame(draw);
    }
  }
  paint();
  update();
  new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; update(); }).observe(stage);
  document.addEventListener('visibilitychange', update);
  const dialogs = new MutationObserver(update);
  for (const dialog of document.querySelectorAll('dialog')) dialogs.observe(dialog, {attributeFilter: ['open']});
  button.addEventListener('click', () => {
    stage.classList.remove('km-deal');
    playing = !playing;
    velocity = 0;
    update();
  });
  stage.addEventListener('pointerdown', e => {
    if (!e.isPrimary || e.button !== 0) return;
    stage.setPointerCapture(e.pointerId);
    drag = { id: e.pointerId, x: e.clientX, time: e.timeStamp, rate: 95 / stage.clientWidth };
    velocity = 0;
    update();
  });
  stage.addEventListener('pointermove', e => {
    if (drag?.id !== e.pointerId) return;
    const step = (e.clientX - drag.x) * drag.rate;
    angle += step;
    velocity = Math.max(-.16, Math.min(.16, step / Math.max(8, e.timeStamp - drag.time)));
    drag.x = e.clientX;
    drag.time = e.timeStamp;
    paint();
  });
  stage.addEventListener('lostpointercapture', e => {
    if (drag?.id !== e.pointerId) return;
    if (!playing || reduced || e.timeStamp - drag.time > 90) velocity = 0;
    drag = null;
    update();
  });
}
