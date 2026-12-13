<?php
session_start();
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function field(string $key): string { return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : ''; }
function studentData(): array {
    return ['name'=>field('name'), 'email'=>field('email'), 'phone'=>field('phone') ?: null, 'department'=>field('department')];
}
function validateStudent(array $d): array {
    $errors = [];
    if ($d['name'] === '' || strlen($d['name']) > 100) $errors[] = 'Name is required (maximum 100 bytes).';
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || strlen($d['email']) > 150) $errors[] = 'Enter a valid email (maximum 150 bytes).';
    if ($d['phone'] !== null && (strlen($d['phone']) > 30 || !preg_match('/^[0-9+() .-]+$/', $d['phone']))) $errors[] = 'Enter a valid phone number.';
    if ($d['department'] === '' || strlen($d['department']) > 100) $errors[] = 'Department is required (maximum 100 bytes).';
    return $errors;
}
function token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrfField(): void { echo '<input type="hidden" name="csrf" value="'.e(token()).'">'; }
function requirePost(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('POST required.'); }
    if (!is_string($_POST['csrf'] ?? null) || !hash_equals(token(), $_POST['csrf'])) { http_response_code(403); exit('Invalid request token.'); }
}
function redirect(string $url): void { header('Location: '.$url, true, 303); exit; }
function flash(string $message): void { $_SESSION['flash'] = $message; }
function pageStart(string $title): void {
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'.e($title).'</title><link rel="stylesheet" href="style.css"></head><body><main><h1>'.e($title).'</h1>';
    if (isset($_SESSION['flash'])) { echo '<p class="notice">'.e($_SESSION['flash']).'</p>'; unset($_SESSION['flash']); }
}
function pageEnd(): void { echo '</main></body></html>'; }
function studentForm(string $action, array $data = [], array $errors = []): void {
    foreach ($errors as $error) echo '<p class="error">'.e($error).'</p>';
    echo '<form method="post" action="'.e($action).'">'; csrfField();
    if (isset($data['id'])) echo '<input type="hidden" name="id" value="'.e($data['id']).'">';
    foreach (['name'=>'Name','email'=>'Email','phone'=>'Phone','department'=>'Department'] as $key=>$label) {
        echo '<label>'.e($label).'<input name="'.$key.'" type="'.($key === 'email' ? 'email' : 'text').'" value="'.e($data[$key] ?? '').'" '.($key !== 'phone' ? 'required' : '').'></label>';
    }
    echo '<button type="submit">Save student</button></form>';
}
function safeError(PDOException $ex): string {
    if (($ex->errorInfo[1] ?? null) === 1062) return 'This email is already registered.';
    error_log('Student system database operation failed.');
    return 'Database operation failed. Please try again.';
}
function idFrom(int $source): int {
    $id = filter_input($source, 'id', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
    if (!$id) { http_response_code(400); exit('Invalid student ID.'); }
    return $id;
}
