# Hotel Rohini International — Website Redesign

Modern single-page website for Hotel Rohini International, a 4-star hotel in
Vithura, Thiruvananthapuram, Kerala — at the gateway to Ponmudi Hills in the
Western Ghats.

Built with plain HTML5 + Tailwind CSS (CDN) + Alpine.js (CDN). No build step.

## How to preview locally

Any static file server works. Easiest options:

```bash
# from inside this folder
python3 -m http.server 8000
# then open http://localhost:8000
```

Or simply double-click `index.html` (CDN assets need internet access).

## Project structure

```
hotel-rohini-redesign/
  index.html            — single page, all sections
  booking.html          — booking enquiry page (form → Formspree)
  assets/css/main.css   — small custom styles (reveal animations etc.)
  assets/js/main.js     — scroll reveal + misc interactions
  assets/images/        — all images (placeholders until real photos arrive)
  README.md             — this file
```

## Placeholders that need real content before launch

### Images
| Placeholder | Where used | What to replace with |
|---|---|---|
| `placeholder-hero.jpg` | Hero slideshow (slide 1 of 6) | Real high-res photo of the property or Ponmudi Hills |
| `placeholder-gallery-1/2/4/6.jpg`, `placeholder-nature.jpg` | Hero slideshow (slides 2–6) | Real photos: property, lobby, restaurant, banquet, Ponmudi Hills |
| `placeholder-about-1.jpg` | About section (large stacked image) | Real exterior photo of the hotel |
| `placeholder-about-2.jpg` | About section (small stacked image) | Real photo — Ponmudi Hills / surroundings |
| `placeholder-stay.jpg` | Feature card "Stay & Relax" | Real photo of a hotel room |
| `placeholder-cuisine.jpg` | Feature card "Enjoy the Cuisine" | Real photo of the restaurant / food |
| `placeholder-nature.jpg` | Feature card "Discover Nature" | Real photo of Ponmudi Hills / Western Ghats |
| `placeholder-room-double-1/2/3.jpg` | Rooms carousel — Double Room card (3 photo slots) | Real room photos |
| `placeholder-room-standard-1/2/3.jpg` | Rooms carousel — Standard Room card (3 photo slots) | Real room photos |
| `placeholder-room-minisuite-1/2/3.jpg` | Rooms carousel — Mini Suite card (3 photo slots) | Real room photos |
| `placeholder-room-suite-1/2/3.jpg` | Rooms carousel — Suite card (3 photo slots) | Real room photos |
| `placeholder-room-royalsuite-1/2/3.jpg` | Rooms carousel — Royal Suite Room card (3 photo slots) | Real room photos |
| `placeholder-room-accessible-1/2/3.jpg` | Rooms carousel — Differently-abled Room card (3 photo slots) | Real room photos |
| `placeholder-gallery-1..8.jpg` | Gallery grid + lightbox | Real photos: property, rooms, restaurant, banquet, gardens, Ponmudi Hills |
| `placeholder-attraction-ponmudi.jpg` | Attractions carousel — Ponmudi Hills (23 km) | Real photo |
| `placeholder-attraction-kallar.jpg` | Attractions carousel — Kallar (9 km) | Real photo |
| `placeholder-attraction-meenmutty.jpg` | Attractions carousel — Meenmutty Waterfalls (10 km) | Real photo |
| `placeholder-attraction-peppara.jpg` | Attractions carousel — Peppara Dam & Wildlife Sanctuary (22 km) | Real photo |
| `placeholder-attraction-bonacaud.jpg` | Attractions carousel — Bonacaud (20 km) | Real photo |
| `placeholder-attraction-koyikkal.jpg` | Attractions carousel — Koyikkal Palace (16 km) | Real photo |
| `placeholder-attraction-temple.jpg` | Attractions carousel — Padmanabha Swamy Temple (35 km) | Real photo |
| `placeholder-attraction-kovalam.jpg` | Attractions carousel — Kovalam (45 km) | Real photo |

All placeholder images come from picsum.photos (seeded, stable) and are safe to replace
with real photography of the same dimensions.

### Text / content
- Guest reviews — placeholder cards marked `[INSERT REAL REVIEW]`.
- Room tariffs — currently showing the published 2018 rates (CP/EP, + GST)
  from the old site; a note under the carousel says so. Replace with current
  rates once confirmed by the hotel.
- Stat strip numbers — verify "18+ Years" / check-in-out times with the hotel.
- Contact form — currently posts to a Formspree placeholder (`YOUR_FORM_ID`);
  replace with the real endpoint or keep the WhatsApp fallback.
- Booking form on `booking.html` — posts to a Formspree placeholder
  (`YOUR_BOOKING_FORM_ID`); replace with the real endpoint before launch so
  booking enquiries are emailed to the hotel.

### Contacts (already real)
- Phone: +91-472-2857336, +91-472-2857338, +91-7790008000, +91-7034357336
- Email: rohinivithura@gmail.com
- Address: Kalungu Jn, Ponmudi Road, Vithura, Thiruvananthapuram,
  Kerala - 695551, India
- WhatsApp: https://wa.me/917790008000

## Forms & mailer — how to modify

There are two forms, and they submit differently:

| Form | File & location | How it submits |
|---|---|---|
| Booking enquiry | `booking.html` (Alpine `bookingForm()` script at the bottom; `<form>` in the booking section) | AJAX via `fetch()` to Formspree, in-page success/error banners |
| Contact form | `index.html` (`#contact` section) | Plain browser POST to Formspree (full page redirect) |

### Option A — keep Formspree (recommended, no code changes)
1. Create a form at https://formspree.io (two forms, or reuse one).
2. Copy the form ID (e.g. `abcd1234`) and replace the placeholders:
   - `booking.html`: `action="https://formspree.io/f/YOUR_BOOKING_FORM_ID"`
   - `index.html`: `action="https://formspree.io/f/YOUR_FORM_ID"`
3. In the Formspree dashboard, verify the destination email (`rohinivithura@gmail.com`).

### Option B — point the forms at your own mailer/backend
1. Change the `action="..."` URL on both forms to your endpoint.
2. `booking.html` sends `POST` + `FormData` + header `Accept: application/json` and
   treats any 2xx response as success (`res.ok` in `bookingForm().submit()`).
   Your endpoint must therefore:
   - accept multipart/form-data (or change the fetch to send JSON instead),
   - return a non-2xx status on failure (otherwise the success banner lies),
   - send CORS headers (`Access-Control-Allow-Origin`) if it is on a different
     domain than the site.
3. Field names sent to the mailer are the `name` attributes on the inputs:
   `name`, `phone`, `email`, `guests`, `check-in`, `check-out`, `room-type`,
   `preferences` (booking) and `name`, `email`, `phone`, `message` (contact).
   Keep these stable or update your mailer template to match.
4. Security: keep all SMTP keys/server secrets in the backend only — never in
   these static files. Validate/sanitize inputs server-side (HTML `required`
   attributes are client-side only). Consider adding spam protection (e.g.
   reCAPTCHA/honeypot) since the forms currently have none.
5. Hosting: the site is static, so a custom mailer needs somewhere to run
   (PHP on the same host, a serverless function, etc.).
