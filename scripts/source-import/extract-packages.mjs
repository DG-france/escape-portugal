// Extract the escapesportugal.com packages into database/seeders/data/source/packages.json.
// Text is copied as written (only HTML entities and whitespace are normalised). Nothing is invented.
//
// Usage: node scripts/source-import/extract-packages.mjs <dump-dir> <out.json>
//   <dump-dir>/src/package-1.json          WordPress REST: /wp-json/wp/v2/package?per_page=100
//   <dump-dir>/src/tax-tour-type-1.json, tax-interests-1.json   the package taxonomies
//   <dump-dir>/src/media-1.json            /wp-json/wp/v2/media?include=<featured_media ids>
//   <dump-dir>/html/package/<slug>.html    each public package page (the API body is empty: the theme renders ACF fields)
//   <dump-dir>/html/pages/*.html           listing pages: their package cards give booked count, discount, prices, card photo
import { readFileSync, writeFileSync, readdirSync, existsSync } from 'node:fs';
import { join } from 'node:path';
import { ent, text } from './lib.mjs';

const [dir, out] = process.argv.slice(2);
const json = (f) => JSON.parse(readFileSync(join(dir, 'src', f), 'utf8'));
const one = (s) => text(s).replace(/\s+/g, ' ').trim();
const full = (src) => src.replace(/-\d+x\d+(\.(jpe?g|png|webp))$/i, '$1').replace(/^http:/, 'https:');

const posts = json('package-1.json');
const types = Object.fromEntries(json('tax-tour-type-1.json').map((t) => [t.id, t.slug]));
const interests = Object.fromEntries(json('tax-interests-1.json').map((t) => [t.id, t.slug]));
const media = Object.fromEntries(json('media-1.json').map((m) => [m.id, { url: m.source_url, alt: m.alt_text || '' }]));

// ---- the order the tour type pages list their packages in (becomes packages.sort)
const listOrder = {};
for (const f of ['self-drive', 'chauffeur-driven', 'coach-tours']) {
  const file = join(dir, 'html', 'pages', f + '.html');
  if (!existsSync(file)) continue;
  const h = readFileSync(file, 'utf8');
  for (const block of h.split(/data-elementor-type="loop-item"/).slice(1)) {
    const href = block.match(/href="https:\/\/escapesportugal\.com\/package\/([^/"]+)\/?"/);
    if (href && !(href[1] in listOrder)) listOrder[href[1]] = Object.keys(listOrder).length;
  }
}

// ---- package cards on the listing pages (home, tour type pages): the first card found for a slug wins
const cards = {};
for (const f of readdirSync(join(dir, 'html', 'pages'))) {
  const h = readFileSync(join(dir, 'html', 'pages', f), 'utf8');
  for (const block of h.split(/data-elementor-type="loop-item"/).slice(1)) {
    const href = block.match(/href="https:\/\/escapesportugal\.com\/package\/([^/"]+)\/?"/);
    if (!href || cards[href[1]]) continue;
    const b = block.slice(0, 20000);
    const items = [...b.matchAll(/<span class="elementor-icon-list-text">([\s\S]*?)<\/span>/g)].map((m) => one(m[1]));
    const h2 = [...b.matchAll(/<h2 class="elementor-heading-title[^"]*">([\s\S]*?)<\/h2>/g)].map((m) => one(m[1]));
    const was = h2.find((x) => /^From\s*\$/i.test(x));
    const now = h2.find((x) => /^\$[\d,]+$/.test(x));
    const incl = (b.match(/Package Inclusions:[\s\S]*?(<ul[\s\S]*?<\/ul>)/) || [])[1] || '';
    cards[href[1]] = {
      booked_month: +((items.find((x) => /People Booked This Month/i.test(x)) || '').match(/\d+/)?.[0] || 0) || null,
      discount: (items.find((x) => /%\s*off/i.test(x)) || '').match(/\d+/)?.[0] ? +items.find((x) => /%\s*off/i.test(x)).match(/\d+/)[0] : null,
      price_was: was ? +was.replace(/[^\d]/g, '') : null,
      price: now ? +now.replace(/[^\d]/g, '') : null,
      label: items.find((x) => /custom built itinerary/i.test(x)) || null,
      inclusions: [...incl.matchAll(/<li[^>]*>([\s\S]*?)<\/li>/g)].map((m) => one(m[1]).replace(/^✓\s*/, '')).filter(Boolean),
      image: (b.match(/data-dce-background-image-url="([^"]+)"/) || [])[1] || null,
      reviews: +((items.find((x) => /Customer Reviews?/i.test(x)) || '').match(/\d+/)?.[0] || 0) || null,
    };
  }
}

