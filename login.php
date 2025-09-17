<?php
session_start();
if (isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'index.php';</script>";
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'db.php';
    $username = $_POST['username'];
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($id, $hashed_pass);
    if ($stmt->fetch() && password_verify($password, $hashed_pass)) {
        $_SESSION['user_id'] = $id;
        echo "<script>window.location.href = 'index.php';</script>";
    } else {
        echo "<script>alert('Invalid credentials');</script>";
    }
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Copilot Clone</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(135deg, #f3f4f6, #e5e7eb); display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; color: #333; }
        .container { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; animation: fadeIn 0.5s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        h1 { color: #0078d4; font-size: 28px; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 6px; font-size: 16px; transition: border 0.3s; }
        input:focus { border-color: #0078d4; outline: none; }
        button { background: #0078d4; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; transition: background 0.3s, transform 0.2s; width: 100%; }
        button:hover { background: #005a9e; transform: scale(1.02); }
        a { color: #0078d4; text-decoration: none; display: block; margin-top: 15px; }
        a:hover { text-decoration: underline; }
        @media (max-width: 600px) { .container { padding: 30px; } }
    </style>
</head>
<body>
    <div class="container">
        <h1>Login to Copilot</h1>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <a href="#" onclick="redirectToRegister()">Register</a>
    </div>
    <script>
        function redirectToRegister() { window.location.href = 'register.php'; }
    </script>
</body>
</html>