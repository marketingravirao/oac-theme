# Online Astrology Classes — homepage: notes for the developer

`site/` is the approved homepage design (direction "Mandapa", course cards with arched windows, 2 per row). Open `site/index.html` in a browser to see it. It is a static mock-up: HTML + one CSS file + images. Build it into the real site (CMS/theme) as you see fit; keep the look, the copy and the behaviour described below.

## Files

- `site/index.html` contains all markup. Small inline scripts are at the end of their sections: the video slider in the teacher section, and the form validation in the footer.
- `site/css/style.css` contains all styles. Shared tokens are at the top (`:root`); the Mandapa sections follow.
- `site/img/` contains only the images the page uses.

## Fonts

Google Fonts: **Instrument Serif** (headings, italic accents), **Hanken Grotesk** (text, UI), **Noto Serif Devanagari** (Sanskrit words). Already linked in `<head>`. Self-host them if the site policy requires it.

## Images

| File | Where |
|---|---|
| `hero-sky2.jpg` | sky inside the hero arch |
| `card-sky.jpg` | sky in the four course-card windows (CSS `background-position` per card via `--bp`) |
| `niche-1.webp` … `niche-12.webp` | figures in the 12 "Living Tradition" niches (number = discipline order) |
| `mission-sky.jpg` | sky in the Mission figure |
| `plaster-light.png`, `plaster-dark.png` | tiled wall texture of light and dark sections (`background-size:400px`) |
| `ravi-rao-portrait.jpg`, `ravi-rao-lecture.jpg` | teacher block and first short video |
| `oac-logo.png` | logo (the only approved logo, the red one) |

The diagrams in the course-card windows (birth chart, ecliptic, Moon phases, rings) are inline SVG in the HTML, not images. All other decoration is CSS/SVG.

Niche figures already have `loading="lazy"` and `alt` text. Add `loading="lazy"` to other below-the-fold images in production; consider AVIF/WebP and `srcset` for the sky photos.

## Behaviour

- **Video slider** (teacher section): scroll-snap track with prev/next buttons. Buttons disable at the ends. 9 cards with titles; only the first has a picture so far. Each card should open the video (modal or YouTube/Vimeo embed). Videos are vertical, 9:16.
- **Demo lesson** ("How the Online Courses Work"): placeholder window. Replace it with the demo video player.
- **Form** ("Ask a question"): front-end validation only. Required fields are Name, Email and the Privacy Policy checkbox. On submit, if a field is invalid, the form shows the errors and focuses the first invalid field; if all are valid, it shows the thank-you block `.fm-done`. **Connect it to the backend / CRM.** Optional fields are WhatsApp, Country, experience (chips), goal (chips), course (select), question.
- **Motion**: slow drift of sky photos, twinkling stars, rotating Pole-Star rings and pulse in the Mission figure, line-drawing of the charts in the hero. All of it is switched off under `prefers-reduced-motion: reduce`.
- **Responsive**: checked at 1440 px and 390 px. No horizontal scroll. Course cards: 2 per row on desktop, 1 on mobile. Niches: 4 → 2 per row.

## Placeholders to wire up

- Links: Course details (per level), Enrol (per level and Complete Path), For Organisations, About Dr. Ravi Rao, Learn more about us, Privacy Policy, footer links (Terms, Refund, Cancellation, Cookie), Login, language switch (EN now; RU · HI · GU marked "coming soon").
- WhatsApp: `https://wa.me/918320345627`. Email: support@onlineastrologyclasses.com.

## Copy rules (please keep)

- British English. Spelling: **Jyotisha**, **Vaastu**.
- The word *Jyotisha* in the hero heading is brass gold (`.hero h1 em{color:var(--brass)}`, #B08A45).
- Prices are fixed: ₹9,500 / ₹12,500 / ₹15,000 / ₹25,000; Complete Path ₹52,700. No strikethrough prices, no instalments, no countdowns.
- No reviews, student counts or invented numbers: the school is launching.

## Variants

Two alternative looks for the course cards exist (see `../1-final-pages`). Each one is a single CSS addition:
- Rectangular windows: `.c-mini{border-radius:0}`
- Four cards in a row on desktop: `@media (min-width:1001px){.c-folios{grid-template-columns:repeat(4,minmax(0,1fr));max-width:none}.c-folio h3{min-height:2.08em}}`

## Changes

- 2026-12-15: hero heading, the word *Jyotisha* changed from red (#B83F2A) to brass gold (`var(--brass)`, #B08A45). Nothing else changed.
- 2026-12-15: course-card diagrams made astronomically exact (inline SVG in `index.html`, generated from `3-source/oac/parts/level_art.py`):
  - Card 2 (the real sky): drawn to scale as an equatorial star chart, east to the left as seen from Earth. The ecliptic crosses the celestial equator at the true angle of 23.44°, and the equinox mark sits exactly on the crossing. Aries (Hamal, Sheratan, Mesarthim) and the Pleiades are at their real J2000 positions; the Pleiades cluster is drawn 4× enlarged so its stars stay separate. Sun, Moon and two planets lie on the ecliptic; the Moon's phase matches its distance from the Sun and its lit side faces the Sun.
  - Card 3 (tithi): the Moon's phases now show the true lit fraction for each elongation (12°, 48°, 96°, 132°, 180°); the drawing is mirrored so the Moon moves anticlockwise, as seen from the north, with its lit side towards the Sun.
  - Card 1 checked, unchanged.
  - Card 4: diagram unchanged (12 rashis, 27 nakshatras, 108 navamshas); caption changed from "vargas · one sign, divided ever finer" to "rashi · nakshatra · navamsha: the zodiac divided ever finer", because nakshatras are not a varga.
