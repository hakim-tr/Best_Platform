<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة الآباء</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f5f7fa;
        }

        /* Header */
        .header-top {
            background-color: #1e3a8a;
            color: #fff;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .header-top h1 {
            font-size: 1.5rem;
            margin: 0;
        }

        .header-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .header-buttons button, .header-buttons a {
            background-color: #fff;
            border: none;
            color: #1e3a8a;
            padding: 8px 12px;
            border-radius: 8px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease-in-out;
        }

        .header-buttons button:hover, .header-buttons a:hover {
            background-color: #e0e7ff;
            transform: translateY(-2px);
        }

        /* Content */
        .main-content {
            padding: 20px;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 12px 0;
            background-color: #1e3a8a;
            color: #fff;
            margin-top: 20px;
        }

        /* Media Queries */
        @media (max-width: 768px) {
            .header-top {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-buttons {
                width: 100%;
                justify-content: space-between;
            }

            .header-buttons button, .header-buttons a {
                flex: 1;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header-top">
        <h1>لوحة الآباء</h1>

        <div class="header-buttons">

            <!-- زر الرجوع للوحة الأب -->
            @if(isset($pere))
            <a href="{{ route('dashboard', $pere->id) }}">
                <i class="bi bi-arrow-right-circle"></i> الرجوع للوحة الأب
            </a>
            @endif

            <button><i class="bi bi-house-door"></i> الرئيسية</button>
            <button><i class="bi bi-people"></i> الأطفال</button>
            <button><i class="bi bi-bar-chart-line"></i> التقدم</button>
            <button><i class="bi bi-gear"></i> الإعدادات</button>

            <a href="{{ route('logout') }}" class="btn btn-outline-danger">
                <i class="bi bi-box-arrow-left"></i> Déconnexion
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        @yield('content')
    </div>

    <!-- Footer -->
    <div class="footer">
        &copy; 2025 منصة الآباء التعليمية
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
