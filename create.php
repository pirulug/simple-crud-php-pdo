<?php
/**
 * create.php
 * Project: simple-crud-php-pdo
 * Description:
 *  - Handles both rendering the HTML form and processing form submissions (CREATE operation).
 *  - On POST: trims and validates user inputs, binds parameters securely to prevent SQL injection,
 *    and inserts the new user into the database.
 *  - On GET (default): displays the empty HTML form.
 *
 * PHP functions and methods used:
 * - require_once: https://www.php.net/manual/en/function.require-once.php
 * - isset: https://www.php.net/manual/en/function.isset.php
 * - trim: https://www.php.net/manual/en/function.trim.php
 * - empty: https://www.php.net/manual/en/function.empty.php
 * - exit: https://www.php.net/manual/en/function.exit.php
 * - PDO::prepare: https://www.php.net/manual/en/pdo.prepare.php
 * - PDOStatement::bindParam: https://www.php.net/manual/en/pdostatement.bindparam.php
 * - PDOStatement::execute: https://www.php.net/manual/en/pdostatement.execute.php
 */

// Load the database connection ($dbConn)
require_once "connection.php";

/**
 * =========================================================
 * PART 1: PROCESS FORM SUBMISSION (POST)
 * =========================================================
 */
if (isset($_POST["Submit"])) {

  // Read submitted form fields and strip leading/trailing whitespace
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

  // If there are validation errors, display them and stop before inserting
  if (!empty($errors)) {
    foreach ($errors as $error) {
      echo "<p style=\"color: red;\">{$error}</p>";
    }

    // Provide a link to return to the form
    echo "<a href=\"javascript:self.history.back();\">Go Back</a>";
    exit();
  }

  // SQL INSERT query using named placeholders (:name, :age, :email) to prevent SQL injection
  $query = "INSERT INTO users (name, age, email) VALUES (:name, :age, :email)";

  // Prepare the SQL statement
  $stmt = $dbConn->prepare($query);

  // Bind each PHP variable to its corresponding SQL placeholder with explicit data types
  $stmt->bindParam(":name", $name, PDO::PARAM_STR);
  $stmt->bindParam(":age", $age, PDO::PARAM_INT);
  $stmt->bindParam(":email", $email, PDO::PARAM_STR);

  // Execute the INSERT statement to save the new record
  $stmt->execute();

  // Confirm success, link back to the user list, and stop script execution
  echo "<p style=\"color: green;\">Data added successfully.</p>";
  echo "<a href=\"read.php\">View Results</a>";
  exit();
}
?>
<!--
=========================================================
PART 2: DISPLAY FORM (GET / DEFAULT STATE)
=========================================================
-->
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>Add User (Create)</title>
  </head>
  <body>

    <!-- Link back to the main user directory -->
    <a href="read.php">Home</a>
    <br>
    <br>

    <!-- HTML form that submits user data to this same script via HTTP POST -->
    <form action="create.php" method="post" name="form1">

      <table width="25%" border="0">

        <tr>
          <td>Name</td>
          <td>
            <input type="text" name="name" required>
          </td>
        </tr>

        <tr>
          <td>Age</td>
          <td>
            <input type="number" name="age" min="1" required>
          </td>
        </tr>

        <tr>
          <td>Email</td>
          <td>
            <input type="email" name="email" required>
          </td>
        </tr>

        <tr>
          <td></td>
          <td>
            <!-- The "Submit" name is checked in PHP via isset($_POST["Submit"]) -->
            <input type="submit" name="Submit" value="Add User">
          </td>
        </tr>

      </table>

    </form>

  </body>
</html>
