<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $units = Unit::withCount(['vocabularies', 'quizzes'])->orderBy('sort_order')->get();
        return view('admin.dashboard', compact('units'));
    }
}
