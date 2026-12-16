<?php
/**
 * Grav - Installation web pour cPanel (upload-only, sans SSH)
 *
 * Utilisation :
 *   1. Uploadez tous les fichiers de Grav dans public_html (ou un sous-dossier)
 *   2. Rendez ce fichier accessible : https://votresite.fr/install.php
 *   3. Suivez les étapes affichées
 *   4. Supprimez install.php une fois terminé
 *
 * Prérequis côté hébergement :
 *   - PHP 8.3 ou supérieur (sélectionnable dans cPanel > Select PHP Version)
 *   - Extensions : json, ctype, session, openssl, curl, zip, dom, libxml, gd, fileinfo, mbstring
 */

declare(strict_types=1);

\define('GRAV_ROOT', __DIR__);
\define('GRAV_CLI', false);

header('Content-Type: text/html; charset=utf-8');

function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function check(string $label, bool $ok, string $detail = ''): void {
    $color = $ok ? '#0a0' : '#c00';
    $icon  = $ok ? '✓' : '✗';
    echo "<li style='color:$color'>$icon <strong>" . h($label) . "</strong>" . ($detail ? " — " . h($detail) : '') . "</li>\n";
}

$errors = [];

// ── 1. Vérification PHP ──────────────────────────────────────────────
$phpOk = PHP_VERSION_ID >= 80300;
check('PHP 8.3+', $phpOk, 'Version détectée : ' . PHP_VERSION);
if (!$phpOk) { $errors[] = 'PHP 8.3+ requis'; }

// ── 2. Extensions requises ──────────────────────────────────────────
$requiredExt = ['json', 'ctype', 'session', 'openssl', 'curl', 'zip', 'dom', 'libxml', 'gd', 'fileinfo', 'mbstring'];
$recommendedExt = ['intl', 'exif', 'simplexml', 'apcu', 'pdo_sqlite'];

echo "<h3>Extensions requises</h3><ul>\n";
foreach ($requiredExt as $ext) {
    $ok = extension_loaded($ext);
    check($ext, $ok);
    if (!$ok) { $errors[] = "Extension manquante : $ext"; }
}
echo "</ul>\n";

echo "<h3>Extensions recommandées</h3><ul>\n";
foreach ($recommendedExt as $ext) {
    check($ext, extension_loaded($ext), extension_loaded($ext) ? '' : '(optionnelle)');
}
echo "</ul>\n";

// ── 3. Dossiers accessibles en écriture (auto-création + chmod) ────────
$writableDirs = ['cache', 'logs', 'assets', 'images', 'backup', 'tmp', 'user/accounts', 'user/data', 'user/pages', 'user/config'];

// Auto-créer les dossiers manquants
foreach ($writableDirs as $dir) {
    $path = GRAV_ROOT . '/' . $dir;
    if (!is_dir($path)) {
        @mkdir($path, 0775, true);
    }
}

echo "<h3>Dossiers en écriture (auto-créés si absents, chmod 775)</h3><ul>\n";
foreach ($writableDirs as $dir) {
    $path = GRAV_ROOT . '/' . $dir;
    $exists = is_dir($path);
    $writable = $exists && is_writable($path);
    if ($exists && !$writable) { @chmod($path, 0775); $writable = is_writable($path); }
    check($dir, $writable, !$exists ? 'création échouée' : ($writable ? 'OK' : 'non writable — chmod 775 manuellement'));
    if (!$writable) { $errors[] = "Dossier non writable : $dir"; }
}
echo "</ul>\n";

// ── 3b. OPcache ──────────────────────────────────────────────────────
echo "<h3>OPcache (accélération PHP)</h3><ul>\n";
$opcacheOn = function_exists('opcache_get_status') && @opcache_get_status(false) !== false;
check('OPcache', $opcacheOn, $opcacheOn ? 'activé' : 'désactivé — voir .user.ini / cPanel > Select PHP Version > OPcache');
echo "</ul>\n";

