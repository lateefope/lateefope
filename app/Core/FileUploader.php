<?php
declare(strict_types=1);

namespace App\Core;

final class FileUploader
{
    private const ALLOWED = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public static function image(array $file, string $dir): string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || ($file['size'] ?? 0) > 3_000_000) {
            throw new \RuntimeException('Invalid upload');
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(self::ALLOWED[$mime])) {
            throw new \RuntimeException('Unsupported image type');
        }
        $image = match ($mime) {
            'image/jpeg' => imagecreatefromjpeg($file['tmp_name']),
            'image/png' => imagecreatefrompng($file['tmp_name']),
            'image/webp' => imagecreatefromwebp($file['tmp_name']),
        };
        $name = bin2hex(random_bytes(16)) . '.webp';
        is_dir($dir) || mkdir($dir, 0775, true);
        imagewebp($image, rtrim($dir, '/') . '/' . $name, 82);
        imagedestroy($image);
        return $name;
    }
}
