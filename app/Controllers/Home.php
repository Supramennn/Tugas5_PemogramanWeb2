<?php

namespace App\Controllers;

// Controller mewarisi BaseController bawaan CI4
class Home extends BaseController
{
    /**
     * Method ini dipanggil saat user akses: /
     * CI4 secara default memanggil method index()
     */
    public function index(): string
    {
        // Data yang dikirim ke View
        $data = [
            'title'    => 'Beranda',
            'nama'     => 'Mahasiswa Informatika',
            'kampus'   => 'Universitas Teknologi',
            'skills'   => ['PHP', 'Python', 'JavaScript', 'Java', 'Kotlin'],
        ];

        // Memanggil view dengan layout wrapper
        return view('home', $data);
    }

    /**
     * Method ini dipanggil saat user akses: /home/about
     */
    public function about(): string
    {
        $data = [
            'title'   => 'Tentang Kami',
            'anggota' => [
                ['nama' => 'Andi',  'nim' => '2201001', 'role' => 'Backend Dev'],
                ['nama' => 'Budi',  'nim' => '2201002', 'role' => 'Frontend Dev'],
                ['nama' => 'Citra', 'nim' => '2201003', 'role' => 'UI/UX Designer'],
            ],
        ];

        return view('about', $data);
    }
}
