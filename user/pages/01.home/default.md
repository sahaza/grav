---
title: Accueil
menu: Accueil
template: home
body_classes: title-center title-h1h2
metadata:
  description: 'Bienvenue sur Mon Site Grav — un site rapide, sécurisé et 100% français propulsé par le CMS flat-file Grav 2.0.'
  keywords: 'grav, cms flat-file, site français, cms sans base de données, php 8.3'
  robots: 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'
  og:title: 'Mon Site Grav — CMS flat-file rapide en français'
  og:description: 'Découvrez Grav 2.0 : un CMS moderne sans base de données, rapide et sécurisé.'
  twitter:card: 'summary_large_image'
  twitter:title: 'Mon Site Grav — CMS flat-file rapide en français'
  twitter:description: 'Découvrez Grav 2.0 : un CMS moderne sans base de données.'
seo:
  type: website
  canonical: 'https://monsite.fr/accueil'
---

# Bienvenue sur Grav 2.0 !
## Installation réussie...

Félicitations ! Vous avez installé le **package de base Grav 2.0** qui fournit une **page simple** et le nouveau thème par défaut **Quark 2** pour bien démarrer — construit sur [Blades CSS](https://blades.ninja/) (le successeur activement maintenu de Pico CSS), Font Awesome 7, et un système typographique raffiné avec apparence claire/sombre/auto.

> [!WARNING]
> Si vous voyez une **erreur 404** en cliquant sur `Typographie` dans le menu, veuillez consulter le [guide de dépannage](http://learn.getgrav.org/troubleshooting/page-not-found).

### Tout savoir sur Grav

* Découvrez **Grav** sur notre site dédié [Learn Grav](https://learn.getgrav.org).
* Téléchargez des **plugins**, des **thèmes** et des packages **skeleton** depuis la page [Téléchargements de Grav](https://getgrav.org/downloads).
* Suivez le [Blog de développement Grav](https://getgrav.org/blog) pour rester informé des dernières nouveautés.
* Consultez le code source sur [GitHub](https://github.com/getgrav/grav) et signalez des problèmes ou proposez des pull requests.

> [!TIP]
> Si vous souhaitez une installation de base **plus complète**, découvrez les [**packages Skeleton** disponibles dans les téléchargements](https://getgrav.org/downloads) — plusieurs ont déjà été mis à jour pour Grav 2.0.

### Modifier cette page

Pour modifier cette page, rendez-vous dans le dossier où vous avez installé **Grav**, puis naviguez jusqu'au dossier `user/pages/01.home`. Ouvrez `default.md` dans [l'éditeur de votre choix](https://learn.getgrav.org/basics/requirements). Vous y trouverez le contenu de cette page rédigé en [Markdown](https://learn.getgrav.org/content/markdown).

### Créer une nouvelle page

Créer une nouvelle page est simple avec **Grav**. Suivez ces étapes :

1. Rendez-vous dans votre dossier de pages — `user/pages/` — et créez un nouveau dossier. Dans cet exemple, nous utiliserons l'[ordonnancement explicite par défaut](https://learn.getgrav.org/content/content-pages) et appellerons le dossier `03.ma-page`.
2. Lancez votre éditeur de texte et collez le contenu d'exemple suivant :

        ---
        title: Ma Nouvelle Page
        ---
        # Ma Nouvelle Page !

        Voici le corps de **ma nouvelle page** où je peux facilement utiliser la syntaxe _Markdown_.

3. Enregistrez ce fichier dans `user/pages/03.ma-page/` sous le nom `default.md`. Cela indique à **Grav** de rendre la page avec le template **default** du thème Quark 2.
4. Rechargez votre navigateur pour voir votre nouvelle page apparaître dans le menu.

> [!NOTE]
> La page apparaîtra automatiquement dans le menu après l'élément **Typographie**. Si vous voulez une étiquette différente, ajoutez `menu: Ma Page` entre les tirets dans le front matter — c'est le bloc d'en-tête YAML où toutes les options de la page sont configurées.

### Nouveautés de Grav 2.0

Grav 2.0 est la plus grande version de l'histoire du projet — un cœur modernisé, une administration reconstruite, un nouveau thème par défaut et une pile de dépendances mise à jour.

* **PHP 8.3+** requis, avec un cœur modernisé et des internes typés partout.
* Pile **Symfony 7 + Twig 3**, apportant les dernières améliorations du framework et un support à long terme.
* **Quark 2** comme thème par défaut — [Blades CSS](https://blades.ninja/), Font Awesome 7, mode auto/clair/sombre persisté via `localStorage`, polices Cal Sans + Inter hébergées localement.
* **Admin 2.0** — une interface SPA entièrement alimentée par API, nettement plus rapide, plus réactive et découplée des rendus de pages.
* **API REST publique** — les mêmes points d'accès qui alimentent Admin 2.0 sont disponibles pour vos propres outils et intégrations.
* **Alertes Markdown GitHub** — syntaxe familière `> [!NOTE]` / `[!TIP]` / `[!IMPORTANT]` / `[!WARNING]` / `[!CAUTION]`.
* **Mise en cache et pipeline d'assets raffinés** — invalidation plus propre, démarrages à froid plus rapides.
* **Sécurité renforcée par défaut** — en-têtes CSP resserrés, gestion moderne des sessions.
* **Meilleure ergonomie développeur** — typages plus stricts, signatures d'événements plus claires.

> [!IMPORTANT]
> La mise à niveau depuis Grav 1.x nécessite une migration. Suivez le guide étape par étape sur [getgrav.org/migrate-to-2](https://getgrav.org/migrate-to-2).
