<?php
session_start();
require_once("../model/UserModel.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$email = $_POST['email'];
	$password = $_POST['pass'];

	$userModelObj = new UserModel();
	$user = $userModelObj->loginCheck($email, $password);
	if (!empty($user)) {
		$_SESSION['logged_in'] = true;
		$_SESSION['email'] = $user['email'];
		$_SESSION['name'] = $user['name'];
		$_SESSION['role'] = $user['role'];
		$_SESSION['last_login'] = date("d-m-Y H:i:s", time());

		// cookie (taught): remember theme preference, default light
		if (!isset($_COOKIE['theme'])) {
			setcookie("theme", "light", time() + 3600 * 24 * 30, "/");
		}

		// RBAC: only student role can access student module
		if ($user['role'] === 'student') {
			header("Location: ../view/student/dashboard.php");
		} else {
			$_SESSION['login_error'] = "Access denied. This module is for students only.";
			header("Location: ../view/login.php");
		}
		exit();
	} else {
		$_SESSION['login_error'] = "Email or Password did not match";
		header("Location: ../view/login.php");
		exit();
	}
} else {
	header("Location: ../view/login.php");
	exit();
}
