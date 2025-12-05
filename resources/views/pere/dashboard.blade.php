@extends('layouts.pere')

@section('content')

<style>
/* ===== Dashboard Styling ===== */

/* خلفية عامة */
body {
    background: #f2f6fc;
}

/* عنوان */
.dashboard-title {
    font-size: 1.9rem;
    font-weight: 700;
    color: #2b2d42;
}

/* بطاقة الطفل */
.child-card {
    border-radius: 20px;
    padding: 18px;
    background: #ffffff;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    transition: .3s;
}
.child-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.12);
}

/* صورة الأيقونة */
.child-icon {
    font-size: 42px;
    background: #edf2fb;
    padding: 12px 18px;
    border-radius: 14px;
}

/* النّص */
.child-name {
    font-size: 1.4rem;
    font-weight: 600;
    color: #222;
}

/* مستوى */
.level-badge {
    padding: 5px 10px;
    border-radius: 12px;
    font-size: 0.8rem;
    color: #fff;
}

/* Progress Bar */
.progress {
    height: 13px;
    border-radius: 8px;
    background: #e0e6ed;
}
.progress-bar {
    border-radius: 8px;
}

/* Responsive */
@media(max-width: 768px){
    .child-card { text-align: center; }
}
</style>


<div class="container mt-4">
 @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <h2 class="text-center dashboard-title mb-2">
        👋 مرحبا، {{ $pere->name }} {{ $pere->prenom }}
    </h2>
 <div class="footer-link">
       <a href="{{ route('register') }}"> تسجيل الاطفال</a>
    </div>
    <p class="text-center">🔑 رمز تسجيل الأطفال: <strong>{{ $pere->code }}</strong></p>

    @if($pere->children->count() > 0)

        <!-- الرسم البياني -->
        <div class="card shadow-sm mb-4" style="border-radius: 18px;">
            <div class="card-body">
                <canvas id="progressChart" height="120"></canvas>
            </div>
        </div>

        <!-- بطاقات الأطفال -->
        <div class="row">
        @foreach($pere->children as $child)
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="child-card">

                    <div class="d-flex align-items-center mb-3">
                        <div class="child-icon me-3">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <div>
                            <div class="child-name">{{ $child->prenom }} {{ $child->name }}</div>
                        </div>
                    </div>

                    @foreach([
                        'colors' => ['🎨','الألوان والأشكال'],
                        'alphabet'    => ['🔤','الأبجدية'],
                        'math'        => ['➗','الرياضيات'],
                        'animals'     => ['🐶','الحيوانات'],
                        'fruits'      => ['🍎','الفواكه'],
                        'transport'   => ['🚗','وسائل النقل']
                    ] as $game_type => $data)

                        @php
                            $game = $child->games->where('game_type', $game_type)->last();
                            $score = $game->score ?? 0;
                            $level = $game->level ?? 'سهل';

                            $badgeColor = match($level) {
                                'سهل' => 'background: #17dceeff',
                                'متوسط' => 'background: #005eabff',
                                'جيد' => 'background: #11bc11ff',
                                default => 'background: #95a5a6'
                            };
                        @endphp

                        <div class="mt-2 mb-1">
                            <strong>{{ $data[0] }} {{ $data[1] }}</strong>
                            <span class="level-badge ms-2" style="{{ $badgeColor }}">{{ $level }}</span>
                        </div>

                        <div class="progress mb-2">
                            <div class="progress-bar"
                                 style="width: {{ $score * 10 }}%; {{ $badgeColor }}">
                            </div>
                        </div>

                    @endforeach

                    <a href="{{ route('child.dashboard', $child->id) }}"
                       class="btn btn-outline-primary w-100 mt-3" style="border-radius:14px;">
                       عرض التفاصيل
                    </a>

                </div>
            </div>
        @endforeach
        </div>

    @else
        <p class="text-center">لا يوجد أطفال مسجلين.</p>
    @endif

    <a href="{{ route('logout') }}" class="btn btn-danger w-100 mt-3" style="border-radius:16px;">
        تسجيل الخروج
    </a>
</div>


<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('progressChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($pere->children->pluck('prenom')),
        datasets: [

            {
                label: '🎨 الألوان والأشكال',
                data: @json($pere->children->map(fn($c)=>optional($c->games->where('game_type','colors')->last())->score ?? 0)),
                backgroundColor: '#017addff'
            },

            {
                label: '🔤 الأبجدية',
                data: @json($pere->children->map(fn($c)=>optional($c->games->where('game_type','alphabet')->last())->score ?? 0)),
                backgroundColor: '#fa0841ff'
            },

            {
                label: '➗ الرياضيات',
                data: @json($pere->children->map(fn($c)=>optional($c->games->where('game_type','math')->last())->score ?? 0)),
                backgroundColor: '#24de04ff'
            },

            {
                label: '🐶 الحيوانات',
                data: @json($pere->children->map(fn($c)=>optional($c->games->where('game_type','animals')->last())->score ?? 0)),
                backgroundColor: '#9500ffff'
            },

            {
                label: '🚗 النقل',
                data: @json($pere->children->map(fn($c)=>optional($c->games->where('game_type','transport')->last())->score ?? 0)),
                backgroundColor: '#ffa502'
            },

            {
                label: '🍎 الفواكه',
                data: @json($pere->children->map(fn($c)=>optional($c->games->where('game_type','fruits')->last())->score ?? 0)),
                backgroundColor: '#000000ff'
            },
        ]
    },
    options:{
        responsive:true,
        plugins:{
            legend:{ position:'top' }
        },
        scales:{
            y:{ beginAtZero:true, max:10 }
        }
    }
});
</script>

@endsection
