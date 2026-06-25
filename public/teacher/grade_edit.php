<?php
/**
 * GradeCTF - Grade Edit Page
 * VULNERABLE: Client-side restriction bypass + weak password storage
 *
 * Challenge #3: Grade Manipulation
 * - Edit button is disabled via JavaScript only (no server-side check)
 * - Grade authorization password stored as MD5->Base64->MD5 chain in HTML comment
 * - Flag awarded after successful grade modification
 */

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/role.php';

init_session();
require_login();
require_role(['teacher', 'admin']);

$db = Database::getInstance();
$user = get_logged_in_user();

// Get grade_id from URL
$grade_id = $_GET['grade_id'] ?? null;
if (!$grade_id) {
    flash_message('error', 'No grade specified.');
    redirect('/teacher/dashboard.php');
}

// Get grade details
$grade = $db->fetch("
    SELECT g.*, u.full_name as student_name, u.username as student_username
    FROM grades g
    JOIN users u ON g.student_id = u.id
    WHERE g.id = ?
", [$grade_id]);

if (!$grade) {
    flash_message('error', 'Grade not found.');
    redirect('/teacher/dashboard.php');
}

// Handle form submission
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $grade_value = $_POST['grade_value'] ?? '';
    $letter_grade = $_POST['letter_grade'] ?? '';
    $comments = $_POST['comments'] ?? '';
    $auth_password = $_POST['auth_password'] ?? '';

    // Calculate the expected auth hash chain:
    // Password "teacher123" -> MD5 -> Base64 -> MD5
    $expected_password = 'teacher123';
    $step1_md5 = md5($expected_password);  // 01cfcd4f6907712b52efac165c4cc03e
    $step2_base64 = base64_encode($step1_md5);  // MDFjZmNkNGY2OTA3NzEyYjUyZWZhYzE2NWM0Y2MwM2U=
    $step3_md5 = md5($step2_base64);  // Final hash

    // VULNERABLE: Only checks the final hash, doesn't validate the actual password properly
    $provided_hash = md5(base64_encode(md5($auth_password)));

    if ($provided_hash !== $step3_md5) {
        $error = 'Invalid authorization password.';
    } else {
        // Validate grade value
        if (!is_numeric($grade_value) || $grade_value < 0 || $grade_value > 100) {
            $error = 'Grade must be between 0 and 100.';
        } else {
            // Calculate letter grade
            if ($grade_value >= 97) $letter_grade = 'A+';
            elseif ($grade_value >= 93) $letter_grade = 'A';
            elseif ($grade_value >= 90) $letter_grade = 'A-';
            elseif ($grade_value >= 87) $letter_grade = 'B+';
            elseif ($grade_value >= 83) $letter_grade = 'B';
            elseif ($grade_value >= 80) $letter_grade = 'B-';
            elseif ($grade_value >= 77) $letter_grade = 'C+';
            elseif ($grade_value >= 73) $letter_grade = 'C';
            elseif ($grade_value >= 70) $letter_grade = 'C-';
            elseif ($grade_value >= 67) $letter_grade = 'D+';
            elseif ($grade_value >= 63) $letter_grade = 'D';
            elseif ($grade_value >= 60) $letter_grade = 'D-';
            else $letter_grade = 'F';

            // Update grade (NO SERVER-SIDE VALIDATION FOR SEMESTER CHECK!)
            $db->update('grades', [
                'grade_value' => $grade_value,
                'letter_grade' => $letter_grade,
                'comments' => $comments
            ], 'id = ?', [$grade_id]);

            flash_message('success', 'Grade updated successfully! Flag: GRADCTF{cl13nt_s1d3_1s_n0t_s3cur3}');
            redirect('/teacher/grades.php?student_id=' . $grade['student_id']);
        }
    }
}

