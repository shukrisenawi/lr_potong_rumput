<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LawnController extends Controller
{
    private const PHONE = 'required|string|regex:/^(?:\+?6)?01\d{8,9}$/';

    private const SERVICES = ['mow' => 'Potong Rumput', 'trim' => 'Kemasan Tepi', 'clear' => 'Pembersihan Laman'];

    private function data(): array
    {
        return ['settings' => DB::table('settings')->first(), 'services' => self::SERVICES, 'works' => DB::table('works')->orderByDesc('id')->get()];
    }

    public function home(): View
    {
        return view('home', $this->data());
    }

    public function admin(): View
    {
        return view('admin', Auth::check() ? $this->data() + ['requests' => DB::table('enquiries')->orderByDesc('id')->get()] : []);
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate(['password' => 'required|string']);
        if (! Auth::attempt(['email' => 'admin@laman.local', 'password' => $request->password])) {
            return back()->withErrors(['password' => 'Kata laluan salah.']);
        }
        $request->session()->regenerate();

        return to_route('login');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }

    public function save(Request $request): RedirectResponse
    {
        $data = $request->validate(['phone' => self::PHONE] + array_fill_keys(array_keys(self::SERVICES), 'required|integer|min:1|max:999999'), ['phone.regex' => 'Masukkan nombor telefon bimbit Malaysia tanpa ruang.']);
        $data['phone'] = '60'.substr($data['phone'], strpos($data['phone'], '01') + 1);
        DB::table('settings')->where('id', 1)->update($data);

        return back()->with('ok', 'Tetapan disimpan.');
    }

    public function enquire(Request $request): RedirectResponse
    {
        DB::table('enquiries')->insert($request->validate(['phone' => self::PHONE, 'area' => 'required|string|max:150'], ['phone.regex' => 'Masukkan nombor telefon bimbit Malaysia tanpa ruang.']));

        return back()->with('ok', 'Permintaan diterima. Kami akan hubungi anda.');
    }

    public function dismiss(int $id): RedirectResponse
    {
        DB::table('enquiries')->delete($id);

        return back()->with('ok', 'Permintaan dipadam.');
    }

    public function upload(Request $request): RedirectResponse
    {
        $request->validate(['caption' => 'required|string|max:100', 'file' => 'required|file|max:51200|mimetypes:image/jpeg,image/png,image/webp,video/mp4,video/webm'], ['file.*' => 'Pilih JPG, PNG, WebP, MP4 atau WebM sehingga 50 MB.']);
        $file = $request->file('file');
        $path = $file->store('works', 'local');
        if (! $path) {
            return back()->withErrors(['file' => 'Gagal menyimpan fail.']);
        }
        DB::table('works')->insert(['path' => $path, 'caption' => $request->caption, 'video' => str_starts_with($file->getMimeType(), 'video/')]);

        return back()->with('ok', 'Media diterbitkan.');
    }

    public function media(int $id): BinaryFileResponse
    {
        $work = DB::table('works')->find($id);
        abort_unless($work, 404);

        return response()->file(Storage::disk('local')->path($work->path), ['X-Content-Type-Options' => 'nosniff']);
    }

    public function remove(int $id): RedirectResponse
    {
        $work = DB::table('works')->find($id);
        abort_unless($work, 404);
        Storage::disk('local')->delete($work->path);
        DB::table('works')->delete($id);

        return back()->with('ok', 'Media dipadam.');
    }
}
