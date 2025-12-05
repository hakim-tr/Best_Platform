@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">📘 Gestion des niveaux</h2>

    <a href="{{ route('levels.create') }}" class="btn btn-primary mb-3">➕ Ajouter un niveau</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Titre</th>
                <th>Ordre</th>
                <th>Points</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($levels as $level)
            <tr>
                <td>{{ $level->id }}</td>
                <td>{{ $level->title }}</td>
                <td>{{ $level->order }}</td>
                <td>{{ $level->reward_points }}</td>
                <td>
                    <a href="{{ route('questions.index', $level->id) }}" class="btn btn-sm btn-info">📋 Questions</a>
                    <a href="{{ route('levels.edit', $level->id) }}" class="btn btn-sm btn-warning">✏ Modifier</a>

                    <form action="{{ route('levels.destroy', $level->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">🗑 Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
