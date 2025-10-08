<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../includes/db.php';

try {
    $code = trim($_POST['code'] ?? '');
    $name = trim($_POST['name'] ?? '');

    if (empty($code) || empty($name)) {
        header('Location: create.php?error=All+fields+are+required');
        exit;
    }

    $check_stmt = $pdo->prepare("SELECT id FROM courses WHERE code = ?");
    $check_stmt->execute([$code]);
    $existing_course = $check_stmt->fetch();

    if ($existing_course) {
        header('Location: create.php?error=Course+code+already+exists');
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO courses (code, name) VALUES (?, ?)");
    $stmt->execute([$code, $name]);
    
    header('Location: index.php?success=Course+added+successfully');
    exit;

} catch (Exception $e) {
    header('Location: create.php?error=Database+error:+' . urlencode($e->getMessage()));
    exit;
}
?>