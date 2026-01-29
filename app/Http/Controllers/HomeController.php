<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        $user = [
            "name"=> "Nobita",
            "email"=> "nobitasan@gmail.com",
            "role"=> "Admin"
        ];

        return inertia("Home", [
            "user" => $user,
            "title" => "Customer Manager Dashboard"
        ]);
    }
}
