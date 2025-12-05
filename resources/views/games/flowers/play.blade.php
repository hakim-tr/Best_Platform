@extends('layouts.child')

@section('content')
@php $q = $questionData; @endphp

<style>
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
.header { display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap; }
.level-pill{ background:#ffd54a;padding:6px 15px;border-radius:20px;font-weight:700; }
.options{ display:grid;grid-template-columns:repeat(2,1fr);gap:15px;margin-top:15px; }
.opt-btn{ padding:14px 0;border-radius:15px;font-size:18px;font-weight:700;
    background:#fff;border:2px solid #ffd54a;cursor:pointer;transition:0.2s; }
.opt-btn:hover{ background:#ffe082;transform:translateY(-4px); }
.correct-btn{ background:#2ecc71 !important;color:#fff;border:2px solid #27ae60 !important; }
.wrong-btn{ background:#e74c3c !important;color:#fff;border:2px solid #c0392b !important; }
.audio-btn{ padding:10px 20px;background:#ffce54;border-radius:12px;font-weight:700;margin:10px 0; }
#hardInput{ padding:12px;border-radius:12px;border:2px solid #ffd54a;text-align:center; }
.monkey-img{ width:130px;margin:15px auto;display:block; }
#msgBox{ font-size:1.3rem;font-weight:800;margin-top:10px;min-height:35px; }
.question-img { width:180px; height:auto; margin:0 auto 15px auto; display:block; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.1);}
</style>

<div class="wrapper">

    <div class="header">
        <h4 class="level-pill">🌳🌼 الأشجار و الزهور</h4>
        <div>
            <div class="level-pill">المستوى: {{ $level }}</div>
            <div class="small text-muted mt-1">النقاط: {{ $game->score }}/10</div>
        </div>
    </div>

    <form action="{{ route('flowers.reset',$child->id) }}" method="POST">
        @csrf
        <button class="btn btn-danger btn-sm">إعادة اللعبة</button>
    </form>

    @if(isset($q['image']))
        <img src="{{ $q['image'] }}" alt="question" class="question-img">
    @endif

    @if($q['tts'])
        <button class="audio-btn" onclick="say(`{{ $q['tts'] }}`)">🔊 استمع للكلمة</button>
    @endif

    <h3 class="text-center" style="margin-top:15px;">{{ $q['question'] }}</h3>

    @if($level=='سهل'||$level=='متوسط')
        <div class="options">
            @foreach($q['options'] as $opt)
                <button class="opt-btn" onclick="sendAnswer(this)" data-opt="{{ $opt }}">
                    {{ $opt }}
                </button>
            @endforeach
        </div>
    @else
        <input type="text" id="hardInput">
        <button class="audio-btn mt-2" onclick="sendHardAnswer()">✔ إرسال</button>
    @endif

    <img id="monkeyImg" src="{{ asset('assets/monkey/neutral.png') }}" class="monkey-img">
    <div id="msgBox"></div>
</div>

<script>
function say(t){
    let m = new SpeechSynthesisUtterance(t);
    m.lang="fr-FR";
    speechSynthesis.speak(m);
}

function sendAnswer(btn){
    sendToServer(btn.dataset.opt, btn);
}

function sendHardAnswer(){
    let val = document.getElementById('hardInput').value.trim();
    if(!val) return alert("اكتب الإجابة!");
    sendToServer(val);
}

function sendToServer(answer, btn=null){
    fetch("{{ route('flowers.check') }}",{
        method:"POST",
        headers:{
            "Content-Type":"application/json",
            "X-CSRF-TOKEN":"{{ csrf_token() }}"
        },
        body:JSON.stringify({
            answer,
            correct:"{{ $q['correct'] }}",
            level:"{{ $level }}",
            child_id:"{{ $child->id }}"
        })
    }).then(r=>r.json()).then(data=>showResult(data,btn));
}

function showResult(data, btn){
    const msg=document.getElementById('msgBox');
    const monkey=document.getElementById('monkeyImg');
    const successAudio = new Audio("{{ asset('assets/audio/success.mp3') }}");
    const failAudio = new Audio("{{ asset('assets/audio/fail.mp3') }}");

    if(data.status=="correct"){
        msg.innerHTML="<span style='color:green'>✔ صحيح!</span>";
        monkey.src="{{ asset('assets/monkey/happy.png') }}";
        successAudio.play();
        if(btn) btn.classList.add("correct-btn");
    } else {
        msg.innerHTML="<span style='color:red'>❌ خطأ!</span>";
        monkey.src="{{ asset('assets/monkey/sad.png') }}";
        failAudio.play();
        if(btn) btn.classList.add("wrong-btn");
    }

    setTimeout(()=>{
        let next=data.next_level ?? "{{ $level }}";
        window.location.href="/flowers/{{ $child->id }}/" + next;
    },1200);
}
</script>
@endsection
