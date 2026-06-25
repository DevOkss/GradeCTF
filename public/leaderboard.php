<?php
/**
 * GradeCTF - Public Leaderboard
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/role.php';
require_once __DIR__ . '/../includes/leaderboard.php';

init_session();

$leaderboard = get_leaderboard(50);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard - GradeCTF</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#34d399'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 py-12">
        <!-- Header -->
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-gray-100 mb-2">&#x1F3C5; Leaderboard</h1>
            <p class="text-gray-400">Top performing teams in the CTF competition</p>
            <div class="mt-3 flex justify-center">
                <span id="ws-status" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-500/20 text-yellow-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 animate-pulse"></span> CONNECTING...
                </span>
            </div>
        </div>

        <!-- Empty State (hidden when data exists) -->
        <div id="leaderboard-empty" class="bg-gray-900 border border-gray-700 rounded-lg p-12 text-center" <?php if (!empty($leaderboard)): ?>style="display:none"<?php endif; ?>>
            <p class="text-gray-400 text-lg mb-2">No teams have captured flags yet.</p>
            <p class="text-gray-500">Register and join the competition!</p>
        </div>

        <!-- Leaderboard Table -->
        <div class="bg-gray-900 border border-gray-700 rounded-lg overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-700 text-left">
                        <th class="px-6 py-4 text-sm font-semibold text-gray-400 uppercase tracking-wider">Rank</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-400 uppercase tracking-wider">Team</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-400 uppercase tracking-wider text-right">Score</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-400 uppercase tracking-wider text-center">Solved</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-400 uppercase tracking-wider text-right">Last Solve</th>
                    </tr>
                </thead>
                <tbody id="leaderboard-tbody" class="divide-y divide-gray-800">
                    <?php $rank_index = 0; foreach ($leaderboard as $entry): ?>
                        <?php
                        $rank = $entry['rank_position'] ?? (++$rank_index);
                        $row_class = '';
                        if ($rank == 1) $row_class = 'bg-yellow-500/5 border-l-4 border-yellow-400';
                        elseif ($rank == 2) $row_class = 'bg-gray-400/5 border-l-4 border-gray-300';
                        elseif ($rank == 3) $row_class = 'bg-orange-500/5 border-l-4 border-orange-400';
                        ?>
                        <tr class="<?php echo $row_class; ?> hover:bg-gray-800/50 transition-colors">
                            <td class="px-6 py-4">
                                <?php if ($rank == 1): ?>
                                    <span class="text-xl">&#x1F947;</span>
                                <?php elseif ($rank == 2): ?>
                                    <span class="text-xl">&#x1F948;</span>
                                <?php elseif ($rank == 3): ?>
                                    <span class="text-xl">&#x1F949;</span>
                                <?php else: ?>
                                    <span class="text-gray-400 font-mono">#<?php echo $rank; ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-semibold text-gray-100"><?php echo sanitize($entry['team_name']); ?></span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="text-emerald-400 font-bold text-lg"><?php echo $entry['total_points']; ?></span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-gray-300"><?php echo $entry['challenges_solved']; ?>/5</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="text-gray-500 text-sm"><?php echo $entry['last_solve_time'] ? time_ago($entry['last_solve_time']) : '-'; ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Actions -->
        <div class="flex justify-center gap-4 mt-8">
            <?php if (is_authenticated()): ?>
                <a href="<?php echo BASE_URL; ?>/<?php echo get_user_role(); ?>/dashboard.php"
                   class="px-6 py-3 bg-gray-900 border border-gray-700 text-gray-300 rounded-lg hover:bg-gray-800 transition-colors">
                    &larr; Back to Dashboard
                </a>
            <?php else: ?>
                <a href="<?php echo BASE_URL; ?>/index.php"
                   class="px-6 py-3 bg-gray-900 border border-gray-700 text-gray-300 rounded-lg hover:bg-gray-800 transition-colors">
                    &larr; Back to Home
                </a>
                <a href="<?php echo BASE_URL; ?>/login.php"
                   class="px-6 py-3 bg-emerald-500 text-gray-950 font-semibold rounded-lg hover:bg-emerald-400 transition-colors">
                    Login to Compete
                </a>
            <?php endif; ?>
        </div>
    </div>
    <script src="<?php echo BASE_URL; ?>/js/leaderboard-ws.js"></script>
</body>
</html>
