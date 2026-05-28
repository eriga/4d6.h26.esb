<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QuestionTroisController extends Controller
{
    // TODO: question 3
    public function index(Request $request)
    {

        return view('questions.trois');
    }
}
