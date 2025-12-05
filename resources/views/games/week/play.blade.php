@extends('layouts.child')

@section('content')
@php $q = $questionData; @endphp

<style>
/* نفس CSS اللي عطيتيني، مع wrapper, header, options, audio-btn, monkey-img, msgBox */
/* Wrapper */
.wrapper {
    margin: 20px auto;
    padding: 25px;
    border-radius: 20px;
    background: linear-gradient(135deg, #fefefeff, #fff9f233);
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    text-align: center;
    font-family: 'Cairo', sans-serif;
    max-width: 600px;
    transition: all 0.3s;
}

/* Header */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.level-pill {
    background: #ffd54a;
    padding: 6px 15px;
    border-radius: 20px;
    font-weight: 700;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
}

.small {
    font-size: 0.85rem;
    color: #555;
}

/* Question */
h3 {
    font-size: 1.5rem;
    margin: 20px 0;
    color: #333;
}

/* Options Buttons */
.options {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    margin-top: 15px;
}

.opt-btn {
    padding: 14px 0;
    border-radius: 15px;
    font-size: 18px;
    font-weight: 700;
    background: #fff;
    border: 2px solid #ffd54a;
    cursor: pointer;
    transition: transform 0.2s, background 0.3s;
}

.opt-btn:hover {
    transform: translateY(-4px);
    background: #ffe082;
}

.opt-btn:disabled {
    cursor: not-allowed;
    opacity: 0.6;
}

.correct-btn {
    background: #2ecc71 !important;
    color: #fff;
    border: 2px solid #27ae60 !important;
}

.wrong-btn {
    background: #e74c3c !important;
    color: #fff;
    border: 2px solid #c0392b !important;
}

/* Audio Button */
.audio-btn {
    display: inline-block;
    margin: 10px auto;
    padding: 10px 20px;
    border-radius: 12px;
    background: #ffce54;
    border: none;
    cursor: pointer;
    font-weight: 700;
    font-size: 1rem;
    transition: background 0.3s, transform 0.2s;
}

.audio-btn:hover {
    background: #ffc107;
    transform: scale(1.05);
}

/* Input */
#hardInput {
    padding: 12px 15px;
    width: 70%;
    font-size: 1rem;
    border-radius: 12px;
    border: 2px solid #ffd54a;
    outline: none;
    text-align: center;
    transition: 0.3s;
}

#hardInput:focus {
    border-color: #ffb74d;
    box-shadow: 0 0 8px rgba(255,183,77,0.5);
}

/* Monkey image */
.monkey-img {
    display: block;
    margin: 15px auto;
    width: 130px;
    transition: transform 0.3s;
}

.monkey-img.happy {
    transform: scale(1.1);
}

.monkey-img.sad {
    transform: scale(0.9);
}

/* Message Box */
#msgBox {
    font-size: 1.3rem;
    font-weight: 800;
    margin-top: 12px;
    min-height: 30px;
}

/* Responsive للهواتف */
@media (max-width: 480px) {
    .wrapper {
        margin: 10px;
        padding: 15px;
    }

    h3 {
        font-size: 1.2rem;
    }

    .options {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .opt-btn {
        font-size: 16px;
        padding: 12px 0;
    }

    #hardInput {
        width: 90%;
    }

    .monkey-img {
        width: 100px;
    }

    .audio-btn {
        padding: 8px 15px;
        font-size: 0.9rem;
    }
}

</style>

<div class="wrapper">

    <div class="header">
        <h4 class="level-pill">مرحبا {{ $child->name }}</h4>
        <div>
            <div class="level-pill">المستوى: {{ $level }}</div>
            <div class="small text-muted mt-1">النقاط: {{ $game->score }}/10</div>
        </div>
    </div>

    <form action="{{ route('week.reset',$child->id) }}" method="POST">
        @csrf
        <button class="btn btn-danger mt-2">إعادة اللعبة الى المستوى السهل</button>
    </form>

    @if($q['tts'])
    <button class="audio-btn" onclick="say(`{{ $q['tts'] }}`)">🔊 استمع للكلمة</button>
    @endif

    <h3 class="text-center mt-2">{{ $q['question'] }}</h3>

    @if($level=='سهل'||$level=='متوسط')
        <div class="options">
            @foreach($q['options'] as $opt)
                <button class="opt-btn" data-opt="{{ $opt }}" onclick="sendAnswer(this)">
                    {{ $opt }}
                </button>
            @endforeach
        </div>
    @else
        <div class="text-center mt-3">
            <input type="text" id="hardInput" class="form-control text-center">
            <button class="audio-btn mt-2" onclick="sendHardAnswer()">✔ إرسال</button>
        </div>
    @endif

    <img id="monkeyImg" src="{{ asset('assets/monkey/neutral.png') }}" class="monkey-img">
    <div id="msgBox" class="text-center mt-2 fw-bold"></div>

</div>

<script>
function playSound(src){ new Audio(src).play(); }

function say(text){
    let msg = new SpeechSynthesisUtterance(text);
    msg.lang = "fr-FR";
    speechSynthesis.speak(msg);
}

function sendAnswer(btn){
    const answer = btn.dataset.opt;
    document.querySelectorAll('.opt-btn').forEach(b=>b.disabled=true);
    sendToServer(answer, btn);
}

function sendHardAnswer(){
    let val = document.getElementById('hardInput').value.trim();
    if(!val) return alert("اكتب الإجابة!");
    sendToServer(val);
}

function sendToServer(answer, btn=null){
    fetch("{{ route('week.check') }}", {
        method:"POST",
        headers:{
            "Content-Type":"application/json",
            "X-CSRF-TOKEN":"{{ csrf_token() }}"
        },
        body: JSON.stringify({
            answer,
            correct:"{{ $q['correct'] }}",
            level:"{{ $level }}",
            child_id:"{{ $child->id }}"
        })
    }).then(r=>r.json()).then(data=>showResult(data, btn));
}

function showResult(data, btn=null){
    const msg = document.getElementById('msgBox');
    const monkey = document.getElementById('monkeyImg');

    if(data.status=="correct"){
        msg.innerHTML="<span style='color:green'>✔ أحسنت!</span>";
        monkey.src="{{ asset('assets/monkey/happy.png') }}";
        playSound("{{ asset('assets/audio/success.mp3') }}");
        if(btn) btn.classList.add('correct-btn');
    } else {
        msg.innerHTML="<span style='color:red'>❌ خطأ!</span>";
        monkey.src="{{ asset('assets/monkey/sad.png') }}";
        playSound("{{ asset('assets/audio/fail.mp3') }}");
        if(btn) btn.classList.add('wrong-btn');
    }

    setTimeout(()=>{
        let next = data.next_level ?? "{{ $level }}";
        window.location.href="/week/{{ $child->id }}/" + next;
    },1200);
}
</script>

@endsection
