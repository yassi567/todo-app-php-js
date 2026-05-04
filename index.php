<?php
session_start();
if (!isset($_SESSION["user_id"])) {
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>قائمة مهامي</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">

    <h1>مرحباً، <?php echo $_SESSION["username"]; ?> 👋</h1>
    <a href="logout.php" class="logout">خروج</a>

    <hr>

    <h2>مهامي</h2>

    <div class="input-row">
      <input type="text" id="taskInput" placeholder="اكتب مهمة جديدة...">
      <button id="addBtn">إضافة</button>
    </div>

    <ul id="taskList"></ul>

  </div>

  <script src="script.js"></script>
</body>
</html>