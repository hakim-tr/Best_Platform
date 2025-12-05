@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-3">✏ Modifier la réponse</h2>

    <form action="{{ route('answers.update', [$question->id, $answer->id]) }}" method="POST" enctype="multipart/form-data" class="card p-4">
        @csrf
        @method('PUT')

        <label>Texte :</label>
        <input type="text" name="answer_text" class="form-control mb-3" value="{{ $answer->answer_text }}">

        <label>Image :</label>
        <input type="file" name="image" class="form-control mb-3">
        @if($answer->image)
            <img src="{{ asset('uploads/answers/'.$answer->image) }}" width="80">
        @endif

        <label>Correct ?</label>
        <select name="is_correct" class="form-control mb-3">
            <option value="0" @if(!$answer->is_correct) selected @endif>Non</option>
            <option value="1" @if($answer->is_correct) selected @endif>Oui</option>
        </select>

        <button class="btn btn-primary">💾 Modifier</button>

    </form>

</div>
@endsection
