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
  booking.html          — booking enquiry page (form → PHP mailer)
  signage.html          — full-screen digital signage page (TV / lobby display)
  mail/                 — PHP mailer endpoints (Google SMTP / PHPMailer)
  assets/css/main.css   — small custom styles (reveal animations etc.)
  assets/js/main.js     — scroll reveal + misc interactions
  assets/images/        — all images (placeholders until real photos arrive)
  imagemap.md           — where every image is used (with line numbers)
  README.md             — this file
```

## Digital signage

`signage.html` is a standalone, full-screen display page for lobby/TV screens
(its own URL, e.g. `/signage.html`; `noindex`, not linked from the main site).
It's designed as a **purpose-built ambient display**, not a second version of
the website: full-bleed photography with a slow Ken Burns zoom under the
site's dark forest gradient, editorial cream/gold overlays, and clean
**light cream bands** top and bottom — a slim brand bar (logo, tagline,
phone / email / website, live local time) and a scrolling ticker. It shares
the site's fonts and palette only.

- Auto-rotating frames with per-frame durations (7–20s, crossfade):
  Welcome → ambient → Stay and Relax → **the six room types with CP/EP
  tariffs** (Double, Standard, Mini Suite, Suite, Royal Suite,
  Differently-abled) → Enjoy the Cuisine → ambient → Discover Nature (full
  17-item attraction list) → ambient → Amenities & Facilities → Guest
  Amenities (3 grouped icon-tile rows: complimentary 4 / free 9 / paid 8) →
  Book Direct. `←`/`→` keys skip
  frames; gold progress lines show position.
- Bottom **marquee ticker**: continuously scrolling bar with world clocks for
  **California, New York, London, Germany, UAE, Perth, Mumbai** (live, every
  second, with day offset when the date differs) and **INR currency rates** for
  **USD, EUR, GBP, CHF, AED, AUD** (`1 unit in ₹`), fetched from
  `open.er-api.com` on load and refreshed every 30 minutes, cached in
  `localStorage` as a fallback.
- Kiosk niceties: no scrolling, attempts a Screen Wake Lock so the display
  stays on, 16:9-friendly layout. Open it in fullscreen (F11) on the display.
- No PHP/hosting requirements for this page — it's fully static; the currency
  feed needs internet access from the display device.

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
| `placeholder-room-double-1.jpg` | Rooms carousel — Double Room card (1 photo slot) | Real room photos |
| `placeholder-room-standard-1.jpg` | Rooms carousel — Standard Room card (1 photo slot) | Real room photos |
| `placeholder-room-minisuite-1.jpg` | Rooms carousel — Mini Suite card (1 photo slot) | Real room photos |
| `placeholder-room-suite-1.jpg` | Rooms carousel — Suite card (1 photo slot) | Real room photos |
| `placeholder-room-royalsuite-1.jpg` | Rooms carousel — Royal Suite Room card (1 photo slot) | Real room photos |
| `placeholder-room-accessible-1.jpg` | Rooms carousel — Differently-abled Room card (1 photo slot) | Real room photos |
| `placeholder-gallery-new-1..8.jpg` | Gallery grid + lightbox (gallery-only; fresh placeholders) | Real photos: property, rooms, restaurant, banquet, gardens, Ponmudi Hills |
| `placeholder-attraction-ponmudi.jpg` | Attractions carousel — Ponmudi Hills (23 km) | Real photo |
| `placeholder-attraction-kallar.jpg` | Attractions carousel — Kallar (9 km) | Real photo |
| `placeholder-attraction-meenmutty.jpg` | Attractions carousel — Meenmutty Waterfalls (10 km) | Real photo |
| `placeholder-attraction-peppara.jpg` | Attractions carousel — Peppara Dam & Wildlife Sanctuary (22 km) | Real photo |
| `placeholder-attraction-bonacaud.jpg` | Attractions carousel — Bonacaud (20 km) | Real photo |
| `placeholder-attraction-koyikkal.jpg` | Attractions carousel — Koyikkal Palace (16 km) | Real photo |
| `placeholder-attraction-temple.jpg` | Attractions carousel — Padmanabha Swamy Temple (35 km) | Real photo |
| `placeholder-attraction-kovalam.jpg` | Attractions carousel — Kovalam (45 km) | Real photo |

Placeholder images come from picsum.photos (seeded, stable) and are safe to replace
with real photography of the same dimensions (`placeholder-gallery-1/2/6.jpg` are real
photos already supplied, used in the hero slideshow / signage; the gallery section uses
the separate `placeholder-gallery-new-1..8.jpg` set).

### Text / content
- Guest reviews — placeholder cards marked `[INSERT REAL REVIEW]`.
- Room tariffs — currently showing the published 2018 rates (CP/EP, + GST)
  from the old site; a note under the carousel says so. Replace with current
  rates once confirmed by the hotel.
- Stat strip numbers — verify "18+ Years" / check-in-out times with the hotel.
- Contact form — posts to `mail/contact.php` (Google SMTP via PHPMailer);
  emails will only send once the Gmail app password is set in
  `mail/config.php` (currently a placeholder).
- Booking form on `booking.html` — posts to `mail/booking.php` (same mailer);
  also requires the app password from `mail/config.php` before it can deliver.

### Contacts (already real)
- Phone: +91-472-2857336, +91-472-2857338, +91-7790008000, +91-7034357336
- Email: rohinivithura@gmail.com
- Address: Kalungu Jn, Ponmudi Road, Vithura, Thiruvananthapuram,
  Kerala - 695551, India
- WhatsApp: https://wa.me/917790008000

## Forms & mailer — how to modify

Both forms submit via AJAX to small PHP endpoints in the `mail/` folder, which
send plain-text email through Google SMTP (PHPMailer) to
`rohinivithura@gmail.com` and show in-page success/error banners.

| Form | File & location | Endpoint |
|---|---|---|
| Booking enquiry | `booking.html` (Alpine `bookingForm()` script at the bottom; `<form>` in the booking section) | `mail/booking.php` |
| Contact form | `index.html` (`#contact` section, Alpine `contactForm()` script at the bottom) | `mail/contact.php` |

