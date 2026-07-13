# Gallop Romania — gallopromania.ro

Site de prezentare pentru **Gallop by Cristina Duțu** — centru de agrement, ședințe foto cu cai și petreceri private pentru copii, în Brăila.

Site static (HTML/CSS/JS, temă Bootstrap). Acest repository conține versiunea **optimizată SEO + performanță** (iulie 2026).

## Structură

```
├── index.html                       # Acasă
├── centru-de-agrement-braila.html   # Agrement
├── sedinte-foto-cu-cai-braila.html  # Ședințe foto cu cai
├── studio-foto-craciun-braila.html  # Studio foto Crăciun
├── petreceri-private-braila.html    # Petreceri private
├── desprenoi.html                   # Despre noi
├── galerie-foto.html                # Galerie foto
├── contact-gallop.html              # Contact (pagina canonică)
├── contact.html                     # Redirect -> contact-gallop.html
├── 404.html                         # Pagină 404
├── robots.txt · sitemap.xml · .htaccess
└── assets/  (css, js, images [webp], fonts, mail-php)
```

## Optimizări aplicate (iulie 2026)

**SEO**
- Eliminat `noindex` de pe toate paginile (site-ul era invizibil în Google)
- `lang="ro"`, titluri și meta-descrieri unice per pagină
- `canonical`, Open Graph + Twitter Cards pe toate paginile
- Date structurate JSON-LD `LocalBusiness` (acasă + contact)
- H1 adăugat pe paginile care nu aveau; `robots.txt` + `sitemap.xml` corectat
- Pagina de contact duplicată → redirect 301 / canonical

**Performanță** (greutate pagină principală: ~7 MB → ~1,9 MB)
- Imagini convertite la **WebP** (16,4 MB → 2,3 MB) + `loading="lazy"`
- Eliminat Font Awesome 5 nefolosit (~20 MB) și fișierele sursă (scss/less)
- CSS minificat (`style.min.css`: 2 MB → 423 KB); scripturi cu `defer`

**Securitate & tehnic**
- `mail.php` securizat (Reply-To, honeypot anti-spam, sanitizare)
- `.htaccess`: HTTPS + non-www, gzip, cache, headere de securitate
- Eliminat `error_log` expus; `aria-label` pe iconițe

## Optimizări UX/UI + SEO (runda 2)

**Header & footer**
- Header refăcut compact, pe **un singur rând** (logo · meniu · social + meniu lateral), **sticky** la scroll cu efect de „shrink”. Meniul unificat și identic pe toate paginile.
- Footer compactat (padding redus). Hero (slider) redus de la 910px la 600px pe desktop.

**UX/UI**
- Reparat markup-ul de navigație stricat (dropdown-uri duble/imbricate), eliminat linkul mort `servicii-gallop.html`, marcată pagina activă în meniu.
- **Galerie**: fotografiile deschid acum **lightbox** (magnific-popup) cu navigare.
- **Butoane flotante**: WhatsApp (toate paginile) + apel rapid pe mobil.
- Standardizat email `contact@gallopromania.ro`, corectat „Catier”→„Cartier”, an © 2026.

**Funcționalități**
- Formular de contact compatibil **GitHub Pages** prin **Web3Forms** (fallback `mail.php` pentru hosting PHP).
- **Hartă Google** încorporată pe pagina de contact.

**SEO & performanță**
- JSON-LD `BreadcrumbList` (toate subpaginile) + `Service` (paginile de servicii).
- `width`/`height` pe imagini (anti-CLS), `preload`+`fetchpriority` pe imaginea hero, `preconnect` la Google Fonts.
- Eliminate ~33 imagini `.png/.jpg` duplicate nefolosite (**~12 MB**).

**Accesibilitate**
- `<label>`-uri pe câmpurile formularului, `aria-label`/`aria-expanded` pe butoanele de meniu, opțiune „subject” tradusă.

> ⚠️ **De configurat de către client (2 valori):**
> 1. `access_key` Web3Forms în `contact-gallop.html` (înlocuiește `INLOCUIESTE_CU_ACCESS_KEY_WEB3FORMS` — gratuit de la [web3forms.com](https://web3forms.com)).
> 2. ID-ul **GA4** (`G-XXXXXXXXXX`) în blocul gtag din fiecare pagină, dacă vrei Analytics 4.

## Dezvoltare locală

```bash
python3 -m http.server 8000
# deschide http://localhost:8000
```

> Notă: `mail.php` și `.htaccess` funcționează doar pe hosting cu **PHP/Apache** (producție), nu pe GitHub Pages.

## De făcut în continuare

Vezi documentul separat cu lista de features și îmbunătățiri (roadmap).
