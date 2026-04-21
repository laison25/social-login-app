<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            width: 520px;
        }

        img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
        }

        button {
            background: red;
            color: white;
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        p {
            margin: 8px 0;
        }
    </style>
</head>
<body>
    <div class="box">
        <h2>Đăng nhập thành công</h2>

        @if(auth()->user()->avatar)
            <img src="{{ auth()->user()->avatar }}" alt="Avatar">
        @endif

        <p><strong>Tên người dùng:</strong> {{ auth()->user()->name }}</p>
        <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
        <p><strong>Provider:</strong> {{ auth()->user()->provider }}</p>
        <p><strong>Provider ID:</strong> {{ auth()->user()->provider_id }}</p>

        <hr>

        <p><strong>Họ tên sinh viên:</strong> Lại Sơn</p>
        <p><strong>Mã sinh viên:</strong> {{ auth()->user()->student_id }}</p>

        <form action="{{ route('logout') }}" method="POST" style="margin-top: 20px;">
            @csrf
            <button type="submit">Đăng xuất</button>
        </form>
    </div>
</body>
</html>