<?php
/**
 * GradeCTF - Student Challenge Board
 * Sequential challenge progression - team-based, no user login required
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

// Handle flag submission
$success_msg = null;
$error_msg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['flag'])) {
    $challenge_id = (int)($_POST['challenge_id'] ?? 0);
    $submitted_flag = trim($_POST['flag'] ?? '');

    $challenge = $db->fetch("SELECT * FROM challenges WHERE id = ? AND is_active = 1", [$challenge_id]);

    if (!$challenge) {
        $error_msg = 'Challenge not found.';
    } elseif ($challenge['order_num'] > $team['current_level']) {
        $error_msg = 'Challenge not yet unlocked.';
    } else {
        // Check for duplicate submission (by team)
        $existing = $db->fetch(
            "SELECT id FROM submissions WHERE team_id = ? AND challenge_id = ? AND is_correct = 1",
            [$_SESSION['team_id'], $challenge_id]
        );

        if ($existing) {
            $success_msg = 'Your team already solved this challenge!';
        } else {
            $is_correct = ($submitted_flag === $challenge['flag']);

            $db->insert('submissions', [
                'user_id'         => null,
                'team_id'         => $_SESSION['team_id'],
                'challenge_id'    => $challenge_id,
                'submitted_flag'  => $submitted_flag,
                'is_correct'      => $is_correct ? 1 : 0,
                'points_awarded'  => $is_correct ? $challenge['points'] : 0,
                'ip_address'      => $_SERVER['REMOTE_ADDR']
            ]);

            if ($is_correct) {
                $new_level = $challenge['order_num'] + 1;
                $db->update('teams',
                    ['current_level' => $new_level, 'total_points' => $team['total_points'] + $challenge['points']],
                    'id = ?',
                    [$_SESSION['team_id']]
                );

                recalculate_leaderboard();

                // Refresh team data
                $team = $db->fetch("SELECT * FROM teams WHERE id = ?", [$_SESSION['team_id']]);

                $success_msg = "Correct! Flag accepted! +{$challenge['points']} points";
            } else {
                $error_msg = 'Incorrect flag. Try again.';
            }
        }
    }
}

// Get all challenges with solve status
$challenges = $db->fetchAll("SELECT * FROM challenges WHERE is_active = 1 ORDER BY order_num");

// Get team's solved challenges
$solved = $db->fetchAll(
    "SELECT challenge_id FROM submissions WHERE team_id = ? AND is_correct = 1",
    [$_SESSION['team_id']]
);
$solved_ids = array_column($solved, 'challenge_id');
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
            <h1 class="text-3xl font-bold text-white mb-1">Challenge Board</h1>
            <p class="text-gray-400">Team: <?php echo htmlspecialchars($team['team_name']); ?> | Level: <?php echo $team['current_level']; ?>/5</p>
        </div>

        <?php if (isset($success_msg)): ?>
            <div class="mb-6 p-4 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 flex items-center gap-3">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <?php echo htmlspecialchars($success_msg); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error_msg)): ?>
            <div class="mb-6 p-4 rounded-lg bg-red-500/10 border border-red-500/30 text-red-400 flex items-center gap-3">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <?php echo htmlspecialchars($error_msg); ?>
            </div>
        <?php endif; ?>

        <div class="space-y-6">
            <?php foreach ($challenges as $challenge): ?>
                <?php
                $solved = in_array($challenge['id'], $solved_ids);
                $unlocked = $challenge['order_num'] <= $team['current_level'];
                ?>
                <div class="bg-gray-900 border border-gray-700 rounded-xl p-6 <?php echo $solved ? 'border-emerald-500/30' : ($unlocked ? '' : 'opacity-50'); ?>">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-mono text-gray-500">#<?php echo $challenge['order_num']; ?></span>
                            <h3 class="text-xl font-bold text-white"><?php echo htmlspecialchars($challenge['title']); ?></h3>
                            <?php
                            $difficulty_colors = [
                                'easy'   => 'bg-emerald-500/20 text-emerald-400',
                                'medium' => 'bg-yellow-500/20 text-yellow-400',
                                'hard'   => 'bg-red-500/20 text-red-400',
                            ];
                            $diff_class = $difficulty_colors[$challenge['difficulty']] ?? 'bg-gray-500/20 text-gray-400';
                            ?>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $diff_class; ?>">
                                <?php echo ucfirst(htmlspecialchars($challenge['difficulty'])); ?>
                            </span>
                        </div>
                        <span class="text-sm font-bold text-emerald-400"><?php echo $challenge['points']; ?> points</span>
                    </div>

                    <div class="prose prose-invert prose-sm max-w-none mb-4 text-gray-300">
                        <?php echo $challenge['description']; ?>
                    </div>

                    <?php if ($challenge['hint']): ?>
                        <div class="mb-4 p-3 rounded-lg bg-gray-800/50 border border-gray-700 text-sm">
                            <span class="font-semibold text-gray-300">Hint:</span>
                            <span class="text-gray-400"><?php echo htmlspecialchars($challenge['hint']); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if ($solved): ?>
                        <div class="flex items-center gap-2 text-emerald-400 font-medium">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Challenge Solved!
                        </div>
                    <?php elseif ($unlocked): ?>
                        <form method="POST" action="<?php echo BASE_URL; ?>/student/challenges.php" class="flag-form flex gap-3">
                            <input type="hidden" name="challenge_id" value="<?php echo $challenge['id']; ?>">
                            <input
                                type="text"
                                name="flag"
                                placeholder="GRADCTF{...}"
                                required
                                class="flag-input flex-1 bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 text-sm font-mono"
                            >
                            <button type="submit" class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg text-sm font-medium transition-colors">
                                Submit Flag
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="flex items-center gap-2 text-gray-500 text-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            Complete challenge #<?php echo $challenge['order_num'] - 1; ?> to unlock
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-8 flex gap-4">
            <a href="<?php echo BASE_URL; ?>/leaderboard.php" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-lg text-sm font-medium border border-gray-700 transition-colors">
                View Leaderboard
            </a>
        </div>
    </main>

    <script>
    document.querySelectorAll('.flag-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            const input = this.querySelector('.flag-input');
            if (!input.value.startsWith('GRADCTF{')) {
                e.preventDefault();
                alert('Flags must start with GRADCTF{');
            }
        });
    });
    </script>
</body>
</html>
