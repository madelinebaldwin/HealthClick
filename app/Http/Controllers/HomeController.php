<?php

namespace App\Http\Controllers;

use App\Models\Doctor;

class HomeController extends Controller
{
    public function index(?string $section = null)
    {
        return view('home', [
            'doctors' => Doctor::activeRegisteredDoctorUser()
                ->orderBy('name')
                ->get(),
            'section' => $section,
        ]);
    }
}
