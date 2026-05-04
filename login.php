<?php
session_start();
require "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST["email"];
  $password = $_POST["password"];

  $sql = "SELECT * FROM users WHERE email = ?";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$email]);
  $user = $stmt->fetch();

  if ($user && password_verify($password, $user["password"])) {
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];
    header("Location: index.php");
    exit();
  } else {
    $error = "الإيميل أو كلمة المرور خاطئة!";
  }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تسجيل الدخول</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .auth-box {
      background: white;
      border-radius: 16px;
      padding: 30px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    .auth-box h2 { margin-bottom: 20px; color: #1a1a2e; }
    .auth-box input {
      width: 100%;
      padding: 10px 14px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 0.95rem;
      margin-bottom: 12px;
      outline: none;
      font-family: 'Segoe UI', sans-serif;
    }
    .auth-box input:focus { border-color: #4f46e5; }
    .auth-box button {
      width: 100%;
      padding: 11px;
      background: #4f46e5;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      cursor: pointer;
      font-family: 'Segoe UI', sans-serif;
      transition: background 0.2s;
    }
    .auth-box button:hover { background: #4338ca; }
    .auth-box p { margin-top: 14px; font-size: 0.85rem; color: #666; }
    .auth-box a { color: #4f46e5; text-decoration: none; }
    .error { color: #e74c3c; font-size: 0.85rem; margin-bottom: 10px; }
  </style>
</head>
<body>
  <div class="auth-box">
    <h2>🔐 تسجيل الدخول</h2>

    <?php if ($error) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
      <input type="email" name="email" placeholder="الإيميل" required>
      <input type="password" name="password" placeholder="كلمة المرور" required>
      <button type="submit">دخول</button>
    </form>

    <p>ليس لديك حساب؟ <a href="register.php">سجل الآن</a></p>
  </div>
</body>
</html>