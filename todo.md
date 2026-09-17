# Hotel Rohini International — Website Redesign TODO

## Phase 1: Scaffold & Foundation
- [x] Create project folder `hotel-rohini-redesign/` with structure:
  - `index.html`
  - `assets/css/`
  - `assets/js/`
  - `assets/images/`
  - `README.md`
- [x] Set up Tailwind CSS (CDN for simplicity, or build config if preferred)
- [x] Define design tokens (cream background, forest-green accent, charcoal text, serif display + sans body fonts)
- [x] Base layout: `<head>` with SEO meta (title, description, Open Graph), lazy-load support
- [x] Sticky nav (logo, Home/Rooms/Facilities/Gallery/Attractions/Contact links, "Book Now" CTA) + mobile hamburger
- [x] Footer (quick links, contact details, WhatsApp/social, copyright)

## Phase 2: Static Sections (top to bottom)
- [x] Hero — full-bleed placeholder image, headline, tagline "Redefining Luxury...", primary CTA
- [x] Stat strip — 18+ Years / 4-Star Property / Check-in 12:00 / Check-out 11:00
- [x] About — two-column story (first & only 4-star in Vithura, 18+ years) with stacked images
- [x] Our Vision/Ambience — short statement about Ponmudi Hills / Western Ghats
- [x] Feature blocks — "Stay & Relax", "Enjoy the Cuisine", "Discover Nature" (image + copy + link each)
- [x] Facilities — icon/tag grid summary + "View all facilities" modal grouped by category
- [x] FAQ — accordion (check-in/out, airport distance, parking, cuisine, booking)
- [x] Contact — form (name/email/phone/message → WhatsApp/placeholder endpoint), embedded Google Map, phone/email/address
- [x] Nearby Attractions — carousel: Ponmudi 23 km, Kallar 9, Meenmutty 10, Peppara 22, Bonacaud 20, Koyikkal 16, Padmanabha Temple 35, Kovalam 45 (real list from old site, Phase 4)

## Phase 3: Interactive Components
- [x] Mobile menu toggle (Alpine.js or vanilla JS)
- [x] Facilities modal (open/close, category grouping)
- [x] Rooms card carousel — Double / Standard / Mini Suite / Suite / Royal Suite / Differently-abled, 3 photo slots each, amenity tags, real 2018 CP/EP tariffs, Enquire/Book buttons (Phase 4)
- [x] Gallery grid + lightbox
- [x] Reviews carousel (placeholder cards marked `[INSERT REAL REVIEW]`)
- [x] Attractions carousel
- [x] FAQ accordion interactions
- [x] Scroll-in animations (subtle)

## Phase 4: Content & Placeholders
- [x] All placeholder images clearly named (e.g. `placeholder-hero.jpg`) and listed in README
- [x] Real content: contact numbers, email, address, cuisine, facilities list
- [x] README — how to preview locally + checklist of every placeholder to replace before launch
- [x] Content audit pass — verified against live old site (hotelrohini.com); findings in CHAT_EXPORT.md Section 8
- [x] Fix content discrepancies from audit: real room types + tariffs, correct attraction distances, landlines, full address, facilities list reconciled
- [ ] Drop in real client content (photos, reviews, current tariffs) when provided

## Phase 5: Polish & QA
- [ ] Responsive testing (mobile → desktop)
- [ ] Accessibility (alt text, focus states, aria attributes)
- [ ] Performance (lazy-load images, minimal JS)
- [ ] SEO meta + Open Graph tags verified
- [ ] Cross-check: no Casa In Suites branding/text/images anywhere
