<?php

namespace App\Http\Controllers;

use App\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminController
{
    private const RESOURCES = [
        'admin' => ['admin', 'username', [
            'username' => 'required|alpha_dash:ascii|max:20',
            'nama_lengkap' => 'required|string|max:30',
        ]],
        'gejala' => ['gejala', 'kode_gejala', [
            'nama_gejala' => 'required|string|max:50',
        ]],
        'pengetahuan' => ['basis_pengetahuan', 'kode_pengetahuan', [
            'kode_penyakit' => 'required|integer|exists:penyakit,kode_penyakit',
            'kode_gejala' => 'required|integer|exists:gejala,kode_gejala',
            'mb' => 'required|numeric|between:0,1',
            'md' => 'required|numeric|between:0,1',
        ]],
        'penyakit' => ['penyakit', 'kode_penyakit', [
            'nama_penyakit' => 'required|string|max:50',
            'det_penyakit' => 'required|string|max:500',
            'srn_penyakit' => 'required|string|max:500',
        ]],
        'post' => ['post', 'kode_post', [
            'nama_post' => 'required|string|max:50',
            'det_post' => 'required|string|max:15000',
            'srn_post' => 'required|string|max:15000',
        ]],
    ];

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:20',
            'password' => 'required|string',
        ]);

        $admin = Admin::find($data['username']);

        if (!$admin || !hash_equals($admin->password, md5($data['password']))) {
            return redirect('formlogin')->withErrors(['username' => 'Username atau password salah.']);
        }

        Auth::login($admin);
        $request->session()->regenerate();

        return redirect('admin');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function changePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string',
            'password_confirmation' => 'required|string|same:password',
        ], [
            'current_password.required' => 'Masukkan kata sandi saat ini.',
            'password.required' => 'Masukkan kata sandi baru.',
            'password_confirmation.required' => 'Ulangi kata sandi baru.',
            'password_confirmation.same' => 'Konfirmasi harus sama dengan kata sandi baru.',
        ]);

        $admin = DB::table('admin')->where('username', Auth::id());
        $previous = md5($data['current_password']);
        if (!hash_equals((string) $admin->value('password'), $previous)) {
            return redirect('password')->withErrors(['current_password' => 'Kata sandi saat ini salah.']);
        }
        $admin->where('password', $previous)->update(['password' => md5($data['password'])]);

        return redirect('password')->with('status', 'Kata sandi berhasil diubah.');
    }

    public function save(Request $request, string $section, string $script)
    {
        abort_unless($script === $section && isset(self::RESOURCES[$section]), 404);
        $username = Auth::id();
        if ($username === null) {
            return redirect('formlogin');
        }

        [$table, $key, $rules] = self::RESOURCES[$section];
        $action = $request->query('act');
        abort_unless(in_array($action, ['hapus', 'input', 'update'], true), 404);

        $id = $request->input('id');
        $query = DB::table($table);
        if ($action !== 'input') {
            abort_unless(is_scalar($id) && ($section === 'admin' || ctype_digit((string) $id)), 404);
            $query->where($key, $id);
            abort_unless($query->exists(), 404);
        }

        if ($action === 'hapus') {
            if ($section === 'admin') {
                $deleted = $query->whereRaw('LOWER(username) <> ?', [Admin::PROTECTED_USERNAME])->delete();
                abort_unless($deleted, 403);

                if ($id === $username) {
                    return $this->logout($request);
                }
            } else {
                $query->delete();
            }

            return redirect($section);
        }

        if ($section === 'admin' && $action === 'input') {
            $rules['password'] = 'required|string';
        }

        $imageDirectory = match ($section) {
            'penyakit' => public_path('gambar/penyakit'),
            'post' => public_path('gambar'),
            default => null,
        };
        if ($imageDirectory) {
            $request->validate(['gambar' => 'nullable|image|mimes:jpeg,png,gif,webp,bmp|max:5120']);
        }

        $data = $request->validate($rules);
        if ($section === 'admin' && $data['username'] !== $id
            && DB::table('admin')->where('username', $data['username'])->exists()) {
            return back()->withErrors(['username' => 'Username sudah digunakan.']);
        }
        if (isset($data['password'])) {
            $data['password'] = md5($data['password']);
        }

        $image = $request->file('gambar');
        $uploaded = null;
        if ($imageDirectory && $image) {
            $data['gambar'] = 'chirex-'.Str::uuid().'.'.$image->extension();
            $uploaded = $image->move($imageDirectory, $data['gambar'])->getPathname();
        }

        try {
            if ($action === 'input') {
                if ($imageDirectory) {
                    $data['gambar'] ??= '';
                }
                $query->insert($data);
            } else {
                $query->update($data);
            }
        } catch (\Throwable $error) {
            if ($uploaded) {
                unlink($uploaded);
            }

            throw $error;
        }

        if ($section === 'admin' && $id === $username && $action === 'update') {
            Auth::login(Admin::findOrFail($data['username']));
        }

        return redirect($section);
    }
}
