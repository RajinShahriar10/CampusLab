<?php
session_start();

$currentPage = isset($_GET['currentPage']) ? $_GET['currentPage'] : "login";

$currentTheme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : "light";
if ($currentTheme === "light") {
	$oppositeTheme = "dark";
} else {
	$oppositeTheme = "light";
}

setcookie("theme", $oppositeTheme, time() + 3600 * 24 * 30, "/");

if ($currentPage === "login") {
	header("Location: ../view/login.php");
} else if ($currentPage === "register") {
	header("Location: ../view/register.php");
} else if ($currentPage === "student/dashboard") {
	header("Location: ../view/student/dashboard.php");
} else if ($currentPage === "student/equipment-catalogue") {
	header("Location: ../view/student/equipment-catalogue.php");
} else if ($currentPage === "student/my-reservations") {
	header("Location: ../view/student/my-reservations.php");
} else if ($currentPage === "student/report-fault") {
	header("Location: ../view/student/report-fault.php");
} else if ($currentPage === "student/session-feedback") {
	header("Location: ../view/student/session-feedback.php");
} else {
	header("Location: ../view/login.php");
}
exit();
