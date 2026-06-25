<?php
/**
 * GradeCTF - Spectator Dashboard
 */

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/role.php';
require_once __DIR__ . '/../../includes/leaderboard.php';

init_session();
require_login();
require_role(['spectator']);

$db = Database::getInstance();
$user = get_logged_in_user();

$total_teams = $db->count('teams', 'is_active = 1');
$total_challenges = $db->count('challenges', 'is_active = 1');
$total_submissions = $db->count('submissions', 'is_correct = 1');
$total_users = $db->count('users');

$leaderboard = get_leaderboard(10);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spectator Dashboard - GradeCTF</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen">
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <main class="ml-64 p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-100">Spectator Dashboard</h1>
            <p class="text-gray-400 mt-1">Welcome, <?php echo sanitize($user['full_name'] ?? $_SESSION['username']); ?>!</p>
        </div>

        <?php $flash = get_flash_message(); if ($flash): ?>
            <div class="mb-6 px-4 py-3 rounded-lg border
                <?php echo $flash['type'] === 'error' ? 'bg-red-500/10 border-red-500/30 text-red-400' : 'bg-emerald-500/10 border-emerald-500/30 text-emerald-400'; ?>">
                <?php echo sanitize($flash['message']); ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-4 gap-6 mb-8">
            <div class="bg-gray-900 border border-gray-700 rounded-xl p-6">
                <p class="text-gray-400 text-sm font-medium uppercase tracking-wider">Teams</p>
                <p class="text-4xl font-bold text-emerald-400 mt-2"><?php echo $total_teams; ?></p>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-xl p-6">
                <p class="text-gray-400 text-sm font-medium uppercase tracking-wider">Participants</p>
                <p class="text-4xl font-bold text-emerald-400 mt-2"><?php echo $total_users; ?></p>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-xl p-6">
                <p class="text-gray-400 text-sm font-medium uppercase tracking-wider">Challenges</p>
                <p class="text-4xl font-bold text-emerald-400 mt-2"><?php echo $total_challenges; ?></p>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-xl p-6">
                <p class="text-gray-400 text-sm font-medium uppercase tracking-wider">Flags Captured</p>
                <p class="text-4xl font-bold text-emerald-400 mt-2"><?php echo $total_submissions; ?></p>
            </div>
        </div>

        <div class="bg-gray-900 border border-gray-700 rounded-xl p-6">
            <div class="flex items-center gap-3 mb-4">
                <h2 class="text-xl font-bold text-gray-100">🏆 Top Teams</h2>
                <span id="ws-status" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-500/20 text-yellow-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 animate-pulse"></span> CONNECTING...
                </span>
            </div>
            <?php if (empty($leaderboard)): ?>
                <p id="spectator-leaderboard-empty" class="text-gray-400">No teams have captured flags yet.</p>
            <?php else: ?>
                <p id="spectator-leaderboard-empty" class="text-gray-400" style="display:none">No teams have captured flags yet.</p>
            <?php endif; ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-gray-700">
                                <th class="pb-3 text-gray-400 text-sm font-semibold uppercase tracking-wider">Rank</th>
                                <th class="pb-3 text-gray-400 text-sm font-semibold uppercase tracking-wider">Team</th>
                                <th class="pb-3 text-gray-400 text-sm font-semibold uppercase tracking-wider">Score</th>
                                <th class="pb-3 text-gray-400 text-sm font-semibold uppercase tracking-wider">Challenges</th>
                                <th class="pb-3 text-gray-400 text-sm font-semibold uppercase tracking-wider">Last Solve</th>
                            </tr>
                        </thead>
                        <tbody id="spectator-leaderboard-tbody">
                            <?php $rank_index = 0; foreach ($leaderboard as $entry): ?>
                                <tr class="border-b border-gray-800 hover:bg-gray-800/50 transition-colors">
                                    <td class="py-3">
                                        <?php $rank = $entry['rank_position'] ?? (++$rank_index); ?>
                                        <?php if ($rank == 1): ?>
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-yellow-500/20 text-yellow-400 font-bold text-sm">1</span>
                                        <?php elseif ($rank == 2): ?>
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-400/20 text-gray-300 font-bold text-sm">2</span>
                                        <?php elseif ($rank == 3): ?>
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-orange-500/20 text-orange-400 font-bold text-sm">3</span>
                                        <?php else: ?>
                                            <span class="text-gray-300 pl-2"><?php echo $rank; ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 text-gray-100 font-medium"><?php echo sanitize($entry['team_name']); ?></td>
                                    <td class="py-3 text-emerald-400 font-semibold"><?php echo $entry['total_points']; ?></td>
                                    <td class="py-3 text-gray-300"><?php echo $entry['challenges_solved']; ?>/5</td>
                                    <td class="py-3 text-gray-400 text-sm"><?php echo $entry['last_solve_time'] ? time_ago($entry['last_solve_time']) : '-'; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
        </div>
    </main>
    <script src="<?php echo BASE_URL; ?>/js/leaderboard-ws.js"></script>
</body>
</html>
