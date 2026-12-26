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

		if ($user['role'] === 'student') {
			header("Location: ../view/student/dashboard.php");
		} else {
			header("Location: ../view/login.php?loginerror=This account role is not available in student module");
		}
		exit();
	} else {
		header("Location: ../view/login.php?loginerror=Email or Password did not match");
		exit();
	}
} else {
	header("Location: ../view/login.php");
	exit();
}
