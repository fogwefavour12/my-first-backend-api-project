<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class hellocontroller extends Controller
{
    public function CourseInfo()
    {
     return response() ->json([

        'courseName'=> 'laravel',
        'coursedescription' => 'a comprehensive course on building APIs with laravel',
        'instructor'=> 'mr adzefe',
        'courseDuration' => '3 months',
        'startDate' => '2025-08-05',
        'endDate' => '2025-11-05',
        'message' => 'course_info'
       
     ]);
}
}
