# 🌐 CDN Cloudflare (gratuit) devant Grav

Cloudflare met votre site en cache sur ses 300+ serveurs mondiaux → latence < 50ms partout dans le monde.

## Configuration (5 minutes)

### 1. Créer un compte Cloudflare
- Allez sur [cloudflare.com](https://dash.cloudflare.com/sign-up) → compte gratuit
- Ajoutez votre domaine → choisissez le plan **Free**

### 2. Changer les DNS chez votre registrar
- Cloudflare vous donne 2 nameservers (ex: `ns1.cloudflare.com`, `ns2.cloudflare.com`)
- Chez votre registrar (OVH, Gandi, Namecheap...), remplacez les DNS actuels par ceux de Cloudflare
- Propagation : 5 min à 24h

### 3. Activer le HTTPS (obligatoire pour HSTS)
- Cloudflare → SSL/TLS → **Full (strict)**
- Edge Certificates → **Always Use HTTPS** : ON

### 4. Règles de cache optimales pour Grav
Cloudflare → Caching → Configuration :

| Réglage | Valeur |
|---|---|
| Browser Cache TTL | 1 year (Grav gère déjà via .htaccess) |
| Always Online | ON |

Cloudflare → Rules → Page Rules (3 règles gratuites) :

```
1. *monsite.fr/wp-admin*  → Cache Level: Bypass (si admin installé)
2. *monsite.fr/admin*     → Cache Level: Bypass
3. *monsite.fr/*.md       → Cache Level: Standard (contenu IA)
```

### 5. Optimisations Cloudflare
Cloudflare → Speed → Optimization :

| Option | Activer |
|---|---|
| Auto Minify (JS, CSS, HTML) | ✅ (Grav minifie déjà, double minif = OK) |
| Brotli | ✅ (meilleure compression que gzip) |
| Polish (images) | Lossless (gratuit) |
| Mirage (mobile images) | ✅ |
| Rocket Loader | ❌ (peut casser le JS du thème) |

### 6. Vérifier que ça marche
- [securityheaders.com](https://securityheaders.com) → note A+ visée
- [pagespeed.web.dev](https://pagespeed.web.dev) → score 90+ attendu
- `curl -I https://monsite.fr` → chercher `cf-cache-status: HIT` et `server: cloudflare`

## ⚠️ Important avec Grav

- **Ne PAS** mettre en cache les pages `/admin` (règle Page Rule ci-dessus)
- Le cache Grav interne (`user/config/system.yaml`) reste actif — Cloudflare met en cache le HTML servi, Grav sert depuis son cache
- Après une modification de contenu, purger le cache Cloudflare : Caching → Purge Everything

## Alternative : CDN sans changer de DNS

Si vous ne voulez pas changer vos DNS, utilisez **Cloudflare APO** (5$/mois) ou un hébergeur avec CDN intégré (o2switch, Infomaniak...).
