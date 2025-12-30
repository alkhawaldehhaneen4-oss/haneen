<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GraduationController extends Controller
{
    public function index()
    {
        return view('graduation.index');
    }

    public function data()
    {
        return view('graduation.data');
    }

    public function agreement()
    {
        return view('graduation.agreement');
    }

    public function meeting()
    {
        return view('graduation.meeting');
    }

    public function proposal()
    {
        return view('graduation.proposal');
    }
}
