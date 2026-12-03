<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        redirect('login.php');
    }
}

function current_user(): string {
    return (string)($_SESSION['user_name'] ?? 'Administrator');
}
