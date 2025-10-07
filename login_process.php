<?php
// load DB from project root
require_once __DIR__ . "/db.php";

// Configure secure session cookie parameters before starting the session
$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'); // true if site uses HTTPS
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    // omit explicit domain to avoid issues on localhost or when a port is present in HTTP_HOST
    'secure' => $secure,
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();

$email = trim($_POST['email'] ?? '');
$email = strtolower($email);
$password = $_POST['password'] ?? '';

// initialize attempt tracking
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['last_attempt_time'] = null;
}

// lockout logic: if attempts >=5 and last_attempt_time within 5 minutes -> block
if ($_SESSION['login_attempts'] >= 5 && isset($_SESSION['last_attempt_time'])) {
    $since = time() - $_SESSION['last_attempt_time'];
    if ($since < 300) { // 5 minutes = 300 seconds
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'locked' => true, 'remaining' => 300 - $since]);
        exit();
    } else {
        // reset after cooldown
        $_SESSION['login_attempts'] = 0;
        $_SESSION['last_attempt_time'] = null;
    }
}

if (!$email || !$password) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'missing']);
    exit();
}

try {
    $stmt = $pdo->prepare("SELECT id, name, password FROM accounts WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        // increment attempts
        $_SESSION['login_attempts']++;
        $_SESSION['last_attempt_time'] = time();
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'invalid', 'attempts' => $_SESSION['login_attempts']]);
        exit();
    }

    // prevent session fixation and establish new session id
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    // reset attempts on successful login
    $_SESSION['login_attempts'] = 0;
    $_SESSION['last_attempt_time'] = null;

    header('Content-Type: application/json');
    echo json_encode(['success' => true]);
    exit();

} catch (PDOException $e) {
    // Debug only (remove in production)
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'db', 'message' => $e->getMessage()]);
    exit();
}
