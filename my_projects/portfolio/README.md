# Isaac — Portfolio Website

## Jinsi ya kuiendesha (run locally)

Kwa sababu contact form inatumia PHP, huwezi kufungua `index.html` moja kwa moja kwenye browser (double-click) na kutegemea form itume — lazima uendeshe kupitia PHP server:

```bash
cd portfolio
php -S localhost:8000
```

Kisha fungua: `http://localhost:8000`

Kama huna PHP iliyowekwa, sakinisha kwanza (mfano Ubuntu: `sudo apt install php`).

Bila PHP, site nzima bado inafanya kazi vizuri (design, animations, terminal) — ni contact form pekee itakayoshindwa kutuma (itaonyesha ujumbe wa fallback).

## Muundo wa faili

- `index.html` — muundo wa page
- `style.css` — design yote (rangi, fonts, animations)
- `script.js` — terminal typewriter, nav ya simu, skill bars, kutuma form
- `contact.php` — inapokea na kuthibitisha ujumbe wa contact form
- `messages.log` — itaundwa automatically kama `mail()` haifanyi kazi kwenye server yako (kwa local testing)

## Vitu vya kubadilisha kabla ya kuweka live

1. **`index.html`**
   - Badilisha jina, "About" text, na project cards (title, maelezo, links)
   - Badilisha link za GitHub/LinkedIn/Email sehemu ya `#contact`
2. **`contact.php`**
   - Badilisha `$to_email` na email yako halisi
   - Kwa production, fikiria kutumia PHPMailer + SMTP (Gmail/SendGrid) badala ya `mail()` ya kawaida, kwa sababu wahost wengi hu-block `mail()` ya default

## Rangi (design tokens) — kama unataka kubadilisha theme

Ziko juu ya `style.css` chini ya `:root`:
- `--bg` — background kuu (navy-black)
- `--teal` — accent color 1
- `--amber` — accent color 2
- `--surface` — background ya cards/terminal

## Kuweka live (deploy)

- **Bila PHP inahitajika:** GitHub Pages, Netlify, Vercel (form itashindwa kutuma pekee)
- **Na PHP:** hosting yoyote ya shared PHP (Hostinger, InfinityFree, 000webhost) au VPS
