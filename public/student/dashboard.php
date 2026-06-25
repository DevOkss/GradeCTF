<?php
/**
 * GradeCTF - Student Dashboard
 * Team-based, no individual login required
 */

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/leaderboard.php';

init_session();
require_team();

$db = Database::getInstance();
$team = $db->fetch("SELECT * FROM teams WHERE id = ?", [$_SESSION['team_id']]);

if (!$team) {
    unset($_SESSION['team_id'], $_SESSION['team_name']);
    flash_message('error', 'Team not found.');
    redirect('/');
}

// Get challenge progress
$challenges = $db->fetchAll("SELECT * FROM challenges WHERE is_active = 1 ORDER BY order_num");
$completed = $db->fetchAll(
    "SELECT challenge_id FROM submissions WHERE team_id = ? AND is_correct = 1",
    [$_SESSION['team_id']]
);
$completed_ids = array_column($completed, 'challenge_id');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - GradeCTF</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen">
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <main class="ml-64 p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white mb-1">Team Dashboard</h1>
            <p class="text-gray-400">Welcome, <?php echo htmlspecialchars($team['team_name']); ?>!</p>
        </div>

        <?php $flash = get_flash_message(); if ($flash): ?>
            <?php if ($flash['type'] === 'success'): ?>
                <div class="mb-6 p-4 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-emerald-400">
                    <?php echo htmlspecialchars($flash['message']); ?>
                </div>
            <?php elseif ($flash['type'] === 'error'): ?>
                <div class="mb-6 p-4 rounded-lg bg-red-500/10 border border-red-500/30 text-red-400">
                    <?php echo htmlspecialchars($flash['message']); ?>
                </div>
            <?php else: ?>
                <div class="mb-6 p-4 rounded-lg bg-yellow-500/10 border border-yellow-500/30 text-yellow-400">
                    <?php echo htmlspecialchars($flash['message']); ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="grid grid-cols-3 gap-6 mb-8">
            <div class="bg-gray-900 border border-gray-700 rounded-xl p-6">
                <p class="text-gray-400 text-sm font-medium mb-2">Total Points</p>
                <p class="text-3xl font-bold text-white"><?php echo $team['total_points']; ?></p>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-xl p-6">
                <p class="text-gray-400 text-sm font-medium mb-2">Current Level</p>
                <p class="text-3xl font-bold text-white"><?php echo $team['current_level']; ?><span class="text-lg text-gray-400">/5</span></p>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-xl p-6">
                <p class="text-gray-400 text-sm font-medium mb-2">Challenges Solved</p>
                <p class="text-3xl font-bold text-white"><?php echo count($completed_ids); ?><span class="text-lg text-gray-400">/<?php echo count($challenges); ?></span></p>
            </div>
        </div>

        <div class="bg-gray-900 border border-gray-700 rounded-xl p-6 mb-8">
            <h2 class="text-xl font-bold text-white mb-4">Challenge Progress</h2>
            <div class="space-y-3">
                <?php foreach ($challenges as $challenge): ?>
                    <?php
                    $solved = in_array($challenge['id'], $completed_ids);
                    $unlocked = $challenge['order_num'] <= $team['current_level'];
                    ?>
                    <div class="flex items-center gap-4 p-3 rounded-lg <?php echo $solved ? 'bg-emerald-500/10 border border-emerald-500/30' : ($unlocked ? 'bg-gray-800/50 border border-gray-700' : 'bg-gray-800/20 border border-gray-800'); ?>">
                        <span class="text-xs font-mono <?php echo $solved ? 'text-emerald-400' : 'text-gray-500'; ?>">#<?php echo $challenge['order_num']; ?></span>
                        <span class="flex-1 <?php echo $solved ? 'text-white' : ($unlocked ? 'text-gray-300' : 'text-gray-500'); ?>"><?php echo htmlspecialchars($challenge['title']); ?></span>
                        <span class="text-sm <?php echo $solved ? 'text-emerald-400' : ($unlocked ? 'text-gray-300' : 'text-gray-500'); ?>"><?php echo $challenge['points']; ?>pts</span>
                        <?php if ($solved): ?>
                            <span class="px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 text-xs font-medium">Solved</span>
                        <?php elseif ($unlocked): ?>
                            <span class="px-2 py-0.5 rounded-full bg-yellow-500/20 text-yellow-400 text-xs font-medium">Available</span>
                        <?php else: ?>
                            <span class="px-2 py-0.5 rounded-full bg-gray-700/50 text-gray-500 text-xs font-medium">Locked</span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <a href="<?php echo BASE_URL; ?>/student/challenges.php" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg text-sm font-medium transition-colors">
                Go to Challenges
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
        </div>
    </main>
</body>
</html>
