@extends('layouts.child')

@section('content')

<style>
/* ==== PAGE BACKGROUND ==== */
body {
  margin:0;
  background:linear-gradient(to bottom,#0a1f3b,#1b3b5f,#2a4973,#1b3b5f,#0a1f3b);
  overflow-x:hidden;
}
html { height:auto; overflow-x:hidden; overflow-y:auto; }

/* ==== FIREWORKS ==== */
#fireworks-canvas{
  position:fixed; top:0; left:0;
  width:100%; height:100%;
  pointer-events:none; z-index:9000;
}

.title{
  position:fixed; top:50px; left:50%;
  transform:translateX(-50%);
  color:#fff; font-family:"Montserrat",sans-serif;
  font-size:clamp(2rem,5vw,4rem);
  text-align:center;
  letter-spacing:0.3em;
  font-weight:200;
  text-shadow:0 0 20px rgba(255,255,255,.7);
  opacity:0; transition:1s; z-index:9999;
}
.title span{ display:block; font-size:0.5em; opacity:0.9; }

/* ==== GAME BOX ==== */
.wrapper {
    max-width: 700px;
    margin: 20px auto;
    background:#fff;
    border-radius:18px;
    padding:20px;
    box-shadow:0 8px 24px rgba(0,0,0,0.08);
    transform: scale(0.85);
    transform-origin: top center;
}

