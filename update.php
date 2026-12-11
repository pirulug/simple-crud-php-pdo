<?php
/**
 * update.php
 * Project: simple-crud-php-pdo
 * Description:
 *  - Edits an existing user record (UPDATE operation).
 *  - Handles two states:
 *      1) POST request: validates and updates the user's information in the database.
 *      2) GET request: fetches the current user data by ID to pre-fill the HTML form.
 *
 * PHP functions and methods used:
 * - require_once: https://www.php.net/manual/en/function.require-once.php
 * - isset: https://www.php.net/manual/en/function.isset.php
 * - trim: https://www.php.net/manual/en/function.trim.php
 * - empty: https://www.php.net/manual/en/function.empty.php
 * - header: https://www.php.net/manual/en/function.header.php
 * - exit: https://www.php.net/manual/en/function.exit.php
 * - htmlspecialchars: https://www.php.net/manual/en/function.htmlspecialchars.php
 * - PDO::prepare: https://www.php.net/manual/en/pdo.prepare.php
 * - PDOStatement::bindParam: https://www.php.net/manual/en/pdostatement.bindparam.php
 * - PDOStatement::execute: https://www.php.net/manual/en/pdostatement.execute.php
 * - PDOStatement::fetch: https://www.php.net/manual/en/pdostatement.fetch.php
 */

// Load the database connection ($dbConn)
require_once "connection.php";

/**
 * =========================================================
 * PART 1: PROCESS DATA UPDATE (POST)
 * =========================================================
 */
if (isset($_POST["update"])) {

  // Read the hidden ID and updated form fields
  $id    = $_POST["id"] ?? "";
  $name  = trim($_POST["name"] ?? "");
  $age   = trim($_POST["age"] ?? "");
  $email = trim($_POST["email"] ?? "");

  // Collect validation errors if any required field is empty
  $errors = [];

  if (empty($name)) {
    $errors[] = "The Name field is empty.";
  }

  if (empty($age)) {
    $errors[] = "The Age field is empty.";
  }

  if (empty($email)) {
    $errors[] = "The Email field is empty.";
  }

  // If validation fails, display the errors and stop before running the query
  if (!empty($errors)) {
    foreach ($errors as $error) {
      echo "<p style=\"color: red;\">{$error}</p>";
    }

    echo "<a href=\"javascript:self.history.back();\">Go Back</a>";
    exit();
  }

  // SQL UPDATE statement with named placeholders to prevent SQL injection
  // The WHERE clause ensures only the selected user record is modified
  $query = "UPDATE users SET name = :name, age = :age, email = :email WHERE id = :id";

  // Prepare the SQL statement
  $stmt = $dbConn->prepare($query);

  // Bind each variable to its placeholder with explicit data types
  $stmt->bindParam(":id", $id, PDO::PARAM_INT);
  $stmt->bindParam(":name", $name, PDO::PARAM_STR);
  $stmt->bindParam(":age", $age, PDO::PARAM_INT);
  $stmt->bindParam(":email", $email, PDO::PARAM_STR);

  // Execute the UPDATE statement
  $stmt->execute();

  // Confirm success, link back to the user directory, and stop script execution
  echo "<p style=\"color: green;\">Data updated successfully.</p>";
  echo "<a href=\"read.php\">View Results</a>";
  exit();
}

/**
 * =========================================================
 * PART 2: FETCH EXISTING RECORD FOR VIEW (GET)
 * =========================================================
 */

// Verify that a numeric "id" parameter was provided in the URL (e.g. update.php?id=5)
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
  header("Location: read.php");
  exit();
}

$id = (int) $_GET["id"];

// Query the specific user matching the provided ID
$query = "SELECT * FROM users WHERE id = :id";

// Prepare, bind, and execute the SELECT statement
$stmt = $dbConn->prepare($query);
$stmt->bindParam(":id", $id, PDO::PARAM_INT);
$stmt->execute();

// fetch() returns a single row as an object, or false if no record matches
$user = $stmt->fetch(PDO::FETCH_OBJ);

// Redirect back to the dashboard if the requested user does not exist
if (!$user) {
  header("Location: read.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>Edit User (Update)</title>
  </head>
  <body>

    <!-- Link back to the main dashboard -->
    <a href="read.php">Back to Home</a>
    <br>
    <br>

    <!-- HTML form pre-filled with the user's current values -->
    <form method="post" action="update.php">
      <table border="0">

        <tr>
          <td>Name</td>
          <td>
            <input type="text" name="name" value="<?= htmlspecialchars($user->name, ENT_QUOTES, "UTF-8") ?>" required>
          </td>
        </tr>

        <tr>
          <td>Age</td>
          <td>
            <input type="number" name="age" min="1" value="<?= htmlspecialchars((string) $user->age, ENT_QUOTES, "UTF-8") ?>" required>
          </td>
        </tr>

        <tr>
          <td>Email</td>
          <td>
            <input type="email" name="email" value="<?= htmlspecialchars($user->email, ENT_QUOTES, "UTF-8") ?>" required>
          </td>
        </tr>

        <tr>
          <!-- Hidden input carries the user's ID in the POST request so we know which row to update -->
          <td>
            <input type="hidden" name="id" value="<?= (int) $user->id ?>">
          </td>
          <td>
            <!-- The "update" name is checked in PHP via isset($_POST["update"]) -->
            <input type="submit" name="update" value="Update User">
          </td>
        </tr>

      </table>
    </form>

  </body>
</html>
