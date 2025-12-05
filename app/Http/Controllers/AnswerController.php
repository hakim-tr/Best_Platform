<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Answer;
use Illuminate\Http\Request;

class AnswerController extends Controller
{
    public function create(Question $question)
    {
        return view('admin.answers.create', compact('question'));
    }

    public function store(Request $request, Question $question)
    {
        $question->answers()->create($request->all());
        return redirect()->route('questions.index', $question->level_id);
    }

    public function edit(Question $question, Answer $answer)
    {
        return view('admin.answers.edit', compact('question', 'answer'));
    }

    public function update(Request $request, Question $question, Answer $answer)
    {
        $answer->update($request->all());
        return redirect()->route('questions.index', $question->level_id);
    }

    public function destroy(Question $question, Answer $answer)
    {
        $answer->delete();
        return back();
    }
}
