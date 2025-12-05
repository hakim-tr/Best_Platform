<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>مساحة الأطفال</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Baloo 2', cursive;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            background: linear-gradient(135deg, #a0e9fd, #a0bffdff);
            overflow-x: hidden;
        }

        .container {
            width: 100%;
            max-width: 1400px;
            position: relative;
            z-index: 10;
        }
        #alyassar{
            background: linear-gradient(135deg, #ffffffff, #f5f1f0ff);
            width: 100%;
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            margin-bottom: 40px;
            border: dashed 2px  #170bf7ff;
        
        }
        /* ❄ الثلج */
        
        .snow:after { content: ""; opacity:0.4; filter: blur(3px); animation-duration:10s;}
        .snow:before{ content:""; opacity:0.7; filter: blur(1.5px); animation-duration:14s;}
        @keyframes snowfall{ to{ transform: translateY(600px); } }

        /* HEADER */
        .top-menu {
            background: #fff;
            padding: 15px 25px;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }
        .top-menu .fw-bold {
            font-size: 1.7rem;
            animation: bounce 2s infinite, colorPulse 3s infinite;
        }
        @keyframes bounce { 0%,100%{transform:translateY(0);} 50%{transform:translateY(-7px);} }
        @keyframes colorPulse {0%,100%{color:#444;}50%{color:#ff7f50;}}

        /* GAME CENTER */
        .game-center {
            background: #ffffff;
            border-radius: 25px;
            padding: 30px;
            min-height: 200px;
            box-shadow: 0 10px 28px rgba(0,0,0,0.14);
            border: 3px dashed #ffb347;
        }

        /* ICON GRID */
        .icon-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 22px;
        }
        .menu-icon {
            background: #1186c125;
            border-radius: 22px;
            padding: 18px;
            width: 140px;
            text-align: center;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.4);
            transition: 0.35s;
            cursor: pointer;
            opacity: 0;
            animation: floatUp 0.6s ease forwards;
            position: relative;
        }
        .menu-icon::after {
            content: attr(data-level);
            position: absolute;
            top: 8px;
            right: 8px;
            background: #ff7f50;
            color: #fff;
            font-size: 0.8rem;
            padding: 2px 6px;
            border-radius: 12px;
        }

        @keyframes floatUp { 0%{transform:translateY(20px);opacity:0;} 100%{transform:translateY(0);opacity:1;} }

        .menu-icon img {
            width: 80px; height: 80px;
            transition: 0.35s;
            animation: wiggle 3s ease-in-out infinite;
        }
        @keyframes wiggle {0%,100%{transform:rotate(0deg);}25%{transform:rotate(2deg);}75%{transform:rotate(-2deg);} }

        .menu-icon:hover {
            transform: scale(1.15) rotate(8deg);
            box-shadow: 0 12px 28px rgba(0,0,0,0.35);
        }
        .menu-icon:hover img { transform: scale(1.25) rotate(15deg); }

        .icon-label {
            margin-top: 10px;
            font-size: 1.1rem;
            font-weight: 700;
            color: #444;
        }

    </style>
</head>
<body>

