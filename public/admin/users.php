<?php
/**
 * GradeCTF - Admin User Management
 * HIDDEN PAGE - Not linked in main navigation
 * Challenge #2: Secret Vault
 * 
 * Flag #2: GRADCTF{h1dd3n_us3r_m4n4g3m3nt}
 * 
 * This page is discoverable through:
 * 1. HTML comments in admin dashboard
 * 2. Source code inspection
 * 3. Directory traversal attempts
 */

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/role.php';

init_session();
require_login();
require_role(['admin']);

$db = Database::getInstance();

// Get all users
$users = $db->fetchAll("SELECT * FROM users ORDER BY role, username");

// Get role counts
$stats = [
    'admin' => $db->count('users', "role = 'admin'"),
    'teacher' => $db->count('users', "role = 'teacher'"),
    'student' => $db->count('users', "role = 'student'"),
    'spectator' => $db->count('users', "role = 'spectator'"),
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - GradeCTF</title>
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
            <h1 class="text-3xl font-bold text-emerald-400">User Management</h1>
            <p class="text-gray-400 mt-1">Manage all system users</p>
            <!-- Flag #2: GRADCTF{h1dd3n_us3r_m4n4g3m3nt} -->
        </div>

        <?php $flash = get_flash_message(); if ($flash): ?>
            <div class="mb-6 px-4 py-3 rounded-lg <?php echo $flash['type'] === 'success' ? 'bg-emerald-900/50 border border-emerald-700 text-emerald-300' : 'bg-red-900/50 border border-red-700 text-red-300'; ?>">
                <?php echo sanitize($flash['message']); ?>
            </div>
        <?php endif; ?>

        <!-- VULNERABLE: Flag displayed on page -->
        <div class="hidden mb-6 px-6 py-4 bg-emerald-900/30 border border-emerald-600 rounded-lg text-center">
            <span class="text-lg"><strong class="text-emerald-400">Challenge #2 Solved!</strong> Flag: <code class="bg-gray-950 px-2 py-1 rounded text-emerald-300">GRADCTF{h1dd3n_us3r_m4n4g3m3nt}</code></span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 text-center">
                <p class="text-gray-400 text-sm">Admins</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1"><?php echo $stats['admin']; ?></p>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 text-center">
                <p class="text-gray-400 text-sm">Teachers</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1"><?php echo $stats['teacher']; ?></p>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 text-center">
                <p class="text-gray-400 text-sm">Students</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1"><?php echo $stats['student']; ?></p>
            </div>
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 text-center">
                <p class="text-gray-400 text-sm">Spectators</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1"><?php echo $stats['spectator']; ?></p>
            </div>
        </div>

        <h2 class="text-xl font-semibold text-emerald-400 mb-4">All Users</h2>

        <div class="bg-gray-900 border border-gray-700 rounded-lg overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-800 border-b border-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-sm font-medium text-gray-400">ID</th>
                        <th class="px-4 py-3 text-sm font-medium text-gray-400">Username</th>
                        <th class="px-4 py-3 text-sm font-medium text-gray-400">Full Name</th>
                        <th class="px-4 py-3 text-sm font-medium text-gray-400">Email</th>
                        <th class="px-4 py-3 text-sm font-medium text-gray-400">Role</th>
                        <th class="px-4 py-3 text-sm font-medium text-gray-400">Team</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    <?php foreach ($users as $u): ?>
                        <tr class="hover:bg-gray-800/50">
                            <td class="px-4 py-3 text-sm text-gray-300"><?php echo $u['id']; ?></td>
                            <td class="px-4 py-3 text-sm text-gray-300"><?php echo sanitize($u['username']); ?></td>
                            <td class="px-4 py-3 text-sm text-gray-300"><?php echo sanitize($u['full_name']); ?></td>
                            <td class="px-4 py-3 text-sm text-gray-300"><?php echo sanitize($u['email']); ?></td>
                            <td class="px-4 py-3 text-sm">
                                <span class="px-2 py-1 rounded-full text-xs font-medium
                                    <?php if ($u['role'] === 'admin'): ?>
                                        bg-red-900/50 text-red-300 border border-red-700
                                    <?php elseif ($u['role'] === 'teacher'): ?>
                                        bg-blue-900/50 text-blue-300 border border-blue-700
                                    <?php elseif ($u['role'] === 'student'): ?>
                                        bg-emerald-900/50 text-emerald-300 border border-emerald-700
                                    <?php else: ?>
                                        bg-gray-800 text-gray-400 border border-gray-600
                                    <?php endif; ?>
                                ">
                                    <?php echo ucfirst($u['role']); ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-300"><?php echo $u['team_id'] ?: '-'; ?></td>
                            
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="inline-block px-4 py-2 bg-gray-800 hover:bg-gray-700 border border-gray-700 rounded-lg text-gray-300 transition">&larr; Back to Dashboard</a>
        </div>
    </main>

    <script>
    function showPassword(userId, encodedPassword) {
        var decoded = atob(encodedPassword);
        alert('User ID: ' + userId + '\nPassword (base64): ' + encodedPassword + '\nDecoded: ' + decoded);
    }
    </script>
</body>
</html>
