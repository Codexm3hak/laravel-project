<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class UserController extends Controller
{
   
public function userindex()
{
    return view('user.index');
}

public function about()
{
    return view('user.about');
}

public function services()
{
    return view('user.services');
}
public function cases()
{
    return view('user.cases');
}
public function contact()
{
    return view('user.contact');
}


}