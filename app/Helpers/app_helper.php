<?php

/** 
 * Helper kustom untuk aplikasi praktikum 
 * Fungsi helper tersedia secara global setelah helper dimuat. 
 */

if (!function_exists('format_tanggal')) {
    /** 
     * Format tanggal dari format database ke format Indonesia 
     * @param string $tanggal Format: Y-m-d atau Y-m-d H:i:s 
     * @return string Format: d F Y (contoh: 25 Januari 2024) 
     */
    function format_tanggal(string $tanggal): string
    {
        $bulan = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
        $timestamp = strtotime($tanggal);
        return date('d', $timestamp) . ' '
            . $bulan[(int) date('m', $timestamp)] . ' '
            . date('Y', $timestamp);
    }
}

if (!function_exists('format_rupiah')) {
    /** 
     * Format angka menjadi format Rupiah 
     * @param int|float $nominal 
     * @return string Contoh: Rp 1.500.000 
     */
    function format_rupiah($nominal): string
    {
        return 'Rp ' . number_format($nominal, 0, ',', '.');
    }
}

if (!function_exists('truncate_text')) {
    /** 
     * Potong teks jika melebihi panjang tertentu 
     * @param string $text Teks yang akan dipotong 
     * @param int $length Panjang maksimum 
     * @return string 
     */
    function truncate_text(string $text, int $length = 100): string
    {
        if (strlen($text) <= $length) return $text;
        return substr($text, 0, $length) . '...';
    }
}

if (!function_exists('status_badge')) {
    /** 
     * Menghasilkan HTML badge Bootstrap berdasarkan status 
     * @param string $status 
     * @return string HTML badge 
     */
    function status_badge(string $status): string
    {
        $map = [
            'aktif'       => 'success',
            'nonaktif'    => 'secondary',
            'dipinjam'    => 'warning',
            'tersedia'    => 'info',
            'hilang'      => 'danger',
        ];
        $warna = $map[strtolower($status)] ?? 'secondary';
        return "<span class='badge bg-{$warna}'>" . ucfirst($status) . "</span>";
    }
}

if (!function_exists('ipk_badge')) {
    /** 
     * Menghasilkan HTML badge Bootstrap untuk IPK dengan warna berbeda 
     * Hijau (>= 3.5), Kuning (>= 3.0), Merah (< 3.0) 
     * @param float $ipk Nilai IPK 
     * @return string HTML badge 
     */
    function ipk_badge(float $ipk): string
    {
        if ($ipk >= 3.5) {
            $badge_class = 'bg-success';
            $status = 'Sangat Memuaskan';
        } elseif ($ipk >= 3.0) {
            $badge_class = 'bg-warning';
            $status = 'Memuaskan';
        } else {
            $badge_class = 'bg-danger';
            $status = 'Cukup';
        }

        return "<span class='badge {$badge_class} fs-6'>"
            . esc($status) . "</span>";
    }
}

if (!function_exists('inisial_nama')) {
    /** 
     * Mengambil inisial dari nama lengkap.
     * Contoh: 'Budi Santoso' => 'BS'
     * @param string $namaLengkap
     * @return string
     */
    function inisial_nama(string $namaLengkap): string
    {
        $namaLengkap = trim($namaLengkap);
        if ($namaLengkap === '') {
            return '';
        }

        $kata = preg_split('/\s+/', $namaLengkap, -1, PREG_SPLIT_NO_EMPTY);
        if (count($kata) === 1) {
            return strtoupper(substr($kata[0], 0, 1));
        }

        $awal = strtoupper(substr($kata[0], 0, 1));
        $akhir = strtoupper(substr($kata[count($kata) - 1], 0, 1));

        return $awal . $akhir;
    }
}

if (!function_exists('avatar_url')) {
    /**
     * Menghasilkan URL avatar dari ui-avatars.com berdasarkan nama.
     * @param string $nama
     * @param string $background
     * @param string $color
     * @param bool $rounded
     * @param int $size
     * @return string
     */
    function avatar_url(string $nama, string $background = '667eea', string $color = 'ffffff', bool $rounded = true, int $size = 128): string
    {
        $query = http_build_query([
            'name' => $nama,
            'background' => $background,
            'color' => $color,
            'rounded' => $rounded ? 'true' : 'false',
            'size' => $size,
        ]);

        return 'https://ui-avatars.com/api/?' . $query;
    }
}

if (!function_exists('flatten_errors')) {
    /**
     * Flatten validation errors array menjadi array of strings.
     * Menangani struktur error yang kompleks dari validator.
     * @param array<string, array|string> $errors
     * @return array<string>
     */
    function flatten_errors(array $errors): array
    {
        $result = [];
        foreach ($errors as $field => $error) {
            if (is_array($error)) {
                foreach ($error as $value) {
                    if (is_string($value)) {
                        $result[] = $value;
                    }
                }
            } elseif (is_string($error)) {
                $result[] = $error;
            }
        }
        return $result;
    }
}
