<?php
require_once("../db/DBConn.php");

class UserModel
{
	function registerUser($name, $student_id, $email, $phone, $department, $role, $password, $confirm_password) {
		$errors = [];
		$name = trim($name);
		$student_id = trim($student_id);
		$email = trim($email);
		$phone = trim($phone);
		$department = trim($department);
		$role = trim($role);

		if ($name === "") {
			$errors['name_error'] = "Name is required";
		}
		if ($student_id === "") {
			$errors['student_id_error'] = "Student / Staff ID is required";
		}
		if ($email === "") {
			$errors['email_error'] = "Email is required";
		} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$errors['email_error'] = "Email is invalid";
		}
		if ($phone !== "" && !preg_match('/^01[0-9]{9}$/', $phone)) {
			$errors['phone_error'] = "Phone must be 11 digits starting with 01";
		}
		if ($department === "") {
			$errors['department_error'] = "Department is required";
		}
		if ($role === "") {
			$errors['role_error'] = "Role is required";
		}
		if ($password === "") {
			$errors['password_error'] = "Password is required";
		} else if (strlen($password) < 8) {
			$errors['password_error'] = "Password must be at least 8 characters";
		}
		if ($confirm_password === "") {
			$errors['confirm_password_error'] = "Please confirm password";
		} else if ($password !== $confirm_password) {
			$errors['confirm_password_error'] = "Passwords do not match";
		}

		if (!empty($errors)) {
			return $errors;
		}

		$db = new DBConn();
		$conn = $db->connect();

		$checkSql = "SELECT id FROM users WHERE email = ?";
		$checkStmt = $conn->prepare($checkSql);
		$checkStmt->bind_param("s", $email);
		$checkStmt->execute();
		$result = $checkStmt->get_result();
		if ($result->num_rows > 0) {
			$errors['email_error'] = "Email already exists";
			return $errors;
		}

		$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
		$sql = "INSERT INTO users (`name`, `student_id`, `email`, `phone`, `department`, `role`, `password`) VALUES (?, ?, ?, ?, ?, ?, ?)";
		$stmt = $conn->prepare($sql);
		$stmt->bind_param("sssssss", $name, $student_id, $email, $phone, $department, $role, $hashedPassword);
		$ok = $stmt->execute();
		if ($ok) {
			return [];
		}
		$errors['general_error'] = "Registration failed. Please try again.";
		return $errors;
	}

	function loginCheck($email, $password)
	{
		$db = new DBConn();
		$conn = $db->connect();
		$sql = "SELECT * FROM users WHERE email = ?";
		$stmt = $conn->prepare($sql);
		$stmt->bind_param("s", $email);
		$stmt->execute();
		$result = $stmt->get_result();
		if ($result->num_rows > 0) {
			while ($row = $result->fetch_assoc()) {
				$hash = $row['password'];
				if (password_verify($password, $hash)) {
					return $row;
				} else {
					return null;
				}
			}
		}
		return null;
	}
}
