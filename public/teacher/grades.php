<?php
/**
 * GradeCTF - Teacher Grades Page
 */

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/role.php';

init_session();
require_login();
require_role(['teacher', 'admin']);

$db = Database::getInstance();

// Get student_id from URL (for viewing specific student)
$student_id = $_GET['student_id'] ?? null;

if ($student_id) {
    // View specific student's grades
    $student = $db->fetch("SELECT * FROM users WHERE id = ? AND role = 'student'", [$student_id]);
    if (!$student) {
        flash_message('error', 'Student not found.');
        redirect('/teacher/dashboard.php');
    }

    $grades = $db->fetchAll("SELECT * FROM grades WHERE student_id = ? ORDER BY subject", [$student_id]);
} else {
    // View all students with grades
    $student = null;
    $grades = $db->fetchAll("
        SELECT g.*, u.full_name as student_name
        FROM grades g
        JOIN users u ON g.student_id = u.id
        WHERE g.teacher_id = ?
        ORDER BY u.full_name, g.subject
    ", [$_SESSION['user_id']]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grades - GradeCTF</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #030712; }
    </style>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen">
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <main class="ml-64 p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-100">Student Grades</h1>
            <?php if ($student): ?>
                <p class="text-gray-400 mt-1">Viewing grades for: <?php echo sanitize($student['full_name']); ?></p>
            <?php else: ?>
                <p class="text-gray-400 mt-1">All grades you've assigned</p>
            <?php endif; ?>
        </div>

        <?php $flash = get_flash_message(); if ($flash): ?>
            <div class="mb-6 p-4 rounded-lg <?php echo $flash['type'] === 'success' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-red-500/20 text-red-400 border border-red-500/30'; ?>">
                <?php echo sanitize($flash['message']); ?>
            </div>
        <?php endif; ?>

        <?php if (empty($grades)): ?>
            <p class="text-gray-500">No grades found.</p>
        <?php else: ?>
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-gray-700">
                                <?php if (!$student): ?>
                                    <th class="pb-3 text-sm font-medium text-gray-400">Student</th>
                                <?php endif; ?>
                                <th class="pb-3 text-sm font-medium text-gray-400">Subject</th>
                                <th class="pb-3 text-sm font-medium text-gray-400">Grade</th>
                                <th class="pb-3 text-sm font-medium text-gray-400">Letter</th>
                                <th class="pb-3 text-sm font-medium text-gray-400">Semester</th>
                                <th class="pb-3 text-sm font-medium text-gray-400">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($grades as $grade): ?>
                                <tr class="border-b border-gray-800">
                                    <?php if (!$student): ?>
                                        <td class="py-3 text-gray-200"><?php echo sanitize($grade['student_name']); ?></td>
                                    <?php endif; ?>
                                    <td class="py-3 text-gray-200"><?php echo sanitize($grade['subject']); ?></td>
                                    <td class="py-3 text-gray-200"><?php echo $grade['grade_value']; ?>%</td>
                                    <td class="py-3 text-gray-200"><?php echo sanitize($grade['letter_grade']); ?></td>
                                    <td class="py-3 text-gray-200"><?php echo sanitize($grade['semester']); ?></td>
                                    <td class="py-3">
                                        <a href="<?php echo BASE_URL; ?>/teacher/grade_edit.php?grade_id=<?php echo $grade['id']; ?>"
                                           class="inline-block bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-medium px-3 py-1 rounded transition-colors">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <div class="mt-6">
            <a href="<?php echo BASE_URL; ?>/teacher/dashboard.php"
               class="inline-block bg-gray-700 hover:bg-gray-600 text-gray-200 text-sm font-medium px-4 py-2 rounded transition-colors">
                Back to Dashboard
            </a>
        </div>
    </main>
</body>
</html>
