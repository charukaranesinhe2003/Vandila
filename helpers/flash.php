<?php

if (!function_exists('set_flash')) {
    function set_flash(string $type, string $message): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['flash_messages'][] = [
            'type' => $type,
            'message' => $message,
        ];
    }
}

if (!function_exists('get_flash_messages')) {
    function get_flash_messages(): array {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $messages = $_SESSION['flash_messages'] ?? [];
        unset($_SESSION['flash_messages']);
        return is_array($messages) ? $messages : [];
    }
}

if (!function_exists('has_flash_messages')) {
    function has_flash_messages(): bool {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return !empty($_SESSION['flash_messages']);
    }
}

if (!function_exists('render_flash_messages')) {
    function render_flash_messages(): void {
        foreach (get_flash_messages() as $flash) {
            $type = htmlspecialchars((string)($flash['type'] ?? 'info'), ENT_QUOTES, 'UTF-8');
            $message = htmlspecialchars((string)($flash['message'] ?? ''), ENT_QUOTES, 'UTF-8');
            if ($message === '') {
                continue;
            }
            echo '<div class="flash-message flash-' . $type . '">' . $message . '</div>';
        }
    }
}
