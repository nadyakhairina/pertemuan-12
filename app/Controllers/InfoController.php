<?php

declare(strict_types=1);

namespace App\Controllers;

class InfoController
{
    public function about(): void
    {
        $title = 'Informasi Mahasiswa & Arsitektur MVC';
        $mahasiswa = [
            'nama' => 'Nadya Khairina',
            'nim' => '24.24.032832',
            'prodi' => 'Pendidikan Teknologi Informasi',
            'fakultas' => 'Fakultas Bahasa Ilmu Pengetahuan dan Teknologi',
            'universitas' => 'Universitas Muhammadiyah Palangkaraya',
        ];

        $viewFile = __DIR__ . '/../Views/info/about.php';
        require __DIR__ . '/../Views/layout.php';
    }
}
