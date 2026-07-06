<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function howToUse()
    {
        $units = Unit::where('is_published', true)->orderBy('sort_order')->get();
        return view('student.how-to-use', compact('units'));
    }

    public function showUnit($slug)
    {
        $units = Unit::where('is_published', true)->orderBy('sort_order')->get();
        $unit = Unit::where('slug', $slug)
            ->where('is_published', true)
            ->with(['vocabularies', 'passage', 'quizzes'])
            ->firstOrFail();

        return view('student.unit', compact('units', 'unit'));
    }
}
