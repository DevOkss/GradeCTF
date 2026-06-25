<?php
/**
 * GradeCTF - Role Management
 */

function get_user_role(): ?string {
    return $_SESSION['role'] ?? null;
}

function is_admin(): bool {
    return get_user_role() === 'admin';
}

function is_teacher(): bool {
    return get_user_role() === 'teacher';
}

function is_student(): bool {
    return get_user_role() === 'student';
}

function is_spectator(): bool {
    return get_user_role() === 'spectator';
}

function require_role(array $roles) {
    $role = get_user_role();
    if (!$role || !in_array($role, $roles)) {
        flash_message('error', 'Access denied. Insufficient permissions.');
        redirect('/index.php');
    }
}
