<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    //ペットお薬手帳ホーム画面
    public function home()
    {
        return view('pet_medicine/home');
    }

    public function petsIndex(){
        
    }
}
