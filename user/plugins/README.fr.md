# Plugins recommandés pour cPanel (upload-only)

Téléchargez chaque plugin depuis [getgrav.org/plugins](https://getgrav.org/plugins) (format ZIP), puis uploadez le ZIP dans ce dossier `user/plugins/` via cPanel File Manager, clic droit → Extract.

## Plugins essentiels

| Plugin | ZIP à télécharger | Utilité |
|---|---|---|
| **admin** | `grav-plugin-admin.zip` | Interface d'administration web (`/admin`) — indispensable |
| **form** | `grav-plugin-form.zip` | Formulaires de contact |
| **sitemap** | `grav-plugin-sitemap.zip` | Sitemap XML dynamique (remplace le statique) |
| **feed** | `grav-plugin-feed.zip` | Flux RSS/Atom du blog |
| **pagination** | `grav-plugin-pagination.zip` | Pagination des articles |
| **github-markdown-alerts** | `grav-plugin-github-markdown-alerts.zip` | Alertes `> [!NOTE]` etc. |

## Installation pas à pas (cPanel)

1. Allez sur [getgrav.org/plugins](https://getgrav.org/plugins)
2. Cliquez sur le plugin voulu → bouton **Download ZIP**
3. Dans cPanel → File Manager → `public_html/user/plugins/`
4. Upload → clic droit sur le ZIP → **Extract**
5. Le dossier du plugin apparaît (ex: `admin/`)
6. Rafraîchissez votre site, allez sur `/admin` pour créer votre compte

## Sans téléchargement (ligne de commande)

Si vous avez un accès SSH :
```bash
bin/gpm install admin form sitemap feed pagination
```
