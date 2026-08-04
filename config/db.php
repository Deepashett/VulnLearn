<?php
/**
 * VulnLearn - Database Connection
 * -----------------------------------------------------------------------
 * FOR LOCAL EDUCATIONAL USE ONLY.
 *
 * Uses plain mysqli with no abstraction so students can clearly see how
 * unsafe query concatenation happens in login.php / search.php / etc.
 * -----------------------------------------------------------------------
 */

// Show errors during local lab use (NOT recommended for production).
error_reporting(E_ALL);
ini_set('display_errors', 1);

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'vulnlearn';

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}

// Start session for all pages that include this file.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
