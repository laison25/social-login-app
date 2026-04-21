<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Login Social</title>
    <style>
        body {
            font-family: Arial;
            background: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            width: 420px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .btn {
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 8px;
            display: inline-block;
            margin-top: 15px;
            width: 250px;
        }

        .google {
            background: #4285F4;
        }

        .facebook {
            background: #1877F2;
        }

        .error {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="box">
        <h2>Đăng nhập Social</h2>

        <p>Họ tên sinh viên: Lại Sơn</p>
        <p>Mã sinh viên: 23810310088</p>

        <a class="btn google" href="{{ route('google.login') }}">Đăng nhập với Google</a>
        <br>
        <a class="btn facebook" href="{{ route('facebook.login') }}">Đăng nhập với Facebook</a>

        @if(session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif
    </div>
</body>
</html>