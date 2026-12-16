<?php
/**
 * Grav — Configurer le nom de domaine (one-shot, via navigateur)
 *
 * Utilisation : https://votresite.fr/set-domain.php?domaine=www.monvrai-domaine.fr
 * Puis SUPPRIMEZ ce fichier.
 *
 * Met à jour automatiquement : robots.txt, sitemap.xml, llms.txt,
 * user/config/site.yaml (base_url, canonical, OG, Schema.org).
 */

declare(strict_types=1);

\define('GRAV_ROOT', __DIR__);

header('Content-Type: text/html; charset=utf-8');

function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

$domaine = isset($_GET['domaine']) ? trim($_GET['domaine']) : '';
// Nettoyer le domaine : enlever protocole et slash final
$domaine = preg_replace('#^https?://#', '', $domaine);
$domaine = rtrim($domaine, '/');

if (empty($domaine) || !preg_match('/^[a-z0-9.-]+\.[a-z]{2,}$/i', $domaine)) {
    echo '<h2>Configurer le domaine</h2>';
    echo '<form method="get">';
    echo '<label>Domaine (ex: www.monsite.fr) : <input type="text" name="domaine" placeholder="www.monsite.fr" required style="padding:8px;width:300px"></label>';
    echo '<button type="submit" style="padding:8px 16px">Appliquer</button>';
    echo '</form>';
    echo '<p style="color:#666">Ce script met à jour robots.txt, sitemap.xml, llms.txt et la config du site. Supprimez-le après usage.</p>';
    exit;
}

$baseUrl = 'https://' . $domaine;
$updated = [];

// ── robots.txt ──────────────────────────────────────────────
$robots = file_get_contents(GRAV_ROOT . '/robots.txt');
$robots = preg_replace('#Sitemap: .*#', 'Sitemap: ' . $baseUrl . '/sitemap.xml', $robots);
file_put_contents(GRAV_ROOT . '/robots.txt', $robots);
$updated[] = 'robots.txt';

// ── sitemap.xml ───────────────────────────────────────────
$sitemap = file_get_contents(GRAV_ROOT . '/sitemap.xml');
$sitemap = str_replace('https://monsite.fr', $baseUrl, $sitemap);
file_put_contents(GRAV_ROOT . '/sitemap.xml', $sitemap);
$updated[] = 'sitemap.xml';

// ── llms.txt ──────────────────────────────────────────────
$llms = @file_get_contents(GRAV_ROOT . '/llms.txt');
if ($llms !== false) {
    // llms.txt n'a pas d'URL absolue, rien à changer
    $updated[] = 'llms.txt (vérifié)';
}

// ── user/config/site.yaml ─────────────────────────────────
$siteYaml = file_get_contents(GRAV_ROOT . '/user/config/site.yaml');
$siteYaml = preg_replace("#canonical: .*#", "canonical: '" . $baseUrl . "/accueil'", $siteYaml);
$siteYaml = preg_replace("#url: 'https://monsite.fr'#", "url: '" . $baseUrl . "'", $siteYaml);
$siteYaml = preg_replace("#logo: 'https://monsite.fr[^']*'#", "logo: '" . $baseUrl . "/user/themes/grav-fr/images/logo.svg'", $siteYaml);
file_put_contents(GRAV_ROOT . '/user/config/site.yaml', $siteYaml);
$updated[] = 'user/config/site.yaml';

// ── user/config/system.yaml (custom_base_url) ────────────
$sysYaml = file_get_contents(GRAV_ROOT . '/user/config/system.yaml');
if (strpos($sysYaml, 'custom_base_url:') === false) {
    $sysYaml = "custom_base_url: '" . $baseUrl . "'\n" . $sysYaml;
} else {
    $sysYaml = preg_replace("#custom_base_url: .*#", "custom_base_url: '" . $baseUrl . "'", $sysYaml);
}
file_put_contents(GRAV_ROOT . '/user/config/system.yaml', $sysYaml);
$updated[] = 'user/config/system.yaml (custom_base_url)';

echo '<h2 style="color:#0a0">✅ Domaine configuré : ' . h($domaine) . '</h2>';
echo '<p>Base URL : <code>' . h($baseUrl) . '</code></p>';
echo '<ul>';
foreach ($updated as $f) { echo '<li>' . h($f) . '</li>'; }
echo '</ul>';
echo '<p><strong>⚠️ Supprimez ce fichier <code>set-domain.php</code> maintenant.</strong></p>';
echo '<p><a href="/">→ Voir le site</a></p>';
