<?php

namespace App\Controllers;

class Akademik extends BaseController
{
    /**
     * Halaman utama
     */
    public function index(): string
    {
        return "<h1>Sistem Informasi Akademik</h1>
                <p>Nama: Muhammad Rezkyan Noor</p>";
    }

    /**
     * Menampilkan daftar mata kuliah
     */
    public function matkul(): string
    {
        return "<h1>Daftar Mata Kuliah</h1>
                <ul>
                    <li>Pemrograman Web</li>
                    <li>Basis Data</li>
                    <li>Struktur Data</li>
                    <li>Jaringan Komputer</li>
                    <li>Sistem Operasi</li>
                </ul>";
    }

    /**
     * Menampilkan nilai berdasarkan NIM
     */
    public function nilai($nim): string
    {
        return "<h1>Data Nilai</h1>
                <p>Nilai mahasiswa dengan NIM: {$nim}</p>";
    }
}
