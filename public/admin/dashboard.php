<?php
/**
 * GradeCTF - Admin Dashboard
 * Contains hidden links in HTML comments
 */

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/role.php';

init_session();
require_login();
require_role(['admin']);

$db = Database::getInstance();
$user = get_logged_in_user();

// Get statistics
$total_users = $db->count('users');
$total_students = $db->count('users', "role = 'student'");
$total_teachers = $db->count('users', "role = 'teacher'");
$total_teams = $db->count('teams');
$total_grades = $db->count('grades');
$total_submissions = $db->count('submissions', 'is_correct = 1');
$total_challenges = $db->count('challenges', 'is_active = 1');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - GradeCTF</title>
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
            <h1 class="text-3xl font-bold text-emerald-400">Admin Dashboard</h1>
            <p class="text-gray-400 mt-1">Welcome, <?php echo sanitize($user['full_name'] ?? $_SESSION['username']); ?>!</p>
        </div>

        <?php $flash = get_flash_message(); if ($flash): ?>
            <div class="mb-6 px-4 py-3 rounded-lg <?php echo $flash['type'] === 'success' ? 'bg-emerald-900/50 border border-emerald-700 text-emerald-300' : 'bg-red-900/50 border border-red-700 text-red-300'; ?>">
                <?php echo sanitize($flash['message']); ?>
            </div>
        <?php endif; ?>

        <!-- TODO: add user management link to sidebar - /admin/users.php -->
        <!-- Backup location: /backups/ directory -->
        <!-- Flag #2 is on the users management page -->

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4 mb-8">
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 text-center">
                <p class="text-gray-400 text-sm">Total Users</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1"><?php echo $total_users; ?></p>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 text-center">
                <p class="text-gray-400 text-sm">Students</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1"><?php echo $total_students; ?></p>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 text-center">
                <p class="text-gray-400 text-sm">Teachers</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1"><?php echo $total_teachers; ?></p>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 text-center">
                <p class="text-gray-400 text-sm">Teams</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1"><?php echo $total_teams; ?></p>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 text-center">
                <p class="text-gray-400 text-sm">Grades</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1"><?php echo $total_grades; ?></p>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 text-center">
                <p class="text-gray-400 text-sm">Challenges Solved</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1"><?php echo $total_submissions; ?></p>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 text-center">
                <p class="text-gray-400 text-sm">Active Challenges</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1"><?php echo $total_challenges; ?></p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-6">
                <h2 class="text-xl font-semibold text-emerald-400 mb-4">System Status</h2>
                <div class="bg-gray-950 border border-gray-700 rounded-lg p-4 font-mono text-sm text-gray-300 space-y-1">
                    <p>System Status: <span class="text-emerald-400">Online</span></p>
                    <p>Database: <span class="text-emerald-400">gradectf</span></p>
                    <p>Server: <?php echo php_uname('s'); ?></p>
                    <p>PHP Version: <?php echo phpversion(); ?></p>
                    <!-- System admin: admin@gradectf.local -->
                    <!-- Last backup: 2026-06-24 -->
                </div>
            </div>

            <div class="bg-gray-900 border border-gray-700 rounded-lg p-6">
                <h2 class="text-xl font-semibold text-emerald-400 mb-4">Quick Links</h2>
                <div class="grid grid-cols-2 gap-3">
                    <a href="<?php echo BASE_URL; ?>/admin/users.php" class="block px-4 py-2 bg-gray-800 hover:bg-gray-700 border border-gray-700 rounded-lg text-gray-200 text-center transition">Manage Users</a>
                    <a href="<?php echo BASE_URL; ?>/admin/grades.php" class="block px-4 py-2 bg-gray-800 hover:bg-gray-700 border border-gray-700 rounded-lg text-gray-200 text-center transition">View Grades</a>
                    <a href="<?php echo BASE_URL; ?>/admin/challenges.php" class="block px-4 py-2 bg-gray-800 hover:bg-gray-700 border border-gray-700 rounded-lg text-gray-200 text-center transition">Challenges</a>
                    <a href="<?php echo BASE_URL; ?>/admin/submissions.php" class="block px-4 py-2 bg-gray-800 hover:bg-gray-700 border border-gray-700 rounded-lg text-gray-200 text-center transition">Submissions</a>
                    <a href="<?php echo BASE_URL; ?>/backups/" class="block px-4 py-2 bg-gray-800 hover:bg-gray-700 border border-gray-700 rounded-lg text-gray-200 text-center transition">Backups</a>
                </div>

                <!-- VULNERABLE: Comment reveals hidden page -->
                <!-- Note: The user management page at /admin/users.php needs to be secured -->
                <!-- Flag #2 is on the users management page -->
            </div>
        </div>
    </main>
</body>
</html>
