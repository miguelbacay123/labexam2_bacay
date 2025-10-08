<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../includes/db.php';

try {
    $stmt = $pdo->query("SELECT * FROM courses ORDER BY name");
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error = "Error loading courses: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Courses</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 40px;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
        }
        .top-bar {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        button {
            padding: 10px 20px;
            background-color: #333;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #555;
        }
        .add-button {
            background-color: #28a745;
        }
        .add-button:hover {
            background-color: #218838;
        }
        .course-list {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .course-card {
            background-color: white;
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            width: 300px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .course-card h3 {
            margin-top: 0;
            color: #333;
        }
        .course-actions {
            margin-top: 15px;
            display: flex;
            gap: 10px;
        }
        .edit-btn {
            background-color: #007bff;
        }
        .delete-btn {
            background-color: #dc3545;
        }
        .error {
            color: red;
            text-align: center;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Manage Courses</h1>
        
        <div class="top-bar">
            <a href="create.php"><button class="add-button"><i class="fas fa-plus"></i> Add New Course</button></a>
            <a href="../student-records/index.php"><button><i class="fas fa-users"></i> Back to Students</button></a>
            <a href="../auth/logout.php"><button style="background-color: #dc3545;"><i class="fas fa-sign-out-alt"></i> Logout</button></a>
        </div>

        <?php if (isset($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="course-list">
            <?php if (!empty($courses)): ?>
                <?php foreach ($courses as $course): ?>
                    <div class="course-card">
                        <h3><?= htmlspecialchars($course['name']) ?></h3>
                        <p><strong>Course Code:</strong> <?= htmlspecialchars($course['code']) ?></p>
                        <p><strong>Course ID:</strong> <?= $course['id'] ?></p>
                        
                        <div class="course-actions">
                            <a href="edit.php?id=<?= $course['id'] ?>">
                                <button class="edit-btn"><i class="fas fa-edit"></i> Edit</button>
                            </a>
                            <a href="delete.php?id=<?= $course['id'] ?>" onclick="return confirm('Are you sure you want to delete this course? This may affect students enrolled in this course.')">
                                <button class="delete-btn"><i class="fas fa-trash"></i> Delete</button>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; width: 100%;">No courses found. <a href="create.php">Add your first course</a></p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>