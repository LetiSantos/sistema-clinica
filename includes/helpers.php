<?php
// Funções reutilizadas pelas telas e pelo processamento dos formulários.
function h($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function flash(string $message, string $type = 'ok'): void {
    $_SESSION['flash'] = ['msg' => $message, 'type' => $type];
}

function fieldValue(?array $editing, string $name) {
    return $editing[$name] ?? '';
}

function onlyDigits(?string $value): string {
    return preg_replace('/\D/', '', (string)($value ?? ''));
}

function formatCpf(?string $value): string {
    $digits = onlyDigits($value);
    if (strlen($digits) !== 11) {
        return (string)($value ?? '');
    }
    return substr($digits, 0, 3) . '.' . substr($digits, 3, 3) . '.' . substr($digits, 6, 3) . '-' . substr($digits, 9, 2);
}

function formatCep(?string $value): string {
    $digits = onlyDigits($value);
    if (strlen($digits) !== 8) {
        return (string)($value ?? '');
    }
    return substr($digits, 0, 5) . '-' . substr($digits, 5, 3);
}

function formatTelefone(?string $value): string {
    $digits = onlyDigits($value);
    $len = strlen($digits);
    if ($len === 11) {
        return '(' . substr($digits, 0, 2) . ') ' . substr($digits, 2, 5) . '-' . substr($digits, 7, 4);
    }
    if ($len === 10) {
        return '(' . substr($digits, 0, 2) . ') ' . substr($digits, 2, 4) . '-' . substr($digits, 6, 4);
    }
    return (string)($value ?? '');
}

function isCpfField(string $field): bool {
    return $field === 'cpf' || str_ends_with($field, '_cpf');
}

function formatDisplayValue(string $field, $value): string {
    if ($value === null || $value === '') {
        return '—';
    }
    $str = (string)$value;
    if (isCpfField($field)) {
        return formatCpf($str);
    }
    if ($field === 'cep') {
        return formatCep($str);
    }
    if ($field === 'telefone') {
        return formatTelefone($str);
    }
    return $str;
}
