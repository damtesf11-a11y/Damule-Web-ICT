<?php
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void {
    if (!current_user()) {
        flash('warning', 'Please sign in to continue.');
        redirect(BASE_URL . '/login.php');
    }
}
function require_role(array $roles): void {
    require_login();
    if (!in_array(current_user()['role'], $roles, true)) {
        http_response_code(403);
        exit('403 - You do not have permission to access this page.');
    }
}