.header {display:flex; justify-content:space-between; margin-bottom:10px;}
.level-pill {background:linear-gradient(90deg,#ffd54a,#ff8a65); color:#222; padding:8px 14px; border-radius:20px; font-weight:700;}

.options {display:grid; grid-template-columns:repeat(2,1fr); gap:12px; margin-top:10px;}
.opt-btn {
    padding:14px;
    border-radius:12px;
    font-size:18px;
    font-weight:700;
    border:2px solid rgba(0,0,0,0.06);
    cursor:pointer;
    background:#fff;
    transition:.18s;
    box-shadow:0 6px 18px rgba(0,0,0,0.06);
}
.opt-btn:hover{transform:translateY(-4px);}

.msg {text-align:center; font-weight:800; font-size:20px; margin-top:12px; min-height:34px;}

.progress {height:18px; border-radius:12px; overflow:hidden; background:#eee;}
.progress > div{
    height:100%;
    background:linear-gradient(90deg,#7be495,#34d399);
    text-align:center;
    color:#fff;
    font-weight:700;
}

.fruit-img {
    display:block;
    margin:20px auto;
    width:300px;
    height:300px;
    object-fit:contain;
    border-radius:16px;
    box-shadow:0 6px 18px rgba(0,0,0,1);
}

.monkey-img{
    width:150px;
    margin:10px auto;
    display:block;
}

.audio-btn {
    margin:10px auto;
    display:block;
    padding:8px 14px;
    border-radius:8px;
    background:#ffd54a;
    border:none;
    cursor:pointer;
    font-weight:700;
}

input[type=text]{
    width:60%;
    padding:10px;
    font-size:18px;
    border-radius:8px;
    margin-top:10px;
}
</style>

{{-- FIREWORKS + TITLE --}}
<h1 class="title" id="levelTitle">🎉 مبروك 🎉 <span>لقد وصلت لمستوى جديد</span></h1>
<canvas id="fireworks-canvas"></canvas>

<div class="game-content">

    @php $q = $questionData; @endphp

    <div class="wrapper">

        {{-- HEADER --}}
        <div class="header">
            <div>
                <h4>مرحبا {{ $child->prenom }}</h4>
                <small class="text-muted">الطفل: {{ $child->name ?? $child->prenom }}</small>
            </div>

            <div class="text-end">
                <div class="level-pill">المستوى: {{ $level }}</div>
                <div class="mt-2 small text-muted">
                    النقاط: <span id="scoreNum">{{ $game->score }}</span>/10
                </div>
            </div>
        </div>
<form action="{{ route('fruits.reset', $child->id) }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-danger">إعادة اللعبة للمستوى الأول</button>
</form>

        {{-- FRUIT IMAGE --}}
        @if($q['img'])
            <img src="{{ $q['img'] }}" class="fruit-img" alt="fruit">
        @endif

        {{-- AUDIO BUTTON --}}
        @if($q['correct'])
    <button class="audio-btn" onclick="speakText('{{ $q['correct'] }}')">🔊 Écouter le son</button>
@endif

<script>
function speakText(text){
    const msg = new SpeechSynthesisUtterance();
    msg.text = text;
    msg.lang = 'fr-FR'; // أو 'ar-SA' إذا بغيت بالعربية
    msg.rate = 1;       // سرعة الكلام
    msg.pitch = 1;      // نبرة الصوت
    speechSynthesis.speak(msg);
}
</script>
        {{-- QUESTION TEXT --}}
        <div class="qbox text-center">
            <h3 id="questionText">{{ $q['question'] }}</h3>

            <div class="progress mt-3">
                <div id="scoreBar" style="width: {{ ($game->score/10)*100 }}%">
                    {{ $game->score }}/10
                </div>
            </div>
        </div>

        {{-- OPTIONS --}}
        @if(count($q['options']) > 0)
            <div class="options" id="optionsBox">
                @foreach($q['options'] as $opt)
                    <button class="opt-btn" onclick="sendAnswer('{{ $opt }}')">{{ $opt }}</button>
                @endforeach
            </div>

        {{-- HARD MODE INPUT --}}
        @else
            <div class="text-center mt-3">
                <input type="text" id="hardInput" placeholder="Écris la réponse">
                <button type="button" class="audio-btn" onclick="sendHardAnswer()">✔ Envoyer</button>
            </div>
        @endif

        {{-- FEEDBACK --}}
        <img id="monkeyImg" src="{{ asset('assets/monkey/neutral.png') }}" class="monkey-img">
        <div class="msg" id="msgBox">&nbsp;</div>

    </div>
</div>


{{-- ===================== JS ===================== --}}
<!-- <script>

function sendAnswer(v){ sendToServer(v); }

function sendHardAnswer(){
    const v=document.getElementById("hardInput").value.trim();
    if(v==="") return alert("Merci d'écrire une réponse !");
    sendToServer(v);
}

function sendToServer(answer){

    fetch("{{ route('fruits.check') }}", {   // ✔ صحيح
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
    })
    .then(r=>r.json())
    .then(data=>{
        
        const msg=document.getElementById("msgBox");
        const monkey=document.getElementById("monkeyImg");

        if(data.status==="correct"){
            msg.textContent="✔ صحيح!";
            msg.style.color="green";
            monkey.src="{{ asset('assets/monkey/happy.png') }}";
        } else {
            msg.textContent="❌ خطأ!";
            msg.style.color="red";
            monkey.src="{{ asset('assets/monkey/sad.png') }}";
        }

        setTimeout(()=>{
            let next = data.next_level ?? "{{ $level }}";
            window.location.href = "/game/fruits/{{ $child->id }}/" + next;
        }, 1500);

    });
}

</script> -->

{{-- ===================== FIREWORKS JS ===================== --}}
<script>
class Firework{
  constructor(ctx,w,h){ this.ctx=ctx; this.w=w; this.h=h; this.reset(); }
  reset(){ this.x=Math.random()*this.w; this.y=this.h;
    this.color=`hsl(${Math.random()*360},100%,60%)`;
    this.dx=(Math.random()-0.5)*3; this.dy=-(Math.random()*10+10);
    this.exploded=false; this.particles=[];
  }
  launch(){
    this.x+=this.dx; this.y+=this.dy;
    this.ctx.beginPath(); 
    this.ctx.moveTo(this.x-this.dx, this.y-this.dy);
    this.ctx.lineTo(this.x, this.y);
    this.ctx.strokeStyle=this.color; 
    this.ctx.stroke();
    if(this.y <= this.h*(Math.random()*0.5)){ this.explode(); }
  }
  explode(){
    for(let i=0;i<60;i++){
      const a=Math.random()*Math.PI*2; 
      const s=Math.random()*5+2;
      this.particles.push({
        x:this.x,y:this.y,
        dx:Math.cos(a)*s,
        dy:Math.sin(a)*s,
        alpha:1,
        size:2+Math.random()*3,
        color:this.color
      });
    }
    this.exploded=true;
  }
  updateParticles(){
    for(let i=this.particles.length-1;i>=0;i--){
      let p=this.particles[i];
      p.x += p.dx; 
      p.y += p.dy; 
      p.dy+=0.15; 
      p.dx*=0.99;
      p.alpha -= 0.01;
      this.ctx.globalAlpha = p.alpha;
      this.ctx.fillStyle = p.color;
      this.ctx.beginPath(); 
      this.ctx.arc(p.x,p.y,p.size,0,Math.PI*2); 
      this.ctx.fill();
      this.ctx.globalAlpha=1;
      if(p.alpha<=0) this.particles.splice(i,1);
    }
  }
  update(){
    if(!this.exploded) this.launch(); 
    else this.updateParticles();
    if(this.exploded && this.particles.length===0) this.reset();
  }
}

class FireworksDisplay{
  constructor(){
    this.canvas=document.getElementById("fireworks-canvas");
    this.ctx=this.canvas.getContext("2d");
    this.resize();
    this.fireworks=Array.from({length:7},()=>new Firework(this.ctx,this.canvas.width,this.canvas.height));
    window.addEventListener("resize",()=>this.resize());
    this.animate();
  }
  resize(){
    this.canvas.width=window.innerWidth;
    this.canvas.height=window.innerHeight;
  }
  animate(){
    this.ctx.fillStyle="rgba(7,7,48,0.15)";
    this.ctx.fillRect(0,0,this.canvas.width,this.canvas.height);
    this.fireworks.forEach(f=>f.update());
    requestAnimationFrame(()=>this.animate());
  }
}

function playSound(url){ new Audio(url).play(); }

function celebrateLevelUp(){
    const t=document.getElementById("levelTitle");
    t.style.opacity = 1;
    new FireworksDisplay();
    playSound("{{ asset('audio/celebration.mp3') }}");

    window.celebrateDuration = 10000;
    setTimeout(()=>{ t.style.opacity = 0; }, window.celebrateDuration);
}
</script>


{{-- ===================== GAME ANSWER HANDLING ===================== --}}
<script>
function sendAnswer(value){
    sendToServer(value);
}

function sendHardAnswer(){
    const v=document.getElementById("hardInput").value.trim();
    if(v==="") return alert("Merci d'écrire une réponse !");
    sendToServer(v);
}

function sendToServer(answer){

    fetch("{{ route('fruits.check') }}",{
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
    })
    .then(r=>r.json())
    .then(data=>{
        const msg=document.getElementById("msgBox");
        const monkey=document.getElementById("monkeyImg");

        if(data.status==="correct"){
            msg.textContent="✔ صحيح!";
            msg.style.color="green";
            monkey.src="{{ asset('assets/monkey/happy.png') }}";
            playSound("{{ asset('assets/audio/success.mp3') }}");

            if(data.next_level){
                celebrateLevelUp();
            }

        } else {
            msg.textContent="❌ خطأ!";
            msg.style.color="red";
            monkey.src="{{ asset('assets/monkey/sad.png') }}";
            playSound("{{ asset('assets/audio/fail.mp3') }}");
        }

        let wait = window.celebrateDuration ? window.celebrateDuration + 800 : 1500;

        setTimeout(()=>{
            let newLevel = data.next_level ?? "{{ $level }}";
            window.location.href="/game/fruits/{{ $child->id }}/" + newLevel;
        }, wait);

    });
}
</script>


@endsection
