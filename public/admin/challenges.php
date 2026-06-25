<?php
/**
 * GradeCTF - Admin Challenge Management
 */

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/role.php';

init_session();
require_login();
require_role(['admin']);

$db = Database::getInstance();

// Get all challenges
$challenges = $db->fetchAll("SELECT * FROM challenges ORDER BY order_num");

// Get solve counts for each challenge
$solve_counts = $db->fetchAll("
    SELECT challenge_id, COUNT(*) as solve_count 
    FROM submissions 
    WHERE is_correct = 1 
    GROUP BY challenge_id
");
$solve_map = [];
foreach ($solve_counts as $sc) {
    $solve_map[$sc['challenge_id']] = $sc['solve_count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Challenge Management - GradeCTF</title>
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
            <h1 class="text-3xl font-bold text-emerald-400">Challenge Management</h1>
            <p class="text-gray-400 mt-1">View and manage CTF challenges</p>
        </div>

        <?php $flash = get_flash_message(); if ($flash): ?>
            <div class="mb-6 px-4 py-3 rounded-lg <?php echo $flash['type'] === 'success' ? 'bg-emerald-900/50 border border-emerald-700 text-emerald-300' : 'bg-red-900/50 border border-red-700 text-red-300'; ?>">
                <?php echo sanitize($flash['message']); ?>
            </div>
        <?php endif; ?>

        <div class="bg-gray-900 border border-gray-700 rounded-lg overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-800 border-b border-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-sm font-medium text-gray-400">Order</th>
                        <th class="px-4 py-3 text-sm font-medium text-gray-400">Title</th>
                        <th class="px-4 py-3 text-sm font-medium text-gray-400">Difficulty</th>
                        <th class="px-4 py-3 text-sm font-medium text-gray-400">Points</th>
                        <th class="px-4 py-3 text-sm font-medium text-gray-400">Active</th>
                        <th class="px-4 py-3 text-sm font-medium text-gray-400">Solves</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    <?php foreach ($challenges as $challenge): ?>
                        <tr class="hover:bg-gray-800/50">
                            <td class="px-4 py-3 text-sm text-gray-300"><?php echo $challenge['order_num']; ?></td>
                            <td class="px-4 py-3 text-sm text-gray-300"><?php echo sanitize($challenge['title']); ?></td>
                            <td class="px-4 py-3 text-sm">
                                <span class="px-2 py-1 rounded-full text-xs font-medium
                                    <?php if ($challenge['difficulty'] === 'easy'): ?>
                                        bg-emerald-900/50 text-emerald-300 border border-emerald-700
                                    <?php elseif ($challenge['difficulty'] === 'medium'): ?>
                                        bg-yellow-900/50 text-yellow-300 border border-yellow-700
                                    <?php elseif ($challenge['difficulty'] === 'hard'): ?>
                                        bg-red-900/50 text-red-300 border border-red-700
                                    <?php else: ?>
                                        bg-gray-800 text-gray-400 border border-gray-600
                                    <?php endif; ?>
                                ">
                                    <?php echo ucfirst($challenge['difficulty']); ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-300"><?php echo $challenge['points']; ?></td>
                            <td class="px-4 py-3 text-sm">
                                <?php if ($challenge['is_active']): ?>
                                    <span class="text-emerald-400">&#10003;</span>
                                <?php else: ?>
                                    <span class="text-red-400">&#10007;</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-300"><?php echo $solve_map[$challenge['id']] ?? 0; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="inline-block px-4 py-2 bg-gray-800 hover:bg-gray-700 border border-gray-700 rounded-lg text-gray-300 transition">&larr; Back to Dashboard</a>
        </div>
    </main>
</body>
</html>
