<?php
/**
 * GradeCTF - Admin Grades Management
 */

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/role.php';

init_session();
require_login();
require_role(['admin']);

$db = Database::getInstance();

// Get all grades with student info
$grades = $db->fetchAll("
    SELECT g.*, u.full_name as student_name, u.username as student_username
    FROM grades g
    JOIN users u ON g.student_id = u.id
    ORDER BY u.full_name, g.subject
");

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_grade'])) {
    $grade_id = (int)$_POST['grade_id'];
    $db->delete('grades', 'id = ?', [$grade_id]);
    flash_message('success', 'Grade deleted.');
    redirect('/admin/grades.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Grades - GradeCTF</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        dark: {
                            950: '#030712',
                            900: '#111827',
                            800: '#1f2937',
                            700: '#374151',
                            600: '#4b5563',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen">
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <main class="ml-64 p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-emerald-400">Grade Management</h1>
            <p class="text-gray-400 mt-1">View and manage all student grades</p>
        </div>

        <?php $flash = get_flash_message(); if ($flash): ?>
            <div class="mb-6 px-4 py-3 rounded-lg <?php echo $flash['type'] === 'success' ? 'bg-emerald-900/50 border border-emerald-700 text-emerald-300' : 'bg-red-900/50 border border-red-700 text-red-300'; ?>">
                <?php echo sanitize($flash['message']); ?>
            </div>
        <?php endif; ?>

        <?php if (empty($grades)): ?>
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-8 text-center">
                <p class="text-gray-400">No grades found.</p>
            </div>
        <?php else: ?>
            <div class="bg-gray-900 border border-gray-700 rounded-lg overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-800 border-b border-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-sm font-medium text-gray-400">ID</th>
                            <th class="px-4 py-3 text-sm font-medium text-gray-400">Student</th>
                            <th class="px-4 py-3 text-sm font-medium text-gray-400">Subject</th>
                            <th class="px-4 py-3 text-sm font-medium text-gray-400">Grade</th>
                            <th class="px-4 py-3 text-sm font-medium text-gray-400">Letter</th>
                            <th class="px-4 py-3 text-sm font-medium text-gray-400">Semester</th>
                            <th class="px-4 py-3 text-sm font-medium text-gray-400">Teacher ID</th>
                            <th class="px-4 py-3 text-sm font-medium text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        <?php foreach ($grades as $grade): ?>
                            <tr class="hover:bg-gray-800/50">
                                <td class="px-4 py-3 text-sm text-gray-300"><?php echo $grade['id']; ?></td>
                                <td class="px-4 py-3 text-sm text-gray-300"><?php echo sanitize($grade['student_name']); ?></td>
                                <td class="px-4 py-3 text-sm text-gray-300"><?php echo sanitize($grade['subject']); ?></td>
                                <td class="px-4 py-3 text-sm text-gray-300"><?php echo $grade['grade_value']; ?>%</td>
                                <td class="px-4 py-3 text-sm text-gray-300"><?php echo sanitize($grade['letter_grade']); ?></td>
                                <td class="px-4 py-3 text-sm text-gray-300"><?php echo sanitize($grade['semester']); ?></td>
                                <td class="px-4 py-3 text-sm text-gray-300"><?php echo $grade['teacher_id'] ?: '-'; ?></td>
                                <td class="px-4 py-3 text-sm">
                                    <form method="POST" class="inline">
                                        <input type="hidden" name="grade_id" value="<?php echo $grade['id']; ?>">
                                        <button type="submit" name="delete_grade"
                                            class="px-3 py-1 bg-red-900/50 hover:bg-red-800/50 border border-red-700 rounded text-xs text-red-300 transition cursor-pointer"
                                            onclick="return confirm('Delete this grade?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <div class="mt-6">
            <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="inline-block px-4 py-2 bg-gray-800 hover:bg-gray-700 border border-gray-700 rounded-lg text-gray-300 transition">&larr; Back to Dashboard</a>
        </div>
    </main>
</body>
</html>
