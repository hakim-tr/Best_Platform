@php
    // دالة الحصول على آخر مستوى لأي لعبة
    $getLevel = function($type) use ($child) {
        $last = $child->games->where('game_type', $type)->last();
        return $last->level ?? 'سهل';
    };
@endphp

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>مساحة الأطفال</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;700&display=swap" rel="stylesheet">

    <style>
    /* ===== الخلفية الأساسية ===== */
body {
    background: linear-gradient(135deg, #032129ff, #184fb5ff);
    font-family: 'Baloo 2', cursive;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    overflow-x: hidden;
}

/* ===== حاوية المحتوى ===== */
.container {
    width: 100%;
    max-width: 1400px;
    position: relative;
    z-index: 10;
}

/* ===== تأثير الثلج ===== */
.snow, .snow:before, .snow:after {
    position: fixed;
    top: -600px;
    left: 0;
    right: 0;
    bottom: 0;
    pointer-events: none;
    background-image:
        radial-gradient(3px 3px at 20px 30px, #fff 50%, transparent),
        radial-gradient(4px 4px at 150px 80px, #fff 50%, transparent),
        radial-gradient(2px 2px at 300px 120px, #fff 50%, transparent),
        radial-gradient(4px 4px at 500px 300px, #fff 50%, transparent),
        radial-gradient(3px 3px at 250px 400px, #fff 50%, transparent);
    background-size: 600px 600px;
    animation: snowfall 7s linear infinite;
}

.snow:before {
    content: "";
    opacity: 0.7;
    filter: blur(1.5px);
    animation-duration: 14s;
}

.snow:after {
    content: "";
    opacity: 0.4;
    filter: blur(3px);
    animation-duration: 10s;
}

@keyframes snowfall {
    to { transform: translateY(600px); }
}

/* ===== الشريط العلوي ===== */
.top-menu {
    background: #fff;
    padding: 15px 25px;
    border-radius: 12px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.top-menu .fw-bold {
    font-size: 1.5rem;
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-8px); }
}

/* ===== منطقة اللعب ===== */
.game-center {
    background: #0d8af077;
    border-radius: 25px;
    padding: 40px;
    min-height: 600px;
    width: 100%;
    border: 2px dashed #58ff0bff;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

/* ===== قوائم جانبية ===== */
.side-menu {
    width: 160px;
    padding: 20px;
    border-radius: 18px;
    height: fit-content;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.76);
}

/* ===== شبكة الأيقونات ===== */
.icon-grid {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

/* ===== دائرة الأيقونة ===== */
.menu-icon {
    background-color: #ffffff;
    width: 110px;
    height: 110px;
    border-radius: 50%;
    margin: auto;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: 0 6px 20px rgba(0,0,0,0.35);
    cursor: pointer;
    transition: .3s;
    position: relative;
    overflow: hidden;
}

.menu-icon:hover {
    transform: scale(1.12) rotate(4deg);
}

/* ===== الصورة داخل الدائرة ===== */
.menu-icon img {
    width: 65%;
    height: 65%;
    object-fit: contain;
    transition: .3s;
}

/* ===== عنوان الأيقونة ===== */
.icon-label {
    font-size: 0.85rem;
    text-align: center;
    margin-top: 5px;
    color: #0835e6ff;
    font-weight: bold;
}

/* ===== التنسيق العام ===== */
.main-wrapper {
    display: flex;
    gap: 25px;
}

/* ===== موبايل & تابلت ===== */
@media (max-width: 992px) {

    .main-wrapper {
        flex-direction: column-reverse !important;
        align-items: center;
    }

    .side-menu {
        width: 100%;
        box-shadow: none;
        background: transparent;
    }

    .icon-grid {
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: center;
        gap: 18px;
    }

    .menu-icon {
        width: 90px;
        height: 90px;
    }

    .menu-icon img {
        width: 60%;
        height: 60%;
    }

    .icon-label {
        font-size: 0.75rem;
    }

    .game-center {
        width: 100%;
    }
}
    </style>
</head>

<body>

<div class="snow"></div>

<div class="container mt-3">

    <div class="top-menu">
        <div class="fw-bold">👋 مرحبا {{ $child->prenom }}</div>

        <div>
            <a href="{{ route('logout') }}" class="btn btn-outline-danger btn-sm">تسجيل الخروج</a>
            <a href="{{ route('child.dashboard',$child->id) }}" class="btn btn-outline-danger btn-sm">Dashboard</a>
            <a href="{{ route('alphabet.fr') }}" class="btn btn-primary btn-sm">تعلم الحروف 🇫🇷</a>
            <a href="{{ route('numbers.fr') }}" class="btn btn-warning btn-sm">تعلم الأرقام 🔢</a>
        </div>
    </div>

  <div class="main-wrapper">

    {{-- 🟦 الألعاب (يمين) --}}
    <div class="side-menu">
        <div class="icon-grid">

            <a href="{{ route('math.play', ['childId'=>$child->id,'level'=>$getLevel('math')]) }}" class="menu-icon">
                <img src="/assets/images/math.png">
                <div class="icon-label">رياضيات</div>
            </a>

            <a href="{{ route('alphabet.play', ['childId'=>$child->id,'level'=>$getLevel('alphabet')]) }}" class="menu-icon">
                <img src="/assets/images/alphabet.png">
                <div class="icon-label">الحروف</div>
            </a>

            <a href="{{ route('animals.play', ['childId'=>$child->id,'level'=>$getLevel('animals')]) }}" class="menu-icon">
                <img src="/assets/images/animals.png">
                <div class="icon-label">الحيوانات</div>
            </a>

            <a href="{{ route('fruits.play', ['childId'=>$child->id,'level'=>$getLevel('fruits')]) }}" class="menu-icon">
                <img src="/assets/images/fruits.png">
                <div class="icon-label">الفواكه</div>
            </a>

            <a href="{{ route('transport.play', ['childId'=>$child->id,'level'=>$getLevel('transport')]) }}" class="menu-icon">
                <img src="/assets/images/transport.png">
                <div class="icon-label">النقل</div>
            </a>

            <a href="{{ route('colorshapes.play', ['childId'=>$child->id,'level'=>$getLevel('colors')]) }}" class="menu-icon">
                <img src="/assets/images/color.png">
                <div class="icon-label">الألوان</div>
            </a>

            <a href="{{ route('numbers.play', ['childId'=>$child->id,'level'=>$getLevel('numbers')]) }}" class="menu-icon">
                <img src="/assets/images/number.png">
                <div class="icon-label">الأرقام</div>
            </a>

        </div>
    </div>

    {{-- 🟩 منطقة اللعب (وسط) --}}
    <div class="game-center">
        @yield('content')
    </div>

    {{-- 🟨 الدروس (يسار) --}}
    <div class="side-menu">
        <div class="icon-grid">

            
@php
    $lastGreeting = $child->games->where('game_type', 'greetings')->sortByDesc('id')->first();
    $greetingLevel = $lastGreeting->level ?? 'سهل';
@endphp

<a href="{{ route('greetings.start', ['childId' => $child->id, 'level' => $greetingLevel]) }}" 
   class="menu-icon" data-level="{{ $greetingLevel }}">
    <img src="/assets/images/greetings.png" alt="التحية والتعارف">
    <div class="icon-label">🗣️ التحية والتعارف</div>
</a>
@php
    $lastFamilyGame = $child->games->where('game_type', 'family')->sortByDesc('id')->first();
    $familyLevel = $lastFamilyGame->level ?? 1;
@endphp

<a href="{{ route('family.start', [$child->id, $familyLevel]) }}" class="menu-icon">
    <img src="/assets/images/family.png" alt="درس العائلة">
    <div class="icon-label"> العائلة</div>
</a>

@php
    // آخر لعبة أيام الأسبوع
    $lastWeekGame = $child->games->where('game_type', 'week')->sortByDesc('id')->first();
    $weekLevel = $lastWeekGame->level ?? 'سهل';
@endphp

<a href="{{ route('week.start', [$child->id, $weekLevel]) }}" class="menu-icon">
    <img src="/assets/images/week.png" alt="درس أيام الأسبوع">
    <div class="icon-label"> أيام الأسبوع</div>
</a>
@php
    // آخر لعبة الأشهر
    $lastMonthGame = $child->games->where('game_type', 'months')->sortByDesc('id')->first();
    $monthLevel = $lastMonthGame->level ?? 'سهل';
@endphp

<a href="{{ route('months.start', [$child->id, $monthLevel]) }}" class="menu-icon" data-level="{{ $monthLevel }}">
    <img src="/assets/images/months.png" alt="درس الأشهر">
    <div class="icon-label"> الأشهر</div>
</a>

          

{{-- 🌳🌼 لعبة الأشجار والزهور --}}
@php
    $lastFlowers = $child->games->where('game_type', 'flowers')->sortByDesc('id')->first();
    $flowersLevel = $lastFlowers->level ?? 'سهل';
@endphp

<a href="{{ route('flowers.start', [$child->id, $flowersLevel]) }}" class="menu-icon" data-level="{{ $flowersLevel }}">
    <img src="/assets/images/flower-tree.png" alt="لعبة الأشجار والزهور">
    <div class="icon-label"> الأشجار والزهور</div>
</a>
        </div>
    </div>

</div>

</body>
</html>
