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
        $validated = $request -> validate([
            'name' => ['required', 'string', 'min:2', 'max:49'],
            'email' => ['required', 'email'],
            'message' => ['required', 'string', 'min:5', 'max:1000'] 
        ]);

        $validated['created_at'] = now()->toDateTimeString();

        $filename = 'feedback_' . date('Y-m-d_H-i-s') . '_' . uniqid() . '.json';
        $jsonData = json_encode($validated, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); 
        Storage::disk('local')->put('feedback/' . $filename, $jsonData);
        return redirect()->route('form.create')->with('success', 'Данные успешно сохранены в файл: ' . $filename);
    }

    public function showData()
    {
        return view('pages.table');
    }
}

