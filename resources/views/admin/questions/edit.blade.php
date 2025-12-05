@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-3">✏ Modifier question</h2>

    <form action="{{ route('questions.update', [$level->id, $question->id]) }}" method="POST" enctype="multipart/form-data" class="card p-4">
        @csrf
        @method('PUT')

        <label>Texte :</label>
        <input type="text" name="question_text" class="form-control mb-3" value="{{ $question->question_text }}" required>

        <label>Image :</label>
        <input type="file" name="image" class="form-control mb-3">
        @if($question->image)
            <img src="{{ asset('uploads/questions/'.$question->image) }}" width="120">
        @endif

        <label>Bonne réponse :</label>
        <input type="text" name="correct_answer" class="form-control mb-3" value="{{ $question->correct_answer }}">

        <button class="btn btn-primary">💾 Sauvegarder</button>
    </form>

</div>
@endsection
