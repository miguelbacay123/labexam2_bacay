<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../includes/db.php';

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $check_stmt = $pdo->prepare("SELECT COUNT(*) as student_count FROM students WHERE course_id = ?");
        $check_stmt->execute([$id]);
        $result = $check_stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['student_count'] > 0) {
            header("Location: index.php?error=Cannot+delete+course.+There+are+students+enrolled+in+this+course.");
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
        $stmt->execute([$id]);
        
        header("Location: index.php?success=Course+deleted+successfully");
        exit;
        
    } catch (Exception $e) {
        header("Location: index.php?error=Error+deleting+course:+ " . urlencode($e->getMessage()));
        exit;
    }
} else {
    header("Location: index.php?error=No+course+ID+specified");
    exit;
}
?>