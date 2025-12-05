@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-3">➕ Nouvelle question</h2>

    <form action="{{ route('questions.store', $level->id) }}" method="POST" enctype="multipart/form-data" class="card p-4">
        @csrf

        <label>Texte de la question :</label>
        <input type="text" name="question_text" class="form-control mb-3" required>

        <label>Image (optionnel) :</label>
        <input type="file" name="image" class="form-control mb-3">

        <label>Bonne réponse (texte) :</label>
        <input type="text" name="correct_answer" class="form-control mb-3" required>

        <button class="btn btn-success">✔ Enregistrer</button>
    </form>

</div>
@endsection
