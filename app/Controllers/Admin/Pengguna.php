<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Pengguna extends BaseController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen Pengguna',
            'users' => $this->userModel->getDaftarUser(),
            'breadcrumb' => [
                ['label' => 'Admin', 'url' => base_url('admin')],
                ['label' => 'Manajemen Pengguna', 'url' => base_url('admin/pengguna')]
            ]
        ];

        return view('admin/pengguna/index', $data);
    }

    public function toggleStatus(int $id)
    {
        if ($id == session()->get('user_id')) {
            session()->setFlashdata('error', 'Anda tidak dapat mengubah status akun Anda sendiri.');
            return redirect()->back();
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            session()->setFlashdata('error', 'Pengguna tidak ditemukan.');
            return redirect()->back();
        }

        $statusBaru = $user['aktif'] == 1 ? 0 : 1;
        $this->userModel->update($id, ['aktif' => $statusBaru]);

        $pesan = $statusBaru == 1 ? 'Akun berhasil diaktifkan.' : 'Akun berhasil dinonaktifkan.';
        session()->setFlashdata('sukses', $pesan);

        return redirect()->back();
    }

    public function ubahRole(int $id)
    {
        if ($id == session()->get('user_id')) {
            session()->setFlashdata('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
            return redirect()->back();
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            session()->setFlashdata('error', 'Pengguna tidak ditemukan.');
            return redirect()->back();
        }

        $roleBaru = $this->request->getPost('role');
        $validRoles = ['admin', 'petugas', 'anggota'];

        if (!in_array($roleBaru, $validRoles)) {
            session()->setFlashdata('error', 'Role tidak valid.');
            return redirect()->back();
        }

        $this->userModel->update($id, ['role' => $roleBaru]);

        session()->setFlashdata('sukses', "Role pengguna berhasil diubah menjadi {$roleBaru}.");

        return redirect()->back();
    }
}
