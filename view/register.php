<?php
session_start();
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true && isset($_SESSION['role']) && $_SESSION['role'] === 'student') {
	header("Location: ./student/dashboard.php");
	exit();
}

$currentTheme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : "light";

$namePrev = isset($_SESSION['name_prev']) ? $_SESSION['name_prev'] : "";
$studentIdPrev = isset($_SESSION['student_id_prev']) ? $_SESSION['student_id_prev'] : "";
$emailPrev = isset($_SESSION['email_prev']) ? $_SESSION['email_prev'] : "";
$phonePrev = isset($_SESSION['phone_prev']) ? $_SESSION['phone_prev'] : "";
$departmentPrev = isset($_SESSION['department_prev']) ? $_SESSION['department_prev'] : "";
$rolePrev = isset($_SESSION['role_prev']) ? $_SESSION['role_prev'] : "";

$pageTitle = "Register";
$assetPrefix = "../";
$cssPath = "../assets/css/style.css";
$sidebarText = "Laboratory and Equipment Reservation System";
$menuLinks = [
	["text" => "Login", "href" => "login.php"],
	["text" => "Register", "href" => "register.php", "active" => true],
	["text" => "Forgot Password", "href" => "../common/forgot-password.html"],
	["text" => "Back to Index", "href" => "../index.html"]
];

require_once("./layout/header.php");
?>
			<h2>Account Creation Form</h2>

			<form action="../controller/registerController.php" method="post">
				<fieldset>
					<legend>Personal Details</legend>
					<label for="full-name">Full Name:</label>
					<input type="text" id="full-name" name="name" value="<?php echo $namePrev; ?>" placeholder="Enter your full name" required />
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['name_error']) ? $_SESSION['name_error'] : ""; ?></span>
					<br>
					<label for="student-id">Student / Staff ID:</label>
					<input type="text" id="student-id" name="student_id" value="<?php echo $studentIdPrev; ?>" placeholder="e.g. 24-57561-2" required />
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['student_id_error']) ? $_SESSION['student_id_error'] : ""; ?></span>
					<br>
					<label for="email">Email:</label>
					<input type="email" id="email" name="email" value="<?php echo $emailPrev; ?>" placeholder="Enter your email" required />
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['email_error']) ? $_SESSION['email_error'] : ""; ?></span>
					<br>
					<label for="phone">Phone:</label>
					<input type="text" id="phone" name="phone" value="<?php echo $phonePrev; ?>" placeholder="01XXXXXXXXX" />
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['phone_error']) ? $_SESSION['phone_error'] : ""; ?></span>
					<br>
					<label for="department">Department:</label>
					<select id="department" name="department" required>
						<option value="">Select your department</option>
						<option value="Computer Science" <?php if ($departmentPrev === "Computer Science") { echo "selected"; } ?>>Computer Science</option>
						<option value="Electrical and Electronic Engineering" <?php if ($departmentPrev === "Electrical and Electronic Engineering") { echo "selected"; } ?>>Electrical and Electronic Engineering</option>
						<option value="Business Administration" <?php if ($departmentPrev === "Business Administration") { echo "selected"; } ?>>Business Administration</option>
						<option value="English" <?php if ($departmentPrev === "English") { echo "selected"; } ?>>English</option>
					</select>
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['department_error']) ? $_SESSION['department_error'] : ""; ?></span>
					<br>
					<label for="role">Role:</label>
					<select id="role" name="role" required>
						<option value="">Select your role</option>
						<option value="student" <?php if ($rolePrev === "student") { echo "selected"; } ?>>Student</option>
						<option value="lab_technician" <?php if ($rolePrev === "lab_technician") { echo "selected"; } ?>>Lab Technician</option>
						<option value="lab_incharge" <?php if ($rolePrev === "lab_incharge") { echo "selected"; } ?>>Lab In-Charge</option>
					</select>
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['role_error']) ? $_SESSION['role_error'] : ""; ?></span>
					<br>
				</fieldset>

				<br>

				<fieldset>
					<legend>Password</legend>
					<label for="password">Password:</label>
					<input type="password" id="password" name="pass" placeholder="Enter your password" required />
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['password_error']) ? $_SESSION['password_error'] : ""; ?></span>
					<br>
					<label for="confirm-password">Confirm password:</label>
					<input type="password" id="confirm-password" name="confirm_pass" placeholder="Enter your password again" required />
					<span style="color: red; font-size: smaller;"><?php echo isset($_SESSION['confirm_password_error']) ? $_SESSION['confirm_password_error'] : ""; ?></span>
					<br>
				</fieldset>
				<br>
				<input type="submit" value="Create Your Account" />
				<input type="reset" />
			</form>
			<p>Already have an account? <a href="login.php">Login</a></p>
			<br />
			<a href="../controller/themeController.php?currentPage=register">Switch to <?php echo $currentTheme === "light" ? "dark" : "light" ?> mode</a>
<?php require_once("./layout/footer.php"); ?>
