<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class registercontroller extends Controller
{
    public function register(Request $request){
        $name= $request ->input('name');
        $email = $request ->input('email');

        return response() ->json([
            'message' => "Registration succesful for $name with email $email.",
            ['name' => $name, 'email' => $email],
        ]);
    }
}
