<?php
/**
 * GradeCTF - Spectator Teams View
 */

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/role.php';

init_session();
require_login();
require_role(['spectator', 'admin']);

$db = Database::getInstance();

$teams = $db->fetchAll("
    SELECT t.*, 
           COUNT(tm.id) as member_count,
           u.full_name as captain_name
    FROM teams t
    LEFT JOIN team_members tm ON t.id = tm.team_id
    LEFT JOIN users u ON t.captain_id = u.id
    WHERE t.is_active = 1
    GROUP BY t.id
    ORDER BY t.total_points DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teams - GradeCTF</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen">
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <main class="ml-64 p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-100">👥 Teams</h1>
            <p class="text-gray-400 mt-1">All registered teams</p>
        </div>

        <?php $flash = get_flash_message(); if ($flash): ?>
            <div class="mb-6 px-4 py-3 rounded-lg border
                <?php echo $flash['type'] === 'error' ? 'bg-red-500/10 border-red-500/30 text-red-400' : 'bg-emerald-500/10 border-emerald-500/30 text-emerald-400'; ?>">
                <?php echo sanitize($flash['message']); ?>
            </div>
        <?php endif; ?>

        <?php if (empty($teams)): ?>
            <p class="text-gray-400">No teams registered yet.</p>
        <?php else: ?>
            <div class="bg-gray-900 border border-gray-700 rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-gray-700">
                                <th class="px-6 py-4 text-gray-400 text-sm font-semibold uppercase tracking-wider">Team Name</th>
                                <th class="px-6 py-4 text-gray-400 text-sm font-semibold uppercase tracking-wider">Captain</th>
                                <th class="px-6 py-4 text-gray-400 text-sm font-semibold uppercase tracking-wider">Members</th>
                                <th class="px-6 py-4 text-gray-400 text-sm font-semibold uppercase tracking-wider">Score</th>
                                <th class="px-6 py-4 text-gray-400 text-sm font-semibold uppercase tracking-wider">Level</th>
                                <th class="px-6 py-4 text-gray-400 text-sm font-semibold uppercase tracking-wider">Code</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($teams as $team): ?>
                                <tr class="border-b border-gray-800 hover:bg-gray-800/50 transition-colors">
                                    <td class="px-6 py-4 text-gray-100 font-medium"><?php echo sanitize($team['team_name']); ?></td>
                                    <td class="px-6 py-4 text-gray-300"><?php echo sanitize($team['captain_name'] ?? '-'); ?></td>
                                    <td class="px-6 py-4 text-gray-300"><?php echo $team['member_count']; ?>/4</td>
                                    <td class="px-6 py-4 text-emerald-400 font-semibold"><?php echo $team['total_points']; ?></td>
                                    <td class="px-6 py-4 text-gray-300"><?php echo $team['current_level']; ?>/5</td>
                                    <td class="px-6 py-4"><code class="text-emerald-400 bg-gray-800 px-2 py-1 rounded text-sm font-mono"><?php echo $team['team_code']; ?></code></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <div class="mt-6">
            <a href="<?php echo BASE_URL; ?>/spectator/dashboard.php"
               class="inline-flex items-center gap-2 px-4 py-2 bg-gray-900 border border-gray-700 text-gray-300 rounded-lg hover:bg-gray-800 hover:text-gray-100 transition-colors">
                ← Back to Dashboard
            </a>
        </div>
    </main>
</body>
</html>
