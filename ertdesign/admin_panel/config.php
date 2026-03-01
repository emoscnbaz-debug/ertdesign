<?php
// Central config for ertdesign site
session_start();

// Database connection (adjust credentials if needed)

// first see if a Render-like environment variable is present
$dbUrl = getenv('DATABASE_URL');
if ($dbUrl) {
    // Parse postgres connection URL: postgres://user:password@host:port/dbname
    $connParts = parse_url($dbUrl);
    $host   = $connParts['host'] ?? '';
    $port   = $connParts['port'] ?? '';
    $user   = $connParts['user'] ?? '';
    $pass   = $connParts['pass'] ?? '';
    $dbname = ltrim($connParts['path'] ?? '', '/');

    try {
        // Render standard expects PostgreSQL
        $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
        $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        // uncomment for debugging: echo "Postgres connection successful!";
    } catch (PDOException $e) {
        die("Bağlantı hatası: " . $e->getMessage());
    }
} else {
    // fallback to local MySQL as before
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=kurumsal_site;charset=utf8", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // If DB is not available, we still allow the site to load (but log the error)
        error_log('DB connection error: ' . $e->getMessage());
        $pdo = null;
    }
}

// Get a setting from `ayarlar` table safely
function ayarGetir($anahtar) {
    global $pdo;
    if (!$pdo) return null;
    $sorgu = $pdo->prepare("SELECT ayar_deger FROM ayarlar WHERE ayar_anahtar = ? LIMIT 1");
    $sorgu->execute([$anahtar]);
    $sonuc = $sorgu->fetch();
    return $sonuc ? $sonuc['ayar_deger'] : null;
}


// -- admin authentication helpers ------------------------------------------------

/**
 * Attempt to log an administrator in. Returns true on success.
 *
 * Relies on a database table named `admins` with columns
 *   id (INT PK auto_increment), username (VARCHAR unique), password (VARCHAR hashed)
 *
 * Passwords should be stored using password_hash().
 */
function adminGirisYap($username, $password) {
    global $pdo;
    if (!$pdo) return false;
    $stmt = $pdo->prepare('SELECT id,sifre FROM adminler WHERE kullanici_adi = ? LIMIT 1');
    $stmt->execute([$username]);
    $row = $stmt->fetch();
    if ($row) {
        // Check both hashed passwords and plain text (for compatibility)
        $isValid = password_verify($password, $row['sifre']) || $password === $row['sifre'];
        if ($isValid) {
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_username'] = $username;
            return true;
        }
    }
    return false;
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

/**
 * Redirects to login page if the user is not authenticated.
 */
function adminKoruma() {
    if (!isAdminLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// -------------------------------------------------------------------------------

?>
