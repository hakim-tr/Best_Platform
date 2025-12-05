<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Jeu des lettres</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
        }
        h1, h2, h3 {
            font-family: "Comic Sans MS", cursive;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-light bg-white shadow-sm mb-4 p-3">
    <div class="container d-flex justify-content-between">
        <a class="navbar-brand" href="{{ route('game.index') }}">🎮 Jeu</a>

        @if(session('player_name'))
        <span class="badge bg-primary p-2">
            👦 Joueur : {{ session('player_name') }}
        </span>
        @endif

        <a href="{{ route('logout') }}" class="btn btn-outline-danger">Déconnexion</a>
    </div>
</nav>

@yield('content')

</body>
</html>
