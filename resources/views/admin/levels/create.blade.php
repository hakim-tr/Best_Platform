@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">➕ Ajouter un niveau</h2>

    <form action="{{ route('levels.store') }}" method="POST" class="card p-4 shadow">
        @csrf

        <label>Titre :</label>
        <input type="text" name="title" class="form-control mb-3" required>

        <label>Description :</label>
        <textarea name="description" class="form-control mb-3"></textarea>

        <label>Ordre :</label>
        <input type="number" name="order" class="form-control mb-3" required>

        <label>Points de récompense :</label>
        <input type="number" name="reward_points" class="form-control mb-3" required>

        <button class="btn btn-success">✔ Enregistrer</button>
    </form>

</div>
@endsection
