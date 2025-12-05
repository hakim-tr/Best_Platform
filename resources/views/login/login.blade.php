<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>تسجيل الدخول</title>

<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Tajawal', sans-serif; }
body {
    background: linear-gradient(135deg, #043640ff, #051067ff);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 15px;
    overflow: hidden;
}

.login-box {
    width: 360px;
    background: rgba(255,255,255,0.2);
    padding: 35px 30px;
    border-radius: 25px;
    backdrop-filter: blur(12px);
    box-shadow: 0 10px 35px rgba(0,0,0,0.2);
    text-align: center;
    color: #fff;
    animation: fadeIn 0.9s ease;
}

.login-box h2 {
    font-size: 30px;
    margin-bottom: 10px;
    font-weight: bold;
    color: #fff7ed;
}
.login-box p {
    font-size: 16px;
    opacity: 0.9;
    margin-bottom: 25px;
    color: #fffde7;
}

.form-group { margin-bottom: 18px; text-align: right; }
label { color: #fff; opacity: .9; display: block; margin-bottom: 6px; font-weight: 600; }

input {
    width: 100%;
    padding: 12px;
    border-radius: 15px;
    border: none;
    background: rgba(255,255,255,0.8);
    font-size: 15px;
    transition: 0.2s;
}
input:focus {
    outline: none;
    box-shadow: 0 0 0 3px #fbbf24;
    background: #fff;
}

.btn {
    width: 100%;
    padding: 12px;
    background: #161df9ff;
    border: none;
    color: white;
    border-radius: 15px;
    margin-top: 10px;
    font-size: 17px;
    cursor: pointer;
    transition: 0.2s;
    font-weight: bold;
}
.btn:hover {
    background: #09ff16ff;
    transform: translateY(-2px);
}

.footer-link {
    margin-top: 18px;
    font-size: 14px;
    color: #fff;
}
.footer-link a {
    color: #facc15;
    font-weight: bold;
    text-decoration: underline;
}

.alert-success {
    background: rgba(34,197,94,0.9);
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 15px;
    color: white;
    font-weight: bold;
}

.btn-secondary {
    background: #000000ff;
    color: white;
    border-radius: 15px;
    padding: 12px;
    width: 100%;
    display: inline-block;
    text-decoration: none;
    text-align: center;
    font-weight: bold;
    transition: 0.2s;
}
.btn-secondary:hover {
    background: #d94f43;
    transform: translateY(-2px);
}

@keyframes fadeIn {
    from {opacity:0; transform:translateY(12px);}
    to {opacity:1; transform:translateY(0);}
}

/* ❄ خلفية الثلج (CSS جاهز بدون SCSS) */
.snow, .snow:before, .snow:after {
  position: absolute;
  top: -600px;
  left: 0;
  right: 0;
  bottom: 0;
  background-image:
    radial-gradient(3px 3px at 30px 50px, #fff 50%, transparent),
    radial-gradient(4px 4px at 120px 200px, #fff 50%, transparent),
    radial-gradient(2px 2px at 300px 100px, #fff 50%, transparent),
    radial-gradient(3px 3px at 500px 350px, #fff 50%, transparent),
    radial-gradient(4px 4px at 250px 280px, #fff 50%, transparent);
  background-size: 600px 600px;
  animation: snow 3s linear infinite;
  pointer-events: none;
}
.snow:after {
  content:"";
  margin-left:-200px;
  opacity:.4;
  filter: blur(3px);
  animation-duration:6s;
}
.snow:before {
  content:"";
  margin-left:-300px;
  opacity:.7;
  filter: blur(1.5px);
  animation-duration:9s;
}

@keyframes snow {
  to { transform: translateY(600px); }
}
</style>
</head>

<body>
<div class="snow"></div>

<div class="login-box">

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <h2>تسجيل الدخول</h2>
    <p>المرجو إدخال معلومات الحساب</p>

    <form action="{{ route('login.submit') }}" method="post">
        @csrf

        <div class="form-group">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" required placeholder="example@gmail.com">
        </div>

        <div class="form-group">
            <label>كلمة المرور</label>
            <input type="password" name="password" required placeholder="••••••••">
        </div>

        <button type="submit" class="btn">تسجيل الدخول</button>
    </form>

    <div class="footer-link">
        ليس لديك حساب ؟ <a href="{{ route('register') }}">إنشاء حساب</a>
    </div>

    <div style="margin-top:15px;">
        <a href="/" class="btn btn-secondary">العودة للرئيسية</a>
    </div>

</div>

</body>
</html>
