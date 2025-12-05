@extends('layouts.child')

@section('content')
@php $q = $questionData; @endphp

<style>
.wrapper {max-width:760px;margin:20px auto;padding:18px;border-radius:18px;background:#fff;box-shadow:0 6px 20px rgba(0,0,0,0.08);transform:scale(0.85);}
.header {display:flex;justify-content:space-between;align-items:center;}
.level-pill {background:#ffd54a;padding:6px 12px;border-radius:20px;font-weight:700;}
.options {display:grid;grid-template-columns:repeat(2,1fr);gap:10px;margin-top:10px;}
.opt-btn {padding:12px;border-radius:12px;font-size:16px;font-weight:700;border:2px solid rgba(0,0,0,0.06);cursor:pointer;transition:0.15s;background:#fff;}
.opt-btn:hover{transform:translateY(-3px);}
.opt-btn:disabled {cursor:not-allowed;opacity:0.6;}
.audio-btn {margin:8px auto;display:block;padding:8px 15px;border-radius:10px;background:#ffce54;border:none;cursor:pointer;}
.msg {text-align:center;font-weight:800;font-size:18px;margin-top:8px;}
.monkey-img {display:block;margin:10px auto;width:120px;}
input#hardInput {padding:10px;width:60%;border-radius:8px;font-size:16px;}
.correct-answer {color:blue;font-weight:700;margin-top:5px;}
.correct-btn {background-color:green;color:#fff;}
.wrong-btn {background-color:red;color:#fff;}
</style>

<div class="wrapper">
    <div class="header">
        <h4 class="level-pill">مرحبا {{ $child->name }}</h4>
        <div class="text-end">
            <div class="level-pill">المستوى: {{ $level }}</div>
            <div class="mt-2 small text-muted">النقاط: <span id="scoreNum">{{ $game->score }}</span>/10</div>
        </div>
    </div>

    <form action="{{ route('greetings.reset', $child->id) }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger">إعادة اللعبة للمستوى الأول</button>
    </form>

    <div id="correctAnswer" class="correct-answer"></div>

    @if($q['tts'])
    <button class="audio-btn" onclick="say(`{{ $q['tts'] }}`)">🔊 استمع للجملة</button>
    @endif

    <h3 id="questionText" class="text-center mt-2">{{ $q['question'] }}</h3>

    @if($level == 'سهل' || $level == 'متوسط')
        <div class="options" id="optionsBox">
            @foreach($q['options'] as $opt)
                <button class="opt-btn" data-opt="{{ $opt }}" onclick="sendAnswer(this)">{{ $opt }}</button>
            @endforeach
        </div>
    @else
        <div class="text-center mt-3" id="hardContainer">
            <input type="text" id="hardInput" placeholder="اكتب الإجابة هنا">
            <button type="button" class="audio-btn" onclick="sendHardAnswer()" id="hardBtn">✔ إرسال</button>
        </div>
    @endif

    <img id="monkeyImg" src="{{ asset('assets/monkey/neutral.png') }}" class="monkey-img">
    <div class="msg" id="msgBox">&nbsp;</div>
</div>

<script>
let voices = [];
speechSynthesis.onvoiceschanged = () => { voices = speechSynthesis.getVoices(); };

function say(text){
    let msg = new SpeechSynthesisUtterance(text);
    let voice = voices.find(v => v.lang === "fr-FR");
    if(voice) msg.voice = voice;
    msg.rate = 1;
    speechSynthesis.speak(msg);
}

function sendAnswer(btn){
    const answer = btn.getAttribute('data-opt');
    document.querySelectorAll('.opt-btn').forEach(b=>b.disabled=true);
    sendToServer(answer, btn);
}

function sendHardAnswer(){
    const input = document.getElementById('hardInput');
    const btn = document.getElementById('hardBtn');
    const answer = input.value.trim();
    if(answer === "") return alert("الرجاء كتابة الإجابة!");
    btn.disabled = true;
    input.disabled = true;
    sendToServer(answer);
}

function sendToServer(answer, btn=null){
    const correct = "{{ $q['correct'] }}";
    const level = "{{ $level }}";
    const child_id = "{{ $child->id }}";

    fetch("{{ route('greetings.check') }}",{
        method:"POST",
        headers:{"Content-Type":"application/json","X-CSRF-TOKEN":"{{ csrf_token() }}"},
        body: JSON.stringify({answer,correct,level,child_id})
    })
    .then(r=>r.json())
    .then(data=>showResult(data, btn));
}

function showResult(data, btn=null){
    const msg = document.getElementById('msgBox');
    const monkey = document.getElementById('monkeyImg');
    const correctDiv = document.getElementById('correctAnswer');
    const input = document.getElementById('hardInput');

    if(data.status==="correct"){
        msg.textContent="✔ أحسنت!";
        msg.style.color="green";
        correctDiv.textContent="";
        monkey.src="{{ asset('assets/monkey/happy.png') }}";
        if(btn) btn.classList.add('correct-btn');
    }else{
        msg.textContent="❌ خطأ!";
        msg.style.color="red";
        correctDiv.innerHTML="الإجابة الصحيحة: <strong>{{ $q['correct'] }}</strong>";
        monkey.src="{{ asset('assets/monkey/sad.png') }}";

        if(input){
            input.value="{{ $q['correct'] }}";
            input.disabled=false;
            document.getElementById('hardBtn').disabled=false;
        }

        if(btn) btn.classList.add('wrong-btn');
    }

    setTimeout(()=>{
        let newLevel=data.next_level??"{{ $level }}";
        window.location.href="{{ url('gamegame/geertings/'.$child->id) }}/"+newLevel;
    },2000);
}
</script>
@endsection
