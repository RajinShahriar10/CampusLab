<?php
// student-only JSON API endpoint (AJAX)
// URL: http://localhost/CampusLab/api/equipment.php
// METHOD: GET
session_start();
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true && isset($_SESSION['role']) && $_SESSION['role'] === 'student') {
	require_once '../model/StudentModel.php';

	if ($_SERVER['REQUEST_METHOD'] === 'GET') {
		$lab = isset($_GET['lab']) ? $_GET['lab'] : "";
		$category = isset($_GET['category']) ? $_GET['category'] : "";
		$search = isset($_GET['search']) ? trim($_GET['search']) : "";

		$studentModelObj = new StudentModel();
		$equipmentList = $studentModelObj->getAvailableEquipment($lab, $category, $search);

		header('Content-Type: application/json');
		echo json_encode($equipmentList);
	} else {
		http_response_code(400);
		header('Content-Type: application/json');
		echo json_encode(['error' => 'Invalid Request']);
	}
} else {
	http_response_code(401);
	header('Content-Type: application/json');
	echo json_encode(['error' => 'Unauthorized']);
}
