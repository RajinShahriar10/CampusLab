<?php
session_start();
require_once("../model/UserModel.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$userModelObj = new UserModel();
	$errors = $userModelObj->registerUser($_POST['name'], $_POST['student_id'], $_POST['email'], $_POST['phone'], $_POST['department'], $_POST['role'], $_POST['pass'], $_POST['confirm_pass']);

	if (empty($errors)) {
		$_SESSION['name_error'] = "";
		$_SESSION['student_id_error'] = "";
		$_SESSION['email_error'] = "";
		$_SESSION['phone_error'] = "";
		$_SESSION['department_error'] = "";
		$_SESSION['role_error'] = "";
		$_SESSION['password_error'] = "";
		$_SESSION['confirm_password_error'] = "";
		header("Location: ../view/login.php?message=Registration successful. Please login.");
		exit();
	} else {
		$_SESSION['name_error'] = isset($errors['name_error']) ? $errors['name_error'] : "";
		$_SESSION['student_id_error'] = isset($errors['student_id_error']) ? $errors['student_id_error'] : "";
		$_SESSION['email_error'] = isset($errors['email_error']) ? $errors['email_error'] : "";
		$_SESSION['phone_error'] = isset($errors['phone_error']) ? $errors['phone_error'] : "";
		$_SESSION['department_error'] = isset($errors['department_error']) ? $errors['department_error'] : "";
		$_SESSION['role_error'] = isset($errors['role_error']) ? $errors['role_error'] : "";
		$_SESSION['password_error'] = isset($errors['password_error']) ? $errors['password_error'] : "";
		$_SESSION['confirm_password_error'] = isset($errors['confirm_password_error']) ? $errors['confirm_password_error'] : "";
		$_SESSION['name_prev'] = $_POST['name'];
		$_SESSION['student_id_prev'] = $_POST['student_id'];
		$_SESSION['email_prev'] = $_POST['email'];
		$_SESSION['phone_prev'] = $_POST['phone'];
		$_SESSION['department_prev'] = $_POST['department'];
		$_SESSION['role_prev'] = $_POST['role'];
		header("Location: ../view/register.php");
		exit();
	}
} else {
	header("Location: ../view/register.php");
	exit();
}
