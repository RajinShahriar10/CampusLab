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
	$equipment_id = isset($_POST['equipment_id']) ? $_POST['equipment_id'] : "";
	$booking_date = isset($_POST['booking_date']) ? $_POST['booking_date'] : "";
	$start_time = isset($_POST['start_time']) ? $_POST['start_time'] : "";
	$end_time = isset($_POST['end_time']) ? $_POST['end_time'] : "";
	$purpose = isset($_POST['purpose']) ? $_POST['purpose'] : "";

	$errors = $studentModel->createReservation($email, $equipment_id, $booking_date, $start_time, $end_time, $purpose);

	$_SESSION['equipment_error'] = isset($errors['equipment_error']) ? $errors['equipment_error'] : "";
	$_SESSION['booking_date_error'] = isset($errors['booking_date_error']) ? $errors['booking_date_error'] : "";
	$_SESSION['start_time_error'] = isset($errors['start_time_error']) ? $errors['start_time_error'] : "";
	$_SESSION['end_time_error'] = isset($errors['end_time_error']) ? $errors['end_time_error'] : "";
	$_SESSION['purpose_error'] = isset($errors['purpose_error']) ? $errors['purpose_error'] : "";
	$_SESSION['booking_general_error'] = isset($errors['general_error']) ? $errors['general_error'] : "";

	if (empty($errors)) {
		header("Location: ../view/student/equipment-catalogue.php?message=Booking request submitted successfully");
		exit();
	} else {
		header("Location: ../view/student/equipment-catalogue.php?equipment_id=" . $equipment_id . "#booking-request");
		exit();
	}
} else {
	header("Location: ../view/student/equipment-catalogue.php");
	exit();
}
