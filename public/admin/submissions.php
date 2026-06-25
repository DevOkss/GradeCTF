<?php
/**
 * GradeCTF - Admin Submissions Log
 */

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/role.php';

init_session();
require_login();
require_role(['admin']);

$db = Database::getInstance();

// Get all submissions with user and challenge info
$submissions = $db->fetchAll("
    SELECT s.*, u.username, u.full_name, c.title as challenge_title
    FROM submissions s
    JOIN users u ON s.user_id = u.id
    JOIN challenges c ON s.challenge_id = c.id
    ORDER BY s.submitted_at DESC
    LIMIT 100
");

// Get statistics
$total_submissions = $db->count('submissions');
$correct_submissions = $db->count('submissions', 'is_correct = 1');
$incorrect_submissions = $db->count('submissions', 'is_correct = 0');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submissions Log - GradeCTF</title>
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
            <h1 class="text-3xl font-bold text-emerald-400">Submissions Log</h1>
            <p class="text-gray-400 mt-1">All flag submission attempts</p>
        </div>

        <?php $flash = get_flash_message(); if ($flash): ?>
            <div class="mb-6 px-4 py-3 rounded-lg <?php echo $flash['type'] === 'success' ? 'bg-emerald-900/50 border border-emerald-700 text-emerald-300' : 'bg-red-900/50 border border-red-700 text-red-300'; ?>">
                <?php echo sanitize($flash['message']); ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 text-center">
                <p class="text-gray-400 text-sm">Total Submissions</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1"><?php echo $total_submissions; ?></p>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 text-center">
                <p class="text-gray-400 text-sm">Correct</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1"><?php echo $correct_submissions; ?></p>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 text-center">
                <p class="text-gray-400 text-sm">Incorrect</p>
                <p class="text-2xl font-bold text-red-400 mt-1"><?php echo $incorrect_submissions; ?></p>
            </div>
        </div>

        <?php if (empty($submissions)): ?>
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-8 text-center">
                <p class="text-gray-400">No submissions yet.</p>
            </div>
        <?php else: ?>
            <div class="bg-gray-900 border border-gray-700 rounded-lg overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-800 border-b border-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-sm font-medium text-gray-400">Time</th>
                            <th class="px-4 py-3 text-sm font-medium text-gray-400">User</th>
                            <th class="px-4 py-3 text-sm font-medium text-gray-400">Challenge</th>
                            <th class="px-4 py-3 text-sm font-medium text-gray-400">Submitted Flag</th>
                            <th class="px-4 py-3 text-sm font-medium text-gray-400">Result</th>
                            <th class="px-4 py-3 text-sm font-medium text-gray-400">Points</th>
                            <th class="px-4 py-3 text-sm font-medium text-gray-400">IP Address</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        <?php foreach ($submissions as $sub): ?>
                            <tr class="<?php echo $sub['is_correct'] ? 'bg-emerald-950/30 hover:bg-emerald-950/50' : 'bg-red-950/30 hover:bg-red-950/50'; ?>">
                                <td class="px-4 py-3 text-sm text-gray-400"><?php echo time_ago($sub['submitted_at']); ?></td>
                                <td class="px-4 py-3 text-sm text-gray-300"><?php echo sanitize($sub['full_name']); ?></td>
                                <td class="px-4 py-3 text-sm text-gray-300"><?php echo sanitize($sub['challenge_title']); ?></td>
                                <td class="px-4 py-3 text-sm">
                                    <code class="bg-gray-950 px-2 py-1 rounded text-gray-400 text-xs"><?php echo sanitize($sub['submitted_flag']); ?></code>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <?php if ($sub['is_correct']): ?>
                                        <span class="px-2 py-1 rounded-full text-xs font-medium bg-emerald-900/50 text-emerald-300 border border-emerald-700">&#10003; Correct</span>
                                    <?php else: ?>
                                        <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-900/50 text-red-300 border border-red-700">&#10007; Wrong</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-300"><?php echo $sub['points_awarded']; ?></td>
                                <td class="px-4 py-3 text-sm">
                                    <code class="bg-gray-950 px-2 py-1 rounded text-gray-400 text-xs"><?php echo $sub['ip_address']; ?></code>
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
