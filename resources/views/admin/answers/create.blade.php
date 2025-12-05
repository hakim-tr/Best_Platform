@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-3">➕ Ajouter une réponse</h2>

    <form action="{{ route('answers.store', $question->id) }}" method="POST" enctype="multipart/form-data" class="card p-4">
        @csrf

        <label>Texte de réponse :</label>
        <input type="text" name="answer_text" class="form-control mb-3">

        <label>Image (optionnel) :</label>
        <input type="file" name="image" class="form-control mb-3">

        <label>Correct ?</label>
        <select name="is_correct" class="form-control mb-3">
            <option value="0">Non</option>
            <option value="1">Oui</option>
        </select>

        <button class="btn btn-success">✔ Ajouter</button>
    </form>

</div>
@endsection
