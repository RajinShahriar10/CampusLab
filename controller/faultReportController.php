<?php
session_start();
require_once("../model/StudentModel.php");

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || !isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
	header("Location: ../view/login.php?loginerror=Please login as student first");
	exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$studentModel = new StudentModel();
	$email = $_SESSION['email'];
	$reservation_id = isset($_POST['reservation_id']) ? $_POST['reservation_id'] : "";
	$fault_type = isset($_POST['fault_type']) ? $_POST['fault_type'] : "";
	$severity = isset($_POST['severity']) ? $_POST['severity'] : "";
	$description = isset($_POST['description']) ? $_POST['description'] : "";
	$still_usable = isset($_POST['still_usable']) ? $_POST['still_usable'] : "";

	$errors = $studentModel->createFaultReport($email, $reservation_id, $fault_type, $severity, $description, $still_usable);

	$_SESSION['fault_reservation_error'] = isset($errors['reservation_error']) ? $errors['reservation_error'] : "";
	$_SESSION['fault_type_error'] = isset($errors['fault_type_error']) ? $errors['fault_type_error'] : "";
	$_SESSION['severity_error'] = isset($errors['severity_error']) ? $errors['severity_error'] : "";
	$_SESSION['description_error'] = isset($errors['description_error']) ? $errors['description_error'] : "";
	$_SESSION['still_usable_error'] = isset($errors['still_usable_error']) ? $errors['still_usable_error'] : "";
	$_SESSION['fault_general_error'] = isset($errors['general_error']) ? $errors['general_error'] : "";

	if (empty($errors)) {
		header("Location: ../view/student/report-fault.php?message=Fault report submitted successfully");
		exit();
	} else {
		header("Location: ../view/student/report-fault.php");
		exit();
	}
} else {
	header("Location: ../view/student/report-fault.php");
	exit();
}
