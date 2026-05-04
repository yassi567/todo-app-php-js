<?php
require "db.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST["username"];
  $email = $_POST["email"];
  $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

  $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$username, $email, $password]);
  $success = "تم التسجيل بنجاح!";
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>التسجيل</title>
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
    .success { color: #27ae60; font-size: 0.85rem; margin-bottom: 10px; }
  </style>
</head>
<body>
  <div class="auth-box">
    <h2>📝 إنشاء حساب</h2>

    <?php if ($success) echo "<p class='success'>$success</p>"; ?>

    <form method="POST">
      <input type="text" name="username" placeholder="الاسم" required>
      <input type="email" name="email" placeholder="الإيميل" required>
      <input type="password" name="password" placeholder="كلمة المرور" required>
      <button type="submit">تسجيل</button>
    </form>

    <p>لديك حساب؟ <a href="login.php">سجل دخولك</a></p>
  </div>
</body>
</html>