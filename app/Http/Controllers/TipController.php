<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class TipController extends Controller
{
    public function index(): View
    {
        return view('tips.index');
    }
}