<div class="snow"></div>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="top-menu">
        <div class="fw-bold">👋 مرحبا {{ $child->prenom }}</div>
        <div>
            <a href="{{ route('logout') }}" class="btn btn-outline-danger btn-sm">تسجيل الخروج</a>
            <a href="{{ route('alphabet.fr') }}" class="btn btn-primary btn-sm">الحروف 🇫🇷</a>
            <a href="{{ route('numbers.fr') }}" class="btn btn-warning btn-sm">الأرقام 🔢</a>
          
        </div>
    </div>

    <!-- GAME CENTER -->
    <div class="game-center">
    <div class="icon-grid">

        @php
            $games = [
                ['name'=>'التحية والتعارف','route'=>'greetings.start','img'=>'greetings.png'],
                ['name'=>'الرياضيات','route'=>'math.play','img'=>'math.png'],
                ['name'=>'الحروف','route'=>'alphabet.play','img'=>'alphabet.png'],
                ['name'=>'الحيوانات','route'=>'animals.play','img'=>'animals.png'],
                ['name'=>'الفواكه','route'=>'fruits.play','img'=>'fruits.png'],
                ['name'=>'النقل','route'=>'transport.play','img'=>'transport.png'],
                ['name'=>'الألوان والأشكال','route'=>'colorshapes.play','img'=>'color.png'],
                ['name'=>'لعبة الذاكرة','route'=>'memory.play','img'=>'unnamed.png'],
            ];

            $map = [
                'greetings.start'   => 'greetings',
                'math.play'         => 'math',
                'alphabet.play'     => 'alphabet',
                'animals.play'      => 'animals',
                'fruits.play'       => 'fruits',
                'transport.play'    => 'transport',
                'colorshapes.play'  => 'colors',
                'memory.play'       => 'memory',
            ];
        @endphp

        @foreach($games as $g)
            @php
                $gameType = $map[$g['route']];
                $lastGame = $child->games->where('game_type', $gameType)->last();
                $level = $lastGame->level ?? 'سهل';
            @endphp

            <a href="{{ route($g['route'], ['childId'=>$child->id,'level'=>$level]) }}"
               class="menu-icon"
               data-level="{{ $level }}">
                <img src="/assets/images/{{ $g['img'] }}" alt="{{ $g['name'] }}">
                <div class="icon-label">{{ $g['name'] }}</div>
            </a>
        @endforeach

    </div>
</div>
<!-- 📘 قسم الدروس الإضافية -->
<h3 class="text-center mt-4 mb-3 fw-bold">📚 دروس إضافية</h3>
<div id="alyassar">

<div class="icon-grid">

    @php
        // التحية
        $lastGreeting = $child->games->where('game_type', 'greetings')->sortByDesc('id')->first();
        $greetingLevel = $lastGreeting->level ?? 'سهل';

        // العائلة
        $lastFamilyGame = $child->games->where('game_type', 'family')->sortByDesc('id')->first();
        $familyLevel = $lastFamilyGame->level ?? 'سهل';

        // أيام الأسبوع
        $lastWeekGame = $child->games->where('game_type', 'week')->sortByDesc('id')->first();
        $weekLevel = $lastWeekGame->level ?? 'سهل';

        // الأشهر
        $lastMonthGame = $child->games->where('game_type', 'months')->sortByDesc('id')->first();
        $monthLevel = $lastMonthGame->level ?? 'سهل';
    @endphp

    <!-- التحية والتعارف -->
    <a href="{{ route('greetings.start', ['childId' => $child->id, 'level' => $greetingLevel]) }}" 
       class="menu-icon" data-level="{{ $greetingLevel }}">
        <img src="/assets/images/greetings.png" alt="التحية والتعارف">
        <div class="icon-label"> التحية والتعارف</div>
    </a>

    <!-- العائلة -->
    <a href="{{ route('family.start', [$child->id, $familyLevel]) }}" 
       class="menu-icon" data-level="{{ $familyLevel }}">
        <img src="/assets/images/family.png" alt="درس العائلة">
        <div class="icon-label"> العائلة</div>
    </a>

    <!-- أيام الأسبوع -->
    <a href="{{ route('week.start', [$child->id, $weekLevel]) }}" 
       class="menu-icon" data-level="{{ $weekLevel }}">
        <img src="/assets/images/week.png" alt="درس أيام الأسبوع">
        <div class="icon-label"> أيام الأسبوع</div>
    </a>

    <!-- الأشهر -->
    <a href="{{ route('months.start', [$child->id, $monthLevel]) }}" 
       class="menu-icon" data-level="{{ $monthLevel }}">
        <img src="/assets/images/months.png" alt="درس الأشهر">
        <div class="icon-label"> الأشهر</div>
    </a>
</div>

</div>


</body>
</html>
