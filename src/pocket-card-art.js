// Shared poster art for the WebGL deck and static mobile cards.
import palette from 'grail/konnect-palette.js';
import { kvmHalf, kvmStripe, kvmBackStripe } from './kvm-monogram.js';

export const cardArt = front => '/wp-content/themes/konnect/assets/studio/kvm-card-' + (front ? 'front' : 'back') + '.svg';

// One face between two backs, with the existing fan positions and entrance timing.
export function cardFan(h, loader = false) {
  const prefix = loader ? 'pq-loader-portrait' : 'pq-footer-hero';
  return [false, true, false].map((front, i) => h('img', {
    className: prefix + ' ' + prefix + '-' + i,
    src: cardArt(front), width: 345, height: 490, alt: '',
    loading: loader ? 'eager' : 'lazy', decoding: 'async',
    style: loader ? { '--arrival': i * 90 + 'ms' } : undefined,
  }, i));
}

function setup(canvas, color, border = palette.graphite) {
  canvas.width = 690;
  canvas.height = 980;
  const context = canvas.getContext('2d');
  context.scale(2, 2);
  context.fillStyle = color;
  context.beginPath();
  context.roundRect(0, 0, 345, 490, 14);
  context.fill();
  context.strokeStyle = border;
  context.lineWidth = 1;
  context.beginPath();
  context.roundRect(12, 12, 321, 466, 8);
  context.stroke();
  context.clip();
  return context;
}

function drawMonogram(context, front) {
  context.save();
  context.translate(172.5, 245);
  const scale = front ? 11 / 6 : 1.4;
  context.scale(scale, scale);
  context.translate(-72, -51);
  context.fillStyle = front ? palette.red : palette.black;
  context.globalAlpha = front ? 1 : .25;
  context.fill(new Path2D(front ? kvmStripe : kvmBackStripe));
  context.globalAlpha = 1;
  for (let half = 0; half < 2; half++) {
    context.fillStyle = palette.white;
    context.fill(new Path2D(kvmHalf.outline));
    context.fillStyle = front ? palette.graphite : palette.darkGraphite;
    context.fill(new Path2D(kvmHalf.inlay));
    context.transform(-1, 0, 0, -1, 144, 102);
  }
  context.restore();
}

export function drawGameCardFront(canvas) {
  drawMonogram(setup(canvas, palette.black), true);
  return canvas;
}

export function drawGameCardBack(canvas) {
  drawMonogram(setup(canvas, palette.red, 'rgba(255,255,255,.22)'), false);
  return canvas;
}
