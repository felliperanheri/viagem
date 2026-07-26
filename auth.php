<?php
require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in() {
    return !empty($_SESSION['logged_in']);
}

function require_login_page() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function require_login_api() {
    if (!is_logged_in()) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => 'Sessao expirada. Faca login novamente.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
}
