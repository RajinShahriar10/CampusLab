<?php
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || !isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
	$_SESSION['login_error'] = "You must be logged in as student to access this page.";
	header("Location: ../login.php");
	exit();
}

$currentTheme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : "light";
