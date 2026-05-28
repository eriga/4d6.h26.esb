<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QuestionQuatreController extends Controller
{
    // TODO: question 4
    public function index(Request $request)
    {
        return view('questions.quatre', []);
    }
}
