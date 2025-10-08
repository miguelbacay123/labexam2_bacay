<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../includes/db.php';

$id = $_GET['id'] ?? null;
$course = null;
$error = '';

if ($id) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$id]);
        $course = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$course) {
            $error = "Course not found.";
        }
    } catch (Exception $e) {
        $error = "Error loading course: " . $e->getMessage();
    }
} else {
    $error = "No course ID specified.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['code'] ?? '');
    $name = trim($_POST['name'] ?? '');

    if (empty($code) || empty($name)) {
        $error = "All fields are required.";
    } else {
        try {
            $check_stmt = $pdo->prepare("SELECT id FROM courses WHERE code = ? AND id != ?");
            $check_stmt->execute([$code, $id]);
            $existing_course = $check_stmt->fetch();

            if ($existing_course) {
                $error = "Course code already exists.";
            } else {
                $stmt = $pdo->prepare("UPDATE courses SET code = ?, name = ? WHERE id = ?");
                $stmt->execute([$code, $name, $id]);
                header("Location: index.php?success=Course+updated+successfully");
                exit;
            }
        } catch (Exception $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 40px;
        }
        .form-container {
            max-width: 450px;
            margin: 60px auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }
        .button-group {
            margin-top: 25px;
            display: flex;
            justify-content: space-between;
        }
        button {
            flex: 1;
            padding: 10px;
            margin: 0 5px;
            background-color: #333;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }
        button i {
            margin-right: 8px;
        }
        button:hover {
            background-color: #555;
        }
        .save-button {
            background-color: #007bff;
        }
        .save-button:hover {
            background-color: #0056b3;
        }
        .error-message {
            color: red;
            text-align: center;
            padding: 10px;
            background: #ffe6e6;
            border: 1px solid red;
            border-radius: 4px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Course</h2>
        
        <?php if ($error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($course): ?>
        <form method="POST" action="edit.php?id=<?= htmlspecialchars($id) ?>">
            <input type="hidden" name="id" value="<?= htmlspecialchars($course['id']) ?>">

            <label for="code">Course Code:</label>
            <input type="text" name="code" id="code" value="<?= htmlspecialchars($course['code']) ?>" required>

            <label for="name">Course Name:</label>
            <input type="text" name="name" id="name" value="<?= htmlspecialchars($course['name']) ?>" required>

            <div class="button-group">
                <button type="submit" class="save-button">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <button type="button" onclick="window.location.href='index.php'">Cancel</button>
            </div>
        </form>
        <?php else: ?>
            <p style="text-align: center; color: red;">Course not found.</p>
            <div style="text-align: center; margin-top: 20px;">
                <button onclick="window.location.href='index.php'">Back to Courses</button>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>