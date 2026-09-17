# Hotel Rohini International — Website Redesign Plan

## 1. Goal
Rebuild `hotelrohini.com` from scratch as a new project. Keep Hotel Rohini's
real content (Vithura, Ponmudi Hills location; 4-star property; rooms,
facilities, cuisine, attractions) but redesign the **layout, visual style and
UX** to match the feel of `casainsuites.com`: a clean, modern, single-page-
scrolling hotel site with a sticky nav, big hero, stat strip, image-led
sections, room cards, a facilities grid with a "view all" modal, a reviews
carousel, a nearby-attractions carousel, an FAQ accordion, and a contact
section with a map.

This is a **greenfield rebuild**, not an edit of the old WordPress site.

## 2. Recommended Stack
- Plain **HTML5 + Tailwind CSS + vanilla JS** (or Alpine.js for small
  interactions like the mobile menu, modal, carousels, accordion).
- No backend/CMS needed for v1 — content is hardcoded in HTML, images in
  `/assets/images`.
- Contact form posts to a form service (e.g. Formspree) or a WhatsApp deep
  link, matching Casa In's "Book Now → WhatsApp" pattern.
- Fully responsive (mobile-first), lazy-loaded images, basic SEO meta tags
  and Open Graph tags.

*(If the person building this prefers React/Next.js instead, the same
section plan and design system apply — only the component structure
changes.)*

## 3. Site Map (single page, anchor-linked sections + a couple of sub-pages)

| Section (on `/`) | Purpose |
|---|---|
| Sticky Nav | Logo, Home / Rooms / Facilities / Gallery / Attractions / Contact, "Book Now" button |
| Hero | Full-width photo/video of the property or Ponmudi Hills, headline + short tagline, primary CTA |
| Stat strip | e.g. "18+ years", "4-Star Property", "Check-in 12:00 / Check-out 11:00" |
| About | 2-column: text about Hotel Rohini's story + 2 stacked images |
| Our Vision / Ambience | Short mission statement — the Ponmudi Hills / Western Ghats setting |
| Feature blocks | "Stay & Relax" (rooms), "Enjoy the Cuisine" (multi-cuisine restaurant), "Discover Nature" (Ponmudi attractions) — each with image + short copy + link |
| Facilities | Icon/tag grid pulled from the existing amenities & facilities list, with a "View all facilities" modal grouped by category (General, Food & Drink, Room Amenities, Safety, etc., same pattern as Casa In) |
| Rooms | Card carousel — one card per room type/tariff, each with 2–3 photos, key amenities as bullet tags, "Enquire / Book Now" button |
| Gallery | Grid of property + Ponmudi Hills photos, opens in lightbox |
| Reviews | Carousel of Google review snippets (pull real reviews if available, otherwise leave placeholders clearly marked for the client to fill in) |
| Nearby Attractions | Carousel: Ponmudi Hills, Peppara Wildlife Sanctuary, Agasthyarkoodam, Neyyar Dam, Golden Valley, Thiruvananthapuram city sights — image + short blurb + distance |
| FAQ | Check-in/out times, distance to airport/city, parking, cuisine options, booking process |
| Contact | Form (name/email/phone/message) + embedded Google Map + phone/email/address, matching current contact details |
| Footer | Quick links, contact details, social/WhatsApp, copyright |

## 4. Design System (inspired by Casa In Suites)
- **Palette:** warm neutral base (cream/off-white background) + one deep
  accent (forest green or deep maroon/gold to nod to the Western Ghats/
  Kerala setting) + dark charcoal text. Avoid the old site's generic blue.
- **Typography:** a refined serif or high-contrast display font for
  headings (elegant, hotel-brochure feel) + a clean sans-serif for body
  text.
- **Imagery:** large, full-bleed photography; soft overlays on hero text;
  consistent aspect ratios in the room/gallery grids.
- **Layout rhythm:** generous whitespace, alternating text/image sections,
  rounded-corner cards with soft shadows, pill-style tags for
  amenities/facilities.
- **Motion:** subtle fade/slide-in on scroll, smooth carousel transitions —
  nothing heavy.

## 5. Content Sourcing
Reuse Hotel Rohini's existing real content:
- Contact: +91-7790008000 / +91-7034357336, rohinivithura@gmail.com,
  Vithura, Thiruvananthapuram, Kerala - 51.
- Positioning: "First and only 4-Star hotel in Vithura", 18+ years,
  Ponmudi Hills / Western Ghats setting.
- Cuisine: Kerala, Chinese, Continental, Italian.
- Amenities/Facilities: banquet hall, mini hall, conference rooms,
  restaurant, coffee shop, business centre, 24hr hot water, wifi, safe
  locker, laundry, travel/sightseeing assistance, car rental, doctor on
  call, wheelchair access, etc. (full list on the current site's
  Facilities page).
- Rooms & Tariffs: pull actual room types/photos from the current
  `/rooms` page instead of the current dropped-in stock content.
- Attractions: Ponmudi Hills and surrounding Western Ghats sights.

Flag anywhere content is missing (e.g. real guest reviews, high-res
photography) so the client can supply it rather than inventing fake
reviews or numbers.

## 6. Build Phases
1. **Scaffold** — project structure, Tailwind config, base layout, nav +
   footer, design tokens (colors/fonts).
2. **Static sections** — Hero, About, Vision, Feature blocks, Facilities
   grid, FAQ, Contact + map.
3. **Interactive sections** — Rooms carousel, Gallery lightbox, Reviews
   carousel, Attractions carousel, Facilities "view all" modal, mobile
   nav.
4. **Content pass** — drop in real Hotel Rohini text/images/phone numbers.
5. **Polish** — responsiveness, scroll animations, accessibility (alt
   text, focus states), performance (image compression/lazy load), SEO
   meta tags.
6. **Review & handoff.**

## 7. Deliverable
A single new project folder (e.g. `hotel-rohini-redesign/`) with:
```
index.html
/assets/css
/assets/js
/assets/images
```
Ready to preview locally and deploy as a static site (Netlify/Vercel/any
static host).