// ── 4. Installation des dépendances (vendor/) ────────────────────────
$vendorOk = is_dir(GRAV_ROOT . '/vendor') && file_exists(GRAV_ROOT . '/vendor/autoload.php');

if ($vendorOk) {
    echo "<h2 style='color:#0a0'>🎉 Grav est déjà installé.</h2>\n";
    echo "<p>Les dépendances <code>vendor/</code> sont présentes. Pour des raisons de sécurité, <strong>supprimez ce fichier <code>install.php</code></strong> via le gestionnaire de fichiers de cPanel.</p>\n";
    echo "<p><a href='/' style='display:inline-block;padding:10px 20px;background:#06c;color:#fff;text-decoration:none;border-radius:4px'>→ Accéder au site</a></p>\n";
    exit;
} elseif (isset($_GET['install']) && $_GET['install'] === '1') {
    // Lancer composer install via le phar embarqué
    $phar = GRAV_ROOT . '/bin/composer.phar';
    if (!file_exists($phar)) {
        $errors[] = 'bin/composer.phar introuvable';
    } else {
        echo "<h3>Installation des dépendances en cours...</h3>\n";
        echo "<pre style='background:#f4f4f4;padding:1em;overflow:auto;max-height:300px'>\n";
        flush();
        $cmd = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($phar)
             . ' install --working-dir=' . escapeshellarg(GRAV_ROOT)
             . ' --no-dev --no-interaction --prefer-dist --optimize-autoloader 2>&1';
        passthru($cmd, $code);
        echo "</pre>\n";
        if ($code === 0 && file_exists(GRAV_ROOT . '/vendor/autoload.php')) {
            echo "<p style='color:#0a0'>✓ Dépendances installées avec succès.</p>\n";
            $vendorOk = true;
        } else {
            $errors[] = "Échec de composer install (code $code)";
            echo "<p style='color:#c00'>✗ Échec de l'installation des dépendances.</p>\n";
        }
    }
} else {
    echo "<p>Les dépendances <code>vendor/</code> ne sont pas encore installées.</p>\n";
    if (!$errors) {
        echo "<p><a href='?install=1' style='display:inline-block;padding:10px 20px;background:#0a0;color:#fff;text-decoration:none;border-radius:4px'>▶ Installer les dépendances maintenant</a></p>\n";
        echo "<p style='color:#666;font-size:0.9em'>Cela exécute <code>composer install --no-dev</code> via le phar embarqué dans <code>bin/composer.phar</code>. Aucun accès SSH requis.</p>\n";
    }
}

// ── 5. Résumé ─────────────────────────────────────────────────────────
echo "<hr>\n";
if (empty($errors) && $vendorOk) {
    echo "<h2 style='color:#0a0'>🎉 Installation prête !</h2>\n";
    echo "<p>Votre site Grav est opérationnel. <strong>Supprimez ce fichier <code>install.php</code></strong> pour des raisons de sécurité, puis accédez à votre site :</p>\n";
    echo "<p><a href='/' style='display:inline-block;padding:10px 20px;background:#06c;color:#fff;text-decoration:none;border-radius:4px'>→ Accéder au site</a></p>\n";
    echo "<p style='color:#666;font-size:0.9em'>Pour installer le plugin Admin (interface d'administration) : uploadez le dossier du plugin dans <code>user/plugins/admin/</code>, ou utilisez le GPM depuis l'admin.</p>\n";
} else {
    echo "<h2 style='color:#c00'>⚠ Problèmes détectés</h2><ul>\n";
    foreach ($errors as $e) { echo "<li>" . h($e) . "</li>\n"; }
    echo "</ul>\n";
    echo "<p>Depuis cPanel : <strong>Select PHP Version</strong> → choisissez PHP 8.3+ et cochez les extensions manquantes. <strong>File Manager</strong> → clic droit sur les dossiers → <em>Change Permissions</em> → 775.</p>\n";
}
