<!-- <!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Jeu des lettres avec voix</title>
<style>
body { font-family: Arial; background:#f0f8ff; text-align:center; padding:20px; }
.card { background:white; padding:20px; border-radius:15px; width:350px; margin:auto; box-shadow:0 0 10px #ccc; }
.btn { padding:10px 18px; border:none; margin:5px; border-radius:10px; cursor:pointer; background:#007bff; color:white; }
.choice { font-size:25px; background:#ffd54f; }
#message { font-size:20px; margin-top:10px; }
</style>
</head>
<body>
<div class="card">
    <h2>Niveau actuel: <span id="level">1</span></h2>
    <h4>Score: <span id="score">0</span>/5</h4>
    <div id="gameArea"></div>
    <div id="message"></div>
</div>

<script>
let currentLevel = 1;
let score = 0;
const letters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ".split("");
const words = ["CHAT","LIVRE","SOLEIL","POMME","MAISON"];

function speak(text){
    const msg = new SpeechSynthesisUtterance();
    msg.text = text;
    msg.lang = "fr-FR";
    window.speechSynthesis.speak(msg);
}

function startGame() {
    let gameArea = document.getElementById("gameArea");
    gameArea.innerHTML = "";
    document.getElementById("message").innerHTML = "";

    if(currentLevel===1) levelOne();
    else if(currentLevel===2) levelTwo();
}

function levelOne(){
    let gameArea = document.getElementById("gameArea");
    let correct = letters[Math.floor(Math.random()*letters.length)];
    // ينطق الحرف مرتين
    speak(correct);
    setTimeout(()=>speak(correct), 700);

    gameArea.innerHTML = `<h3>Quelle est cette lettre ? Écoute le son puis choisis :</h3>`;
    let choices = shuffle([...letters].slice(0,3).concat(correct));
    choices.forEach(c=>{
        gameArea.innerHTML += `<button class="btn choice" onclick="checkAnswer('${c}','${correct}')">${c}</button>`;
    });
}

function levelTwo(){
    let word = words[Math.floor(Math.random()*words.length)];
    let missingIndex = Math.floor(Math.random()*word.length);
    let correct = word[missingIndex];
    let display = word.split(""); display[missingIndex]="_";
    // ينطق الكلمة مرتين
    speak(word);
    setTimeout(()=>speak(word), 1000);

    let gameArea = document.getElementById("gameArea");
    gameArea.innerHTML = `<h3>Complète la lettre manquante après avoir entendu la mot :</h3>
        <h1 style="font-size:45px;color:#3f51b5">${display.join(" ")}</h1>`;
    let choices = shuffle([...letters].slice(0,2).concat(correct));
    choices.forEach(c=>{
        gameArea.innerHTML += `<button class="btn choice" onclick="checkAnswer('${c}','${correct}')">${c}</button>`;
    });
}

function checkAnswer(selected,correct){
    let msg = document.getElementById("message");
    if(selected===correct){
        msg.innerHTML="✔️ Bravo !"; 
        msg.style.color="green";
        speak("Bravo !");
        score++;
        if(score>=5){ 
            score=0; 
            currentLevel++;
            setTimeout(()=>{ speak("Congratulations !"); }, 1000);
        }
    }else{
        msg.innerHTML="❌ Essaie encore !"; 
        msg.style.color="red";
        speak("Essaie encore !");
    }
    document.getElementById("score").innerText=score;
    document.getElementById("level").innerText=currentLevel;
    setTimeout(()=>startGame(),1500);
}

function shuffle(arr){ return arr.sort(()=>Math.random()-0.5); }
startGame();
</script>
</body>
</html> -->



@extends('layouts.app')

@section('content')
@php $q = $questionData; @endphp

<style>
/* تصميم طفولي بسيط */
.wrapper { max-width:760px;margin:30px auto; background: #fff; border-radius:18px; padding:22px; box-shadow:0 8px 24px rgba(0,0,0,0.08);}
.header {display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;}
.level-pill {background:linear-gradient(90deg,#ffd54a,#ff8a65); color:#222; padding:8px 14px; border-radius:20px; font-weight:700;}
.qbox {text-align:center; padding:14px; border-radius:12px; background:linear-gradient(180deg,#f0fbff,#eaf6ff); margin-bottom:12px;}
.options {display:grid; grid-template-columns:repeat(2,1fr); gap:12px; margin-top:12px;}
.opt-btn {padding:14px; border-radius:12px; font-size:18px; font-weight:700; border:2px solid rgba(0,0,0,0.06); cursor:pointer; background:#fff; transition:.18s; box-shadow:0 6px 18px rgba(0,0,0,0.06);}
.opt-btn:hover{transform:translateY(-4px);}
.msg {text-align:center; font-weight:800; font-size:20px; margin-top:12px; min-height:34px;}
.media-img{max-width:240px; margin:12px auto; display:block;}
.media-audio{display:block; margin:10px auto;}
.progress {height:18px; border-radius:12px; overflow:hidden; background:#eee;}
.progress > div{height:100%; background:linear-gradient(90deg,#7be495,#34d399); text-align:center; color:#fff; font-weight:700; line-height:18px;}
</style>

<div class="wrapper">
    <div class="header">
        <div>
            <h4>مرحبا {{ $child->prenom }}</h4>
            <div class="small text-muted">الطفل: {{ $child->name ?? $child->child_name }}</div>
        </div>
        <div class="text-end">
            <div class="level-pill">المستوى: {{ $level }}</div>
            <div class="mt-2 small text-muted">النقاط: <span id="scoreNum">{{ $game->score }}</span>/10</div>
        </div>
    </div>

    <div class="qbox">
        <h3 id="questionText">{{ $q['question'] }}</h3>

        @if($q['media'])
            @if(str_ends_with($q['media'], '.mp3') || str_ends_with($q['media'], '.wav'))
                <audio id="qAudio" class="media-audio" controls src="{{ $q['media'] }}"></audio>
            @else
                <img id="qImg" class="media-img" src="{{ $q['media'] }}" alt="question image">
            @endif
        @endif

        <div class="progress mt-3"><div id="scoreBar" style="width:'{{ ($game->score/10)*100 }}%'">{{ $game->score }}/10</div></div>
    </div>

    <div class="options" id="optionsBox">
        @foreach($q['options'] as $opt)
            <button class="opt-btn" data-opt="{{ $opt }}" onclick="sendAnswer(this)">{{ $opt }}</button>
        @endforeach
    </div>

    <div class="msg" id="msgBox">&nbsp;</div>
</div>

<script>
function playSound(url){
    if(!url) return;
    const a = new Audio(url);
    a.play();
}

// ارسال الجواب و استقبال السؤال التالي من الخادم
function sendAnswer(btn){
    const answer = btn.getAttribute('data-opt');
    const correct = "{{ $q['correct'] }}";
    const level = "{{ $level }}";
    const child_id = '{{ $child->id }}';
    // منع الضغط المتكرر
    Array.from(document.querySelectorAll('.opt-btn')).forEach(b=>b.disabled=true);

    fetch("{{ route('colorshapes.check') }}", {
        method: "POST",
        headers: {
            "Content-Type":"application/json",
            "X-CSRF-TOKEN":"{{ csrf_token() }}"
        },
        body: JSON.stringify({ answer, correct, level, child_id })
    })
    .then(r => r.json())
    .then(data => {
        const msgBox = document.getElementById('msgBox');
        if(data.status === 'correct'){
            msgBox.textContent = data.message;
            playSound("{{ asset('assets/audio/success.mp3') }}");
        } else {
            msgBox.textContent = data.message;
            playSound("{{ asset('assets/audio/fail.mp3') }}");
        }

        // تحديث score و progress bar
        document.getElementById('scoreNum').textContent = data.score;
        document.getElementById('scoreBar').style.width = (data.score/10*100) + '%';
        document.getElementById('scoreBar').textContent = data.score + '/10';

        // لو كان مستوى جديد (وصل 10) نبدلو الصفحة للمستوى الجديد
        if(data.next_level){
            setTimeout(()=> {
                window.location.href = "/game/{{ $child->id }}/" + data.next_level;
            }, 1200);
            return;
        }

        // نعمر السؤال الجديد في الواجهة بلا reload
        const nq = data.next_question;
        setTimeout(()=> {
            // استبدال السؤال
            document.getElementById('questionText').textContent = nq.question;
            // image or audio
            const media = nq.media;
            // حذف الوسائط القديمة
            const oldAudio = document.getElementById('qAudio');
            const oldImg = document.getElementById('qImg');
            if(oldAudio) oldAudio.remove();
            if(oldImg) oldImg.remove();

            const optionsBox = document.getElementById('optionsBox');
            optionsBox.innerHTML = '';
            nq.options.forEach(opt => {
                const b = document.createElement('button');
                b.className = 'opt-btn';
                b.setAttribute('data-opt', opt);
                b.textContent = opt;
                b.onclick = function(){ sendAnswer(this); };
                optionsBox.appendChild(b);
            });

            if(media){
                if(media.endsWith('.mp3') || media.endsWith('.wav')){
                    const a = document.createElement('audio');
                    a.id='qAudio';
                    a.className='media-audio';
                    a.controls=true;
                    a.src=media;
                    optionsBox.parentNode.querySelector('.qbox').insertBefore(a, document.getElementById('optionsBox'));
                    a.play();
                } else {
                    const img = document.createElement('img');
                    img.id='qImg';
                    img.className='media-img';
                    img.src = media;
                    optionsBox.parentNode.querySelector('.qbox').insertBefore(img, document.getElementById('optionsBox'));
                }
            }

            // تفريغ الرسالة و إعادة تفعيل الأزرار
            document.getElementById('msgBox').textContent = '';
            Array.from(document.querySelectorAll('.opt-btn')).forEach(b=>b.disabled=false);
        }, 900);
    })
    .catch(err => {
        console.error(err);
        alert('خطأ في الشبكة');
        Array.from(document.querySelectorAll('.opt-btn')).forEach(b=>b.disabled=false);
    });
}
</script>
@endsection
