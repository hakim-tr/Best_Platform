@extends('layouts.child')

@section('content')
@php $q = $questionData; @endphp

<style>
.wrapper {
    transform: scale(0.8);
    transform-origin: top center;
    max-width: 760px;
    margin: -10px auto 0 auto;
    background:#fff;
    border-radius:18px;
    padding:18px;
    box-shadow:0 6px 20px rgba(0,0,0,0.08);
}
.header {display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;}
.level-pill {background:linear-gradient(90deg,#ffd54a,#ff8a65); color:#222; padding:6px 12px; border-radius:20px; font-weight:700;}
.options {display:grid; grid-template-columns:repeat(2,1fr); gap:10px; margin-top:10px;}
.opt-btn {padding:12px; border-radius:12px; font-size:16px; font-weight:700; border:2px solid rgba(0,0,0,0.06); cursor:pointer; background:#fff; transition:.18s; box-shadow:0 6px 18px rgba(0,0,0,0.06);}
.opt-btn:hover{transform:translateY(-3px);}
.msg {text-align:center; font-weight:800; font-size:18px; margin-top:8px; min-height:28px;}
.progress {height:14px; border-radius:12px; overflow:hidden; background:#eee;}
.progress > div{height:100%; background:linear-gradient(90deg,#7be495,#34d399); text-align:center; color:#fff; font-weight:700; line-height:14px;}
.animal-img {display:block; margin:15px auto; width:200px; height:200px; object-fit:contain; border-radius:16px; box-shadow:0 6px 18px rgba(0, 0, 0, 0.84);}
.audio-btn {margin:5px auto; display:block; padding:5px 10px; border-radius:8px; background:#ffd54a; border:none; cursor:pointer; font-weight:700;}
@media (max-width: 768px) {
    .wrapper { transform: scale(0.75); padding:16px; }
    .opt-btn { font-size:15px; padding:10px; }
    .animal-img { width:60px; height:60px; }
}
@media (max-width: 480px) {
    .wrapper { transform: scale(0.7); padding:12px; }
    .opt-btn { font-size:14px; padding:8px; }
    .animal-img { width:50px; height:50px; }
}
</style>

<div class="wrapper">
    <div class="header">
        
        <div>
            <h4 class="level-pill">مرحبا {{ $child->name }}-{{ $child->prenom }}</h4>
            <div class="small text-muted">الطفل: {{ $child->name ?? $child->prenom }}</div>
        </div>
        <div class="text-end">
            <div class="level-pill">المستوى: {{ $level }}</div>
            <div class="mt-2 small text-muted">النقاط: <span id="scoreNum">{{ $game->score }}</span>/10</div>
        </div>
    </div>
<form action="{{ route('animals.reset', $child->id) }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-danger">إعادة اللعبة للمستوى الأول</button>
</form>
    @if($q['img'])
        <img src="{{ asset('assets/animals/'.$q['img']) }}" class="animal-img" alt="Animal Image">
    @endif

    @if($q['correct'])
    <button class="audio-btn" onclick="speakAnimal('{{ $q['correct'] }}')">🔊 استمع للصوت</button>
@endif

<script>
function speakAnimal(text){
    const msg = new SpeechSynthesisUtterance();
    msg.text = text;
    msg.lang = 'fr-FR'; // اللغة الفرنسية
    msg.rate = 1;       // سرعة الكلام
    msg.pitch = 1;      // نبرة الصوت
    speechSynthesis.speak(msg);
}
</script>

    <div class="qbox text-center">
        <h3 id="questionText">{{ $q['question'] }}</h3>
        <div class="progress mt-2">
            <div id="scoreBar" style="width: {{ ($game->score/10)*100 }}%">{{ $game->score }}/10</div>
        </div>
    </div>


    @if(count($q['options']) > 0)
        <div class="options" id="optionsBox">
            @foreach($q['options'] as $opt)
                <button class="opt-btn" data-opt="{{ $opt }}" onclick="sendAnswer(this)">{{ $opt }}</button>
            @endforeach
        </div>
    @else
        <div class="text-center mt-2">
            <input type="text" id="hardInput" placeholder="اكتب اسم الحيوان" style="padding:8px; font-size:14px; border-radius:6px; width:60%;">
            <button class="audio-btn" onclick="sendHardAnswer()">تحقق</button>
        </div>
    @endif

    <div class="text-center">
        <img id="monkeyImg" src="{{ asset('assets/monkey/neutral.png') }}" class="animal-img" alt="Animal Image">
        <div class="msg" id="msgBox">&nbsp;</div>
    </div>
</div>

<div id="levelUpToast" style="position:fixed; top:20px; right:20px; background: linear-gradient(90deg,#ffed9e,#ffc107); color:#222; padding:15px 20px; border-radius:15px; box-shadow:0 6px 18px rgba(0,0,0,0.15); font-weight:700; font-size:16px; display:none; z-index:9999; text-align:center;">
    🎉 مبروك! لقد وصلت لمستوى جديد! 🎉
</div>

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<script>
function playSound(url){ const audio = new Audio(url); audio.play(); }
function celebrateLevelUp(){
    const toast = document.getElementById('levelUpToast');
    toast.style.display='block';
    confetti({ particleCount:100, spread:70, origin:{y:0.6} });
    playSound("{{ asset('assets/audio/celebration.mp3') }}");
    setTimeout(()=> toast.style.display='none', 3000);
}

function sendAnswer(btn){
    const answer = btn.getAttribute('data-opt');
    const correct = "{{ $q['correct'] }}";
    const level = "{{ $level }}";
    const child_id = '{{ $child->id }}';
    document.querySelectorAll('.opt-btn').forEach(b => b.disabled = true);

    fetch("{{ route('animals.check') }}",{
        method:"POST",
        headers:{"Content-Type":"application/json","X-CSRF-TOKEN":"{{ csrf_token() }}"},
        body: JSON.stringify({answer,correct,level,child_id})
    })
    .then(r => r.json())
    .then(data => showResult(data))
    .catch(err => console.error(err));
}

function sendHardAnswer(){
    const input = document.getElementById('hardInput');
    const answer = input.value.trim();
    if(answer==='') return;
    const correct = "{{ $q['correct'] }}";
    const level = "{{ $level }}";
    const child_id = '{{ $child->id }}';

    fetch("{{ route('animals.check') }}",{
        method:"POST",
        headers:{"Content-Type":"application/json","X-CSRF-TOKEN":"{{ csrf_token() }}"},
        body: JSON.stringify({answer,correct,level,child_id})
    })
    .then(r => r.json())
    .then(data => showResult(data))
    .catch(err => console.error(err));
}

function showResult(data){
    const msgBox = document.getElementById('msgBox');
    const monkeyImg = document.getElementById('monkeyImg');

    if(data.status==='correct'){
        msgBox.textContent = "✔ صحيح، أحسنت!";
        msgBox.style.color = "green";
        playSound("{{ asset('assets/audio/success.mp3') }}");
        monkeyImg.src = "{{ asset('assets/monkey/happy.png') }}";

        // TTS بالفرنسية
        if(data.next_question && data.next_question.correct){
            const msg = new SpeechSynthesisUtterance();
            msg.text = data.next_question.correct;
            msg.lang = 'fr-FR';
            msg.rate = 1;
            msg.pitch = 1;
            speechSynthesis.speak(msg);
        }

        if(data.next_level) celebrateLevelUp();
    } else {
        msgBox.textContent = "❌ خطأ، حاول مرة أخرى";
        msgBox.style.color = "red";
        playSound("{{ asset('assets/audio/fail.mp3') }}");
        monkeyImg.src = "{{ asset('assets/monkey/sad.png') }}";
    }

    msgBox.style.display = 'block';
    setTimeout(()=> msgBox.style.display='none', 1200);
    setTimeout(()=>{ 
        let newLevel = data.next_level ?? "{{ $level }}";
        window.location.href = "/game/animals/{{ $child->id }}/" + newLevel;
    },1500);
}
</script>
@endsection
