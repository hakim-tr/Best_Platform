@extends('layouts.child')

@section('content')
@php $q = $questionData; @endphp

<style>
.wrapper{transform:scale(0.85);max-width:760px;margin:10px auto;padding:22px;background:#fff;border-radius:18px;box-shadow:0 8px 24px rgba(0,0,0,0.98);}
.header{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;}
.level-pill{background:linear-gradient(90deg,#ffd54a,#ff8a65);color:#222;padding:8px 14px;border-radius:20px;font-weight:700;}
.options{display:grid;grid-template-columns:repeat(2,1fr);gap:12px;margin-top:12px;}
.opt-btn{padding:14px;border-radius:12px;font-size:18px;font-weight:700;border:2px solid rgba(0,0,0,0.06);cursor:pointer;background:#fff;transition:.18s;box-shadow:0 6px 18px rgba(0,0,0,0.85);}
.opt-btn:hover{transform:translateY(-4px);background-color: #1eff05ff}
.msg{text-align:center;font-weight:800;font-size:20px;margin-top:12px;min-height:34px;}
.progress{height:18px;border-radius:12px;overflow:hidden;background:#eee;}
.progress>div{height:100%;background:linear-gradient(90deg,#7be495,#34d399);text-align:center;color:#fff;font-weight:700;line-height:18px;}
.number-img{display:block;margin:20px auto;width:80px;height:80px;object-fit:contain;border-radius:16px;box-shadow:0 6px 18px rgba(0,0,0,0.1);}
.audio-btn{margin:5px auto;display:block;padding:6px 12px;border-radius:8px;background:#ffd54a;border:none;cursor:pointer;font-weight:700;}
#fireworks-canvas{position:fixed;top:0;left:0;width:100%;height:100%;pointer-events:none;z-index:9999;}
</style>

<div class="wrapper">
    <div class="header">
        <div>
            <h4 style="background-color: #ff8a65;">مرحبا {{ $child->prenom }}</h4>
            <div class="small text-muted">الطفل: {{ $child->name ?? $child->prenom }}</div>
        </div>
        <div class="text-end">
            <div class="level-pill">المستوى: {{ $level }}</div>
            <div class="mt-2 small text-muted">النقاط: <span id="scoreNum">{{ $game->score }}</span>/10</div>
        </div>
    </div>

    @if($q['img'])
        <img src="{{ asset('assets/audio/numbers/'.$q['img']) }}" class="number-img">
    @endif

    @if($q['audio'])
        <button class="audio-btn" onclick="document.getElementById('qAudio').play()">🔊 استمع للصوت</button>
        <audio id="qAudio" src="{{ asset('assets/audio/numbers/'.$q['audio']) }}"></audio>
    @endif

    <div class="qbox text-center">
        <h3>{{ $q['question'] }}</h3>
        <div class="progress mt-3">
            <div id="scoreBar" style="width:{{ ($game->score/10)*100 }}%">{{ $game->score }}/10</div>
        </div>
    </div>

    @if(count($q['options'])>0)
        <div class="options">
            @foreach($q['options'] as $opt)
                <button class="opt-btn" data-opt="{{ $opt }}">{{ $opt }}</button>
            @endforeach
        </div>
    @else
        <div class="text-center mt-3">
            <input type="text" id="hardInput" placeholder="اكتب الرقم" style="padding:10px;font-size:16px;border-radius:8px;width:60%;">
            <button class="audio-btn" id="hardSubmit">تحقق</button>
        </div>
    @endif

    <div class="text-center">
        <img id="monkeyImg" src="{{ asset('assets/monkey/neutral.png') }}" style="width:120px;height:120px;">
        <div class="msg" id="msgBox">&nbsp;</div>
    </div>
</div>

<canvas id="fireworks-canvas"></canvas>

<script>
document.addEventListener("DOMContentLoaded", function(){

    // ======== Sound ========
    function playSound(url){ new Audio(url).play(); }

    // ======== Fireworks ========
    class Firework{
        constructor(ctx,w,h){ this.ctx=ctx; this.w=w; this.h=h; this.reset(); }
        reset(){ this.x=Math.random()*this.w; this.y=this.h; this.color=`hsl(${Math.random()*360},100%,60%)`; this.dx=(Math.random()-0.5)*3; this.dy=-(Math.random()*10+10); this.exploded=false; this.particles=[]; }
        launch(){ this.x+=this.dx; this.y+=this.dy; this.ctx.beginPath(); this.ctx.moveTo(this.x-this.dx,this.y-this.dy); this.ctx.lineTo(this.x,this.y); this.ctx.strokeStyle=this.color; this.ctx.stroke(); if(this.y <= this.h*(Math.random()*0.5)) this.explode(); }
        explode(){ for(let i=0;i<60;i++){ const a=Math.random()*Math.PI*2; const s=Math.random()*5+2; this.particles.push({x:this.x,y:this.y,dx:Math.cos(a)*s,dy:Math.sin(a)*s,alpha:1,size:2+Math.random()*3,color:this.color}); } this.exploded=true; }
        updateParticles(){ for(let i=this.particles.length-1;i>=0;i--){ let p=this.particles[i]; p.x+=p.dx; p.y+=p.dy; p.dy+=0.15; p.dx*=0.99; p.alpha-=0.01; this.ctx.globalAlpha=p.alpha; this.ctx.fillStyle=p.color; this.ctx.beginPath(); this.ctx.arc(p.x,p.y,p.size,0,Math.PI*2); this.ctx.fill(); this.ctx.globalAlpha=1; if(p.alpha<=0) this.particles.splice(i,1); } }
        update(){ if(!this.exploded) this.launch(); else this.updateParticles(); if(this.exploded && this.particles.length===0) this.reset(); }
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
        animate(){ this.ctx.fillStyle="rgba(7,7,48,0.15)"; this.ctx.fillRect(0,0,this.canvas.width,this.canvas.height); this.fireworks.forEach(f=>f.update()); requestAnimationFrame(()=>this.animate()); }
    }

    function celebrateLevelUp(){
        new FireworksDisplay();
        playSound("{{ asset('audio/celebration.mp3') }}");
        window.celebrateDuration = 10000;
    }

    // ======== Game Logic ========
    function sendToServer(answer){
        const level="{{ $level }}";
        const child_id="{{ $child->id }}";
        const correct="{{ $q['correct'] }}";

        document.querySelectorAll('.opt-btn').forEach(b=>b.disabled=true);

        fetch("{{ route('numbers.check') }}",{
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
                window.location.href="/numbers/{{ $child->id }}/"+newLevel;
            }, wait);
        }).catch(err=>console.error(err));
    }

    // ======== Buttons Event ========
    document.querySelectorAll('.opt-btn').forEach(btn=>{
        btn.addEventListener('click', ()=> sendToServer(btn.getAttribute('data-opt')));
    });

    const hardSubmit = document.getElementById('hardSubmit');
    if(hardSubmit){
        hardSubmit.addEventListener('click', ()=>{
            const v=document.getElementById('hardInput').value.trim();
            if(v!=='') sendToServer(v);
        });
    }

});
</script>

@endsection
