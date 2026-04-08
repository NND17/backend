<?php
function db(): PDO {
  $host = "127.0.0.1";
  $port = "5432";
 $dbname = "Triple-A-Web";
  $user = "postgres";
  $password = "1234";

  $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
  return new PDO($dsn, $user, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
  ]);
}

