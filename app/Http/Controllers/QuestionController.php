<?php

namespace App\Http\Controllers;

use App\Models\Level;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index(Level $level)
    {
        $questions = $level->questions()->with('answers')->get();
        return view('admin.questions.index', compact('questions', 'level'));
    }

    public function create(Level $level)
    {
        return view('admin.questions.create', compact('level'));
    }

    public function store(Request $request, Level $level)
    {
        $level->questions()->create($request->all());
        return redirect()->route('questions.index', $level);
    }

    public function edit(Level $level, Question $question)
    {
        return view('admin.questions.edit', compact('question', 'level'));
    }

    public function update(Request $request, Level $level, Question $question)
    {
        $question->update($request->all());
        return redirect()->route('questions.index', $level);
    }

    public function destroy(Level $level, Question $question)
    {
        $question->delete();
        return back();
    }
    
}
