<?php
/**
 * GradeCTF - Sidebar Navigation
 * Role-adaptive sidebar (admin/teacher/spectator use login, students use team session)
 */

$role = $_SESSION['role'] ?? null;
$username = $_SESSION['username'] ?? null;
$team_name = $_SESSION['team_name'] ?? null;
$current_page = basename($_SERVER['PHP_SELF']);
$is_student = isset($_SESSION['team_id']) && !isset($_SESSION['user_id']);
?>
<aside class="fixed left-0 top-0 w-64 h-full bg-gray-900 border-r border-gray-800 flex flex-col z-50">
    <!-- Logo & User Info -->
    <div class="p-5 border-b border-gray-800">
        <h2 class="text-xl font-bold text-emerald-400 mb-3">GradeCTF</h2>
        <?php if ($is_student): ?>
            <p class="text-gray-100 text-sm font-medium"><?php echo sanitize($team_name); ?></p>
            <span class="inline-block mt-1 px-2 py-0.5 text-xs font-semibold rounded-full bg-emerald-500/20 text-emerald-400">
                Team
            </span>
        <?php elseif ($username): ?>
            <p class="text-gray-100 text-sm font-medium"><?php echo sanitize($username); ?></p>
            <span class="inline-block mt-1 px-2 py-0.5 text-xs font-semibold rounded-full
                <?php echo $role === 'admin' ? 'bg-red-500/20 text-red-400' :
                           ($role === 'teacher' ? 'bg-blue-500/20 text-blue-400' :
                           'bg-gray-500/20 text-gray-400'); ?>">
                <?php echo ucfirst($role); ?>
            </span>
        <?php endif; ?>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 py-4 overflow-y-auto">
        <?php if ($is_student): ?>
            <!-- Student: team-based, no login -->
            <a href="<?php echo BASE_URL; ?>/student/dashboard.php"
               class="flex items-center gap-3 px-5 py-3 text-sm text-gray-100 hover:bg-gray-800 transition-colors
                      <?php echo $current_page === 'dashboard.php' ? 'bg-gray-800/50' : ''; ?>">
                Dashboard
            </a>
            <a href="<?php echo BASE_URL; ?>/student/challenges.php"
               class="flex items-center gap-3 px-5 py-3 text-sm text-gray-100 hover:bg-gray-800 transition-colors
                      <?php echo $current_page === 'challenges.php' ? 'bg-gray-800/50' : ''; ?>">
                Challenges
            </a>
            <a href="<?php echo BASE_URL; ?>/leaderboard.php"
               class="flex items-center gap-3 px-5 py-3 text-sm text-gray-100 hover:bg-gray-800 transition-colors">
                Leaderboard
            </a>

        <?php elseif ($role === 'admin'): ?>
            <a href="<?php echo BASE_URL; ?>/admin/dashboard.php"
               class="flex items-center gap-3 px-5 py-3 text-sm text-gray-100 hover:bg-gray-800 transition-colors
                      <?php echo $current_page === 'dashboard.php' ? 'bg-gray-800/50' : ''; ?>">
                Dashboard
            </a>
            <a href="<?php echo BASE_URL; ?>/admin/users.php"
               class="flex items-center gap-3 px-5 py-3 text-sm text-gray-100 hover:bg-gray-800 transition-colors
                      <?php echo $current_page === 'users.php' ? 'bg-gray-800/50' : ''; ?>">
                Users
            </a>
            <a href="<?php echo BASE_URL; ?>/admin/grades.php"
               class="flex items-center gap-3 px-5 py-3 text-sm text-gray-100 hover:bg-gray-800 transition-colors
                      <?php echo $current_page === 'grades.php' ? 'bg-gray-800/50' : ''; ?>">
                Grades
            </a>
            <a href="<?php echo BASE_URL; ?>/admin/challenges.php"
               class="flex items-center gap-3 px-5 py-3 text-sm text-gray-100 hover:bg-gray-800 transition-colors
                      <?php echo $current_page === 'challenges.php' ? 'bg-gray-800/50' : ''; ?>">
                Challenges
            </a>
            <a href="<?php echo BASE_URL; ?>/admin/submissions.php"
               class="flex items-center gap-3 px-5 py-3 text-sm text-gray-100 hover:bg-gray-800 transition-colors
                      <?php echo $current_page === 'submissions.php' ? 'bg-gray-800/50' : ''; ?>">
                Submissions
            </a>
            <a href="<?php echo BASE_URL; ?>/leaderboard.php"
               class="flex items-center gap-3 px-5 py-3 text-sm text-gray-100 hover:bg-gray-800 transition-colors">
                Leaderboard
            </a>

        <?php elseif ($role === 'teacher'): ?>
            <a href="<?php echo BASE_URL; ?>/teacher/dashboard.php"
               class="flex items-center gap-3 px-5 py-3 text-sm text-gray-100 hover:bg-gray-800 transition-colors
                      <?php echo $current_page === 'dashboard.php' ? 'bg-gray-800/50' : ''; ?>">
                Dashboard
            </a>
            <a href="<?php echo BASE_URL; ?>/teacher/grades.php"
               class="flex items-center gap-3 px-5 py-3 text-sm text-gray-100 hover:bg-gray-800 transition-colors
                      <?php echo $current_page === 'grades.php' ? 'bg-gray-800/50' : ''; ?>">
                Grades
            </a>
            <a href="<?php echo BASE_URL; ?>/leaderboard.php"
               class="flex items-center gap-3 px-5 py-3 text-sm text-gray-100 hover:bg-gray-800 transition-colors">
                Leaderboard
            </a>

        <?php elseif ($role === 'spectator'): ?>
            <a href="<?php echo BASE_URL; ?>/spectator/dashboard.php"
               class="flex items-center gap-3 px-5 py-3 text-sm text-gray-100 hover:bg-gray-800 transition-colors
                      <?php echo $current_page === 'dashboard.php' ? 'bg-gray-800/50' : ''; ?>">
                Dashboard
            </a>
            <a href="<?php echo BASE_URL; ?>/spectator/teams.php"
               class="flex items-center gap-3 px-5 py-3 text-sm text-gray-100 hover:bg-gray-800 transition-colors
                      <?php echo $current_page === 'teams.php' ? 'bg-gray-800/50' : ''; ?>">
                Teams
            </a>
            <a href="<?php echo BASE_URL; ?>/spectator/challenges.php"
               class="flex items-center gap-3 px-5 py-3 text-sm text-gray-100 hover:bg-gray-800 transition-colors
                      <?php echo $current_page === 'challenges.php' ? 'bg-gray-800/50' : ''; ?>">
                Challenges
            </a>
            <a href="<?php echo BASE_URL; ?>/leaderboard.php"
               class="flex items-center gap-3 px-5 py-3 text-sm text-gray-100 hover:bg-gray-800 transition-colors">
                Leaderboard
            </a>
        <?php endif; ?>
    </nav>

    <!-- Logout / Exit -->
    <div class="p-4 border-t border-gray-800">
        <?php if ($is_student): ?>
            <a href="<?php echo BASE_URL; ?>/logout.php"
               class="flex items-center gap-3 px-5 py-3 text-sm text-red-400 hover:bg-gray-800 hover:text-red-300 rounded transition-colors">
                Exit Team
            </a>
        <?php else: ?>
            <a href="<?php echo BASE_URL; ?>/logout.php"
               class="flex items-center gap-3 px-5 py-3 text-sm text-red-400 hover:bg-gray-800 hover:text-red-300 rounded transition-colors">
                Logout
            </a>
        <?php endif; ?>
    </div>
</aside>
