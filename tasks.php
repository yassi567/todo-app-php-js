<?php
session_start();
require "db.php";

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"])) {
  echo json_encode(["error" => "غير مصرح"]);
  exit();
}

$user_id = $_SESSION["user_id"];

// إضافة مهمة
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $action = $_POST["action"] ?? "add";

  // حذف مهمة
  if ($action == "delete") {
    $id = $_POST["id"];
    $sql = "DELETE FROM tasks WHERE id = ? AND user_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id, $user_id]);
    echo json_encode(["success" => true]);
  }

  // تحديد كمنجزة
  else if ($action == "done") {
    $id = $_POST["id"];
    $sql = "UPDATE tasks SET done = 1 WHERE id = ? AND user_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id, $user_id]);
    echo json_encode(["success" => true]);
  }

  // إضافة مهمة جديدة
  else {
    $task = $_POST["task"];
    $sql = "INSERT INTO tasks (user_id, task) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $task]);
    echo json_encode(["success" => true, "id" => $pdo->lastInsertId()]);
  }
}

// جلب المهام
if ($_SERVER["REQUEST_METHOD"] == "GET") {
  $sql = "SELECT * FROM tasks WHERE user_id = ?";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$user_id]);
  $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
  echo json_encode($tasks);
}
?>