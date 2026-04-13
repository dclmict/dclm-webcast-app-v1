<?php
require_once __DIR__ .'/../../vendor/autoload.php';

// Load .env if present (local dev). In production, env vars come from k8s/Docker.
if (file_exists(__DIR__ . '/../../.env')) {
  $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../..');
  $dotenv->load();
}

function Connect()
{
  $dbhost = $_ENV['DB_HOST']     ?? getenv('DB_HOST');
  $dbuser = $_ENV['DB_USERNAME'] ?? getenv('DB_USERNAME');
  $dbpass = $_ENV['DB_PASSWORD'] ?? getenv('DB_PASSWORD');
  $dbname = $_ENV['DB_NAME']     ?? getenv('DB_NAME');

  // Create connection
  $conn = new mysqli($dbhost, $dbuser, $dbpass, $dbname);
  if ($conn->connect_error) {
    error_log('DB connection failed: ' . $conn->connect_error);
    die('Database connection failed.');
  }
  return $conn;
}
?>
