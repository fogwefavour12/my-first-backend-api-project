<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class studentcontroller extends Controller
{
    public function studentinfo(){
        return response() -> json([
            ['Name' => 'dukegrizzy', 'matricule' => 'BTS001',],
            ['Name'=> 'paul', 'matricule'=> 'BTS002',],
            ['Name' => 'Rian Edmond', 'matricule' => 'BT003',],
            ['Name' =>'henry paul', 'matricule' => 'BT007',],
        ]);
    }
}
