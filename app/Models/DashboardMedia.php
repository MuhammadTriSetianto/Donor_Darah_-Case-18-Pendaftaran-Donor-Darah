<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DashboardMedia extends Model
{
    protected $table = 'dashboard_media';

    protected $fillable = ['title', 'image_path', 'youtube_id', 'created_by'];

    public static function youtubeId(string $url): ?string
    {
        $parts = parse_url($url);
        if (! is_array($parts) || ! in_array($parts['scheme'] ?? '', ['https', 'http'], true)) {
            return null;
        }
        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';
        $id = null;
        if ($host === 'youtu.be') {
            $id = trim($path, '/');
        } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com'], true)) {
            if ($path === '/watch') {
                parse_str($parts['query'] ?? '', $query);
                $id = $query['v'] ?? null;
            } elseif (preg_match('~^/(shorts|embed|live)/([A-Za-z0-9_-]{11})/?$~', $path, $matches)) {
                $id = $matches[2];
            }
        }

        return is_string($id) && preg_match('/^[A-Za-z0-9_-]{11}$/', $id) ? $id : null;
    }
}
