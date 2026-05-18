<?php
declare(strict_types=1);

namespace App\Core;

final class RateLimiter
{
    public static function tooMany(string $key, int $max = 60, int $seconds = 60): bool
    {
        $file = dirname(__DIR__, 2) . '/storage/cache/rl_' . hash('sha256', $key) . '.json';
        $now = time();
        $hits = is_file($file) ? json_decode((string) file_get_contents($file), true) : [];
        $hits = array_values(array_filter($hits ?: [], fn ($ts) => $ts > $now - $seconds));
        $hits[] = $now;
        file_put_contents($file, json_encode($hits, JSON_THROW_ON_ERROR), LOCK_EX);
        return count($hits) > $max;
    }
}
