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
	$rating = isset($_POST['rating']) ? $_POST['rating'] : "";
	$equipment_condition = isset($_POST['equipment_condition']) ? $_POST['equipment_condition'] : "";
	$technician_helpful = isset($_POST['technician_helpful']) ? $_POST['technician_helpful'] : "";
	$comments = isset($_POST['comments']) ? $_POST['comments'] : "";

	$errors = $studentModel->createFeedback($email, $reservation_id, $rating, $equipment_condition, $technician_helpful, $comments);

	$_SESSION['feedback_reservation_error'] = isset($errors['reservation_error']) ? $errors['reservation_error'] : "";
	$_SESSION['rating_error'] = isset($errors['rating_error']) ? $errors['rating_error'] : "";
	$_SESSION['condition_error'] = isset($errors['condition_error']) ? $errors['condition_error'] : "";
	$_SESSION['helpful_error'] = isset($errors['helpful_error']) ? $errors['helpful_error'] : "";
	$_SESSION['comments_error'] = isset($errors['comments_error']) ? $errors['comments_error'] : "";
	$_SESSION['feedback_general_error'] = isset($errors['general_error']) ? $errors['general_error'] : "";

	if (empty($errors)) {
		header("Location: ../view/student/session-feedback.php?message=Feedback submitted successfully");
		exit();
	} else {
		header("Location: ../view/student/session-feedback.php");
		exit();
	}
} else {
	header("Location: ../view/student/session-feedback.php");
	exit();
}
