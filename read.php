<?php
/**
 * read.php
 * Project: simple-crud-php-pdo
 * Description:
 *  - Main dashboard of the CRUD application (READ operation).
 *  - Fetches all user records from the "users" table ordered from newest to oldest
 *    and renders them in an HTML table.
 *
 * PHP functions and methods used:
 * - require_once: https://www.php.net/manual/en/function.require-once.php
 * - PDO::prepare: https://www.php.net/manual/en/pdo.prepare.php
 * - PDOStatement::execute: https://www.php.net/manual/en/pdostatement.execute.php
 * - PDOStatement::fetchAll: https://www.php.net/manual/en/pdostatement.fetchall.php
 * - htmlspecialchars: https://www.php.net/manual/en/function.htmlspecialchars.php
 */

// Load the database connection ($dbConn); stops execution if connection.php is missing
require_once "connection.php";

// SQL query to retrieve all users, showing the most recently added records first
$query = "SELECT * FROM users ORDER BY id DESC";

// Prepare the SQL statement using PDO
$stmt = $dbConn->prepare($query);

// Execute the prepared statement against the database
$stmt->execute();

// Fetch all matching rows as an array of PHP objects (access columns via $user->column)
$users = $stmt->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>User Directory (Read)</title>
  </head>
  <body>

    <!-- Navigation link to the CREATE page -->
    <a href="create.php">Add New User</a>
    <br>
    <br>

    <!-- Table displaying all user records retrieved from the database -->
    <table width="80%" border="0">

      <!-- Table column headers -->
      <tr bgcolor="#CCCCCC">
        <td>Name</td>
        <td>Age</td>
        <td>Email</td>
        <td>Actions</td>
      </tr>

      <?php if (empty($users)): ?>
        <!-- Fallback row displayed when the users table has no records -->
        <tr>
          <td colspan="4">No users found.</td>
        </tr>
      <?php else: ?>
        <?php
        /**
         * Iterate through every user object in the $users array.
         * htmlspecialchars() escapes special HTML characters to prevent XSS attacks.
         *
         * Official documentation:
         * - foreach: https://www.php.net/manual/en/control-structures.foreach.php
         */
        foreach ($users as $user):
        ?>
          <tr>
            <!-- Display each column safely escaped for HTML output -->
            <td><?= htmlspecialchars($user->name, ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars((string) $user->age, ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($user->email, ENT_QUOTES, "UTF-8") ?></td>

            <!-- CRUD action links passing the user's unique ID via URL query string (?id=...) -->
            <td>
              <a href="update.php?id=<?= (int) $user->id ?>">Edit</a> |
              <a href="delete.php?id=<?= (int) $user->id ?>" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>

    </table>

  </body>
</html>
