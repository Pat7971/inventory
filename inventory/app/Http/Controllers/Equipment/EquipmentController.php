<?php

namespace App\Http\Controllers\Equipment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    /**
     * Display a listing of the resource assets
     *
    */

    public function Index(){
        return view('login');
    }

    public function AboutMethod(){
        return view('about');
    }

    public function ContactMethod(){
        return view('contact');
    }

}
