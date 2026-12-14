<?php

declare(strict_types=1);

function is_logged_in(): bool
{
    return isset($_SESSION['member_id']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function current_member(): ?Member
{
    if (!is_logged_in()) {
        return null;
    }

    $member_id = (int) $_SESSION['member_id'];
    if ($member_id <= 0) {
        return null;
    }

    return Member::find_by_id($member_id);
}

function is_member(): bool
{
    $member = current_member();

    return $member !== null
        && in_array($member->role, ['member', 'admin'], true);
}

function require_member(): Member
{
    $member = current_member();

    if ($member === null) {
        unset($_SESSION['member_id']);
        header('Location: login.php');
        exit;
    }

    if (!in_array($member->role, ['member', 'admin'], true)) {
        http_response_code(403);
        exit('Member access required.');
    }

    return $member;
}

function is_admin(): bool
{
    $member = current_member();

    return $member !== null
        && $member->role === 'admin';
}

function require_admin(): void
{
    if (!is_admin()) {
        http_response_code(403);
        exit('Administrator access required.');
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . h(csrf_token()) . '">';
}

function require_valid_csrf(): void
{
    $submitted = $_POST['csrf_token'] ?? '';

    if (
        !is_string($submitted)
        || $submitted === ''
        || !hash_equals(csrf_token(), $submitted)
    ) {
        http_response_code(403);
        exit('Invalid or missing CSRF token.');
    }
}
