@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">✏ Modifier le niveau</h2>

    <form action="{{ route('levels.update', $level->id) }}" method="POST" class="card p-4 shadow">
        @csrf
        @method('PUT')

        <label>Titre :</label>
        <input type="text" name="title" class="form-control mb-3" value="{{ $level->title }}" required>

        <label>Description :</label>
        <textarea name="description" class="form-control mb-3">{{ $level->description }}</textarea>

        <label>Ordre :</label>
        <input type="number" name="order" class="form-control mb-3" value="{{ $level->order }}" required>

        <label>Points de récompense :</label>
        <input type="number" name="reward_points" class="form-control mb-3" value="{{ $level->reward_points }}" required>

        <button class="btn btn-primary">💾 Mettre à jour</button>
    </form>

</div>
@endsection
