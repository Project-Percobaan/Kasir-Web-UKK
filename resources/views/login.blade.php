<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Alfamede</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #e8d8b0;
        }

        .login-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 80px;
        }

        .icon {
            background: #7b0000;
            color: white;
            font-size: 40px;
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .card {
            background: #ddd;
            padding: 40px;
            border-radius: 30px;
            width: 350px;
            margin-top: 20px;
        }

        .desc {
            text-align: center;
            color: #555;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-top: 15px;
            color: #7b0000;
        }

        input {
            width: 100%;
            padding: 12px;
            border-radius: 15px;
            border: none;
            margin-top: 5px;
            background: #bbb;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 12px;
            background: #7b0000;
            color: white;
            border: none;
            border-radius: 20px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

<div class="login-container">

    <div class="icon">
        🔒
    </div>

    <div class="card">
        <p class="desc">
            Lorem ipsum dolor sit amet,<br>
            consectetur adipiscing elit
        </p>

        <form method="POST" action="/login">
            @csrf

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>
    </div>

</div>

</body>
</html>