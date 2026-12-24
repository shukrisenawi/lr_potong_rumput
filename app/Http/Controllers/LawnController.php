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
        $works = DB::table('projects')->orderByDesc('id')->get();
        $media = DB::table('works')->orderBy('id')->get()->groupBy('project_id');
        foreach ($works as $project) {
            $project->media = $media->get($project->id, collect());
        }

        return ['settings' => DB::table('settings')->first(), 'services' => self::SERVICES, 'works' => $works];
    }

    public function home(): View
    {
        return view('home', $this->data());
    }

    public function admin(Request $request): View
    {
        if (! Auth::check()) {
            return view('admin');
        }
        $data = $this->data();
        $project = $data['works']->firstWhere('id', $request->integer('edit'));
        abort_if($request->has('edit') && ! $project, 404);

        return view('admin', $data + ['project' => $project, 'requests' => DB::table('enquiries')->orderByDesc('id')->get()]);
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
        if (is_string($request->phone)) {
            $request->merge(['phone' => str_replace([' ', '-'], '', $request->phone)]);
        }
        $data = $request->validate(['phone' => self::PHONE] + array_fill_keys(array_keys(self::SERVICES), 'required|integer|min:1|max:999999'), ['phone.regex' => 'Masukkan nombor telefon bimbit Malaysia tanpa ruang.']);
        $data['phone'] = '60'.substr($data['phone'], strpos($data['phone'], '01') + 1);
        DB::table('settings')->where('id', 1)->update($data);

        return back()->with('ok', 'Tetapan disimpan.');
    }

    public function dismiss(int $id): RedirectResponse
    {
        DB::table('enquiries')->delete($id);

        return back()->with('ok', 'Permintaan dipadam.');
    }

    public function media(int $id): BinaryFileResponse
    {
        $work = DB::table('works')->find($id);
        abort_unless($work, 404);

        return response()->file(Storage::disk('local')->path($work->path), ['X-Content-Type-Options' => 'nosniff']);
    }
}
