@extends('layouts.child')

@section('content')
<div class="container mt-4">

    <h2 class="text-center mb-3">🔢 تعلم الأرقام الفرنسية</h2>
    <p class="text-center text-muted">اضغط على أي رقم لسماع نطقه بالفرنسية</p>

    <div class="numbers-grid">

        @foreach(range(0, 9) as $number)
            <div class="num-box" onclick="playNumber('{{ $number }}')">
                {{ $number }}
            </div>
        @endforeach

    </div>

</div>

<style>
.numbers-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
    gap: 20px;
    margin-top: 30px;
}

.num-box {
    background: linear-gradient(135deg, #ffe29f, #ff7e5f);
    border-radius: 18px;
    padding: 25px;
    text-align: center;
    font-size: 32px;
    font-weight: bold;
    color: #fff;
    cursor: pointer;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
    user-select: none;
}

.num-box:hover {
    transform: translateY(-8px) scale(1.1) rotate(-3deg);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    background: linear-gradient(135deg, #ff7e5f, #feb47b);
}

.num-box:active {
    transform: translateY(2px) scale(1.05);
}

/* Responsive */
@media(max-width: 768px) {
    .num-box {
        font-size: 28px;
        padding: 20px;
    }
}

@media(max-width: 480px) {
    .num-box {
        font-size: 24px;
        padding: 18px;
    }
}
</style>

<script>
function playNumber(number) {
    const audio = new Audio(`/assets/audio/numbers-fr/${number}.mp3`);
    audio.play();
}
</script>
@endsection
