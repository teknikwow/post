<?php

namespace App\Filters;

use App\Models\AdminUserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $adminId = session()->get('admin_id');
        if ($adminId === null) {
            return redirect()->to('/admin/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $admin = (new AdminUserModel())->find($adminId);
        if ($admin === null) {
            session()->remove(['admin_id', 'admin_name', 'admin_must_change_password']);
            return redirect()->to('/admin/login')->with('error', 'Akun admin tidak lagi tersedia.');
        }

        session()->set([
            'admin_name'                  => $admin['name'],
            'admin_must_change_password'  => AdminUserModel::requiresPasswordChange($admin['must_change_password']),
        ]);

        $path = trim($request->getUri()->getPath(), '/');
        $isPasswordChangePage = preg_match('~(?:^|/)admin/password$~', $path) === 1;

        if (session()->get('admin_must_change_password') && ! $isPasswordChangePage) {
            return redirect()->to('/admin/password');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
