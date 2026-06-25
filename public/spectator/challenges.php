<?php
/**
 * GradeCTF - Spectator Challenges View
 */

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/role.php';

init_session();
require_login();
require_role(['spectator', 'admin']);

$db = Database::getInstance();

$challenges = $db->fetchAll("SELECT * FROM challenges WHERE is_active = 1 ORDER BY order_num");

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

function difficulty_color($diff) {
    switch ($diff) {
        case 'easy': return 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30';
        case 'medium': return 'bg-yellow-500/20 text-yellow-400 border-yellow-500/30';
        case 'hard': return 'bg-red-500/20 text-red-400 border-red-500/30';
        default: return 'bg-gray-500/20 text-gray-400 border-gray-500/30';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Challenges - GradeCTF</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen">
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <main class="ml-64 p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-100">🏆 Challenges</h1>
            <p class="text-gray-400 mt-1">CTF Challenge Overview</p>
        </div>

        <?php if (empty($challenges)): ?>
            <p class="text-gray-400">No challenges available.</p>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($challenges as $challenge): ?>
                    <div class="bg-gray-900 border border-gray-700 rounded-xl p-6 hover:border-gray-600 transition-colors">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center gap-3">
                                <span class="text-emerald-400 font-mono font-bold text-lg">#<?php echo $challenge['order_num']; ?></span>
                                <h3 class="text-lg font-bold text-gray-100"><?php echo sanitize($challenge['title']); ?></h3>
                            </div>
                            <span class="px-3 py-1 text-xs font-semibold rounded-full border <?php echo difficulty_color($challenge['difficulty']); ?>">
                                <?php echo ucfirst($challenge['difficulty']); ?>
                            </span>
                        </div>
                        <div class="flex items-center gap-6 mb-3 text-sm">
                            <span class="text-emerald-400 font-semibold"><?php echo $challenge['points']; ?> pts</span>
                            <span class="text-gray-400">Solves: <?php echo $solve_map[$challenge['id']] ?? 0; ?></span>
                        </div>
                        <p class="text-gray-400 text-sm leading-relaxed"><?php echo nl2br(sanitize($challenge['description'])); ?></p>
                    </div>
                <?php endforeach; ?>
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
