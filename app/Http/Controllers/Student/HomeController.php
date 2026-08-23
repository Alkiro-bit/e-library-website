<?php

// app/Http/Controllers/Student/HomeController.php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\DummyDataService;

class HomeController extends Controller
{
    public function index()
    {
        return view('student.home', [
            'recommendedBooks' => DummyDataService::books(),
            'homeCategories'   => DummyDataService::homeCategories(),
        ]);
    }
}
