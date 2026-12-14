<?php

namespace App\Controllers;

use App\Models\AdminUserModel;

class AdminAuth extends BaseController
{
    public function login()
    {
        if (session()->get('admin_id') !== null) {
            return redirect()->to('/admin');
        }

        return view('admin/login', ['title' => 'Masuk Admin | Teknik']);
    }

    public function attempt()
    {
        $rules = [
            'email'    => 'required|valid_email|max_length[150]',
            'password' => 'required|max_length[200]',
        ];

        if (! $this->validate($rules, [
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Masukkan alamat email yang valid.',
                'max_length'  => 'Email tidak boleh melebihi 150 karakter.',
            ],
            'password' => [
                'required'   => 'Kata sandi wajib diisi.',
                'max_length' => 'Kata sandi terlalu panjang.',
            ],
        ])) {
            return redirect()->to('/admin/login')->withInput()->with('errors', $this->validator->getErrors());
        }

        $admin = (new AdminUserModel())
            ->where('email', strtolower(trim((string) $this->request->getPost('email'))))
            ->first();

        if ($admin === null || ! password_verify((string) $this->request->getPost('password'), $admin['password_hash'])) {
            return redirect()->to('/admin/login')->withInput()->with('error', 'Email atau kata sandi tidak sesuai.');
        }

        session()->regenerate(true);
        session()->set([
            'admin_id'             => $admin['id'],
            'admin_name'           => $admin['name'],
            'admin_must_change_password' => AdminUserModel::requiresPasswordChange($admin['must_change_password']),
        ]);

        return redirect()->to('/admin');
    }

    public function logout()
    {
        session()->remove(['admin_id', 'admin_name', 'admin_must_change_password']);

        return redirect()->to('/admin/login')->with('success', 'Anda sudah keluar dari dashboard.');
    }
}
