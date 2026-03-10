<?php

namespace App\Http\Controllers;


use App\Models\Student; 

use Illuminate\Http\Request;
use Inertia\Inertia;

class StudentController extends Controller
{
   public function index()
{
    
    echo "hello";

    
    $estudiantes = Student::all();

    return Inertia::render('students/Index', [
        'estudiantes' => $estudiantes,
        'students' => Student::with('faculty')->get()
    ]);
}
}