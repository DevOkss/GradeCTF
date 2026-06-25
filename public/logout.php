<?php
/**
 * GradeCTF - Logout / Exit Team
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

init_session();

// If student (team session only), just clear team data
if (isset($_SESSION['team_id']) && !isset($_SESSION['user_id'])) {
    unset($_SESSION['team_id'], $_SESSION['team_name']);
    header('Location: ' . BASE_URL . '/?loggedout=1');
    exit;
}

// Staff logout - full session destroy
logout_user();
header('Location: ' . BASE_URL . '/login.php?loggedout=1');
exit;
