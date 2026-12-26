<?php
require_once("../db/DBConn.php");

class StudentModel
{
	function getEquipment() {
		$db = new DBConn();
		$conn = $db->connect();
		$sql = "SELECT * FROM equipment ORDER BY id ASC";
		$result = $conn->query($sql);
		$list = [];
		if ($result && $result->num_rows > 0) {
			while ($row = $result->fetch_assoc()) {
				$list[] = $row;
			}
		}
		return $list;
	}

	function getAvailableEquipment($lab, $category, $search) {
		// live availability search used by the AJAX endpoint
		$db = new DBConn();
		$conn = $db->connect();
		$sql = "SELECT id, name, lab, category, status FROM equipment WHERE status = 'Available' ORDER BY id ASC";
		$result = $conn->query($sql);
		$list = [];
		if ($result && $result->num_rows > 0) {
			$all = $result->fetch_all(MYSQLI_ASSOC);
			for ($i = 0; $i < count($all); $i++) {
				$item = $all[$i];
				if ($lab !== "" && $item['lab'] !== $lab) {
					continue;
				}
				if ($category !== "" && $item['category'] !== $category) {
					continue;
				}
				if ($search !== "" && stripos($item['name'], $search) === false && stripos($item['lab'], $search) === false && stripos($item['category'], $search) === false) {
					continue;
				}
				$list[] = $item;
			}
		}
		return $list;
	}

	function getReservationsByEmail($email) {
		$db = new DBConn();
		$conn = $db->connect();
		$sql = "SELECT r.*, e.name as equipment_name, e.lab as lab_name FROM reservations r JOIN equipment e ON r.equipment_id = e.id WHERE r.user_email = ? ORDER BY r.booking_date DESC, r.start_time DESC";
		$stmt = $conn->prepare($sql);
		$stmt->bind_param("s", $email);
		$stmt->execute();
		$result = $stmt->get_result();
		$list = [];
		if ($result && $result->num_rows > 0) {
			while ($row = $result->fetch_assoc()) {
				$list[] = $row;
			}
		}
		return $list;
	}

	function createReservation($email, $equipment_id, $booking_date, $start_time, $end_time, $purpose) {
		$errors = [];
		$purpose = trim($purpose);

		if ($equipment_id === "") {
			$errors['equipment_error'] = "Please select equipment";
		}
		if ($booking_date === "") {
			$errors['booking_date_error'] = "Please select a date";
		} else if ($booking_date < date("Y-m-d")) {
			$errors['booking_date_error'] = "Booking date cannot be in the past";
		}
		if ($start_time === "") {
			$errors['start_time_error'] = "Please select start time";
		}
		if ($end_time === "") {
			$errors['end_time_error'] = "Please select end time";
		}
		if ($start_time !== "" && $end_time !== "" && $end_time <= $start_time) {
			$errors['end_time_error'] = "End time must be after start time";
		}
		if ($purpose === "") {
			$errors['purpose_error'] = "Purpose is required";
		} else if (strlen($purpose) < 10) {
			$errors['purpose_error'] = "Purpose must be at least 10 characters";
		}

		if (!empty($errors)) {
			return $errors;
		}

		$db = new DBConn();
		$conn = $db->connect();
		$sql = "INSERT INTO reservations (`user_email`, `equipment_id`, `booking_date`, `start_time`, `end_time`, `purpose`, `status`) VALUES (?, ?, ?, ?, ?, ?, 'Pending')";
		$stmt = $conn->prepare($sql);
		$stmt->bind_param("sissss", $email, $equipment_id, $booking_date, $start_time, $end_time, $purpose);
		$ok = $stmt->execute();
		if ($ok) {
			return [];
		}
		$errors['general_error'] = "Could not submit booking request";
		return $errors;
	}

	function createFaultReport($email, $reservation_id, $fault_type, $severity, $description, $still_usable) {
		$errors = [];
		$description = trim($description);

		if ($reservation_id === "") {
			$errors['reservation_error'] = "Please select a reservation";
		}
		if ($fault_type === "") {
			$errors['fault_type_error'] = "Please select a fault type";
		}
		if ($severity === "") {
			$errors['severity_error'] = "Please select severity";
		}
		if ($description === "") {
			$errors['description_error'] = "Description is required";
		} else if (strlen($description) < 20) {
			$errors['description_error'] = "Description must be at least 20 characters";
		}
		if ($still_usable === "") {
			$errors['still_usable_error'] = "Please select an option";
		}

		if (!empty($errors)) {
			return $errors;
		}

		$db = new DBConn();
		$conn = $db->connect();
		$sql = "INSERT INTO fault_reports (`user_email`, `reservation_id`, `fault_type`, `severity`, `description`, `still_usable`, `status`) VALUES (?, ?, ?, ?, ?, ?, 'Open')";
		$stmt = $conn->prepare($sql);
		$stmt->bind_param("sissss", $email, $reservation_id, $fault_type, $severity, $description, $still_usable);
		$ok = $stmt->execute();
		if ($ok) {
			return [];
		}
		$errors['general_error'] = "Could not submit fault report";
		return $errors;
	}

	function createFeedback($email, $reservation_id, $rating, $equipment_condition, $technician_helpful, $comments) {
		$errors = [];
		$comments = trim($comments);

		if ($reservation_id === "") {
			$errors['reservation_error'] = "Please select a reservation";
		}
		if ($rating === "") {
			$errors['rating_error'] = "Please select a rating";
		}
		if ($equipment_condition === "") {
			$errors['condition_error'] = "Please select equipment condition";
		}
		if ($technician_helpful === "") {
			$errors['helpful_error'] = "Please select an option";
		}
		if ($comments !== "" && strlen($comments) < 5) {
			$errors['comments_error'] = "Comments must be at least 5 characters";
		}

		if (!empty($errors)) {
			return $errors;
		}

		$db = new DBConn();
		$conn = $db->connect();
		$sql = "INSERT INTO feedback (`user_email`, `reservation_id`, `rating`, `equipment_condition`, `technician_helpful`, `comments`) VALUES (?, ?, ?, ?, ?, ?)";
		$stmt = $conn->prepare($sql);
		$stmt->bind_param("siisss", $email, $reservation_id, $rating, $equipment_condition, $technician_helpful, $comments);
		$ok = $stmt->execute();
		if ($ok) {
			return [];
		}
		$errors['general_error'] = "Could not submit feedback";
		return $errors;
	}
}
