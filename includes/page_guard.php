
<?php

if (!function_exists('require_role')) {

    function require_role(array $allowedRoles): void {

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($_SESSION['user'])) {
            header('Location: Firstpage.html');
            exit;
        }

        if (!in_array($_SESSION['user']['role'], $allowedRoles, true)) {
            http_response_code(403);
            exit('Access denied.');
        }
    }

}
