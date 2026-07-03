<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

function attempt_login(PDO $pdo, $email, $password) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([trim($email)]);
    $user = $stmt->fetch();
    if (!$user) {
        return false;
    }

    $storedPassword = (string)$user['password'];
    $valid = false;

    $info = password_get_info($storedPassword);
    if (!empty($info['algo'])) {
        $valid = password_verify($password, $storedPassword);
    } else {
        $valid = hash_equals($storedPassword, (string)$password);
    }

    if (!$valid) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role']
    ];
    return true;
}
