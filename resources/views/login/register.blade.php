<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>التسجيل — منصة الأصدقاء الصغار</title>

    <style>
        body {
            background: linear-gradient(to bottom, #051032e1, #0f4dd2ff);
            font-family: "Tajawal", sans-serif;
            margin: 0;
            padding: 0;
        }

        /* ===== SNOW ANIMATION ===== */
        .snow {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
            z-index: 9999;
        }

        .snowflake {
            position: absolute;
            top: -10px;
            color: white;
            font-size: 20px;
            opacity: 0.8;
            animation: fall linear infinite;
        }

        @keyframes fall {
            0% {
                transform: translateY(-10px) rotate(0deg);
            }

            100% {
                transform: translateY(110vh) rotate(360deg);
            }
        }

        /* ===== FORMS CONTAINER ===== */
        .forms-container {
            display: flex;
            justify-content: center;
            gap: 10px;
            padding: 20px;
        }

        .form-box {
            width: 380px;
            background: #fcbebe1a;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 6px 20px #000000da;
            animation: fadeIn 1s ease;
            margin: 5px;
        }

        h3 {
            text-align: center;
            color: #ffffffff;
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            color: #ffffffff;
        }

        input {
            width: 90%;
            padding: 12px;
            border: 2.5px solid #58f802ff;
            border-radius: 12px;
            margin-top: 5px;
            margin-bottom: 10px;
            font-size: 16px;
        }

        input:focus {
            border-color: #0077ff;
            outline: none;
            box-shadow: 0 0 4px #0077ff55;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: #000000ff;
            border-radius: 12px;
            border: none;
            color: white;
            margin-top: 10px;
            font-size: 18px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-child {
            background: #000000ff;
        }

        .btn:hover {
            opacity: .9;
            background: #16d705ff;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #btn {
            margin-top: 90px
        }
    </style>

</head>

<body>

    <!-- SNOW -->
    <div class="snow"></div>

    <h2 style="text-align:center;color:#0077ff;margin-bottom:10px;">التسجيل</h2>
    <p style="text-align:center;color:white;">اختر نوع الحساب وقم بالتسجيل مباشرة</p>

    <!-- TWO FORMS SIDE BY SIDE -->
    <div class="forms-container">

        <!-- Parent -->
        <form class="form-box" action="{{ route('peres.store') }}" method="POST">
            @csrf
            <h3>تسجيل ولي الأمر</h3>

            <label>الاسم العائلي</label>
            <input type="text" name="name" required>

            <label>الاسم الشخصي</label>
            <input type="text" name="prenom" required>

            <label>البريد الإلكتروني</label>
            <input type="email" name="email" required>

            <label>كلمة السر</label>
            <input type="password" name="password" required>

            <label>تأكيد كلمة السر</label>
            <input type="password" name="conferme_password" required>

            <button class="btn" id="btn">تسجيل ولي الأمر</button>
        </form>

        <!-- Child -->
        <form class="form-box" action="{{ route('children.store') }}" method="POST">
            @csrf
            <h3>تسجيل الطفل</h3>

            <label>الاسم العائلي</label>
            <input type="text" name="name" required>

            <label>الاسم الشخصي</label>
            <input type="text" name="prenom" required>

            <label>البريد الإلكتروني</label>
            <input type="email" name="email" required>

            <label>كلمة السر</label>
            <input type="password" name="password" required>

            <label>تأكيد كلمة السر</label>
            <input type="password" name="conferme_password" required>

            <label>رمز ولي الأمر</label>
            <input type="text" name="code_pere" placeholder="مثال: P-00001" required>

            <button class="btn btn-child">تسجيل الطفل</button>
        </form>

    </div>

    <button style="margin:20px auto;display:block;padding:10px 25px;border:none;background:#ffae00;color:white;font-size:18px;border-radius:10px;cursor:pointer;">
       <a href="/">
         الرجوع إلى الرئيسية
       </a>
    </button>

    <!-- SNOW SCRIPT -->
    <script>
        const snowContainer = document.querySelector('.snow');

        function createSnowflake() {
            const snowflake = document.createElement('div');
            snowflake.classList.add('snowflake');

            snowflake.innerHTML = '❄';

            snowflake.style.left = Math.random() * 100 + '%';
            snowflake.style.fontSize = (Math.random() * 10 + 10) + 'px';
            snowflake.style.animationDuration = (Math.random() * 5 + 4) + 's';

            snowContainer.appendChild(snowflake);

            setTimeout(() => snowflake.remove(), 9000);
        }

        setInterval(createSnowflake, 200);
    </script>

</body>

</html>
