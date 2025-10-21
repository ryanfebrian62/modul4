<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = [
            [
            'name' => 'wahyudi',
            'major' => 'informatika',
            'age' => 22,
            'courses' => ['pemrograman web','cloud computing'],
        ],
        [
            'name' => 'Siti',
            'major' => 'sistem informasi',
            'age' => 21,
            'courses' => ['UI/UX Design', 'manajemen proyek', 'Iot'],
        ],
    ];
    
        return view('students.index', compact('students'));
    }
}
