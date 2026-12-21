<?php

namespace App\Support;

class YouTube
{
    /**
     * Extract the 11-character video ID from any common YouTube URL
     * (watch?v=, youtu.be/, shorts/, embed/, live/) or a bare ID.
     */
    public static function id(?string $url): ?string
    {
        if (! $url) {
            return null;
        }
        $url = trim($url);
        if (preg_match('/^[A-Za-z0-9_-]{11}$/', $url)) {
            return $url;
        }
        if (preg_match('~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})~i', $url, $m)) {
            return $m[1];
        }

        return null;
    }

    public static function thumbnail(string $id, string $quality = 'maxresdefault'): string
    {
        return "https://i.ytimg.com/vi/{$id}/{$quality}.jpg";
    }

    public static function isReal(?string $id): bool
    {
        return (bool) ($id && preg_match('/^[A-Za-z0-9_-]{11}$/', $id));
    }
}