// ---- ACF field values on a package page, in document order: [{field, html}]
function acf(h) {
  const res = [];
  const re = /acf_field_list&quot;:&quot;([a-z_0-9]+)&quot;[\s\S]*?<div class="dynamic-content-for-elementor-acf\s*">([\s\S]*?)<\/div>\s*<\/div>\s*<\/div>/g;
  for (const m of h.matchAll(re)) res.push({ field: m[1], html: m[2] });
  return res;
}
const imgs = (h) => [...h.matchAll(/(?:<img[^>]+src="|background-image:\s*url\()([^")]+wp-content\/uploads[^")]+)/g)].map((m) => full(m[1]));

// heading text that follows a label ("Duration" -> "8 Days and 7 Nights")
function after(t, label) {
  const lines = t.split('\n');
  const i = lines.findIndex((l) => l.replace(/^#+\s*/, '').trim().toLowerCase() === label.toLowerCase());
  return i >= 0 ? (lines.slice(i + 1).find((l) => l.trim() && !l.startsWith('[img')) || '').replace(/^#+\s*/, '').trim() : null;
}
const section = (t, from, to) => { const a = t.indexOf(from); if (a < 0) return ''; const b = to ? t.indexOf(to, a + from.length) : -1; return t.slice(a + from.length, b < 0 ? undefined : b); };

const result = [];
for (const p of posts) {
  let h;
  try { h = readFileSync(join(dir, 'html', 'package', `${p.slug}.html`), 'utf8'); } catch { console.warn('no page for', p.slug); continue; }
  const body = h.slice(h.indexOf('data-elementor-type="single-post"'), h.indexOf('data-elementor-type="footer"'));
  const t = text(body.replace(/<(script|style|svg|noscript)[\s\S]*?<\/\1>/g, '').replace(/<h[1-6][^>]*>/g, '\n## ').replace(/<li[^>]*>/g, '\n- ').replace(/<img[^>]+src="([^"]+)"[^>]*>/g, '\n[img $1]\n'));

  const title = ent(p.title.rendered).trim();
  // hero paragraph: the text-editor widget right after the title heading
  const heroP = body.match(/<h2 class="elementor-heading-title[^"]*">[\s\S]*?<\/h2>[\s\S]*?elementor-widget-text-editor[\s\S]*?>([\s\S]*?)<\/div>\s*<div class="elementor-element[^"]*main-quiz/);
  const intro = heroP ? text(heroP[1]) : null;
  // hero background photo of the first section
  const heroBg = (body.match(/data-dce-background-image-url="([^"]+)"/) || [])[1] || null;

  // days: day / featured_image / title / content repeat; highlights: tour_highlights_content / image_one / image_two
  const fields = acf(body);
  const days = []; const highlights = [];
  for (const f of fields) {
    if (f.field === 'day') days.push({ n: +(one(f.html).match(/\d+/) || [days.length + 1])[0], title: null, body: '', image: null });
    const d = days[days.length - 1];
    if (!d) continue;
    if (f.field === 'featured_image' && !d.image) d.image = imgs(f.html)[0] || null;
    if (f.field === 'title' && !d.title) d.title = one(f.html);
    if (f.field === 'content' && !d.body) d.body = text(f.html);
    if (f.field === 'tour_highlights_content') highlights.push({ items: [...f.html.matchAll(/<li[^>]*>([\s\S]*?)<\/li>/g)].map((m) => one(m[1])).filter(Boolean), text: f.html.includes('<li') ? null : text(f.html), images: [] });
    if (/^tour_highlights_image_(one|two)$/.test(f.field) && highlights.length) highlights[highlights.length - 1].images.push(...imgs(f.html));
  }
  const hlBlock = section(t, '## Tour Highlights', '## Accommodations');
  const hlTitles = [...hlBlock.matchAll(/\n##\s*\n?([^\n]+)\n/g)].map((m) => m[1].trim()).filter((x) => x && !x.startsWith('-'));
  highlights.forEach((x, i) => { x.title = hlTitles[i] || days[i]?.title || null; });

  // Accommodations tab: the bullet lines, then any closing sentence ("Guests may request upgrades ...") as a note
  const accLines = section(t, '## Accommodations', '## Package Includes').split('\n').map((l) => l.trim()).filter((l) => l && !/^Accommodations?\s*:?$/i.test(l));
  const acc = accLines.filter((l) => l.startsWith('- ')).map((l) => l.slice(2).trim());
  const accNotes = accLines.filter((l) => !l.startsWith('- ') && !l.startsWith('[img')).map((l) => ({ place: l, nights: null, text: 'note' }));
  const overnights = [...acc.map((line) => {
    const m = line.match(/^(.*?)\s+[–-]\s+(\d+)\s+Nights?\b\s*(.*)$/i);
    return m ? { place: m[1].trim(), nights: +m[2], text: m[3].replace(/^in\s+/i, '').trim() || null } : { place: line, nights: null, text: null };
  }), ...accNotes];
  const incBlock = section(t, '## Package Includes', '## Enquire Now');
  // Package Includes tab in order: group headings ("Self-Drive:", lines ending with ":") and their bullet lines
  const includes = incBlock.split('\n').map((l) => l.trim()).filter((l) => l.startsWith('- ') || /:$/.test(l)).map((l) => (l.startsWith('- ') ? l.slice(2).trim() : l.replace(/\s+:$/, ':')));
  const mapImg = (incBlock.match(/\[img ([^\]]+)\]/) || [])[1];

  const duration = after(t, 'Duration');
  const priceText = after(t, 'Price');
  const bookedRaw = after(t, 'PEOPLE GOING');
  const booked = bookedRaw && /\d/.test(bookedRaw) ? bookedRaw : null;
  const dn = (duration || '').match(/(\d+)\s*Days?\s*(?:and|\/|&)\s*(\d+)\s*Nights?/i);
  const card = cards[p.slug] || null;

  result.push({
    source_id: p.id, slug: p.slug, url: p.link, title, modified: p.modified, menu_order: p.menu_order, list_order: listOrder[p.slug] ?? 999,
    tour_type: (p['tour-type'] || []).map((id) => types[id])[0] || null,
    interests: (p.interests || []).map((id) => interests[id]).filter(Boolean),
    intro, hero_image: heroBg ? full(heroBg) : null, duration, days_count: dn ? +dn[1] : null, nights: dn ? +dn[2] : null,
    price_text: priceText && /\d/.test(priceText) ? priceText : null, booked,
    itinerary: days.map(({ n, title: dt, body: db, image }) => ({ n, title: dt, body: db, image })),
    highlights: highlights.map(({ title: ht, items, text: tx, images }, i) => ({ n: i + 1, title: ht, items, text: tx, images: [...new Set(images)].slice(0, 2) })),
    overnights, includes, map: mapImg ? full(mapImg) : null,
    cover: media[p.featured_media]?.url || card?.image || null, cover_alt: media[p.featured_media]?.alt || '',
    card,
  });
}
result.sort((a, b) => a.list_order - b.list_order || a.source_id - b.source_id);
writeFileSync(out, JSON.stringify(result, null, 1) + '\n');
for (const r of result) {
  console.log([r.slug.slice(0, 44).padEnd(44), (r.tour_type || '-').padEnd(16), `${r.days_count}d/${r.nights}n`.padEnd(7),
    `it${r.itinerary.length}`, `hl${r.highlights.length}`, `on${r.overnights.length}`, `inc${r.includes.length}`, r.map ? 'map' : '-', r.booked || '-',
    r.card ? `card b${r.card.booked_month} ${r.card.discount ?? ''}% $${r.card.price ?? ''}/${r.card.price_was ?? ''}` : 'NO CARD', r.intro ? '' : 'NO INTRO', r.hero_image ? '' : 'NO HERO'].join(' '));
}
console.log(result.length, 'packages;', result.filter((r) => !r.card).length, 'without a card;', result.filter((r) => r.itinerary.length !== r.days_count).length, 'with day count mismatch');
