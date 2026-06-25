<?php
/**
 * GradeCTF - Teacher Dashboard
 */

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/role.php';

init_session();
require_login();
require_role(['teacher']);

$db = Database::getInstance();
$user = get_logged_in_user();

// Get assigned students (students with grades assigned by this teacher)
$students = $db->fetchAll("
    SELECT DISTINCT u.id, u.username, u.full_name, u.email
    FROM users u
    JOIN grades g ON u.id = g.student_id
    WHERE g.teacher_id = ? AND u.role = 'student'
    ORDER BY u.full_name
", [$_SESSION['user_id']]);

// Get recent grades
$recent_grades = $db->fetchAll("
    SELECT g.*, u.full_name as student_name
    FROM grades g
    JOIN users u ON g.student_id = u.id
    WHERE g.teacher_id = ?
    ORDER BY g.updated_at DESC
    LIMIT 10
", [$_SESSION['user_id']]);

// Get statistics
$total_students = count($students);
$total_grades = $db->count('grades', 'teacher_id = ?', [$_SESSION['user_id']]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - GradeCTF</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #030712; }
    </style>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen">
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <main class="ml-64 p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-100">Teacher Dashboard</h1>
            <p class="text-gray-400 mt-1">Welcome, <?php echo sanitize($user['full_name'] ?? $_SESSION['username']); ?>!</p>
        </div>

        <?php $flash = get_flash_message(); if ($flash): ?>
            <div class="mb-6 p-4 rounded-lg <?php echo $flash['type'] === 'success' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-red-500/20 text-red-400 border border-red-500/30'; ?>">
                <?php echo sanitize($flash['message']); ?>
            </div>
        <?php endif; ?>

        <!-- Stats -->
        <div class="grid grid-cols-2 gap-6 mb-8">
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-6">
                <h3 class="text-sm font-medium text-gray-400 uppercase tracking-wider">Assigned Students</h3>
                <div class="mt-2 text-4xl font-bold text-emerald-400"><?php echo $total_students; ?></div>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-6">
                <h3 class="text-sm font-medium text-gray-400 uppercase tracking-wider">Total Grades</h3>
                <div class="mt-2 text-4xl font-bold text-emerald-400"><?php echo $total_grades; ?></div>
            </div>
        </div>

    </main>
</body>
</html>
