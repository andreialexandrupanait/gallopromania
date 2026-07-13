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

## Dezvoltare locală

```bash
python3 -m http.server 8000
# deschide http://localhost:8000
```

> Notă: `mail.php` și `.htaccess` funcționează doar pe hosting cu **PHP/Apache** (producție), nu pe GitHub Pages.

## De făcut în continuare

Vezi documentul separat cu lista de features și îmbunătățiri (roadmap).
