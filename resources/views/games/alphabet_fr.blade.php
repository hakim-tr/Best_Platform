@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2 class="text-center mb-2">📘 تعلم الحروف الفرنسية</h2>
    <p class="text-center text-muted">اضغط على أي حرف لسماع صوته</p>

    <div class="alphabet-grid">

        @foreach(range('A', 'Z') as $letter)
            <div class="alpha-box" onclick="playLetter('{{ $letter }}')">
                {{ $letter }}
            </div>
        @endforeach

    </div>

</div>

<style>
/* Grid layout */
.alphabet-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(70px, 1fr));
    gap: 15px;
    margin-top: 30px;
}

/* Letter boxes */
.alpha-box {
    background: linear-gradient(135deg, #ffefba, #ffffff);
    border-radius: 18px;
    padding: 25px;
    text-align: center;
    font-size: 28px;
    font-weight: bold;
    color: #0056ff;
    cursor: pointer;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
    user-select: none;
}

/* Hover animation */
.alpha-box:hover {
    transform: translateY(-8px) rotate(-5deg) scale(1.1);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    background: linear-gradient(135deg, #a0e9fd, #ffffff);
}

/* Bounce animation on click */
.alpha-box:active {
    transform: translateY(2px) scale(1.05);
}

/* Responsive */
@media(max-width: 768px) {
    .alpha-box {
        font-size: 24px;
        padding: 20px;
    }
}

@media(max-width: 480px) {
    .alpha-box {
        font-size: 20px;
        padding: 18px;
    }
}
</style>

<script>
function playLetter(letter) {
    const audio = new Audio(`/assets/audio/alphabet/${letter}.mp3`);
    audio.play();
}
</script>
@endsection
