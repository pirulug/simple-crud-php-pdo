<?php
/**
 * connection.php
 * Project: simple-crud-php-pdo
 * Description:
 *  - Configures the database credentials and establishes a PDO connection to MySQL.
 *  - Included by every script that needs to read from or write to the database.
 *
 * PHP functions and classes used:
 * - PDO: https://www.php.net/manual/en/pdo.connections.php
 * - PDO::setAttribute: https://www.php.net/manual/en/pdo.setattribute.php
 * - Exceptions (try/catch): https://www.php.net/manual/en/language.exceptions.php
 */

// Database connection settings (adjust these to match your local MySQL server)
$databaseHost     = "127.0.0.1";
$databaseName     = "test";
$databaseUsername = "root";
$databasePassword = "";

try {
  // Build the DSN (Data Source Name) specifying driver, host, database, and UTF-8 charset
  $dsn = "mysql:host={$databaseHost};dbname={$databaseName};charset=utf8mb4";

  // Create a new PDO instance to open the connection to MySQL
  $dbConn = new PDO($dsn, $databaseUsername, $databasePassword);

  // Configure PDO to throw a PDOException whenever a database error occurs
  $dbConn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
  // Catch connection errors so credentials are never exposed in raw stack traces
  echo "Connection failed: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8");
  exit();
}
