<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- ini judul -->
    <title>Mabim Fasilkom 2026</title>
    <link rel="icon" href="aset/img/icon.png">
    <!-- css internal -->
    <!-- <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            margin: 0;
            height: 100vh;
            background: linear-gradient(135deg, #0000ff, #8a2be2 ,#cc0000);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* content */
        .login-class {
            background: #ffffff;
            padding: 30px;
            width: 300px;
            border-radius: 10px;
            box-shadow: 0 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .judul-login {
            color: rgb(255, 0, 179);
        }
    </style> -->
    <!-- css external -->
    <link rel="stylesheet" href="aset/css/style.css">
</head>
<body>
    <!-- <h1>Hello World</h1>
    <h2></h2> -->
    <div class="login-class">
        <h2 class="judul-login">Login</h2>
        <form action="login.php" method="post" return="validasi()">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <div class="error" id="errorMsg"></div>

            <input type="submit" class="login-button" value="Login">
        </form>
    </div>
    <script src="aset/js/script.js"></script>
</body>
</html>