<?php
namespace App\Support;
class YouTube {
    public static function id(?string $url): ?string {
        if (!$url) return null;
        $url = trim($url);
        if (preg_match('/^[A-Za-z0-9_-]{11}$/D',$url)) return $url;
        $parts = parse_url($url);
        if (!$parts || !in_array(strtolower($parts['scheme'] ?? ''), ['https','http'], true)) return null;
        $host = strtolower($parts['host'] ?? '');
        $path = trim($parts['path'] ?? '', '/');
        $segments = explode('/', $path);
        $id = null;
        if ($host === 'youtu.be') $id = $segments[0];
        elseif (in_array($host,['youtube.com','www.youtube.com','m.youtube.com','youtube-nocookie.com','www.youtube-nocookie.com'],true)) {
            if ($path === 'watch') {parse_str($parts['query'] ?? '',$query); $id = $query['v'] ?? null;}
            elseif (in_array($segments[0],['shorts','embed','live'],true)) $id = $segments[1] ?? null;
        }
        return is_string($id) && preg_match('/^[A-Za-z0-9_-]{11}$/D',$id) ? $id : null;
    }
}
