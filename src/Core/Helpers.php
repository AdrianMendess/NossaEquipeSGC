<?php

declare(strict_types=1);

function csrf(): string
{
    $token = $_SESSION['csrf'] ?? '';
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars($token) . '">';
}

function old_error(string $field): string
{
    static $errors = null;
    if ($errors === null) {
        $errors = $_SESSION['validation_errors'] ?? [];
        unset($_SESSION['validation_errors']);
    }
    return $errors[$field][0]['message'] ?? '';
}

function old(string $field): string
{
    static $input = null;
    if ($input === null) {
        $input = $_SESSION['old_input'] ?? [];
        unset($_SESSION['old_input']);
    }
    return htmlspecialchars($input[$field] ?? '');
}

function flash(string $key): mixed
{
    $value = $_SESSION[$key] ?? null;
    unset($_SESSION[$key]);
    return $value;
}

function formatarDocumento(?string $doc): string
{
    if ($doc === null || $doc === '') {
        return '-';
    }

    if (strlen($doc) === 11) {
        return (string) preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $doc);
    }

    if (strlen($doc) === 14) {
        return (string) preg_replace('/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/', '$1.$2.$3/$4-$5', $doc);
    }

    return $doc;
}

function formatarTelefone(?string $tel): string
{
    if ($tel === null || $tel === '') {
        return '-';
    }

    if (strlen($tel) === 11) {
        return (string) preg_replace('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3', $tel);
    }

    if (strlen($tel) === 10) {
        return (string) preg_replace('/(\d{2})(\d{4})(\d{4})/', '($1) $2-$3', $tel);
    }

    return $tel;
}
