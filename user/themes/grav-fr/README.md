# Thème Grav FR

Thème français moderne pour Grav CMS 2.0, avec design system complet et optimisation SEO/IA.

## Caractéristiques

- **Design system CSS vanilla** (aucune dépendance externe)
- **Dark mode** automatique + toggle manuel (persisté en localStorage)
- **Animations au scroll** via Intersection Observer
- **SEO complet** : canonical, OG, Twitter Cards, JSON-LD Schema.org
- **Optimisé IA** : lien Markdown `.md` dans chaque page
- **Performance** : content-visibility, font-display swap, preload assets
- **Accessibilité** : skip-link, aria, focus-visible, WCAG

## Templates disponibles

| Template | Usage |
|---|---|
| `home` | Page d'accueil avec hero, CTA, cards, derniers articles |
| `blog` | Liste d'articles en grille |
| `item` | Article individuel avec navigation prev/next |
| `default` | Page standard |
| `modular` | Page modulaire (sections) |

## Configuration

Personnalisable via `grav-fr.yaml` (admin) ou `user/config/themes.yaml` :

```yaml
accent_color: '#6366f1'
dark_mode: true
animations: true
```

## Structure

```
grav-fr/
├── css/theme.css          ← design system
├── js/theme.js            ← interactions
├── templates/
│   ├── base.html.twig     ← layout principal
│   ├── home.html.twig
│   ├── blog.html.twig
│   ├── item.html.twig
│   ├── default.html.twig
│   ├── modular.html.twig
│   └── partials/
│       ├── seo-head.html.twig  ← SEO + JSON-LD
│       ├── navigation.html.twig
│       └── footer.html.twig
└── grav-fr.yaml           ← config admin
```
