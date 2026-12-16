# 🚀 Installer Grav sur cPanel (hébergement mutualisé, sans SSH)

Ce guide explique comment déployer Grav sur un hébergement cPanel **juste en uploadant des fichiers**, sans ligne de commande.

---

## 1. Prérequis côté cPanel

| Élément | Détail |
|---|---|
| **PHP** | 8.3 ou supérieur — *cPanel → Select PHP Version → choisir 8.3+* |
| **OPcache** | Cocher dans *Select PHP Version → Options* (accélère PHP ×3) |
| **Extensions PHP** | `json`, `ctype`, `session`, `openssl`, `curl`, `zip`, `dom`, `libxml`, `gd`, `fileinfo`, `mbstring` |
| **Extensions recommandées** | `intl`, `exif`, `simplexml`, `pdo_sqlite` |
| **.user.ini** | Le fichier `.user.ini` à la racine est lu automatiquement par cPanel : OPcache 256 Mo, memory_limit 256M, sécurité renforcée |
| **Permissions** | Dossiers en `775` (auto-gérés par `install.php`) |

> 💡 La plupart des hébergeurs cPanel ont PHP 8.3 disponible. Si ce n'est pas le cas, contactez votre hébergeur.

---

## 2. Télécharger Grav

Téléchargez le **package ZIP officiel** depuis [getgrav.org/downloads](https://getgrav.org/downloads) (choisissez la version « Grav Core + Admin Plugin » pour avoir l'interface d'administration incluse).

> Si vous partez du dépôt Git : uploadez tous les fichiers **sauf** le dossier `vendor/` s'il est absent — le script `install.php` s'en chargera.

---

## 3. Uploader les fichiers

1. Dans cPanel, ouvrez **File Manager**
2. Allez dans `public_html/` (ou un sous-dossier comme `public_html/monsite/`)
3. Cliquez sur **Upload** et sélectionnez le ZIP de Grav
4. Une fois uploadé, faites **clic droit → Extract** sur le ZIP
5. Si le contenu est dans un sous-dossier (ex: `grav/`), déplacez tous les fichiers à la racine de `public_html/`

---

## 4. Donner les droits d'écriture aux dossiers

Dans **File Manager**, pour chacun de ces dossiers, faites **clic droit → Change Permissions** et mettez **775** :

```
cache/
logs/
assets/
images/
backup/
tmp/
user/accounts/
user/data/
user/pages/
user/config/
```

---

## 5. Configurer votre domaine (étape importante)

Avant de lancer l'installation, dites au site quel est votre vrai domaine :

1. Ouvrez `https://votresite.fr/set-domain.php?domaine=www.votredomaine.fr`
2. Le script met à jour automatiquement `robots.txt`, `sitemap.xml` et la config
3. **Supprimez `set-domain.php`** (clic droit → Delete)

> Sans cette étape, les URLs canoniques, le sitemap et les métadonnées OG contiendront `monsite.fr` (domaine par défaut).

---

## 6. Lancer l'installation web

1. Ouvrez votre navigateur à l'adresse : `https://votresite.fr/install.php`
2. Le script vérifie automatiquement votre configuration PHP, crée les dossiers manquants, ajuste les permissions
3. Cliquez sur **« Installer les dépendances maintenant »** — cela exécute `composer install` via le phar embarqué, sans SSH
4. Une fois terminé, cliquez sur **« Accéder au site »**

---

## 7. Sécuriser l'installation

⚠️ **Supprimez ces fichiers** via File Manager (clic droit → Delete) :
- `install.php`
- `set-domain.php`

---

## 8. Installer le plugin Admin (interface de gestion)

1. Téléchargez `grav-plugin-admin.zip` sur [getgrav.org/plugins/admin](https://getgrav.org/plugins/admin)
2. cPanel → File Manager → `user/plugins/` → Upload → Extract
3. Allez sur `https://votresite.fr/admin` → créez votre compte administrateur

Voir [user/plugins/README.fr.md](user/plugins/README.fr.md) pour la liste complète des plugins recommandés.

---

## 9. Activer le CDN Cloudflare (gratuit, optionnel mais recommandé)

Suivez le guide [INSTALL-CDN.fr.md](INSTALL-CDN.fr.md) : 5 minutes de configuration pour un site servi depuis 300+ serveurs mondiaux.

---

## 🔧 Dépannage

| Problème | Solution |
|---|---|
| Erreur 500 | Vérifiez la version PHP dans cPanel (8.3+) et les extensions cochées |
| Page blanche | Consultez `logs/` dans File Manager, ou activez `errors.display: 1` temporairement dans `user/config/system.yaml` |
| « vendor/autoload.php not found » | Relancez `install.php` — le dossier `vendor/` n'a pas été créé |
| Permissions refusées | Passez les dossiers listés à l'étape 4 en `775` |
| URL avec `/index.php/` | Décommentez `RewriteBase /` dans `.htaccess` si Grav est dans un sous-dossier |

---

## 📁 Structure après installation

```
public_html/
├── index.php          ← point d'entrée
├── install.php        ← à SUPPRIMER après installation
├── .htaccess          ← règles Apache (ne pas modifier)
├── vendor/            ← créé automatiquement par install.php
├── system/            ← cœur de Grav
├── user/              ← votre contenu (pages, config, thèmes, plugins)
│   ├── pages/         ← vos pages Markdown
│   ├── config/        ← configuration du site
│   ├── plugins/       ← plugins installés
│   └── themes/        ← thèmes installés
├── cache/  logs/  tmp/  ← générés automatiquement
└── ...
```