### Setup (required once, before launch)

1. **Hosting** — the site must run on a PHP-capable host (any cPanel/shared
   hosting works). The `mail/` folder is uploaded alongside the HTML files.
   The endpoints must live on the same domain as the pages.
2. **Gmail app password** — Google blocks normal passwords for SMTP:
   1. Enable 2-Step Verification on `rohinivithura@gmail.com`
      (Google Account → Security → 2-Step Verification).
   2. Create an App Password: Google Account → Security → 2-Step
      Verification → App passwords.
   3. Paste the 16-character password into `mail/config.php`, replacing
      `YOUR_GMAIL_APP_PASSWORD`. Until then, forms will show the error
      banner because SMTP login will fail.
3. **Verify** the destination address in `mail/config.php` (default:
   `rohinivithura@gmail.com`).

### Files

| File | Purpose |
|---|---|
| `mail/config.php` | SMTP credentials + From/To addresses (contains the secret — never expose it publicly) |
| `mail/config.example.php` | Template copy of the config |
| `mail/lib/` | PHPMailer 6.x (vendored — no composer needed) |
| `mail/send.php` | Shared helper: sanitizes input, sends via Gmail SMTP, returns JSON |
| `mail/contact.php` | Contact form endpoint |
| `mail/booking.php` | Booking form endpoint |

### Contract for the AJAX forms

- Both forms `POST` `FormData` with header `Accept: application/json` and
  treat any 2xx response as success. The endpoints return
  `{"ok": true, "code": "sent"}` on success, a 422 on validation failure,
  a 429 when the per-IP rate limit is exceeded, and a 500 on SMTP failure
  (shows the error banner).
- Field names sent to the mailer are the `name` attributes on the inputs:
  `name`, `phone`, `email`, `guests`, `check-in`, `check-out`, `room-type`,
  `preferences` (booking) and `name`, `email`, `phone`, `message` (contact).
  Keep these stable or update the matching endpoint to match.
- Validation happens in two layers. In the browser, the Alpine components
  (`contactForm()` in `index.html`, `bookingForm()` in `booking.html`) show
  field-level error messages (e.g. "Please enter a valid email address.") and
  block the request until fixed. Server-side, the endpoints re-validate
  everything and sanitize: inputs are trimmed, newline-stripped,
  length-capped and URLs are stripped from message text.
- Spam protection (all in `mail/send.php`): a hidden honeypot field
  (`website`), a time trap (submissions made <3s after page load are
  silently dropped), and a per-IP rate limit of 5 emails/hour (429 after
  that; data stored in `mail/.rate/`). Email bodies are plain text and
  `Reply-To` is set to the visitor's address.
- SMTP credentials live only in `mail/config.php` on the server.

### Deliverability

Emails are sent from `rohinivithura@gmail.com` via Google's own SMTP to the
destination in `mail/config.php`. When the destination is the same Gmail
account (the default), submissions effectively never land in spam. If you
later point `to_email` at a custom-domain address, add SPF/DKIM/DMARC records
for that domain (DNS-level, not code) to keep deliverability high.
