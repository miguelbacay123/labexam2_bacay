<?php
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=labexam2_bacay", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>