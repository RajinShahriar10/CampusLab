<?php
session_start();
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
	if (isset($_SESSION['role']) && $_SESSION['role'] === 'student') {
		header("Location: ./view/student/dashboard.php");
		exit();
	}
}
header("Location: ./view/login.php");
exit();
