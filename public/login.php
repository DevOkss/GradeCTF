<?php
/**
 * GradeCTF - Login Page
 * VULNERABLE: SQL Injection + Information Disclosure
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/role.php';

init_session();

$error = '';
$success = '';

// Handle logout message
if (isset($_GET['loggedout'])) {
    $success = 'You have been logged out successfully.';
}

// Handle expired session
if (isset($_GET['expired'])) {
    $error = 'Your session has expired. Please login again.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        try {
            $db = Database::getInstance()->getConnection();

            // VULNERABLE: SQL Injection - string concatenation instead of prepared statement
            // Compares against password_plain (base64) instead of using password_verify()
           
            $encoded_password = base64_encode($password);

            $sql = "SELECT * FROM users WHERE username = '$username' AND password_plain = '$encoded_password'";
            $stmt = $db->query($sql);
            $user = $stmt->fetch();

            if ($user) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['password'] = md5(base64_decode($user['password_plain']));

                // VULNERABLE: Store credentials in cookie (base64 encoded, not encrypted)
                $cookie_data = base64_encode(json_encode([
                    'user_id' => $user['id'],
                    'username' => $user['username'],
                    'role' => $user['role'],
                    'password' => md5(base64_decode($user['password_plain'])),
                    'theme' => 'dark'
                ]));
                setcookie('user_prefs', $cookie_data, time() + 3600, '/');

                // Log activity
                $db->exec("INSERT INTO submissions (user_id, challenge_id, submitted_flag, is_correct, points_awarded, ip_address) 
                          VALUES ({$user['id']}, 1, 'login', 1, 0, '{$_SERVER['REMOTE_ADDR']}')");

                // Redirect based on role (students use team name on landing page, not login)
                switch ($user['role']) {
                    case 'admin':
                        redirect('/admin/dashboard.php');
                        break;
                    case 'teacher':
                        redirect('/teacher/dashboard.php');
                        break;
                    case 'spectator':
                        redirect('/spectator/dashboard.php');
                        break;
                    default:
                        redirect('/index.php');
                }
            } else {
                // VULNERABLE: Information Disclosure - reveal too much in error messages
                $error = "Authentication failed for user: " . htmlspecialchars($username);
            }
        } catch (PDOException $e) {
            // VULNERABLE: Full error disclosure - reveals SQL syntax, server info, file paths
            $error = "Login System Error:\n";
            $error .= "========================\n";
            $error .= "Error: " . $e->getMessage() . "\n";
            $error .= "File: " . $e->getFile() . "\n";
            $error .= "Line: " . $e->getLine() . "\n";
            $error .= "Server: " . php_uname('s') . " " . php_uname('r') . "\n";
            $error .= "PHP Version: " . phpversion() . "\n";
            $error .= "Database: MySQL " . phpversion() . "\n";
            $error .= "========================\n";
            $flag = base64_encode("GRADCTF{sql_1nj3ct10n_1s_st1ll_d4ng3r0us}");
            $error .= "Flag: ".base64_encode("CASIPONG GWAPO! JOKE ".$flag);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GradeCTF</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        dark: {
                            950: '#030712',
                            900: '#111827',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md mx-auto px-4">
        <div class="bg-gray-900 border border-gray-700 rounded-xl p-8 shadow-2xl">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold mb-2"> Login</h1>
                <p class="text-gray-400">Welcome back to GradeCTF</p>
            </div>

            <?php if ($success): ?>
                <div class="bg-emerald-500/10 border border-emerald-500 text-emerald-400 px-4 py-3 rounded-lg mb-6 text-center">
                    <?php echo sanitize($success); ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="bg-red-500/10 border border-red-500 rounded-lg mb-6 p-4">
                    <p class="text-red-400 font-semibold mb-2"> Error</p>
                    <pre class="text-red-300 text-sm whitespace-pre-wrap break-words font-mono bg-gray-950 rounded p-3"><?php echo htmlspecialchars($error); ?></pre>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo BASE_URL; ?>/login.php" class="space-y-5">
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-300 mb-1">Username</label>
                    <input type="text" id="username" name="username" required
                           placeholder="Enter your username"
                           value="<?php echo sanitize($_POST['username'] ?? ''); ?>"
                           class="w-full px-4 py-2.5 bg-gray-800 border border-gray-700 rounded-lg text-gray-100 placeholder-gray-500 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition-colors">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-1">Password</label>
                    <input type="password" id="password" name="password" required
                           placeholder="Enter your password"
                           class="w-full px-4 py-2.5 bg-gray-800 border border-gray-700 rounded-lg text-gray-100 placeholder-gray-500 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition-colors">
                </div>

                <button type="submit"
                        class="w-full py-3 bg-emerald-500 hover:bg-emerald-400 text-gray-950 font-bold rounded-lg transition-colors">
                    Login
                </button>
            </form>

            <div class="mt-6 text-center">
                <p>
                    <a href="<?php echo BASE_URL; ?>/index.php" class="text-gray-500 hover:text-gray-300 text-sm">← Back to Home</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
