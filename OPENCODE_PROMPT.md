I want you to build a brand-new website from scratch for **Hotel Rohini
International**, a 4-star hotel in Vithura, Thiruvananthapuram, Kerala,
near Ponmudi Hills in the Western Ghats. This is a fresh project, not an
edit of any existing code — create a new project folder called
`hotel-rohini-redesign/`.

## Reference for layout/style
Model the layout, structure, and visual polish on this hotel website:
http://casainsuites.com/ — specifically its pattern of: a sticky nav with
a "Book Now" CTA, a large hero with a short headline + tagline, a stat
strip (rooms count / check-in-out), an about section with stacked
images, an "our vision" statement block, image-led feature sections, a
facilities grid with a "view all facilities" modal grouped by category, a
room-type card carousel, a photo gallery grid with lightbox, a guest
reviews carousel, a nearby-attractions carousel, an FAQ accordion, and a
contact section with an embedded map — all tied together with a
consistent warm, modern design system (not the old site's generic
WordPress look).

Do NOT copy Casa In Suites' actual text, photos, brand name, or reviews —
only the layout/section pattern and general visual style. All content
must be genuinely about Hotel Rohini International.

## Tech stack
- Plain HTML5 + Tailwind CSS + vanilla JS (Alpine.js is fine for the
  mobile menu, modal, carousels, and accordion).
- Mobile-first, fully responsive.
- Lazy-load images, compress/optimize where possible.
- Basic on-page SEO: title, meta description, Open Graph tags.
- Contact form should either post to a placeholder form endpoint I can
  swap in later, or link out to WhatsApp (`https://wa.me/917790008000`)
  as a "Book via WhatsApp" button, matching common hotel-site practice.

## Design system
- Warm, neutral background (cream/off-white) with one deep accent color
  evoking the Western Ghats / Kerala setting (deep forest green or a
  warm terracotta/gold) and dark charcoal body text.
- Elegant serif or high-contrast display font for headings; clean
  sans-serif for body copy.
- Full-bleed photography, soft dark overlay behind hero text, rounded
  cards with soft shadows, pill-style tags for amenities.
- Generous whitespace, alternating text/image section layout, subtle
  scroll-in animations — keep it tasteful, not flashy.
- Use placeholder images (clearly named, e.g. `placeholder-hero.jpg`)
  where I haven't supplied real photography yet, so I can swap them in.

## Sections to build (single page with anchor links, in this order)
1. **Sticky nav** — logo/name, links to Home / Rooms / Facilities /
   Gallery / Attractions / Contact, "Book Now" button.
2. **Hero** — headline about Hotel Rohini International, tagline
   "Redefining Luxury, with the Flavours and Ambience of Ponmudi Hills,
   of the Western Ghats", primary CTA button.
3. **Stat strip** — "18+ Years", "4-Star Property", "Check-in 12:00 /
   Check-out 11:00" (or similar — use round, sensible placeholder
   numbers I can correct).
4. **About** — story: first and only 4-star hotel in Vithura, 18+ years
   of hospitality, majestic property with modern amenities. Two-column
   layout with stacked images.
5. **Our Ambience / Vision** — short statement about the Ponmudi Hills /
   Western Ghats setting and the hotel's approach to hospitality.
6. **Feature blocks** (image + short copy + link each):
   - "Stay & Relax" — rooms with modern amenities.
   - "Enjoy the Cuisine" — in-house restaurant serving Kerala, Chinese,
     Continental and Italian cuisine.
   - "Discover Nature" — Ponmudi Hills and the surrounding Western
     Ghats.
7. **Facilities** — a tag/icon grid summarizing amenities (banquet hall,
   mini hall, conference rooms, restaurant, coffee shop, business
   centre, 24hr hot water, wifi, safe locker, laundry, travel/sightseeing
   assistance, car rental, doctor on call, wheelchair access, currency
   exchange, differently-abled room, etc.) with a "View all facilities"
   modal that groups the full list by category (General, Business,
   Food & Drink, Room Amenities, Safety & Security, etc.), same pattern
   as the Casa In Suites reference.
8. **Rooms** — a card carousel with placeholder room types (e.g.
   "Deluxe Room", "Executive Room", "Suite") each showing 2–3 photo
   slots, a short amenity tag list, and "Enquire / Book Now" buttons —
   structured so I can later replace with the hotel's actual room
   names/photos/tariffs.
9. **Gallery** — responsive photo grid (placeholder images) that opens
   into a lightbox.
10. **Reviews** — a carousel of guest review cards (placeholder text
    clearly marked `[INSERT REAL REVIEW]` so I don't publish fake
    reviews).
11. **Nearby Attractions** — carousel: Ponmudi Hills, Peppara Wildlife
    Sanctuary, Agasthyarkoodam, Neyyar Dam, Golden Valley, and
    Thiruvananthapuram city — each with an image, short blurb, and
    approximate distance.
12. **FAQ** — accordion covering check-in/out times, distance to
    airport/city, parking, cuisine options, how to book.
13. **Contact** — form (name/email/phone/message) + embedded Google Map
    for Vithura, Thiruvananthapuram + phone numbers
    (+91-7790008000, +91-7034357336), email (rohinivithura@gmail.com),
    and address (Vithura, Thiruvananthapuram, Kerala - 51, India).
14. **Footer** — quick links, contact details, WhatsApp/social links,
    copyright line.

## Deliverable structure
```
hotel-rohini-redesign/
  index.html
  /assets/css/
  /assets/js/
  /assets/images/  (placeholders, clearly named)
  README.md   (how to preview/run locally, and a list of every
               placeholder that needs real content/photos before launch)
```

## Acceptance criteria
- Looks and feels like a modern boutique-hotel site (Casa In Suites'
  layout quality), not a generic template.
- Fully responsive from mobile to desktop.
- No leftover Casa In Suites branding, text, or images anywhere.
- README clearly lists every placeholder (photos, reviews, exact room
  tariffs) that still needs real Hotel Rohini content before going live.

Build this now, starting with the project scaffold and base layout, then
fill in each section in the order listed above.
