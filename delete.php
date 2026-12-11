<?php
/**
 * delete.php
 * Project: simple-crud-php-pdo
 * Description:
 *  - Deletes a single user record from the "users" table by ID (DELETE operation).
 *  - Redirects automatically back to read.php once the deletion finishes.
 *
 * PHP functions and methods used:
 * - require_once: https://www.php.net/manual/en/function.require-once.php
 * - isset: https://www.php.net/manual/en/function.isset.php
 * - is_numeric: https://www.php.net/manual/en/function.is-numeric.php
 * - header: https://www.php.net/manual/en/function.header.php
 * - exit: https://www.php.net/manual/en/function.exit.php
 * - PDO::prepare: https://www.php.net/manual/en/pdo.prepare.php
 * - PDOStatement::bindParam: https://www.php.net/manual/en/pdostatement.bindparam.php
 * - PDOStatement::execute: https://www.php.net/manual/en/pdostatement.execute.php
 */

// Load the database connection ($dbConn)
require_once "connection.php";

// Verify that a valid numeric ID was passed in the URL (e.g. delete.php?id=5)
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
  header("Location: read.php");
  exit();
}

$id = (int) $_GET["id"];

// SQL DELETE query using a named placeholder to prevent SQL injection
// IMPORTANT: Always include a WHERE clause so only the target row is deleted
$query = "DELETE FROM users WHERE id = :id";

// Prepare the SQL statement
$stmt = $dbConn->prepare($query);

// Bind the ID as an integer to the :id placeholder
$stmt->bindParam(":id", $id, PDO::PARAM_INT);

// Execute the deletion in the database
$stmt->execute();

// Redirect the browser back to the main dashboard and stop script execution
header("Location: read.php");
exit();
