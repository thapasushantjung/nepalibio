<?php
/**
 * CSRF Helper Functions
 */

function csrf_token(): string
{
    return App\Core\App::getInstance()->session()->csrfToken();
}

function csrf_field(): string
{
    $token = csrf_token();
    return '<input type="hidden" name="_csrf_token" value="' . htmlspecialchars($token) . '">';
}

function verify_csrf(): bool
{
    $token = $_POST['_csrf_token'] ?? '';
    return App\Core\App::getInstance()->session()->verifyCsrf($token);
}
