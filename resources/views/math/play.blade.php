@extends('layouts.child')

@section('content')
@php $q = $questionData; @endphp

<style>
.wrapper {
    transform: scale(0.85);          /* صغّر الحجم */
    transform-origin: top center;    /* يطلع شوية للفوق */
    max-width: 760px;
    margin: 10px auto 0 auto;
    margin-top: -20px;
    background:#fff;
    border-radius:18px;
    padding:22px;
    box-shadow:0 8px 24px rgba(0, 0, 0, 1);
    background: white;
}

.header {display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;}
.level-pill {background:linear-gradient(90deg,#ffd54a,#ff8a65); color:#222; padding:8px 14px; border-radius:20px; font-weight:700;}
.options {display:grid; grid-template-columns:repeat(2,1fr); gap:12px; margin-top:12px;}
.opt-btn { padding:14px; border-radius:12px; font-size:18px; font-weight:700; border:2px solid rgba(0,0,0,0.06); cursor:pointer; background:#fff; transition:.18s;  box-shadow:0 8px 20px rgba(0, 0, 0, 1);}
.opt-btn:hover{transform:translateY(-4px);
background-color: #15ff08ff;
}
.msg {text-align:center; font-weight:800; font-size:20px; margin-top:12px; min-height:34px;}
.progress {height:18px; border-radius:12px; overflow:hidden; background:#eee;}
.progress > div{height:100%; background:linear-gradient(90deg,#7be495,#34d399); text-align:center; color:#fff; font-weight:700; line-height:18px;}
#questionText {
    text-align: center;
    font-size: 24px;
    font-weight: 700;
    color: #1f0303ff;
    background: linear-gradient(90deg, #f7f6f4ff, #ffffffff);
    padding: 12px 20px;
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.8);
    display: inline-block;
    margin: 0 auto 12px auto;
}
</style>

<div class="wrapper">
    <div class="header">
        <div>
            <h4>مرحبا {{ $child->prenom }}</h4>
            <div class="small text-muted">الطفل: {{ $child->name ?? $child->prenom }}</div>
            
            <h4 style="margin-top: 8px; font-size: 16px; font-weight: 700; color: #cd0202ff;">
             عليك تحقيق 25 نقطة للانتقال للمستوى التالي!
            </h4>
        </div>
        <div class="text-end">
            <div class="level-pill">المستوى: {{ $level }}</div>
<div class="mt-2" style="
    font-size: 16px; 
    font-weight: 700; 
    color: #444; 
    background: linear-gradient(90deg, #7be495, #34d399); 
    padding: 6px 12px; 
    border-radius: 12px; 
    display: inline-block;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
">
    النقاط: <span id="scoreNum">{{ $game->score }}</span>
</div>
        </div>
    </div>
<form action="{{ route('math.reset', $child->id) }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-danger">إعادة اللعبة للمستوى الأول</button>
</form>

    <div class="qbox">
        <h3 id="questionText" style="text-align: center;">{{ $q['question'] }}</h3>
        <div class="progress mt-3">
            <div id="scoreBar" style="width: {{ ($game->score/25)*100 }}%;background:blue">{{ $game->score }}</div>
        </div>
    </div>

    <div class="options" id="optionsBox">
        @foreach($q['options'] as $opt)
            <button class="opt-btn" data-opt="{{ $opt }}" onclick="sendAnswer(this)">{{ $opt }}</button>
        @endforeach
    </div>

    <div class="msg" id="msgBox">&nbsp;</div>

    <!-- صورة مونكي -->
    <div class="text-center mt-3">
        <img id="monkeyImg" src="{{ asset('assets/monkey/neutral.png') }}" style="width:120px;height: 120px;">
    </div>
</div>

<!-- Toast Level Up -->
<!-- Toast Level Up -->
<div id="levelUpToast" style="
    position:fixed; top:20px; right:20px; 
    background: linear-gradient(90deg,#ffed9e,#ffc107);
    color:#222; padding:15px 20px; border-radius:15px;
    box-shadow:0 6px 18px rgba(0,0,0,0.15);
    font-weight:700; font-size:18px;
    display:none; z-index:10000; /* <--- akthar men canvas */
    text-align:center;
">
    🎉 مبروك! لقد وصلت لمستوى جديد! 🎉
</div>

<canvas id="fireworks-canvas" style="position:fixed;top:0;left:0;width:100%;height:100%;pointer-events:none;z-index:9999;"></canvas>


<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>


<!-- <canvas id="fireworks-canvas" style="position:fixed;top:0;left:0;width:100%;height:100%;pointer-events:none;z-index:9999;"></canvas> -->

<script>
/* ======== Sound ======== */
function playSound(url){ new Audio(url).play(); }

/* ======== Fireworks ======== */
class Firework{
  constructor(ctx,w,h){ this.ctx=ctx; this.w=w; this.h=h; this.reset(); }
  reset(){ this.x=Math.random()*this.w; this.y=this.h; this.color=`hsl(${Math.random()*360},100%,60%)`; this.dx=(Math.random()-0.5)*3; this.dy=-(Math.random()*10+10); this.exploded=false; this.particles=[]; }
  launch(){ this.x+=this.dx; this.y+=this.dy; this.ctx.beginPath(); this.ctx.moveTo(this.x-this.dx,this.y-this.dy); this.ctx.lineTo(this.x,this.y); this.ctx.strokeStyle=this.color; this.ctx.stroke(); if(this.y <= this.h*(Math.random()*0.5)) this.explode(); }
  explode(){ for(let i=0;i<60;i++){ const a=Math.random()*Math.PI*2; const s=Math.random()*5+2; this.particles.push({x:this.x,y:this.y,dx:Math.cos(a)*s,dy:Math.sin(a)*s,alpha:1,size:2+Math.random()*3,color:this.color}); } this.exploded=true; }
  updateParticles(){ for(let i=this.particles.length-1;i>=0;i--){ let p=this.particles[i]; p.x+=p.dx; p.y+=p.dy; p.dy+=0.15; p.dx*=0.99; p.alpha-=0.01; this.ctx.globalAlpha=p.alpha; this.ctx.fillStyle=p.color; this.ctx.beginPath(); this.ctx.arc(p.x,p.y,p.size,0,Math.PI*2); this.ctx.fill(); this.ctx.globalAlpha=1; if(p.alpha<=0) this.particles.splice(i,1); } }
  update(){ if(!this.exploded) this.launch(); else this.updateParticles(); if(this.exploded && this.particles.length===0) this.reset(); }
}

function celebrateLevelUp(){
    // Afficher le toast
    const toast = document.getElementById('levelUpToast');
    toast.style.display = 'block';

    // Fireworks
    new FireworksDisplay();

    // Son
    playSound("{{ asset('assets/audio/celebration.mp3') }}");

    // Cacher après 3s
    setTimeout(()=> {
        toast.style.display = 'none';
    }, 3000);

    // Garder duration pour redirect
    window.celebrateDuration = 3000;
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
  resize(){ this.canvas.width=window.innerWidth; this.canvas.height=window.innerHeight; }
  animate(){ 
      this.ctx.fillStyle="rgba(7,7,48,0.15)"; 
      this.ctx.fillRect(0,0,this.canvas.width,this.canvas.height); 
      this.fireworks.forEach(f=>f.update()); 
      requestAnimationFrame(()=>this.animate()); 
  }
}

function celebrateLevelUp(){
    new FireworksDisplay();
    playSound("{{ asset('/audio/celebration.mp3') }}");
    window.celebrateDuration = 10000; // 10 seconds fireworks
}

/* ======== Game Logic ======== */
function sendAnswer(btn){
    const answer = btn.getAttribute('data-opt');
    sendToServer(answer);
}

function sendToServer(answer){
    const level="{{ $level }}";
    const child_id="{{ $child->id }}";
    const correct="{{ $q['correct'] }}";

    document.querySelectorAll('.opt-btn').forEach(b=>b.disabled=true);

    fetch("{{ route('math.check') }}",{
        method:"POST",
        headers:{"Content-Type":"application/json","X-CSRF-TOKEN":"{{ csrf_token() }}"},
        body:JSON.stringify({answer,correct,level,child_id})
    }).then(r=>r.json()).then(data=>{
        const msg=document.getElementById('msgBox');
        const monkey=document.getElementById('monkeyImg');

        if(data.status==='correct'){
            msg.textContent="✔ صحيح، أحسنت!";
            msg.style.color="green";
            monkey.src="{{ asset('assets/monkey/happy.png') }}";
            playSound("{{ asset('assets/audio/success.mp3') }}");
            if(data.next_level) celebrateLevelUp();
        } else {
            msg.textContent="❌ خطأ، حاول مرة أخرى";
            msg.style.color="red";
            monkey.src="{{ asset('assets/monkey/sad.png') }}";
            playSound("{{ asset('assets/audio/fail.mp3') }}");
        }

        msg.style.display='block';
        setTimeout(()=>msg.style.display='none',1200);

        let wait = window.celebrateDuration ? window.celebrateDuration + 500 : 1500;

        setTimeout(()=>{
            let newLevel = data.next_level ?? "{{ $level }}";
            window.location.href="/math/{{ $child->id }}/"+newLevel;
        }, wait);
    }).catch(err=>console.error(err));
}
</script>

@endsection
