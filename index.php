<?php
/**
 * index.php
 * Project: simple-crud-php-pdo
 * Description:
 *  - Application entry point.
 *  - Automatically redirects visitors to read.php (the main user directory).
 *
 * PHP functions used:
 * - header: https://www.php.net/manual/en/function.header.php
 * - exit: https://www.php.net/manual/en/function.exit.php
 */

// Send an HTTP Location header telling the browser to navigate to read.php
header("Location: read.php");

// Stop executing the script immediately after sending the redirect header
exit();
