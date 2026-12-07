<?php

namespace App\Http\Controllers;

use App\Diagnosis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ChirexController
{
    private const ADMIN_PAGES = ['admin', 'gejala', 'password', 'pengetahuan', 'penyakit', 'post'];

    private const PAGES = [
        '' => 'welcome.php',
        'admin' => 'admin/admin.php',
        'bantuan' => 'bantuan.php',
        'diagnosa' => 'diagnosa/diagnosa.php',
        'gejala' => 'gejala/gejala.php',
        'harga' => 'harga.php',
        'keterangan' => 'keterangan.php',
        'password' => 'password/password.php',
        'pengetahuan' => 'pengetahuan/pengetahuan.php',
        'penyakit' => 'penyakit/penyakit.php',
        'post' => 'post/post.php',
        'riwayat' => 'riwayat/riwayat.php',
        'riwayat-detail' => 'riwayat/detail.php',
        'tentang' => 'tentang.php',
    ];

    public function page(Request $request, ?string $section = null, ?string $action = null, ?string $record = null)
    {
        $module = $section ?? $request->query('module', '');
        abort_unless(is_string($module) && ($module === 'formlogin' || isset(self::PAGES[$module])), 404);

        $username = Auth::id();
        $isAdminPage = in_array($module, self::ADMIN_PAGES, true);
        if ($isAdminPage && $username === null) {
            return redirect('formlogin');
        }

        if ($module === 'riwayat-detail') {
            $record ??= $action;
            $action = '';
        }

        $act = $action ?? $request->query('act', '');
        $id = $record ?? $request->query('id', '');
        abort_unless(is_string($act) && is_string($id), 404);
        if ($module === 'riwayat-detail') {
            abort_unless(ctype_digit($id), 404);
        }

        $offset = max(0, (int) filter_var($request->query('offset'), FILTER_VALIDATE_INT));
        $keyword = $request->input('keyword', '');
        $keyword = is_string($keyword) ? $keyword : '';

        if ($module === 'password' && $request->isMethod('post')) {
            return app(AdminController::class)->changePassword($request);
        }

        if ($module === 'diagnosa' && $request->isMethod('post')) {
            $data = $request->validate(['kondisi' => 'nullable|array|max:500', 'kondisi.*' => 'required|string|max:30']);
            $diagnosis = app(Diagnosis::class)->store($data['kondisi'] ?? []);

            return $diagnosis
                ? redirect('riwayat-detail/'.$diagnosis)
                : redirect('diagnosa')->withErrors(['kondisi' => 'Belum ada penyakit yang cocok. Periksa kembali pilihan gejala.']);
        }

        $isLogin = $module === 'formlogin';
        return view('layout', [
            'module' => $module,
            'isAdminPage' => $isAdminPage,
            'moduleView' => $isLogin
                ? resource_path('views/admin/login.php')
                : resource_path('views/legacy/modul/'.self::PAGES[$module]),
            'act' => $act,
            'id' => $id,
            'offset' => $offset,
            'keyword' => $keyword,
            'username' => $username,
        ]);
    }

    public function contact(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:254',
            'pesan' => 'required|string|max:5000',
        ]);

        if ($validator->fails() || !config('mail.contact_address')) {
            return response('err');
        }

        $data = $validator->validated();
        Mail::raw($data['pesan'], function ($message) use ($data) {
            $message->to(config('mail.contact_address'))
                ->replyTo($data['email'], $data['nama'])
                ->subject('Kontak Bantuan Aplikasi Chirex 1.0');
        });

        return response('ok');
    }
}
