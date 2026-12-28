# Image Map — Hotel Rohini International Website

Summary: **35 unique images** (all files in `assets/images/` are used, no orphans),
across **56 references** (36 in `index.html`, 3 in `booking.html`, 17 in `signage.html`).
No CSS background images. `placeholder-gallery-new-1..8.jpg` are used **only** in the
`index.html` gallery section; `placeholder-gallery-1..6.jpg` remain shared with the
hero slideshow / signage as before (`gallery-7/8` were removed as unused).

## index.html — 36 references

| Location | Image file(s) | Line(s) |
|---|---|---|
| Navbar logo | `rohini_logo_small_trans.png` (only real image) | 97 |
| SEO meta (`og:image`) | `placeholder-hero.jpg` | 18 |
| Hero slideshow (Alpine array + fallback img) | `placeholder-hero.jpg`, `placeholder-gallery-1.jpg`, `placeholder-gallery-2.jpg`, `placeholder-gallery-4.jpg`, `placeholder-gallery-6.jpg`, `placeholder-nature.jpg` | 150–155, 170 |
| About section | `placeholder-about-1.jpg` (large), `placeholder-about-2.jpg` (small) | 257, 261 |
| Feature cards | `placeholder-stay.jpg`, `placeholder-cuisine.jpg`, `placeholder-nature.jpg` (reused) | 355, 375, 395 |
| Rooms carousel — Double Room card | `placeholder-room-double-1.jpg` | 581 |
| Rooms carousel — Standard Room card | `placeholder-room-standard-1.jpg` | 614 |
| Rooms carousel — Mini Suite card | `placeholder-room-minisuite-1.jpg` | 647 |
| Rooms carousel — Suite card | `placeholder-room-suite-1.jpg` | 680 |
| Rooms carousel — Royal Suite card | `placeholder-room-royalsuite-1.jpg` | 713 |
| Rooms carousel — Differently Abled card | `placeholder-room-accessible-1.jpg` | 746 |
| Gallery grid + lightbox (Alpine array, gallery-only) | `placeholder-gallery-new-1.jpg` … `placeholder-gallery-new-8.jpg` | 787–794 |
| Attractions carousel (Alpine array) | `placeholder-attraction-ponmudi.jpg` (964), `-kallar.jpg` (981), `-meenmutty.jpg` (998), `-peppara.jpg` (1015), `-bonacaud.jpg` (1032), `-koyikkal.jpg` (1049), `-temple.jpg` (1066), `-kovalam.jpg` (1083) | 964–1083 |

## booking.html — 3 references

| Location | Image file(s) | Line(s) |
|---|---|---|
| SEO meta (`og:image`) | `placeholder-hero.jpg` | 18 |
| Navbar logo | `rohini_logo_small_trans.png` | 97 |
| Page header | `placeholder-hero.jpg` | 149 |

## signage.html — 17 references

Frame backgrounds are set in the Alpine `frames` array (full-bleed `object-cover`
with a slow Ken Burns zoom under the dark forest gradient): `bg` = image,
`dim` = extra dark overlay for text-heavy frames, `ms` = frame duration.
Frame order below matches the on-screen order. Non-current frames are
preloaded one ahead via `mounted[]`/`new Image()` in the script; the first
frame also has a `<link rel="preload">` hint at line 17.

| Location | Image file | Line | Details |
|---|---|---|---|
| Header logo | `rohini_logo_small_trans.png` | 125 | Brand bar, `h-11 lg:h-16` |
| Frame 0 — Welcome | `placeholder-hero.jpg` | 735 | Full-bleed hero property view · 12s (preload line 17) |
| Frame 1 — Ambient | `placeholder-gallery-1.jpg` | 736 | Full-bleed photo pause, brand mark only · 7s |
| Frame 2 — Stay and Relax | `placeholder-stay.jpg` | 737 | Rooms intro paragraph · 12s |
| Frame 3 — Double Room | `placeholder-room-double-1.jpg` | 738 | Room display, ₹2,800 CP / ₹2,200 EP · 10s |
| Frame 4 — Standard Room | `placeholder-room-standard-1.jpg` | 739 | Room display, ₹2,800 CP / ₹2,200 EP · 10s |
| Frame 5 — Mini Suite | `placeholder-room-minisuite-1.jpg` | 740 | Room display, ₹4,000 CP / ₹3,000 EP · 10s |
| Frame 6 — Suite | `placeholder-room-suite-1.jpg` | 741 | Room display, ₹4,500 CP / ₹3,500 EP · 10s |
| Frame 7 — Royal Suite Room | `placeholder-room-royalsuite-1.jpg` | 742 | Room display, ₹5,000 CP / ₹4,000 EP · 10s |
| Frame 8 — Differently-abled Room | `placeholder-room-accessible-1.jpg` | 743 | Room display, ₹3,000 CP / ₹2,200 EP · 10s |
| Frame 9 — Enjoy the Cuisine | `placeholder-cuisine.jpg` | 744 | Dining paragraph · 12s |
| Frame 10 — Ambient | `placeholder-gallery-2.jpg` | 745 | Full-bleed photo pause, brand mark only · 7s |
| Frame 11 — Discover Nature | `placeholder-nature.jpg` | 746 | 17-item attractions list · dim overlay · 18s |
| Frame 12 — Ambient | `placeholder-gallery-3.jpg` | 747 | Full-bleed photo pause, brand mark only · 7s |
| Frame 13 — Amenities & Facilities | `placeholder-gallery-5.jpg` | 748 | 27 icon tiles (9×3 grid) · dim overlay · 20s |
| Frame 14 — Guest Amenities | `placeholder-gallery-6.jpg` | 749 | 3 grouped icon-tile rows (4 / 9 / 8) · dim overlay · 18s |
| Frame 15 — Book Direct | `placeholder-hero.jpg` | 750 | Closing contact frame (hero reused) · 12s |

Images reused within signage: `placeholder-hero.jpg` (Frames 0 and 15).
All other 15 frame backgrounds are unique to their frame.

## Notes

- Reused across pages: `rohini_logo_small_trans.png` (navbar) and
  `placeholder-hero.jpg` (hero / page header / og:image).
- All other images are picsum.photos placeholders awaiting real photography —
  see the replacement table in `README.md`.
