<?php
// DEV-only helper: check if a user exists and whether a provided password matches.
// Usage (dev): open in browser with ?email=you@example.com&password=yourpass or POST the same fields.

header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

$email = isset($_REQUEST['email']) ? trim($_REQUEST['email']) : '';
$password = isset($_REQUEST['password']) ? $_REQUEST['password'] : '';

if ($email === '') {
    echo json_encode(['ok' => false, 'error' => 'missing_email']);
    exit;
}

$email = strtolower($email);

try {
    $stmt = $pdo->prepare('SELECT id, name, email, password FROM accounts WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user) {
        echo json_encode(['ok' => true, 'email_found' => false]);
        exit;
    }

    $pw_ok = false;
    if ($password !== '') {
        $pw_ok = password_verify($password, $user['password']);
    }

    echo json_encode([
        'ok' => true,
        'email_found' => true,
        'user_id' => (int)$user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'password_matches' => $pw_ok
    ]);
} catch (Exception $e) {
    echo json_encode(['ok' => false, 'error' => 'db', 'message' => $e->getMessage()]);
}

?>
