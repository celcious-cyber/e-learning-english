<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\Vocabulary;
use App\Models\ReadingPassage;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminUnitController extends Controller
{
    public function create()
    {
        return view('admin.units.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'sort_order' => 'required|integer|min:0',
            'is_published' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_published'] = $request->has('is_published');

        // Check if slug already exists, append random if needed
        $originalSlug = $validated['slug'];
        $count = 1;
        while (Unit::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $count++;
        }

        $unit = Unit::create($validated);

        // Auto create empty reading passage
        $unit->passage()->create([
            'title' => 'Reading Context for ' . $unit->title,
            'text' => 'Write your reading passage here. Use **bold** syntax to highlight vocabulary terms.'
        ]);

        return redirect()->route('admin.units.edit', $unit)->with('success', 'Unit created successfully. Now add vocab and quizzes!');
    }

    public function edit(Unit $unit)
    {
        $unit->load(['vocabularies', 'passage', 'quizzes']);
        return view('admin.units.edit', compact('unit'));
    }

    public function update(Unit $unit, Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'sort_order' => 'required|integer|min:0',
        ]);

        $validated['is_published'] = $request->has('is_published');
        $validated['slug'] = Str::slug($validated['title']);

        // Check if slug already exists for other units
        $originalSlug = $validated['slug'];
        $count = 1;
        while (Unit::where('slug', $validated['slug'])->where('id', '!=', $unit->id)->exists()) {
            $validated['slug'] = $originalSlug . '-' . $count++;
        }

        $unit->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Unit updated successfully.');
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Unit deleted successfully.');
    }

    // --- Vocabulary CRUD ---
    public function storeVocab(Unit $unit, Request $request)
    {
        $validated = $request->validate([
            'word' => 'required|string|max:255',
            'part_of_speech' => 'required|string|max:50',
            'meaning' => 'required|string|max:255',
            'example' => 'required|string',
        ]);

        $unit->vocabularies()->create($validated);

        return back()->with('success', 'Vocabulary word added successfully.');
    }

    public function updateVocab(Vocabulary $vocabulary, Request $request)
    {
        $validated = $request->validate([
            'word' => 'required|string|max:255',
            'part_of_speech' => 'required|string|max:50',
            'meaning' => 'required|string|max:255',
            'example' => 'required|string',
        ]);

        $vocabulary->update($validated);

        return back()->with('success', 'Vocabulary word updated successfully.');
    }

    public function destroyVocab(Vocabulary $vocabulary)
    {
        $vocabulary->delete();
        return back()->with('success', 'Vocabulary word removed successfully.');
    }

    // --- Passage CRUD ---
    public function updatePassage(Unit $unit, Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'text' => 'required|string',
        ]);

        $unit->passage()->updateOrCreate(
            ['unit_id' => $unit->id],
            $validated
        );

        return back()->with('success', 'Reading passage updated successfully.');
    }

    // --- Quiz CRUD ---
    public function storeQuiz(Unit $unit, Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'options' => 'required|array|min:2|max:4',
            'options.*' => 'required|string|max:255',
            'answer' => 'required|integer|min:0|max:3',
            'explanation' => 'required|string',
        ]);

        $unit->quizzes()->create($validated);

        return back()->with('success', 'Quiz question added successfully.');
    }

    public function updateQuiz(Quiz $quiz, Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'options' => 'required|array|min:2|max:4',
            'options.*' => 'required|string|max:255',
            'answer' => 'required|integer|min:0|max:3',
            'explanation' => 'required|string',
        ]);

        $quiz->update($validated);

        return back()->with('success', 'Quiz question updated successfully.');
    }

    public function destroyQuiz(Quiz $quiz)
    {
        $quiz->delete();
        return back()->with('success', 'Quiz question deleted successfully.');
    }
}