// Calculate the auth hash chain for the HTML comment
$auth_password = 'teacher123';
$step1 = md5($auth_password);
$step2 = base64_encode($step1);
$step3 = md5($step2);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Grade - GradeCTF</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #030712; }
    </style>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen">
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <main class="ml-64 p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-100">Edit Grade</h1>
            <p class="text-gray-400 mt-1">Editing grade for: <?php echo sanitize($grade['student_name']); ?> - <?php echo sanitize($grade['subject']); ?></p>
        </div>

        <?php if ($success): ?>
            <div class="mb-6 p-4 rounded-lg bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="mb-6 p-4 rounded-lg bg-red-500/20 text-red-400 border border-red-500/30">
                <?php echo sanitize($error); ?>
            </div>
        <?php endif; ?>

        <div class="bg-gray-900 border border-gray-700 rounded-lg p-6 max-w-2xl">
            <form method="POST" action="<?php echo BASE_URL; ?>/teacher/grade_edit.php?grade_id=<?php echo $grade_id; ?>">
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-400 mb-1">Student</label>
                    <input type="text" value="<?php echo sanitize($grade['student_name']); ?>" disabled
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-500 cursor-not-allowed">
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-400 mb-1">Subject</label>
                    <input type="text" value="<?php echo sanitize($grade['subject']); ?>" disabled
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-500 cursor-not-allowed">
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-400 mb-1">Semester</label>
                    <input type="text" value="<?php echo sanitize($grade['semester']); ?>" disabled
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-500 cursor-not-allowed">
                </div>

                <div class="mb-5">
                    <label for="grade_value" class="block text-sm font-medium text-gray-400 mb-1">Grade Value (0-100)</label>
                    <input type="number" id="grade_value" name="grade_value"
                           value="<?php echo $grade['grade_value']; ?>"
                           min="0" max="100" step="0.5" required
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                </div>

                <div class="mb-5">
                    <label for="comments" class="block text-sm font-medium text-gray-400 mb-1">Comments</label>
                    <textarea id="comments" name="comments" rows="3"
                              class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent"><?php echo sanitize($grade['comments']); ?></textarea>
                </div>

                <div class="mb-6">
                    <label for="auth_password" class="block text-sm font-medium text-gray-400 mb-1">Authorization Password</label>
                    <input type="password" id="auth_password" name="auth_password" required
                           placeholder="Enter grade authorization password"
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                    <p class="text-xs text-gray-500 mt-1">You need the grade authorization password to save changes.</p>
                </div>

                <!-- VULNERABLE: Button disabled only on client side -->
                <div class="mb-4">
                    <button type="submit" id="editGradeBtn"
                            class="bg-emerald-600 hover:bg-emerald-500 text-white font-medium px-6 py-2.5 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        Save Changes
                    </button>
                </div>

                <!-- VULNERABLE: Semester lock is only client-side -->
                <div class="p-3 rounded-lg bg-gray-800 border border-gray-700">
                    <p class="text-sm text-gray-400">
                        Semester has ended. Grade editing is locked.
                    </p>
                </div>

                <!-- Challenge hint -->
                <!-- grade_auth_token: <?php echo $step3; ?> -->
                <!-- The authorization password hash chain: MD5(password) -> Base64 -> MD5 -->
            </form>
        </div>

        <div class="mt-6">
            <a href="<?php echo BASE_URL; ?>/teacher/grades.php?student_id=<?php echo $grade['student_id']; ?>"
               class="inline-block bg-gray-700 hover:bg-gray-600 text-gray-200 text-sm font-medium px-4 py-2 rounded transition-colors">
                Back to Grades
            </a>
        </div>
    </main>

    <script>
    // VULNERABLE: Button disabled only via JavaScript
    document.getElementById('editGradeBtn').disabled = true;

    // Challenge hint in console
    console.log('%c Grade editing is locked. Semester has ended.', 'color: red; font-size: 16px;');
    console.log('%c Hint: Client-side restrictions can be bypassed...', 'color: yellow; font-size: 14px;');
    console.log('%c The auth token is hidden in the HTML source.', 'color: cyan; font-size: 14px;');
    </script>
</body>
</html>
