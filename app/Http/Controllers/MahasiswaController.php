<?php

namespace App\Http\Controllers;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = ['Ramdhani Aziz Praptana', 'Budi Santoso', 'Siti Aminah'];
        return view('pages.mahasiswa', [
            'mahasiswa' => $mahasiswa,
        ]);
    }
}