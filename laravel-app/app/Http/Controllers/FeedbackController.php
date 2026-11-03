<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FeedbackController extends Controller
{
    public function index()
    {
        return view('pages.home');
    }

    public function create()
    {
        return view('pages.form');
    }

    public function store(Request $request)
    {
        return 0;
    }

    public function showData()
    {
        return view('pages.table');
    }
}

