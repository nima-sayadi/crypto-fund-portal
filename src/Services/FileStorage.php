<?php

declare(strict_types=1);

namespace App\Services;

use App\Http\HttpException;
use App\Http\ValidationException;
use finfo;

/**
 * Stores uploads in storage/uploads/<bucket>/ — outside the web root, so an
 * uploaded file can never be executed. The type is detected from the file's
 * content, and files get random names. Files are served by FileController after
 * an access check.
 */
final class FileStorage
{
    public const RECEIPTS = 'receipts';
    public const ATTACHMENTS = 'attachments';

    /** Name pattern of stored files (also used to validate download requests). */
    public const NAME_PATTERN = '/^[a-f0-9]{32}\.[a-z0-9]{2,4}$/';

    /**
     * Store the uploaded file in $_FILES[$field], if one was sent.
     *
     * @param array<string,string> $allowedTypes MIME type => extension
     * @return ?string stored file name, or null when no file was uploaded
     */
    public function storeUpload(string $field, string $bucket, array $allowedTypes): ?string
    {
        $file = $_FILES[$field] ?? null;
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $maxBytes = (int) config('uploads.max_kb', 5120) * 1024;
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE || $file['size'] > $maxBytes) {
            throw new ValidationException(sprintf('حجم فایل نباید بیشتر از %d کیلوبایت باشد.', $maxBytes / 1024));
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new ValidationException('بارگذاری فایل با خطا مواجه شد. دوباره تلاش کنید.');
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset($allowedTypes[$mime])) {
            throw new ValidationException('فرمت فایل مجاز نیست. فرمت های مجاز: ' . implode('، ', array_unique($allowedTypes)));
        }

        $name = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];
        if (!move_uploaded_file($file['tmp_name'], $this->path($bucket, $name))) {
            throw new \RuntimeException('Could not move uploaded file into storage.');
        }

        return $name;
    }

    public function path(string $bucket, string $name): string
    {
        if (!in_array($bucket, [self::RECEIPTS, self::ATTACHMENTS], true) || !preg_match(self::NAME_PATTERN, $name)) {
            throw new HttpException(404);
        }

        return base_path("storage/uploads/$bucket/$name");
    }

    public function delete(string $bucket, ?string $name): void
    {
        if ($name !== null && preg_match(self::NAME_PATTERN, $name)) {
            @unlink($this->path($bucket, $name));
        }
    }

    /** Stream a stored file to the browser and stop. */
    public function send(string $bucket, string $name, ?string $downloadName = null): never
    {
        $path = $this->path($bucket, $name);
        if (!is_file($path)) {
            throw new HttpException(404);
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path) ?: 'application/octet-stream';
        $inline = in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'], true);
        $filename = $downloadName ?? $name;

        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($path));
        header('X-Content-Type-Options: nosniff');
        header("Content-Security-Policy: default-src 'none'; img-src 'self'; style-src 'unsafe-inline'; sandbox");
        header('Cache-Control: private, max-age=3600');
        header(sprintf(
            'Content-Disposition: %s; filename="%s"; filename*=UTF-8\'\'%s',
            $inline ? 'inline' : 'attachment',
            preg_replace('/[^A-Za-z0-9._-]/', '_', $filename),
            rawurlencode($filename)
        ));
        readfile($path);
        exit;
    }
}
