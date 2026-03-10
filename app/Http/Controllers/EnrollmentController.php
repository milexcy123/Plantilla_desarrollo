<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class EnrollmentController extends Controller
{
    public function index()
{
    
    return Inertia::render('enrollments/Index'); 
}

public function create()
{
    
    return Inertia::render('enrollments/Create');
}
}

