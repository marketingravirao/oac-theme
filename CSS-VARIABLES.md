# OAC CSS variables and generic classes

## Palette

- `--color-night`: `#111833` - primary dark navy
- `--color-deep`: `#0b1027` - deepest navy
- `--color-navy`: `#1f2d5c` - blue/navy gradient colour
- `--color-cream`: `#ece8e1` - light page and text colour
- `--color-paper-warm`: `#f2ede4` - warm course/form surfaces
- `--color-brass`: `#b08a45` - default brass
- `--color-brass-light`: `#d7b46c` - brass used on dark backgrounds
- `--color-brass-dark`: `#7a5a26` - brass used on light backgrounds
- `--color-red`: `#b83f2a` - logo/arch red

Existing theme aliases such as `--color-primary`, `--color-accent`, `--color-ink`, `--color-muted`, `--color-paper`, and `--color-line` remain available for shared header/footer and global components.

## Typography

- `--font-body`: DM Sans
- `--font-heading`: Instrument Serif
- `--font-serif`: Instrument Serif
- `--font-devanagari`: Noto Serif Devanagari

## Layout and spacing

- `--container-width`: `80rem`
- `--container-width-wide`: `75rem`
- `--gutter`: responsive page side gutter
- `--section-space`: responsive vertical section spacing
- `--radius-pill`: pill/button radius

## Generic classes

- `.container`, `.site-width`, `.wrap`: centered page-width containers
- `.section-pad`: applies `padding-block: var(--section-space)`
- `.section-pad-sm`: applies `padding-block: clamp(3.5rem, 6vw, 5.5rem)`
- `.gap-sm`, `.gap-md`, `.gap-lg`: standard flex/grid gaps
- `.stack-xs`, `.stack-sm`, `.stack-md`, `.stack-lg`: vertical content stacks
- `.text-center`: centers text
- `.text-muted`: applies the shared muted text colour
- `.btn-pill`: reusable dark pill button
- `.btn-pill--light`: reusable light pill button on dark sections

Use these generic classes before page-specific component classes. Page-specific classes should contain only layout or visual rules not shared elsewhere.
