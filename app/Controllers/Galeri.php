<?php

namespace App\Controllers;

class Galeri extends BaseController
{
    /**
     * Halaman galeri dengan daftar gambar
     */
    public function index(): string
    {
        // Data galeri
        $dataGaleri = [
            [
                'judul' => 'Pemandangan Gunung',
                'url_gambar' => 'https://via.placeholder.com/300x200?text=Gambar+1',
                'deskripsi' => 'Pemandangan indah gunung yang hijau dengan awan putih di sekitarnya. Tempat ini sangat cocok untuk hiking dan menikmati udara segar.',
                'kategori' => 'alam'
            ],
            [
                'judul' => 'Kota Modern',
                'url_gambar' => 'https://via.placeholder.com/300x200?text=Gambar+2',
                'deskripsi' => 'Gedung-gedung tinggi di pusat kota yang sibuk dengan lalu lintas. Simbol kemajuan teknologi dan urbanisasi.',
                'kategori' => 'kota'
            ],
            [
                'judul' => 'Hewan Liar',
                'url_gambar' => 'https://via.placeholder.com/300x200?text=Gambar+3',
                'deskripsi' => 'Singa yang sedang beristirahat di padang rumput Afrika. Hewan ini merupakan raja hutan dengan kekuatan luar biasa.',
                'kategori' => 'hewan'
            ],
            [
                'judul' => 'Pantai Tropis',
                'url_gambar' => 'https://via.placeholder.com/300x200?text=Gambar+4',
                'deskripsi' => 'Pantai dengan pasir putih dan air laut biru jernih. Tempat ideal untuk berlibur dan bersantai.',
                'kategori' => 'alam'
            ],
            [
                'judul' => 'Arsitektur Kuno',
                'url_gambar' => 'https://via.placeholder.com/300x200?text=Gambar+5',
                'deskripsi' => 'Bangunan bersejarah dengan desain klasik yang masih berdiri kokoh. Saksi bisu peradaban masa lalu.',
                'kategori' => 'kota'
            ],
            [
                'judul' => 'Burung Eksotis',
                'url_gambar' => 'https://via.placeholder.com/300x200?text=Gambar+6',
                'deskripsi' => 'Burung dengan bulu berwarna-warni yang indah. Spesies langka yang hidup di hutan tropis.',
                'kategori' => 'hewan'
            ],
        ];

        // Ambil parameter kategori dari URL
        $kategoriAktif = $this->request->getGet('kategori');

        // Filter data berdasarkan kategori jika ada
        if ($kategoriAktif) {
            $dataGaleri = array_filter($dataGaleri, function($item) use ($kategoriAktif) {
                return $item['kategori'] === $kategoriAktif;
            });
        }

        // Ambil daftar kategori unik
        $kategoriList = array_unique(array_column($dataGaleri, 'kategori'));

        $data = [
            'title' => 'Galeri Gambar',
            'galeri' => $dataGaleri,
            'kategori_aktif' => $kategoriAktif,
            'kategori_list' => $kategoriList,
        ];

        return view('galeri/index', $data);
    }
}