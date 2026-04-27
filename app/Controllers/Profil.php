<?php

namespace App\Controllers;

class Profil extends BaseController
{
    /**
     * Halaman profil mahasiswa dengan data akademik
     */
    public function index(): string
    {
        $data = [
            'title' => 'Profil Saya',
            'profile' => [
                'npm' => '2310010087',
                'nama_lengkap' => 'Muhammad Rezkyan Noor',
                'program_studi' => 'Teknik Informatika',
                'angkatan' => 2023,
                'ipk' => 3.77,
            ],
            'matkul' => [
                'Pemrograman Web 2',
                'Basis Data Lanjutan',
                'Struktur Data & Algoritma',
                'Keamanan Informasi',
                'Mobile Programming',
                'Artificial Intelligence',
            ],
        ];
        return view('profil/index', $data);
    }
}
