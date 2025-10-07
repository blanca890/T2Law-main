<?php
// load DB from project root
require_once __DIR__ . "/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name            = trim($_POST['name'] ?? '');
    $email           = trim($_POST['email'] ?? '');
    // normalize email to lowercase to avoid duplicate-by-case
    $email = strtolower($email);
    $country_code    = trim($_POST['country_code'] ?? '');
    $phone_local     = trim($_POST['phone'] ?? '');
    $password_raw    = $_POST['password'] ?? '';
    $password_confirm= $_POST['password_confirm'] ?? '';
    $consent         = isset($_POST['consent']) ? 1 : 0;

    $errors = [];

    // Validate name: letters and spaces, max 20
    if ($name === '' || !preg_match('/^[A-Za-z ]{1,20}$/', $name)) {
        $errors[] = 'Name must be letters and spaces only, max 20 characters.';
    }

    // Validate email format and ensure it's a single address (no commas/semicolons/spaces)
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    } elseif (preg_match('/[,;\s]/', $email)) {
        $errors[] = 'Please enter a single email address (no commas, semicolons or spaces).';
    } elseif (strlen($email) > 100) {
        $errors[] = 'Email must be 100 characters or fewer.';
    }

    // Validate phone: local 10 digits
    if (!preg_match('/^\d{10}$/', $phone_local)) {
        $errors[] = 'Phone must be exactly 10 digits (local number) without country code.';
    }

    // Validate password rules and confirmation (minimum 7 characters)
    if (!preg_match('/^(?=.*[0-9])(?=.*[!@#$%^&*]).{7,}$/', $password_raw)) {
        $errors[] = 'Password must be at least 7 characters and include at least 1 number and 1 special character.';
    }
    if ($password_raw !== $password_confirm) {
        $errors[] = 'Password and confirmation do not match.';
    }

        if (!empty($errors)) {
            // return JSON errors for AJAX client
            header('Content-Type: application/json');
            $fieldErrors = [];
            foreach ($errors as $err) {
                // simple heuristic: assign to field based on message content
                if (stripos($err, 'Name') !== false) $fieldErrors['name'] = $err;
                elseif (stripos($err, 'Email') !== false) $fieldErrors['email'] = $err;
                elseif (stripos($err, 'Phone') !== false) $fieldErrors['phone'] = $err;
                elseif (stripos($err, 'Password') !== false) $fieldErrors['password'] = $err;
                else $fieldErrors['general'][] = $err;
            }
            echo json_encode(['success' => false, 'errors' => $fieldErrors]);
            exit;
        }

    // Combine country code and local phone for storage (store as string)
    $phone_full = '+' . preg_replace('/[^0-9]/', '', $country_code) . $phone_local;

    try {
    // Check if email exists (emails stored lowercased)
    $stmt = $pdo->prepare("SELECT id FROM accounts WHERE email = ?");
    $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'errors' => ['email' => 'This email is already registered. Please log in or use another email.']]);
            exit;
        }

        // Insert new user (hash password)
        $password_hash = password_hash($password_raw, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO accounts (name, email, phone, password, consent) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone_full, $password_hash, $consent]);

    // success
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'message' => 'Registration successful']);

    } catch (PDOException $e) {
        echo "Database error: " . htmlspecialchars($e->getMessage());
    }
}
?>
