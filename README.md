# 🇫🇷 Grav FR — CMS flat-file français ultime

> **Grav 2.0** transformé en CMS 100% français, optimisé SEO/IA, installable en 5 minutes sur cPanel sans SSH.
> Plus rapide, plus sûr et mieux référencé que WordPress + Elementor + Yoast réunis.

[![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-8892BF?logo=php)](https://php.net)
[![Grav 2.0](https://img.shields.io/badge/Grav-2.0-189AB4)](https://getgrav.org)
[![Langue](https://img.shields.io/badge/Langue-Français-blue)](https://fr.wikipedia.org)
[![SEO IA](https://img.shields.io/badge/SEO%2FIA-llms.txt%20%2B%20JSON-LD-green)](https://llmstxt.org)

---

## ✨ Ce qui rend ce CMS unique

| Fonctionnalité | Détail |
|---|---|
| 🇫🇷 **100% français** | Langue par défaut `fr`, locale `fr_FR`, contenu, admin et traductions en français |
| 🚀 **Installation cPanel 5 min** | Upload ZIP → `set-domain.php` → `install.php` → en ligne. Zéro SSH, zéro ligne de commande |
| 🤖 **Optimisé pour les IA** | `llms.txt`, contenu servi en `.md` (Markdown pur), `Accept: text/markdown`, header `X-Markdown-Tokens`, robots.txt autorise GPTBot, ClaudeBot, PerplexityBot... |
| 🔍 **SEO supérieur à WordPress** | JSON-LD Schema.org natif (Article, WebSite, Organization, BreadcrumbList, SearchAction), canonical, hreflang, OG complet, Twitter Cards, sitemap XML |
| 🎨 **Design moderne** | Thème `grav-fr` avec design system CSS vanilla (132 Ko total), dark mode auto + toggle, animations au scroll, hero, cards, responsive mobile-first |
| ⚡ **Performance extrême** | Flat-file (pas de BDD), OPcache 256 Mo (`.user.ini`), cache Grav + Twig + navigateur 1 an, gzip/Brotli, pipeline CSS/JS minifié + SRI, `content-visibility`, preload assets critiques |
| 🔒 **Sécurité renforcée** | HSTS, CSP, X-Frame-Options, X-XSS-Protection, nosniff, Permissions-Policy, sessions sécurisées, scripts d'installation bloqués après usage |
| ☁️ **CDN-ready** | Guide Cloudflare gratuit inclus (`INSTALL-CDN.fr.md`) |
| 📱 **PWA-lite** | `manifest.webmanifest` — site installable sur mobile |

---

## 📦 Installation rapide (cPanel, sans SSH)

```bash
# 1. Télécharger ce dépôt en ZIP, l'uploader dans public_html/ via cPanel File Manager
# 2. Extraire le ZIP
# 3. Ouvrir dans le navigateur :
https://votresite.fr/set-domain.php?domaine=www.votresite.fr   # ← configure le vrai domaine
https://votresite.fr/install.php?install=1                       # ← installe les dépendances
# 4. Supprimer install.php et set-domain.php (clic droit → Delete)
# 5. Uploader le plugin admin (ZIP depuis getgrav.org/plugins) dans user/plugins/
# 6. Aller sur https://votresite.fr/admin → créer le compte administrateur
```

📖 **Guide détaillé** : [INSTALL-CPANEL.fr.md](INSTALL-CPANEL.fr.md)

---

## 🗂️ Structure du projet

```
├── index.php                  ← point d'entrée Grav
├── install.php                ← installateur web one-shot (cPanel)
├── set-domain.php             ← configure le domaine (one-shot)
├── .htaccess                  ← sécurité + perf (HSTS, CSP, cache, compression)
├── .user.ini                  ← config PHP cPanel (OPcache 256Mo, memory 256M)
├── robots.txt                 ← autorise 15+ agents IA + sitemap
├── sitemap.xml                ← plan du site avec hreflang
├── llms.txt                   ← guide pour LLM/agents IA
├── manifest.webmanifest       ← PWA-lite
├── INSTALL-CPANEL.fr.md       ← guide installation cPanel
├── INSTALL-CDN.fr.md          ← guide CDN Cloudflare gratuit
├── system/                    ← cœur Grav 2.0 (PHP 8.3+, Symfony 7, Twig 3)
├── user/
│   ├── config/
│   │   ├── system.yaml        ← config système (FR, cache, perfs, IA)
│   │   └── site.yaml          ← métadonnées site (SEO, réseaux sociaux)
│   ├── languages/fr.yaml     ← traductions utilisateur (100+ clés admin)
│   ├── pages/                 ← contenu Markdown
│   │   ├── 01.home/           ← accueil (template: home)
│   │   ├── 02.typographie/    ← démo typographie
│   │   ├── 03.blog/           ← blog + articles
│   │   ├── 04.contact/        ← contact
│   │   ├── 05.mentions-legales/
│   │   └── 06.confidentialite/ ← RGPD
│   ├── plugins/               ← plugins (voir README.fr.md)
│   └── themes/grav-fr/       ← thème français (132 Ko)
│       ├── css/theme.css      ← design system complet
│       ├── js/theme.js        ← interactions (dark mode, scroll, menu)
│       ├── images/            ← logo.svg, og-default.svg, hero-bg.svg
│       └── templates/         ← base, home, blog, item, default, modular
└── bin/composer.phar          ← pour install.php (embarqué)
```

---

## 🎨 Thème `grav-fr`

Design system CSS vanilla surpassant visuellement les page builders :

- **Design tokens** : couleurs, espacements, typographie, ombres, transitions
- **Dark mode** : auto (`prefers-color-scheme`) + toggle manuel (localStorage)
- **Composants** : hero, cards, badges, alertes GitHub-style, tableaux, formulaires, blog cards
- **Animations** : Intersection Observer, `prefers-reduced-motion` respecté
- **Accessibilité** : skip-link, aria, focus-visible, contrastes WCAG
- **Core Web Vitals** : `content-visibility`, `font-display: swap`, preload, lazy loading

📖 Voir [user/themes/grav-fr/README.md](user/themes/grav-fr/README.md)

---

## 🤖 Optimisation IA (unique à Grav 2.0)

| Fichier/Mécanisme | Rôle |
|---|---|
| `llms.txt` | Guide standard pour LLM à la racine du site |
| `*.md` sur chaque page | Contenu Markdown pur pour agents IA (`/blog/article.md`) |
| `Accept: text/markdown` | Négociation de contenu pour clients IA |
| `X-Markdown-Tokens` | Header avec estimation de tokens |
| `robots.txt` | 15+ agents IA autorisés (GPTBot, ClaudeBot, PerplexityBot, CCBot, Google-Extended...) |
| JSON-LD Schema.org | Données structurées pour moteurs et IA |

---

## ⚙️ Configuration clé (`user/config/system.yaml`)

```yaml
languages:
  supported: [fr]
  default_lang: fr
pages:
  theme: grav-fr
  lazy_index: true              # index SQLite par page (gros sites)
  markdown_output:              # contenu .md pour agents IA
    enabled: true
cache:
  enabled: true
  gzip: true
assets:
  css_pipeline: true            # minify + SRI + timestamp
  js_pipeline: true
images:
  seofriendly: true
  cls: { auto_sizes: true }     # anti-CLS (Core Web Vitals)
```

---

## 📚 Guides disponibles

| Fichier | Contenu |
|---|---|
| [INSTALL-CPANEL.fr.md](INSTALL-CPANEL.fr.md) | Installation pas à pas sur cPanel (upload-only) |
| [INSTALL-CDN.fr.md](INSTALL-CDN.fr.md) | CDN Cloudflare gratuit (DNS, SSL, cache, optimisations) |
| [user/plugins/README.fr.md](user/plugins/README.fr.md) | Plugins recommandés et procédure d'upload |
| [user/themes/grav-fr/README.md](user/themes/grav-fr/README.md) | Documentation du thème grav-fr |

---

## 🔧 Prérequis

- **PHP 8.3+** avec extensions : `json`, `ctype`, `session`, `openssl`, `curl`, `zip`, `dom`, `libxml`, `gd`, `fileinfo`, `mbstring`
- **OPcache** activé (configuré via `.user.ini` sur cPanel)
- Recommandées : `intl`, `exif`, `simplexml`, `pdo_sqlite`

---

## 📜 Licence

MIT — voir [LICENSE.txt](LICENSE.txt). Basé sur [Grav CMS](https://getgrav.org) © Trilby Media, LLC.
