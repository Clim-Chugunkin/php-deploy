<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InfoController extends Controller
{
    //
    public function delivery(){
        return view('info.delivery');
    }

    public function warranty(){
        return view('info.warranty');
    }

    public function contacts(){
        return view('info.contacts');
    }

    public function offer(){
        return view('info.offer');
    }

    public function pdh(){
        return view('info.pdh');
    }
}
