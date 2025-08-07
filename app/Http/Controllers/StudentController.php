<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Array data siswa
    private $students = [
        [
            'id' => 1,
            'nama' => 'Andi Pratama',
            'username' => 'andipratama',
            'deskripsi' => 'Saya senang berolahraga.',
            'foto' => 'https://i.pinimg.com/1200x/cb/93/0e/cb930e341fcb6c7dfe0c142b20d0163e.jpg'
        ],
        [
            'id' => 2,
            'nama' => 'Budi Santoso',
            'username' => 'budisantoso',
            'deskripsi' => 'Saya suka membaca buku.',
            'foto' => 'https://i.pinimg.com/736x/61/b2/03/61b203a941cc52cefba725fe2911981e.jpg'
        ],
        [
            'id' => 3,
            'nama' => 'Evan Dimitri',
            'username' => 'Evan Dimitri',
            'deskripsi' => 'Saya suka mengoding.',
            'foto' => 'https://i.pinimg.com/1200x/55/89/49/5589491149f2d03fc70917e53069bf6f.jpg'
        ],
        [
            'id' => 4,
            'nama' => 'Brian Gautama',
            'username' => 'briangautama',
            'deskripsi' => 'Saya suka ngegym.',
            'foto' => 'https://i.pinimg.com/736x/4a/ba/3a/4aba3a9c70c970aecc8d03e1ac7be5ae.jpg'
        ],
       
    ];


    public function index()
    {
        return view('students.index', [
            'header' => 'Daftar Siswa',
            'students' => $this->students
        ]);
    }

 
    public function show($id)
    {
        $result = array_filter($this->students, function($item) use ($id) {
            return $item['id'] == $id;
        });

    
        $student = count($result) ? array_values($result)[0] : null;

        return view('students.show', [
            'header' => 'Detail Siswa',
            'student' => $student
        ]);
    }
}