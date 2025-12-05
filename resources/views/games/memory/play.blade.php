@extends('layouts.child')

@section('content')

<style>
/* 🌈 تصميم جذاب واحترافي للأطفال */
.game-wrapper{
    max-width:900px;
    margin:25px auto;
    padding:30px;
    background: #000000ff;
    border-radius:25px;
    box-shadow:0 8px 30px rgba(0,0,0,0.25);
    transform:scale(0.95);
}
.grid{
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:15px;
    margin-top:25px;
}
.card{
    width:100%;
    border-radius:16px;
    cursor:pointer;
    perspective:1000px;
}
.card-inner{
    position:relative;
    width:100%;
    height:120px;
    transition: transform 0.6s;
    transform-style: preserve-3d;
}
.card.flip .card-inner{
    transform: rotateY(180deg);
}
.card-front, .card-back{
    position:absolute;
    width:100%;
    height:100%;
    border-radius:16px;
    backface-visibility:hidden;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
    font-weight:bold;
}
.card-back{
    background:black;
    border: #26ff00e1 4px solid ;
}
.card-front{
    background:#ffffff;
    border:4px solid #ed0c0cff;
    transform: rotateY(180deg);
}
.hidden-card{
    visibility:hidden;
}
.score-box{
    background:#ff7043;
    color:#fff;
    padding:12px 20px;
    border-radius:20px;
    font-size:22px;
    font-weight:bold;
    display:inline-block;
    box-shadow:0 4px 15px rgba(0,0,0,0.2);
}
.msg{
    text-align:center;
    margin-top:15px;
    font-size:20px;
    font-weight:bold;
    min-height:32px;
}
button.restart-btn{
    margin-top:12px;
    padding:10px 20px;
    border-radius:12px;
    cursor:pointer;
    font-size:16px;
    background:#4caf50;
    color:#fff;
    border:none;
    transition: transform 0.2s, background 0.2s;
}
button.restart-btn:hover{
    transform: scale(1.1);
    background:#43a047;
}
</style>

<div class="game-wrapper">
    <h3 class="text-center mb-3">🧠 لعبة الذاكرة للأطفال - 20 بطاقة</h3>

    <div class="text-center">
        <div class="score-box">النقاط: <span id="score">0</span></div>
    </div>

    <div class="grid" id="memoryGrid"></div>

    <div class="msg" id="msgBox"></div>
</div>

<script>
let cards = @json(array_slice($cards,0,10)); // 10 أزواج = 20 بطاقة
cards = [...cards,...cards]; // نسخ كل بطاقة لتصبح أزواج
shuffleArray(cards);

let selected = [];
let matched = 0;
let score = 0;

const grid = document.getElementById("memoryGrid");
const msgBox = document.getElementById("msgBox");

function createCards(){
    grid.innerHTML = "";
    cards.forEach((item,i)=>{
        grid.innerHTML += `
        <div class="card" data-id="${i}" onclick="flipCard(this)">
            <div class="card-inner">
                <div class="card-back">❓</div>
                <div class="card-front">
                    <img src="/assets/memory/${item.img}" style="width:60px;height:60px;object-fit:cover;border-radius:8px">
                </div>
            </div>
        </div>
        `;
    });
}
createCards();

function flipCard(card){
    let id = card.getAttribute("data-id");
    if(selected.find(s=>s.id==id)) return;
    card.classList.add("flip");

    let frontImg = card.querySelector(".card-front").innerHTML;
    selected.push({id, card, img: frontImg});

    if(selected.length === 2){
        setTimeout(checkMatch, 800);
    }
}

function checkMatch(){
    let [c1, c2] = selected;

    if(c1.img === c2.img){
        c1.card.classList.add("hidden-card");
        c2.card.classList.add("hidden-card");

        score++;
        matched += 2;
        document.getElementById("score").innerText = score;
        msgBox.innerHTML = "✔ ممتاز! تطابق صحيح";
        msgBox.style.color = "green";

        if(matched === cards.length){
            setTimeout(()=>{ finishGame(); }, 600);
        }

    } else {
        c1.card.classList.remove("flip");
        c2.card.classList.remove("flip");
        msgBox.innerHTML = "❌ خطأ.. حاول مرة أخرى";
        msgBox.style.color = "red";
    }
    selected = [];
}

function finishGame(){
    msgBox.innerHTML = "🎉 مبروك! أنهيت اللعبة. اضغط لإعادة اللعب";

    let restartBtn = document.createElement("button");
    restartBtn.innerText = "إعادة اللعب";
    restartBtn.classList.add("restart-btn");
    restartBtn.onclick = () => resetGame();

    msgBox.appendChild(document.createElement("br"));
    msgBox.appendChild(restartBtn);
}

function resetGame(){
    selected = [];
    matched = 0;
    score = 0;
    document.getElementById("score").innerText = score;
    msgBox.innerHTML = "";
    shuffleArray(cards);
    createCards();
}

function shuffleArray(array){
    for(let i=array.length-1;i>0;i--){
        let j=Math.floor(Math.random()*(i+1));
        [array[i], array[j]]=[array[j], array[i]];
    }
}
</script>

@endsection
