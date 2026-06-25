<?php
/**
 * GradeCTF - Landing Page
 * Team name entry → start challenges
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/role.php';

init_session();

// If already has a team in session, go to challenges
if (isset($_SESSION['team_id'])) {
    redirect('/student/challenges.php');
}

// If logged in as staff, go to their dashboard
if (is_authenticated()) {
    $role = get_user_role();
    switch ($role) {
        case 'admin':
            redirect('/admin/dashboard.php');
            break;
        case 'teacher':
            redirect('/teacher/dashboard.php');
            break;
        case 'spectator':
            redirect('/spectator/dashboard.php');
            break;
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $team_name = trim($_POST['team_name'] ?? '');

    if (strlen($team_name) < 2) {
        $error = 'Team name must be at least 2 characters.';
    } else {
        $db = Database::getInstance();

        // Check if team exists
        $team = $db->fetch("SELECT * FROM teams WHERE team_name = ?", [$team_name]);

        if (!$team) {
            // Auto-create new team
            $team_code = strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
            $team_id = $db->insert('teams', [
                'team_name'    => $team_name,
                'team_code'    => $team_code,
                'captain_id'   => null,
                'current_level'=> 1,
                'total_points' => 0,
                'is_active'    => 1
            ]);
            $team = $db->fetch("SELECT * FROM teams WHERE id = ?", [$team_id]);
        }

        // Set session and redirect to challenges
        $_SESSION['team_id'] = $team['id'];
        $_SESSION['team_name'] = $team['team_name'];

        redirect('/student/challenges.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GradeCTF - Cybersecurity Challenge</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-4xl mx-auto px-4 py-16 text-center">
        <div class="mb-12">
            <h1 class="text-6xl font-bold mb-4">
                GradeCTF
            </h1>
            <p class="text-2xl text-emerald-400 font-semibold mb-4">Cybersecurity Capture The Flag Challenge</p>
            <p class="text-lg text-gray-400 max-w-2xl mx-auto">
                Can you exploit the vulnerabilities in this school grading system?
                Five challenges await those brave enough to test their security skills.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-12 max-w-3xl mx-auto">
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 hover:border-emerald-400 transition-colors">
                <div class="text-2xl mb-2">💉</div>
                <h3 class="font-semibold text-emerald-400">SQL Injection</h3>
                <p class="text-sm text-gray-400">Bypass authentication with crafted inputs</p>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 hover:border-emerald-400 transition-colors">
                <div class="text-2xl mb-2">🔍</div>
                <h3 class="font-semibold text-emerald-400">Hidden Functions</h3>
                <p class="text-sm text-gray-400">Discover concealed admin functionality</p>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 hover:border-emerald-400 transition-colors">
                <div class="text-2xl mb-2">📝</div>
                <h3 class="font-semibold text-emerald-400">Grade Manipulation</h3>
                <p class="text-sm text-gray-400">Alter your grades through insecure endpoints</p>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 hover:border-emerald-400 transition-colors">
                <div class="text-2xl mb-2">💾</div>
                <h3 class="font-semibold text-emerald-400">Backup Discovery</h3>
                <p class="text-sm text-gray-400">Find exposed database backups</p>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 hover:border-emerald-400 transition-colors">
                <div class="text-2xl mb-2">🗄️</div>
                <h3 class="font-semibold text-emerald-400">Database Analysis</h3>
                <p class="text-sm text-gray-400">Extract data from misconfigured databases</p>
            </div>
        </div>

        <!-- Team Name Entry -->
        <div class="max-w-md mx-auto mb-8">
            <form method="POST" action="<?php echo BASE_URL; ?>/" class="space-y-4">
                <div>
                    <label for="team_name" class="block text-sm font-medium text-gray-300 mb-2">Enter your team name to begin</label>
                    <input type="text" id="team_name" name="team_name" required minlength="2"
                           placeholder="Team name"
                           value="<?php echo sanitize($_POST['team_name'] ?? ''); ?>"
                           class="w-full px-4 py-3 bg-gray-900 border border-gray-700 rounded-lg text-gray-100 placeholder-gray-500 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition-colors text-center text-lg">
                </div>
                <?php if ($error): ?>
                    <p class="text-red-400 text-sm"><?php echo sanitize($error); ?></p>
                <?php endif; ?>
                <button type="submit"
                        class="w-full py-3 bg-emerald-500 hover:bg-emerald-400 text-gray-950 font-bold rounded-lg transition-colors text-lg">
                    Start Challenges
                </button>
            </form>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="<?php echo BASE_URL; ?>/leaderboard.php"
               class="w-full sm:w-auto px-8 py-3 border border-gray-700 hover:border-gray-500 text-gray-100 font-semibold rounded-lg transition-colors">
                Leaderboard
            </a>
            <a href="<?php echo BASE_URL; ?>/login.php"
               class="w-full sm:w-auto px-8 py-3 border border-gray-800 hover:border-gray-700 text-gray-500 text-sm rounded-lg transition-colors">
                Staff Login
            </a>
        </div>
    </div>
</body>
</html>
