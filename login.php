<?php
session_start();

$pesan = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Data user hardcode (tanpa database)
    $users = [
        'admin'    => ['password' => 'admin123',    'role' => 'admin'],
        'operator' => ['password' => 'operator123', 'role' => 'operator'],
        'user'     => ['password' => 'user123',     'role' => 'user'],
    ];

    if (isset($users[$username]) && $users[$username]['password'] === $password) {
        $_SESSION['username'] = $username;
        $_SESSION['role']     = $users[$username]['role'];
        header("Location: index.php");
        exit();
    } else {
        $pesan = "❌ Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Tiket Bioskop</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background-color: #1a1a2e;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-box {
            background-color: #16213e;
            border: 1px solid #e94560;
            border-radius: 10px;
            padding: 40px;
            width: 350px;
            text-align: center;
        }

        .login-box h2 {
            color: #e94560;
            margin-bottom: 5px;
        }

        .login-box p.sub {
            color: #aaa;
            font-size: 12px;
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 100px 1fr;
            gap: 12px;
            align-items: center;
            text-align: left;
        }

        .form-grid label {
            color: #e94560;
            font-weight: bold;
            font-size: 14px;
        }

        .form-grid input {
            padding: 8px;
            border: 1px solid #444;
            border-radius: 4px;
            background-color: #0f3460;
            color: white;
            width: 100%;
        }

        .btn-login {
            grid-column: span 2;
            margin-top: 5px;
        }

        .btn-login button {
            width: 100%;
            padding: 10px;
            background-color: #e94560;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
        }

        .btn-login button:hover { background-color: #c0392b; }

        .pesan {
            color: #ff6b6b;
            margin-top: 15px;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Tiket Bioskop</h2>
    <p class="sub">Silakan login untuk melanjutkan</p>

    <form method="POST" action="">
        <div class="form-grid">

            <label>Username</label>
            <input type="text" name="username" placeholder="Username" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Password" required>

            <div class="btn-login">
                <button type="submit" name="login">LOGIN</button>
            </div>

        </div>
    </form>

    <?php if ($pesan) echo "<p class='pesan'>$pesan</p>"; ?>
</div>

</body>
</html>