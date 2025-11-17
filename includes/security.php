<?php
declare(strict_types=1);

// Security helpers: CSRF, sanitization, and file uploads

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_validate(?string $token): bool
{
    return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function sanitize_str(?string $value): string
{
    if ($value === null) return '';
    return trim(filter_var($value, FILTER_UNSAFE_RAW, FILTER_FLAG_STRIP_LOW | FILTER_FLAG_STRIP_HIGH));
}

function sanitize_array(array $data): array
{
    foreach ($data as $k => $v) {
        if (is_string($v)) {
            $data[$k] = sanitize_str($v);
        }
    }
    return $data;
}

function handle_upload(array $file, string $targetDir = __DIR__ . '/../uploads', array $allowedMime = ['image/jpeg','image/png','image/gif'], int $maxSize = 5_000_000): array
{
    try {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Upload failed');
        }
        if (!is_dir($targetDir)) {
            if (!mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
                throw new RuntimeException('Cannot create uploads directory');
            }
        }
        if ($file['size'] > $maxSize) {
            throw new RuntimeException('File too large');
        }
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        if (!in_array($mime, $allowedMime, true)) {
            throw new RuntimeException('Invalid file type');
        }
        $ext = match ($mime) {
            'image/jpeg' => '.jpg',
            'image/png' => '.png',
            'image/gif' => '.gif',
            default => ''
        };
        $basename = bin2hex(random_bytes(16)) . $ext;
        $targetPath = rtrim($targetDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $basename;
        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            throw new RuntimeException('Failed to move uploaded file');
        }
        // Return web path relative to project root
        return ['success' => true, 'path' => 'uploads/' . $basename];
    } catch (Throwable $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

?>