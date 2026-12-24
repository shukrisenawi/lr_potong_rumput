<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class PortfolioController extends Controller
{
    private const FILE_RULE = 'file|max:51200|mimetypes:image/jpeg,image/png,image/webp,video/mp4,video/webm';

    private function youtubeId(?string $url): ?string
    {
        if (! $url) {
            return null;
        }
        $parts = parse_url($url);
        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';
        $id = null;
        if ($host === 'youtu.be') {
            $id = trim($path, '/');
        } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'music.youtube.com'], true)) {
            if ($path === '/watch') {
                parse_str($parts['query'] ?? '', $query);
                $id = $query['v'] ?? null;
            } elseif (preg_match('~^/(?:shorts|embed|live)/([^/]+)/?$~', $path, $match)) {
                $id = $match[1];
            }
        }
        if (! is_string($id) || ! preg_match('/^[\w-]{11}$/D', $id)) {
            throw ValidationException::withMessages(['youtube' => 'Gunakan pautan video YouTube atau Shorts yang sah.']);
        }

        return $id;
    }

    public function save(Request $request, ?int $id = null): RedirectResponse
    {
        $data = $request->validate([
            'caption' => 'required|string|max:100', 'location' => 'nullable|string|max:120',
            'description' => 'nullable|string|max:2000', 'youtube' => 'nullable|string|max:2048|url:http,https',
            'file' => self::FILE_RULE, 'media' => 'array|max:10', 'media.*' => self::FILE_RULE,
            'discard' => 'array', 'discard.*' => 'integer',
        ], ['caption.required' => 'Masukkan tajuk projek.', 'media.max' => 'Pilih sehingga 10 fail sekali muat naik.',
            'media.*.*' => 'Pilih JPG, PNG, WebP, MP4 atau WebM sehingga 50 MB setiap fail.',
            'youtube.url' => 'Masukkan pautan penuh YouTube bermula dengan https://.']);
        $fields = ['caption' => $data['caption'], 'description' => $data['description'] ?? null, 'location' => $data['location'] ?? null, 'youtube' => $this->youtubeId($data['youtube'] ?? null)];
        $files = $request->file('media', []);
        if (isset($data['file'])) {
            $files[] = $data['file'];
        }
        $added = [];
        try {
            foreach ($files as $file) {
                $path = $file->store('works', 'local');
                if (! $path) {
                    throw ValidationException::withMessages(['media' => 'Gagal menyimpan fail.']);
                }
                $added[] = ['path' => $path, 'video' => str_starts_with($file->getMimeType(), 'video/'), 'caption' => $fields['caption']];
            }
            $removed = DB::transaction(function () use ($id, $fields, $data, $added): array {
                if ($id) {
                    abort_unless(DB::table('projects')->lockForUpdate()->find($id), 404);
                    DB::table('projects')->where('id', $id)->update($fields);
                } else {
                    $id = DB::table('projects')->insertGetId($fields);
                }
                $remove = DB::table('works')->where('project_id', $id)->whereIn('id', $data['discard'] ?? []);
                $paths = $remove->pluck('path')->all();
                $remove->delete();
                foreach ($added as $item) {
                    DB::table('works')->insert($item + ['project_id' => $id]);
                }
                if (! $fields['youtube'] && ! DB::table('works')->where('project_id', $id)->exists()) {
                    throw ValidationException::withMessages(['media' => 'Tambah sekurang-kurangnya satu gambar, video atau pautan YouTube.']);
                }

                return $paths;
            });
        } catch (Throwable $e) {
            Storage::disk('local')->delete(array_column($added, 'path'));
            throw $e;
        }
        Storage::disk('local')->delete($removed);

        return to_route('login')->with('ok', $id ? 'Projek dikemas kini.' : 'Projek diterbitkan.');
    }

    public function remove(int $id): RedirectResponse
    {
        $paths = DB::transaction(function () use ($id): array {
            abort_unless(DB::table('projects')->lockForUpdate()->find($id), 404);
            $files = DB::table('works')->where('project_id', $id);
            $paths = $files->pluck('path')->all();
            $files->delete();
            DB::table('projects')->delete($id);

            return $paths;
        });
        Storage::disk('local')->delete($paths);

        return to_route('login')->with('ok','Projek dipadam.');
    }
}
