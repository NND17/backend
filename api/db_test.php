<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/../config/db.php";

try {
  $pdo = db();

  // اختبار بسيط جدًا: نسأل قاعدة البيانات كم إصدارها
  $version = $pdo->query("SELECT version() AS v")->fetch();
  echo json_encode(["ok" => true, "message" => "PostgreSQL connected", "version" => $version["v"]]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(["ok" => false, "error" => $e->getMessage()]);
}


