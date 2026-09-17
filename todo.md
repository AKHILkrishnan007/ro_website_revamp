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
- [x] Nearby Attractions — carousel: Ponmudi Hills, Peppara WS, Agasthyarkoodam, Neyyar Dam, Golden Valley, Trivandrum city (image + blurb + distance)

## Phase 3: Interactive Components
- [x] Mobile menu toggle (Alpine.js or vanilla JS)
- [x] Facilities modal (open/close, category grouping)
- [x] Rooms card carousel — Deluxe / Executive / Suite, 2–3 photo slots, amenity tags, Enquire/Book buttons
- [x] Gallery grid + lightbox
- [x] Reviews carousel (placeholder cards marked `[INSERT REAL REVIEW]`)
- [x] Attractions carousel
- [x] FAQ accordion interactions
- [x] Scroll-in animations (subtle)

## Phase 4: Content & Placeholders
- [ ] All placeholder images clearly named (e.g. `placeholder-hero.jpg`) and listed in README
- [ ] Real content: contact numbers, email, address, cuisine, facilities list
- [ ] README — how to preview locally + checklist of every placeholder to replace before launch

## Phase 5: Polish & QA
- [ ] Responsive testing (mobile → desktop)
- [ ] Accessibility (alt text, focus states, aria attributes)
- [ ] Performance (lazy-load images, minimal JS)
- [ ] SEO meta + Open Graph tags verified
- [ ] Cross-check: no Casa In Suites branding/text/images anywhere
