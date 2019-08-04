<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class dashboardController extends Controller
{
    public function index(){
        $url = 'calculation/';
        return view('client.calculation', compact('url'));
//        return view('client.dashboard');
    }
}
